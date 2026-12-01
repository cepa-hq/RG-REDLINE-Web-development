"""Read-only production header and exact served-asset checks; no customer writes."""
from pathlib import Path
import concurrent.futures
import hashlib
import json
import re
import urllib.request

task = Path(__file__).resolve().parent
version = '1.0.4'
routes = {
    '/':'cyan', '/about/':'cyan', '/terms-and-conditions/':'green',
    '/privacy-policy/':'green', '/shipping-policy/':'green',
    '/returns-and-refunds/':'green', '/access/':'cyan',
    '/access/register/':'cyan', '/access/recover/':'cyan',
    '/my-account/wishlist/':'cyan', '/shop/':'cyan', '/cart/':'cyan',
    '/?s=shipping':'cyan',
}

def check_page(item):
    route, expected = item
    with urllib.request.urlopen('https://rg-redline.com'+route, timeout=35) as response:
        source = response.read().decode()
        match = re.search(r'<header\b[^>]*id="rgah-header".*?</header>', source, re.S)
        header = match.group() if match else ''
        theme = re.search(r'data-rgah-theme="(.*?)"', header)
        return {
            'route':route, 'status':response.status, 'final_url':response.url,
            'headers':source.count('id="rgah-header"'),
            'theme':theme.group(1) if theme else None, 'expected':expected,
            'logo_asset':f'assets/redline-{expected}.svg?ver={version}' in header,
            'version':f'header.css?ver={version}' in source,
            'cart_link':'aria-label="Open cart"' in header,
            'native_cart':'wc-block-mini-cart__button' in header,
        }

with concurrent.futures.ThreadPoolExecutor(max_workers=3) as executor:
    pages = list(executor.map(check_page, routes.items()))
manifest = json.loads((task/f'rg-redline-aperture-header-{version}.manifest.json').read_text())
assets = []
for path, expected in manifest['files'].items():
    if '/assets/' not in path:
        continue
    with urllib.request.urlopen('https://rg-redline.com/wp-content/plugins/'+path+'?ver='+version, timeout=35) as response:
        content = response.read()
        assets.append({'file':path, 'status':response.status, 'bytes':len(content), 'matches':hashlib.sha256(content).hexdigest()==expected})
(task/'LIVE-PUBLIC-CHECKS.json').write_text(json.dumps({'pages':pages,'assets':assets},indent=2)+'\n')
assert all(p['status']==200 and p['headers']==1 and p['theme']==p['expected'] and p['logo_asset'] and p['version'] and (p['cart_link'] or p['native_cart']) for p in pages), pages
assert all(a['matches'] for a in assets), assets
print(f'{len(pages)} anonymous route checks and {len(assets)} exact served-asset hashes passed')
