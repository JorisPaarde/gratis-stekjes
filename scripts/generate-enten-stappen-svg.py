#!/usr/bin/env python3
"""Genereer consistente stap-illustraties voor fruitbomen-enten (eigen werk, CC0).

Layout (vast voor alle tekeningen):
  - titelstrook bovenaan
  - tekenvlak in het midden
  - vaste bijschriftstrook onderaan (geen tekst over vormen)
  - zijkantlabels met kort lijntje naast de vorm
"""

from __future__ import annotations

from pathlib import Path

OUT = Path(__file__).resolve().parents[1] / "public/assets/images/enten/stappen"
OUT_ROOT = OUT.parent
W, H = 360, 240

# Sitekleuren · vaste lijndikte
STROKE = 1.6
FOREST = "#1f4d2b"
FOREST_DEEP = "#163820"
ORANGE = "#e8833a"
CAMBIUM = "#3d9e4a"
UNDER = "#c49a6c"
ENT = "#e8c48a"
WOOD = "#f3e2c4"  # blootgelegd hout (snijvlak)
BARK = "#8a5a3b"
BG = "#eef6ea"
MUTED = "#5b5550"
WAX = "#f2c9a5"

# Layoutzones
TITLE_Y = 20
DRAW_TOP = 34
DRAW_BOTTOM = 198  # tekening eindigt hier
CAPTION_Y = 222  # vaste bijschriftstrook
CAPTION_BAND_Y = 206


def esc(text: str) -> str:
    return (
        text.replace("&", "&amp;")
        .replace("<", "&lt;")
        .replace(">", "&gt;")
    )


def svg(body: str, title: str) -> str:
    return f'''<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {W} {H}" width="{W}" height="{H}" role="img" aria-labelledby="t">
  <title id="t">{esc(title)}</title>
  <defs>
    <marker id="arr" markerWidth="7" markerHeight="7" refX="6" refY="3.5" orient="auto">
      <polygon points="0 0, 7 3.5, 0 7" fill="{ORANGE}"/>
    </marker>
    <marker id="arrg" markerWidth="7" markerHeight="7" refX="6" refY="3.5" orient="auto">
      <polygon points="0 0, 7 3.5, 0 7" fill="{FOREST_DEEP}"/>
    </marker>
  </defs>
  <rect width="{W}" height="{H}" rx="12" fill="{BG}"/>
  <rect x="0" y="{CAPTION_BAND_Y}" width="{W}" height="{H - CAPTION_BAND_Y}" fill="{BG}"/>
  <line x1="16" y1="{CAPTION_BAND_Y}" x2="{W - 16}" y2="{CAPTION_BAND_Y}" stroke="{FOREST}" stroke-width="0.6" opacity="0.25"/>
  {body}
</svg>
'''


def title(text: str) -> str:
    return (
        f'<text x="16" y="{TITLE_Y}" font-family="system-ui,sans-serif" '
        f'font-size="12" font-weight="700" fill="{FOREST_DEEP}">{esc(text)}</text>'
    )


def caption(text: str) -> str:
    return (
        f'<text x="16" y="{CAPTION_Y}" font-family="system-ui,sans-serif" '
        f'font-size="12" font-weight="700" fill="{FOREST_DEEP}">{esc(text)}</text>'
    )


def side_label(tx: float, ty: float, text: str, ax: float, ay: float) -> str:
    """Label naast de vorm met kort lijntje naar ankerpunt (ax, ay)."""
    return "\n".join([
        f'<path d="M{ax} {ay} L{tx - 4} {ty - 3}" fill="none" stroke="{FOREST_DEEP}" '
        f'stroke-width="1.2" stroke-linecap="round"/>',
        f'<text x="{tx}" y="{ty}" font-family="system-ui,sans-serif" font-size="11" '
        f'font-weight="700" fill="{FOREST_DEEP}">{esc(text)}</text>',
    ])


def bud(cx: float, cy: float) -> str:
    """Knop wijst altijd omhoog (druppelvorm, punt boven)."""
    return (
        f'<path d="M{cx} {cy + 5.5} C{cx - 5} {cy + 2} {cx - 4} {cy - 6} {cx} {cy - 13} '
        f'C{cx + 4} {cy - 6} {cx + 5} {cy + 2} {cx} {cy + 5.5}Z" fill="{ORANGE}" '
        f'stroke="{FOREST_DEEP}" stroke-width="0.8"/>'
    )


def knife(x: float, y: float, angle: float = -35) -> str:
    """Eenvoudig mesje (oranje greep + lemmet)."""
    return (
        f'<g transform="translate({x} {y}) rotate({angle})">'
        f'<rect x="-18" y="-3" width="14" height="6" rx="1.5" fill="{ORANGE}" stroke="{FOREST_DEEP}" stroke-width="1"/>'
        f'<path d="M-4 -2.5 L16 0 L-4 2.5Z" fill="{MUTED}" stroke="{FOREST_DEEP}" stroke-width="1"/>'
        f'</g>'
    )


def cambium_edge(x1: float, y1: float, x2: float, y2: float) -> str:
    return (
        f'<path d="M{x1} {y1} L{x2} {y2}" fill="none" stroke="{CAMBIUM}" '
        f'stroke-width="3.2" stroke-linecap="round"/>'
    )


def stem_vertical(x: float, y: float, w: float, h: float, fill: str) -> str:
    """Recht stuk stam met cambiumranden onder de schors."""
    return "\n".join([
        f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="2.5" fill="{fill}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<rect x="{x + 1.5}" y="{y + 2}" width="2.8" height="{max(0, h - 4)}" rx="1" fill="{CAMBIUM}"/>',
        f'<rect x="{x + w - 4.3}" y="{y + 2}" width="2.8" height="{max(0, h - 4)}" rx="1" fill="{CAMBIUM}"/>',
    ])


