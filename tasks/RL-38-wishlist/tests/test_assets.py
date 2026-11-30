"""Regression checks for the external weighted SVG that failed to load live."""
import hashlib
import json
from pathlib import Path
import unittest
import xml.etree.ElementTree as ET

ASSET = Path(__file__).resolve().parents[1] / 'rg-redline-wishlist/assets/weighted-wordmark.svg'

class WordmarkTests(unittest.TestCase):
    def test_external_image_has_svg_namespace(self):
        self.assertEqual(ET.parse(ASSET).getroot().tag, '{http://www.w3.org/2000/svg}svg')

    def test_approved_weighted_geometry_is_preserved(self):
        root = ET.parse(ASSET).getroot()
        paths = [element.attrib.get('d') for element in root.iter() if element.tag.split('}')[-1] == 'path']
        digest = hashlib.sha256(json.dumps(paths, separators=(',', ':')).encode()).hexdigest()
        self.assertEqual(digest, '6ab73d2f94bb946af45a222bfb9146ef43a0f1335996be3d5c51e0c2f25c65a7')

if __name__ == '__main__':
    unittest.main()
