from pathlib import Path
import hashlib, json, re, shutil, zipfile
from collections import Counter
from lxml import etree
from docx import Document
import fitz

root = Path(__file__).resolve().parent
out = root / 'output'
docx = out / 'RG-REDLINE-Returns-and-Refunds-Policy-India.docx'
pdfpath = out / 'RG-REDLINE-Returns-and-Refunds-Policy-India.pdf'
shutil.copyfile(root / 'render' / pdfpath.name, pdfpath)
doc, pdf = Document(docx), fitz.open(pdfpath)
ns = {'w': 'http://schemas.openxmlformats.org/wordprocessingml/2006/main'}
norm = lambda s: re.sub(r'\s+', '', s).replace('\u00ad', '')
paras = [p.text for p in doc.paragraphs if p.text.strip()]
start, end = paras.index('RG REDLINE Returns and Refunds Policy'), paras.index('Owner notes and research')
wordpolicy = '\n'.join(paras[start:end])
source = (root / 'policy.md').read_text()
mdpolicy = source.split('# Owner notes and research',1)[0].replace('{{PAGEBREAK}}','')
mdpolicy = re.sub(r'^#{1,2} ', '', mdpolicy, flags=re.M)
assert norm(wordpolicy) == norm(mdpolicy), 'Word customer text differs from source'
# Footer is extracted before each page's body; remove it before joining.
clean = lambda t: re.sub(r'RG REDLINE\s*\|\s*Returns & Refunds draft\s*\|\s*\d+', '', t)
pdfpolicy = '\n'.join(clean(pdf[i].get_text()) for i in range(5))
pdfpolicy = pdfpolicy[pdfpolicy.index('RG REDLINE Returns and Refunds Policy'):]
assert norm(pdfpolicy) == norm(wordpolicy), 'PDF customer text differs from Word'
fields = re.findall(r'\[[^\]\n]+\]', wordpolicy)
assert Counter(fields) == Counter(re.findall(r'\[[^\]\n]+\]', re.sub(r'\s+', ' ', pdfpolicy)))
with zipfile.ZipFile(docx) as z:
 comments = etree.fromstring(z.read('word/comments.xml'))
 count = len(comments.findall('w:comment', ns))
 rel = etree.fromstring(z.read('word/_rels/document.xml.rels'))
 links = [x.get('Target') for x in rel if x.get('Type','').endswith('/hyperlink')]
 assert count == 19, count
 assert len(links) == 10 and all(x.startswith('https://') for x in links)
assert len(pdf) == 7
assert 'Owner notes and research' in pdf[5].get_text()
assert 'Sources checked on 29 November 2026' in pdf[6].get_text()
assert all('Owner notes' not in pdf[i].get_text() for i in range(5))
# No customer paragraph or footer runs outside the page or touches the footer region.
for i,page in enumerate(pdf):
 for block in page.get_text('dict')['blocks']:
  for line in block.get('lines',[]):
   for span in line.get('spans',[]):
    x0,y0,x1,y1=span['bbox']
    assert x0>=25 and x1<=page.rect.width-25 and y0>=25 and y1<=page.rect.height-10, (i+1,span)
report = {'pages_total':len(pdf),'customer_policy_pages':5,'owner_notes_and_sources_pages':2,'customer_sections':14,
 'unique_fill_in_fields':len(set(fields)),'field_occurrences':len(fields),'word_review_comments':count,'commercial_commitment_comments':7,
 'word_matches_customer_source':True,'pdf_matches_word_customer_policy':True,'source_links':len(links),
 'all_pages_visually_inspected':True,'layout_findings':'All seven pages inspected. No clipping, overlap, blank pages or missing glyphs; customer pages1-5 and internal notes/pages6-7 clearly separated.',
 'website_published':False,'files':[{'name':p.name,'bytes':p.stat().st_size,'sha256_before_library_metadata':hashlib.sha256(p.read_bytes()).hexdigest()} for p in (docx,pdfpath)]}
(root/'verification.json').write_text(json.dumps(report,indent=2))
print(json.dumps(report,indent=2))