def whip_scion_cut(cx: float, top: float, thick: float, cut_len: float, intact: float = 78) -> str:
    """
    Enthout zijaanzicht: intact stuk + lange schuine snede (±3–4× dikte).
    Knoppen horen op het intacte stuk (niet op het snijvlak).
    """
    x = cx - thick / 2
    slant_y = top + intact
    tip_y = slant_y + cut_len
    body = stem_vertical(x, top, thick, intact + 1, ENT)
    slant = (
        f'<polygon points="{x},{slant_y} {x + thick},{slant_y} '
        f'{x + thick},{slant_y + cut_len * 0.22} {x},{tip_y}" '
        f'fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>'
    )
    wood = (
        f'<polygon points="{x + 5},{slant_y + 4} {x + thick - 3},{slant_y + 3} '
        f'{x + thick - 3},{slant_y + cut_len * 0.2} {x + 6},{tip_y - 10}" '
        f'fill="{WOOD}" stroke="{FOREST_DEEP}" stroke-width="1"/>'
    )
    face = cambium_edge(x + 4, tip_y - 8, x + thick - 4, slant_y + 4)
    bark_l = cambium_edge(x + 2.4, slant_y, x + 2.4, tip_y - 2)
    return "\n".join([body, slant, wood, bark_l, face])


def whip_stock_cut(cx: float, bottom: float, thick: float, cut_len: float) -> str:
    """Onderstam met matching lange schuine snede bovenaan."""
    x = cx - thick / 2
    tip_y = bottom - cut_len - 18
    base_y = bottom
    body = (
        f'<polygon points="{x},{tip_y + cut_len * 0.22} {x + thick},{tip_y} '
        f'{x + thick},{base_y} {x},{base_y}" fill="{UNDER}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>'
    )
    wood = (
        f'<polygon points="{x + 4},{tip_y + cut_len * 0.24} {x + thick - 3},{tip_y + 4} '
        f'{x + thick - 3},{tip_y + cut_len * 0.5} {x + 5},{tip_y + cut_len * 0.72}" '
        f'fill="{WOOD}" stroke="{FOREST_DEEP}" stroke-width="1"/>'
    )
    face = cambium_edge(x + 5, tip_y + cut_len * 0.68, x + thick - 4, tip_y + 5)
    camb_l = cambium_edge(x + 2.4, tip_y + cut_len * 0.22, x + 2.4, base_y - 3)
    camb_r = cambium_edge(x + thick - 2.4, tip_y + 2, x + thick - 2.4, base_y - 3)
    return "\n".join([body, wood, face, camb_l, camb_r])


def whip_joined(cx: float, top: float, bottom: float, thick: float, cut_len: float) -> str:
    """Lange schuine overlap: snijvlakken over volle lengte tegen elkaar."""
    x = cx - thick / 2
    mid = (top + bottom) / 2
    y_left = mid - cut_len / 2
    y_right = mid + cut_len / 2
    stock = (
        f'<polygon points="{x},{y_left} {x + thick},{y_right} {x + thick},{bottom} {x},{bottom}" '
        f'fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>'
    )
    scion = (
        f'<polygon points="{x},{top} {x + thick},{top} {x + thick},{y_right} {x},{y_left}" '
        f'fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>'
    )
    seam = (
        f'<path d="M{x + 1} {y_left} L{x + thick - 1} {y_right}" fill="none" '
        f'stroke="{FOREST_DEEP}" stroke-width="1.4"/>'
    )
    wood = (
        f'<path d="M{x + 4} {y_left + 3} L{x + thick - 4} {y_right - 3}" fill="none" '
        f'stroke="{WOOD}" stroke-width="6" stroke-linecap="round"/>'
    )
    camb_face = cambium_edge(x + 3, y_left + 1, x + thick - 3, y_right - 1)
    camb_l = cambium_edge(x + 2.4, top + 3, x + 2.4, bottom - 3)
    camb_r = cambium_edge(x + thick - 2.4, top + 3, x + thick - 2.4, bottom - 3)
    return "\n".join([stock, scion, wood, seam, camb_l, camb_r, camb_face])


def wrap_bands(cx: float, y0: float, y1: float, half_w: float, n: int = 5) -> str:
    """Overlappende omwikkelbanden (dakpannen); ent eronder blijft deels zichtbaar."""
    parts = []
    band_h = 13
    step = max(5.0, (y1 - y0 - band_h) / max(n - 1, 1) * 0.72)
    for i in range(n):
        y = y0 + i * step
        parts.append(
            f'<ellipse cx="{cx}" cy="{y + band_h / 2}" rx="{half_w}" ry="{band_h / 2}" '
            f'fill="{ORANGE}" fill-opacity="0.72" stroke="{FOREST_DEEP}" stroke-width="1"/>'
        )
    return "\n".join(parts)


def write(name: str, aria: str, body: str) -> None:
    OUT.mkdir(parents=True, exist_ok=True)
    (OUT / name).write_text(svg(body, aria), encoding="utf-8")
    print("wrote", name)


# ——— Plakenten ———

cx, tw, cut = 150, 34, 88  # cut ≈ 2.8× dikte, tip boven bijschriftstrook

write(
    "plakenten-1.svg",
    "Plakenten stap 1: lange schuine snede aan de onderkant van het enthout",
    "\n".join([
        title("Enthout"),
        whip_scion_cut(cx, DRAW_TOP + 6, tw, cut, intact=72),
        # knoppen op intacte schors (rechts), omhoog
        bud(cx + tw / 2 + 1, DRAW_TOP + 24),
        bud(cx + tw / 2 + 1, DRAW_TOP + 44),
        bud(cx + tw / 2 + 1, DRAW_TOP + 64),
        knife(cx + tw / 2 + 48, DRAW_TOP + 118, -32),
        side_label(cx + tw / 2 + 72, DRAW_TOP + 132, "Mes", cx + tw / 2 + 40, DRAW_TOP + 122),
        caption("Lange schuine snede (±3–4× dikte) · cambium groen"),
    ]),
)

write(
    "plakenten-2.svg",
    "Plakenten stap 2: dezelfde lange schuine snede op de onderstam",
    "\n".join([
        title("Onderstam"),
        whip_stock_cut(cx, DRAW_BOTTOM - 4, tw + 4, cut),
        side_label(cx + tw / 2 + 50, DRAW_TOP + 70, "Snijvlak", cx + tw / 2 + 8, DRAW_TOP + 78),
        caption("Zelfde hoek en lengte als de ent"),
    ]),
)

