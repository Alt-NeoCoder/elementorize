# Layout of every prototype component as native Elementor container and grid-item settings,
# so the panel shows (and edits) the real grid, gaps, padding, alignment and column placement.
# Breakpoints (kit): mobile <=767, mobile_extra <=1023, tablet <=1100, tablet_extra <=1279, laptop <=1599.
# The prototype's two breakpoints are tablet (1100) and mobile (767); values set for tablet carry down.
#
# A rule is keyed by a component class (no cf- prefix), or by 'parent > child' where child is a class or
# '@widgetType'. Values are plain or {'': desktop, 'tablet': .., 'mobile': ..}.

GAP = 'clamp(16px, 2.2vw, 32px)'
SEC = 'clamp(56px, 8.4vw, 128px)'
GUT = 'clamp(20px, 4vw, 64px)'
G12 = 'repeat(12, 1fr)'
FULL = '1 / -1'

def R(d=None, **bp):
    out = {'': d} if d is not None else {}
    out.update(bp)
    return out

L = {
    # header
    'hdr__row': dict(direction='row', align='center', gap=('28px', '0px'), minh=R('84px', tablet='72px', mobile='64px'), pad=('0px', GUT, '0px', GUT)),
    # sections and wraps
    'sec': dict(pad=(SEC, None, SEC, None)),
    'sec--tight': dict(pad=(None, None, 'clamp(40px, 5vw, 72px)', None)),
    'wrap': dict(pad=(None, GUT, None, GUT)),
    'is-ruled': dict(pad=('0px', None, None, None)),
    # hero
    'hero': dict(justify='flex-end', minh=R('max(680px, 100svh)', mobile='max(640px, 100svh)'), pad=('0px', '0px', '0px', '0px')),
    'hero--inner': dict(minh=R('max(600px, min(84svh, 960px))', mobile='max(560px, 86svh)')),
    'hero--plain': dict(minh=R('0px', mobile='max(560px, 86svh)')),  # the prototype's phone rule for inner heroes also applies here
    'hero__grid': dict(cols=G12, rows='auto', gap=(GAP, '0px'), galign='end', grow=True, pad=('140px', GUT, 'clamp(40px, 6vw, 72px)', GUT)),
    'hero--inner > hero__grid': dict(rows='1fr auto', gap=(GAP, '28px'), pad=(R('120px', mobile='84px'), GUT, 'clamp(40px, 6vw, 72px)', GUT)),
    'hero--plain > hero__grid': dict(pad=(R('120px', mobile='84px'), GUT, '64px', GUT)),
    'hero__copy': dict(col=R('6 / -1', tablet=FULL), gap=(R('28px', mobile='22px'),) * 2, align='flex-start'),
    'hero__cue': dict(col=R('1 / 5', tablet=FULL), row=R('1', tablet='2'), direction='row', wrap='nowrap', align='center', gap=('16px', '16px'), margin=(R('0px', tablet='36px'), '0px', '0px', '0px')),
    'crumbs': dict(col=FULL, direction='row', wrap='wrap', gap=('10px', '10px'), align='center'),
    'hero__grid > hero__title': dict(col=R('1 / 9', tablet=FULL)),
    'hero__aside': dict(col=R('9 / -1', tablet=FULL), gap=('24px', '24px'), align='flex-start', pad=('0px', '0px', '6px', '0px')),
    'hero__btns': dict(direction=R('row', mobile='column'), wrap='wrap', gap=('10px', '10px'), align=R('center', mobile='stretch')),
    # frames
    'frame': dict(gap=('0px', '0px')),
    'strip': dict(direction='row', justify='space-between', gap=('16px', '16px'), pad=('14px', '0px', '0px', '0px')),
    'plate': dict(gap=('2px', '2px'), pad=('14px', '16px', '14px', '16px')),
    # intro
    'intro__grid': dict(cols=G12, rows='auto', gap=(GAP, '48px'), galign='start', margin=('clamp(48px, 7vw, 104px)', '0px', '0px', '0px'), pad=('clamp(32px, 4vw, 48px)', '0px', '0px', '0px')),
    'intro__text': dict(col=R('1 / 6', tablet=FULL), gap=('20px', '20px')),
    'intro__photo': dict(col=R('6 / 10', tablet='1 / 8', mobile=FULL)),
    'chair': dict(col=R('10 / -1', tablet='8 / -1', mobile=FULL)),
    'chair__panel': dict(gap=('20px', '20px'), pad=('28px', '24px', '28px', '24px'), grow=True, minh=R(None, mobile='300px')),
    # services row
    'svc': dict(pad=(SEC, '0px', '0px', '0px')),
    'svc__pin': dict(gap=('0px', '0px')),
    'svc__head': dict(cols=G12, rows='auto', gap=(GAP, '0px'), galign='end', pad=('0px', GUT, 'clamp(32px, 4vw, 56px)', GUT)),
    'svc__head > display': dict(col=R('1 / 7', tablet='1 / 9', mobile=FULL)),
    'svc__count': dict(col=R('7 / 9', tablet='10 / -1')),
    'svc__aside': dict(col=R('9 / -1', tablet=FULL), cols=R('1fr', tablet='1fr auto', mobile='1fr'), rows='auto', gap=('24px', '24px'), galign='end',
                       margin=(R('0px', tablet='28px'), '0px', '0px', '0px')),
    'rail': dict(direction='row', gap=('0px', '0px'), wrap='nowrap'),
    'card': dict(gap=(R('12px'),) * 2, pad=(R('clamp(16px, 1.6vw, 24px)', mobile='20px'),) * 4),
    'card__foot': dict(direction='row', justify='space-between', align='center', gap=('12px', '12px'), pad=('6px', '0px', '0px', '0px')),
    # band
    'band': dict(justify='flex-end', minh=R('min(92svh, 860px)', mobile='620px'), margin=(SEC, '0px', '0px', '0px'), pad=('0px', '0px', '0px', '0px')),
    'band--close': dict(minh=R('min(78svh, 720px)', mobile='620px')),
    'band__grid': dict(cols=G12, rows='auto', gap=(GAP, '0px'), galign='end', grow=True, pad=('clamp(48px, 6vw, 80px)', GUT, 'clamp(48px, 6vw, 80px)', GUT)),
    'band__title': dict(col=R('6 / -1', tablet=FULL), row=R('1', tablet='1')),
    'band__aside': dict(col=R('1 / 5', tablet='1 / 8', mobile=FULL), row=R('1', tablet='2'), gap=('24px', '24px'), align='flex-start',
                        pad=('0px', '0px', '8px', '0px'), margin=(R('0px', tablet='28px'), '0px', '0px', '0px')),
    # industries (home)
    'ind': dict(pad=(SEC, '0px', SEC, '0px')),
    'ind__close': dict(cols=G12, rows='auto', gap=(GAP, '0px'), galign='end', margin=('clamp(64px, 8vw, 120px)', '0px', '0px', '0px')),
    'ind__close > title': dict(col=R('1 / 6', tablet=FULL)),
    'ind__values': dict(col=R('7 / -1', tablet=FULL)),
    # why
    'why__top': dict(cols=G12, rows='auto', gap=(GAP, '40px'), galign='end'),
    'why__photo': dict(col=R('1 / 8', tablet=FULL)),
    'why__head': dict(col=R('9 / -1', tablet=FULL), gap=('24px', '24px'), pad=('0px', '0px', R('44px', tablet='0px'), '0px')),
    'cols': dict(cols=R('repeat(4, 1fr)', tablet='repeat(2, 1fr)', mobile='1fr'), rows='auto', gap=(GAP, R('0px', tablet='40px')), galign='start',
                 margin=('clamp(56px, 7vw, 96px)', '0px', '0px', '0px')),
    'col': dict(gap=('12px', '12px'), pad=('22px', '0px', '0px', '0px')),
    # steps
    'steps__head': dict(cols=G12, rows='auto', gap=(GAP, R('0px', tablet='20px')), galign='end'),
    'steps__head > display': dict(col=R('1 / 8', tablet=FULL)),
    'steps__head > @text-editor': dict(col=R('9 / -1', tablet=FULL)),
    # enquiry
    'enq__grid': dict(cols=G12, rows='auto', gap=(GAP, '56px'), galign='start'),
    'enq__info': dict(col=R('1 / 6', tablet=FULL), gap=('28px', '28px')),
    'enq__grid > form': dict(col=R('7 / -1', tablet=FULL)),
    'enq__grid > form-note': dict(col=R('7 / -1', tablet=FULL)),
    'visit': dict(gap=('6px', '6px')),
    'visit-dl': dict(gap=('0px', '0px')),
    'visit-dl > dl-row': dict(cols=R('150px 1fr', mobile='1fr'), rows='auto', gap=('16px', R('0px', mobile='2px')), pad=('14px', '0px', '14px', '0px')),
    'ic-label': dict(direction='row', align='center', gap=('10px', '10px')),
    # footer
    'ftr': dict(pad=('clamp(64px, 8vw, 112px)', GUT, '32px', GUT)),
    'ftr__top': dict(direction='row', justify='space-between', align='flex-end', wrap='wrap', gap=('32px', '32px'), pad=('0px', '0px', 'clamp(40px, 5vw, 72px)', '0px')),
    'ftr__grid': dict(cols=R('1.4fr 1.2fr 1.2fr 1fr 1fr', tablet='1fr 1fr 1fr', mobile='1fr 1fr'), rows='auto', gap=(GAP, GAP), galign='start',
                      pad=('clamp(40px, 5vw, 64px)', '0px', 'clamp(40px, 5vw, 64px)', '0px')),
    'ftr__contact': dict(col=R(None, tablet=FULL), gap=('24px', '24px')),
    'ftr-dl > dl-row': dict(gap=('6px', '6px')),
    'ftr__base': dict(direction='row', justify='space-between', wrap='wrap', gap=('16px', '16px'), pad=('24px', '0px', '0px', '0px')),
    # inner pages
    'shead': dict(cols=G12, rows='auto', gap=(GAP, '20px'), galign='end', margin=('0px', '0px', 'clamp(40px, 5vw, 72px)', '0px')),
    'shead > display': dict(col=R('1 / 8', tablet=FULL)),
    'shead > @text-editor': dict(col=R('9 / -1', tablet=FULL)),
    'split': dict(cols=G12, rows='auto', gap=(GAP, '44px'), galign='start'),
    'split__text': dict(col=R('1 / 6', tablet=FULL), gap=('22px', '22px')),
    'split__media': dict(col=R('7 / -1', tablet=FULL)),
    'split--rev > split__text': dict(col=R('8 / -1', tablet=FULL), row=R('1', tablet='auto')),
    'split--rev > split__media': dict(col=R('1 / 7', tablet=FULL), row=R('1', tablet='auto')),
    'facts': dict(gap=('0px', '0px')),
    'fact': dict(cols=R('minmax(0, 15rem) 1fr', mobile='1fr'), rows='auto', gap=('24px', '4px'), pad=('16px', '0px', '16px', '0px')),
    'nums': dict(rows='auto', gap=(GAP, '48px'), galign='start'),
    'nums > @container': dict(gap=(R('12px'),) * 2, pad=('20px', '0px', '0px', '0px')),
    'nums--big > @container': dict(gap=('18px', '18px'), pad=('24px', '0px', '0px', '0px')),
    'rows': dict(gap=('0px', '0px')),
    'rows > @container': dict(cols=R(G12, mobile='2.5rem 1fr'), rows='auto', gap=(GAP, R('0px', tablet='10px')), galign='baseline', pad=('clamp(24px, 3vw, 40px)', '0px', 'clamp(24px, 3vw, 40px)', '0px')),
    'rows > @container > @heading': dict(col=R('2 / 7', tablet='2 / -1', mobile='2')),
    'rows__n': dict(col=R('1 / 2', mobile='1')),
    'rows > @container > @text-editor': dict(col=R('8 / -1', tablet='2 / -1', mobile='2')),
    'mv': dict(cols=R('1fr 1fr', mobile='1fr'), rows='auto', gap=(GAP, GAP)),
    'mv__panel': dict(gap=('28px', '28px'), justify='space-between', minh=R('clamp(360px, 34vw, 480px)', mobile='300px'), pad=('clamp(24px, 3vw, 40px)',) * 4, grow=True),
    'mv__panel > @text-editor': dict(margin=('0px', '0px', '28px', '0px')),  # the prototype's empty third grid row adds one gap below the text
    'vals': dict(cols=G12, rows='auto', gap=(GAP, '40px'), galign='start'),
    'vals__media': dict(col=R('1 / 6', mobile=FULL)),
    'vals__body': dict(col=R('7 / -1', mobile=FULL), gap=('0px', '0px')),
    'vals__body > display': dict(margin=('0px', '0px', '16px', '0px')),
    'vrows': dict(gap=('0px', '0px'), margin=('clamp(32px, 4vw, 56px)', '0px', '0px', '0px')),
    'vrows > @container': dict(gap=('8px', '8px'), pad=('24px', '0px', '24px', 'calc(3.5rem + 16px)')),
    'quad': dict(cols=R('1fr 1fr', mobile='1fr'), rows='auto', gap=(GAP, '48px')),
    'leaders': dict(cols=R('1fr 1fr', mobile='1fr'), rows='auto', gap=(GAP, GAP)),
    'leader': dict(gap=('18px', '18px'), pad=('clamp(24px, 3vw, 40px)',) * 4),
    'leader__chips': dict(direction='row', wrap='wrap', gap=('8px', '8px'), pad=('18px', '0px', '0px', '0px')),
    'faq__grid': dict(cols=G12, rows='auto', gap=(GAP, '40px'), galign='start'),
    'faq__head': dict(col=R('1 / 5', tablet=FULL), gap=('20px', '20px')),
    'faq__list': dict(col=R('6 / -1', tablet=FULL)),
    'rel__head': dict(direction='row', justify='space-between', align='flex-end', gap=('24px', '24px'), margin=('0px', '0px', 'clamp(28px, 3vw, 44px)', '0px')),
    'rel__grid': dict(cols=R('repeat(3, 1fr)', mobile='none'), rows='auto', gap=('0px', '0px'), flow=R('row', mobile='column')),
    'phases': dict(cols=R('1fr 1fr', mobile='1fr'), rows='auto', gap=(GAP, GAP)),
    'phase': dict(gap=('22px', '22px')),
    'igrid': dict(cols=R('1fr 1fr', mobile='1fr'), rows='auto', gap=('clamp(24px, 6vw, 112px)', 'clamp(56px, 7vw, 104px)'), galign='start'),
    'iitem': dict(gap=('18px', '18px')),
    'iitem__top': dict(direction='row', justify='space-between', align='center', gap=('16px', '16px')),
    'iitem__rec': dict(cols='1fr', rows='auto', gap=('10px', '10px'), pad=('16px', '0px', '0px', '0px')),
    'choose': dict(gap=('0px', '0px')),
    'choose__a': dict(cols=R(G12, mobile='2.5rem 1fr'), rows='auto', gap=(GAP, R('0px', mobile='8px')), galign='baseline', pad=('clamp(22px, 2.6vw, 34px)', '0px', 'clamp(22px, 2.6vw, 34px)', '0px')),
    'choose__a > rows__n': dict(col=R('1 / 2', mobile='1')),
    'choose__q': dict(col=R('2 / 8', mobile='2')),
    'choose__s': dict(col=R('9 / -1', mobile='2')),
    'cdetails': dict(cols=R('repeat(4, 1fr)', tablet='1fr 1fr', mobile='1fr'), rows='auto', gap=(GAP, R(GAP, tablet='32px'))),
    'cdetails > dl-row': dict(gap=('8px', '8px'), pad=('18px', '0px', '0px', '0px')),
    'cform': dict(cols=G12, rows='auto', gap=(GAP, '40px'), galign='start'),
    'cform__main': dict(col=R('1 / 8', tablet=FULL), gap=('28px', '28px')),
    'cform__side': dict(col=R('9 / -1', tablet=FULL)),
    'protect': dict(cols='1fr', rows='auto', gap=('18px', '18px'), pad=('clamp(24px, 2.6vw, 36px)',) * 4),
    'protect-dl > dl-row': dict(direction='row', justify='space-between', gap=('16px', '16px'), pad=('12px', '0px', '12px', '0px')),
    'map': dict(cols=G12, rows='auto', gap=(GAP, '32px'), galign='end'),
    'map__text': dict(col=R('1 / 5', tablet=FULL), gap=('16px', '16px'), justify='flex-end'),
    'map__frame': dict(col=R('6 / -1', tablet=FULL)),
    'prose': dict(gap=('18px', '18px')),
}

