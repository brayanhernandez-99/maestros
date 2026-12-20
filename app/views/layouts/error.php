<?php $forbidden = http_response_code() === 403; ?>
<!DOCTYPE HTML>
<html lang="es">
	<head>
		<title><?= $forbidden ? '403 - Acceso denegado' : '404 - Página no encontrada' ?> | Portal del Amor</title>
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
		<link rel="preconnect" href="https://fonts.googleapis.com" />
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,300italic,400,400italic,600|Great+Vibes&display=swap" />
		<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/main.css" />
		<link rel="icon" href="<?= BASE_URL ?>/images/favicon.png" type="image/png">
		<noscript><link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/noscript.css" /></noscript>
	</head>

	<body class="error">
		<main>
			<p class="logo">Portal del Amor</p>
			<h1><?= $forbidden ? 'Acceso denegado' : 'Página no encontrada' ?></h1>
			<p><?= $forbidden ? 'No tienes permiso para ver esta página.' : 'La página que buscas no existe o ha sido movida.' ?></p>
			<a href="<?= BASE_URL ?>" class="button">Volver al inicio</a>
		</main>
	</body>
</html>
