<!DOCTYPE HTML>
<html lang="es">
	<head>
		<title>Portal del Amor | Amarres de amor, limpiezas y rituales</title>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<script async src="https://www.googletagmanager.com/gtag/js?id=GTM-KCQTFD7Q"></script>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag(){dataLayer.push(arguments);}
			gtag('js', new Date());
			gtag('config', 'GTM-KCQTFD7Q');
			gtag('config', 'AW-18611898060');
		</script>
		<meta name="description" content="Consulta con nuestros profesionales en amarres de amor, limpiezas energéticas y rituales. Atención directa por WhatsApp." />
		<meta property="og:type" content="website" />
		<meta property="og:title" content="Portal del Amor" />
		<meta property="og:description" content="Consulta con nuestros profesionales en amarres de amor, limpiezas energéticas y rituales. Atención directa por WhatsApp." />
		<meta property="og:url" content="<?= BASE_URL ?>/" />
		<meta property="og:image" content="<?= BASE_URL ?>/images/background.jpg" />
		<meta property="og:locale" content="es_ES" />
		<link rel="preconnect" href="https://fonts.googleapis.com" />
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,300italic,400,400italic,600|Great+Vibes&display=swap" />
		<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/fontawesome-all.min.css" />
		<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/main.css" />
		<link rel="icon" href="<?= BASE_URL ?>/images/favicon.png" type="image/png">
		<noscript><link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/noscript.css" /></noscript>
	</head>
	<body class="homepage is-preload">
		<div id="page-wrapper">

			<!-- Header -->
			<div id="header">

				<!-- Home -->
				<div class="inner">
					<header>
						<h1><a href="<?= BASE_URL ?>" id="logo">Portal del Amor</a></h1>
						<hr />
						<p>
							¿Problemas en el amor o mala racha?<br>
							Cuéntanos tu caso y descubre cómo podemos ayudarte hoy mismo.
						</p>
						<a href="<?php echo getWhatsappUrl(); ?>" class="button whatsapp" target="_blank"><i class="fab fa-whatsapp"></i> Escríbenos por WhatsApp</a>
					</header>
					<footer>
						<a href="#banner" class="scrolly scroll-down">
							<i class="fas fa-chevron-down"></i>
						</a>
					</footer>
				</div>

				<!-- Nav Bar -->
				<?php require_once LAYOUTS_PATH . '/nav.php'; ?>

			</div>

			<!-- Banner -->
			<section id="banner">
				<header>
					<h2><a class="scrolly" href="#services">Trabajos serios y confidenciales</a></h2>
					<p>
						Si te sientes solo, sin amor o la mala suerte parece seguirte, ha llegado el momento de acudir al Portal del Amor.
					</p>
				</header>
				<ul class="benefits">
					<li>
						<i class="fas fa-shield-alt"></i>
						<h3>Confidencialidad total</h3>
						<p>Tu caso se maneja con total discreción y respeto, todo queda entre nosotros.</p>
					</li>
					<li>
						<i class="fas fa-heart"></i>
						<h3>Un servicio para cada caso</h3>
						<p>Amor, protección, prosperidad y limpiezas, según lo que necesites.</p>
					</li>
					<li>
						<i class="fab fa-whatsapp"></i>
						<h3>Atención directa</h3>
						<p>Escríbenos por WhatsApp, estaremos disponibles para ayudarte.</p>
					</li>
				</ul>
			</section>

			<!-- Servicios -->
			<?php require_once VIEWS_PATH . '/services.php'; ?>
			

			<!-- Footer -->
			<div id="footer">
				<div class="container">
					<div class="row">

						<!-- Comentarios -->
						<?php require_once VIEWS_PATH . '/comments.php'; ?>

						<!-- Videos -->
						<section class="col-4 col-12-mobile">
							<header>
								<h2 class="icon solid fa-video circled"><span class="label">Videos</span></h2>
								<h3 class="section-title">Testimonios en video</h3>
							</header>
							<ul class="divided">
								<li>
									<article class="post stub">
										<video controls preload="none" poster="<?= BASE_URL ?>/images/videos/video-testimony-1.webp">
											<source src="<?= BASE_URL ?>/images/videos/video-testimony-1.mp4" type="video/mp4">
										</video>
										<header>
											<h3 class="tweet">- Diego Guzmán</h3>
										</header>
									</article>
								</li>
								<li>
									<article class="post stub">
										<video controls preload="none" poster="<?= BASE_URL ?>/images/videos/video-testimony-2.webp">
											<source src="<?= BASE_URL ?>/images/videos/video-testimony-2.mp4" type="video/mp4">
										</video>
										<header>
											<h3 class="tweet">- Margarita Guzmán</h3>
										</header>
									</article>
								</li>
							</ul>
						</section>

						<!-- Testimonios -->
						<?php require_once VIEWS_PATH . '/testimonys.php'; ?>

					</div>
					<hr />

					<!-- Contacto -->
					<?php require_once LAYOUTS_PATH . '/about.php'; ?>

				</div>
			</div>
		</div>

		<?php require_once LAYOUTS_PATH . '/scripts.php'; ?>
		
	</body>
</html>
