#!/usr/bin/env python3
"""Genereer consistente stap-illustraties voor fruitbomen-enten (eigen werk, CC0)."""

from __future__ import annotations

from pathlib import Path

OUT = Path(__file__).resolve().parents[1] / "public/assets/images/enten/stappen"
W, H = 320, 200

# Sitekleuren
FOREST = "#1f4d2b"
FOREST_DEEP = "#163820"
ORANGE = "#e8833a"
CAMBIUM = "#3d9e4a"  # fel groen, overal hetzelfde
UNDER = "#c49a6c"  # onderstam
ENT = "#e8c48a"  # enthout
BARK = "#8a5a3b"
BG = "#eef6ea"
MUTED = "#5b5550"
WHITE = "#ffffff"
WAX = "#f2c9a5"


def svg(body: str, title: str) -> str:
    return f'''<?xml version="1.0" encoding="UTF-8"?>
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {W} {H}" width="{W}" height="{H}" role="img" aria-labelledby="t">
  <title id="t">{title}</title>
  <rect width="{W}" height="{H}" rx="12" fill="{BG}"/>
  {body}
</svg>
'''


def label(x: float, y: float, text: str, fill: str = FOREST_DEEP) -> str:
    return f'<text x="{x}" y="{y}" font-family="system-ui,sans-serif" font-size="11" font-weight="700" fill="{fill}">{text}</text>'


def bud(cx: float, cy: float, up: bool = True) -> str:
    # knop wijst omhoog
    if up:
        return f'<path d="M{cx} {cy+4} C{cx-4} {cy} {cx-3} {cy-8} {cx} {cy-10} C{cx+3} {cy-8} {cx+4} {cy} {cx} {cy+4}Z" fill="{ORANGE}"/>'
    return f'<circle cx="{cx}" cy="{cy}" r="3.5" fill="{ORANGE}"/>'


