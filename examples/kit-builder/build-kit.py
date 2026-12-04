# Converts the approved prototype pages (revamp/home-mockup) into Elementor page data.
# Wording, links, images and alt text are taken from the prototype HTML itself, so nothing is retyped.
#
#   structure  -> native containers (flex or grid) carrying the prototype's component class, prefixed cf-
#   text       -> Heading / Text Editor widgets (global typography and colours where the role is clear)
#   photos     -> Image widgets bound to Media Library attachments (srcset from WordPress)
#   buttons    -> Button widgets, links -> Heading widgets with a link, icons -> Icon / Icon List (ac-line library)
#   behaviour  -> Acme widgets (Hero Media, Image List, Process Steps, Section Navigation, Row Progress)
#                 and the Acme Motion Effects settings on native elements
# Component layouts are presets in acme-elements/assets/css/ac-base.css written against Elementor's
# container variables, so any value set in the panel overrides them.
#
# Usage (from revamp/): python elementor/tools/build-kit.py  -> elementor/build/pages/*.json, header.json, footer.json
import copy, glob
import json, os, re, hashlib, html, sys
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))
import layout
from bs4 import BeautifulSoup, NavigableString, Tag

HERE = os.path.dirname(os.path.abspath(__file__))
REV = os.path.dirname(os.path.dirname(HERE))
SRC = os.path.join(REV, 'home-mockup')
OUT = os.path.join(REV, 'elementor', 'build')
MEDIA = json.load(open(os.path.join(HERE, 'media-map.json'), encoding='utf-8'))
ICON_DIR = os.path.join(REV, 'elementor', 'acme-elements', 'assets', 'icons')

PAGES = [  # path, slug, title (WordPress page title), parent slug
    ('index.html', 'home', 'Home', None),
    ('about/index.html', 'about', 'About', None),
    ('services/index.html', 'services', 'Services', None),
    ('services/uniformed-guarding/index.html', 'uniformed-guarding', 'Uniformed Guarding', 'services'),
    ('services/armed-security-officers/index.html', 'armed-security-officers', 'Armed Security Officers', 'services'),
    ('services/concierge-reception-security/index.html', 'concierge-reception-security', 'Concierge & Reception Security', 'services'),
    ('services/executive-protection/index.html', 'executive-protection', 'Executive Protection', 'services'),
    ('services/mobile-patrol/index.html', 'mobile-patrol', 'Mobile Patrol', 'services'),
    ('services/data-centre-security/index.html', 'data-centre-security', 'Data Centre Security', 'services'),
    ('industries/index.html', 'industries', 'Industries', None),
    ('contact/index.html', 'contact', 'Contact', None),
    ('privacy-notice/index.html', 'privacy-notice', 'Privacy Notice', None),
]

# ---------- ids, globals ----------
_seq = [0]
def eid(seed):
    _seq[0] += 1
    return hashlib.md5(f'{seed}-{_seq[0]}'.encode()).hexdigest()[:7]
GC = lambda i: f'globals/colors?id={i}'
GT = lambda i: f'globals/typography?id={i}'

def con(cls='', children=(), seed='c', **s):
    st = {'content_width': 'full'}
    st.update(s)
    if cls:
        st['css_classes'] = ' '.join(dict.fromkeys(('cf-' + c) if not c.startswith(('cf-', 'elementor')) else c for c in cls.split()))
    return {'id': eid(seed), 'elType': 'container', 'isInner': False, 'settings': st, 'elements': [c for c in children if c]}

def wid(kind, cls='', seed='w', **s):
    if cls:
        s['_css_classes'] = ' '.join(dict.fromkeys(('cf-' + c) if not c.startswith('cf-') else c for c in cls.split()))
    return {'id': eid(seed), 'elType': 'widget', 'widgetType': kind, 'isInner': False, 'settings': s, 'elements': []}

STYLE_CLASS = {'align-self:center': 'self-center', 'justify-self:start': 'self-start', 'padding-bottom:clamp(40px,5vw,72px)': 'sec--tight'}
def classes(t):
    c = [c for c in t.get('class', []) if c not in ('wrap', 'scroll-blur', 'ic')]
    st = t.get('style', '').replace(' ', '')
    return c + [v for k, v in STYLE_CLASS.items() if k.replace(' ', '') in st]

# ---------- motion from the prototype's data attributes ----------
def motion(t, s):
    r = t.get('data-reveal')
    if r is not None:
        s['ac_reveal'] = {'heading': 'heading', 'image': 'image'}.get(r, 'text')
    if t.has_attr('data-hero-in'):
        s['ac_reveal'] = 'hero'
    if 'scroll-blur' in t.get('class', []):
        s['ac_blur'] = 'yes'
    if t.has_attr('data-depth'):
        s['ac_depth'] = float(t['data-depth'])
    if t.has_attr('data-expand'):
        s['ac_expand'] = 'yes'
    if t.has_attr('data-hero-copy') or t.has_attr('data-hero-fg'):
        s['ac_hero_layer'] = 'copy'
    if r == 'image' and t.find('img'):
        s['ac_parallax'] = 'yes'
    return s