write(
    "plakenten-3.svg",
    "Plakenten stap 3: lange schuine snijvlakken tegen elkaar, cambium aansluitend",
    "\n".join([
        title("Snijvlakken op elkaar"),
        whip_joined(cx, DRAW_TOP + 6, DRAW_BOTTOM - 6, tw + 2, 100),
        bud(cx + 2, DRAW_TOP + 28),
        bud(cx + 2, DRAW_TOP + 52),
        side_label(cx + tw / 2 + 62, DRAW_TOP + 40, "Ent", cx + tw / 2 + 6, DRAW_TOP + 40),
        side_label(cx + tw / 2 + 62, DRAW_BOTTOM - 40, "Onderstam", cx + tw / 2 + 6, DRAW_BOTTOM - 40),
        caption("Lange schuine overlap · cambiumlagen aansluitend"),
    ]),
)

write(
    "plakenten-4.svg",
    "Plakenten stap 4: enthout ingekort op twee of drie omhoogwijzende knoppen",
    "\n".join([
        title("Inkorten op 2–3 ogen"),
        whip_joined(cx, DRAW_TOP + 36, DRAW_BOTTOM - 6, tw + 2, 90),
        bud(cx + 2, DRAW_TOP + 58),
        bud(cx + 2, DRAW_TOP + 82),
        bud(cx + 2, DRAW_TOP + 106),
        # schuine knipsnede net boven bovenste knop
        f'<path d="M{cx - tw / 2 - 2} {DRAW_TOP + 44} L{cx + tw / 2 + 2} {DRAW_TOP + 36}" '
        f'stroke="{FOREST_DEEP}" stroke-width="2.2" stroke-linecap="round"/>',
        # verwijderd stuk gestippeld
        f'<path d="M{cx - tw / 2} {DRAW_TOP + 8} L{cx + tw / 2} {DRAW_TOP + 8} '
        f'L{cx + tw / 2} {DRAW_TOP + 34} L{cx - tw / 2} {DRAW_TOP + 42}Z" fill="none" '
        f'stroke="{MUTED}" stroke-width="1.4" stroke-dasharray="4 3"/>',
        side_label(cx + tw / 2 + 48, DRAW_TOP + 24, "Er af", cx + tw / 2 + 4, DRAW_TOP + 28),
        caption("Schuine knipsnede net boven de bovenste knop"),
    ]),
)

write(
    "plakenten-5.svg",
    "Plakenten stap 5: omwikkelen met overlappende banden, ent zichtbaar",
    "\n".join([
        title("Entfolie + entwas"),
        whip_joined(cx, DRAW_TOP + 20, DRAW_BOTTOM - 6, tw + 2, 90),
        bud(cx + 2, DRAW_TOP + 42),
        bud(cx + 2, DRAW_TOP + 66),
        wrap_bands(cx, DRAW_TOP + 88, DRAW_TOP + 155, tw / 2 + 10, 5),
        f'<ellipse cx="{cx}" cy="{DRAW_TOP + 28}" rx="11" ry="7" fill="{WAX}" '
        f'stroke="{BARK}" stroke-width="1"/>',
        side_label(cx + tw / 2 + 52, DRAW_TOP + 120, "Banden", cx + tw / 2 + 14, DRAW_TOP + 120),
        caption("Overlappende banden van onder naar boven"),
    ]),
)

# ——— Engelse plakenting ———

def tongue_on_face(cx: float, y_mid: float, thick: float, upward: bool) -> str:
    """Tong in het snijvlak (inkeping ±⅓ van de punt)."""
    x = cx - thick / 2
    if upward:
        return (
            f'<path d="M{x + 8} {y_mid} L{cx} {y_mid - 14} L{x + thick - 8} {y_mid}" '
            f'fill="{WOOD}" stroke="{FOREST_DEEP}" stroke-width="1.8"/>'
            f'<path d="M{cx} {y_mid - 12} L{cx} {y_mid + 2}" stroke="{CAMBIUM}" stroke-width="2.5"/>'
        )
    return (
        f'<path d="M{x + 8} {y_mid} L{cx} {y_mid + 14} L{x + thick - 8} {y_mid}" '
        f'fill="{WOOD}" stroke="{FOREST_DEEP}" stroke-width="1.8"/>'
        f'<path d="M{cx} {y_mid + 12} L{cx} {y_mid - 2}" stroke="{CAMBIUM}" stroke-width="2.5"/>'
    )


write(
    "engelse-1.svg",
    "Engelse plakenting stap 1: lange schuine snede (±5 cm) op het enthout",
    "\n".join([
        title("Enthout · snijvlak ±5 cm"),
        whip_scion_cut(cx, DRAW_TOP + 6, tw, 118, intact=72),
        bud(cx + tw / 2 + 1, DRAW_TOP + 24),
        bud(cx + tw / 2 + 1, DRAW_TOP + 44),
        bud(cx + tw / 2 + 1, DRAW_TOP + 64),
        knife(cx + tw / 2 + 48, DRAW_TOP + 118, -30),
        caption("Lange schuine snede, zelfde als plakenten"),
    ]),
)

write(
    "engelse-2.svg",
    "Engelse plakenting stap 2: tong inkepen in het snijvlak van de ent",
    "\n".join([
        title("Tong in de ent"),
        whip_scion_cut(cx, DRAW_TOP + 6, tw, 110, intact=72),
        bud(cx + tw / 2 + 1, DRAW_TOP + 24),
        bud(cx + tw / 2 + 1, DRAW_TOP + 48),
        tongue_on_face(cx, DRAW_TOP + 118, tw, upward=False),
        side_label(cx + tw / 2 + 48, DRAW_TOP + 118, "Tong", cx + 8, DRAW_TOP + 118),
        caption("Inkeping ±⅓ van de punt, 5 mm–1 cm diep"),
    ]),
)

write(
    "engelse-3.svg",
    "Engelse plakenting stap 3: schuine snede en tong in de onderstam",
    "\n".join([
        title("Onderstam · spiegelbeeld"),
        whip_stock_cut(cx, DRAW_BOTTOM - 4, tw + 4, 110),
        tongue_on_face(cx, DRAW_TOP + 88, tw + 4, upward=True),
        side_label(cx + tw / 2 + 52, DRAW_TOP + 78, "Tong", cx + 6, DRAW_TOP + 82),
        caption("Zelfde snede en tong als bij de ent"),
    ]),
)