def stem_rect(x: float, y: float, w: float, h: float, fill: str, cambium: bool = True) -> str:
    parts = [f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="3" fill="{fill}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>']
    if cambium:
        # dunne groene cambiumrand links en rechts
        parts.append(f'<rect x="{x+1}" y="{y+2}" width="3" height="{h-4}" rx="1" fill="{CAMBIUM}"/>')
        parts.append(f'<rect x="{x+w-4}" y="{y+2}" width="3" height="{h-4}" rx="1" fill="{CAMBIUM}"/>')
    return "\n".join(parts)


def diagonal_cut_side(x: float, y: float, length: float, thick: float, fill: str, flip: bool = False) -> str:
    """Zijaanzicht van een schuine snede: parallellogram-achtig snijvlak."""
    if not flip:
        # punt links-onder, snijvlak van linksboven naar rechtsonder
        pts = f"{x},{y+length} {x+thick},{y+length} {x+thick},{y} {x},{y+length*0.25}"
    else:
        pts = f"{x},{y} {x+thick},{y+length*0.25} {x+thick},{y+length} {x},{y+length}"
    body = f'<polygon points="{pts}" fill="{fill}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>'
    # cambiumlijn langs snijvlak
    if not flip:
        body += f'<path d="M{x+2},{y+length*0.28} L{x+thick-2},{y+2}" stroke="{CAMBIUM}" stroke-width="3" stroke-linecap="round"/>'
    else:
        body += f'<path d="M{x+2},{y+2} L{x+thick-2},{y+length*0.28}" stroke="{CAMBIUM}" stroke-width="3" stroke-linecap="round"/>'
    return body


def write(name: str, title: str, body: str) -> None:
    OUT.mkdir(parents=True, exist_ok=True)
    (OUT / name).write_text(svg(body, title), encoding="utf-8")
    print("wrote", name)


# ——— Plakenten (5) ———

write(
    "plakenten-1.svg",
    "Plakenten stap 1: schuine snede aan de onderkant van het enthout",
    "\n".join([
        diagonal_cut_side(130, 30, 120, 36, ENT),
        bud(148, 45),
        bud(148, 70),
        bud(148, 95),
        label(16, 24, "Enthout"),
        label(16, 185, "Lange schuine snede · cambium (groen)"),
        f'<path d="M100 160 L130 140" stroke="{ORANGE}" stroke-width="2" marker-end="url(#a)"/>',
    ]),
)

write(
    "plakenten-2.svg",
    "Plakenten stap 2: dezelfde schuine snede op de onderstam",
    "\n".join([
        # onderstam van onder
        f'<rect x="142" y="110" width="36" height="70" rx="3" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="143" y="112" width="3" height="66" fill="{CAMBIUM}"/>',
        f'<rect x="174" y="112" width="3" height="66" fill="{CAMBIUM}"/>',
        # schuine top
        f'<polygon points="142,110 178,110 178,70 142,100" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M145,102 L175,72" stroke="{CAMBIUM}" stroke-width="3" stroke-linecap="round"/>',
        label(16, 24, "Onderstam"),
        label(16, 185, "Zelfde hoek en lengte als de ent"),
    ]),
)

write(
    "plakenten-3.svg",
    "Plakenten stap 3: snijvlakken tegen elkaar, cambium op cambium",
    "\n".join([
        # onderstam
        f'<rect x="130" y="100" width="36" height="80" rx="3" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="131" y="102" width="3" height="76" fill="{CAMBIUM}"/>',
        f'<rect x="162" y="102" width="3" height="76" fill="{CAMBIUM}"/>',
        # ent erboven aansluitend
        f'<rect x="130" y="20" width="36" height="82" rx="3" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="131" y="22" width="3" height="78" fill="{CAMBIUM}"/>',
        f'<rect x="162" y="22" width="3" height="78" fill="{CAMBIUM}"/>',
        bud(148, 40),
        bud(148, 62),
        # verbindingslijn
        f'<path d="M120 100 L176 100" stroke="{ORANGE}" stroke-width="2" stroke-dasharray="4 3"/>',
        label(188, 55, "Ent"),
        label(188, 140, "Onderstam"),
        label(16, 185, "Cambiumlagen raken elkaar"),
    ]),
)

write(
    "plakenten-4.svg",
    "Plakenten stap 4: enthout ingekort op twee of drie ogen",
    "\n".join([
        f'<rect x="142" y="90" width="36" height="90" rx="3" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="142" y="30" width="36" height="62" rx="3" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="143" y="32" width="3" height="56" fill="{CAMBIUM}"/>',
        f'<rect x="174" y="32" width="3" height="56" fill="{CAMBIUM}"/>',
        bud(160, 45),
        bud(160, 68),
        # afgeknipte top gestippeld
        f'<path d="M142 18 L178 18 L178 30 L142 30Z" fill="none" stroke="{MUTED}" stroke-width="1.5" stroke-dasharray="4 3"/>',
        f'<path d="M160 8 L160 18" stroke="{ORANGE}" stroke-width="2"/>',
        label(16, 24, "2–3 ogen houden"),
        label(16, 185, "Rest van het enthout eraf"),
    ]),
)

write(
    "plakenten-5.svg",
    "Plakenten stap 5: vastbinden met entfolie en afdekken met entwas",
    "\n".join([
        f'<rect x="142" y="90" width="36" height="90" rx="3" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="142" y="30" width="36" height="62" rx="3" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        bud(160, 45),
        bud(160, 68),
        # wikkeling
        f'<path d="M138 95 Q160 88 182 95 Q160 102 138 95" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        f'<path d="M138 108 Q160 101 182 108 Q160 115 138 108" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        f'<path d="M138 121 Q160 114 182 121 Q160 128 138 121" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        # wasbolletje
        f'<ellipse cx="160" cy="88" rx="10" ry="6" fill="{WAX}" stroke="{BARK}" stroke-width="1"/>',
        label(16, 24, "Entfolie + entwas"),
        label(16, 185, "Van onder naar boven omwikkelen"),
    ]),
)

# ——— Engelse plakenting (5) ———

write(
    "engelse-1.svg",
    "Engelse plakenting stap 1: lange schuine snede op het enthout",
    "\n".join([
        diagonal_cut_side(130, 25, 130, 34, ENT),
        bud(147, 40),
        bud(147, 65),
        bud(147, 90),
        f'<path d="M90 160 L128 140" stroke="{ORANGE}" stroke-width="2"/>',
        label(16, 24, "Snijvlak ±5 cm"),
        label(16, 185, "Enthout met lange schuine snede"),
    ]),
)

write(
    "engelse-2.svg",
    "Engelse plakenting stap 2: tong inkepen in het snijvlak van de ent",
    "\n".join([
        diagonal_cut_side(120, 30, 120, 36, ENT),
        # tong: inkeping
        f'<path d="M138 70 L155 85 L138 95" fill="none" stroke="{FOREST_DEEP}" stroke-width="2.5"/>',
        f'<path d="M140 78 L152 88" stroke="{CAMBIUM}" stroke-width="2"/>',
        bud(138, 45),
        label(190, 80, "Tong"),
        label(16, 24, "Inkeping ±⅓ van de punt"),
        label(16, 185, "Tong 5 mm–1 cm diep"),
    ]),
)

write(
    "engelse-3.svg",
    "Engelse plakenting stap 3: zelfde schuine snede en tong in de onderstam",
    "\n".join([
        f'<rect x="140" y="115" width="40" height="65" rx="3" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<polygon points="140,115 180,115 180,70 140,105" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M152 88 L168 100 L152 108" fill="none" stroke="{FOREST_DEEP}" stroke-width="2.5"/>',
        f'<path d="M145 108 L175 75" stroke="{CAMBIUM}" stroke-width="3" stroke-linecap="round"/>',
        label(190, 95, "Tong"),
        label(16, 24, "Onderstam"),
        label(16, 185, "Spiegelbeeld van de ent"),
    ]),
)

write(
    "engelse-4.svg",
    "Engelse plakenting stap 4: tongen in elkaar geschoven als een Z",
    "\n".join([
        # Z-vormige verbinding
        f'<rect x="140" y="115" width="40" height="65" rx="3" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="140" y="20" width="40" height="70" rx="3" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        # Z joint
        f'<path d="M140 90 L180 90 L140 110 L180 110" fill="none" stroke="{FOREST_DEEP}" stroke-width="2"/>',
        f'<path d="M145 92 L175 92 M145 108 L175 108" stroke="{CAMBIUM}" stroke-width="3"/>',
        bud(160, 40),
        bud(160, 60),
        label(195, 55, "Ent"),
        label(195, 150, "Onderstam"),
        label(16, 185, "Tongen in elkaar · Z-vorm"),
    ]),
)

write(
    "engelse-5.svg",
    "Engelse plakenting stap 5: inkorten, binden en afdekken",
    "\n".join([
        f'<rect x="140" y="110" width="40" height="70" rx="3" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="140" y="30" width="40" height="82" rx="3" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        bud(160, 48),
        bud(160, 70),
        f'<path d="M136 100 Q160 93 184 100 Q160 107 136 100" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        f'<path d="M136 114 Q160 107 184 114 Q160 121 136 114" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        f'<ellipse cx="160" cy="92" rx="12" ry="7" fill="{WAX}" stroke="{BARK}" stroke-width="1"/>',
        label(16, 24, "2–3 ogen · folie · was"),
        label(16, 185, "Omwikkelde Engelse plakenting"),
    ]),
)

# ——— Spleetenten (5) ———

write(
    "spleetenten-1.svg",
    "Spleetenten stap 1: tak of stam glad afzagen",
    "\n".join([
        f'<rect x="110" y="80" width="100" height="100" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<ellipse cx="160" cy="80" rx="50" ry="14" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        # jaarringen
        f'<ellipse cx="160" cy="80" rx="28" ry="7" fill="none" stroke="{BARK}" stroke-width="1"/>',
        f'<ellipse cx="160" cy="80" rx="12" ry="3" fill="none" stroke="{BARK}" stroke-width="1"/>',
        # cambium ring
        f'<ellipse cx="160" cy="80" rx="46" ry="12" fill="none" stroke="{CAMBIUM}" stroke-width="3"/>',
        label(16, 24, "Glad afgezaagd vlak"),
        label(16, 185, "Cambium als groene ring aan de rand"),
    ]),
)

write(
    "spleetenten-2.svg",
    "Spleetenten stap 2: spleet in het midden, opengehouden met een wig",
    "\n".join([
        f'<rect x="110" y="85" width="100" height="95" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<ellipse cx="160" cy="85" rx="50" ry="14" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<ellipse cx="160" cy="85" rx="46" ry="12" fill="none" stroke="{CAMBIUM}" stroke-width="3"/>',
        # spleet
        f'<path d="M160 85 L160 160" stroke="{FOREST_DEEP}" stroke-width="3"/>',
        # wig
        f'<polygon points="150,70 170,70 160,95" fill="{ORANGE}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        label(190, 65, "Wig"),
        label(16, 24, "Spleet door het midden"),
        label(16, 185, "Vermijd knoesten"),
    ]),
)

write(
    "spleetenten-3.svg",
    "Spleetenten stap 3: enthout tot een wig snijden, buitenkant dikker",
    "\n".join([
        f'<polygon points="150,30 170,30 175,140 145,140" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        # wig punt
        f'<polygon points="145,140 175,140 160,175" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M148 140 L158 170" stroke="{CAMBIUM}" stroke-width="3"/>',  # buiten
        f'<path d="M172 140 L162 170" stroke="{CAMBIUM}" stroke-width="2" opacity=".7"/>',
        bud(160, 50),
        bud(160, 75),
        bud(160, 100),
        label(190, 100, "Dikke kant →"),
        label(16, 24, "Wigvormige ent"),
        label(16, 185, "Buitenkant iets dikker dan binnenkant"),
    ]),
)

write(
    "spleetenten-4.svg",
    "Spleetenten stap 4: twee enten aan de randen van de spleet, cambium buiten",
    "\n".join([
        f'<rect x="100" y="100" width="120" height="80" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<ellipse cx="160" cy="100" rx="60" ry="16" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<ellipse cx="160" cy="100" rx="55" ry="14" fill="none" stroke="{CAMBIUM}" stroke-width="3"/>',
        f'<path d="M160 100 L160 170" stroke="{FOREST_DEEP}" stroke-width="2"/>',
        # left scion
        f'<rect x="108" y="35" width="22" height="75" rx="2" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="127" y="40" width="3" height="65" fill="{CAMBIUM}"/>',
        bud(119, 50),
        bud(119, 70),
        # right scion
        f'<rect x="190" y="35" width="22" height="75" rx="2" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="190" y="40" width="3" height="65" fill="{CAMBIUM}"/>',
        bud(201, 50),
        bud(201, 70),
        label(16, 24, "Cambium aan de buitenkant"),
        label(16, 185, "Dikke kant van de wig naar buiten"),
    ]),
)

write(
    "spleetenten-5.svg",
    "Spleetenten stap 5: wig weg, omwikkelen en volledig afdichten",
    "\n".join([
        f'<rect x="100" y="100" width="120" height="80" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<ellipse cx="160" cy="100" rx="60" ry="16" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="110" y="40" width="20" height="70" rx="2" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="190" y="40" width="20" height="70" rx="2" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        bud(120, 55),
        bud(200, 55),
        # wax cover
        f'<ellipse cx="160" cy="100" rx="62" ry="18" fill="{WAX}" opacity=".85" stroke="{BARK}" stroke-width="1"/>',
        f'<path d="M100 115 Q160 125 220 115" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        label(16, 24, "Alles luchtdicht afdekken"),
        label(16, 185, "Geen water in de spleet"),
    ]),
)

# ——— Driehoeksenten (4) ———

write(
    "driehoek-1.svg",
    "Driehoeksenten stap 1: onderstam afzagen en vlak gladmaken",
    "\n".join([
        f'<rect x="120" y="85" width="80" height="95" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<ellipse cx="160" cy="85" rx="40" ry="12" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<ellipse cx="160" cy="85" rx="36" ry="10" fill="none" stroke="{CAMBIUM}" stroke-width="3"/>',
        label(16, 24, "Afgezaagd vlak"),
        label(16, 185, "Rand netjes bijwerken"),
    ]),
)

write(
    "driehoek-2.svg",
    "Driehoeksenten stap 2: driehoekige wig uit de zijkant van de onderstam",
    "\n".join([
        f'<rect x="130" y="50" width="70" height="130" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<polygon points="130,70 165,90 130,110" fill="{BG}" stroke="{FOREST_DEEP}" stroke-width="2"/>',
        f'<path d="M132 72 L160 90 L132 108" fill="none" stroke="{CAMBIUM}" stroke-width="3"/>',
        label(190, 95, "Uitsparing"),
        label(16, 24, "Driehoek uit schors en hout"),
        label(16, 185, "Cambium op beide snijvlakken"),
    ]),
)

write(
    "driehoek-3.svg",
    "Driehoeksenten stap 3: ent met passende driehoekige punt",
    "\n".join([
        f'<rect x="145" y="25" width="30" height="90" rx="2" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<polygon points="145,115 175,115 160,165" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M148 115 L158 160" stroke="{CAMBIUM}" stroke-width="3"/>',
        f'<path d="M172 115 L162 160" stroke="{CAMBIUM}" stroke-width="3"/>',
        bud(160, 45),
        bud(160, 70),
        label(16, 24, "Passende driehoek"),
        label(16, 185, "Zelfde hoeken als de uitsparing"),
    ]),
)

write(
    "driehoek-4.svg",
    "Driehoeksenten stap 4: ent in de uitsparing, vastbinden en afdekken",
    "\n".join([
        f'<rect x="130" y="70" width="70" height="110" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="128" y="25" width="28" height="70" rx="2" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<polygon points="128,95 156,95 142,125" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        bud(142, 40),
        bud(142, 60),
        f'<path d="M120 100 Q142 92 164 100" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        f'<ellipse cx="142" cy="95" rx="10" ry="6" fill="{WAX}" stroke="{BARK}" stroke-width="1"/>',
        label(16, 24, "Cambium tegen cambium"),
        label(16, 185, "Bind vast en dek af met entwas"),
    ]),
)

# ——— Zijenten (5) ———

write(
    "zijenten-1.svg",
    "Zijenten stap 1: glad stuk onderaan de onderstam kiezen",
    "\n".join([
        f'<rect x="145" y="20" width="40" height="160" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="146" y="22" width="3" height="156" fill="{CAMBIUM}"/>',
        f'<rect x="181" y="22" width="3" height="156" fill="{CAMBIUM}"/>',
        f'<rect x="145" y="120" width="40" height="40" fill="none" stroke="{ORANGE}" stroke-width="2.5" stroke-dasharray="5 3"/>',
        label(200, 145, "Hier"),
        label(16, 24, "Glad stuk onderaan"),
        label(16, 185, "Geen knoesten of wonden"),
    ]),
)

write(
    "zijenten-2.svg",
    "Zijenten stap 2: schuine snede in de zijkant tot halverwege",
    "\n".join([
        f'<rect x="145" y="20" width="40" height="160" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M145 130 L165 150" stroke="{FOREST_DEEP}" stroke-width="3"/>',
        f'<path d="M147 132 L163 148" stroke="{CAMBIUM}" stroke-width="2.5"/>',
        f'<path d="M130 120 L145 130" stroke="{ORANGE}" stroke-width="2" stroke-dasharray="4 3"/>',
        label(16, 24, "Schuine snede naar beneden"),
        label(16, 185, "Tot ongeveer halverwege de tak"),
    ]),
)

write(
    "zijenten-3.svg",
    "Zijenten stap 3: ent schuin aansnijden, één kant dikker",
    "\n".join([
        diagonal_cut_side(140, 40, 110, 32, ENT),
        bud(156, 55),
        bud(156, 80),
        f'<path d="M140 145 L172 130" stroke="{CAMBIUM}" stroke-width="3"/>',
        label(190, 140, "Dikkere kant"),
        label(16, 24, "Schuin aangesneden ent"),
        label(16, 185, "Dikkere kant langs het cambium"),
    ]),
)

write(
    "zijenten-4.svg",
    "Zijenten stap 4: ent in de zijkant schuiven, top van de onderstam blijft staan",
    "\n".join([
        f'<rect x="160" y="15" width="36" height="165" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="161" y="17" width="3" height="161" fill="{CAMBIUM}"/>',
        # ent inserted
        f'<polygon points="100,100 155,125 155,145 100,130" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M102 128 L153 143" stroke="{CAMBIUM}" stroke-width="3"/>',
        bud(115, 112),
        bud(130, 118),
        # dotted cut later
        f'<path d="M160 110 L196 110" stroke="{MUTED}" stroke-width="1.5" stroke-dasharray="4 3"/>',
        label(210, 100, "Later af"),
        label(16, 24, "Ent in de zijkant"),
        label(16, 185, "Top van de onderstam blijft voorlopig"),
    ]),
)

write(
    "zijenten-5.svg",
    "Zijenten stap 5: afdekken met entwas; top later dichter bij de ent afknippen",
    "\n".join([
        f'<rect x="160" y="40" width="36" height="140" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<polygon points="100,100 155,125 155,145 100,130" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        bud(115, 112),
        f'<ellipse cx="150" cy="130" rx="22" ry="14" fill="{WAX}" opacity=".9" stroke="{BARK}" stroke-width="1"/>',
        f'<path d="M160 70 L196 70" stroke="{ORANGE}" stroke-width="2" stroke-dasharray="4 3"/>',
        label(210, 75, "Eerst hier"),
        label(16, 24, "Was + later toppen"),
        label(16, 185, "Eerst 12–15 cm boven de ent afknippen"),
    ]),
)

# ——— Schorsenten (5) ———

write(
    "schorsenten-1.svg",
    "Schorsenten stap 1: dikke tak haaks afzagen",
    "\n".join([
        f'<rect x="100" y="85" width="120" height="95" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<ellipse cx="160" cy="85" rx="60" ry="16" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<ellipse cx="160" cy="85" rx="55" ry="14" fill="none" stroke="{CAMBIUM}" stroke-width="3"/>',
        label(16, 24, "Haaks afgezaagd"),
        label(16, 185, "Vlak gladmaken"),
    ]),
)

write(
    "schorsenten-2.svg",
    "Schorsenten stap 2: verticale sneden in de schors, flappen loswrikken",
    "\n".join([
        f'<rect x="100" y="90" width="120" height="90" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<ellipse cx="160" cy="90" rx="60" ry="16" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        # bark flaps
        f'<path d="M120 90 L115 150" stroke="{FOREST_DEEP}" stroke-width="2"/>',
        f'<path d="M200 90 L205 150" stroke="{FOREST_DEEP}" stroke-width="2"/>',
        f'<path d="M118 95 Q110 120 112 150" fill="{BARK}" opacity=".5" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M202 95 Q210 120 208 150" fill="{BARK}" opacity=".5" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        label(16, 24, "Schorsflappen"),
        label(16, 185, "Schors laat los in april–mei"),
    ]),
)

write(
    "schorsenten-3.svg",
    "Schorsenten stap 3: enthout aan één kant lang schuin aansnijden",
    "\n".join([
        f'<rect x="145" y="25" width="30" height="100" rx="2" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<polygon points="145,125 175,125 175,165 145,140" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M148 128 L172 160" stroke="{CAMBIUM}" stroke-width="3"/>',
        bud(160, 45),
        bud(160, 70),
        bud(160, 95),
        label(16, 24, "Eén lange schuine snede"),
        label(16, 185, "Tot ongeveer halverwege de dikte"),
    ]),
)

write(
    "schorsenten-4.svg",
    "Schorsenten stap 4: enten tussen schors en hout schuiven",
    "\n".join([
        f'<rect x="100" y="110" width="120" height="70" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<ellipse cx="160" cy="110" rx="60" ry="16" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="115" y="40" width="22" height="80" rx="2" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="183" y="40" width="22" height="80" rx="2" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M115 110 Q110 130 112 155" fill="{BARK}" opacity=".45"/>',
        f'<path d="M205 110 Q210 130 208 155" fill="{BARK}" opacity=".45"/>',
        f'<rect x="134" y="50" width="3" height="55" fill="{CAMBIUM}"/>',
        f'<rect x="183" y="50" width="3" height="55" fill="{CAMBIUM}"/>',
        bud(126, 55),
        bud(194, 55),
        label(16, 24, "Snijvlak naar binnen"),
        label(16, 185, "Tussen schors en hout"),
    ]),
)

write(
    "schorsenten-5.svg",
    "Schorsenten stap 5: vastzetten, omwikkelen en alle open plekken afdekken",
    "\n".join([
        f'<rect x="100" y="110" width="120" height="70" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<ellipse cx="160" cy="110" rx="60" ry="16" fill="{WAX}" opacity=".9" stroke="{BARK}" stroke-width="1"/>',
        f'<rect x="115" y="40" width="22" height="80" rx="2" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="183" y="40" width="22" height="80" rx="2" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        bud(126, 55),
        bud(194, 55),
        f'<path d="M100 125 Q160 140 220 125" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        # small nail dots
        f'<circle cx="126" cy="105" r="2" fill="{FOREST_DEEP}"/>',
        f'<circle cx="194" cy="105" r="2" fill="{FOREST_DEEP}"/>',
        label(16, 24, "Spijkertjes optioneel"),
        label(16, 185, "Was over alle open plekken"),
    ]),
)

# ——— Oculeren (4) ———

write(
    "oculeren-1.svg",
    "Oculeren stap 1: T-snede in de schors van de onderstam",
    "\n".join([
        f'<rect x="140" y="20" width="40" height="160" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="141" y="22" width="3" height="156" fill="{CAMBIUM}"/>',
        # T cut
        f'<path d="M150 70 L170 70" stroke="{FOREST_DEEP}" stroke-width="3" stroke-linecap="round"/>',
        f'<path d="M160 70 L160 110" stroke="{FOREST_DEEP}" stroke-width="3" stroke-linecap="round"/>',
        f'<path d="M152 72 Q148 90 152 108" fill="{BARK}" opacity=".35"/>',
        f'<path d="M168 72 Q172 90 168 108" fill="{BARK}" opacity=".35"/>',
        label(195, 90, "T"),
        label(16, 24, "T-snede tot op het hout"),
        label(16, 185, "Schorsflappen iets opwippen"),
    ]),
)

write(
    "oculeren-2.svg",
    "Oculeren stap 2: schildje met één oog en bladsteeltje snijden",
    "\n".join([
        # stick
        f'<rect x="80" y="40" width="24" height="120" rx="2" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        # shield removed
        f'<path d="M160 60 C175 55 185 70 180 95 C170 100 155 95 160 60Z" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M168 70 L175 90" stroke="{CAMBIUM}" stroke-width="2.5"/>',
        bud(172, 72),
        # petiole
        f'<path d="M175 70 L195 55" stroke="{FOREST}" stroke-width="2" stroke-linecap="round"/>',
        label(200, 80, "Oog"),
        label(200, 55, "Steeltje"),
        label(16, 24, "Schildje met één oog"),
        label(16, 185, "Bladsteeltje van 3–4 mm laten staan"),
    ]),
)

write(
    "oculeren-3.svg",
    "Oculeren stap 3: schildje achter de T-flappen schuiven",
    "\n".join([
        f'<rect x="140" y="20" width="40" height="160" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M150 70 L170 70 M160 70 L160 110" stroke="{FOREST_DEEP}" stroke-width="2.5"/>',
        f'<path d="M155 75 C162 72 168 82 165 100 C160 102 152 98 155 75Z" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        bud(162, 82),
        f'<path d="M164 80 L178 68" stroke="{FOREST}" stroke-width="2"/>',
        label(190, 90, "Schildje"),
        label(16, 24, "Achter de flappen"),
        label(16, 185, "Bovenaan gelijk afsnijden met de T"),
    ]),
)

write(
    "oculeren-4.svg",
    "Oculeren stap 4: omwikkelen met oog en bladsteeltje vrij",
    "\n".join([
        f'<rect x="140" y="20" width="40" height="160" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M155 75 C162 72 168 82 165 100 C160 102 152 98 155 75Z" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        bud(162, 82),
        f'<path d="M164 80 L178 68" stroke="{FOREST}" stroke-width="2"/>',
        # wraps leaving eye free
        f'<path d="M136 105 Q160 98 184 105" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        f'<path d="M136 118 Q160 111 184 118" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        f'<path d="M136 68 Q150 62 155 70" fill="none" stroke="{ORANGE}" stroke-width="3"/>',
        label(16, 24, "Oog vrij houden"),
        label(16, 185, "Van onder naar boven omwikkelen"),
    ]),
)

# ——— Chipbudden (5) ———

write(
    "chipbudden-1.svg",
    "Chipbudden stap 1: onderste 30 cm van de onderstam vrijmaken",
    "\n".join([
        f'<rect x="145" y="20" width="36" height="160" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        # removed side shoots as dashed
        f'<path d="M145 50 L120 40" stroke="{MUTED}" stroke-width="2" stroke-dasharray="3 3"/>',
        f'<path d="M181 70 L205 55" stroke="{MUTED}" stroke-width="2" stroke-dasharray="3 3"/>',
        f'<path d="M145 100 L115 110" stroke="{MUTED}" stroke-width="2" stroke-dasharray="3 3"/>',
        f'<rect x="145" y="130" width="36" height="50" fill="none" stroke="{ORANGE}" stroke-width="2" stroke-dasharray="5 3"/>',
        label(16, 24, "Zijscheuten en bladeren weg"),
        label(16, 185, "Onderste ±30 cm vrij"),
    ]),
)

write(
    "chipbudden-2.svg",
    "Chipbudden stap 2: oculatiehout voorbereiden, bladsteeltjes laten staan",
    "\n".join([
        f'<rect x="140" y="30" width="28" height="140" rx="2" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        bud(154, 60),
        bud(154, 95),
        bud(154, 130),
        f'<path d="M154 58 L175 45" stroke="{FOREST}" stroke-width="2"/>',
        f'<path d="M154 93 L175 80" stroke="{FOREST}" stroke-width="2"/>',
        f'<path d="M154 128 L175 115" stroke="{FOREST}" stroke-width="2"/>',
        # soft tip removed
        f'<path d="M140 20 L168 20 L168 30 L140 30Z" fill="none" stroke="{MUTED}" stroke-dasharray="3 3"/>',
        label(16, 24, "Bladeren eraf, steeltjes blijven"),
        label(16, 185, "Zachte top eraf"),
    ]),
)

write(
    "chipbudden-3.svg",
    "Chipbudden stap 3: chip met oog uit het oculatiehout snijden",
    "\n".join([
        f'<rect x="80" y="40" width="28" height="120" rx="2" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        # chip cut lines
        f'<path d="M80 90 L95 100" stroke="{ORANGE}" stroke-width="2"/>',
        f'<path d="M80 70 L108 90 L95 100" fill="none" stroke="{FOREST_DEEP}" stroke-width="2"/>',
        # chip aside
        f'<path d="M170 70 L210 70 L200 110 L170 100Z" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M175 75 L195 95" stroke="{CAMBIUM}" stroke-width="2.5"/>',
        bud(190, 82),
        f'<path d="M192 80 L210 65" stroke="{FOREST}" stroke-width="2"/>',
        label(16, 24, "Chip met oog"),
        label(16, 185, "Eerste snede 30°, daarna naar beneden"),
    ]),
)

write(
    "chipbudden-4.svg",
    "Chipbudden stap 4: dezelfde uitsparing in de onderstam maken",
    "\n".join([
        f'<rect x="140" y="20" width="40" height="160" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M140 90 L165 105 L155 125 L140 115Z" fill="{BG}" stroke="{FOREST_DEEP}" stroke-width="2"/>',
        f'<path d="M142 95 L160 110" stroke="{CAMBIUM}" stroke-width="2.5"/>',
        label(185, 110, "Uitsparing"),
        label(16, 24, "±15 cm boven de grond"),
        label(16, 185, "Zelfde maat als de chip"),
    ]),
)

write(
    "chipbudden-5.svg",
    "Chipbudden stap 5: chip plaatsen, omwikkelen, oog vrij",
    "\n".join([
        f'<rect x="140" y="20" width="40" height="160" rx="4" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M140 90 L165 105 L155 125 L140 115Z" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M145 95 L158 112" stroke="{CAMBIUM}" stroke-width="2.5"/>',
        bud(152, 105),
        f'<path d="M154 103 L170 90" stroke="{FOREST}" stroke-width="2"/>',
        f'<path d="M136 128 Q160 120 184 128" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        f'<path d="M136 85 Q150 78 155 88" fill="none" stroke="{ORANGE}" stroke-width="3"/>',
        label(16, 24, "Cambium passend"),
        label(16, 185, "Oog en bladsteeltje vrij"),
    ]),
)

# ——— Zoogenten (4) ———

write(
    "zoogenten-1.svg",
    "Zoogenten stap 1: onderstam naast de moederplant zetten",
    "\n".join([
        f'<rect x="90" y="30" width="32" height="150" rx="3" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="200" y="30" width="32" height="150" rx="3" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        # roots both
        f'<path d="M106 180 C90 190 80 195 70 198 M106 180 C110 195 120 198 130 198" stroke="{BARK}" stroke-width="2" fill="none"/>',
        f'<path d="M216 180 C200 190 190 195 180 198 M216 180 C220 195 230 198 240 198" stroke="{BARK}" stroke-width="2" fill="none"/>',
        label(70, 24, "Onderstam"),
        label(195, 24, "Moederplant"),
        label(16, 185, "Beide met eigen wortels"),
    ]),
)

write(
    "zoogenten-2.svg",
    "Zoogenten stap 2: even lange platte reep schors van beide stammen",
    "\n".join([
        f'<rect x="100" y="30" width="36" height="150" rx="3" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="190" y="30" width="36" height="150" rx="3" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="130" y="70" width="6" height="60" fill="{CAMBIUM}"/>',
        f'<rect x="190" y="70" width="6" height="60" fill="{CAMBIUM}"/>',
        f'<rect x="100" y="70" width="36" height="60" fill="none" stroke="{ORANGE}" stroke-width="2" stroke-dasharray="4 3"/>',
        f'<rect x="190" y="70" width="36" height="60" fill="none" stroke="{ORANGE}" stroke-width="2" stroke-dasharray="4 3"/>',
        label(16, 24, "Gelijke wonden"),
        label(16, 185, "Reep schors + dun laagje hout"),
    ]),
)

write(
    "zoogenten-3.svg",
    "Zoogenten stap 3: wonden tegen elkaar binden, cambium op cambium",
    "\n".join([
        f'<rect x="130" y="30" width="36" height="150" rx="3" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="160" y="30" width="36" height="150" rx="3" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="157" y="70" width="6" height="60" fill="{CAMBIUM}"/>',
        f'<path d="M120 80 Q163 70 206 80" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        f'<path d="M120 100 Q163 90 206 100" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        f'<path d="M120 120 Q163 110 206 120" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        f'<ellipse cx="163" cy="70" rx="14" ry="6" fill="{WAX}" stroke="{BARK}" stroke-width="1"/>',
        f'<ellipse cx="163" cy="130" rx="14" ry="6" fill="{WAX}" stroke="{BARK}" stroke-width="1"/>',
        label(16, 24, "Stevig samenbinden"),
        label(16, 185, "Randen met entwas"),
    ]),
)

write(
    "zoogenten-4.svg",
    "Zoogenten stap 4: na vergroeiing onderstam toppen en moederplant onderaan doorknippen",
    "\n".join([
        f'<rect x="130" y="30" width="36" height="150" rx="3" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<rect x="160" y="30" width="36" height="150" rx="3" fill="{ENT}" stroke="{FOREST_DEEP}" stroke-width="1.5"/>',
        f'<path d="M120 85 Q163 75 206 85" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        f'<path d="M120 105 Q163 95 206 105" fill="none" stroke="{ORANGE}" stroke-width="4"/>',
        # cut lines
        f'<path d="M130 55 L166 55" stroke="{ORANGE}" stroke-width="2" stroke-dasharray="4 3"/>',
        f'<path d="M160 145 L196 145" stroke="{ORANGE}" stroke-width="2" stroke-dasharray="4 3"/>',
        label(70, 50, "Af"),
        label(210, 150, "Af"),
        label(16, 24, "Na vergroeiing losknippen"),
        label(16, 185, "Onderstam boven · moederplant onder"),
    ]),
)

# ——— Onderstammen boomgrootte ———

OUT2 = OUT.parent


def tree(x: float, h: float, crown_r: float, label_txt: str) -> str:
    crown_y = 170 - h + crown_r
    trunk_top = crown_y + crown_r * 0.3
    return "\n".join([
        f'<rect x="{x-4}" y="{trunk_top}" width="8" height="{170-trunk_top}" fill="{UNDER}" stroke="{FOREST_DEEP}" stroke-width="1"/>',
        f'<circle cx="{x}" cy="{crown_y}" r="{crown_r}" fill="{CAMBIUM}" opacity=".85" stroke="{FOREST}" stroke-width="1.5"/>',
        f'<text x="{x}" y="188" text-anchor="middle" font-family="system-ui,sans-serif" font-size="10" font-weight="700" fill="{FOREST_DEEP}">{label_txt}</text>',
    ])


OUT2.mkdir(parents=True, exist_ok=True)
(OUT2 / "onderstammen-boomgrootte.svg").write_text(
    svg(
        "\n".join([
            f'<path d="M20 170 L300 170" stroke="{BARK}" stroke-width="2"/>',
            tree(45, 55, 16, "M9"),
            tree(100, 75, 20, "M26"),
            tree(160, 100, 24, "MM106"),
            tree(220, 125, 28, "MM111"),
            tree(280, 145, 32, "Zaailing"),
            label(16, 22, "Boomgrootte per appelonderstam"),
            f'<text x="16" y="38" font-family="system-ui,sans-serif" font-size="10" fill="{MUTED}">Richtwaarden: zwak → sterk</text>',
        ]),
        "Vergelijking van boomgrootte op appelonderstammen M9, M26, MM106, MM111 en zaailing",
    ),
    encoding="utf-8",
)
print("wrote onderstammen-boomgrootte.svg")
print("done", len(list(OUT.glob("*.svg"))), "step svgs + onderstammen")
