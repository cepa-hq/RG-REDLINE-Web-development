"""Conservative release-candidate source guard; not a browser crash detector."""
import argparse
import base64
from html.parser import HTMLParser
from pathlib import Path
import re
from urllib.parse import unquote

class Assets(HTMLParser):
    def __init__(self):
        super().__init__(); self.svg = []
    def handle_starttag(self, tag, attrs):
        for key, value in attrs:
            if key == 'src' and value and value.startswith('data:image/svg+xml'):
                header, payload = value.split(',', 1)
                self.svg.append(base64.b64decode(payload).decode('utf-8') if ';base64' in header else unquote(payload))

def check(source):
    errors, warnings = [], []
    clean = re.sub(r'<!--.*?-->', '', source, flags=re.S)
    if re.search(r'<\s*animateMotion\b', clean, re.I):
        errors.append('Native SVG animateMotion: use bounded HTML CSS motion and static artwork.')
    if re.search(r'\.\s*(pauseAnimations|unpauseAnimations|setCurrentTime)\s*\(', clean):
        errors.append('SVG timing/restart API: prohibited in page animation/re-entry code.')
    if re.search(r'prefer(?:r|ss)-reduced-motion', clean, re.I):
        errors.append('Misspelled prefers-reduced-motion query.')
    for button in re.findall(r'<button\b[^>]*>(.*?)</button>', clean, re.I | re.S):
        text = re.sub(r'<[^>]*>', '', button)
        if re.search(r'\b(pause|stop|disable|resume)\s+(motion|animation)', text, re.I):
            errors.append('On-site motion toggle conflicts with continuous visible-motion rule.')
    if re.search(r'backdrop-filter\s*:\s*blur\s*\(', clean, re.I):
        warnings.append('Backdrop blur declaration: verify computed fixed/sticky styles are none.')
    if re.search(r'mask-composite\s*:\s*(exclude|xor)', clean, re.I):
        warnings.append('Masked border layer: verify absent from long-list computed rendering.')
    if re.search(r'\blocation\s*\.\s*reload\s*\(', clean):
        warnings.append('Page reload call: must not be a crash recovery/animation loop.')
    assets = Assets()
    try:
        assets.feed(clean)
        for svg in assets.svg:
            if re.search(r'<\s*(animate|animateMotion|animateTransform|set)\b', svg, re.I):
                errors.append('SVG image contains native animation; asset must be static.')
            if re.search(r'<\s*filter\b', svg, re.I):
                warnings.append('SVG image filter: review raster cost on a real iPhone.')
    except (ValueError, UnicodeError) as exc:
        errors.append('Cannot validate SVG image asset: ' + str(exc))
    return list(dict.fromkeys(errors)), list(dict.fromkeys(warnings))

def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('files', nargs='+', type=Path)
    args = parser.parse_args(); failed = False
    for path in args.files:
        try:
            errors, warnings = check(path.read_text(encoding='utf-8'))
        except OSError as exc:
            print(f'{path}: ERROR {exc}'); failed = True; continue
        for finding in errors: print(f'{path}: ERROR {finding}')
        for finding in warnings: print(f'{path}: REVIEW {finding}')
        if not errors: print(f'{path}: no known blocker found; browser/device checks still required')
        failed |= bool(errors)
    return int(failed)
if __name__ == '__main__':
    raise SystemExit(main())
