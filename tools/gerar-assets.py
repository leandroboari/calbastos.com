import math, random, re, shutil, sys
from PIL import Image

ROOT = __import__("os").path.dirname(__import__("os").path.dirname(__import__("os").path.abspath(__file__)))
B = ROOT + "/brand/"
OUT = ROOT + "/assets/img/"

# ---------- Fotos ----------
wp = Image.open(B + "Wallpaper CalBastos.png").convert("RGB")
W, H = wp.size
# lado esquerdo (jazida + lavouras), sem a assinatura
hero = wp.crop((0, 0, int(W * 0.54), H))
hero.thumbnail((1400, 1400), Image.LANCZOS)
hero.save(OUT + "hero-paisagem.jpg", quality=80, optimize=True, progressive=True)
hero.save(OUT + "hero-paisagem.webp", quality=78)

# imagem de compartilhamento 1200x630 (wallpaper completo com a marca)
og = wp.copy()
og = og.resize((1200, int(1200 * H / W)), Image.LANCZOS)
top = (og.size[1] - 630) // 2
og.crop((0, top, 1200, top + 630)).save(OUT + "calbastos-share.jpg", quality=84, optimize=True)

truck = Image.open(B + "Caminhãoj.jpeg").convert("RGB")
truck.save(OUT + "caminhao.jpg", quality=80, optimize=True, progressive=True)
truck.save(OUT + "caminhao.webp", quality=78)

# ---------- Logos ----------
shutil.copy(B + "CalBastos Horizontal Light.svg", OUT + "logo-horizontal.svg")
shutil.copy(B + "CalBastos Horizontal Dark.svg", OUT + "logo-horizontal-negativa.svg")
shutil.copy(B + "CalBastos Vertical Dark.svg", OUT + "logo-vertical-negativa.svg")

src = open(B + "CalBastos Horizontal Light.svg").read()
paths = re.findall(r'<path d="([^"]+)" fill="([^"]+)"/>', src)[:4]
def symbol(colors, pad=0, bg=None, rx=0):
    vw, vh = 184, 189
    s = pad
    tw, th = vw + 2 * s, vh + 2 * s
    body = ""
    if bg:
        body += f'<rect x="{-s}" y="{-s}" width="{tw}" height="{th}" rx="{rx}" fill="{bg}"/>'
    for (d, _), c in zip(paths, colors):
        body += f'<path d="{d}" fill="{c}"/>'
    return f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="{-s} {-s} {tw} {th}">{body}</svg>'

open(OUT + "simbolo.svg", "w").write(symbol(["#7E7E7E", "#003732", "#003732", "#38B736"]))
open(OUT + "simbolo-negativo.svg", "w").write(symbol(["#B3B1AC", "#FFFFFF", "#FFFFFF", "#38B736"]))
# favicon: cor única Verde Lavoura (manual, pág. 14)
open(OUT + "favicon.svg", "w").write(symbol(["#38B736"] * 4))
# ícone de app: símbolo negativo colorido sobre Verde Bastos, ~58% do quadro
pad = round((189 / 0.58 - 189) / 2)
open(OUT + "app-icon.svg", "w").write(symbol(["#B3B1AC", "#FFFFFF", "#FFFFFF", "#38B736"], pad=pad, bg="#003732", rx=0))

# ---------- Curvas de nível ----------
random.seed(int(sys.argv[1]) if len(sys.argv) > 1 else 7)
bumps = [(random.uniform(-0.2, 1.2), random.uniform(-0.2, 1.2), random.uniform(0.12, 0.38), random.uniform(-1, 1)) for _ in range(9)]
def field(x, y):
    v = 0
    for bx, by, r, a in bumps:
        v += a * math.exp(-((x - bx) ** 2 + (y - by) ** 2) / (2 * r * r))
    v += 0.25 * math.sin(3.1 * x + 1.3) * math.cos(2.3 * y + 0.4)
    return v

