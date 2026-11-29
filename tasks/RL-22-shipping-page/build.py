from pathlib import Path
from docx import Document
from docx.oxml.ns import qn
import html,json,re,hashlib

ROOT=Path(__file__).resolve().parent
SOURCE=ROOT.parent/'redline-shipping-policy/output/RG-REDLINE-Shipping-Policy-India.docx'
assert hashlib.sha256(SOURCE.read_bytes()).hexdigest()=='c41542748d5639b2606448663b0a27e7260e24de6ea8c6f491de2da399393a67'
doc=Document(SOURCE)
items=[];inside=False
for p in doc.paragraphs:
 if p.text=='RG REDLINE Shipping Policy':inside=True;continue
 if p.text=='Owner notes and research':break
 if inside and p.text.strip() and not p.text.startswith('Draft for review'):items.append(p.text)

changes=[]
for i,t in enumerate(items):
 if '[DELIVERY AREA]' in t:
  items[i]=t.replace('We ship to [DELIVERY AREA].','We ship to courier-serviceable PIN codes across India, including Andaman and Nicobar and Lakshadweep.')
  changes.append({'reason':'Owner current instruction confirms India-wide scope including island territories; PIN-code and product restrictions retained.','before':t,'after':items[i]})
transport='We ship using flight cargo where permitted for the product and destination, with courier delivery for the final journey. Battery restrictions or route availability may require surface transport.'
sections=[];meta=[];intro=[];expected=[];fields=[]
def para(t):
 expected.append({'type':'p','text':t})
 comments=''
 for field in re.findall(r'\[[^\]]+\]',t):
  fields.append(field)
  comments+='<!-- TODO RL-22 SHIPPING INCOMPLETE: Complete '+html.escape(field)+' and verify actual operations before official search launch. -->\n'
 safe=html.escape(t)
 safe=re.sub(r'\[[^\]]+\]',lambda m:'<span class="rs-pending">'+m[0]+'</span>',safe)
 return comments+'<p>'+safe+'</p>'
for t in items:
 m=re.match(r'^(\d+) (.+)$',t)
 if m:
  sections.append({'n':int(m[1]),'heading':t,'title':m[2],'html':''})
  expected.append({'type':'h2','text':t})
 elif not sections:
  target=meta if t.startswith('Effective date') else intro
  target.append(para(t))
 else:
  if sections[-1]['n']==3 and t.startswith('For in-stock'):
   sections[-1]['html']+=para(transport)
  sections[-1]['html']+=para(t)
assert len(sections)==10 and len(set(fields))==12
reference=(ROOT/'privacy-reference.html').read_text() if (ROOT/'privacy-reference.html').exists() else (ROOT/'shipping-native-block.html').read_text().replace('rs-wordmark','rp-wordmark')
font=re.search(r'src:url\((data:font/woff;base64,[^)]+)\)',reference).group(1)
wordmark=re.search(r'<svg[^>]*class="rp-wordmark".*?</svg>',reference,re.S).group(0).replace('rp-wordmark','rs-wordmark')
def brand():return '<a class="rs-brand" href="https://rg-redline.com/" aria-label="RG REDLINE home">'+wordmark+'<span class="rs-redline">REDLINE</span></a>'
def nav(desktop):
 return '<div data-nav-pane><div class="rs-nav-top">'+('<div class="rs-nav-title">Sections <span data-counter>01 / 10</span></div>' if desktop else '')+'''<label class="rs-searchbox"><span class="rs-sr">Find a section</span><svg viewBox="0 0 20 20" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.2"/><path d="m12.5 12.5 4.3 4.3"/></svg><input class="rs-search" type="search" placeholder="Find a section" autocomplete="off" spellcheck="false"></label><span class="rs-sr" data-search-result role="status"></span></div><nav aria-label="Shipping sections"><ol class="rs-nav-list">'''+''.join('<li><a href="#shipping-'+str(s['n'])+'" data-section-link><span class="rs-nav-no" aria-hidden="true">'+str(s['n']).zfill(2)+'</span><span>'+html.escape(s['title'])+'</span><i aria-hidden="true"></i></a></li>' for s in sections)+'''<li data-empty class="rs-empty" hidden>No matching sections.</li></ol></nav></div>'''
