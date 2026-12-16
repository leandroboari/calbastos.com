"""Gera assets/img/calcario-po.svg: o símbolo B moldado em calcário em pó, em vetor + filtros SVG."""
import math, random, re, sys

ROOT = sys.argv[1]
src = open(f"{ROOT}/assets/img/simbolo.svg").read()
paths = re.findall(r'd="([^"]+)"', src)

def flatten(d, steps=14):
    toks = re.findall(r'[MCLHVZ]|-?\d*\.?\d+(?:e-?\d+)?', d)
    i, cur, start, pts, polys = 0, (0, 0), (0, 0), [], []
    cmd = None
    def num():
        nonlocal i
        v = float(toks[i]); i += 1; return v
    while i < len(toks):
        t = toks[i]
        if t in 'MCLHVZ':
            cmd = t; i += 1
            if cmd == 'Z':
                pts.append(start); polys.append(pts); pts = []; cur = start
                continue
        if cmd == 'M':
            cur = start = (num(), num()); pts = [cur]; cmd = 'L'
        elif cmd == 'L':
            cur = (num(), num()); pts.append(cur)
        elif cmd == 'H':
            cur = (num(), cur[1]); pts.append(cur)
        elif cmd == 'V':
            cur = (cur[0], num()); pts.append(cur)
        elif cmd == 'C':
            p0 = cur; p1 = (num(), num()); p2 = (num(), num()); p3 = (num(), num())
            for k in range(1, steps + 1):
                u = k / steps
                x = (1-u)**3*p0[0] + 3*(1-u)**2*u*p1[0] + 3*(1-u)*u**2*p2[0] + u**3*p3[0]
                y = (1-u)**3*p0[1] + 3*(1-u)**2*u*p1[1] + 3*(1-u)*u**2*p2[1] + u**3*p3[1]
                pts.append((x, y))
            cur = p3
    if pts: polys.append(pts)
    return polys

def inside(pt, poly):
    x, y = pt; c = False
    for (x1, y1), (x2, y2) in zip(poly, poly[1:] + poly[:1]):
        if (y1 > y) != (y2 > y) and x < (x2 - x1) * (y - y1) / (y2 - y1) + x1:
            c = not c
    return c

polys = [p for d in paths for p in flatten(d)]
in_shape = lambda pt: any(inside(pt, p) for p in polys)

random.seed(11)
# amostra pontos nas bordas e empurra para fora (pó espalhado)
edges = []
for poly in polys:
    for a, b in zip(poly, poly[1:]):
        L = math.dist(a, b)
        edges.append((a, b, L))
total = sum(e[2] for e in edges)

def sample_edge():
    r = random.uniform(0, total)
    for a, b, L in edges:
        if r <= L:
            u = random.random()
            return (a[0] + (b[0]-a[0])*u, a[1] + (b[1]-a[1])*u), (b[0]-a[0], b[1]-a[1])
        r -= L
    a, b, _ = edges[-1]; return a, (b[0]-a[0], b[1]-a[1])

dots = []
tries = 0
while len(dots) < 1400 and tries < 20000:
    tries += 1
    (x, y), (dx, dy) = sample_edge()
    L = math.hypot(dx, dy) or 1
    nx, ny = -dy / L, dx / L
    dist = random.expovariate(1 / 2.4)
    for sgn in (1, -1):
        px, py = x + nx * dist * sgn, y + ny * dist * sgn
        if not in_shape((px, py)):
            break
    else:
        continue
    r = max(0.12, random.gauss(0.32, 0.16)) * (1.0 if dist < 3 else 0.75)
    op = max(0.25, min(1, 1.05 - dist / 12))
    dots.append((px, py, r, op))
# poeira fina mais distante
for _ in range(260):
    (x, y), (dx, dy) = sample_edge()
    L = math.hypot(dx, dy) or 1
    dist = random.uniform(4, 16)
    px, py = x - dy / L * dist, y + dx / L * dist
    if in_shape((px, py)): continue
    dots.append((px, py, random.uniform(0.15, 0.4), random.uniform(0.15, 0.45)))

f = lambda v: f"{v:.2f}".rstrip('0').rstrip('.')
dot_svg = ''.join(f'<circle cx="{f(x)}" cy="{f(y)}" r="{f(r)}" opacity="{f(o)}"/>' for x, y, r, o in dots)
shape = ''.join(f'<path d="{d}"/>' for d in paths)

# símbolo (184x189) centralizado num quadro 500x525, escala 1.55
S = 1.55
W, H = 500, 525
tx, ty = (W - 184 * S) / 2, (H - 189 * S) / 2 - 18

