"""Check one rendered page against the saved mirror or its router data."""
import difflib
import html
import json
import re
import sys
from pathlib import Path

path = sys.argv[1]
page = re.search(r'<main[^>]*>(.*?)</main>', sys.stdin.read(), re.S)[1]
assert '<h1' in page and 'akuafo-hall.vercel.app' not in page
mirror = Path('docs/reference-site/akuafo-hall.vercel.app') / (path.strip('/')+'.html' if path != '/home' else 'index.html')

def words(markup):
    return html.unescape(re.sub('<[^>]*>', ' ', markup)).split()

if mirror.exists():
    source = re.search(r'<main[^>]*>(.*?)</main>', mirror.read_text(), re.S)[1]
    if path in ('/home', '/newsletters'):
        # The supplied courtyard photograph replaces the mirror's series placeholder.
        issue = json.loads(Path('docs/import-data/content.json').read_text())['items']['78']
        cover = issue['fields']['photo'].removeprefix('media:')
        assert re.search(r'<img[^>]*src="[^"]*' + re.escape(cover), page)
        source = re.sub(r'<span class="home-newsletter__placeholder">.*?</span>|<div class="newsletter-cover-placeholder">.*?</div>', '', source, count=1, flags=re.S)
    if path in ('/home', '/facilities', '/about/facilities'):
        # The approved descriptions supplement the mirror's empty facility cards.
        descriptions = json.loads(Path('docs/import-data/facility-descriptions.json').read_text())
        items = json.loads(Path('docs/import-data/content.json').read_text())['items']
        for key, description in descriptions.items():
            if path == '/home' and int(items[key]['fields']['weight']) > 4:
                continue
            title = items[key]['title']
            assert title + ' ' + description in ' '.join(words(page)), (path, title)
            page = page.replace(html.escape(description), '', 1)
    a, b = words(source), words(page)
    if path == '/home':
        assert page.count('data-slide>') == 6
        # Compare the two equal cards to their source records separately.
        news = re.compile(r'<section class="section section--muted news-section">.*?</section>', re.S)
        current = news.search(page)[0]
        expected = news.search(source)[0]
        cards = re.findall(r'<article class="hall-feed-card">(.*?)</article>', current, re.S)
        articles = [n for n in json.loads(Path('docs/import-data/content.json').read_text())['items'].values() if n['type']=='news']
        assert len(cards) == len(articles) == 2
        assert 'View all news' in current and 'Latest News' in current
        for item in articles:
            card = next(c for c in cards if item['path'] in c)
            assert item['title'] in html.unescape(card) and item['path'] in expected
            assert '<img' in card and '<p>' in card and 'hall-feed-card__date' in card
        source = news.sub('',source)
        # The homepage uses the same events as the archive, rendered as cards.
        events = re.compile(r'<section class="section (?:container )?events-section">.*?</section>', re.S)
        current = events.search(page)[0]
        assert 'View All Events' in current and 'href="/events"' in current
        for item in json.loads(Path('docs/import-data/content.json').read_text())['items'].values():
            if item['type'] == 'event':
                assert item['path'] in current and item['title'] in html.unescape(current)
        source = events.sub('', source)
        b = words(events.sub('', news.sub('', page)))
        # The mirror has a separate pause button. Hall uses the active dot.
        a = words(re.sub(r'<button[^>]*aria-label="Pause slideshow"[^>]*>.*?</button>', '', source))
    if a != b:
        print([(a[i:j][:10], b[k:l][:10]) for t,i,j,k,l in difflib.SequenceMatcher(None,a,b).get_opcodes() if t!='equal'][:6])
        raise SystemExit(1)
    print(path, len(b), 'words matched', page.count('<img'), 'images vs', source.count('<img'))
else:
    blocks = json.loads(Path('docs/import-data/content.json').read_text())['pages'][path]['blocks']
    for block in blocks:
        for field in ['heading','copy','intro']:
            value = block['fields'].get(field)
            if value:
                assert ' '.join(words(value)) in ' '.join(words(page)), (path, field)
    print(path, 'router text checked')
