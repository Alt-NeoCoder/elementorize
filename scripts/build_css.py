"""Joins a plugin's front-end stylesheets in load order and minifies them into one file, so the front end
loads one render-blocking stylesheet instead of several. The sources stay the files to edit.

  python build_css.py <css-dir> <out-name> <source.css> [<source.css> ...]
  python build_css.py my-plugin/assets/css site.min.css font.css base.css widgets.css

Write the bundle into the same folder as the sources so relative font and icon URLs still resolve.
Register it in PHP only when it exists and SCRIPT_DEBUG is off, and keep the old handles as empty
aliases so dependants still resolve (see references/stage-3-build.md, "One stylesheet").

The minifier is deliberately cautious: it removes comments, collapses whitespace and drops spaces only
next to { } ; , and >. Spaces next to : + - * / are kept (".a :is(b)" and calc() stay intact).
Strings and url() contents are copied untouched. Prove equivalence afterwards with qa/css-equiv.mjs.
"""
import pathlib
import re
import sys


def minify(css: str) -> str:
    out, buf, i, n = [], [], 0, len(css)

    def flush():
        if buf:
            chunk = re.sub(r'\s+', ' ', ''.join(buf))
            out.append(re.sub(r'\s*([{};,>])\s*', r'\1', chunk))
            buf.clear()

    while i < n:
        c = css[i]
        if css.startswith('/*', i):
            end = css.find('*/', i + 2)
            i = n if end < 0 else end + 2
            buf.append(' ')
            continue
        if c in '"\'':
            flush()
            j = i + 1
            while j < n and css[j] != c:
                j += 2 if css[j] == '\\' else 1
            out.append(css[i:j + 1])
            i = j + 1
            continue
        if css.startswith('url(', i) and not css.startswith(('url("', "url('"), i):
            flush()
            j = css.find(')', i)
            out.append(css[i:j + 1])
            i = j + 1
            continue
        buf.append(c)
        i += 1
    flush()
    return ''.join(out).replace(';}', '}').strip() + '\n'


def build(css_dir, out_name, sources):
    root = pathlib.Path(css_dir)
    src = '\n'.join((root / f).read_text(encoding='utf-8') for f in sources)
    head = f'/* Built from {" + ".join(sources)} by build_css.py. Edit the sources, not this file. */\n'
    out = root / out_name
    out.write_text(head + minify(src), encoding='utf-8')
    before = sum((root / f).stat().st_size for f in sources)
    print(f'{out}: {out.stat().st_size} bytes from {before} bytes in {len(sources)} files')
    return out


if __name__ == '__main__':
    if len(sys.argv) < 4:
        sys.exit(__doc__)
    build(sys.argv[1], sys.argv[2], sys.argv[3:])
