from pathlib import Path
import base64,json,re,hashlib,zipfile
import html as html_escaping
root=Path(__file__).resolve().parent
plugin=root/'rg-redline-wishlist'
body=(root/'build/view.html').read_text()
logo='data:image/svg+xml;base64,'+base64.b64encode((plugin/'assets/weighted-wordmark.svg').read_bytes()).decode()
body=body.replace('assets/weighted-wordmark.svg',logo)
css=(plugin/'assets/heart.css').read_text()+'\n'+(plugin/'assets/page.css').read_text()
js=(plugin/'assets/store.js').read_text()+'\n'+(plugin/'assets/wishlist.js').read_text()
preview_js=js.replace('rg-redline-wishlist-v1:item:', 'rg-redline-wishlist-demo-v1:item:').replace('rg-redline-wishlist-account-change', 'rg-redline-wishlist-demo-account-change')
fixture='''
window.RGWishlistConfig={root:'/rgwl-demo/',account:false,nonce:'',limit:200,url:'#wishlist',shop:'https://rg-redline.com/shop/'};
const demoProducts=Array.from({length:6},(_,i)=>({id:101+i,name:'Demonstration equipment '+String(i+1).padStart(2,'0'),url:'https://rg-redline.com/shop/',image:'https://rg-redline.com/wp-content/plugins/woocommerce/assets/images/placeholder.png',price:'₹'+(1999+i*1250).toLocaleString('en-IN'),price_value:1999+i*1250,stock:i===3?'Currently out of stock':'In stock',in_stock:i!==3,action:i===2?'Choose options':'View equipment'}));
window.fetch=async(url,options)=>{if(!String(url).includes('/rgwl-demo/'))throw Error('Preview network request blocked');const ids=JSON.parse(options.body).ids;return {ok:true,json:async()=>({products:demoProducts.filter(x=>ids.includes(x.id))})}};
function demoReset(){for(let i=0;i<6;i++)localStorage.removeItem('rg-redline-wishlist-demo-v1:item:'+(101+i));}
if(!sessionStorage.getItem('rgwl-demo-started')){demoReset();for(let i=0;i<6;i++)localStorage.setItem('rg-redline-wishlist-demo-v1:item:'+(101+i),String(Date.now()+i));sessionStorage.setItem('rgwl-demo-started','1');}
'''
extra='''<div class="demo-bar">INTERFACE PREVIEW · demonstration products only · not the live catalog <button onclick="demoReset();location.reload()">View empty state</button><button onclick="sessionStorage.removeItem('rgwl-demo-started');location.reload()">Reset demo</button></div>'''
base='body{margin:0;padding:26px;background:#080c0f}.screen-reader-text{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(1px,1px,1px,1px)}.demo-bar{max-width:1290px;margin:0 auto 18px;padding:12px;border:1px solid #31505e;color:#8faebb;font:11px/1.6 system-ui;display:flex;gap:12px;align-items:center;flex-wrap:wrap}.demo-bar button{background:#16303c;color:#a3e6f8;border:1px solid #3d697c;border-radius:4px;padding:8px;cursor:pointer}@media(max-width:600px){body{padding:10px}}'
html='<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>REDLINE Wishlist · interface preview</title><style>'+base+css+'</style></head><body>'+extra+body+'<script>'+fixture+preview_js+'</script></body></html>'
(root/'build/RG-REDLINE-Wishlist-Preview.html').write_text(html)
# Exact rendered candidate for the stability guard (same view/styles/runtime, no fake catalog).
(root/'build/wishlist-candidate.html').write_text('<!doctype html><html lang="en"><meta name="viewport" content="width=device-width,initial-scale=1"><style>'+css+'</style>'+body+'<script>'+js+'</script></html>')
with zipfile.ZipFile(root/'build/rg-redline-wishlist-1.0.0.zip','w',zipfile.ZIP_DEFLATED) as z:
 for p in sorted(plugin.rglob('*')):
  if p.is_file():z.write(p,p.relative_to(root))
manifest={'version':'1.0.0','files':{str(p.relative_to(root)):hashlib.sha256(p.read_bytes()).hexdigest() for p in sorted(plugin.rglob('*')) if p.is_file()},'zip_sha256':hashlib.sha256((root/'build/rg-redline-wishlist-1.0.0.zip').read_bytes()).hexdigest()}
(root/'build/manifest.json').write_text(json.dumps(manifest,indent=2)+'\n')
print('ZIP', (root/'build/rg-redline-wishlist-1.0.0.zip').stat().st_size,'bytes; preview',len(html.encode()),'bytes')
