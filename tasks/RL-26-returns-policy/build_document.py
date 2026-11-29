from pathlib import Path
import hashlib, json, re
from urllib.parse import urlparse
from docx import Document
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.opc.constants import RELATIONSHIP_TYPE as RT
import fitz

ROOT = Path(__file__).resolve().parent
if not (ROOT / 'weighted-logo.png').exists():
    vector = fitz.open(stream=(ROOT / 'weighted-logo.svg').read_bytes(), filetype='svg')
    logo_pdf = fitz.open('pdf', vector.convert_to_pdf())
    logo_pdf[0].get_pixmap(matrix=fitz.Matrix(2, 2), alpha=True).save(ROOT / 'weighted-logo.png')
(ROOT / 'output').mkdir(exist_ok=True)
source = (ROOT / 'policy.md').read_text()
policy, appendix = source.split('# Owner notes and research', 1)
commitments = {
 '30 calendar days': 'Proposed voluntary commercial return window. Confirm operational and financial approval before publication; this is not a general statutory cooling-off period.',
 'We cover arranged return shipping within India': 'Proposed free India returns, including change-of-mind. Confirm courier coverage and agreed self-shipping reimbursement workflow.',
 'within 5 business days': 'Proposed REDLINE initiation deadline. Confirm staffing and payment operations; bank credit time is separate. This is a service commitment, not an asserted universal legal deadline.',
 'We cover the arranged return and standard delivery of one exchange': 'Proposed one free ordinary exchange. Confirm cost and stock workflow before publication.',
 'we also refund any original standard delivery charge': 'Proposed whole-order standard-delivery refund, including ordinary change-of-mind. Confirm across checkout and payment operations.'
}
commercial_comments = 0
sources = json.loads((ROOT / 'sources.json').read_text())
fields = list(dict.fromkeys(re.findall(r'\[[^\]\n]+\]', policy)))
doc = Document()
sec = doc.sections[0]
sec.page_width, sec.page_height = Inches(8.5), Inches(11)
sec.top_margin, sec.bottom_margin = Inches(.65), Inches(.65)
sec.left_margin = sec.right_margin = Inches(.75)
sec.footer_distance = Inches(.28)
for name in ('Normal', 'Title', 'Subtitle', 'Heading 1', 'Heading 2', 'Heading 3'):
    st = doc.styles[name]
    st.font.name = 'Arial'
    st.font.color.rgb = RGBColor(0, 0, 0)
    for el in list(st._element.xpath('.//w:pBdr')):
        el.getparent().remove(el)
normal = doc.styles['Normal']
normal.font.size = Pt(11)
normal.paragraph_format.line_spacing = 1.05
normal.paragraph_format.space_after = Pt(6)
normal.paragraph_format.widow_control = True
for name, size, before, after in [('Title', 23, 5, 8), ('Heading 1', 19, 0, 10), ('Heading 2', 12, 11, 5)]:
    st = doc.styles[name]
    st.font.size = Pt(size)
    st.font.bold = True
    st.paragraph_format.space_before = Pt(before)
    st.paragraph_format.space_after = Pt(after)
    st.paragraph_format.keep_with_next = True
footer = sec.footer.paragraphs[0]
footer.alignment = WD_ALIGN_PARAGRAPH.RIGHT
r = footer.add_run('RG REDLINE  |  Returns & Refunds draft  |  ')
r.font.size = Pt(8)
r.font.color.rgb = RGBColor.from_string('5A6068')
fld = OxmlElement('w:fldSimple')
fld.set(qn('w:instr'), 'PAGE')
footer._p.append(fld)
comments = 0