# ---------- media ----------
def media_for(src):
    m = re.match(r'(.*?)-(\d+)\.webp$', os.path.basename(src))
    base = m.group(1) if m else os.path.basename(src).rsplit('.', 1)[0]
    if base not in MEDIA:
        raise SystemExit('image not imported: ' + base)
    a = MEDIA[base]
    return {'id': a['id'], 'url': a['url'], 'size': '', 'alt': '', 'source': 'library'}

def focal(img, s):
    m = re.search(r'object-position:\s*([\d.]+)%\s+([\d.]+)%', img.get('style', ''))
    if m:
        s['ac_focus_x'] = {'unit': '%', 'size': float(m.group(1))}
        s['ac_focus_y'] = {'unit': '%', 'size': float(m.group(2))}
    return s

def image_widget(img, cls='', **extra):
    s = {'image': media_for(img['src']), 'image_size': 'full'}
    focal(img, s)
    s.update(extra)
    return wid('image', cls, 'img', **s)

# ---------- icons: match inline SVG to the ac-line library ----------
def _norm(svg):
    inner = re.sub(r'^<svg[^>]*>|</svg>$', '', svg.strip())
    inner = re.sub(r'\s+', ' ', inner).replace('></path>', '/>').replace('></circle>', '/>').replace('></rect>', '/>')
    return re.sub(r'\s*/>', '/>', inner).strip()
ICONS = {}
for f in os.listdir(ICON_DIR):
    if f.endswith('.svg'):
        ICONS[_norm(open(os.path.join(ICON_DIR, f), encoding='utf-8').read())] = f[3:-4]
def icon_of(svg):
    key = _norm(str(svg).replace('viewbox', 'viewBox'))
    if key not in ICONS:
        raise SystemExit('unknown icon: ' + key[:120])
    return {'value': 'aci aci-' + ICONS[key], 'library': 'ac-line'}

# ---------- text helpers ----------
def inner(t):
    return ''.join(str(c) for c in t.contents).strip()

def text_html(t):
    """Inner HTML for an editor field: drop inline icons (added as widgets instead) and prototype-only attributes."""
    t = BeautifulSoup(str(t), 'html.parser').find()
    for svg in t.find_all('svg'):
        svg.decompose()
    for x in t.find_all(True):
        for a in list(x.attrs):
            if a.startswith('data-'):
                del x[a]
    return inner(t)

