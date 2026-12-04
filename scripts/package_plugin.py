"""Zips a WordPress plugin folder as <slug>-v<version>.zip, with the folder at the ZIP root (what
Plugins > Add New > Upload expects). The version is read from the plugin header.

  python package_plugin.py <path/to/plugin-folder> <out-dir> [--css "<css-dir> <out-name> <src.css> ..."]

--css runs build_css.py first, so the minified bundle is never stale in a release.
Bump the version in BOTH the header (Version:) and the version constant, readme.txt "Stable tag" and
the changelog before packaging: WordPress only offers "Replace current with uploaded" when it can
compare versions, and asset URLs carry ?ver= so caches refresh.
"""
import os
import re
import shlex
import sys
import zipfile

sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))

args = sys.argv[1:]
if len(args) < 2:
    sys.exit(__doc__)
plugin, out_dir = os.path.abspath(args[0]), os.path.abspath(args[1])
if '--css' in args:
    import build_css
    parts = shlex.split(args[args.index('--css') + 1])
    build_css.build(os.path.join(plugin, parts[0]) if not os.path.isabs(parts[0]) else parts[0], parts[1], parts[2:])

slug = os.path.basename(plugin.rstrip('/\\'))
main = os.path.join(plugin, slug + '.php')
ver = re.search(r'Version:\s*([\d.]+)', open(main, encoding='utf-8').read()).group(1)
os.makedirs(out_dir, exist_ok=True)
out = os.path.join(out_dir, f'{slug}-v{ver}.zip')
skip = ('.git', 'node_modules', '__pycache__', '.DS_Store')
with zipfile.ZipFile(out, 'w', zipfile.ZIP_DEFLATED) as z:
    for r, d, fs in os.walk(plugin):
        d[:] = sorted(x for x in d if x not in skip)
        for f in sorted(fs):
            if f in skip:
                continue
            full = os.path.join(r, f)
            z.write(full, os.path.relpath(full, os.path.dirname(plugin)).replace(os.sep, '/'))
print(out, len(zipfile.ZipFile(out).namelist()), 'files', os.path.getsize(out), 'bytes')