write(
    "engelse-4.svg",
    "Engelse plakenting stap 4: tongen in elkaar geschoven (Z-vorm)",
    "\n".join([
        title("Tongen in elkaar"),
        whip_joined(cx, DRAW_TOP + 10, DRAW_BOTTOM - 6, tw + 2, 100),
        # Z interlocking tongue detail on diagonal
        f'<path d="M{cx - 10} {DRAW_TOP + 95} L{cx + 10} {DRAW_TOP + 95} L{cx - 10} {DRAW_TOP + 112} '
        f'L{cx + 10} {DRAW_TOP + 112}" fill="none" stroke="{FOREST_DEEP}" stroke-width="2.2"/>',
        f'<path d="M{cx - 8} {DRAW_TOP + 97} L{cx + 8} {DRAW_TOP + 97} M{cx - 8} {DRAW_TOP + 110} '
        f'L{cx + 8} {DRAW_TOP + 110}" stroke="{CAMBIUM}" stroke-width="2.5"/>',
        bud(cx + 2, DRAW_TOP + 32),
        bud(cx + 2, DRAW_TOP + 56),
        side_label(cx + tw / 2 + 48, DRAW_TOP + 40, "Ent", cx + tw / 2 + 4, DRAW_TOP + 40),
        side_label(cx + tw / 2 + 48, DRAW_BOTTOM - 36, "Onderstam", cx + tw / 2 + 4, DRAW_BOTTOM - 36),
        caption("Z-vorm: tongen vergrendelen · cambium op één kant"),
    ]),
)

write(
    "engelse-5.svg",
    "Engelse plakenting stap 5: inkorten, binden en afdekken",
    "\n".join([
        title("2–3 ogen · folie · was"),
        whip_joined(cx, DRAW_TOP + 28, DRAW_BOTTOM - 6, tw + 2, 90),
        bud(cx + 2, DRAW_TOP + 50),
        bud(cx + 2, DRAW_TOP + 74),
        f'<path d="M{cx - tw / 2 - 2} {DRAW_TOP + 38} L{cx + tw / 2 + 2} {DRAW_TOP + 30}" '
        f'stroke="{FOREST_DEEP}" stroke-width="2"/>',
        wrap_bands(cx, DRAW_TOP + 95, DRAW_TOP + 155, tw / 2 + 10, 5),
        f'<ellipse cx="{cx}" cy="{DRAW_TOP + 36}" rx="11" ry="7" fill="{WAX}" stroke="{BARK}" stroke-width="1"/>',
        caption("Omwikkelde Engelse plakenting"),
    ]),
)

# ——— Spleetenten ———

def stock_top_view(cx: float, cy: float, rx: float, ry: float) -> str:
    return "\n".join([
        f'<ellipse cx="{cx}" cy="{cy}" rx="{rx}" ry="{ry}" fill="{UNDER}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<ellipse cx="{cx}" cy="{cy}" rx="{rx - 5}" ry="{ry - 3}" fill="none" '
        f'stroke="{CAMBIUM}" stroke-width="3"/>',
        f'<ellipse cx="{cx}" cy="{cy}" rx="{rx * 0.45}" ry="{ry * 0.4}" fill="none" '
        f'stroke="{BARK}" stroke-width="1"/>',
    ])


write(
    "spleetenten-1.svg",
    "Spleetenten stap 1: tak of stam glad afzagen",
    "\n".join([
        title("Glad afgezaagd vlak"),
        f'<rect x="110" y="95" width="140" height="95" rx="5" fill="{UNDER}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        stock_top_view(180, 95, 70, 20),
        caption("Cambium als groene ring aan de rand"),
    ]),
)

write(
    "spleetenten-2.svg",
    "Spleetenten stap 2: spleet in het midden, opengehouden met een wig",
    "\n".join([
        title("Spleet + wig"),
        f'<rect x="110" y="100" width="140" height="90" rx="5" fill="{UNDER}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        stock_top_view(180, 100, 70, 20),
        f'<path d="M180 100 L180 175" stroke="{FOREST_DEEP}" stroke-width="3.5"/>',
        f'<path d="M180 100 L180 175" stroke="{WOOD}" stroke-width="1.5"/>',
        f'<polygon points="168,72 192,72 180,108" fill="{ORANGE}" stroke="{FOREST_DEEP}" stroke-width="1.4"/>',
        side_label(250, 78, "Wig", 192, 80),
        caption("Spleet door het midden · vermijd knoesten"),
    ]),
)

write(
    "spleetenten-3.svg",
    "Spleetenten stap 3: enthout tot een wig snijden, buitenkant dikker",
    "\n".join([
        title("Wigvormige ent"),
        f'<rect x="162" y="{DRAW_TOP + 10}" width="28" height="85" rx="2" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        # asymmetric wedge: outer (left) thicker
        f'<polygon points="162,130 190,130 186,185 158,175" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<polygon points="164,132 188,132 184,178 160,170" fill="{WOOD}"/>',
        cambium_edge(161, 132, 159, 172),
        cambium_edge(188, 132, 184, 178),
        bud(176, DRAW_TOP + 28),
        bud(176, DRAW_TOP + 52),
        bud(176, DRAW_TOP + 76),
        side_label(230, 155, "Dik → buiten", 188, 160),
        caption("Buitenkant van de wig iets dikker"),
    ]),
)

write(
    "spleetenten-4.svg",
    "Spleetenten stap 4: twee enten aan de randen, cambium buiten",
    "\n".join([
        title("Enten in de randen"),
        f'<rect x="100" y="125" width="160" height="65" rx="5" fill="{UNDER}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        stock_top_view(180, 125, 80, 18),
        f'<path d="M180 125 L180 180" stroke="{FOREST_DEEP}" stroke-width="2.5"/>',
        # left scion at outer cambium
        f'<rect x="112" y="48" width="22" height="85" rx="2" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<rect x="131" y="55" width="3" height="70" fill="{CAMBIUM}"/>',
        bud(123, 62),
        bud(123, 86),
        # right scion
        f'<rect x="226" y="48" width="22" height="85" rx="2" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<rect x="226" y="55" width="3" height="70" fill="{CAMBIUM}"/>',
        bud(237, 62),
        bud(237, 86),
        side_label(60, 90, "Ent", 112, 80),
        side_label(280, 90, "Ent", 248, 80),
        caption("Dikke kant naar buiten · cambiumlagen raken"),
    ]),
)