svg = f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {W} {H}">
<title>Calcário em pó moldado no formato do símbolo CalBastos</title>
<defs>
  <radialGradient id="bg" cx="42%" cy="30%" r="85%">
    <stop offset="0" stop-color="#0A4740"/>
    <stop offset=".55" stop-color="#033D37"/>
    <stop offset="1" stop-color="#002B27"/>
  </radialGradient>
  <filter id="fundo" x="0" y="0" width="100%" height="100%" color-interpolation-filters="sRGB">
    <feTurbulence type="fractalNoise" baseFrequency=".8" numOctaves="2" seed="4" result="n"/>
    <feColorMatrix in="n" type="matrix" values="0 0 0 0 1  0 0 0 0 1  0 0 0 0 1  0 0 0 .045 0" result="nw"/>
    <feComposite in="nw" in2="SourceGraphic" operator="over"/>
  </filter>
  <filter id="po" x="-15%" y="-15%" width="130%" height="130%" color-interpolation-filters="sRGB">
    <!-- borda esfarelada: forma deslocada + dissolve com ruído -->
    <feTurbulence type="fractalNoise" baseFrequency=".35" numOctaves="3" seed="7" result="edgeNoise"/>
    <feDisplacementMap in="SourceAlpha" in2="edgeNoise" scale="3.5" xChannelSelector="R" yChannelSelector="G" result="shapeD"/>
    <feGaussianBlur in="shapeD" stdDeviation=".9" result="shapeB"/>
    <feTurbulence type="fractalNoise" baseFrequency="2.4" numOctaves="1" seed="13" result="dissolve"/>
    <feComposite in="shapeB" in2="dissolve" operator="arithmetic" k1="0" k2="2.2" k3=".9" k4="-1.35" result="shapeN"/>
    <feComponentTransfer in="shapeN" result="shape">
      <feFuncA type="linear" slope="3" intercept="-.2"/>
    </feComponentTransfer>
    <!-- relevo: montes de pó (baixa frequência) + textura (média) -->
    <feGaussianBlur in="shapeD" stdDeviation="3" result="mound"/>
    <feTurbulence type="fractalNoise" baseFrequency=".045" numOctaves="3" seed="31" result="piles"/>
    <feTurbulence type="fractalNoise" baseFrequency=".28" numOctaves="3" seed="21" result="bump"/>
    <feComposite in="piles" in2="bump" operator="arithmetic" k1="0" k2=".7" k3=".45" k4="0" result="noiseMix"/>
    <feComposite in="mound" in2="noiseMix" operator="arithmetic" k1="0" k2=".7" k3=".65" k4="-.1" result="height0"/>
    <feComposite in="height0" in2="shape" operator="in" result="height"/>
    <feDiffuseLighting in="height" surfaceScale="5" diffuseConstant="1.05" lighting-color="#FFFFFF" result="light">
      <feDistantLight azimuth="230" elevation="52"/>
    </feDiffuseLighting>
    <feComponentTransfer in="light" result="lightSoft">
      <feFuncR type="linear" slope=".55" intercept=".5"/>
      <feFuncG type="linear" slope=".55" intercept=".5"/>
      <feFuncB type="linear" slope=".55" intercept=".5"/>
    </feComponentTransfer>
    <feFlood flood-color="#F2ECE1" result="cal"/>
    <feBlend in="cal" in2="lightSoft" mode="multiply" result="shaded"/>
    <!-- grão fino -->
    <feTurbulence type="fractalNoise" baseFrequency="1.6" numOctaves="2" seed="2" result="grain"/>
    <feColorMatrix in="grain" type="matrix" values="0 0 0 0 .55  0 0 0 0 .52  0 0 0 0 .47  -1.2 0 0 0 .62" result="grainA"/>
    <feComposite in="shaded" in2="shape" operator="in" result="body"/>
    <feComposite in="grainA" in2="body" operator="atop" result="bodyGrain"/>
    <!-- sombra projetada suave -->
    <feGaussianBlur in="shapeD" stdDeviation="4" result="sb"/>
    <feOffset in="sb" dx="2" dy="3.5" result="so"/>
    <feFlood flood-color="#001613" flood-opacity=".55"/>
    <feComposite in2="so" operator="in" result="shadow"/>
    <feMerge><feMergeNode in="shadow"/><feMergeNode in="bodyGrain"/></feMerge>
  </filter>
  <filter id="graos" x="-5%" y="-5%" width="110%" height="110%" color-interpolation-filters="sRGB">
    <feDropShadow dx=".25" dy=".35" stdDeviation=".2" flood-color="#001613" flood-opacity=".35"/>
  </filter>
</defs>
<rect width="{W}" height="{H}" fill="url(#bg)" filter="url(#fundo)"/>
<g transform="translate({f(tx)} {f(ty)}) scale({S})">
  <g filter="url(#po)" fill="#000">{shape}</g>
  <g fill="#ECE5D8" filter="url(#graos)">{dot_svg}</g>
</g>
</svg>
'''
open(f"{ROOT}/assets/img/calcario-po.svg", "w").write(svg)
print(len(dots), "partículas", len(svg) // 1024, "KB")
