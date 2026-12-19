#!/usr/bin/env python3
"""Offline OG build. Dependencies pinned in scripts/requirements-og.txt; see docs/og-images.md."""
import argparse
from functools import lru_cache
import io
import json
from pathlib import Path

import cairosvg
from fontTools.ttLib import TTFont
from PIL import Image, ImageDraw, ImageFont, ImageOps

ROOT = Path(__file__).resolve().parents[1]
PUBLIC = ROOT / 'public'
OUT = PUBLIC / 'assets/og'


def read(path):
    return json.loads((ROOT / path).read_text())


@lru_cache(maxsize=256)
def font(name, size):
    # Use the actual brand fonts, without depending on machine-installed fonts.
    try:
        import brotli  # noqa: F401 — needed by fontTools' WOFF2 reader
    except ImportError:
        # Development box: same font families are preinstalled as TTF.
        installed = {
            DISPLAY: 'Passion One/PassionOne-Regular.ttf',
            BODY: 'Titillium Web/TitilliumWeb-Regular.ttf',
            BOLD: 'Titillium Web/TitilliumWeb-Bold.ttf',
        }
        return ImageFont.truetype('/usr/share/fonts/truetype/sand-box/google/' + installed[name], size)
    source = TTFont(PUBLIC / 'fonts' / name)
    source.flavor = None
    stream = io.BytesIO()
    source.save(stream)
    return ImageFont.truetype(io.BytesIO(stream.getvalue()), size)


DISPLAY = 'passion-one-latin-400-normal.woff2'
BODY = 'titillium-web-latin-400-normal.woff2'
BOLD = 'titillium-web-latin-700-normal.woff2'
LOGO = Image.open(io.BytesIO(cairosvg.svg2png(url=str(PUBLIC / 'favicon.svg'), output_width=76, output_height=76))).convert('RGBA')


def wrap(text, face, width):
    lines = []
    line = ''
    for word in text.split():
        if line and face.getlength(line + ' ' + word) > width:
            lines.append(line)
            line = ''
        # Even unusually long single words must fit.
        for char in word:
            if face.getlength(line + char) > width:
                lines.append(line)
                line = ''
            line += char
        line += ' '
        line = line.rstrip() + ' '
    if line.strip():
        lines.append(line.strip())
    return [line.strip() for line in lines]


def draw_lines(draw, lines, xy, face, spacing, color):
    x, y = xy
    for line in lines:
        draw.text((x, y), line, font=face, fill=color, anchor='lt')
        y += spacing


