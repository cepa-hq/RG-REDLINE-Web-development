from pathlib import Path
import json, math, hashlib

ROOT=Path(__file__).resolve().parent
source=ROOT/'india-composite.geojson'
if not source.exists():
 import urllib.request
 with urllib.request.urlopen('https://raw.githubusercontent.com/datameet/maps/master/Country/india-composite.geojson',timeout=40) as r: source.write_bytes(r.read())
assert hashlib.sha256(source.read_bytes()).hexdigest()=='5e44c39b18aa8fe57267d8018fa4ad4a10eaa3aa4cb7cb7382a1813ef8eb8c53', 'Map source changed; review provenance before rebuilding'
data=json.loads(source.read_text())

def simplify(points,tolerance=.025):
 if len(points)<5:return points
 start,end=points[0],points[-1]
 dx,dy=end[0]-start[0],end[1]-start[1]
 den=dx*dx+dy*dy
 far=-1;maximum=-1
 for i,p in enumerate(points[1:-1],1):
  t=max(0,min(1,((p[0]-start[0])*dx+(p[1]-start[1])*dy)/den)) if den else 0
  dist=(p[0]-start[0]-t*dx)**2+(p[1]-start[1]-t*dy)**2
  if dist>maximum:maximum,far=dist,i
 if maximum>tolerance*tolerance:return simplify(points[:far+1],tolerance)[:-1]+simplify(points[far:],tolerance)
 return [start,end]

