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
    a, b = words(source), words(page)
    if path == '/home':
        assert page.count('data-slide>') == 6
        # Archived events stay available via the archive link.
        # The mirror has a separate pause button. Hall uses the active dot.
        a = words(re.sub(r'<button[^>]*aria-label="Pause slideshow"[^>]*>.*?</button>', '', source))
        a = a[:a.index('10', a.index('Upcoming'))] + a[a.index('Latest', a.index('Upcoming')):]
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
