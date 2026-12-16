"""Monta capas e card do LinkedIn em cima dos fundos gerados. Uso local."""
from pathlib import Path

from PIL import Image, ImageDraw, ImageFilter, ImageFont

ROOT = Path(r"c:\Projetos\diegopereirace\_arquivos\linkedin")
BG = Path(r"C:\Users\diego\.cursor\projects\c-Projetos-diegopereirace\assets")
LOGO = Path(r"c:\Projetos\diegopereirace\assets\imgs\logo-header.png")

GOLD = (229, 184, 91, 255)
GOLD_DIM = (184, 137, 51, 255)
EMERALD = (52, 211, 153, 255)
WHITE = (248, 250, 252, 255)
SLATE = (203, 213, 225, 255)
MUTED = (148, 163, 184, 255)

FONT = Path(r"C:\Windows\Fonts")
F_BOLD = ImageFont.truetype(str(FONT / "calibrib.ttf"), 64)
F_SUB = ImageFont.truetype(str(FONT / "calibri.ttf"), 28)
F_EYE = ImageFont.truetype(str(FONT / "consola.ttf"), 18)
F_META = ImageFont.truetype(str(FONT / "consola.ttf"), 18)
F_QUOTE = ImageFont.truetype(str(FONT / "georgiai.ttf"), 34)
F_QUOTE_SM = ImageFont.truetype(str(FONT / "calibri.ttf"), 22)
F_CARD_BRAND = ImageFont.truetype(str(FONT / "calibrib.ttf"), 42)
F_CARD_URL = ImageFont.truetype(str(FONT / "consola.ttf"), 26)
F_CARD_SUB = ImageFont.truetype(str(FONT / "calibri.ttf"), 26)
F_CARD_SM = ImageFont.truetype(str(FONT / "calibri.ttf"), 20)


def cover(src: Path, w: int, h: int) -> Image.Image:
    im = Image.open(src).convert("RGBA")
    sw, sh = im.size
    scale = max(w / sw, h / sh)
    im = im.resize((round(sw * scale), round(sh * scale)), Image.Resampling.LANCZOS)
    left = (im.width - w) // 2
    top = (im.height - h) // 2
    return im.crop((left, top, left + w, top + h))


def scrim_right(im: Image.Image, start: float, peak: int = 150) -> None:
    w, h = im.size
    mask = Image.new("L", (w, 1), 0)
    x0 = int(w * start)
    x1 = int(w * (start + 0.22))
    for x in range(w):
        if x < x0:
            a = 0
        elif x < x1:
            a = int(peak * (x - x0) / (x1 - x0))
        else:
            a = peak
        mask.putpixel((x, 0), a)
    mask = mask.resize((w, h))
    veil = Image.new("RGBA", (w, h), (2, 6, 23, 255))
    veil.putalpha(mask)
    im.alpha_composite(veil)


def scrim_box(im: Image.Image, box, alpha: int = 150, radius: int = 24) -> None:
    veil = Image.new("RGBA", im.size, (0, 0, 0, 0))
    ImageDraw.Draw(veil).rounded_rectangle(box, radius=radius, fill=(2, 6, 23, alpha))
    veil = veil.filter(ImageFilter.GaussianBlur(8))
    im.alpha_composite(veil)


def key_logo(size: int) -> Image.Image:
    logo = Image.open(LOGO).convert("RGBA")
    pixels = []
    for r, g, b, a in logo.getdata():
        if r < 22 and g < 22 and b < 22:
            pixels.append((0, 0, 0, 0))
        else:
            pixels.append((r, g, b, a))
    logo.putdata(pixels)
    logo.thumbnail((size, size), Image.Resampling.LANCZOS)
    return logo


def tracked(draw, xy, text, font, fill, tracking=1.4):
    x, y = xy
    for ch in text:
        draw.text((x, y), ch, font=font, fill=fill)
        x += draw.textlength(ch, font=font) + tracking
    return x


def line_width(text, font, tracking=0):
    dummy = ImageDraw.Draw(Image.new("RGB", (1, 1)))
    return dummy.textlength(text, font=font) + tracking * max(0, len(text) - 1)


