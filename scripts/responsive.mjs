import { chromium } from 'playwright-core';
import binary from '@sparticuz/chromium';
const browser = await chromium.launch({args: binary.args, executablePath:await binary.executablePath()});
const page=await browser.newPage({ignoreHTTPSErrors:true});
const errors=[];
page.on('pageerror',e=>errors.push(e.message));
page.on('console',m=>{if(m.type()==='error')errors.push(m.text())});
page.on('response',r=>{if(r.status()>=400) errors.push(r.url()+' '+r.status())});
for (const width of [360,768,1280]){
 await page.setViewportSize({width,height:850});
 for(const path of ['/','/management/management','/about/our-story','/news','/jcr','/management/organogram']){
  const r=await page.goto('https://akuafo-hall.ddev.site:8443'+path,{timeout:90000});
  if(r.status()!=200) throw Error(path+' '+r.status());
  const overflow=await page.evaluate(()=>document.body.scrollWidth-innerWidth);
  if(overflow>0)errors.push(path+' overflow '+width);
  console.log(width,path,'overflow',overflow,await page.locator('h1').allTextContents());
  if(path==='/'){
   console.log(await page.locator('.primary-navigation a').allTextContents());
   const welcome=page.locator('.welcome__button');
   if(await welcome.count()!==1 || await welcome.getAttribute('href')!=='/about'
      || await welcome.evaluate(el=>getComputedStyle(el).backgroundColor)!=='rgb(7, 91, 58)')errors.push('Welcome button '+width);
   await page.screenshot({path:'home-'+width+'.png'});
   if(width<1000) {
    await page.click('.menu-toggle');
    await page.waitForSelector('.primary-navigation.is-open');
    await page.keyboard.press('Escape');
   }
   for(const slider of ['.hero','.announcement-carousel']){
    // The carousel may have advanced during page load. Hover to stop its timer.
    await page.locator(slider).hover();
    const dots=page.locator(slider+' [data-dot]');
    const index=await dots.nth(1).getAttribute('aria-current')==='true' ? 2 : 1;
    await dots.nth(index).click();
    await page.waitForSelector(slider+' [data-slide]:nth-child('+(index+1)+').is-active',{timeout:4000});
    const active = page.locator(slider+' [data-dot].is-active');
    if(await page.locator(slider+' button').count()!==3)errors.push('Unexpected controls '+slider);
    await active.click();
    if(await active.getAttribute('aria-label')!=='Play slideshow')errors.push('Pause failed '+slider);
    if(slider==='.announcement-carousel'){
     const link=await page.locator('.announcement-slide.is-active a').boundingBox();
     const controls=await page.locator('.announcement-carousel__dots').boundingBox();
     if(link.y+link.height>controls.y)errors.push('Overlap '+width);
    }
    await active.click();
    if(await active.getAttribute('aria-label')!=='Pause slideshow')errors.push('Resume failed '+slider);
   }
  }
 }
}
const missing=await page.request.get('https://akuafo-hall.ddev.site:8443/qa-missing-hall-route');
console.log('404 test',missing.status());
if(!(await missing.text()).includes('Page not found'))errors.push('Missing custom 404');
if(missing.status()!==404)errors.push('Unexpected 404 status');
console.log(JSON.stringify(errors));
if(errors.length)process.exitCode=1;
await browser.close();