ALIGN_GRID = {'start': 'start', 'end': 'end', 'center': 'center', 'stretch': 'stretch', 'baseline': 'baseline'}


def _resp(v):
    return v if isinstance(v, dict) else {'': v}


def _put(s, key, v, conv=lambda x: x):
    for bp, x in _resp(v).items():
        if x is None:
            continue
        s[key + ('_' + bp if bp else '')] = conv(x)


def _box(vals, kind):
    """(top, right, bottom, left) each plain or responsive -> per-breakpoint custom dimensions, merged with what is there."""
    out = {}
    bps = set()
    for v in vals:
        if v is not None:
            bps |= set(_resp(v).keys())
    for bp in sorted(bps, key=lambda b: ['', 'laptop', 'tablet_extra', 'tablet', 'mobile_extra', 'mobile'].index(b)):
        sides = []
        for v in vals:
            r = _resp(v) if v is not None else {}
            # inherit the desktop value of a side when only another side changes at this breakpoint
            sides.append(r.get(bp, r.get('', None)))
        out[bp] = sides
    return out


def apply(el, s, rule, is_container, parent_ct):
    for k, v in rule.items():
        if k in ('direction', 'justify', 'align', 'wrap') and is_container:
            s['container_type'] = s.get('container_type', 'flex') if 'cols' not in rule else 'grid'
            _put(s, {'direction': 'flex_direction', 'justify': 'flex_justify_content', 'align': 'flex_align_items', 'wrap': 'flex_wrap'}[k], v)
        elif k == 'cols' and is_container:
            s['container_type'] = 'grid'
            _put(s, 'grid_columns_grid', v, lambda x: {'unit': 'custom', 'size': x, 'sizes': []})
        elif k == 'rows' and is_container:
            _put(s, 'grid_rows_grid', v, lambda x: {'unit': 'custom', 'size': x, 'sizes': []})
        elif k == 'flow' and is_container:
            _put(s, 'grid_auto_flow', v)
        elif k == 'galign' and is_container:
            _put(s, 'grid_align_items', v)
        elif k == 'gacontent' and is_container:
            _put(s, 'grid_align_content', v)
        elif k == 'gap' and is_container:
            col, row = v
            bps = set(_resp(col)) | set(_resp(row))
            key = 'grid_gaps' if (s.get('container_type') == 'grid' or 'cols' in rule) else 'flex_gap'
            for bp in bps:
                c = _resp(col).get(bp, _resp(col).get(''))
                r = _resp(row).get(bp, _resp(row).get(''))
                s[key + ('_' + bp if bp else '')] = {'column': c, 'row': r, 'isLinked': c == r, 'unit': 'custom', 'size': ''}
        elif k == 'pad' and is_container:
            for bp, sides in _box(v, 'padding').items():
                cur = s.get('padding' + ('_' + bp if bp else ''), {})
                old = [cur.get(x) for x in ('top', 'right', 'bottom', 'left')]
                sides = [n if n is not None else (o if o not in (None, '') else '0px') for n, o in zip(sides, old)]
                s['padding' + ('_' + bp if bp else '')] = {'unit': 'custom', 'top': sides[0], 'right': sides[1], 'bottom': sides[2], 'left': sides[3], 'isLinked': False}
        elif k == 'margin':
            key = 'margin' if is_container else '_margin'
            for bp, sides in _box(v, 'margin').items():
                sides = [x if x is not None else '0px' for x in sides]
                s[key + ('_' + bp if bp else '')] = {'unit': 'custom', 'top': sides[0], 'right': sides[1], 'bottom': sides[2], 'left': sides[3], 'isLinked': False}
        elif k == 'minh' and is_container:
            _put(s, 'min_height', v, lambda x: {'unit': 'custom', 'size': x, 'sizes': []})
        elif k == 'grow':
            s['_flex_size'] = 'grow'
        elif k in ('col', 'row'):
            base = ('' if is_container else '_') + ('grid_column' if k == 'col' else 'grid_row')
            for bp, x in _resp(v).items():
                sfx = '_' + bp if bp else ''
                if x is None:
                    continue
                s[base + sfx] = 'custom'
                s[base + '_custom' + sfx] = x


def classes_of(el):
    s = el['settings']
    raw = (s.get('css_classes') or s.get('_css_classes') or '').split()
    return [c[3:] if c.startswith('cf-') else c for c in raw]


def matches(sel, el):
    if sel.startswith('@'):
        kind = sel[1:]
        return el.get('widgetType') == kind or (kind == 'container' and el['elType'] == 'container')
    return sel in classes_of(el)


def walk(els, chain=()):
    """chain: tuple of ancestor elements, nearest last."""
    for el in els:
        s = el['settings']
        is_c = el['elType'] == 'container'
        for key, rule in L.items():
            parts = [p.strip() for p in key.split('>')]
            if not matches(parts[-1], el):
                continue
            # each earlier part must match the nearest ancestors in order (direct-child chain)
            anc = list(chain)
            ok = True
            for p in reversed(parts[:-1]):
                if not anc or not matches(p, anc[-1]):
                    ok = False
                    break
                anc.pop()
            if ok:
                apply(el, s, rule, is_c, None)
        walk(el.get('elements', []), chain + (el,))
    return els
