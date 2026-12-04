# Acme line icons: one custom set, no library.
# 24x24 grid, 1.5px stroke, square caps, mitred joins, outline only, drawn inside a 2.75px margin.
# Strokes stay 1.5px at any rendered size (vector-effect in ac.css; the standalone files keep 1.5 at 24px).
# Usage from Python: from icons import ic; ic('shield'). Run directly to write the standalone SVGs for Elementor:
#   python -I tools/icons.py <out dir>

ICONS = {
    # people and protection
    'officer':    '<circle cx="12" cy="7.75" r="3.5"/><path d="M4.75 20.25v-3.5l3.5-3h7.5l3.5 3v3.5"/><path d="M9.75 17l2.25 1.75L14.25 17"/>',
    'shield':     '<path d="M12 2.75 4.25 5.5v6.75l1.75 4.5L12 21.25l6-4.5 1.75-4.5V5.5Z"/>',
    'rank':       '<path d="M5.25 9.75 12 4.75l6.75 5"/><path d="M5.25 14.75 12 9.75l6.75 5"/><path d="M5.25 19.75 12 14.75l6.75 5"/>',
    'partners':   '<path d="M3.25 8.25h10.5v10.5H3.25z"/><path d="M10.25 5.25h10.5v10.5h-10.5z"/>',
    'eye':        '<path d="M2.75 12 7.25 6.75h9.5L21.25 12l-4.5 5.25h-9.5Z"/><path d="M10.25 10.25h3.5v3.5h-3.5z"/>',
    # operations and documents
    'clipboard':  '<path d="M7.25 4.75h-2.5v16.5h14.5V4.75h-2.5"/><path d="M8.75 2.75h6.5v4h-6.5z"/><path d="M8.25 11.25h7.5M8.25 14.75h7.5M8.25 18.25h4.5"/>',
    'certificate': '<path d="M5.25 2.75h9.5l4 4v14.5H5.25z"/><path d="M14.25 2.75v4.5h4.5"/><path d="m8.75 14 2.25 2.25 4.25-4.5"/>',
    'logbook':    '<path d="M5.25 2.75h13.5v18.5H5.25z"/><path d="M8.75 2.75v18.5"/><path d="M11.75 7.75h4M11.75 11.25h4"/>',
    'map':        '<path d="M3.25 5.75 8.75 3.75l6.5 2 5.5-2v14.5l-5.5 2-6.5-2-5.5 2z"/><path d="M8.75 3.75v14.5M15.25 5.75v14.5"/>',
    'search':     '<path d="M4.25 4.25h11v11h-11z"/><path d="m15.25 15.25 5 5"/>',
    'review':     '<path d="M19.25 9.25A7.5 7.5 0 0 0 5.5 7.25"/><path d="M5.25 2.75v4.75H10"/><path d="M4.75 14.75a7.5 7.5 0 0 0 13.75 2"/><path d="M18.75 21.25V16.5H14"/>',
    'alert':      '<path d="M12 3.25 21.25 20H2.75Z"/><path d="M12 9.75v5M12 16.5v1.75"/>',
    'pulse':      '<path d="M2.75 12.75h4.5l2-5.5 3.75 11 2.5-7.25 1.25 1.75h4.5"/>',
    'medical':    '<path d="M9.25 3.75h5.5v5.5h5.5v5.5h-5.5v5.5h-5.5v-5.5h-5.5v-5.5h5.5z"/>',
    # access and movement
    'access':     '<path d="M4.25 21.25V2.75h10.5v18.5"/><path d="M2.25 21.25h19.5"/><path d="M11.25 11.25v1.5"/><path d="M17.75 8.75h3v6h-3z"/>',
    'idcard':     '<path d="M2.75 5.25h18.5v13.5H2.75z"/><path d="M6.25 9.25h4v4h-4z"/><path d="M13.25 9.75h4.5M13.25 13.25h4.5M6.25 16h4"/>',
    'route':      '<path d="M3.75 20.25h2v-2h-2z"/><path d="M5.75 19.25h5.5v-7h3.5v-7h3.5"/><path d="M18.25 3.75h2v2h-2z"/>',
    'flow':       '<path d="M3.75 8.25h15"/><path d="m15 4.5 3.75 3.75L15 12"/><path d="M20.25 15.75h-15"/><path d="M9 12l-3.75 3.75L9 19.5"/>',
    'shutter':    '<path d="M3.25 20.25V3.75h17.5v16.5"/><path d="M3.25 8h17.5M3.25 12h17.5"/><path d="M10.25 16h3.5"/>',
    'talk':       '<path d="M3.25 4.25h17.5v12h-9.5l-4.75 3.75v-3.75H3.25z"/><path d="M7.75 8.75h8.5M7.75 11.75h5.5"/>',
    'screen':     '<path d="M2.75 4.25h18.5v12H2.75z"/><path d="M8.25 20.25h7.5M12 16.25v4"/><path d="M10.25 8.25h3.5v4h-3.5z"/><path d="M11 8.25v-1.5h2v1.5"/>',
    # utilities and infrastructure
    'bolt':       '<path d="M13.75 2.75 5.25 13.75h6.25l-1.25 7.5 8.5-11h-6.25Z"/>',
    'drop':       '<path d="M12 3.25 17.5 12a5.5 5.5 0 1 1-11 0Z"/>',
    'server':     '<path d="M3.75 3.75h16.5v7H3.75zM3.75 13.25h16.5v7H3.75z"/><path d="M7.25 7.25h2.5M7.25 16.75h2.5"/><path d="M16.25 7.25h.5M16.25 16.75h.5"/>',
    # industries
    'shopfront':  '<path d="M3.25 9.25 4.75 3.75h14.5l1.5 5.5Z"/><path d="M4.75 9.25v11h14.5v-11"/><path d="M9.75 20.25v-6.5h4.5v6.5"/>',
    'house':      '<path d="M3.25 10.75 12 3.75l8.75 7"/><path d="M5.75 9v11.25h12.5V9"/><path d="M10.25 20.25v-6h3.5v6"/>',
    'tower':      '<path d="M5.75 20.25V2.75h12.5v17.5"/><path d="M3.25 20.25h17.5"/><path d="M9.25 6.75h1.5M13.25 6.75h1.5M9.25 10.25h1.5M13.25 10.25h1.5M9.25 13.75h1.5M13.25 13.75h1.5"/><path d="M10.75 20.25v-3h2.5v3"/>',
    'bag':        '<path d="M4.25 7.75h15.5l-1 13.5H5.25z"/><path d="M8.75 10.25v-5.5h6.5v5.5"/>',
    'factory':    '<path d="M2.75 20.25v-9.5l5 3.25v-3.25l5 3.25V3.75h4.5v16.5Z"/><path d="M2.75 20.25h18.5"/><path d="M6.25 17h2M10.25 17h2"/>',
    'globe':      '<circle cx="12" cy="12" r="8.75"/><path d="M3.25 12h17.5"/><path d="M12 3.25 8.25 12 12 20.75 15.75 12Z"/>',
    'pylon':      '<path d="M7.25 21.25 12 2.75l4.75 18.5"/><path d="M5.25 7.75h13.5M6.75 12.25h10.5"/><path d="m9.25 12.25 6 7.5M14.75 12.25l-6 7.5"/>',
    # contact
    'phone':      '<path d="M4.25 3.75h4.5l1.75 4.75-2.5 1.75a11 11 0 0 0 5.75 5.75l1.75-2.5 4.75 1.75v4.5h-2.5C10.4 19.75 4.25 13.6 4.25 6.25Z"/>',
    'mail':       '<path d="M2.75 5.25h18.5v13.5H2.75z"/><path d="M2.75 5.25 12 12.5l9.25-7.25"/>',
    'pin':        '<path d="M12 21.25s-6.75-6.25-6.75-11.5a6.75 6.75 0 0 1 13.5 0c0 5.25-6.75 11.5-6.75 11.5Z"/><path d="M10.5 8.25h3v3h-3z"/>',
    'clock':      '<circle cx="12" cy="12" r="8.75"/><path d="M12 6.75V12.5l3.75 2.25"/>',
    # navigation
    'arrow-right': '<path d="M3.75 12h15.5"/><path d="m13.25 6 6 6-6 6"/>',
    'arrow-down': '<path d="M12 3.75v15.5"/><path d="m6 13.25 6 6 6-6"/>',
    'arrow-up':   '<path d="M12 20.25V4.75"/><path d="m6 10.75 6-6 6 6"/>',
}

ATTR = 'fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="square" stroke-linejoin="miter" stroke-miterlimit="10"'

def ic(name, cls='ic'):
    return f'<svg class="{cls}" viewBox="0 0 24 24" width="24" height="24" {ATTR} aria-hidden="true" focusable="false">{ICONS[name]}</svg>'

if __name__ == '__main__':
    import sys, os
    out = sys.argv[1]
    os.makedirs(out, exist_ok=True)
    for k, v in ICONS.items():
        with open(os.path.join(out, f'cf-{k}.svg'), 'w', encoding='utf-8', newline='\n') as f:
            f.write(f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24" {ATTR}>{v}</svg>\n')
    print(len(ICONS), 'icons written to', out)
