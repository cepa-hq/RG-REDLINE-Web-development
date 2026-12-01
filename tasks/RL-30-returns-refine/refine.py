from pathlib import Path
from lxml import etree,html
import re,json,hashlib
R=Path(__file__).resolve().parent
s=(R/'before-page9.html').read_text();assert hashlib.sha256(s.encode()).hexdigest()=='3decbf5ecda36316a0ac8b98f019e9f9028ce9ffc35b1f87b331a25eca84fbc5'
svg=re.search(r'<svg class="rr-journey-svg".*?</svg>',s,re.S).group(0)
d=etree.fromstring(svg.encode());ns={'s':'http://www.w3.org/2000/svg'}
house='''<g xmlns="http://www.w3.org/2000/svg" class="rr-customer-station">
 <ellipse cx="160" cy="302" rx="100" ry="24" fill="#000" opacity=".55"/>
 <path d="m64 283 95-39 102 40v16l-101 40-96-40Z" fill="#122019" stroke="#759887" stroke-opacity=".5"/>
 <path d="m64 283 95-39 102 40-101 40Z" fill="url(#rr-front)" stroke="#b3d1bf" stroke-opacity=".45"/>
 <path d="m77 290 83 32 86-34" stroke="#9ee0b7" fill="none"/>
 <path d="M105 206h111v88H105Z" fill="#82978b" stroke="#bacbbd"/>
 <path d="m216 206 22-16v91l-22 13Z" fill="#3c5546" stroke="#7b9d86"/>
 <path d="M198 157v-30h18v47Z" fill="#789180" stroke="#b0c4b4"/>
 <path d="M193 128v-9h28v9Z" fill="url(#rr-metal)"/>
 <path d="m82 207 78-78 87 78-14 11-73-63-67 63Z" fill="#384b40" stroke="#c1d3c6" stroke-width="1.4" stroke-linejoin="round"/>
 <path d="m93 208 67-64 73 64" fill="none" stroke="#b2cdbb" stroke-width="2"/>
 <path d="m105 207 55-53 56 53Z" fill="#aec0ae"/>
 <rect x="144" y="177" width="32" height="27" rx="7" fill="#223d2c" stroke="#b6d4bf" stroke-width="2"/>
 <path d="M160 178v25m-15-13h30" stroke="#b6d4bf" stroke-width="2"/>
 <rect x="145" y="246" width="32" height="48" rx="6" fill="#203d2a" stroke="#bad0bd"/>
 <rect x="151" y="252" width="20" height="21" rx="3" fill="#87ab91" opacity=".65"/>
 <path d="M169 278v4" stroke="#d0e2c9" stroke-width="2" stroke-linecap="round"/>
 <path d="m96 238 64-40 65 40v8H96Z" fill="url(#rr-metal)" stroke="#c6d6c7" stroke-linejoin="round"/>
 <path d="m111 235 49-30 49 30Z" fill="#3d5b46"/>
 <g fill="url(#rr-metal)" stroke="#c8d8cb" stroke-width=".7">
  <rect x="105" y="245" width="16" height="8" rx="2"/><rect x="108" y="253" width="10" height="41" rx="2"/><rect x="104" y="294" width="18" height="7" rx="2"/>
  <rect x="199" y="245" width="16" height="8" rx="2"/><rect x="202" y="253" width="10" height="41" rx="2"/><rect x="198" y="294" width="18" height="7" rx="2"/>
 </g>
 <path d="M131 299h59v7h-59Zm-7 7h73v7h-73Z" fill="#788e7b" stroke="#b8cfbc" stroke-width=".6"/>
</g>'''
old=d.xpath('.//s:g[@class="rr-customer-station"]',namespaces=ns)[0];old.getparent().replace(old,etree.fromstring(house.encode()))
for node in d.xpath('.//*[@class="rr-node-halo rr-node-halo-customer" or @class="rr-node-halo rr-node-halo-warehouse" or @class="rr-arrival-ring rr-arrival-customer" or @class="rr-arrival-ring rr-arrival-warehouse" or @transform="translate(400 285)"]'):
 node.getparent().remove(node)
for node in d.xpath('.//s:ellipse[@cx="400" and @cy="288"]',namespaces=ns):node.getparent().remove(node)
left=d.xpath('.//s:g[@class="rr-notepad rr-notepad-customer"]',namespaces=ns)[0];outer=left.getparent();outer.getparent().remove(outer)
# Anchor warehouse checklist directly below the warehouse; only it remains.
note=d.xpath('.//s:g[@class="rr-notepad rr-notepad-warehouse"]',namespaces=ns)[0];note.getparent().set('transform','translate(640 431)')
for cx,label in [(160,'Your Home'),(640,'Warehouse')]:
 tag=etree.SubElement(d,'{'+ns['s']+'}g',{'class':'rr-name-tag'})
 etree.SubElement(tag,'{'+ns['s']+'}rect',{'x':str(cx-82),'y':'337','width':'164','height':'30','rx':'10','fill':'#102018','stroke':'#89b49a','stroke-opacity':'.5'})
 text=etree.SubElement(tag,'{'+ns['s']+'}text',{'x':str(cx),'y':'358','text-anchor':'middle','fill':'#c7ddcf','font-size':'21','font-weight':'500'})
 text.text=label
