from pathlib import Path
from docx import Document
from docx.oxml.ns import qn
import html,json,re,hashlib,sys

ROOT=Path(__file__).parent
SOURCE=Path(sys.argv[1]) if len(sys.argv)>1 else ROOT.parent/'redline-privacy-policy/output/RG-REDLINE-Privacy-Policy-India.docx'
assert hashlib.sha256(SOURCE.read_bytes()).hexdigest()=='3a2dc404d0ef36db31d064a58fdb2a7a8ce133c575123ca5fc7331c22fc18ab9'
doc=Document(SOURCE)
items=[];inside=False
for el in doc.element.body:
 if el.tag==qn('w:p'):
  text=''.join(el.xpath('.//w:t/text()'))
  if text=='Part One Customer privacy policy':inside=True;continue
  if text=='Part Two Owner completion and legal research':break
  if inside and text.strip():items.append(('p',el,text))
 elif inside and el.tag==qn('w:tbl'):items.append(('table',el,None))
sections=[];meta=[];expected=[];fields=[]
def inline(el):
 out=''
 for run in el.xpath('.//w:r'):
  text=''.join(run.xpath('.//w:t/text()'))
  if not text:continue
  t=html.escape(text)
  b=run.find('./'+qn('w:rPr')+'/'+qn('w:b'))
  out+=('<strong>'+t+'</strong>') if b is not None and b.get(qn('w:val'),'true') not in ('0','false') else t
 out=re.sub(r'\[[^\]]+\]',lambda m:'<span class="rp-pending">'+m[0]+'</span>',out)
 out=out.replace('https://rg-redline.com','<a href="https://rg-redline.com/">https://rg-redline.com</a>')
 return out
def para(el,text):
 expected.append({'type':'p','text':text})
 comments=''
 for field in re.findall(r'\[[^\]]+\]',text):
  fields.append(field)
  comments+='<!-- TODO RL-18 PRIVACY INCOMPLETE: Complete '+html.escape(field)+' and verify against actual business/service practices before official search launch. -->\n'
 return comments+'<p>'+inline(el)+'</p>'
for kind,el,text in items:
 if kind=='p':
  m=re.match(r'^(\d+) (.+)$',text)
  if m:
   expected.append({'type':'h2','text':text});sections.append({'n':int(m[1]),'title':m[2],'heading':text,'html':''})
  elif not sections:meta.append(para(el,text))
  else:sections[-1]['html']+=para(el,text)
 else:
  rows=el.xpath('./w:tr');table='<div class="rp-retention"><table><thead>'
  for i,row in enumerate(rows):
   if i==1:table+='</thead><tbody>'
   table+='<tr>'
   for cell in row.xpath('./w:tc'):
    tag='th' if i==0 else 'td'
    table+='<'+tag+(' scope="col"' if i==0 else '')+'>'
    for p in cell.xpath('./w:p'):
     txt=''.join(p.xpath('.//w:t/text()'))
     expected.append({'type':tag,'text':txt})
     for field in re.findall(r'\[[^\]]+\]',txt):
      fields.append(field);table+='<!-- TODO RL-18 PRIVACY INCOMPLETE: Complete '+html.escape(field)+' and verify approved retention before official search launch. -->'
     table+=inline(p)
    table+='</'+tag+'>'
   table+='</tr>'
  table+='</tbody></table></div>';sections[-1]['html']+=table
assert len(sections)==26 and len(set(fields))==55
if (ROOT/'privacy-native-block.html').exists():
 # The canonical export already contains the exact approved font and weighted geometry.
 reference=(ROOT/'privacy-native-block.html').read_text()
 font=re.search(r'src:url\((data:font/woff;base64,[^)]+)\)',reference).group(1)
 wordmark=re.search(r'<svg[^>]*class="rp-wordmark".*?</svg>',reference,re.S).group(0)
else:
 about=(ROOT.parent/'redline-continuous-motion/page19-native-block.html').read_text()
 font=re.search(r'src:url\((data:font/woff;base64,[^)]+)\)',about).group(1)
 symbol=re.search(r'<symbol[^>]+id="rg-weighted".*?</symbol>',about,re.S).group(0)
 wordmark=re.search(r'<svg[^>]*class="rg-wordmark".*?</svg>',about,re.S).group(0)
 wordmark=re.sub(r'\s(?:width|height)="[^"]*"','',wordmark).replace('class="rg-wordmark"','class="rp-wordmark"')
 wordmark=wordmark.replace('<use href="#rg-weighted"/>',re.sub(r'^<symbol[^>]*>|</symbol>$','',symbol))