write(
    "spleetenten-5.svg",
    "Spleetenten stap 5: wig weg, omwikkelen en volledig afdichten",
    "\n".join([
        title("Klemming + was"),
        f'<rect x="100" y="125" width="160" height="65" rx="5" fill="{UNDER}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        stock_top_view(180, 125, 80, 18),
        f'<rect x="114" y="50" width="20" height="82" rx="2" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<rect x="226" y="50" width="20" height="82" rx="2" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        bud(124, 65),
        bud(236, 65),
        wrap_bands(180, 118, 155, 78, 3),
        f'<ellipse cx="180" cy="125" rx="78" ry="16" fill="{WAX}" fill-opacity="0.9" '
        f'stroke="{BARK}" stroke-width="1"/>',
        caption("Alles luchtdicht · geen water in de spleet"),
    ]),
)

# ——— Driehoeksenten ———

write(
    "driehoek-1.svg",
    "Driehoeksenten stap 1: onderstam afzagen en vlak gladmaken",
    "\n".join([
        title("Afgezaagd vlak"),
        f'<rect x="130" y="100" width="100" height="90" rx="5" fill="{UNDER}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        stock_top_view(180, 100, 50, 15),
        caption("Rand netjes bijwerken"),
    ]),
)

write(
    "driehoek-2.svg",
    "Driehoeksenten stap 2: driehoekige wig uit de zijkant van de onderstam",
    "\n".join([
        title("Driehoekige uitsparing"),
        stem_vertical(160, DRAW_TOP + 10, 55, 150, UNDER),
        f'<polygon points="160,70 205,95 160,120" fill="{BG}" stroke="{FOREST_DEEP}" stroke-width="2"/>',
        cambium_edge(162, 72, 200, 95),
        cambium_edge(162, 118, 200, 95),
        side_label(250, 98, "Uitsparing", 205, 95),
        caption("Uit schors en hout · cambium op beide snijvlakken"),
    ]),
)

write(
    "driehoek-3.svg",
    "Driehoeksenten stap 3: ent met passende driehoekige punt",
    "\n".join([
        title("Passende driehoek"),
        f'<rect x="165" y="{DRAW_TOP + 8}" width="30" height="95" rx="2" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<polygon points="165,138 195,138 180,185" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<polygon points="168,140 192,140 180,178" fill="{WOOD}"/>',
        cambium_edge(167, 140, 178, 176),
        cambium_edge(193, 140, 182, 176),
        bud(180, DRAW_TOP + 28),
        bud(180, DRAW_TOP + 55),
        caption("Zelfde hoeken als de uitsparing"),
    ]),
)

write(
    "driehoek-4.svg",
    "Driehoeksenten stap 4: ent in de uitsparing, vastbinden en afdekken",
    "\n".join([
        title("Cambium tegen cambium"),
        stem_vertical(165, 85, 55, 105, UNDER),
        f'<rect x="148" y="{DRAW_TOP + 8}" width="28" height="95" rx="2" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<polygon points="148,118 176,118 162,155" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        bud(162, DRAW_TOP + 28),
        bud(162, DRAW_TOP + 55),
        wrap_bands(162, 100, 140, 28, 3),
        f'<ellipse cx="162" cy="118" rx="12" ry="7" fill="{WAX}" stroke="{BARK}" stroke-width="1"/>',
        side_label(250, 60, "Ent", 176, 50),
        caption("Bind vast en dek af met entwas"),
    ]),
)

# ——— Zijenten ———

write(
    "zijenten-1.svg",
    "Zijenten stap 1: glad stuk onderaan de onderstam kiezen",
    "\n".join([
        title("Glad stuk onderaan"),
        stem_vertical(165, DRAW_TOP + 5, 40, 155, UNDER),
        f'<rect x="165" y="130" width="40" height="45" fill="none" stroke="{ORANGE}" '
        f'stroke-width="2.2" stroke-dasharray="5 3"/>',
        side_label(240, 155, "Hier", 205, 150),
        caption("Geen knoesten of wonden"),
    ]),
)

write(
    "zijenten-2.svg",
    "Zijenten stap 2: schuine snede in de zijkant tot halverwege",
    "\n".join([
        title("Schuine snede naar beneden"),
        stem_vertical(165, DRAW_TOP + 5, 40, 155, UNDER),
        f'<path d="M165 135 L188 158" stroke="{FOREST_DEEP}" stroke-width="3" stroke-linecap="round"/>',
        cambium_edge(167, 137, 186, 156),
        f'<polygon points="165,135 188,158 165,158" fill="{WOOD}" fill-opacity="0.85" '
        f'stroke="{FOREST_DEEP}" stroke-width="1"/>',
        knife(125, 128, 20),
        caption("Tot ongeveer halverwege de tak"),
    ]),
)

write(
    "zijenten-3.svg",
    "Zijenten stap 3: ent schuin aansnijden, één kant dikker",
    "\n".join([
        title("Schuin aangesneden ent"),
        whip_scion_cut(160, DRAW_TOP + 15, 30, 95),
        bud(162, DRAW_TOP + 35),
        bud(162, DRAW_TOP + 60),
        side_label(240, 160, "Dikkere kant", 178, 165),
        caption("Dikkere kant langs het cambium van de onderstam"),
    ]),
)

write(
    "zijenten-4.svg",
    "Zijenten stap 4: ent in de zijkant, top van de onderstam blijft staan",
    "\n".join([
        title("Ent in de zijkant"),
        stem_vertical(190, DRAW_TOP + 5, 38, 160, UNDER),
        f'<polygon points="100,115 185,140 185,158 100,142" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<polygon points="105,120 180,142 180,154 105,138" fill="{WOOD}"/>',
        cambium_edge(106, 136, 180, 152),
        bud(125, 122),
        bud(145, 128),
        f'<path d="M190 125 L228 125" stroke="{MUTED}" stroke-width="1.5" stroke-dasharray="4 3"/>',
        side_label(250, 110, "Later af", 228, 125),
        side_label(70, 100, "Ent", 100, 120),
        caption("Top van de onderstam blijft voorlopig staan"),
    ]),
)

