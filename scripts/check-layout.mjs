import {chromium} from 'playwright-core';
import binary from '@sparticuz/chromium';
import fs from 'node:fs';
const data=JSON.parse(fs.readFileSync(new URL('../docs/import-data/content.json',import.meta.url)));
const paths = new Set(Object.keys(data.pages).map(p=>p==='/home'?'/':p));
for(const type of new Set(Object.values(data.items).map(i=>i.type))){
 const path=Object.values(data.items).find(i=>i.type===type&&i.path)?.path;
 if(path)paths.add(path);
}
const browser=await chromium.launch({args:binary.args,executablePath:await binary.executablePath()});
const errors=[];
const queue=[...paths];
try{
 const pages=await Promise.all([1,2].map(()=>browser.newPage({ignoreHTTPSErrors:true})));
 await Promise.all(pages.map(async page=>{
  page.on('pageerror',e=>errors.push(e.message));
  while(queue.length){
   const path=queue.shift();
   const response=await page.goto('https://akuafo-hall.ddev.site:8443'+path,{timeout:120000,waitUntil:'domcontentloaded'});
   if(response.status()!==200)errors.push([path,response.status()]);
   for(const width of [360,768,1280]){
    await page.setViewportSize({width,height:900});
    if(['/jcr','/news','/events','/newsletters'].includes(path)){
     const banner=page.locator('main .section-hero');
     if(await banner.count()!==1 || !await banner.evaluate(async el=>{
      const photo=el.querySelector('img');
      if(!photo || !el.querySelector('h1'))return false;
      await photo.decode();
      return el.offsetWidth===document.documentElement.clientWidth && getComputedStyle(el.querySelector('h1')).textAlign==='center';
     }))errors.push([path,width,'page banner']);
    }
    if(path==='/about'){
     const profile=page.locator('.about-profile-grid');
     if(!await profile.locator('.about-prose').isVisible() || !await profile.locator('img').isVisible())errors.push([path,width,'hidden profile']);
     if(width<=720){
      const image=await profile.locator('img').boundingBox();
      const text=await profile.locator('.about-overview-copy').boundingBox();
      if(!image || !text || image.y+image.height>text.y)errors.push([path,width,'image must precede Profile']);
     }
    }
    if(['/management/hall-council','/management/management','/about/past-hall-masters','/jcr'].includes(path)){
     const roster=page.locator('.view-hall-people');
     const cropped=await roster.locator('.hall-feed-card__photo > :is(img, .hall-feed-card__initials)').evaluateAll(images=>images.some(img=>{
      const style=getComputedStyle(img);
      return style.objectPosition!=='50% 12%' || style.aspectRatio!=='4 / 3';
     }));
     if(path==='/jcr'){
      if(await roster.locator('.hall-feed-card h3').count()<3 || await roster.locator('a[href*="/node/add/person"]').count())errors.push([path,width,'public JCR directory']);
      if(await page.locator('.jcr-role,.hall-feed-card__date,.hall-feed-card h3').evaluateAll(items=>items.some(el=>getComputedStyle(el).color!=='rgb(7, 91, 58)')))errors.push([path,width,'JCR text color']);
     }
     if(cropped)errors.push([path,width,'directory portrait framing']);
     if(path==='/management/management' && (await roster.locator('.hall-feed-card h3 a').count()<7 || await roster.locator('.section-heading h2').count()!==1))errors.push([path,width,'management profiles or heading']);
     if(path==='/management/hall-council' && (await roster.locator('.hall-feed-card h3').count()<17 || await roster.locator('.section-heading h2').count()!==1))errors.push([path,width,'council cards or heading']);
    }
    if(await page.locator('main .section-heading h2').evaluateAll(titles=>titles.some(el=>getComputedStyle(el,'::after').content!=='none')))errors.push([path,width,'heading decoration']);
    if(path==='/about/past-hall-masters'){
     const cards=page.locator('.view-hall-people .hall-feed-card');
     if(await cards.count()<20 || await page.locator('a[href*="past_hall_master=1"]').count())errors.push([path,width,'directory cards or add link']);
     if(!await cards.first().locator('.hall-feed-card__photo').isVisible())errors.push([path,width,'portrait or initials']);
    }
    if(path==='/contact' && await page.locator('main form').count()!==1)errors.push([path,'form count']);
    if((path==='/'||path==='/news-events') && await page.locator('main .view-hall-news .section-heading a').getAttribute('href')!=='/news')errors.push([path,'news link']);
    const fail=await page.evaluate(async()=>{
     await document.fonts.ready;
     const issues=[];
     if(document.body.scrollWidth>innerWidth+1)issues.push('overflow '+document.body.scrollWidth);
     if(document.querySelectorAll('main h1').length!==1)issues.push('h1 '+document.querySelectorAll('main h1').length);
     const titles=Array.from(document.querySelectorAll('main .section-heading h2'),h=>h.textContent);
     if(new Set(titles).size!==titles.length)issues.push('duplicate headings');
     return issues;
    });
    if(fail.length)errors.push([path,width,...fail]);
   }
   console.log('checked',path);
  }
 }));
}finally{await browser.close()}
console.log(paths.size,'pages x 3 widths',JSON.stringify(errors));
if(errors.length)process.exitCode=1;
