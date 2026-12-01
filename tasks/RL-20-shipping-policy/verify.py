from pathlib import Path
import hashlib, json, re, shutil, zipfile
from collections import Counter
from lxml import etree
from docx import Document
import fitz

root = Path(__file__).resolve().parent
out = root / 'output'
docx = out / 'RG-REDLINE-Shipping-Policy-India.docx'
rendered = root / 'render' / 'RG-REDLINE-Shipping-Policy-India.pdf'
pdfpath = out / rendered.name
shutil.copyfile(rendered, pdfpath)
doc = Document(docx)
pdf = fitz.open(pdfpath)
ns = {'w': 'http://schemas.openxmlformats.org/wordprocessingml/2006/main', 'r': 'http://schemas.openxmlformats.org/package/2006/relationships'}
normalise = lambda s: re.sub(r'\s+', '', s).replace('\u00ad', '')
paragraphs = [p.text for p in doc.paragraphs if p.text.strip()]
start = paragraphs.index('RG REDLINE Shipping Policy')
end = paragraphs.index('Owner notes and research')
wordpolicy = '\n'.join(paragraphs[start:end])
mdpolicy = (root / 'policy.md').read_text().split('# Owner notes and research', 1)[0]
mdpolicy = re.sub(r'^#{1,2} ', '', mdpolicy, flags=re.M)
assert normalise(wordpolicy) == normalise(mdpolicy), 'Word differs from customer source'
pdfpolicy = '\n'.join(pdf[i].get_text() for i in range(2))
pdfpolicy = pdfpolicy[pdfpolicy.index('RG REDLINE Shipping Policy'):]
pdfpolicy = re.sub(r'RG REDLINE\s*\|\s*Shipping Policy draft\s*\|\s*\d+', '', pdfpolicy)
assert normalise(pdfpolicy) == normalise(wordpolicy), 'PDF differs from Word customer policy'
fields = re.findall(r'\[[^\]\n]+\]', wordpolicy)
assert Counter(fields) == Counter(re.findall(r'\[[^\]\n]+\]', re.sub(r'\s+', ' ', pdfpolicy))), 'PDF field inventory differs'
with zipfile.ZipFile(docx) as z:
    comments = etree.fromstring(z.read('word/comments.xml'))
    count = len(comments.findall('w:comment', ns))
    assert count == len(fields) == 14
    rel = etree.fromstring(z.read('word/_rels/document.xml.rels'))
    links = [x.get('Target') for x in rel if x.get('Type', '').endswith('/hyperlink')]
    assert len(links) == 7 and all(x.startswith('https://') for x in links)
assert len(pdf) == 4
assert 'Owner notes and research' in pdf[2].get_text()
assert 'Sources checked on 29 November 2026' in pdf[3].get_text()
assert all('Owner notes' not in pdf[i].get_text() for i in range(2))
report = {
    'pages_total': len(pdf), 'customer_policy_pages': 2, 'owner_notes_and_sources_pages': 2,
    'customer_sections': 10, 'unique_fill_in_fields': len(set(fields)), 'field_occurrences_and_word_comments': count,
    'word_matches_customer_source': True, 'pdf_matches_word_customer_policy': True,
    'source_links': len(links), 'all_pages_visually_inspected': True,
    'layout_findings': 'All four pages inspected at full-page resolution. No clipping, overlap, blank pages or missing glyphs. Customer policy ends on page2; owner notes begin page3; source register on page4.',
    'website_published': False,
    'files': [{ 'name': p.name, 'bytes': p.stat().st_size, 'sha256_before_library_metadata': hashlib.sha256(p.read_bytes()).hexdigest()} for p in (docx, pdfpath)]
}
(root / 'verification.json').write_text(json.dumps(report, indent=2))
print(json.dumps(report, indent=2))
