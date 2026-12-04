# Checks that every line of wording in CONTENT-INVENTORY.md appears on the matching built page.
# Whitespace and tags are ignored (inventory lines join a list item's parts with no space).
# Usage: python -I check-wording.py <inventory.md> <home-mockup dir>
import sys, re, html, os
inv = open(sys.argv[1], encoding='utf-8').read()
root = sys.argv[2]
PAGES = {'about.html': 'about', 'services_uniformed-guarding.html': 'services/uniformed-guarding', 'services_armed-security-officers.html': 'services/armed-security-officers',
         'services_concierge-reception-security.html': 'services/concierge-reception-security', 'services_executive-protection.html': 'services/executive-protection',
         'services_mobile-patrol.html': 'services/mobile-patrol', 'services_data-centre-security.html': 'services/data-centre-security', 'industries.html': 'industries',
         'contact.html': 'contact', 'services.html': 'services', 'privacy-notice.html': 'privacy-notice'}
# editor-only placeholder strings on staging that are replaced by the working widget (reported, not failed)
REPLACED = {'Google Maps widget', 'Native Elementor widget on the live page'}
norm = lambda s: re.sub(r'\s+', '', html.unescape(s)).replace("'", '’').replace('&', '&')
total = miss = 0
for block in re.findall(r'# (\S+\.html) \| title: [^\n]*\n(.*?)```', inv, re.S):
    name, body = block
    if name not in PAGES: continue
    page = open(os.path.join(root, PAGES[name], 'index.html'), encoding='utf-8').read()
    main = page[page.index('<main'):page.index('</main>')]
    text = norm(re.sub(r'<[^>]+>', '', main))
    missing = []
    for line in body.splitlines():
        m = re.match(r'\s+(h1|h2|h3|p|li|summary|text|dt|dd|label|button|th|td|option|a →[^:]*): (.*)$', line)
        if not m: continue
        t = m.group(2).strip()
        if m.group(1).startswith('a →'):
            pass
        if t in ('/', '.') or t in REPLACED: continue
        total += 1
        if norm(t) not in text:
            missing.append(f'{m.group(1)}: {t}')
    miss += len(missing)
    print(f'{name}: {len(missing)} missing' + ''.join('\n   - ' + x for x in missing))
print(f'\n{total} lines checked, {miss} missing')
