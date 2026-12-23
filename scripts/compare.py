"""Compare rendered main text captured by HALL_CAPTURE=1 with the local mirror."""
import html
import re
import subprocess
import sys
from pathlib import Path

root = Path("docs/reference-site/akuafo-hall.vercel.app")
captures = Path(".qa/pages")
differences = []

def words(markup):
    return html.unescape(re.sub("<[^>]*>", " ", markup)).split()

pages = sorted(root.rglob("*.html"))
for page in pages:
    path = "/" + page.relative_to(root).with_suffix("").as_posix()
    if path == "/index":
        path = "/"
    capture = captures / (path.replace("/", "_") + ".html")
    expected = page.read_text().split("<main")[1].split(">", 1)[1].split("</main>")[0]
    actual = capture.read_text()
    if path in ('/about/past-hall-masters', '/management/hall-council', '/management/management', '/jcr', '/student-life'):
        # Decorative initials replace the shared portrait placeholder.
        actual = re.sub(r'<div class="hall-feed-card__series hall-feed-card__initials">.*?</div>', '', actual, flags=re.S)
    if path == '/about':
        # The mirror hides the unfinished logo section with CSS. Drupal disables its placement.
        expected = re.sub(r'<section class="about-overview-section about-logo-section">.*?</section>', '', expected, flags=re.S)
    if path in ('/', '/newsletters', '/facilities', '/about/facilities'):
        # These pages have explicit checks for the approved cover, descriptions
        # and live card layouts in addition to the mirror text.
        subprocess.run([sys.executable, 'scripts/check-page.py', '/home' if path == '/' else path],
                       input='<main>' + actual + '</main>', text=True, check=True)
        continue
    if path in ('/news', '/events', '/announcements'):
        # Retain the original heading, card order, event date and titles.
        cards = re.findall(r'<article class="hall-feed-card">(.*?)</article>', actual, re.S)
        assert cards and all('<h3><a href=' in c and 'hall-feed-card__date' in c and '<p>' in c for c in cards), path
        actual = re.search(r'<h1.*?</h1>', actual, re.S)[0]
        for card in cards:
            if path == '/events':
                actual += ' ' + re.search(r'hall-feed-card__date">([^·]+)', card)[1]
            actual += re.search(r'<h3>.*?</h3>', card, re.S)[0]
    if path.startswith(('/news/', '/events/')) or path == '/node/78':
        # The owner removed the trailing related/return blocks from these pages.
        expected = re.split(r'<[^>]+class="[^"]*(?:related-news|news-detail__all)', expected, 1)[0]
    if words(expected) != words(actual):
        differences.append(path)
print(len(pages), "snapshots compared. Main-text differences:", differences)
if differences:
    raise SystemExit(1)