write(
    "zijenten-5.svg",
    "Zijenten stap 5: afdekken met entwas; top later dichter bij de ent afknippen",
    "\n".join([
        title("Was + later toppen"),
        stem_vertical(190, DRAW_TOP + 25, 38, 140, UNDER),
        f'<polygon points="100,115 185,140 185,158 100,142" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        bud(125, 122),
        f'<ellipse cx="175" cy="145" rx="26" ry="16" fill="{WAX}" fill-opacity="0.92" '
        f'stroke="{BARK}" stroke-width="1"/>',
        f'<path d="M190 85 L228 85" stroke="{ORANGE}" stroke-width="2" stroke-dasharray="4 3"/>',
        side_label(250, 80, "Eerst hier", 228, 85),
        caption("Eerst 12–15 cm boven de ent afknippen"),
    ]),
)

# ——— Schorsenten ———

write(
    "schorsenten-1.svg",
    "Schorsenten stap 1: dikke tak haaks afzagen",
    "\n".join([
        title("Haaks afgezaagd"),
        f'<rect x="100" y="100" width="160" height="90" rx="5" fill="{UNDER}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        stock_top_view(180, 100, 80, 18),
        caption("Vlak gladmaken"),
    ]),
)

write(
    "schorsenten-2.svg",
    "Schorsenten stap 2: verticale sneden, schorsflappen loswrikken",
    "\n".join([
        title("Schorsflappen"),
        f'<rect x="100" y="105" width="160" height="85" rx="5" fill="{UNDER}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        stock_top_view(180, 105, 80, 18),
        f'<path d="M130 105 L125 175" stroke="{FOREST_DEEP}" stroke-width="2"/>',
        f'<path d="M230 105 L235 175" stroke="{FOREST_DEEP}" stroke-width="2"/>',
        f'<path d="M130 108 Q112 140 118 175 L130 175 Q128 140 130 108Z" fill="{BARK}" '
        f'fill-opacity="0.55" stroke="{FOREST_DEEP}" stroke-width="1.4"/>',
        f'<path d="M230 108 Q248 140 242 175 L230 175 Q232 140 230 108Z" fill="{BARK}" '
        f'fill-opacity="0.55" stroke="{FOREST_DEEP}" stroke-width="1.4"/>',
        side_label(60, 145, "Flap", 118, 150),
        caption("Schors laat los in april–mei"),
    ]),
)

write(
    "schorsenten-3.svg",
    "Schorsenten stap 3: enthout aan één kant lang schuin aansnijden",
    "\n".join([
        title("Eén lange schuine snede"),
        f'<rect x="165" y="{DRAW_TOP + 10}" width="30" height="100" rx="2" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<polygon points="165,145 195,145 195,185 165,160" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<polygon points="168,148 192,148 192,178 168,158" fill="{WOOD}"/>',
        cambium_edge(168, 150, 190, 176),
        bud(180, DRAW_TOP + 30),
        bud(180, DRAW_TOP + 55),
        bud(180, DRAW_TOP + 80),
        caption("Tot ongeveer halverwege de dikte"),
    ]),
)

write(
    "schorsenten-4.svg",
    "Schorsenten stap 4: enten tussen schors en hout schuiven",
    "\n".join([
        title("Snijvlak naar binnen"),
        f'<rect x="100" y="125" width="160" height="65" rx="5" fill="{UNDER}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        stock_top_view(180, 125, 80, 16),
        f'<rect x="120" y="48" width="22" height="85" rx="2" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<rect x="218" y="48" width="22" height="85" rx="2" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<path d="M120 125 Q108 148 112 175 L128 175 Q126 148 120 125Z" fill="{BARK}" '
        f'fill-opacity="0.5" stroke="{FOREST_DEEP}" stroke-width="1.2"/>',
        f'<path d="M240 125 Q252 148 248 175 L232 175 Q234 148 240 125Z" fill="{BARK}" '
        f'fill-opacity="0.5" stroke="{FOREST_DEEP}" stroke-width="1.2"/>',
        f'<rect x="139" y="55" width="3" height="60" fill="{CAMBIUM}"/>',
        f'<rect x="218" y="55" width="3" height="60" fill="{CAMBIUM}"/>',
        bud(131, 62),
        bud(229, 62),
        caption("Tussen schorsflap en hout"),
    ]),
)

write(
    "schorsenten-5.svg",
    "Schorsenten stap 5: vastzetten, omwikkelen en alle open plekken afdekken",
    "\n".join([
        title("Spijkertjes optioneel"),
        f'<rect x="100" y="125" width="160" height="65" rx="5" fill="{UNDER}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<rect x="120" y="48" width="22" height="85" rx="2" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<rect x="218" y="48" width="22" height="85" rx="2" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        bud(131, 62),
        bud(229, 62),
        wrap_bands(180, 118, 150, 78, 3),
        f'<ellipse cx="180" cy="125" rx="78" ry="16" fill="{WAX}" fill-opacity="0.9" '
        f'stroke="{BARK}" stroke-width="1"/>',
        f'<circle cx="131" cy="120" r="2.2" fill="{FOREST_DEEP}"/>',
        f'<circle cx="229" cy="120" r="2.2" fill="{FOREST_DEEP}"/>',
        caption("Was over alle open plekken"),
    ]),
)

# ——— Oculeren ———

write(
    "oculeren-1.svg",
    "Oculeren stap 1: T-snede in de schors van de onderstam",
    "\n".join([
        title("T-snede tot op het hout"),
        stem_vertical(160, DRAW_TOP + 5, 42, 155, UNDER),
        f'<path d="M170 75 L192 75" stroke="{FOREST_DEEP}" stroke-width="3.2" stroke-linecap="round"/>',
        f'<path d="M181 75 L181 125" stroke="{FOREST_DEEP}" stroke-width="3.2" stroke-linecap="round"/>',
        f'<path d="M172 78 Q166 100 172 122" fill="{BARK}" fill-opacity="0.4" '
        f'stroke="{FOREST_DEEP}" stroke-width="1"/>',
        f'<path d="M190 78 Q196 100 190 122" fill="{BARK}" fill-opacity="0.4" '
        f'stroke="{FOREST_DEEP}" stroke-width="1"/>',
        side_label(240, 100, "T", 192, 95),
        caption("Schorsflappen iets opwippen"),
    ]),
)