HEAD_TYPO = {  # prototype class -> global typography id
    'display': 'primary', 'display--sm': 'cfdispsm', 'title': 'secondary', 'hero__title': 'cfhero', 'hero__title--inner': 'cfheroin', 'band__title': 'cfhero',
    'ftr__title': 'cfclose', 'display--xl': 'cfxl', 'card__title': 'cfcard', 'lead': 'cflead',
}
def heading(t, tag=None, cls=None, link=None, **extra):
    c = classes(t) if cls is None else cls
    s = {'title': text_html(t), 'header_size': tag or (t.name if t.name in ('h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'span', 'div') else 'div')}
    if 'display' in c and t.find_parent(class_='intro'):
        c = c + ['display--xl']
    if 'hero__title' in c and t.find_parent(class_='hero--inner'):
        c = c + ['hero__title--inner']
    for k in reversed(c):
        if k in HEAD_TYPO:
            s['__globals__'] = {'typography_typography': GT(HEAD_TYPO[k])}
            break
    if link:
        s['link'] = {'url': link, 'is_external': '', 'nofollow': ''}
    if t.get('id'):
        s['_element_id'] = t['id']
    motion(t, s)
    s.update(extra)
    return wid('heading', ' '.join(c), 'h', **s)

def text(t, cls=None, **extra):
    c = classes(t) if cls is None else cls
    tag = t.name if t.name in ('p', 'blockquote') else 'p'
    body = text_html(t)
    s = {'editor': f'<{tag}>{body}</{tag}>' if t.name != 'div' else body}
    if 'lead' in c:
        s['__globals__'] = {'typography_typography': GT('cflead')}
    motion(t, s)
    s.update(extra)
    return wid('text-editor', ' '.join(c), 't', **s)

BTN = {  # variant -> background / text / hover background (global colour ids)
    'acid': ('accent', 'cfink', 'cfacidpress'), 'light': ('cfwhite', 'cfink', 'cfmist'), 'navy': ('secondary', 'cfwhite', 'primary'),
    'ghost': (None, 'cfwhite', None), 'line': (None, 'cfink', 'cfmist'),
}
def button(a, **extra):
    variant = next((c.split('--')[1] for c in a.get('class', []) if c.startswith('btn--')), 'navy')
    bg, fg, hov = BTN.get(variant, BTN['navy'])
    g = {'button_text_color': GC(fg), 'hover_color': GC(fg)}
    if bg:
        g['background_color'] = GC(bg)
    if hov:
        g['button_background_hover_color'] = GC(hov)
    s = {'text': a.get_text(' ', strip=True), 'link': {'url': a.get('href', '#'), 'is_external': '', 'nofollow': ''},
         'selected_icon': {'value': 'aci aci-chev', 'library': 'ac-line'}, 'icon_align': 'row-reverse', '__globals__': g}
    svg = a.find('svg')
    if svg is not None:  # phone icon before "Call ..."
        s['selected_icon'] = icon_of(svg)
        s['icon_align'] = 'row'
    if variant in ('ghost', 'line'):
        s['background_color'] = 'transparent'
    motion(a, s)
    s.update(extra)
    return wid('button', 'ac-btn ac-btn--' + variant + ' ' + ' '.join(c for c in classes(a) if not c.startswith('btn')), 'b', **s)

def link_widget(a, cls=None, **extra):
    """A text link (.link, .tag, crumbs): Heading widget so text and URL stay editable."""
    s = {'title': a.get_text(' ', strip=True), 'header_size': 'span', 'link': {'url': a.get('href', '#'), 'is_external': '', 'nofollow': ''}}
    motion(a, s)
    s.update(extra)
    return wid('heading', cls if cls is not None else ' '.join(classes(a)), 'l', **s)

def icon_widget(svg, cls='ic', **extra):
    return wid('icon', cls, 'i', selected_icon=icon_of(svg), **extra)

# ---------- generic conversion ----------
BLOCK = {'div', 'figure', 'article', 'aside', 'section', 'nav', 'ol', 'ul', 'li', 'dl', 'header', 'footer', 'fieldset', 'form', 'details'}
TAG = {'section': 'section', 'article': 'article', 'aside': 'aside', 'nav': 'nav', 'header': 'header', 'footer': 'footer'}

def is_block_parent(t):
    return any(isinstance(c, Tag) and (c.name in BLOCK or c.name in ('h1', 'h2', 'h3', 'h4', 'p', 'img', 'picture', 'iframe', 'blockquote', 'table')) for c in t.children)

def conv(t, ctx=None):
    """One prototype element -> list of Elementor elements."""
    if isinstance(t, NavigableString):
        return []
    c = classes(t)
    special = SPECIAL.get(next((k for k in c if k in SPECIAL), None))
    if special:
        return special(t)
    n = t.name
    if n in ('h1', 'h2', 'h3', 'h4', 'h5', 'h6'):
        return [heading(t)]
    if n in ('p', 'blockquote'):
        return [text(t)]
    if n == 'table':
        return [wid('text-editor', 'compare-wrap', 't', editor=str(t))]
    if n in ('ul', 'ol') and simple_list(t):
        return link_list(t) if t.find('a') else (ticks(t) if t.find('svg') else plain_list(t))
    if n == 'img':
        return [image_widget(t)]
    if n == 'picture':
        return [image_widget(t.find('img'))]
    if n == 'svg':
        return [icon_widget(t)]
    if n == 'a' and 'hero__cue' in t.get('class', []):
        return [cue(t, **motion(t, {}))]
    if n == 'a' and any(x.startswith('btn') for x in t.get('class', [])):
        return [button(t)]
    if n == 'a' and not is_block_parent(t):
        return [link_widget(t)]
    if n in ('span', 'b', 'cite', 'label', 'small', 'strong', 'em', 'time', 'dt', 'dd') and not is_block_parent(t):
        if t.find('svg') is not None and n in ('dt', 'span', 'b'):  # icon + label
            return [con(' '.join(c) or 'ic-label', [icon_widget(t.find('svg'))] + [wid('heading', '', 'h', title=text_html(t), header_size='span')],
                        container_type='flex', flex_direction='row', **motion(t, {}))]
        if n == 'dd' or (n == 'span' and t.find('a')):
            return [text(t, cls=c or ['dd'])]
        return [heading(t, tag='span' if n in ('span', 'b', 'cite', 'label', 'small', 'strong', 'em', 'time') else 'div')]
    # containers
    kids = []
    for ch in t.children:
        if isinstance(ch, NavigableString):
            if ch.strip():
                kids.append(wid('text-editor', '', 't', editor=ch.strip()))
            continue
        kids += conv(ch)
    s = motion(t, {})
    if t.get('id'):
        s['_element_id'] = t['id']
    if n in TAG:
        s['html_tag'] = TAG[n]
    if n == 'a':
        s['html_tag'] = 'a'
        s['link'] = {'url': t.get('href', '#'), 'is_external': '', 'nofollow': ''}
    m = re.search(r'--c:\s*(\d+)', t.get('style', ''))
    if m:
        s['grid_columns_grid'] = {'unit': 'fr', 'size': int(m.group(1)), 'sizes': []}
        s['grid_columns_grid_tablet'] = {'unit': 'fr', 'size': 2, 'sizes': []}
        s['grid_columns_grid_mobile'] = {'unit': 'fr', 'size': 1, 'sizes': []}
    return [con(' '.join(c), kids, n, container_type=GRID.get(next((k for k in c if k in GRID), ''), 'flex'), **s)]

# Containers that are grids (presets fill in the template; the panel shows Grid)
GRID = {k: 'grid' for k in (
    'hero__grid intro__grid svc__head band__grid ind__close why__top cols steps__head enq__grid ftr__grid shead split mv vals quad '
    'leaders faq__grid nums rel__grid phases swap igrid iitem__rec cdetails cform map protect').split()}

# ---------- section-level ----------
def section(t, page):
    """<section> or <nav> at the top of <main>."""
    c = classes(t)
    wraps = [x for x in t.find_all(recursive=False) if 'wrap' in x.get('class', [])]
    others = [x for x in t.find_all(recursive=False) if x not in wraps]
    s = motion(t, {'html_tag': 'section' if t.name == 'section' else t.name})
    if t.get('id'):
        s['_element_id'] = t['id']
    if t.get('aria-labelledby'):
        s['_attributes'] = 'aria-labelledby|' + t['aria-labelledby']
    if t.get('aria-label'):
        s['_attributes'] = 'aria-label|' + t['aria-label']
    for bgc, gid in (('mist', 'cfmist'), ('why', 'cfmist'), ('steps', 'cfbluedeep'), ('band--navy', 'cfink')):
        if bgc in c:
            s['background_background'] = 'classic'
            s.setdefault('__globals__', {})['background_color'] = GC(gid)
    if len(wraps) == 1 and not others:
        w = wraps[0]
        wc = [x for x in classes(w)]
        kids = sum((conv(ch) for ch in w.children), [])
        s.update(motion(w, {}))
        ct = 'grid' if any(k in GRID for k in wc) else 'flex'
        return con(' '.join(c + ['wrap'] + wc), kids, 'sec', content_width='boxed', container_type=ct, **s)
    kids = []
    for ch in t.children:
        if not isinstance(ch, Tag):
            continue
        if ch in wraps:
            wc = classes(ch)
            ct = 'grid' if any(k in GRID for k in wc) else 'flex'
            kids.append(con(' '.join(['wrap'] + wc), sum((conv(x) for x in ch.children), []), 'wrap', content_width='boxed', container_type=ct, **motion(ch, {})))
        else:
            kids += conv(ch)
    return con(' '.join(c), kids, 'sec', **s)

# ---------- special components ----------
def hero_media(pic):
    img = pic.find('img') if pic.name == 'picture' else pic
    src = pic.find('source') if pic.name == 'picture' else None
    s = {'image': media_for(img['src']), 'priority': 'yes', 'light': 'yes', 'ac_blur': 'yes' if 'scroll-blur' in pic.get('class', []) else ''}
    if src is not None:
        s['image_mobile'] = media_for(src['srcset'].split(',')[0].split()[0])
    if img.get('alt'):
        s['alt'] = img['alt']
    return wid('ac-hero-media', 'hero__media', 'hm', **s)

def sp_hero(t):
    c = classes(t)
    pic = t.find(class_='hero__media')
    grid = t.find(class_='hero__grid')
    kids = [hero_media(pic)] if pic else []
    gk = []
    for ch in grid.children:
        if not isinstance(ch, Tag):
            continue
        if 'crumbs' in ch.get('class', []):
            gk.append(con('crumbs', [link_widget(x, cls='crumb') if x.name == 'a' else wid('heading', 'crumb-sep' if not x.get('aria-current') else 'crumb-current', 'h',
                       title=x.get_text(), header_size='span', **({'_attributes': 'aria-current|page'} if x.get('aria-current') else {'_attributes': 'aria-hidden|true'}))
                       for x in ch.find_all(['a', 'span'], recursive=False)], 'crumbs', container_type='flex', flex_direction='row', html_tag='nav',
                       _attributes='aria-label|Breadcrumb', ac_reveal='hero'))
        elif 'hero__cue' in ch.get('class', []):
            gk.append(cue(ch, ac_reveal='hero'))
        else:
            gk += conv(ch)
    s = {'ac_hero': 'yes', 'html_tag': 'section', 'min_height': {'unit': 'custom', 'size': ''}}
    s.pop('min_height')
    if t.get('style', '').startswith('--focus:'):
        fx, fy = re.findall(r'([\d.]+)%', t['style'])[:2]
        kids[0]['settings']['focus_x'] = {'unit': '%', 'size': float(fx)}
        kids[0]['settings']['focus_y'] = {'unit': '%', 'size': float(fy)}
    kids.append(con('wrap hero__grid', gk, 'hg', content_width='boxed', container_type='grid', ac_hero_layer='copy' if grid.has_attr('data-hero-copy') else ''))
    return [con(' '.join(['hero'] + c), kids, 'hero', **s)]

def cue(a, **extra):
    """Text + framed circle arrow, the whole container a link (hero cue, band link)."""
    c = ' '.join(['hero__cue'] + [x for x in classes(a) if x != 'hero__cue'])
    return con(c, [wid('heading', 'hero__cue-text', 'h', title=a.find(class_='hero__cue-text').get_text(), header_size='span'),
                   icon_widget(a.find('svg'), 'circle', view='framed', **({'ac_hero_layer': 'deco'} if extra.get('ac_reveal') == 'hero' else {}))],
               'cue', container_type='flex', flex_direction='row', html_tag='a', link={'url': a['href']}, **extra)

def sp_svc(t):
    """Homepage services: head + pinned horizontal row of native card containers."""
    head = t.find(class_='svc__head')
    hk = [heading(head.find('h2'))]
    hk.append(wid('ac-row-progress', 'svc__count', 'rp', show='counter', hide_mobile='hidden-mobile'))
    aside = head.find(class_='svc__aside')
    link = aside.find('a')
    hk.append(con('svc__aside', [text(aside.find('p')), wid('ac-row-progress', 'svc__ctrl', 'rp', show='line', link_text=link.get_text(), link={'url': link['href']})], 'aside', container_type='grid'))
    cards = [card(a) for a in t.find(class_='rail').find_all('a', class_='card', recursive=False)]
    rail = con('rail', cards, 'rail', container_type='flex', flex_direction='row', ac_rail='yes',
               ac_rail_cards=3.25, ac_rail_cards_laptop=2.8, ac_rail_cards_tablet_extra=2.2, ac_rail_cards_mobile_extra=1.75, ac_rail_cards_mobile=1.2,
               ac_rail_ratio=1.7778, ac_rail_ratio_laptop=1.6, ac_rail_ratio_tablet_extra=1.3333, ac_rail_text=300, ac_rail_text_mobile=262)
    pin = con('svc__pin', [con('wrap svc__head', hk, 'head', content_width='boxed', container_type='grid'), con('track', [rail], 'track', _attributes='aria-label|Services')], 'pin')
    return [con('sec svc', [pin], 'svc', html_tag='section', _element_id='services', _attributes='aria-labelledby|svc-h')]

def card(a):
    img = a.find('img')
    kids = [con('card__media', [image_widget(img, sizes_note='')], 'cm')]
    for ch in a.find_all(recursive=False):
        k = ch.get('class', [])
        if 'card__tag' in k:
            kids.append(wid('heading', 'card__tag', 'h', title=ch.get_text(), header_size='span'))
        elif 'card__title' in k:
            kids.append(heading(ch))
        elif 'card__text' in k:
            kids.append(text(ch))
        elif 'card__foot' in k:
            kids.append(con('card__foot', [wid('heading', 'chip', 'h', title=ch.find(class_='chip').get_text(), header_size='span'),
                                           wid('heading', 'card__more', 'h', title=ch.find(class_='card__more').get_text(), header_size='span')],
                            'cf', container_type='flex', flex_direction='row'))
    return con('card', kids, 'card', html_tag='a', link={'url': a['href'], 'is_external': '', 'nofollow': ''}, **motion(a, {}))

def sp_rel_track(t):
    return [con('rel__track' + (' rel__track--all' if 'rel__track--all' in t.get('class', []) else ''),
                [con('rel__grid', [card(a) for a in t.find_all('a', class_='card')], 'rg', container_type='grid')], 'rt')]

def image_list(stage_imgs, items, layout, scroll, sizes):
    rows = []
    for i, it in enumerate(items):
        rows.append(it)
    return wid('ac-image-list', 'ind-list', 'il', layout=layout, scroll='yes' if scroll else '', sizes=sizes, items=rows)

def sp_ind(t):
    """Homepage industries index -> Image List (links) + closing row."""
    grid = t.find(class_='ind__grid')
    items = []
    for li in grid.find(class_='ind__list').find_all('li'):
        a = li.find('a')
        items.append({'_id': eid('ili'), 'title': a.get_text(strip=True), 'link': {'url': a['href'], 'is_external': '', 'nofollow': ''},
                      'image': media_for(a.find('img')['src'])})
    close = t.find(class_='ind__close')
    return [con('sec ind', [
        con('wrap ind__grid', [image_list(None, items, 'links', False, '(max-width: 1100px) 92vw, 38vw')], 'ig', content_width='boxed', _attributes='aria-label|Industries'),
        con('wrap ind__close', sum((conv(x) for x in close.find_all(recursive=False)), []), 'ic', content_width='boxed', container_type='grid', ac_depth=0.08),
    ], 'ind', html_tag='section', _attributes='aria-label|Industries')]

def sp_swap(t):
    items = []
    for li in t.find(class_='swap__list').find_all('li', recursive=False):
        items.append({'_id': eid('sw'), 'title': li.find('h3').get_text(), 'text': inner(li.find('p')), 'image': media_for(li.find('img')['src'])})
    return [wid('ac-image-list', 'swap', 'il', layout='rows', scroll='yes', title_tag='h3', sizes='(max-width: 1100px) 40vw, 38vw', items=items)]

def sp_steps_list(t):
    steps = []
    for li in t.find_all('li', recursive=False):
        if 'steps__rule' in li.get('class', []):
            continue
        b = li.find('b')
        svg = li.find('svg')
        rest = ''.join(str(x) for x in b.next_siblings).strip()
        steps.append({'_id': eid('st'), 'title': b.get_text(), 'text': rest, 'icon': icon_of(svg) if svg else {'value': '', 'library': ''}})
    return [wid('ac-process-steps', 'steps__list', 'ps', steps=steps)]

def sp_toc(t):
    links = [{'_id': eid('tl'), 'text': a.get_text(), 'anchor': a['href'].lstrip('#')} for a in t.find_all('a')]
    return [con('toc-sec', [wid('ac-section-nav', '', 'sn', label=t.find(class_='toc__label').get_text(), links=links)], 'toc')]

def ticks(t):
    items = []
    for li in t.find_all('li', recursive=False):
        svg = li.find('svg')
        items.append({'_id': eid('tk'), 'text': li.get_text(' ', strip=True), 'selected_icon': icon_of(svg) if svg else {'value': 'aci aci-check', 'library': 'ac-line'}})
    return [wid('icon-list', ' '.join(classes(t)), 'tk', icon_list=items, **motion(t, {}))]

def plain_list(t):
    """Short lists of words (.ind__values, .facts rows handled separately) -> Icon List without icons."""
    items = [{'_id': eid('pl'), 'text': li.get_text(' ', strip=True), 'selected_icon': {'value': '', 'library': ''}} for li in t.find_all('li', recursive=False)]
    return [wid('icon-list', ' '.join(classes(t)), 'pl', icon_list=items, **motion(t, {}))]

def simple_list(t):
    lis = t.find_all('li', recursive=False)
    if not lis:
        return False
    for li in lis:
        kids = [x for x in li.find_all(True, recursive=False) if x.name != 'svg']
        if len(kids) > 1 or (kids and kids[0].name != 'a') or (kids and kids[0].find(True) is not None):
            return False
    return True

def link_list(t, cls=None):
    items = []
    for li in t.find_all('li', recursive=False):
        a = li.find('a')
        it = {'_id': eid('ll'), 'text': li.get_text(' ', strip=True), 'selected_icon': {'value': '', 'library': ''}}
        if a is not None:
            it['link'] = {'url': a['href'], 'is_external': '', 'nofollow': ''}
        items.append(it)
    return [wid('icon-list', cls if cls is not None else (' '.join(classes(t)) or 'links'), 'll', icon_list=items, **motion(t, {}))]

def sp_faq(t):
    items, kids = [], []
    for d in t.find_all('details'):
        items.append({'_id': eid('fq'), 'item_title': d.find('summary').get_text()})
        p = d.find('p')
        kids.append(con('faq__a', [text(p)], 'fa'))
    return [wid('nested-accordion', 'faq__list', 'acc', items=items, default_state='expanded', max_items_expended='multiple',
                accordion_item_title_icon={'value': '', 'library': ''}, accordion_item_title_icon_active={'value': '', 'library': ''},
                faq_schema='', title_tag='h3', **motion(t, {})) | {'elements': kids}]

def sp_map(t):
    ifr = t.find('iframe')
    q = re.search(r'q=([^&]+)', ifr['src']).group(1).replace('+', ' ')
    return [wid('google_maps', 'map__frame', 'gm', address=html.unescape(q), zoom={'unit': 'px', 'size': 16}, height={'unit': 'px', 'size': 0}, **motion(t, {}))]

FORM_FIELDS = {'text': 'text', 'tel': 'tel', 'email': 'email', 'select': 'select', 'textarea': 'textarea', 'checkbox': 'checkbox'}
def sp_form(t):
    fields = []
    for f in t.find_all(class_='field'):
        lab = f.find(['label', 'legend'])
        ctl = f.find(['input', 'select', 'textarea'])
        kind = ctl.name if ctl.name != 'input' else ctl.get('type', 'text')
        fid = re.sub(r'form_fields\[([a-z_]+)\].*', r'\1', ctl.get('name', 'f'))
        item = {'_id': eid('ff'), 'custom_id': fid, 'field_type': FORM_FIELDS.get(kind, 'text'), 'field_label': lab.get_text(strip=True),
                'placeholder': ctl.get('placeholder', ''), 'required': 'true' if ctl.has_attr('required') else '',
                'width': '100' if 'field--wide' in f.get('class', []) else '50'}
        if kind == 'select':
            item['field_options'] = '\n'.join(o.get_text() if not o.get('value') == '' else '' for o in ctl.find_all('option')).strip('\n')
            opts = ctl.find_all('option')
            item['field_options'] = '\n'.join((o.get_text() + '|') if o.get('value') == '' else o.get_text() for o in opts)
        if kind == 'checkbox':
            item['field_options'] = '\n'.join(i['value'] for i in f.find_all('input'))
            item['inline_list'] = 'elementor-subgroup-inline'
        if ctl.get('autocomplete'):
            item['field_html'] = ''
        if kind == 'textarea':
            item['rows'] = int(ctl.get('rows', 4))
        fields.append(item)
    foot = t.find(class_='form__foot')
    note = foot.find('p') if foot else None
    if note:  # the privacy line sits inside the form, above the button, as an HTML field
        fields.append({'_id': eid('ff'), 'custom_id': 'privacy_note', 'field_type': 'html', 'field_label': 'Privacy note', 'width': '100',
                       'field_html': '<p class="ac-form-note">' + text_html(note) + '</p>'})
    btn = t.find('button')
    s = {'form_name': 'Security assessment enquiry', 'form_fields': fields, 'button_text': btn.get_text(strip=True), 'button_width': '',
         'button_align': 'start', 'column_gap': {'unit': 'px', 'size': 20}, 'row_gap': {'unit': 'px', 'size': 22},
         'selected_button_icon': {'value': 'aci aci-chev', 'library': 'ac-line'}, 'button_icon_align': 'row-reverse',
         'submit_actions': ['email'], 'email_to': 'hello@acme.example', 'email_subject': 'New security assessment enquiry',
         'success_message': 'Your submission was successful.', 'mark_required': '', 'show_labels': 'yes',
         '__globals__': {'button_background_color': GC('accent'), 'button_text_color': GC('cfink'), 'button_background_hover_color': GC('cfacidpress')}}
    return [wid('form', 'form', 'fm', **s)]

def sp_dl_rows(t):
    """<dl> rows (contact details, visit, protect, footer contact): row container with label and value."""
    rows = []
    for d in t.find_all('div', recursive=False):
        dt, dds = d.find('dt'), d.find_all('dd')
        label = conv(dt)
        rows.append(con('dl-row', label + [text(x, cls=['dd']) for x in dds], 'dr', **motion(d, {})))
    return [con(' '.join(classes(t)) or 'dl', rows, 'dl', container_type=GRID.get(next((k for k in classes(t) if k in GRID), ''), 'flex'), **motion(t, {}))]

def sp_facts(t):
    rows = [con('fact', [wid('heading', 'fact__t', 'h', title=li.find('b').get_text(), header_size='span'), text(li.find('span'), cls=['fact__d'])], 'fr', container_type='grid')
            for li in t.find_all('li', recursive=False)]
    return [con('facts', rows, 'facts', **motion(t, {}))]

def sp_skip(t):
    return []

def sp_link_rows(a):
    """A link made of labelled spans (service chooser rows): a grid container rendered as <a>, one heading per span."""
    kids = [wid('heading', ' '.join(classes(x)), 'h', title=text_html(x), header_size='span') for x in a.find_all('span', recursive=False)]
    return [con(' '.join(classes(a)), kids, 'la', container_type='grid', html_tag='a', link={'url': a['href']}, **motion(a, {}))]

SPECIAL = {
    'choose__a': sp_link_rows,
    'hero': sp_hero, 'svc': sp_svc, 'ind': sp_ind, 'swap': sp_swap, 'steps__list': sp_steps_list, 'toc': sp_toc,
    'ticks': ticks, 'ind__values': plain_list, 'faq__list': sp_faq, 'map__frame': sp_map, 'form': sp_form,
    'cdetails': sp_dl_rows, 'ftr-dl': sp_dl_rows, 'protect-dl': sp_dl_rows, 'visit-dl': sp_dl_rows, 'facts': sp_facts, 'rel__track': sp_rel_track,
    'hero__light': sp_skip, 'steps__rule': sp_skip,
}

MAIN_MENU = [  # fallback links of the navigation widget, same as the WordPress menu the importer creates
    ('Home', '/', ''), ('About', '/about/', ''), ('Services', '/services/', ''),
    ('Uniformed Guarding', '/services/uniformed-guarding/', 'yes'), ('Armed Security Officers', '/services/armed-security-officers/', 'yes'),
    ('Concierge & Reception Security', '/services/concierge-reception-security/', 'yes'), ('Executive Protection', '/services/executive-protection/', 'yes'),
    ('Mobile Patrol', '/services/mobile-patrol/', 'yes'), ('Data Centre Security', '/services/data-centre-security/', 'yes'),
    ('Industries', '/industries/', ''), ('Contact', '/contact/', ''),
]

def header_data():
    soup = BeautifulSoup(open(os.path.join(SRC, 'index.html'), encoding='utf-8').read(), 'html.parser')
    h = soup.find('header')
    logo = h.find(class_='hdr__logo')
    cta = h.find(class_='hdr__cta')
    links = [{'_id': eid('nl'), 'text': t, 'link': {'url': u, 'is_external': '', 'nofollow': ''}, 'sub': sub} for t, u, sub in MAIN_MENU]
    row = [
        image_widget(logo.find('img'), 'hdr__logo', link_to='custom', link={'url': '/', 'is_external': '', 'nofollow': ''},
                     width={'unit': 'px', 'size': 52}, width_tablet={'unit': 'px', 'size': 46}, width_mobile={'unit': 'px', 'size': 42}),
        wid('ac-site-navigation', 'hdr__nav', 'nav', menu='main', links=links, aria_label='Main', cta_text=h.find(class_='menu').find('a', class_='btn').get_text(strip=True),
            cta_link={'url': '/contact/#enquiry', 'is_external': '', 'nofollow': ''}),
        button(cta, hide_tablet='hidden-tablet', hide_mobile='hidden-mobile'),
    ]
    return [con('hdr', [con('hdr__row', row, 'row', content_width='boxed', container_type='flex', flex_direction='row')], 'hdr',
                html_tag='header', ac_header='yes')]

def footer_data():
    soup = BeautifulSoup(open(os.path.join(SRC, 'index.html'), encoding='utf-8').read(), 'html.parser')
    f = soup.find('footer')
    f.find(class_='totop').decompose()
    for dl in f.select('dl.ftr__contact'):
        dl['class'] = ['ftr__contact', 'ftr-dl']
    sec = section(f, 'footer')
    sec['settings']['html_tag'] = 'footer'
    sec['settings']['css_classes'] = 'ac-ftr'
    sec['elements'].append(wid('ac-back-to-top', '', 'top', label='Back to top', after=0.9))
    return [sec]

def inner_flags(els, depth=0):
    for e in els:
        e['isInner'] = depth > 0 and e['elType'] == 'container'
        inner_flags(e.get('elements', []), depth + 1)
    return els

def page_data(path):
    soup = BeautifulSoup(open(os.path.join(SRC, path), encoding='utf-8').read(), 'html.parser')
    for dl in soup.select('.visit dl'):
        dl['class'] = ['visit-dl']
    for dl in soup.select('.protect dl'):
        dl['class'] = ['protect-dl']
    main = soup.find('main')
    els = []
    for t in main.find_all(recursive=False):
        c = classes(t)
        if 'hero' in c or 'svc' in c or 'ind' in c or 'toc' in c:
            els += SPECIAL[next(k for k in c if k in SPECIAL)](t)
        else:
            els.append(section(t, path))
    title = soup.find('title').get_text().split(' – ')[0]
    desc = soup.find('meta', attrs={'name': 'description'})['content']
    return els, title, desc

SECTIONS = [
    ('Acme – Home hero', 'home', 0), ('Acme – Inner page hero', 'about', 0), ('Acme – Section navigation', 'about', 1),
    ('Acme – Intro with chairman', 'home', 1), ('Acme – Services row (pinned)', 'home', 2), ('Acme – Photo band', 'home', 3),
    ('Acme – Industries list', 'home', 4), ('Acme – Why Acme', 'home', 5), ('Acme – Process steps', 'home', 6),
    ('Acme – Enquiry with form', 'home', 7), ('Acme – Split text and photo', 'about', 2), ('Acme – Values', 'about', 4),
    ('Acme – Leadership', 'about', 6), ('Acme – FAQ', 'uniformed-guarding', 5), ('Acme – Related services', 'uniformed-guarding', 6),
    ('Acme – Closing band', 'about', 7), ('Acme – Contact form', 'contact', 3), ('Acme – Map', 'contact', 5),
]

if __name__ == '__main__':
    os.makedirs(os.path.join(OUT, 'pages'), exist_ok=True)
    manifest = []
    built = {}
    for path, slug, title, parent in PAGES:
        _seq[0] = 0
        els, doc_title, desc = page_data(path)
        built[slug] = inner_flags(layout.walk(els))
        json.dump(built[slug], open(os.path.join(OUT, 'pages', slug + '.json'), 'w', encoding='utf-8'), ensure_ascii=False)
        manifest.append({'slug': slug, 'title': title, 'parent': parent, 'doc_title': doc_title, 'description': desc})
        print(f'{slug:30} {len(json.dumps(els)) // 1024:4} KB  {len(els)} sections')
    json.dump(manifest, open(os.path.join(OUT, 'pages.json'), 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
    # Saved section templates (Templates → Saved Templates → Sections): each a copy of a section from an approved page
    os.makedirs(os.path.join(OUT, 'sections'), exist_ok=True)
    for f in glob.glob(os.path.join(OUT, 'sections', '*.json')):
        os.remove(f)
    for n, (title, slug, idx) in enumerate(SECTIONS, 1):
        el = copy.deepcopy(built[slug][idx])
        el['settings'].pop('_element_id', None)  # anchors belong to the page the section is placed on
        json.dump({'title': title, 'content': [el]}, open(os.path.join(OUT, 'sections', f'{n:02d}-' + re.sub(r'[^a-z0-9]+', '-', title.lower()).strip('-') + '.json'), 'w', encoding='utf-8'), ensure_ascii=False)
    print(len(SECTIONS), 'section templates')
    for name, fn in (('header', header_data), ('footer', footer_data)):
        _seq[0] = 0
        json.dump(inner_flags(layout.walk(fn())), open(os.path.join(OUT, name + '.json'), 'w', encoding='utf-8'), ensure_ascii=False)
        print(name, 'ok')