motion=d.xpath('.//s:animateMotion',namespaces=ns)[0];motion.set('dur','14s')
new=etree.tostring(d,encoding='unicode')
s=s.replace(svg,new)
s=s.replace('18s','14s').replace('<span>Customer<small>Here to help you</small></span>','<span>Your Home<small>Your journey starts here</small></span>')
extra='''
/* RL-30: one arrival-only warehouse checklist; buildings pop at their own arrival. */
#rg-returns .rr-customer-station,#rg-returns .rr-warehouse-station{transform-box:fill-box;transform-origin:50% 85%;will-change:transform}
#rg-returns .rr-customer-station{animation:rr-home-arrival 14s ease-in-out infinite}
#rg-returns .rr-warehouse-station{animation:rr-warehouse-arrival 14s ease-in-out infinite}
#rg-returns .rr-notepad-warehouse{opacity:0;animation:rr-note-arrival 14s ease-in-out infinite}
#rg-returns .rr-note-tick-w1{animation:rr-arrival-tick-one 14s ease-in-out infinite}
#rg-returns .rr-note-tick-w2{animation:rr-arrival-tick-two 14s ease-in-out infinite}
@keyframes rr-home-arrival{0%,88%,98%,100%{transform:scale(1) translateY(0)}91%{transform:scale(1.055) translateY(-5px)}95%{transform:scale(.99) translateY(1px)}}
@keyframes rr-warehouse-arrival{0%,43%,54%,100%{transform:scale(1) translateY(0)}46%{transform:scale(1.055) translateY(-5px)}50%{transform:scale(.99) translateY(1px)}}
@keyframes rr-note-arrival{0%,43.9%{opacity:0;transform:translateY(12px) scale(.9)}46%,66%{opacity:1;transform:translateY(0) scale(1)}73%,100%{opacity:0;transform:translateY(7px) scale(.97)}}
@keyframes rr-arrival-tick-one{0%,47%{stroke-dashoffset:30;opacity:0}51%,67%{stroke-dashoffset:0;opacity:1}73%,100%{stroke-dashoffset:30;opacity:0}}
@keyframes rr-arrival-tick-two{0%,51%{stroke-dashoffset:30;opacity:0}55%,67%{stroke-dashoffset:0;opacity:1}73%,100%{stroke-dashoffset:30;opacity:0}}
@media(prefers-reduced-motion:reduce){#rg-returns .rr-customer-station,#rg-returns .rr-warehouse-station,#rg-returns .rr-notepad-warehouse,#rg-returns .rr-note-tick{animation:none!important;transform:none!important}#rg-returns .rr-notepad-warehouse{opacity:0}}
'''
s=s.replace('</style>',extra+'</style>',1)
s=re.sub(r'<div class="rr-scene-labels">.*?</div>','',s,count=1,flags=re.S)
s=s.replace('notepads with arrival ticks, rings','warehouse notepad with arrival ticks')
(R/'returns-native-block.html').write_text(s);(R/'journey.svg').write_text(new);(R/'refinement.css').write_text(extra)
doc=html.fromstring(s);actual=[''.join(x.itertext()) for x in doc.xpath('//*[@data-policy-text]')];assert actual==json.loads((R/'expected-policy.json').read_text())
assert len(doc.xpath('//*[contains(@class,"rr-notepad ")]'))==1
assert not doc.xpath('//*[contains(@class,"rr-arrival-ring") or contains(@class,"rr-notepad-customer")]')
assert 'Customer<small>' not in s
js=re.search(r'<script>(.*?)</script>',s,re.S).group(1);(R/'page.js').write_text(js)
report={'before_sha256':hashlib.sha256((R/'before-page9.html').read_bytes()).hexdigest(),'after_sha256':hashlib.sha256(s.encode()).hexdigest(),'bytes':len(s.encode()),'policy_elements_unchanged':len(actual),'TODOs':s.count('TODO RL-28 RETURNS INCOMPLETE:'),'cycle_seconds':14,'notepads':1,'human_removed':True,'two_pillar_house':True,'labels':['Your Home','Warehouse'],'circle_effects_removed':True,'notepad_appears_at_percent':44,'first_tick_begins_at_percent':47,'second_tick_begins_at_percent':51,'settings_changed':[]}
(R/'verification.json').write_text(json.dumps(report,indent=2));print(json.dumps(report,indent=2))