write(
    "oculeren-2.svg",
    "Oculeren stap 2: schildje met één oog en bladsteeltje snijden",
    "\n".join([
        title("Schildje met één oog"),
        f'<rect x="80" y="50" width="26" height="130" rx="2" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        # shield
        f'<path d="M190 70 C212 62 222 88 214 118 C200 126 182 118 190 70Z" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<path d="M198 82 L208 108" stroke="{CAMBIUM}" stroke-width="2.8"/>',
        bud(204, 88),
        f'<path d="M208 84 L230 68" stroke="{FOREST}" stroke-width="2.2" stroke-linecap="round"/>',
        side_label(250, 95, "Oog", 214, 90),
        side_label(250, 68, "Steeltje", 230, 68),
        caption("Bladsteeltje van 3–4 mm laten staan"),
    ]),
)

write(
    "oculeren-3.svg",
    "Oculeren stap 3: schildje achter de T-flappen schuiven",
    "\n".join([
        title("Achter de flappen"),
        stem_vertical(160, DRAW_TOP + 5, 42, 155, UNDER),
        f'<path d="M170 75 L192 75 M181 75 L181 125" stroke="{FOREST_DEEP}" stroke-width="2.6"/>',
        f'<path d="M174 80 C186 74 196 92 190 118 C182 122 170 114 174 80Z" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        bud(184, 92),
        f'<path d="M188 88 L208 74" stroke="{FOREST}" stroke-width="2"/>',
        side_label(240, 105, "Schildje", 196, 100),
        caption("Bovenaan gelijk afsnijden met de T"),
    ]),
)

write(
    "oculeren-4.svg",
    "Oculeren stap 4: omwikkelen met oog en bladsteeltje vrij",
    "\n".join([
        title("Oog vrij houden"),
        stem_vertical(160, DRAW_TOP + 5, 42, 155, UNDER),
        f'<path d="M174 80 C186 74 196 92 190 118 C182 122 170 114 174 80Z" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        bud(184, 92),
        f'<path d="M188 88 L208 74" stroke="{FOREST}" stroke-width="2"/>',
        wrap_bands(181, 115, 150, 28, 3),
        f'<path d="M156 72 Q170 64 176 78" fill="none" stroke="{ORANGE}" stroke-width="3.2"/>',
        caption("Van onder naar boven omwikkelen · oog vrij"),
    ]),
)

# ——— Chipbudden ———

write(
    "chipbudden-1.svg",
    "Chipbudden stap 1: onderste 30 cm van de onderstam vrijmaken",
    "\n".join([
        title("Zijscheuten en bladeren weg"),
        stem_vertical(165, DRAW_TOP + 5, 38, 155, UNDER),
        f'<path d="M165 55 L135 42" stroke="{MUTED}" stroke-width="2" stroke-dasharray="3 3"/>',
        f'<path d="M203 80 L232 62" stroke="{MUTED}" stroke-width="2" stroke-dasharray="3 3"/>',
        f'<path d="M165 110 L130 122" stroke="{MUTED}" stroke-width="2" stroke-dasharray="3 3"/>',
        f'<rect x="165" y="135" width="38" height="50" fill="none" stroke="{ORANGE}" '
        f'stroke-width="2" stroke-dasharray="5 3"/>',
        caption("Onderste ±30 cm vrij"),
    ]),
)

write(
    "chipbudden-2.svg",
    "Chipbudden stap 2: oculatiehout voorbereiden, bladsteeltjes laten staan",
    "\n".join([
        title("Bladeren eraf, steeltjes blijven"),
        f'<rect x="160" y="45" width="30" height="140" rx="2" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        bud(175, 75),
        bud(175, 110),
        bud(175, 145),
        f'<path d="M175 72 L200 55" stroke="{FOREST}" stroke-width="2"/>',
        f'<path d="M175 107 L200 90" stroke="{FOREST}" stroke-width="2"/>',
        f'<path d="M175 142 L200 125" stroke="{FOREST}" stroke-width="2"/>',
        f'<path d="M160 28 L190 28 L190 42 L160 42Z" fill="none" stroke="{MUTED}" '
        f'stroke-dasharray="3 3"/>',
        caption("Zachte top eraf"),
    ]),
)

write(
    "chipbudden-3.svg",
    "Chipbudden stap 3: chip met oog uit het oculatiehout snijden",
    "\n".join([
        title("Chip met oog"),
        f'<rect x="80" y="50" width="30" height="130" rx="2" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<path d="M80 105 L98 118" stroke="{ORANGE}" stroke-width="2.2"/>',
        f'<path d="M80 78 L112 105 L98 118" fill="none" stroke="{FOREST_DEEP}" stroke-width="2"/>',
        # chip aside with matching shape
        f'<path d="M190 75 L235 75 L220 125 L190 112Z" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        f'<path d="M198 82 L218 108" stroke="{CAMBIUM}" stroke-width="2.8"/>',
        bud(210, 92),
        f'<path d="M212 90 L232 74" stroke="{FOREST}" stroke-width="2"/>',
        side_label(260, 100, "Chip", 235, 95),
        caption("Eerste snede ±30°, daarna naar beneden"),
    ]),
)

write(
    "chipbudden-4.svg",
    "Chipbudden stap 4: dezelfde uitsparing in de onderstam maken",
    "\n".join([
        title("±15 cm boven de grond"),
        stem_vertical(160, DRAW_TOP + 5, 42, 155, UNDER),
        f'<path d="M160 95 L192 112 L178 138 L160 122Z" fill="{BG}" '
        f'stroke="{FOREST_DEEP}" stroke-width="2"/>',
        f'<path d="M162 100 L186 118" stroke="{CAMBIUM}" stroke-width="2.6"/>',
        f'<path d="M190 75 L235 75 L220 125 L190 112Z" fill="{ENT}" fill-opacity="0.35" '
        f'stroke="{MUTED}" stroke-width="1.2" stroke-dasharray="4 3"/>',
        side_label(250, 120, "Uitsparing", 192, 118),
        caption("Zelfde maat als de chip"),
    ]),
)

write(
    "chipbudden-5.svg",
    "Chipbudden stap 5: chip plaatsen, omwikkelen, oog vrij",
    "\n".join([
        title("Cambium passend"),
        stem_vertical(160, DRAW_TOP + 5, 42, 155, UNDER),
        f'<path d="M160 95 L192 112 L178 138 L160 122Z" fill="{ENT}" '
        f'stroke="{FOREST_DEEP}" stroke-width="{STROKE}"/>',
        cambium_edge(164, 100, 184, 122),
        bud(174, 112),
        f'<path d="M176 110 L196 94" stroke="{FOREST}" stroke-width="2"/>',
        wrap_bands(181, 130, 160, 28, 3),
        f'<path d="M156 90 Q170 82 176 96" fill="none" stroke="{ORANGE}" stroke-width="3"/>',
        caption("Oog en bladsteeltje vrij"),
    ]),
)

