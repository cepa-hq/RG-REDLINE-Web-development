from pathlib import Path
import json,re
from docx import Document
from docx.shared import Inches,Pt,RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT,WD_CELL_VERTICAL_ALIGNMENT
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.opc.constants import RELATIONSHIP_TYPE as RT
import fitz

ROOT=Path(__file__).parent
if not (ROOT/'weighted-logo.png').exists():
 vector=fitz.open(stream=(ROOT/'weighted-logo.svg').read_bytes(),filetype='svg')
 logo_pdf=fitz.open('pdf',vector.convert_to_pdf())
 logo_pdf[0].get_pixmap(matrix=fitz.Matrix(2,2),alpha=True).save(ROOT/'weighted-logo.png')
text=(ROOT/'policy.md').read_text()
policy=text.split('# Part One Customer privacy policy',1)[1].split('# Part Two Owner completion and legal research',1)[0]
fields=list(dict.fromkeys(re.findall(r'\[[^\]\n]+\]',policy)))
sections=re.findall(r'^## (\d+) (.+)$',policy,re.M)
sources=json.loads((ROOT/'sources.json').read_text())
doc=Document();sec=doc.sections[0]
sec.page_width=Inches(8.2677);sec.page_height=Inches(11.6929)
sec.top_margin=Inches(.72);sec.bottom_margin=Inches(.67)
sec.left_margin=sec.right_margin=Inches(.77)
sec.footer_distance=Inches(.3)
for name in ('Normal','Title','Subtitle','Heading 1','Heading 2','Heading 3'):
 st=doc.styles[name];st.font.name='Arial';st.font.color.rgb=RGBColor.from_string('15171A')
 rpr=st._element.get_or_add_rPr();rpr.rFonts.set(qn('w:ascii'),'Arial');rpr.rFonts.set(qn('w:hAnsi'),'Arial')
 for el in list(st._element.xpath('.//w:pBdr')):el.getparent().remove(el)
normal=doc.styles['Normal'];normal.font.size=Pt(10.5)
normal.paragraph_format.line_spacing=1.14;normal.paragraph_format.space_after=Pt(7)
normal.paragraph_format.widow_control=True
for name,size,before,after in [('Title',24,8,12),('Heading 1',18,0,14),('Heading 2',13,13,7),('Heading 3',11,10,5)]:
 st=doc.styles[name];st.font.size=Pt(size);st.font.bold=True;st.font.color.rgb=RGBColor(0,0,0)
 st.paragraph_format.space_before=Pt(before);st.paragraph_format.space_after=Pt(after);st.paragraph_format.keep_with_next=True
doc.styles['Subtitle'].font.size=Pt(11)
footer=sec.footer.paragraphs[0];footer.alignment=WD_ALIGN_PARAGRAPH.RIGHT
r=footer.add_run('RG REDLINE  |  Privacy Policy  |  ');r.font.size=Pt(8);r.font.color.rgb=RGBColor.from_string('626A73')
fld=OxmlElement('w:fldSimple');fld.set(qn('w:instr'),'PAGE');footer._p.append(fld)

def bookmark(p,name,i):
 start=OxmlElement('w:bookmarkStart');start.set(qn('w:id'),str(i));start.set(qn('w:name'),name)
 end=OxmlElement('w:bookmarkEnd');end.set(qn('w:id'),str(i));p._p.insert(0,start);p._p.append(end)

def link(p,label,url=None,anchor=None):
 h=OxmlElement('w:hyperlink')
 if url:h.set(qn('r:id'),p.part.relate_to(url,RT.HYPERLINK,is_external=True))
 else:h.set(qn('w:anchor'),anchor)
 r=OxmlElement('w:r');pr=OxmlElement('w:rPr');color=OxmlElement('w:color');color.set(qn('w:val'),'333B45');pr.append(color)
 size=OxmlElement('w:sz');size.set(qn('w:val'),'19');pr.append(size);r.append(pr)
 t=OxmlElement('w:t');t.text=label;r.append(t);h.append(r);p._p.append(h)

comments=0
def runs(p,s,comment=True):
 global comments
 for i,part in enumerate(re.split(r'\*\*(.*?)\*\*',s)):
  for value in re.split(r'(\[[^\]\n]+\])',part):
   if not value:continue
   r=p.add_run(value);r.bold=bool(i%2)
   if value.startswith('[') and value.endswith(']'):
    shade=OxmlElement('w:shd');shade.set(qn('w:fill'),'FFF0C9');r._element.get_or_add_rPr().append(shade)
    if comment:
     doc.add_comment(runs=r,text='Complete and verify before publication. Confirm the actual REDLINE business detail or operational practice for this field; do not inherit sister-brand settings by assumption.',author='RG REDLINE Review',initials='RG')
     comments+=1