def paragraph(text, note=False):
    global comments, commercial_comments
    p = doc.add_paragraph()
    for part in re.split(r'(\[[^\]\n]+\])', text):
        if not part:
            continue
        r = p.add_run(part)
        if note:
            r.font.size = Pt(10.5)
        elif part in fields:
            shade = OxmlElement('w:shd')
            shade.set(qn('w:fill'), 'FFF0C9')
            r._element.get_or_add_rPr().append(shade)
            doc.add_comment(runs=r, text='Complete and verify for REDLINE before customer publication. The policy remains incomplete while this field is unresolved. Confirm the actual business practice and make the checkout and related policies match.', author='RG REDLINE Review', initials='RG')
            comments += 1
    if not note:
        for key, comment in commitments.items():
            if key in text:
                run = next((r for r in p.runs if key in r.text), p.runs[0])
                doc.add_comment(runs=run, text=comment, author='RG REDLINE Review', initials='RG')
                commercial_comments += 1
    return p

def hyperlink(p, label, url):
    h = OxmlElement('w:hyperlink')
    h.set(qn('r:id'), p.part.relate_to(url, RT.HYPERLINK, is_external=True))
    run = OxmlElement('w:r')
    props = OxmlElement('w:rPr')
    color = OxmlElement('w:color')
    color.set(qn('w:val'), '323A44')
    props.append(color)
    underline = OxmlElement('w:u')
    underline.set(qn('w:val'), 'single')
    props.append(underline)
    sz = OxmlElement('w:sz')
    sz.set(qn('w:val'), '20')
    props.append(sz)
    run.append(props)
    t = OxmlElement('w:t')
    t.text = label
    run.append(t)
    h.append(run)
    p._p.append(h)

p = doc.add_paragraph()
p.paragraph_format.space_after = Pt(3)
p.add_run().add_picture(str(ROOT / 'weighted-logo.png'), width=Inches(1.65))
p = doc.add_paragraph('R E D L I N E')
p.paragraph_format.space_after = Pt(7)
p.runs[0].font.size = Pt(8)
p.runs[0].bold = True

is_appendix = False
for raw in source.splitlines():
    line = raw.strip()
    if not line:
        continue
    if line == '# Owner notes and research':
        doc.add_page_break()
        is_appendix = True
    if line == '{{PAGEBREAK}}':
        doc.add_page_break()
        continue
    if line == '{{SOURCES}}':
        for s in sources:
            p = doc.add_paragraph()
            p.paragraph_format.keep_with_next = True
            p.paragraph_format.space_after = Pt(2)
            hyperlink(p, s['id'] + '  ' + s['title'], s['url'])
            note = s['note']
            p = paragraph(note, note=True)
            p.paragraph_format.space_after = Pt(7)
        continue
    if line.startswith('# '):
        doc.add_paragraph(line[2:], style='Heading 1' if is_appendix else 'Title')
    elif line.startswith('## '):
        doc.add_paragraph(line[3:], style='Heading 2')
    else:
        p = paragraph(line, note=is_appendix)
        if line.startswith('Draft for review') or line.startswith('Effective date'):
            p.paragraph_format.space_after = Pt(3)
            for r in p.runs:
                r.font.size = Pt(9)
        if line.startswith('For internal completion'):
            p.runs[0].bold = True

doc.core_properties.title = 'RG REDLINE Returns and Refunds Policy'
doc.core_properties.subject = 'Customer-first India returns and refunds draft and owner research notes'
doc.core_properties.author = 'RG REDLINE'
doc.core_properties.keywords = 'REDLINE India returns refunds customer policy draft'
doc.core_properties.comments = ''
output = ROOT / 'output' / 'RG-REDLINE-Returns-and-Refunds-Policy-India.docx'
doc.save(output)
manifest = {'sections': len(re.findall(r'^## \d+\. ', policy, re.M)), 'policy_words': len(policy.split()), 'unique_fields': len(fields), 'field_occurrences': comments, 'commercial_review_comments': commercial_comments, 'fields': fields, 'docx_sha256': hashlib.sha256(output.read_bytes()).hexdigest(), 'draft': True, 'website_published': False}
(ROOT / 'pending-fields.json').write_text(json.dumps(manifest, indent=2))
print(json.dumps(manifest, indent=2))
