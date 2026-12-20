<!DOCTYPE HTML>
<html lang="es">
	<head>
		<title>Política de privacidad | <?= APP_NAME ?></title>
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

	<body class="error privacy">
		<main>
			<p class="logo"><?= APP_NAME ?></p>
			<h1>Política de privacidad</h1>

			<h2>Responsable</h2>
			<p><?= APP_NAME ?> es responsable del tratamiento de los datos personales que recibe a través de este sitio, conforme a la Ley 1581 de 2012 de Colombia y sus decretos reglamentarios.</p>

			<h2>Datos que recibimos</h2>
			<p>Este sitio no tiene formularios ni registros. Solo recibimos los datos que tú decides enviarnos al escribirnos por WhatsApp: tu número de teléfono, tu nombre y el contenido de tus mensajes.</p>

			<h2>Para qué los usamos</h2>
			<p>Únicamente para responder tu consulta y prestarte el servicio que solicites. No vendemos ni compartimos tus datos con terceros.</p>

			<h2>Cookies</h2>
			<p>Usamos la etiqueta de Google (Google Ads) para medir el rendimiento de nuestros anuncios, lo que almacena cookies propias en tu navegador y registra tu visita y los clics hacia WhatsApp, sin identificarte personalmente. Puedes bloquearlas desde la configuración de tu navegador. Las tipografías se cargan desde Google Fonts y la conversación se realiza en WhatsApp (Meta), servicios que se rigen por sus propias políticas de privacidad.</p>

			<h2>Tus derechos</h2>
			<p>Puedes conocer, actualizar, rectificar y solicitar la supresión de tus datos, así como revocar la autorización para su tratamiento, escribiéndonos por <a href="<?= getWhatsappUrl() ?>" target="_blank" rel="noopener">WhatsApp</a>. Responderemos en los plazos que establece la ley.</p>

			<p>Última actualización: 30 de noviembre de 2026.</p>
			<a href="<?= BASE_URL ?>" class="button">Volver al inicio</a>
		</main>
	</body>
</html>