def table(lines):
 rows=[[c.strip() for c in l.strip('|').split('|')] for l in lines]
 rows=[r for r in rows if not all(re.match(r'^:?-+:?$',c) for c in r)]
 t=doc.add_table(rows=0,cols=2);t.alignment=WD_TABLE_ALIGNMENT.CENTER;t.autofit=False
 for i,row in enumerate(rows):
  cells=t.add_row().cells
  for j,value in enumerate(row):
   c=cells[j];c.width=Inches(2.53 if j==0 else 4.19);c.vertical_alignment=WD_CELL_VERTICAL_ALIGNMENT.CENTER
   p=c.paragraphs[0];p.paragraph_format.space_after=Pt(4);p.paragraph_format.space_before=Pt(4);p.paragraph_format.line_spacing=1.1
   runs(p,value)
   for r in p.runs:r.font.size=Pt(9.5);r.bold=i==0
   pr=c._tc.get_or_add_tcPr();margin=OxmlElement('w:tcMar')
   for edge in ('top','bottom','left','right'):
    e=OxmlElement('w:'+edge);e.set(qn('w:w'),'105');e.set(qn('w:type'),'dxa');margin.append(e)
   pr.append(margin)
   border=OxmlElement('w:tcBorders')
   for edge in ('top','bottom','left','right'):
    e=OxmlElement('w:'+edge);e.set(qn('w:val'),'single');e.set(qn('w:sz'),'4');e.set(qn('w:color'),'DEE1E4');border.append(e)
   pr.append(border)
   if i==0 or i%2==0:
    shade=OxmlElement('w:shd');shade.set(qn('w:fill'),'ECEFF1' if i==0 else 'F8F9FA');pr.append(shade)
  pr=t.rows[-1]._tr.get_or_add_trPr();pr.append(OxmlElement('w:cantSplit'))
  if i==0:pr.append(OxmlElement('w:tblHeader'))
 doc.add_paragraph().paragraph_format.space_after=Pt(0)

def contents():
 doc.add_paragraph('Document contents',style='Heading 2')
 p=doc.add_paragraph('Part One contains the customer policy in sections 1 to 26. Part Two contains the owner completion notes, legal research and unresolved field inventory. Select a section below to navigate in Word or the PDF.');p.paragraph_format.space_after=Pt(9)
 t=doc.add_table(rows=13,cols=2);t.autofit=False
 for idx,(n,title) in enumerate(sections):
  cell=t.cell(idx%13,idx//13);cell.width=Inches(3.36)
  p=cell.paragraphs[0];p.paragraph_format.space_after=Pt(5);p.paragraph_format.line_spacing=1.1
  link(p,n+'  '+title,anchor='privacy_'+n)
 for row in t.rows:
  row._tr.get_or_add_trPr().append(OxmlElement('w:cantSplit'))

lines=text.splitlines();i=0;first=True;inpolicy=False;inappendix=False
while i<len(lines):
 l=lines[i].strip();i+=1
 if not l:continue
 if l=='===PAGE===':doc.add_page_break();continue
 if l=='{{CONTENTS}}':contents();continue
 if l=='{{SOURCES}}':
  for source in sources:
   p=doc.add_paragraph();p.paragraph_format.keep_with_next=True
   r=p.add_run(source['id']+'  '+source['title']);r.bold=True;r.font.size=Pt(10)
   p=doc.add_paragraph();p.paragraph_format.space_after=Pt(4);runs(p,source['note'],False)
   p=doc.add_paragraph();p.paragraph_format.space_after=Pt(9);link(p,source['url'],url=source['url'])
   if source.get('support_url'):
    p=doc.add_paragraph();p.paragraph_format.space_after=Pt(9);link(p,source['support_url'],url=source['support_url'])
  continue
 if l=='{{PLACEHOLDERS}}':
  count=(len(fields)+1)//2;t=doc.add_table(rows=count,cols=2);t.autofit=False
  for idx,field in enumerate(fields):
   cell=t.cell(idx%count,idx//count);cell.width=Inches(3.36)
   p=cell.paragraphs[0];p.paragraph_format.space_after=Pt(5);p.paragraph_format.line_spacing=1.08
   r=p.add_run(str(idx+1).zfill(2)+'  '+field);r.font.size=Pt(9)
  for row in t.rows:row._tr.get_or_add_trPr().append(OxmlElement('w:cantSplit'))
  continue
 if l.startswith('|'):
  block=[l]
  while i<len(lines) and lines[i].strip().startswith('|'):block.append(lines[i].strip());i+=1
  table(block);continue
 if l.startswith('# '):
  if first:
   p=doc.add_paragraph();p.paragraph_format.space_after=Pt(5)
   p.add_run().add_picture(str(ROOT/'weighted-logo.png'),width=Inches(2.2))
   p=doc.add_paragraph('R E D L I N E');p.paragraph_format.space_after=Pt(15)
   r=p.runs[0];r.font.size=Pt(8);r.font.bold=True;r.font.color.rgb=RGBColor.from_string('A53232')
  p=doc.add_paragraph(l[2:],style='Title' if first else 'Heading 1');first=False
  if l.startswith('# Part One'):inpolicy=True
  if l.startswith('# Part Two'):inpolicy=False;inappendix=True
 elif l.startswith('## '):
  if l.startswith('## E '):doc.add_page_break()
  p=doc.add_paragraph(l[3:],style='Heading 2')
  m=re.match(r'## (\d+) ',l)
  if inpolicy and m:bookmark(p,'privacy_'+m[1],int(m[1]))
 else:
  p=doc.add_paragraph();runs(p,l,comment=inpolicy)
  if l.startswith('Prepared ') or l.startswith('Effective date '):
   for r in p.runs:r.font.size=Pt(9)
doc.core_properties.title='RG REDLINE Privacy Policy'
doc.core_properties.subject='Privacy policy for Indian commerce rugged electronics and connected services'
doc.core_properties.author='RG REDLINE';doc.core_properties.keywords='India privacy location devices cookies DPDP SPDI REDLINE'
doc.core_properties.comments=''
out=ROOT/'output'/'RG-REDLINE-Privacy-Policy-India.docx';doc.save(out)
(ROOT/'pending-fields.json').write_text(json.dumps({'unique_fields':len(fields),'policy_review_comments':comments,'fields':fields},indent=2))
print(json.dumps({'docx':str(out),'sections':len(sections),'unique_fields':len(fields),'review_comments':comments,'words':len(text.split())}))