def banner_role(im: Image.Image) -> Image.Image:
    scrim_box(im, (660, 36, 1548, 300), alpha=188, radius=22)
    draw = ImageDraw.Draw(im)
    x = 720
    y = 58
    eye = "21 ANOS EM TECNOLOGIA  ·  15 EM ENGENHARIA"
    tracked(draw, (x, y), eye, F_EYE, GOLD, tracking=0.6)
    y += 34
    draw.rounded_rectangle((x, y, x + 72, y + 3), radius=2, fill=EMERALD)
    y += 18
    draw.text((x, y), "Dev Sênior", font=F_BOLD, fill=WHITE)
    y += 74
    draw.text((x, y), "IA  ·  Python & React  ·  Arquiteto Drupal", font=F_SUB, fill=SLATE)
    y += 40
    draw.text((x, y), "PHP  ·  Drupal  ·  arquitetura", font=F_META, fill=EMERALD)
    return im


def wrap(text, font, max_w, tracking=0):
    words = text.split()
    lines, cur = [], ""
    for word in words:
        trial = word if not cur else cur + " " + word
        if line_width(trial, font, tracking) <= max_w:
            cur = trial
        else:
            if cur:
                lines.append(cur)
            cur = word
    if cur:
        lines.append(cur)
    return lines


def banner_quote(im: Image.Image) -> Image.Image:
    draw = ImageDraw.Draw(im)
    x, y = 640, 36
    quote = "Sistema bem desenhado."
    for line in wrap(quote, F_QUOTE, 860):
        draw.text((x, y), line, font=F_QUOTE, fill=WHITE)
        y += 46
    y += 6
    draw.rounded_rectangle((x, y, x + 72, y + 3), radius=2, fill=GOLD)
    y += 16
    draw.text((x, y), "Do desenho ao deploy", font=F_QUOTE_SM, fill=GOLD)
    y += 32
    draw.text((x, y), "PHP  ·  Drupal  ·  Python  ·  React  ·  IA", font=F_META, fill=SLATE)
    return im


def card(im: Image.Image) -> Image.Image:
    veil = Image.new("RGBA", im.size, (2, 6, 23, 78))
    im.alpha_composite(veil)
    logo = key_logo(72)
    lx = (im.width - logo.width) // 2
    im.alpha_composite(logo, (lx, 148))
    draw = ImageDraw.Draw(im)
    brand_l, brand_r = "DiegoPereira", "{dev}"
    gap = 2
    total = line_width(brand_l, F_CARD_BRAND) + gap + line_width(brand_r, F_CARD_BRAND)
    x = (im.width - total) / 2
    y = 240
    draw.text((x, y), brand_l, font=F_CARD_BRAND, fill=WHITE)
    draw.text((x + line_width(brand_l, F_CARD_BRAND) + gap, y), brand_r, font=F_CARD_BRAND, fill=EMERALD)
    url = "diegopereirace.com.br"
    draw.text(((im.width - line_width(url, F_CARD_URL)) / 2, 304), url, font=F_CARD_URL, fill=GOLD)
    sub = "Dev Sênior  ·  IA, Python e React"
    draw.text(((im.width - line_width(sub, F_CARD_SUB)) / 2, 356), sub, font=F_CARD_SUB, fill=SLATE)
    sm = "Arquitetura estável, do desenho ao deploy"
    draw.text(((im.width - line_width(sm, F_CARD_SM)) / 2, 398), sm, font=F_CARD_SM, fill=MUTED)
    return im


def main():
    role = banner_role(cover(BG / "linkedin-bg-onda.jpg", 1584, 396))
    quote = banner_quote(cover(BG / "linkedin-bg-fundacao.jpg", 1584, 396))
    featured = card(cover(BG / "linkedin-bg-card.jpg", 1200, 627))
    role.save(ROOT / "capa-dev-senior.png", "PNG")
    quote.save(ROOT / "capa-fundacao.png", "PNG")
    featured.save(ROOT / "destaque-site.png", "PNG")
    print("ok", role.size, quote.size, featured.size)


if __name__ == "__main__":
    main()
