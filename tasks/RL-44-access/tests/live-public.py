"""Anonymous smoke checks. No credentials, email delivery or customer writes."""
from concurrent.futures import ThreadPoolExecutor
from pathlib import Path
import hashlib, http.cookiejar, io, json, sys, urllib.request, urllib.error
from PIL import Image

ROOT = Path(__file__).resolve().parents[1]
BASE = 'https://rg-redline.com'

def get(path):
    try:
        r = urllib.request.urlopen(BASE + path, timeout=40)
        body = r.read()
        return r.status, r.url, {k.lower(): v for k, v in r.headers.items()}, body
    except urllib.error.HTTPError as e:
        return e.code, e.url, {k.lower(): v for k, v in e.headers.items()}, e.read()

paths = ['/access/', '/access/register/', '/access/recover/',
         '/wp-login.php', '/wp-login.php?action=register',
         '/wp-login.php?action=lostpassword', '/my-account/',
         '/my-account/wishlist/', '/wp-admin/', '/access/reset/?key=invalid&login=invalid',
         '/access/?panel=1', '/']

def check(path):
    status, url, headers, raw = get(path)
    text = raw.decode('utf-8', errors='replace')
    panel = path == '/access/?panel=1'
    if panel:
        data = json.loads(text)
        branded = 'Access REDLINE.' in data.get('html', '')
    else:
        branded = 'Access REDLINE.' in text or 'Create new account.' in text or 'Recover access.' in text
    row = {'path': path, 'status': status, 'final_url': url,
           'branded_form': branded, 'native_login_form': 'id="loginform"' in text,
           'preview_control': 'Preview popup' in text,
           'noindex': 'noindex' in headers.get('x-robots-tag', '') or 'noindex' in text,
           'no_store': 'no-store' in headers.get('cache-control', '')}
    if path != '/':
        assert status == 200 and branded and not row['native_login_form'] and not row['preview_control'], row
        assert row['noindex'] and row['no_store'], row
    return row

if '--reuse-routes' in sys.argv:
    routes = json.loads((ROOT / 'build/live-routes.json').read_text())
else:
    with ThreadPoolExecutor(max_workers=4) as pool:
        routes = list(pool.map(check, paths))
(ROOT / 'build/live-routes.json').write_text(json.dumps(routes, indent=2) + '\n')

manifest = json.loads((ROOT / 'MANIFEST.json').read_text())
def check_asset(item):
    path, expected = item
    status, url, headers, body = get('/wp-content/plugins/rg-redline-access/' + path + '?ver=1.0.2')
    digest = hashlib.sha256(body).hexdigest()
    row = {'path': path, 'status': status, 'sha256': digest, 'matches_build': digest == expected['sha256']}
    row['content_type'] = headers.get('content-type', '')
    row['bytes'] = len(body)
    row['image_pixels_match'] = False
    if path == 'assets/google-g.png':
        actual = Image.open(io.BytesIO(body)).convert('RGBA')
        source = Image.open(ROOT / 'rg-redline-access' / path).convert('RGBA')
        row['image_pixels_match'] = actual.size == source.size and actual.tobytes() == source.tobytes()
        row['pixel_sha256'] = hashlib.sha256(actual.tobytes()).hexdigest()
    assert status == 200 and (row['matches_build'] or row['image_pixels_match']), row
    return row

with ThreadPoolExecutor(max_workers=4) as pool:
    assets = list(pool.map(check_asset, [(p, v) for p, v in manifest['files'].items() if p.startswith('assets/')]))

# A deliberately invalid nonce is rejected before any account lookup/authentication.
jar = http.cookiejar.CookieJar()
client = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar))
client.open(BASE + '/access/', timeout=40).read()
probe = [{'name': c.name, 'secure': c.secure,
          'http_only': c.has_nonstandard_attr('HttpOnly'),
          'same_site': c.get_nonstandard_attr('SameSite')} for c in jar if c.name == 'rgra_probe']
assert probe and probe[0]['secure'] and probe[0]['http_only'], probe
request = urllib.request.Request(BASE + '/access/',
    data=b'rgra_action=login&rgra_nonce=invalid&rgra_ajax=1',
    headers={'Accept': 'application/json', 'Content-Type': 'application/x-www-form-urlencoded'})
try:
    r = client.open(request, timeout=40)
    status, body = r.status, r.read()
except urllib.error.HTTPError as e:
    status, body = e.code, e.read()
data = json.loads(body)
assert status == 403 and data.get('html') and not data.get('redirect'), status

report = {'date': '2026-11-30', 'version': '1.0.2', 'routes': routes,
          'assets': assets, 'probe_cookie_flags': probe,
          'invalid_nonce_post': {'status': status, 'branded_error': bool(data.get('html'))},
          'limits': 'Anonymous HTTP only; no real sign-in, signup, reset email or physical Safari test.'}
(ROOT / 'LIVE-PUBLIC-CHECKS.json').write_text(json.dumps(report, indent=2) + '\n')
print(json.dumps(report, indent=2))
