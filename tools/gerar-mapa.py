"""Gera os fragmentos SVG do mapa logístico a partir da malha de UFs do IBGE.

Saída:
  inc/mapa-divisas.svg  — divisas estaduais em escala, no mesmo sistema do mapa de raios
  inc/mapa-brasil.svg   — mapinha do Brasil (inset) com TO destacado
Os parâmetros de escala/centro precisam bater com $mapScale/$mapCx/$mapCy do index.php.
"""
import json, math, sys

D = sys.argv[1]
OUT = sys.argv[2]
UF = {11: 'RO', 12: 'AC', 13: 'AM', 14: 'RR', 15: 'PA', 16: 'AP', 17: 'TO', 21: 'MA', 22: 'PI', 23: 'CE', 24: 'RN',
      25: 'PB', 26: 'PE', 27: 'AL', 28: 'SE', 29: 'BA', 31: 'MG', 32: 'ES', 33: 'RJ', 35: 'SP', 41: 'PR', 42: 'SC',
      43: 'RS', 50: 'MS', 51: 'MT', 52: 'GO', 53: 'DF'}

O_LAT, O_LON = -12.399, -46.434          # Taguatinga - TO
SCALE, CX, CY = 2.15, 255, 250            # igual ao index.php
KX = 111.32 * math.cos(math.radians(O_LAT))
KY = 110.57

def rings(geom):
    polys = [geom['coordinates']] if geom['type'] == 'Polygon' else geom['coordinates']
    for poly in polys:
        for ring in poly:
            yield ring

def clip(poly, xmin, ymin, xmax, ymax):
    # Sutherland–Hodgman
    def inside(p, edge):
        x, y = p
        return {'l': x >= xmin, 'r': x <= xmax, 't': y >= ymin, 'b': y <= ymax}[edge]
    def inter(p, q, edge):
        (x1, y1), (x2, y2) = p, q
        if edge in 'lr':
            xe = xmin if edge == 'l' else xmax
            t = (xe - x1) / (x2 - x1); return (xe, y1 + t * (y2 - y1))
        ye = ymin if edge == 't' else ymax
        t = (ye - y1) / (y2 - y1); return (x1 + t * (x2 - x1), ye)
    out = poly
    for edge in 'lrtb':
        inp, out = out, []
        if not inp: break
        s = inp[-1]
        for e in inp:
            if inside(e, edge):
                if not inside(s, edge): out.append(inter(s, e, edge))
                out.append(e)
            elif inside(s, edge):
                out.append(inter(s, e, edge))
            s = e
    return out

def simplify(pts, tol):
    if len(pts) < 4: return pts
    def dp(a, b):
        (x1, y1), (x2, y2) = pts[a], pts[b]
        dx, dy = x2 - x1, y2 - y1; L = math.hypot(dx, dy) or 1e-9
        idx, dmax = -1, 0
        for i in range(a + 1, b):
            x, y = pts[i]; dist = abs(dy * x - dx * y + x2 * y1 - y2 * x1) / L
            if dist > dmax: idx, dmax = i, dist
        if dmax > tol: return dp(a, idx)[:-1] + dp(idx, b)
        return [pts[a], pts[b]]
    # anel fechado: divide no ponto mais distante do início
    k = max(range(len(pts)), key=lambda i: math.dist(pts[0], pts[i]))
    if k in (0, len(pts) - 1): return dp(0, len(pts) - 1)
    return dp(0, k)[:-1] + dp(k, len(pts) - 1)

def path(pts):
    f = lambda v: f"{v:.1f}".rstrip('0').rstrip('.')
    res, last = [], None
    for x, y in pts:
        cur = (f(x), f(y))
        if cur != last: res.append(cur); last = cur
    if len(res) < 3: return ''
    return 'M' + 'L'.join(f"{x} {y}" for x, y in res) + 'Z'

# ---------- divisas em escala ----------
d = json.load(open(f"{D}/br-intermediaria.json"))
NEAR = {'TO', 'BA', 'GO', 'MA', 'PI', 'MG', 'DF', 'MT'}
parts = []
for ft in d['features']:
    uf = UF[int(ft['properties']['codarea'])]
    if uf not in NEAR: continue
    dd = ''
    for ring in rings(ft['geometry']):
        pts = [(CX + (lon - O_LON) * KX * SCALE, CY - (lat - O_LAT) * KY * SCALE) for lon, lat in ring]
        c = clip(simplify(pts, 0.8), -260, -260, 980, 980)
        dd += path(c)
    if dd:
        parts.append(f'<path class="uf uf-{uf.lower()}" d="{dd}"/>')
open(f"{OUT}/mapa-divisas.svg", 'w').write('<g class="route-states">' + ''.join(parts) + '</g>\n')

# ---------- mapinha do Brasil ----------
m = json.load(open(f"{D}/br-minima.json"))
allpts = [(lon, lat) for ft in m['features'] for ring in rings(ft['geometry']) for lon, lat in ring]
lons = [p[0] for p in allpts]; lats = [p[1] for p in allpts]
k = math.cos(math.radians(-15))
minx, maxx = min(lons) * k, max(lons) * k
miny, maxy = min(lats), max(lats)
W = 150
s = W / (maxx - minx)
H = (maxy - miny) * s
proj = lambda lon, lat: ((lon * k - minx) * s, (maxy - lat) * s)
parts = []
for ft in m['features']:
    uf = UF[int(ft['properties']['codarea'])]
    dd = ''.join(path(simplify([proj(lon, lat) for lon, lat in ring], 0.35)) for ring in rings(ft['geometry']))
    cls = 'mini-uf' + (' is-to' if uf == 'TO' else ' is-near' if uf in ('BA', 'GO') else '')
    parts.append(f'<path class="{cls}" d="{dd}"/>')
tx, ty = proj(O_LON, O_LAT)
# área ampliada no mapa principal (~ viewBox 720 / SCALE km)
half_w_km = 720 / SCALE / 2
x0, y0 = proj(O_LON - (CX / SCALE) / KX, O_LAT + (CY / SCALE) / KY)
x1, y1 = proj(O_LON + ((720 - CX) / SCALE) / KX, O_LAT - ((720 - CY) / SCALE) / KY)
svg = (f'<g class="route-mini-map"><desc>Mapa do Brasil com o Tocantins em destaque</desc>'
       + ''.join(parts)
       + f'<rect class="mini-area" x="{x0:.1f}" y="{y0:.1f}" width="{x1 - x0:.1f}" height="{y1 - y0:.1f}"/>'
       + f'<circle class="mini-dot" cx="{tx:.1f}" cy="{ty:.1f}" r="2.6"/></g>\n')
open(f"{OUT}/mapa-brasil.svg", 'w').write(svg)
print('mini', W, round(H, 1), 'dot', round(tx, 1), round(ty, 1))