def contours(vw, vh, nx, ny, levels):
    asp = vh / vw
    g = [[field(i / nx, j / ny * asp) for i in range(nx + 1)] for j in range(ny + 1)]
    dx, dy = vw / nx, vh / ny
    out = []
    for lv in levels:
        segs = []
        for j in range(ny):
            for i in range(nx):
                a, b, c, d = g[j][i], g[j][i + 1], g[j + 1][i + 1], g[j + 1][i]
                def lerp(p, q, vp, vq):
                    t = (lv - vp) / (vq - vp)
                    return (p[0] + t * (q[0] - p[0]), p[1] + t * (q[1] - p[1]))
                P = [(i, j), (i + 1, j), (i + 1, j + 1), (i, j + 1)]
                V = [a, b, c, d]
                pts = []
                for k in range(4):
                    v1, v2 = V[k], V[(k + 1) % 4]
                    if (v1 < lv) != (v2 < lv):
                        pts.append(lerp(P[k], P[(k + 1) % 4], v1, v2))
                if len(pts) == 2:
                    segs.append((pts[0], pts[1]))
                elif len(pts) == 4:
                    segs.append((pts[0], pts[1])); segs.append((pts[2], pts[3]))
        # junta segmentos em polilinhas
        key = lambda p: (round(p[0], 5), round(p[1], 5))
        adj = {}
        for s in segs:
            for p, q in (s, s[::-1]):
                adj.setdefault(key(p), []).append(q)
        used = set()
        for s in segs:
            k0 = (key(s[0]), key(s[1]))
            if k0 in used: continue
            line = [s[0], s[1]]
            used.add(k0); used.add(k0[::-1])
            for direction in (0, 1):
                while True:
                    end = line[-1]
                    nxt = None
                    for q in adj.get(key(end), []):
                        e = (key(end), key(q))
                        if e not in used:
                            nxt = q; used.add(e); used.add(e[::-1]); break
                    if nxt is None: break
                    line.append(nxt)
                line.reverse()
            if len(line) > 4:
                out.append([(x * dx, y * dy) for x, y in line])
    return out

def smooth_path(pts):
    # Catmull-Rom -> Bezier
    closed = math.dist(pts[0], pts[-1]) < 1e-6
    if closed: pts = pts[:-1]
    n = len(pts)
    f = lambda v: f"{v:.1f}".rstrip("0").rstrip(".")
    d = f"M{f(pts[0][0])} {f(pts[0][1])}"
    rng = range(n) if closed else range(n - 1)
    for i in rng:
        p0 = pts[(i - 1) % n] if closed else pts[max(i - 1, 0)]
        p1 = pts[i]; p2 = pts[(i + 1) % n]
        p3 = pts[(i + 2) % n] if closed else pts[min(i + 2, n - 1)]
        c1 = (p1[0] + (p2[0] - p0[0]) / 6, p1[1] + (p2[1] - p0[1]) / 6)
        c2 = (p2[0] - (p3[0] - p1[0]) / 6, p2[1] - (p3[1] - p1[1]) / 6)
        d += f"C{f(c1[0])} {f(c1[1])} {f(c2[0])} {f(c2[1])} {f(p2[0])} {f(p2[1])}"
    return d + ("Z" if closed else "")

def topo(name, vw, vh, stroke, op):
    vals = [field(i / 60, j / 60) for i in range(61) for j in range(61)]
    lo, hi = min(vals), max(vals)
    levels = [lo + (hi - lo) * (k + 0.5) / 22 for k in range(22)]
    lines = contours(vw, vh, 90, int(90 * vh / vw), levels)
    d = "".join(smooth_path(l) for l in lines)
    svg = (f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {vw} {vh}" preserveAspectRatio="xMidYMid slice">'
           f'<path d="{d}" fill="none" stroke="{stroke}" stroke-opacity="{op}" stroke-width="1" vector-effect="non-scaling-stroke"/></svg>')
    open(OUT + name, "w").write(svg)
    print(name, len(svg) // 1024, "KB")

topo("curvas-de-nivel.svg", 1600, 1000, "#B3B1AC", 0.45)
topo("curvas-de-nivel-escuro.svg", 1600, 1000, "#FFFFFF", 0.08)
