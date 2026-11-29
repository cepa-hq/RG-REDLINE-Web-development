import base64
import sys
from pathlib import Path
import unittest
sys.path.insert(0, str(Path(__file__).resolve().parents[1] / 'tools'))
from check_page_stability import check

class PageStabilityTests(unittest.TestCase):
    def test_safe_css_motion(self):
        self.assertEqual(check('<div style="animation:move 14s infinite"></div>')[0], [])
    def test_smil_is_blocked(self):
        self.assertTrue(check('<svg><animateMotion dur="14s"/></svg>')[0])
    def test_old_timing_apis_are_blocked(self):
        for api in ('pauseAnimations', 'unpauseAnimations', 'setCurrentTime'):
            with self.subTest(api=api): self.assertTrue(check(f'<script>svg.{api}(0)</script>')[0])
    def test_correct_media_query(self):
        self.assertFalse(check("matchMedia('(prefers-reduced-motion: reduce)')")[0])
    def test_query_typo_is_blocked(self):
        self.assertTrue(check("matchMedia('(preferr-reduced-motion: reduce)')")[0])
    def test_pause_ui_is_blocked(self):
        self.assertTrue(check('<button><span>Pause motion</span></button>')[0])
    def test_policy_word_pause_is_not_ui(self):
        self.assertFalse(check('<p>We may pause a return request.</p>')[0])
    def test_archive_comment_is_ignored(self):
        self.assertFalse(check('<!-- old <animateMotion/> -->')[0])
    def test_static_image_is_allowed(self):
        self.assertFalse(check('<img src="data:image/svg+xml,%3Csvg/%3E">')[0])
    def test_animated_image_is_blocked(self):
        payload = base64.b64encode(b'<svg><animate attributeName="x"/></svg>').decode()
        self.assertTrue(check(f'<img src="data:image/svg+xml;base64,{payload}">')[0])
    def test_blur_warning_is_not_false_blocker(self):
        errors, warnings = check('<style>.bar{backdrop-filter:blur(12px)}</style>')
        self.assertFalse(errors); self.assertTrue(warnings)
    def test_malformed_asset_is_blocked(self):
        self.assertTrue(check('<img src="data:image/svg+xml;base64,invalid">')[0])
if __name__ == '__main__': unittest.main()
