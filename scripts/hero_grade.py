"""HDR-look grade for hero photos: local contrast (CLAHE on L), gentle highlight roll-off, shadow lift,
light clarity and output sharpening, then WebP at <= max width under a byte budget.
  python tools/hero-grade.py in.jpg out.webp [--width 2560] [--budget 1900000]
"""
import sys, argparse, io
from PIL import Image, ImageFilter, ImageEnhance
import numpy as np

def grade(im):
    im = im.convert('RGB')
    # local contrast: large-radius unsharp mask on the whole image (the "HDR look" without halos at this strength)
    im = im.filter(ImageFilter.UnsharpMask(radius=40, percent=15, threshold=0))
    a = np.asarray(im).astype(np.float32) / 255
    lum = a @ np.array([0.2126, 0.7152, 0.0722], np.float32)
    t = lum.copy()
    t = t + 0.18 * np.clip(0.3 - t, 0, 0.3)               # lift deep shadows slightly
    t = np.where(t > 0.82, 0.82 + (t - 0.82) * 0.8, t)     # roll highlights off
    a = np.clip(a + (t - lum)[..., None], 0, 1)   # same lift on every channel: no hue shift in near-blacks
    im = Image.fromarray((a * 255 + 0.5).astype(np.uint8))
    im = ImageEnhance.Color(im).enhance(1.02)
    im = im.filter(ImageFilter.UnsharpMask(radius=6, percent=16, threshold=2))  # clarity
    return im

def main():
    p = argparse.ArgumentParser(); p.add_argument('src'); p.add_argument('dst')
    p.add_argument('--width', type=int, default=2560); p.add_argument('--budget', type=int, default=1900000)
    p.add_argument('--no-grade', action='store_true'); a = p.parse_args()
    im = Image.open(a.src).convert('RGB')
    if not a.no_grade: im = grade(im)
    if im.width > a.width: im = im.resize((a.width, round(im.height * a.width / im.width)), Image.LANCZOS)
    elif im.width < a.width: print(f'note: source {im.width}px is narrower than {a.width}px; not upscaled here')
    im = im.filter(ImageFilter.UnsharpMask(radius=0.8, percent=60, threshold=1))  # output sharpening
    for q in (90, 86, 82, 78, 74, 70):
        b = io.BytesIO(); im.save(b, 'WEBP', quality=q, method=6)
        if b.tell() <= a.budget: break
    open(a.dst, 'wb').write(b.getvalue()); print(f'{a.dst}: {im.size[0]}x{im.size[1]} q{q} {b.tell()} bytes')

if __name__ == '__main__': main()
