"""Turns Elementor's raw kit export (Elementor > Tools > Export Kit, or `wp elementor kit export`) into the
distributable kit: names it, keeps only the plugins and experiments the kit needs, and drops WordPress's
sample post and page.

  python finalize_kit.py kit-raw.zip kit-final.zip kit-config.json

kit-config.json (see templates/kit-config.example.json):
  { "name": "acme", "title": "Acme Corporation", "author": "Acme", "description": "...",
    "keep_plugins": ["elementor/elementor.php", "pro-elements/pro-elements.php", "acme-elements/acme-elements.php"],
    "keep_experiments": ["container", "nested-elements", ...] }

Why: the WP-CLI export writes manifest "plugins" as an object, but Elementor's import screen iterates it
with forEach and fails, so it is rewritten as a list. A raw export also lists every active plugin and
experiment of the build site, which makes the import screen ask for plugins the kit does not need.
"""
import json
import sys
import zipfile

if len(sys.argv) != 4:
    sys.exit(__doc__)
src, dst, cfg_path = sys.argv[1:]
cfg = json.load(open(cfg_path, encoding='utf-8'))
DROP = ('wp-content/post/', 'wp-content/page/', 'taxonomies/category.json')

zin = zipfile.ZipFile(src)
m = json.loads(zin.read('manifest.json'))
m.update({k: cfg[k] for k in ('name', 'title', 'author', 'description') if k in cfg})
plugins = m.get('plugins') or []
if isinstance(plugins, dict):
    plugins = list(plugins.values())
m['plugins'] = [p for p in plugins if p.get('plugin') in cfg['keep_plugins']]
if 'keep_experiments' in cfg:
    m['experiments'] = [e for e in m.get('experiments', []) if e in cfg['keep_experiments']]
m['wp-content'] = {k: v for k, v in (m.get('wp-content') or {}).items() if k not in ('post', 'page')}
tax = {k: [t for t in v if t != 'category'] for k, v in (m.get('taxonomies') or {}).items()}
m['taxonomies'] = {k: v for k, v in tax.items() if v}
m.setdefault('content', {})['post'] = []

with zipfile.ZipFile(dst, 'w', zipfile.ZIP_DEFLATED) as zout:
    for n in zin.namelist():
        if n.startswith(DROP):
            continue
        zout.writestr(n, json.dumps(m, indent='\t', ensure_ascii=False) if n == 'manifest.json' else zin.read(n))
print('plugins', [p.get('plugin') for p in m['plugins']], '| experiments', m.get('experiments'))
