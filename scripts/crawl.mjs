// Run with ddev exec node ../scripts/crawl.mjs from the Drupal web root.
import fs from 'node:fs';
import https from 'node:https';
const base = 'https://akuafo-hall.ddev.site:8443';
const source = JSON.parse(fs.readFileSync(new URL('../docs/import-data/content.json', import.meta.url)));
const queue = new Set(['/', ...Object.keys(source.pages), ...Object.keys(source.aliases)]);
for (const item of Object.values(source.items)) {
  if (item.path) queue.add(item.path);
  if (item.nid) queue.add('/node/' + item.nid);
}
const errors = [], checked = new Set(), files = new Set();
function request(path, depth=0) {
  return new Promise((resolve, reject) => {
    https.get(base+path,{rejectUnauthorized:false},response=>{
      if (response.statusCode >= 300 && response.statusCode < 400 && depth < 5) {
        response.resume();
        const target = new URL(response.headers.location,base);
        if (target.origin !== base) return reject(Error(target.href));
        return resolve(request(target.pathname + target.search, depth+1));
      }
      let body='';
      response.on('data',chunk=>{if(!files.has(path))body+=chunk});
      response.on('end',()=>resolve([response.statusCode,body]));
    }).on('error',reject).setTimeout(90000,function(){this.destroy(Error('timeout'))});
  });
}
async function check(path) {
  checked.add(path);
  try {
    const [status,body] = await request(path);
    if(status!==200) errors.push([path,status]);
    if(files.has(path))return;
    const main = body.match(/<main[^>]*>([\s\S]*?)<\/main>/)?.[1] || '';
    if (!main.includes('<h1') || main.replace(/<[^>]*>/g,'').trim().length<3) errors.push([path,'empty']);
    if(body.includes('akuafo-hall.vercel.app')) errors.push([path,'hotlink']);
    if(process.env.HALL_CAPTURE) fs.writeFileSync(new URL("../.qa/pages/"+encodeURIComponent(path).replaceAll("%2F","_")+".html",import.meta.url),main);
    const text=main.replace(/<[^>]*>/g,' ').replace(/\s+/g,' ').trim();
    console.log(status,path,text.slice(0,65));
    for(const [,ref] of body.matchAll(/<(?:img|a|script|link)\b[^>]*?\b(?:href|src)="([^"]+)"/g)) {
      const u=new URL(ref.replaceAll('&amp;','&'),base+path);
      if (u.origin!==base) continue;
      const local=u.pathname+u.search;
      if (/\.(?:css|js|png|jpg|jpeg|pdf|ico|webp|svg|woff2)$/i.test(u.pathname)) files.add(local);
      queue.add(local);
    }
  } catch(e) { errors.push([path,e.message]); }
}
while(queue.size>checked.size){
  await Promise.all([...queue].filter(x=>!checked.has(x)).slice(0,5).map(check));
}
console.log(checked.size,'checked, including',files.size,'assets.',errors);
if(errors.length)process.exitCode=1;