def nav(desktop):
 return '<div data-nav-pane><div class="rp-nav-top">'+('<div class="rp-nav-title">Sections <span data-counter>01 / 26</span></div>' if desktop else '')+'''<label class="rp-searchbox"><span class="rp-sr">Find a section</span><svg viewBox="0 0 20 20" aria-hidden="true"><circle cx="8.5" cy="8.5" r="5.2"/><path d="m12.5 12.5 4.3 4.3"/></svg><input class="rp-search" type="search" placeholder="Find a section" autocomplete="off" spellcheck="false"></label><span class="rp-sr" data-search-result role="status"></span></div><nav aria-label="Privacy sections"><ol class="rp-nav-list">'''+''.join('<li><a href="#privacy-'+str(s['n'])+'" data-section-link><span class="rp-nav-no" aria-hidden="true">'+str(s['n']).zfill(2)+'</span><span>'+html.escape(s['title'])+'</span><i aria-hidden="true"></i></a></li>' for s in sections)+'''<li data-empty class="rp-empty" hidden>No matching sections.</li></ol></nav></div>'''
cards=''.join('<section class="rp-card" id="privacy-'+str(s['n'])+'" aria-labelledby="privacy-heading-'+str(s['n'])+'"><span class="rp-card-edge" aria-hidden="true"></span><span class="rp-card-index" aria-hidden="true">'+str(s['n']).zfill(2)+'</span><h2 id="privacy-heading-'+str(s['n'])+'" tabindex="-1">'+html.escape(s['heading'])+'</h2>'+s['html']+'</section>\n' for s in sections)
art=(ROOT/'shield-art.html').read_text()
quick=''.join('<a href="#privacy-'+str(n)+'" data-section-link class="rp-jump"><span class="rp-jump-number" aria-hidden="true">'+str(n).zfill(2)+'</span><span>'+html.escape(sections[n-1]['title'])+'</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>' for n in (12,21,25))
comment='''<!--
RG REDLINE PRIVACY POLICY PAGE / RL-18 / INCOMPLETE BUSINESS FIELDS
Publish only Part One customer policy from the approved review Word document.
Owner explicitly authorises this page while bracketed fields remain unfinished.
DO NOT remove search discouragement or submit this page for indexing until legal identity,
privacy/grievance contacts, actual providers/features, cookies, retention, international
processing, request controls and approved effective date/version are completed and reviewed.
Each unfinished field has a local TODO. Part Two and document cover/owner instructions are excluded.
The shield/data artwork is decorative: it is not live telemetry, a certification,
a claim of end-to-end encryption, or a guarantee against a breach.
Continuous decorative motion is the owner default; no pause/resume UI or toggle state.
This comment is a reminder, not an indexing control. Site-wide noindex is retained.
-->
'''
body=comment+'''<div id="rg-privacy"><a class="rp-skip" href="#privacy-policy">Skip to privacy policy</a><div class="rp-topline" role="progressbar" aria-label="Page reading progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div class="rp-fill"></div></div><div class="rp-ambient" aria-hidden="true"><i></i><i></i><svg viewBox="0 0 1500 1100" preserveAspectRatio="xMidYMid slice"><g><path d="M0 200h230l85 85h280l90-90h480l110 110h225"/><path d="M0 730h190l130-130h315l130 130h500l100-100h135"/><path d="M1500 450h-190l-80-80H930l-75 75H580l-95-95H0"/><path d="M0 950h420l85-85h365l60 60h570"/><path d="M0 90h480l140 140h200l100-100h580"/></g></svg></div><header class="rp-bar"><div class="rp-wrap rp-bar-inner"><a class="rp-brand" href="https://rg-redline.com/" aria-label="RG REDLINE home">'''+wordmark+'''<span class="rp-redline">REDLINE</span></a><div class="rp-tools"><a class="rp-bar-link" href="https://rg-redline.com/about/">About</a><a class="rp-bar-link" href="https://rg-redline.com/terms-and-conditions/">Terms</a><button class="rp-control rp-mobile-toggle" type="button" aria-haspopup="dialog" aria-controls="rp-section-dialog" aria-expanded="false">Sections<svg viewBox="0 0 16 16" aria-hidden="true"><path d="m4 6 4 4 4-4"/></svg></button></div></div><i class="rp-header-light" aria-hidden="true"></i></header><div class="rp-wrap"><section class="rp-hero" aria-labelledby="privacy-title"><div class="rp-hero-copy"><span class="rp-title-line" aria-hidden="true"></span><h1 id="privacy-title" tabindex="-1">Privacy Policy</h1><div class="rp-meta" data-policy-meta>'''+''.join(meta)+'''</div><a class="rp-read" href="#privacy-1" data-section-link>Read the policy<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 3v14m-5-5 5 5 5-5"/></svg></a><div class="rp-hero-rules" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div></div>'''+art+'''</section><nav class="rp-quick" aria-label="Quick privacy sections">'''+quick+'''</nav><div class="rp-layout"><aside class="rp-aside" id="privacy-sections">'''+nav(True)+'''</aside><main class="rp-cards" id="privacy-policy" aria-label="Privacy Policy">'''+cards+'''</main></div><footer class="rp-footer"><a class="rp-brand" href="https://rg-redline.com/" aria-label="RG REDLINE home">'''+wordmark+'''<span class="rp-redline">REDLINE</span></a><div><a href="https://rg-redline.com/about/">About</a><a href="https://rg-redline.com/terms-and-conditions/">Terms and Conditions</a><a href="#privacy-title" data-top>Back to top</a></div></footer></div><button class="rp-reader" type="button" aria-label="Back to top. Page reading progress 0 percent"><svg class="rp-ring" viewBox="0 0 16 16" aria-hidden="true"><circle cx="8" cy="8" r="6"/><circle class="rp-ring-fill" cx="8" cy="8" r="6"/></svg><span><span data-percent>0%</span> read</span><svg class="rp-up" viewBox="0 0 16 16" aria-hidden="true"><path d="M8 13V3m-4 4 4-4 4 4"/></svg></button><dialog class="rp-dialog" id="rp-section-dialog" aria-labelledby="rp-dialog-title"><div class="rp-dialog-head"><b id="rp-dialog-title">Sections</b><button class="rp-control" type="button" data-close aria-label="Close section navigator"><svg viewBox="0 0 16 16" aria-hidden="true"><path d="m4 4 8 8m0-8-8 8"/></svg></button></div>'''+nav(False)+'''</dialog></div>'''
css=(ROOT/'page.css').read_text().replace('__FONT__',font)
js=(ROOT/'page.js').read_text();assert '&&' not in js
block='<!-- wp:html -->\n<style>'+css+'</style>\n'+body+'\n<script>'+js+'</script>\n<!-- /wp:html -->'
(ROOT/'privacy-native-block.html').write_text(block)
standalone='<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Privacy Policy | RG REDLINE</title><style>body{margin:0;background:#000}'+css+'</style></head><body class="page-id-3">'+body+'<script>'+js+'</script></body></html>'
(ROOT/'RG-REDLINE-Privacy-Policy.html').write_text(standalone)
(ROOT/'expected-policy.json').write_text(json.dumps(expected,ensure_ascii=False,indent=2))
(ROOT/'pending-fields.json').write_text(json.dumps(fields,indent=2))
manifest={'page_id':3,'slug':'privacy-policy','template':'page-no-title','source_docx_sha256':hashlib.sha256(SOURCE.read_bytes()).hexdigest(),'sections':26,'policy_text_elements':len(expected),'pending_fields':len(fields),'pending_unique':len(set(fields)),'block_sha256':hashlib.sha256(block.encode()).hexdigest(),'block_bytes':len(block.encode()),'js_sha256':hashlib.sha256(js.encode()).hexdigest(),'font':'Exo 2','headings':'Brushed Silver #C4C8CD','external_libraries':0,'continuous_js_loops':0,'settings_changes':[]}
(ROOT/'manifest.json').write_text(json.dumps(manifest,indent=2));print(json.dumps(manifest,indent=2))
