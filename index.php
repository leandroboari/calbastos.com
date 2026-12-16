<?php
include_once __DIR__."/config.inc.php";

function e($value) {
	return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$scheme = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") ? "https" : "http";
$basePath = rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/")."/";
$baseUrl = $scheme."://".$_SERVER["HTTP_HOST"].$basePath;

$cityLabel = preg_replace("/\s*-\s*/", " – ", CITY); // "Taguatinga – TO"

// Garantia mínima do calcário (seção "Garantia de teor").
// Preencha com os valores do laudo; linhas vazias não aparecem no site.
$specs = [
	"PRNT" => "110%",
	"PN (Poder de Neutralização)" => "",
	"ER (Eficiência Relativa)" => "",
	"Óxido de Cálcio (CaO)" => "",
	"Óxido de Magnésio (MgO)" => "",
	"Natureza física" => "",       // ex.: Pó / Filler
	"Registro no MAPA" => "",
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?=e(TITLE)?></title>
<meta name="description" content="<?=e(DESCRIPTION)?>">
<meta name="theme-color" content="#003732">
<link rel="canonical" href="<?=e($baseUrl)?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="pt_BR">
<meta property="og:site_name" content="<?=e(NAME)?>">
<meta property="og:title" content="<?=e(TITLE)?>">
<meta property="og:description" content="<?=e(DESCRIPTION)?>">
<meta property="og:url" content="<?=e($baseUrl)?>">
<meta property="og:image" content="<?=e($baseUrl)?>assets/img/calbastos-share.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" type="image/svg+xml" href="./assets/img/favicon.svg">
<link rel="icon" type="image/png" sizes="32x32" href="./assets/img/favicon-32.png">
<link rel="apple-touch-icon" href="./assets/img/apple-touch-icon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cal+Sans&family=Inter:wght@400;500;600&display=swap">
<link rel="stylesheet" href="./assets/css/style.css?v=<?=e(VERSION)?>">
<?php if(CAPTCHA_SITE_KEY): ?>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<?php endif; ?>
<script type="application/ld+json">
<?=json_encode(array_filter([
	"@context" => "https://schema.org",
	"@type" => "Organization",
	"name" => NAME,
	"legalName" => LEGAL_NAME,
	"url" => $baseUrl,
	"logo" => $baseUrl."assets/img/logo-horizontal.svg",
	"telephone" => PHONE ?: null,
	"email" => EMAIL ?: null,
	"taxID" => CNPJ ?: null,
	"address" => ADDRESS ?: CITY,
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)?>
</script>
</head>
<body>
<a class="skip-link" href="#conteudo">Pular para o conteúdo</a>

<header class="header" id="topo">
	<div class="container header-inner">
		<a href="#topo" class="header-logo" aria-label="<?=e(NAME)?> - início">
			<img src="./assets/img/logo-horizontal.svg" alt="<?=e(NAME)?> Calcário" width="204" height="40">
		</a>
		<nav class="nav" id="nav" aria-label="Navegação principal">
			<a href="#calagem">Calagem</a>
			<a href="#garantia">Garantia de teor</a>
			<a href="#logistica">Logística</a>
			<a href="#empresa">A empresa</a>
			<a href="#contato" class="button button-primary nav-cta">Solicitar cotação</a>
		</nav>
		<button class="menu-button" type="button" aria-expanded="false" aria-controls="nav">
			<span class="menu-icon" aria-hidden="true"><span></span><span></span></span>
			<span class="menu-label">Menu</span>
		</button>
	</div>
</header>

<main id="conteudo">

	<section class="hero topo-light">
		<div class="container hero-inner">
			<div class="hero-text reveal">
				<p class="label">Calcário dolomítico · <?=e($cityLabel)?></p>
				<h1>Menos toneladas por hectare. <span>Menos frete até a fazenda.</span></h1>
				<p class="lead">Calcário dolomítico com garantia de teor, controle granulométrico e logística encurtada a partir do Tocantins.</p>
				<div class="hero-actions">
					<a href="#contato" class="button button-primary">Solicitar laudo e cotação</a>
					<a href="#calagem" class="button button-ghost">Ver a conta da calagem</a>
				</div>
				<p class="hero-group">Uma empresa do <strong>Grupo HBastos</strong></p>
			</div>
			<figure class="hero-media reveal">
				<picture>
					<source srcset="./assets/img/hero-paisagem.webp" type="image/webp">
					<img src="./assets/img/hero-paisagem.jpg" alt="Vista aérea de uma jazida de calcário em bancadas ao lado de lavouras" width="1343" height="1400" fetchpriority="high">
				</picture>
				<figcaption class="hero-badge">
					<span class="hero-badge-value"><?=e($specs["PRNT"])?></span>
					<span><strong>PRNT garantido</strong>em cada lote carregado</span>
				</figcaption>
			</figure>
		</div>
		<div class="container">
			<ul class="stats reveal">
				<li><strong><?=e($specs["PRNT"])?></strong><span>de PRNT, com análise laboratorial por lote</span></li>
				<li><strong>−27%</strong><span>de volume por hectare em relação a um PRNT 80</span></li>
				<li><strong><?=e($cityLabel)?></strong><span>unidade de carregamento perto dos polos produtores</span></li>
			</ul>
		</div>
	</section>

	<section class="section calagem" id="calagem">
		<div class="container calagem-inner">
			<div class="calagem-text reveal">
				<p class="label">A conta real da calagem</p>
				<h2>PRNT 80 <span>vs.</span> PRNT 110</h2>
				<p>Na compra de corretivos, o preço na pedreira é apenas parte do custo. O que define a margem da operação é o <strong>valor do hectare corrigido</strong>, somando produto, frete e horas de máquina.</p>
				<p>Veja a diferença prática para corrigir 1.000 hectares (base: necessidade de 2,0 t/ha a PRNT 100, em carretas de 35 t):</p>
				<figure class="calagem-media">
					<picture>
						<source srcset="./assets/img/aplicacao-calcario.webp" type="image/webp">
						<img src="./assets/img/aplicacao-calcario.jpg" alt="Trator aplicando calcário em uma área preparada ao pôr do sol" width="464" height="348" loading="lazy">
					</picture>
				</figure>
			</div>
			<div class="calagem-data reveal">
				<div class="table-wrap">
					<table class="compare">
						<caption class="sr-only">Comparativo para corrigir 1.000 hectares</caption>
						<thead>
							<tr>
								<th scope="col">Indicador</th>
								<th scope="col">Calcário PRNT 80</th>
								<th scope="col" class="is-brand">CalBastos PRNT 110</th>
								<th scope="col" class="is-gain">Economia real</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<th scope="row">Dose por hectare</th>
								<td data-label="Calcário PRNT 80">2,50 t/ha</td>
								<td class="is-brand" data-label="CalBastos PRNT 110">1,82 t/ha</td>
								<td class="is-gain" data-label="Economia real">−27% de volume</td>
							</tr>
							<tr>
								<th scope="row">Volume total</th>
								<td data-label="Calcário PRNT 80">2.500 t</td>
								<td class="is-brand" data-label="CalBastos PRNT 110">1.818 t</td>
								<td class="is-gain" data-label="Economia real">682 t a menos</td>
							</tr>
							<tr>
								<th scope="row">Viagens de carreta</th>
								<td data-label="Calcário PRNT 80">72 viagens</td>
								<td class="is-brand" data-label="CalBastos PRNT 110">52 viagens</td>
								<td class="is-gain" data-label="Economia real">20 fretes a menos</td>
							</tr>
						</tbody>
					</table>
				</div>
				<blockquote class="callout">Menos caminhões na estrada, menos diesel na aplicação e janela de preparo de solo mais curta.</blockquote>
			</div>
		</div>
	</section>

	<section class="section garantia" id="garantia">
		<div class="container garantia-inner">
			<figure class="garantia-media reveal">
				<img src="./assets/img/calcario-po.svg?v=<?=e(VERSION)?>" alt="Calcário em pó moldado no formato do símbolo da CalBastos" width="500" height="525" loading="lazy">
				<figcaption>Calcário dolomítico</figcaption>
			</figure>
			<div class="garantia-text reveal">
				<p class="label">Garantia de teor</p>
				<h2>PRNT <?=e($specs["PRNT"])?> em cada lote carregado.</h2>
				<p>O calcário dolomítico CalBastos passa por controle contínuo de britagem e análise laboratorial para assegurar o teor contratado em cada carga.</p>
				<div class="table-wrap">
					<table class="specs">
						<caption class="sr-only">Parâmetros técnicos e garantia mínima</caption>
						<thead>
							<tr><th scope="col">Parâmetro técnico</th><th scope="col">Garantia mínima</th></tr>
						</thead>
						<tbody>
							<?php foreach($specs as $param => $value): if($value === "") continue; ?>
							<tr><th scope="row"><?=e($param)?></th><td><?=e($value)?></td></tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
				<p class="note">O laudo atualizado é enviado junto com a cotação.</p>
			</div>
		</div>
	</section>

	<section class="section logistica topo-dark" id="logistica">
		<?php
		// Mapa de raio logístico, em escala: deslocamentos em km a partir de Taguatinga - TO
		// (calculados de coordenadas reais; distâncias em linha reta).
		$mapScale = 2.15;            // px por km
		$mapCx = 255; $mapCy = 250;  // posição de Taguatinga no viewBox
		$mapCities = [
			["Luís Eduardo Magalhães", "bahia",     70.5,   33.5, "end"],
			["Barreiras",              "bahia",    157.0,   27.2, "middle"],
			["Dianópolis",             "tocantins", -42.0,  85.7, "middle"],
			["Arraias",                "tocantins", -54.7, -58.8, "end"],
			["Campos Belos",           "goias",     -36.7, -70.3, "end"],
			["Posse",                  "goias",       7.1, -187.3, "start"],
		];
		$mapRegions = [
			"bahia" => "Oeste da Bahia",
			"tocantins" => "Sudeste do Tocantins",
			"goias" => "Nordeste de Goiás",
		];
		// posição (km) do nome de cada região no mapa
		$mapRegionLabels = [
			"bahia" => [118, 62],
			"tocantins" => [-48, 118],
			"goias" => [7, -214],
		];
		$mapPoint = fn($dx, $dy) => [round($mapCx + $dx * $mapScale, 1), round($mapCy - $dy * $mapScale, 1)];
		?>
		<div class="container logistica-inner">
			<figure class="route-map reveal" aria-labelledby="route-map-caption">
				<svg viewBox="0 0 720 720" role="img" aria-labelledby="route-map-title">
					<title id="route-map-title">Mapa do raio logístico a partir de Taguatinga – TO até o Oeste da Bahia, o Sudeste do Tocantins e o Nordeste de Goiás</title>
					<defs>
						<radialGradient id="route-fade">
							<stop offset=".55" stop-color="#fff"/>
							<stop offset="1" stop-color="#fff" stop-opacity="0"/>
						</radialGradient>
						<mask id="route-rings-mask" maskUnits="userSpaceOnUse" x="-200" y="-200" width="1120" height="1120">
							<circle cx="<?=$mapCx?>" cy="<?=$mapCy + 80?>" r="470" fill="url(#route-fade)"/>
						</mask>
						<radialGradient id="route-glow">
							<stop offset="0" stop-color="#38B736" stop-opacity=".35"/>
							<stop offset="1" stop-color="#38B736" stop-opacity="0"/>
						</radialGradient>
					</defs>
					<g mask="url(#route-rings-mask)">
						<?php readfile(__DIR__."/inc/mapa-divisas.svg"); /* divisas estaduais (malha IBGE), geradas na mesma escala */ ?>
						<?php foreach(["TOCANTINS" => [-80, 40], "BAHIA" => [125, -95], "GOIÁS" => [-60, -120]] as $uf => [$dx, $dy]): [$x, $y] = $mapPoint($dx, $dy); ?>
						<text class="route-uf-label" x="<?=$x?>" y="<?=$y?>" text-anchor="middle"><?=$uf?></text>
						<?php endforeach; ?>
					</g>
					<circle cx="<?=$mapCx?>" cy="<?=$mapCy?>" r="230" fill="url(#route-glow)"/>
					<g class="route-rings" mask="url(#route-rings-mask)">
						<?php foreach([50, 100, 150, 200] as $km): $r = $km * $mapScale; ?>
						<circle cx="<?=$mapCx?>" cy="<?=$mapCy?>" r="<?=$r?>" class="<?=$km % 100 ? "minor" : "major"?>"/>
						<?php if($km % 100 === 0): ?>
						<text x="<?=$mapCx?>" y="<?=$mapCy - $r - 8?>" text-anchor="middle"><?=$km?> km</text>
						<?php endif; ?>
						<?php endforeach; ?>
						<line x1="<?=$mapCx?>" y1="<?=$mapCy - 460?>" x2="<?=$mapCx?>" y2="<?=$mapCy + 560?>"/>
						<line x1="<?=$mapCx - 460?>" y1="<?=$mapCy?>" x2="<?=$mapCx + 560?>" y2="<?=$mapCy?>"/>
					</g>
					<g class="route-compass" transform="translate(680 40)">
						<circle r="20"/>
						<path d="M0 -13 5 3 0 0 -5 3Z"/>
						<text y="-26" text-anchor="middle">N</text>
					</g>
					<?php foreach($mapCities as $i => [$name, $region, $dx, $dy, $anchor]):
						[$x, $y] = $mapPoint($dx, $dy);
						// arco: curva quadrática com controle deslocado na perpendicular
						$mx = ($mapCx + $x) / 2; $my = ($mapCy + $y) / 2;
						$len = hypot($x - $mapCx, $y - $mapCy);
						$nx = -($y - $mapCy) / $len; $ny = ($x - $mapCx) / $len;
						$bend = $len * 0.2;
						$qx = round($mx + $nx * $bend, 1); $qy = round($my + $ny * $bend, 1);
						$labelDx = $anchor === "end" ? -12 : ($anchor === "start" ? 12 : 0);
						$labelDy = $anchor === "middle" ? ($dy > 0 ? -14 : 24) : 4;
					?>
					<g class="route" data-region="<?=$region?>" style="--i: <?=$i?>">
						<path id="route-<?=$i?>" class="route-arc" d="M<?=$mapCx?> <?=$mapCy?> Q<?=$qx?> <?=$qy?> <?=$x?> <?=$y?>" pathLength="1"/>
						<circle class="route-truck" r="3.5">
							<animateMotion dur="<?=2.8 + $i * 0.35?>s" begin="<?=$i * 0.4?>s" repeatCount="indefinite" keyPoints="0;1" keyTimes="0;1" calcMode="linear">
								<mpath href="#route-<?=$i?>"/>
							</animateMotion>
						</circle>
						<circle class="route-city" cx="<?=$x?>" cy="<?=$y?>" r="5"/>
						<text class="route-label" x="<?=$x + $labelDx?>" y="<?=$y + $labelDy?>" text-anchor="<?=$anchor?>"><?=e($name)?></text>
					</g>
					<?php endforeach; ?>
					<?php foreach($mapRegionLabels as $region => [$dx, $dy]): [$x, $y] = $mapPoint($dx, $dy); ?>
					<text class="route-region" data-region="<?=$region?>" x="<?=$x?>" y="<?=$y?>" text-anchor="middle"><?=e(mb_strtoupper($mapRegions[$region]))?></text>
					<?php endforeach; ?>
					<g class="route-mini" transform="translate(16 528)">
						<rect x="-12" y="-12" width="174" height="200" rx="14"/>
						<?php readfile(__DIR__."/inc/mapa-brasil.svg"); ?>
						<text x="75" y="172" text-anchor="middle">BRASIL</text>
					</g>
					<g class="route-origin">
						<circle class="route-pulse" cx="<?=$mapCx?>" cy="<?=$mapCy?>" r="10"/>
						<circle class="route-pulse route-pulse-2" cx="<?=$mapCx?>" cy="<?=$mapCy?>" r="10"/>
						<circle class="route-center" cx="<?=$mapCx?>" cy="<?=$mapCy?>" r="9"/>
						<g class="route-origin-label" transform="translate(<?=$mapCx + 20?> <?=$mapCy + 34?>)">
							<rect x="-8" y="-20" width="186" height="50" rx="8"/>
							<text class="route-origin-name" x="6" y="0">Taguatinga – TO</text>
							<text class="route-origin-sub" x="6" y="19">Unidade de carregamento</text>
						</g>
					</g>
				</svg>
				<figcaption id="route-map-caption">Distâncias aproximadas, em linha reta, a partir da jazida.</figcaption>
			</figure>
			<div class="logistica-text reveal">
				<p class="label">Logística e escoamento</p>
				<h2>Taguatinga – TO: distância menor, giro mais rápido.</h2>
				<p>A localização da jazida em Taguatinga – TO reduz a quilometragem rodada até os principais polos produtores, atacando o maior gargalo financeiro da calagem: o frete.</p>
				<p class="regions-title">Regiões com vantagem logística</p>
				<ul class="regions">
					<?php foreach($mapRegions as $key => $label): ?>
					<li data-region="<?=$key?>" tabindex="0"><?=e($label)?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>

	<section class="road">
		<div class="container">
			<figure class="road-media reveal">
				<picture>
					<source srcset="./assets/img/caminhao.webp" type="image/webp">
					<img src="./assets/img/caminhao.jpg" alt="Carreta da CalBastos carregada de calcário em uma rodovia entre lavouras" width="1344" height="756" loading="lazy">
				</picture>
				<figcaption>Transporte de calcário</figcaption>
			</figure>
		</div>
	</section>

	<section class="section empresa" id="empresa">
		<div class="container empresa-inner">
			<div class="empresa-text reveal">
				<p class="label">A empresa</p>
				<h2>Experiência no setor de mineração.</h2>
				<figure class="empresa-media">
					<picture>
						<source srcset="./assets/img/jazida-aerea.webp" type="image/webp">
						<img src="./assets/img/jazida-aerea.jpg" alt="Vista aérea de uma unidade de mineração ao lado de uma rodovia" width="613" height="345" loading="lazy">
					</picture>
				</figure>
			</div>
			<ul class="features">
				<li class="feature reveal">
					<span class="feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 21V10l5 3V10l5 3V6h3l1-3h2l1 3v15H3Z"/><path d="M7 17h2M11 17h2M15 17h2"/></svg></span>
					<div>
						<h3>Estrutura de mineração em escala</h3>
						<p>A CalBastos integra um grupo empresarial consolidado em Feira de Santana – BA, com atuação sólida no setor extrativista por meio da <a href="https://pedreirabastos.com.br" target="_blank" rel="noopener">Pedreira Bastos</a>.</p>
					</div>
				</li>
				<li class="feature reveal">
					<span class="feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 5v4h6v6h10"/><path d="m16 11 4 4-4 4"/><path d="M4 5h4"/></svg></span>
					<div>
						<h3>Fornecimento direto</h3>
						<p>Extração e beneficiamento próprios, sem intermediários, garantindo regularidade de entrega na alta demanda.</p>
					</div>
				</li>
				<li class="feature reveal">
					<span class="feature-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3 4 6v6c0 4.5 3.4 8 8 9 4.6-1 8-4.5 8-9V6l-8-3Z"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg></span>
					<div>
						<h3>Segurança comercial</h3>
						<p>Rastreabilidade de carga, faturamento transparente e compromisso formal com o teor contratado.</p>
					</div>
				</li>
			</ul>
		</div>
	</section>

	<section class="section contact" id="contato">
		<div class="container contact-inner">
			<div class="contact-text reveal">
				<p class="label">Laudo e cotação</p>
				<h2>Solicite o laudo atualizado e a simulação de frete.</h2>
				<p>Envie a localização da propriedade e a demanda de volume para receber a cotação do hectare corrigido saindo de <?=e($cityLabel)?>.</p>
				<ul class="contact-list">
					<?php if(WHATSAPP): ?>
					<li>
						<span class="contact-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Z"/><path d="M8.5 7.5c.3-.5.9-.6 1.2-.2l1 1.5c.2.3.2.8-.1 1.1l-.6.6a7 7 0 0 0 3.5 3.5l.6-.6c.3-.3.8-.3 1.1-.1l1.5 1c.4.3.3.9-.2 1.2-1 .7-2.3.8-3.4.2a11 11 0 0 1-4.8-4.8c-.6-1.1-.5-2.4.2-3.4Z"/></svg></span>
						<a href="https://wa.me/<?=e(WHATSAPP_FULL)?>" target="_blank" rel="noopener"><small>Comercial / WhatsApp</small><?=e(WHATSAPP)?></a>
					</li>
					<?php endif; ?>
					<?php if(PHONE): ?>
					<li>
						<span class="contact-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 3h3l2 5-2.5 1.5a11 11 0 0 0 7 7L16 14l5 2v3a2 2 0 0 1-2 2A17 17 0 0 1 3 5a2 2 0 0 1 2-2Z"/></svg></span>
						<a href="tel:+<?=e(PHONE_FULL)?>"><small>Telefone</small><?=e(PHONE)?></a>
					</li>
					<?php endif; ?>
					<?php if(EMAIL): ?>
					<li>
						<span class="contact-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span>
						<a href="mailto:<?=e(EMAIL)?>"><small>E-mail</small><?=e(EMAIL)?></a>
					</li>
					<?php endif; ?>
					<?php if(INSTAGRAM): ?>
					<li>
						<span class="contact-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6"/></svg></span>
						<a href="https://instagram.com/<?=e(INSTAGRAM)?>" target="_blank" rel="noopener"><small>Instagram</small>@<?=e(INSTAGRAM)?></a>
					</li>
					<?php endif; ?>
					<li>
						<span class="contact-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-12a7 7 0 0 1 14 0c0 5.8-7 12-7 12Z"/><circle cx="12" cy="9" r="2.5"/></svg></span>
						<a href="https://www.google.com/maps/search/?api=1&amp;query=<?=e(rawurlencode(ADDRESS ?: CITY))?>" target="_blank" rel="noopener"><small>Unidade de carregamento</small><?=e(ADDRESS ?: CITY)?></a>
					</li>
					<li>
						<span class="contact-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3Z"/></svg></span>
						<a href="https://pedreirabastos.com.br" target="_blank" rel="noopener"><small>Site do grupo</small>pedreirabastos.com.br</a>
					</li>
				</ul>
			</div>

			<form class="form reveal" id="contact-form" novalidate>
				<h3>Pedir laudo e cotação</h3>
				<div class="field-row">
					<div class="field">
						<label for="name">Seu nome</label>
						<input type="text" name="name" id="name" autocomplete="name" required>
						<p class="helper error" id="nameHelper" role="alert"></p>
					</div>
					<div class="field">
						<label for="phone">Telefone / WhatsApp</label>
						<input type="tel" name="phone" id="phone" autocomplete="tel" inputmode="tel" required>
						<p class="helper error" id="phoneHelper" role="alert"></p>
					</div>
				</div>
				<div class="field-row">
					<div class="field">
						<label for="location">Localização da propriedade</label>
						<input type="text" name="location" id="location" placeholder="Município - UF" autocomplete="address-level2" required>
						<p class="helper error" id="locationHelper" role="alert"></p>
					</div>
					<div class="field">
						<label for="volume">Demanda de volume</label>
						<input type="text" name="volume" id="volume" placeholder="Ex.: 500 t ou 300 ha" required>
						<p class="helper error" id="volumeHelper" role="alert"></p>
					</div>
				</div>
				<div class="field">
					<label for="message">Mensagem <span class="optional">(opcional)</span></label>
					<textarea id="message" name="message" rows="3" placeholder="Cultura, prazo desejado, dúvidas sobre o laudo..."></textarea>
					<p class="helper error" id="messageHelper" role="alert"></p>
				</div>
				<p class="helper error" id="otherHelper" role="alert"></p>
				<p class="helper success" id="successHelper" role="status"></p>
				<button type="submit" class="button button-primary button-block<?=CAPTCHA_SITE_KEY ? " g-recaptcha" : ""?>"<?php if(CAPTCHA_SITE_KEY): ?> data-sitekey="<?=e(CAPTCHA_SITE_KEY)?>" data-callback="onSubmit" data-action="submit"<?php endif; ?>>Solicitar laudo e cotação</button>
				<?php if(CAPTCHA_SITE_KEY): ?>
				<p class="form-note">Protegido por reCAPTCHA. Aplicam-se a <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Política de Privacidade</a> e os <a href="https://policies.google.com/terms" target="_blank" rel="noopener">Termos de Serviço</a> do Google.</p>
				<?php endif; ?>
			</form>
		</div>
	</section>

</main>

<footer class="footer topo-dark">
	<div class="container footer-inner">
		<div class="footer-brand">
			<img src="./assets/img/logo-vertical-negativa.svg" alt="<?=e(NAME)?> Calcário" width="160" height="119" loading="lazy">
		</div>
		<div class="footer-about">
			<p class="footer-tagline">Da rocha ao campo.</p>
			<p>Calcário dolomítico com garantia de teor, carregado em <?=e($cityLabel)?>. Uma empresa do Grupo HBastos.</p>
		</div>
		<nav class="footer-nav" aria-label="Rodapé">
			<p class="label">Navegação</p>
			<a href="#calagem">Calagem</a>
			<a href="#garantia">Garantia de teor</a>
			<a href="#logistica">Logística</a>
			<a href="#empresa">A empresa</a>
			<a href="#contato">Contato</a>
		</nav>
	</div>
	<div class="container footer-bottom">
		<div>
			<p><?=e(LEGAL_NAME)?> · CNPJ <?=e(CNPJ)?> · <?=e(CITY)?></p>
			<p>© <?=date("Y")?> <?=e(NAME)?>. Todos os direitos reservados. · Desenvolvido por <a href="https://leandroboari.com" target="_blank" rel="noopener">Leandro Boari</a></p>
		</div>
	</div>
</footer>

<script src="./assets/js/main.js?v=<?=e(VERSION)?>"></script>
</body>
</html>