def ring(points):
 mid=len(points)//2
 result=simplify(points[:mid+1])+simplify(points[mid:])[1:]
 if len(result)<4:return points[::max(1,len(points)//4)]+[points[0]]
 return result

polys=[]
for p in data['features'][0]['geometry']['coordinates']:
 polys.append([ring(r) for r in p])
(ROOT/'india-simplified.json').write_text(json.dumps(polys,separators=(',',':')))

def project(x,y):return 65+(x-68)*18.5,40+(38-y)*18.5
def path(poly):
 return ''.join('M'+'L'.join(f'{x:.1f},{y:.1f}' for x,y in [project(*p) for p in r])+'Z' for r in poly)
main=[];islands=[];lakshadweep=[]
for poly in polys:
 x=sum(p[0] for p in poly[0])/len(poly[0]);y=sum(p[1] for p in poly[0])/len(poly[0])
 target=islands if x>90 and y<15 else lakshadweep if x<75 and y<14 else main
 target.append(path(poly))
land=''.join(main);island=''.join(islands);lak=''.join(lakshadweep)
defs=f'''<defs><path id="rs-land" d="{land}"/><path id="rs-islands" d="{island}"/><path id="rs-lakshadweep" d="{lak}"/><clipPath id="rs-landclip"><use href="#rs-land"/><use href="#rs-islands"/><use href="#rs-lakshadweep"/></clipPath><linearGradient id="rs-mapfill" x2=".2" y2="1"><stop stop-color="#4dbd7a" stop-opacity=".12"/><stop offset="1" stop-color="#9dffbd" stop-opacity=".025"/></linearGradient><linearGradient id="rs-scanfill" x2="0" y2="1"><stop stop-color="#a4ffc4" stop-opacity="0"/><stop offset=".5" stop-color="#a4ffc4" stop-opacity=".2"/><stop offset="1" stop-color="#a4ffc4" stop-opacity="0"/></linearGradient><pattern id="rs-mapgrid" width="28" height="28" patternUnits="userSpaceOnUse"><path d="M28 0H0V28" fill="none" stroke="#9de6b7" stroke-opacity=".14" stroke-width=".55"/><circle cx="0" cy="0" r="1.2" fill="#a0ebba" fill-opacity=".38"/></pattern><symbol id="rs-plane" viewBox="-22 -20 44 40"><path d="M21 0 2-4-8-18h-5l6 15-11-1-3-5h-3l3 9-3 9h3l3-5L-7 3l-6 15h5L2 4Z"/></symbol></defs>'''
paths=[('M276 332Q155 250 237 175',0,10),('M276 332Q428 192 526 294',-3,11),('M276 332Q366 422 238 511',-5,12),('M276 332Q526 300 532 528',-7,14)]
flights=''
for i,(d,delay,duration) in enumerate(paths):
 flights+=f'<path class="rs-route" d="{d}"/><path class="rs-route-signal" d="{d}" style="animation-delay:{delay}s;animation-duration:{duration}s"/><g class="rs-aircraft" style="offset-path:path(\'{d}\');animation-delay:{delay}s;animation-duration:{duration}s"><use href="#rs-plane" x="-16" y="-14" width="32" height="28"/></g>'
nodes=''
for i,(lon,lat) in enumerate([(77.2,28.6),(72.8,19.1),(77.6,13),(80.3,13.1),(88.4,22.6),(91.7,26.1),(75.8,30.9),(73.8,15.5),(85.1,25.6),(92.7,11.6),(93.8,7.1),(72.7,10.5)]):
 x,y=project(lon,lat)
 nodes+=f'<g class="rs-map-node" style="--delay:{-i*.61}s" transform="translate({x:.1f} {y:.1f})"><circle class="rs-node-echo" r="11"/><circle class="rs-node-point" r="2.7"/></g>'
art=f'''<figure class="rs-map-panel" aria-labelledby="rs-map-caption"><div class="rs-map-top"><span>INDIA DELIVERY NETWORK</span><span class="rs-map-tag">AIR CARGO</span></div><svg class="rs-india" viewBox="0 0 720 700" role="img" aria-labelledby="rs-map-title rs-map-desc"><title id="rs-map-title">India delivery illustration including Andaman and Nicobar and Lakshadweep</title><desc id="rs-map-desc">A detailed green outline of India with travelling light, expanding coverage pulses and animated cargo aircraft. Island territories are shown in their geographic positions; Andaman and Nicobar are also enlarged in an inset. Routes are illustrative.</desc>{defs}<g class="rs-map-orbits" aria-hidden="true"><ellipse cx="305" cy="365" rx="274" ry="247"/><ellipse cx="305" cy="365" rx="295" ry="266"/><path d="M8 365H615M305 20V650"/></g><g class="rs-land-depth"><use href="#rs-land"/><use href="#rs-islands"/><use href="#rs-lakshadweep"/></g><g class="rs-map-surface"><use href="#rs-land"/><use href="#rs-islands"/><use href="#rs-lakshadweep"/></g><g clip-path="url(#rs-landclip)"><rect width="720" height="700" fill="url(#rs-mapgrid)"/><rect class="rs-country-scan" x="0" y="-240" width="720" height="230" fill="url(#rs-scanfill)"/><circle class="rs-country-wave" cx="276" cy="332" r="30"/><circle class="rs-country-wave rs-wave-second" cx="276" cy="332" r="30"/></g><g class="rs-map-outline"><use href="#rs-land"/><use href="#rs-islands"/><use href="#rs-lakshadweep"/></g><g class="rs-map-charge"><use href="#rs-land" pathLength="1000"/><use href="#rs-islands" pathLength="1000"/><use href="#rs-lakshadweep" pathLength="1000"/></g><g class="rs-flight-paths" aria-hidden="true">{flights}</g>{nodes}<g class="rs-map-labels" aria-hidden="true"><text x="235" y="133">NORTH</text><text x="58" y="335">WEST</text><text x="496" y="254">NORTH EAST</text><text x="189" y="556">SOUTH</text><path d="M145 541H108l-14 20"/><text x="30" y="585" class="rs-map-small">LAKSHADWEEP</text></g><g class="rs-island-inset"><rect class="rs-inset-frame" x="555" y="416" width="150" height="265" rx="16"/><path class="rs-inset-link" d="M536 530h19M536 534h19"/><text x="572" y="444">ANDAMAN</text><text x="572" y="465">&amp; NICOBAR</text><g transform="translate(-97 -175) scale(1.35)" class="rs-island-copy"><use href="#rs-islands"/></g><path class="rs-inset-rule" d="M572 650h38"/><text class="rs-map-small" x="572" y="666">ENLARGED</text></g><g class="rs-map-corners" aria-hidden="true"><path d="M20 80V40h40M670 80V40h-40M20 620v40h40M670 620v40h-40"/></g></svg><figcaption id="rs-map-caption"><span>Across India, including island territories.</span><small>Illustrative routes. Delivery depends on PIN code and product restrictions.</small></figcaption></figure>'''
(ROOT/'map-art.html').write_text(art)
provenance={'source':'https://github.com/datameet/maps/blob/master/Country/india-composite.geojson','source_blob_sha':'daa8ab27772cf6618239684f5a67cf83862c567c','source_sha256':hashlib.sha256(source.read_bytes()).hexdigest(),'source_bytes':source.stat().st_size,'source_license':'CC0 as declared in Country/README.md','license_reference':'https://github.com/datameet/maps/blob/master/Country/README.md','rendering':'Custom Ramer Douglas Peucker simplification at .025 degrees; source multipolygon retains all80parts. Projection and island inset are presentation adaptations. No state administrative boundaries asserted.','polygon_count':len(polys),'main_and_coastal_parts':len(main),'andaman_nicobar_parts':len(islands),'lakshadweep_parts':len(lakshadweep),'svg_bytes':len(art.encode()),'points':sum(len(r) for p in polys for r in p)}
(ROOT/'map-provenance.json').write_text(json.dumps(provenance,indent=2));print(json.dumps(provenance,indent=2))
