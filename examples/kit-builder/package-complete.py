"""Builds dist/: copies the kit and plugin ZIPs and assembles acme-elementor-complete-v<version>.zip
(kit, plugin, media ZIP, template JSONs, docs, reports, changelog)."""
import json, os, shutil, zipfile
root = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
V = '1.0.8'  # package and plugin version; the kit is unchanged at 1.0.0
KV = '1.0.0'
work, dist = os.path.join(root, 'dist', 'work'), os.path.join(root, 'dist')
kit, plug, media = f'acme-elementor-kit-v{KV}.zip', f'acme-elements-v{V}.zip', 'acme-kit-media.zip'
for f in (kit, plug):
    shutil.copy2(os.path.join(work, f), os.path.join(dist, f))
def as_template(rel, data):
    # Elementor's Templates -> Import format (the same shape Elementor's own Export Template writes).
    name = rel.split('/')[-1][:-5]
    if rel.startswith('sections/'):
        return {'version': '0.4', 'title': data['title'], 'type': 'container', 'content': data['content'], 'page_settings': []}
    if rel in ('header.json', 'footer.json'):
        return {'version': '0.4', 'title': 'Acme ' + name.title(), 'type': name, 'content': data, 'page_settings': []}
    return {'version': '0.4', 'title': 'Acme page: ' + name.replace('-', ' ').title(), 'type': 'page', 'content': data, 'page_settings': {'template': 'elementor_header_footer'}}

out = os.path.join(dist, f'acme-elementor-complete-v{V}.zip')
base = f'acme-elementor-complete-v{V}/'
with zipfile.ZipFile(out, 'w', zipfile.ZIP_DEFLATED) as z:
    z.write(os.path.join(work, kit), base + kit)
    z.write(os.path.join(work, plug), base + plug)
    z.write(os.path.join(work, media), base + 'kit/' + media)
    z.write(os.path.join(root, 'START-HERE.md'), base + 'START-HERE.md')
    z.write(os.path.join(root, 'docs', 'CHANGELOG.md'), base + 'CHANGELOG.md')
    for sub, dst in (('docs', 'docs'), ('reports', 'reports')):
        for f in sorted(os.listdir(os.path.join(root, sub))):
            if sub == 'docs' and f == 'CHANGELOG.md':
                continue
            z.write(os.path.join(root, sub, f), f'{base}{dst}/{f}')
    b = os.path.join(root, 'build')
    for r, d, fs in os.walk(b):
        d.sort()
        for f in sorted(fs):
            if f.endswith('.json') and f != 'pages.json':
                rel = os.path.relpath(os.path.join(r, f), b).replace(os.sep, '/')
                z.writestr(base + 'templates/' + rel, json.dumps(as_template(rel, json.load(open(os.path.join(r, f), encoding='utf-8'))), ensure_ascii=False))
print(out, os.path.getsize(out) // 1024, 'KB')