cards=''.join('<section class="rs-card" id="shipping-'+str(s['n'])+'" aria-labelledby="shipping-heading-'+str(s['n'])+'"><span class="rs-card-edge" aria-hidden="true"></span><span class="rs-card-index" aria-hidden="true">'+str(s['n']).zfill(2)+'</span><h2 id="shipping-heading-'+str(s['n'])+'" tabindex="-1">'+html.escape(s['heading'])+'</h2>'+s['html']+'</section>\n' for s in sections)
quick=''.join('<a href="#shipping-'+str(n)+'" data-section-link class="rs-jump"><span class="rs-jump-number" aria-hidden="true">'+str(n).zfill(2)+'</span><span>'+html.escape(sections[n-1]['title'])+'</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 7h12v11H6zM9 4h6v3H9z"/></svg></a>' for n in (1,3,10))
journey='''<div class="rs-journey" role="img" aria-label="Packing, flight cargo where permitted, and courier delivery"><div class="rs-journey-part"><svg viewBox="0 0 40 40" aria-hidden="true"><path d="m5 12 15-7 15 7v17l-15 7-15-7Zm0 0 15 7 15-7M20 19v17M12 9l15 7v7"/></svg><span class="rs-journey-text"><b>Prepared for transit</b><small>Protected and packed</small></span></div><div class="rs-journey-part rs-air-cargo"><svg viewBox="0 0 80 45" aria-hidden="true"><path d="m76 24-7-5-22-2L28 2h-8l12 16-17 1-6-9H3l5 14-5 13h6l7-9 17 1-9 14h8l17-14 23-1Z"/></svg><span class="rs-journey-text"><b>Flight cargo</b><small>Where the route and product permit</small></span></div><div class="rs-journey-part"><svg viewBox="0 0 40 40" aria-hidden="true"><path d="M3 10h21v19H3zm21 8h7l6 7v4H24M27 18v8h10"/><circle cx="11" cy="30" r="4"/><circle cx="31" cy="30" r="4"/></svg><span class="rs-journey-text"><b>To your address</b><small>Courier delivery for the final journey</small></span></div></div>'''
comment='''<!--
RG REDLINE SHIPPING POLICY / RL-22 / INCOMPLETE BUSINESS FIELDS
Customer policy from owner-approved Word draft. Owner notes/research/source register excluded.
Owner current instructions fill India coverage and add flight-cargo presentation; other wording retained.
TODO: Complete effective date, legal seller, shipping rates/COD, fulfilment timings/cut-off,
notifications, returns link and support/grievance contacts before official search launch.
All India means courier-serviceable PIN codes; no every-address or expedition-delivery guarantee.
Aircraft/routes/coverage light are illustrative, not live tracking, actual hubs, guaranteed flights or a carrier contract.
Battery/product/carrier restrictions and possible surface transport remain explicit.
Map derived from DataMeet india-composite.geojson, source-declared CC0; all80parts retained,
including49Andaman/Nicobar and14Lakshadweep polygons. Full provenance in task source.
Continuous decorative movement by default, no pause/resume UI; independent OS reduced motion respected.
Keep site-wide search discouragement. This comment alone is not an indexing control.
-->
'''
body=comment+'''<div id="rg-shipping"><a class="rs-skip" href="#shipping-policy">Skip to shipping policy</a><div class="rs-topline" role="progressbar" aria-label="Page reading progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div class="rs-fill"></div></div><div class="rs-ambient" aria-hidden="true"><i></i><i></i></div><header class="rs-bar"><div class="rs-wrap rs-bar-inner">'''+brand()+'''<div class="rs-tools"><a class="rs-bar-link" href="https://rg-redline.com/about/">About</a><a class="rs-bar-link" href="https://rg-redline.com/privacy-policy/">Privacy</a><button class="rs-control rs-mobile-toggle" type="button" aria-haspopup="dialog" aria-controls="rs-section-dialog" aria-expanded="false">Sections<svg viewBox="0 0 16 16" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg></button></div></div><i class="rs-header-light" aria-hidden="true"></i></header><div class="rs-wrap"><section class="rs-hero" aria-labelledby="shipping-title"><div class="rs-hero-copy"><span class="rs-title-line" aria-hidden="true"></span><span class="rs-eyebrow">INDIA · AIR CARGO</span><h1 id="shipping-title" tabindex="-1">Shipping Policy</h1><div class="rs-hero-statement">Across India.<br><span>Including the islands.</span></div><p class="rs-hero-description">We ship using flight cargo,<br> followed by courier delivery to your address.</p><p class="rs-hero-qualifier">For serviceable PIN codes. Product, carrier and route restrictions apply.</p><div class="rs-meta" data-policy-meta>'''+''.join(meta)+'''</div><a class="rs-read" href="#shipping-1" data-section-link>Read the shipping policy</a></div>'''+(ROOT/'map-art.html').read_text()+'''</section>'''+journey+'''<nav class="rs-quick" aria-label="Quick shipping sections">'''+quick+'''</nav><div class="rs-layout"><aside class="rs-aside" id="shipping-sections">'''+nav(True)+'''</aside><main class="rs-cards" id="shipping-policy" aria-label="Shipping Policy"><div class="rs-policy-intro" data-policy-intro>'''+''.join(intro)+'''</div>'''+cards+'''</main></div><footer class="rs-footer">'''+brand()+'''<div><a href="https://rg-redline.com/about/">About</a><a href="https://rg-redline.com/privacy-policy/">Privacy Policy</a><a href="https://rg-redline.com/terms-and-conditions/">Terms</a><a href="#shipping-title" data-top>Back to top</a></div></footer></div><button class="rs-reader" type="button" aria-label="Back to top. Page reading progress 0 percent"><svg class="rs-ring" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="8" r="6"/><circle class="rs-ring-fill" cx="8" cy="8" r="6"/></svg><span><span data-percent>0%</span> read</span><svg class="rs-up" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 13V3m-4 4 4-4 4 4"/></svg></button><dialog class="rs-dialog" id="rs-section-dialog" aria-labelledby="rs-dialog-title"><div class="rs-dialog-head"><b id="rs-dialog-title">Sections</b><button class="rs-control" type="button" data-close aria-label="Close section navigator"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="m4 4 8 8m0-8-8 8"/></svg></button></div>'''+nav(False)+'''</dialog></div>'''
css=(ROOT/'base.css').read_text().replace('__FONT__',font)+'\n'+(ROOT/'design.css').read_text()
js=(ROOT/'page.js').read_text();assert '&&' not in js
block='<!-- wp:html -->\n<style>'+css+'</style>\n'+body+'\n<script>'+js+'</script>\n<!-- /wp:html -->'
(ROOT/'shipping-native-block.html').write_text(block)
standalone='<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Shipping Policy | RG REDLINE</title><style>body{margin:0;background:#000}'+css+'</style></head><body class="page-id-28">'+body+'<script>'+js+'</script></body></html>'
(ROOT/'RG-REDLINE-Shipping-Policy.html').write_text(standalone)
(ROOT/'qa/dist/index.html').write_text(standalone)
(ROOT/'expected-policy.json').write_text(json.dumps(expected,ensure_ascii=False,indent=2))
(ROOT/'pending-fields.json').write_text(json.dumps(fields,indent=2))
(ROOT/'content-changes.json').write_text(json.dumps({'source_docx_sha256':hashlib.sha256(SOURCE.read_bytes()).hexdigest(),'changes':changes,'added_to_section_3':transport,'omitted_cover_only':'Draft for review prepared29November2026; document title replaced by page title','excluded':'Owner notes and research and source register'},ensure_ascii=False,indent=2))
manifest={'page_id':28,'slug':'shipping-policy','template':'page-no-title','sections':10,'policy_text_elements':len(expected),'pending_fields':len(fields),'pending_unique':len(set(fields)),'block_sha256':hashlib.sha256(block.encode()).hexdigest(),'block_bytes':len(block.encode()),'js_sha256':hashlib.sha256(js.encode()).hexdigest(),'font':'Exo 2','headings':'Brushed Silver #C4C8CD','external_animation_libraries':0,'continuous_js_animation_loops':0,'settings_changes':[]}
(ROOT/'manifest.json').write_text(json.dumps(manifest,indent=2));print(json.dumps(manifest,indent=2))
