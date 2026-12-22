// Read role and single-use login URL pairs from a private pipe. Run in the local QA environment.
import {chromium} from 'playwright-core';
import binary from '@sparticuz/chromium';
import fs from 'node:fs';
const base='https://akuafo-hall.ddev.site:8443';
const logins=fs.readFileSync(0,'utf8').trim().split('\n');
for (const line of logins) {
 const [role,url]=line.split(' ');
 const browser=await chromium.launch({args:binary.args,executablePath:await binary.executablePath()});
 const page=await browser.newPage({ignoreHTTPSErrors:true,viewport:{width:1280,height:940}});
 page.setDefaultTimeout(60000);
 try{
  await page.goto(base+new URL(url).pathname);
  await page.locator('input[type=submit]').first().click();
  await page.waitForLoadState();
  for(const path of ['/','/news']){
   const response=await page.goto(base+path);
   await page.waitForLoadState('networkidle');
   await page.waitForTimeout(1000);
   const toggle=page.locator('.contextual-toolbar-tab button');
   if(await toggle.isVisible() && await toggle.getAttribute('aria-pressed')!=='true') await toggle.click();
   await page.waitForTimeout(500);
   const state=await page.evaluate(()=>{
    const top=document.querySelector('.site-header')?.getBoundingClientRect().top;
    const bar=document.querySelector('#toolbar-bar')?.getBoundingClientRect().bottom;
    const links=[...document.querySelectorAll('[data-contextual-id]')].map(e=>[e.dataset.contextualId.split('|').map(p=>p.split(':')[0]).join('+'),!!e.querySelector('button.trigger')?.offsetWidth,e.innerText.slice(0,35)]);
    return {top,bar,h1:document.querySelector('h1')?.innerText,links, body:document.body.className};
   });
   console.log(role,path,response.status(),state.top,state.bar, state.links.filter(a=>a[1]).map(a=>a[0]).join(','));
   await page.screenshot({path:'.qa/'+role+path.replace('/','_')+'.png'});
   if(!state.bar||state.top<state.bar||!['node','entity.view.edit_form','block_content'].every(k=>state.links.some(([a,b])=>a.includes(k)&&b)))process.exitCode=1;
   if(path==='/'){
    for (const card of await page.locator('.news-section .hall-feed-card, .events-section .hall-feed-card').all()) {
      await card.hover();
      const trigger=card.locator('.contextual button.trigger');
      await trigger.click();
      if(!await card.getByRole('link',{name:'Edit',exact:true}).isVisible()) throw Error('Missing card edit link');
      await trigger.click();
    }
    const hero=page.locator('#block-hall-home-01');
    await hero.hover();
    await page.waitForTimeout(600);
    const menu=hero.locator('.contextual');
    const count=await menu.count();
    if(count!==1) throw Error('Expected one banner menu, got '+count);
    await menu.locator('button.trigger').click({timeout:7000});
    const links=await menu.locator('a').allTextContents();
    console.log(role,links);
    for (const label of ['Configure block','Remove block']) {
      if(links.includes(label)!==(role==='administrator')) throw Error('Unexpected access to '+label);
    }
    await menu.getByRole('link',{name:'Edit',exact:true}).click({timeout:7000});
    await page.waitForLoadState('networkidle');
    const rows=page.locator('.ief-row-entity');
    const thumbs=rows.locator('img');
    console.log(role,'rows',await rows.count(),'images',await thumbs.count(), 'actions',await rows.first().locator('input[type=submit]').evaluateAll(els=>els.map(e=>e.value)));
    if(await rows.count()!==3 || await thumbs.count()!==3) throw Error('Missing banner pictures');
    await rows.nth(1).locator('input[value="Edit"]').click({timeout:7000});
    await page.locator('.ief-row-form .media-library-widget, .ief-form .media-library-widget, [data-drupal-selector*="field-photo-media-library"]').first().waitFor({timeout:12000});
    console.log(role,'second slide Media Library opened');
   }
  }
 }catch(e){console.log(role,e.name,e.message.split('\n')[0].replace(/https?:\S+/g,'[URL]'));process.exitCode=1}
 finally{await browser.close()}
}
