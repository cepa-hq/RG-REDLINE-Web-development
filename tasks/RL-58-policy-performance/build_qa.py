from pathlib import Path
import re,json
task=Path(__file__).parent;repo=task.parents[1]
header=re.search(r'<header\b.*?</header>',(repo/'tasks/RL-56-sticky-fix/assembled.html').read_text(),re.S)[0]
header=header.replace('#65edf6','#8bff83').replace('data-rgah-theme="cyan"','data-rgah-theme="green"').replace('redline-cyan.svg','redline-green.svg').replace('../../rg-redline-aperture-header/','https://rg-redline.com/wp-content/plugins/rg-redline-aperture-header/')
css=(repo/'rg-redline-aperture-header/assets/header.css').read_text().replace('url(exo2.woff)','url(https://rg-redline.com/wp-content/plugins/rg-redline-aperture-header/assets/exo2.woff)')
js=(repo/'rg-redline-aperture-header/assets/header.js').read_text()
docs={}
for name,id in [('Terms',21),('Privacy',3),('Shipping',28),('Returns',9)]:
    content=re.sub(r'<!--\s*/?wp:[^>]*-->','',(task/f'after/page-{id}.html').read_text())
    docs[name]='<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><style>body{margin:0;background:#000}'+css+'</style></head><body class="rgah-enabled page-id-'+str(id)+'">'+header+content+'<script>'+js+'</script></body></html>'
controls=''.join(f'<button data-width="{w}">{w}px</button>' for w in [320,375,390,430,768,1024])+'<button data-height="480">Short</button><button data-height="780">Tall</button><br>'+''.join(f'<button data-page="{n}">{n}</button>' for n in docs)
source='''<!-- wp:html --><style>body:has(#rl58qa)>#rgah-header,body:has(#rl58qa) .rgf-footer,body:has(#rl58qa) h1.wp-block-post-title{display:none!important}body:has(#rl58qa) .wp-site-blocks>main{padding:10px!important;max-width:none!important}#rl58qa button{font:14px sans-serif;padding:9px;margin:3px;background:#26333a;color:#fff;border:1px solid #567}#rl58-frame{display:block;border:0;max-width:100%;margin:10px 0;background:#000}</style><div id="rl58qa">'''+controls+'''<iframe id="rl58-frame" title="Policy performance candidate" style="width:375px;height:780px"></iframe></div><script>(()=>{const docs=DOCS;const root=document.getElementById('rl58qa'),f=document.getElementById('rl58-frame');root.addEventListener('click',e=>{const b=e.target.closest('button');if(!b)return;if(b.dataset.width)f.style.width=b.dataset.width+'px';if(b.dataset.height)f.style.height=b.dataset.height+'px';if(b.dataset.page)f.srcdoc=docs[b.dataset.page];});f.srcdoc=docs.Terms;})();</script><!-- /wp:html -->'''
source=source.replace('DOCS',json.dumps(docs).replace('&','\\u0026').replace('<','\\u003c').replace('>','\\u003e'))
(task/'diagnostic-content.html').write_text(source)
print(json.dumps(source))
