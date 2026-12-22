"""Compare rendered main text captured by HALL_CAPTURE=1 with the local mirror."""
import html
import re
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
    if words(expected) != words(actual):
        differences.append(path)
print(len(pages), "snapshots compared. Main-text differences:", differences)
# Homepage uses equal news cards, a time-filtered event list and dots for playback.
if set(differences) - {"/"}:
    raise SystemExit(1)
