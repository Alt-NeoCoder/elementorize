# Lists every photo set the prototype pages use: largest master per set, plus the first alt text found.
# Usage: python elementor/tools/list-media.py   (run from revamp/) -> elementor/tools/media-list.json
import glob, re, json, os
from bs4 import BeautifulSoup
root = 'home-mockup'
sets = {}
for f in glob.glob(root + '/**/index.html', recursive=True):
    rel = os.path.relpath(f, root)
    if rel.startswith(('shots', 'icons', '.')):
        continue
    s = BeautifulSoup(open(f, encoding='utf-8').read(), 'html.parser')
    for tag in s.find_all(['img', 'source', 'link']):
        urls = []
        for a in ('src', 'srcset', 'href', 'imagesrcset'):
            v = tag.get(a)
            if not v:
                continue
            for part in (v.split(',') if 'srcset' in a else [v]):
                u = part.strip().split()[0]
                if u.endswith('.webp'):
                    urls.append(u)
        for u in urls:
            p = u.lstrip('/')
            if not p.startswith('img/'):
                p = os.path.normpath(os.path.join(os.path.dirname(rel), p)).replace(os.sep, '/')
            m = re.match(r'(.*?)-(\d+)\.webp$', os.path.basename(p))
            if not m:
                continue
            d = sets.setdefault(m.group(1), {'files': {}, 'alt': ''})
            d['files'][int(m.group(2))] = p
            if tag.name == 'img' and tag.get('alt') and not d['alt']:
                d['alt'] = tag['alt']
out = []
for b, d in sorted(sets.items()):
    w = max(d['files'])
    out.append({'base': b, 'file': os.path.abspath(os.path.join(root, d['files'][w])).replace(os.sep, '/'), 'width': w, 'alt': d['alt']})
json.dump(out, open('elementor/tools/media-list.json', 'w', encoding='utf-8'), indent=1, ensure_ascii=False)
print(len(out), 'images', sum(os.path.getsize(o['file']) for o in out) // 1024, 'KB')
print('no alt:', [o['base'] for o in out if not o['alt']])
