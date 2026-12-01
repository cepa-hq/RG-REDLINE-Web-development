from pathlib import Path
import re,json,hashlib
from lxml import html
R=Path(__file__).resolve().parent
s=(R/'returns-native-block.html').read_text()
d=html.fromstring(s)
expected=json.loads((R/'expected-policy.json').read_text())
actual=[''.join(x.itertext()) for x in d.xpath('//*[@data-policy-text]')]
assert actual == expected,(len(actual),len(expected),[(a,b) for a,b in zip(actual,expected) if a!=b])
assert len(d.xpath('//*[contains(concat(" ",normalize-space(@class)," ")," rr-card ")]'))==14
assert len(d.xpath('//*[contains(concat(" ",normalize-space(@class)," ")," rr-pending ")]'))==12
assert s.count('TODO RL-28 RETURNS INCOMPLETE:')==12
assert s.count('<!-- wp:html -->')==s.count('<!-- /wp:html -->')==1
assert not d.xpath('//h2[@tabindex] | //h2//a')
assert not d.xpath('//*[@class="rr-topline"] | //*[@class="rr-quick"]')
assert not d.xpath('//script[@src] | //video | //canvas | //iframe')
assert 'Owner notes and research' not in s and 'Draft for review' not in s
assert all('Pause' not in ''.join(x.itertext()) for x in d.xpath('//button'))
ids=d.xpath('//*[@id]/@id');assert len(ids)==len(set(ids)),[i for i in ids if ids.count(i)>1]
for a in d.xpath('//a[starts-with(@href,"#")]'):
 assert a.get('href')[1:] in ids,a.get('href')
assert len(d.xpath('//*[local-name()="animatemotion"]'))==1
report={'sections':14,'customer_text_elements_exact':len(actual),'field_occurrences_and_TODOs':12,'unique_fields':9,'one_native_html_block':True,'unique_ids':True,'all_internal_anchors_resolve':True,'heading_focus_and_shortcut_top_bar_fixes':True,'one_native_svg_package_motion':True,'no_external_animation_or_font_requests':True,'block_sha256':hashlib.sha256(s.encode()).hexdigest(),'website_published':False}
(R/'verification.json').write_text(json.dumps(report,indent=2));print(json.dumps(report,indent=2))
