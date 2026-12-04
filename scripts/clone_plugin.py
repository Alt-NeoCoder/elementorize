"""Copies the reference companion plugin (examples/acme-elements) as a new client's plugin and renames
every identifier, so a new project starts from a plugin that already works (asset loading, widget category and
base class, motion controls, kit media importer, post-import fixes, 4K image threshold) instead of from scratch.

  python clone_plugin.py <out-dir> --brand "Nimbus" [--slug nimbus-elements] [--css nb] [--php NBE] [--author "Nimbus Ltd"] [--uri https://nimbus.example]

  --brand   display name; "Acme" becomes this everywhere ("Acme Elements", "Acme Motion Effects")
  --slug    plugin folder, main file and text domain (default: <brand>-elements, lower case)
  --css     CSS class and data prefix replacing "ac" (ac-hero -> cx-hero, data-ac-* -> data-cx-*, aci- -> cxi-)
  --php     constant prefix replacing "ACE" (ACE_VERSION -> NBE_VERSION); option and hook prefix becomes its lower case
  --author / --uri   plugin header Author and Plugin URI

After cloning:
  1. Delete the widgets, CSS components and icons the new design does not need (Ponytail rule: keep only what
     the approved mockup uses). Most of assets/css/ac-base.css is the reference project's component presets.
  2. Replace assets/fonts and assets/icons with the client's licensed font and icon set, and update LICENSES.
  3. Set Version: 1.0.0 and reset readme.txt and the changelog.
  4. `php -l` every PHP file, then package with package_plugin.py.
The CSS prefix must match what the kit builder writes into the Elementor JSON (css_classes "cx-...").
"""
import argparse
import os
import re
import shutil
import sys

HERE = os.path.dirname(os.path.abspath(__file__))
SRC = os.path.join(os.path.dirname(HERE), 'examples', 'acme-elements')
TEXT = ('.php', '.css', '.js', '.txt', '.md', '.pot', '.json', '.svg')

ap = argparse.ArgumentParser(description=__doc__, formatter_class=argparse.RawDescriptionHelpFormatter)
ap.add_argument('out_dir')
ap.add_argument('--brand', required=True)
ap.add_argument('--slug')
ap.add_argument('--css', default=None)
ap.add_argument('--php', default=None)
ap.add_argument('--author', default=None)
ap.add_argument('--uri', default=None)
a = ap.parse_args()

brand = a.brand.strip()
word = re.sub(r'[^a-z0-9]+', '-', brand.lower()).strip('-')
slug = a.slug or f'{word}-elements'
pascal = ''.join(p.capitalize() for p in re.split(r'[^A-Za-z0-9]+', brand) if p)
css = (a.css or re.sub(r'[^a-z]', '', word)[:2] or 'cx').lower()
php = (a.php or (re.sub(r'[^A-Za-z]', '', brand)[:2] + 'E')).upper()
if css == 'ac' or php == 'ACE':
    sys.exit('Choose a --css / --php prefix different from the reference plugin.')

# Order matters: longest and most specific first. Prefix rules use word boundaries so that
# "replace_", "surface-" or "space-" are never touched.
REPL = [
    ('Acme_Elements', f'{pascal}_Elements'),
    ('acme-elements', slug),
    ('acme_elements', slug.replace('-', '_')),
    ('Acme Corporation', a.author or brand),
    ('https://acme.example/', a.uri or 'https://example.com/'),
    ('Acme', brand),
    ('acme', word),
]
B = r'(?<![A-Za-z0-9_-])'
RX = [
    (re.compile(B + r'ACE_'), f'{php}_'),                              # ACE_VERSION
    (re.compile(B + r'ace(?=[_-])'), php.lower()),                     # ace_ options and hooks, ace- handles
    (re.compile(r'(?<![A-Za-z0-9])(--)?aci(?![A-Za-z0-9])'), lambda m: (m.group(1) or '') + f'{css}i'),  # icon class .aci, --aci, aci-arrow
    (re.compile(r'(?<![A-Za-z0-9])ac(?=[-_][a-z])'), css),             # ac-hero, data-ac-reveal, --ac-ink, ac_bd
    (re.compile(r'(?<![A-Za-z0-9])ac(?=\.(?:min\.)?(?:css|js)(?![A-Za-z0-9]))'), css),  # ac.js, ac.min.css
    (re.compile(r'(?<![A-Za-z0-9])ac(?=[A-Z])'), css),                 # camelCase: dataset.acCursor, window.acElements, __acMotion
]


def rename(s):
    for old, new in REPL:
        s = s.replace(old, new)
    for rx, new in RX:
        s = rx.sub(new, s)
    return s


dst = os.path.join(os.path.abspath(a.out_dir), slug)
if os.path.exists(dst):
    sys.exit(f'{dst} already exists')
n = 0
for root, dirs, files in os.walk(SRC):
    rel = os.path.relpath(root, SRC)
    out_root = os.path.join(dst, rename(rel)) if rel != '.' else dst
    os.makedirs(out_root, exist_ok=True)
    for f in files:
        src_f, dst_f = os.path.join(root, f), os.path.join(out_root, rename(f))
        if f.endswith(TEXT) and 'vendor' not in rel.split(os.sep):  # third-party files stay byte-identical
            with open(src_f, encoding='utf-8') as fh:
                body = fh.read()
            with open(dst_f, 'w', encoding='utf-8', newline='') as fh:
                fh.write(rename(body))
        else:
            shutil.copy2(src_f, dst_f)
        n += 1
print(f'{dst}: {n} files. brand={brand} slug={slug} css={css}- php={php}_')
left = []
for root, _, files in os.walk(dst):
    for f in files:
        if f.endswith(TEXT):
            t = open(os.path.join(root, f), encoding='utf-8').read()
            if re.search(r'Acme|acme|\bACE_|(?<![A-Za-z0-9])ac[A-Z]', t):
                left.append(os.path.relpath(os.path.join(root, f), dst))
if left:
    print('Check these files for leftover names:', ', '.join(left))