def render(job):
    image = Image.new('RGB', (1200, 630), '#163820')
    draw = ImageDraw.Draw(image)
    photo = PUBLIC / job['photo'] if job.get('photo') else None
    if photo and photo.is_file():
        with Image.open(photo) as source:
            image.paste(ImageOps.fit(ImageOps.exif_transpose(source).convert('RGB'), (480, 630)), (720, 0))
        width = 600
    else:
        width = 1000
        # The site's own logo, large and low contrast, keeps typographic cards recognisable.
        watermark = Image.open(io.BytesIO(cairosvg.svg2png(url=str(PUBLIC / 'favicon.svg'), output_width=390, output_height=390))).convert('RGBA')
        watermark.putalpha(watermark.getchannel('A').point(lambda value: value // 9))
        image.paste(watermark, (835, 270), watermark)
    image.paste(LOGO, (48, 36), LOGO)
    draw.text((142, 53), 'Gratis planten', font=font(DISPLAY, 39), fill='#e6f2e1', anchor='lt')
    label = job.get('label', 'Meer groen, meer contact')
    label_font = font(BOLD, 24)
    draw.rounded_rectangle((56, 147, 80 + label_font.getlength(label), 190), radius=21, fill='#e8833a')
    draw.text((68, 154), label, font=label_font, fill='#1a1210', anchor='lt')
    # Fit by measured width AND height; no fixed length heuristic or clipped titles.
    for size in range(86, 23, -1):
        face = font(DISPLAY, size)
        lines = wrap(job['title'], face, width)
        if len(lines) * int(size * 1.06) <= 225:
            break
    else:
        raise ValueError('Title does not fit: ' + job['title'])
    draw_lines(draw, lines, (56, 218), face, int(size * 1.06), '#ffffff')
    subface = font(BODY, 27)
    sublines = wrap(job.get('sub', 'Delen, ophalen en zelf vermeerderen.'), subface, width)
    assert len(sublines) <= 2, job
    draw_lines(draw, sublines, (56, 463), subface, 34, '#e6f2e1')
    draw.text((56, 568), 'gratisplanten.nl', font=font(BOLD, 27), fill='#ffe2b8', anchor='lt')
    if photo and photo.is_file() and job.get('credit'):
        credit = job['credit']
        for size in range(18, 9, -1):
            face = font(BODY, size)
            if face.getlength(credit) < 454:
                break
        assert face.getlength(credit) < 454, credit
        draw.rectangle((720, 590, 1200, 630), fill='#163820')
        draw.text((733, 602), credit, font=face, fill='white', anchor='lt')
    path = OUT / (job['file'] + '.jpg')
    path.parent.mkdir(parents=True, exist_ok=True)
    stream = io.BytesIO()
    image.save(stream, 'JPEG', quality=80, optimize=True, progressive=True)
    content = stream.getvalue()
    assert len(content) < 300_000, path
    if not path.exists() or path.read_bytes() != content:
        path.write_bytes(content)


def jobs():
    photo_root = 'assets/images/home-v2/'
    pages = {
        'standaard': ('Gratis planten, stekjes en zaden bij jou in de buurt', 'delen-960.jpg'),
        'home': ('Gratis planten, stekjes en zaden bij jou in de buurt', 'stekjes-960.jpg'),
        'aanbod': ('Gratis planten, stekjes en zaden ophalen', 'kaart-960.jpg'),
        'deelplekken': ('Plantenasiels, plantenbiebs en ruilkastjes', 'kaart-960.jpg'),
        'gratis-planten': ('Gratis planten in jouw stad', None),
        'stektips': ('Zelf planten stekken, zaaien en snoeien', 'aanmelden-960.jpg'),
        'hoe-werkt-het': ('Zo werkt gratis planten delen', 'delen-960.jpg'),
        'initiatieven': ('Groene initiatieven om aan mee te doen', None),
        'organisaties': ('Organisaties die groen delen', None),
        'vermeerderen': ('Zelf planten vermeerderen', 'aanmelden-960.jpg'),
        'hulpmiddelen': ('Hulpmiddelen voor stekken en zaaien', None),
        'agenda': ('Groene activiteiten en uitdeeldagen', None),
        'gratis-tuinplanten': ('Gratis tuinplanten delen en ophalen', None),
        'gratis-zaden': ('Gratis zaden delen en zaaien', None),
        'invasieve-soorten': ('Welke planten kun je beter niet delen?', None),
        'voor-organisaties': ('Samen planten delen in jouw buurt', None),
        'help-mee': ('Help mee: geef groen door', None),
    }
    result = []
    for slug, (title, photo) in pages.items():
        result.append(dict(file=slug, path='/' if slug == 'home' else '/' + slug,
                           title=title, photo=photo_root + photo if photo else None,
                           credit='© OpenStreetMap-bijdragers' if photo == 'kaart-960.jpg' else None))
    for city in read('data/steden.json')['steden']:
        result.append(dict(file='stad/' + city['slug'], path='/gratis-planten/' + city['slug'],
                           title='Gratis planten in ' + city['naam'], label=city['provincie'],
                           sub='Planten, stekjes en zaden in de buurt. Zelf ophalen.'))
    species = {s['slug']: s for s in read('data/stektips.json')['soorten']}
    for path in sorted((ROOT / 'soorten').glob('*.json')):
        item = json.loads(path.read_text())
        if item.get('slug') and item.get('naam'):
            species[item['slug']] = item
    photos = read('data/soort-afbeeldingen.json')['soorten']
    for slug, species_data in sorted(species.items()):
        photo = photos.get(slug, {})
        result.append(dict(file='soort/' + slug, path='/stektips/' + slug,
                           title='Stektip: ' + species_data['naam'], label='Zelf vermeerderen',
                           photo=photo.get('bestand') if photo.get('status') == 'goedgekeurd' else None,
                           credit='Foto: ' + photo.get('auteur', '') + ' · ' + photo.get('licentie', ''),
                           sub='Hoe en wanneer je deze plant vermeerdert.'))
    article_photos = read('resources/data/artikel-fotos.json')['fotos']
    card_photos = {f['kaart_voor']: f for f in article_photos.values() if f.get('kaart_voor')}
    for path in sorted((ROOT / 'data/kennisbank').glob('*.json')):
        article = json.loads(path.read_text())
        if not isinstance(article, dict) or not article.get('titel'):
            continue
        photo_data = article_photos.get(article.get('foto'), {}) or card_photos.get(path.stem, {})
        variants = sorted(photo_data.get('variants', []), key=lambda v: abs(v['w'] - 800))
        photo = next((v['jpg'] for v in variants if v.get('jpg') and (PUBLIC / v['jpg']).is_file()), '')
        result.append(dict(file='artikel/' + path.stem, path='/stektips/artikel/' + path.stem,
                           title=article['titel'], label='Praktische plantentips',
                           photo=photo or None,
                           credit='Foto: ' + photo_data['maker'] + ' · Unsplash' if photo_data.get('maker') else None))
    featured = {i['anker']: i.get('afbeelding', {}) for i in read('data/uitgelichte-initiatieven.json')['items']}
    for org in read('data/organisaties.json')['organisaties']:
        # No photo is implied to show a location or organisation unless data explicitly supplies it.
        result.append(dict(file='organisatie/' + org['slug'], path='/organisaties/' + org['slug'],
                           title=org['naam'], label='Groen delen', sub=org.get('plaats') or 'Meer groen, meer contact.'))
        initiative = org.get('initiatief', {})
        if isinstance(initiative, dict) and initiative.get('slug'):
            supplied = featured.get(initiative['slug'], {})
            photo = next((str(p.relative_to(PUBLIC)) for ext in ['jpg', 'webp']
                          if (p := PUBLIC / ('assets/images/initiatieven/' + supplied.get('bestand', '') + '-800.' + ext)).is_file()), None)
            result.append(dict(file='initiatief/' + initiative['slug'],
                               path='/' + initiative['slug'],
                               title=initiative.get('pagina_titel') or org['naam'], label='Doe mee',
                               photo=photo, credit=supplied.get('credit')))
    return result


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('group', nargs='?', default='alles', choices=['alles', 'pagina', 'stad', 'soort', 'artikel', 'organisatie', 'initiatief'])
    parser.add_argument('slug', nargs='?')
    args = parser.parse_args()
    all_jobs = jobs()
    selected = [j for j in all_jobs if (args.group == 'alles' or (args.group == 'pagina' and '/' not in j['file']) or j['file'].startswith(args.group + '/')) and (not args.slug or j['file'].split('/')[-1] == args.slug)]
    for job in selected:
        render(job)
    # Full manifest is deterministic, also after a partial generation. Runtime checks file existence.
    manifest = {j['path']: {'path': '/assets/og/' + j['file'] + '.jpg', 'alt': j['title']} for j in all_jobs if j['file'] != 'standaard'}
    OUT.mkdir(parents=True, exist_ok=True)
    (OUT / 'manifest.json').write_text(json.dumps(manifest, ensure_ascii=False, indent=2, sort_keys=True) + '\n')
    print(f'{len(selected)} OG images generated; manifest contains {len(manifest)} pages.')


if __name__ == '__main__':
    main()