# ——— Zoogenten ———

write(
    "zoogenten-1.svg",
    "Zoogenten stap 1: onderstam naast de moederplant zetten",
    "\n".join([
        title("Twee levende planten"),
        stem_vertical(100, DRAW_TOP + 10, 34, 145, UNDER),
        stem_vertical(220, DRAW_TOP + 10, 34, 145, ENT),
        f'<path d="M117 190 C95 198 80 202 70 204 M117 190 C125 202 140 204 150 204" '
        f'fill="none" stroke="{BARK}" stroke-width="2"/>',
        f'<path d="M237 190 C215 198 200 202 190 204 M237 190 C245 202 260 204 270 204" '
        f'fill="none" stroke="{BARK}" stroke-width="2"/>',
        side_label(55, 50, "Onderstam", 100, 40),
        side_label(270, 50, "Moederplant", 254, 40),
        caption("Beide met eigen wortels"),
    ]),
)

write(
    "zoogenten-2.svg",
    "Zoogenten stap 2: even lange platte reep schors van beide stammen",
    "\n".join([
        title("Gelijke wonden"),
        stem_vertical(110, DRAW_TOP + 10, 36, 145, UNDER),
        stem_vertical(210, DRAW_TOP + 10, 36, 145, ENT),
        f'<rect x="140" y="85" width="6" height="70" fill="{CAMBIUM}"/>',
        f'<rect x="210" y="85" width="6" height="70" fill="{CAMBIUM}"/>',
        f'<rect x="110" y="85" width="36" height="70" fill="none" stroke="{ORANGE}" '
        f'stroke-width="2" stroke-dasharray="4 3"/>',
        f'<rect x="210" y="85" width="36" height="70" fill="none" stroke="{ORANGE}" '
        f'stroke-width="2" stroke-dasharray="4 3"/>',
        caption("Reep schors + dun laagje hout vrijgelegd"),
    ]),
)

write(
    "zoogenten-3.svg",
    "Zoogenten stap 3: wonden tegen elkaar binden, cambium op cambium",
    "\n".join([
        title("Stevig samenbinden"),
        stem_vertical(140, DRAW_TOP + 10, 36, 145, UNDER),
        stem_vertical(174, DRAW_TOP + 10, 36, 145, ENT),
        f'<rect x="170" y="85" width="6" height="70" fill="{CAMBIUM}"/>',
        wrap_bands(175, 90, 150, 42, 4),
        f'<ellipse cx="175" cy="85" rx="16" ry="6" fill="{WAX}" stroke="{BARK}" stroke-width="1"/>',
        f'<ellipse cx="175" cy="155" rx="16" ry="6" fill="{WAX}" stroke="{BARK}" stroke-width="1"/>',
        side_label(250, 80, "Onderstam", 176, 50),
        side_label(250, 170, "Moederplant", 210, 170),
        caption("Flanken tegen elkaar · randen met entwas"),
    ]),
)

write(
    "zoogenten-4.svg",
    "Zoogenten stap 4: na vergroeiing onderstam toppen en moederplant onderaan doorknippen",
    "\n".join([
        title("Na vergroeiing losknippen"),
        stem_vertical(140, DRAW_TOP + 10, 36, 145, UNDER),
        stem_vertical(174, DRAW_TOP + 10, 36, 145, ENT),
        wrap_bands(175, 95, 140, 40, 3),
        f'<path d="M140 60 L176 60" stroke="{ORANGE}" stroke-width="2.2" stroke-dasharray="4 3"/>',
        f'<path d="M174 165 L210 165" stroke="{ORANGE}" stroke-width="2.2" stroke-dasharray="4 3"/>',
        side_label(60, 58, "Af", 140, 60),
        side_label(250, 168, "Af", 210, 165),
        caption("Onderstam boven de ent · moederplant eronder"),
    ]),
)

# ——— Boomgrootte ———

def tree(x: float, trunk_h: float, crown_r: float, label_txt: str) -> str:
    """Stam stopt onder de kroon; kroon dekkend getekend."""
    ground = 172
    crown_bottom = ground - trunk_h
    crown_cy = crown_bottom - crown_r
    # stam iets onder kroonrand; kroon erna over de aansluiting
    trunk_top = crown_bottom + 1
    trunk = (
        f'<rect x="{x - 4}" y="{trunk_top}" width="8" height="{ground - trunk_top}" '
        f'fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1"/>'
    )
    crown = (
        f'<circle cx="{x}" cy="{crown_cy}" r="{crown_r}" fill="{CAMBIUM}" '
        f'stroke="{FOREST}" stroke-width="1.5"/>'
    )
    lab = (
        f'<text x="{x}" y="192" text-anchor="middle" font-family="system-ui,sans-serif" '
        f'font-size="11" font-weight="700" fill="{FOREST_DEEP}">{esc(label_txt)}</text>'
    )
    return "\n".join([trunk, crown, lab])


OUT_ROOT.mkdir(parents=True, exist_ok=True)
(OUT_ROOT / "onderstammen-boomgrootte.svg").write_text(
    svg(
        "\n".join([
            f'<path d="M24 172 L336 172" stroke="{BARK}" stroke-width="2"/>',
            # compactere bomen zodat kroon niet door titel/pijl gaat
            tree(50, 28, 14, "M9"),
            tree(112, 40, 17, "M26"),
            tree(175, 55, 21, "MM106"),
            tree(238, 72, 25, "MM111"),
            tree(302, 88, 29, "Zaailing"),
            title("Boomgrootte per appelonderstam"),
            f'<text x="16" y="42" font-family="system-ui,sans-serif" font-size="11" '
            f'fill="{MUTED}">van zwak naar sterk</text>',
            f'<path d="M148 38 L210 38" fill="none" stroke="{ORANGE}" stroke-width="2.4" '
            f'marker-end="url(#arr)"/>',
        ]),
        "Vergelijking van boomgrootte op appelonderstammen M9, M26, MM106, MM111 en zaailing",
    ),
    encoding="utf-8",
)
print("wrote onderstammen-boomgrootte.svg")
print("done", len(list(OUT.glob("*.svg"))), "step svgs")
