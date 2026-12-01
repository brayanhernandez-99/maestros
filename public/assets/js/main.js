(function($) {

	var	$window = $(window),
		$body = $('body'),
		settings = {

			// Carousels
				carousels: {
					speed: 4
				},

		};

	// Breakpoints.
		breakpoints({
			wide:      [ '1281px',  '1680px' ],
			normal:    [ '961px',   '1280px' ],
			narrow:    [ '841px',   '960px'  ],
			narrower:  [ '737px',   '840px'  ],
			mobile:    [ null,      '736px'  ]
		});

	// Play initial animations on page load.
		$window.on('load', function() {
			window.setTimeout(function() {
				$body.removeClass('is-preload');
			}, 100);
		});

	// Scrolly.
		$('.scrolly').scrolly();

	// Visor de fotos: abre la imagen encima de la página en vez de en otra pestaña.
		var $lightbox = $('<div class="lightbox"><button type="button" class="lightbox-close" aria-label="Cerrar">&times;</button><img alt="" /></div>').appendTo($body);

		$('#services .image, #testimonys .image').on('click', function(e) {
			e.preventDefault();
			$lightbox.children('img').attr('src', this.href);
			$lightbox.addClass('visible');
		});

		$lightbox.on('click', function() {
			$lightbox.removeClass('visible');
		});

		$window.on('keydown', function(e) {
			if (e.key === 'Escape')
				$lightbox.removeClass('visible');
		});

	// Galería de fotos: muestra todas al pulsar "Ver más" (solo se recorta en móvil).
		$('#testimonys').addClass('is-collapsed').find('.show-more').on('click', function() {
			$('#testimonys').removeClass('is-collapsed');
		});

	// WhatsApp flotante: oculto mientras se ve la portada.
		var $whatsappFloat = $('.whatsapp-float'), $header = $('#header');

		$window.on('load scroll resize', function() {
			$whatsappFloat.toggleClass('is-hidden', $window.scrollTop() < $header.outerHeight() * 0.6);
		});

	// Nav.

		// Button.
			$(
				'<div id="navButton">' +
					'<a href="#navPanel" class="toggle"></a>' +
				'</div>'
			)
				.appendTo($body);

		// Panel.
			$(
				'<div id="navPanel">' +
					'<nav>' +
						$('#nav').navList() +
					'</nav>' +
				'</div>'
			)
				.appendTo($body)
				.panel({
					delay: 500,
					hideOnClick: true,
					hideOnSwipe: true,
					resetScroll: true,
					resetForms: true,
					target: $body,
					visibleClass: 'navPanel-visible'
				});

	// Carousels.
		$('.carousel').each(function() {

			var	$t = $(this),
				$forward = $('<span class="forward"></span>'),
				$backward = $('<span class="backward"></span>'),
				$progress = $('<div class="progress"><span></span></div>'),
				$reel = $t.children('.reel'),
				$items = $reel.children('article');

			var	timerId;

			// Progress.
				$progress.insertAfter($reel);

				var updateProgress = function() {
					var r = $reel[0], ratio = r.clientWidth / r.scrollWidth;

					$progress.children('span').css({
						width: (ratio * 100) + '%',
						left: (r.scrollLeft / r.scrollWidth * 100) + '%'
					});
				};

				$reel.on('scroll', updateProgress);
				$window.on('load resize', updateProgress);

			// Flechas: con ratón avanzan al pasar por encima; un clic o toque avanza una tarjeta.
				var bindArrow = function($arrow, direction) {
					$arrow
						.appendTo($t)
						.on('pointerenter', function(e) {
							if (e.originalEvent.pointerType !== 'mouse')
								return;

							$reel.css('scroll-snap-type', 'none');

							timerId = window.setInterval(function() {
								$reel.scrollLeft($reel.scrollLeft() + direction * settings.carousels.speed);
							}, 10);
						})
						.on('pointerleave', function() {
							window.clearInterval(timerId);
							$reel.css('scroll-snap-type', '');
						})
						.on('click', function() {
							window.clearInterval(timerId);
							$reel.css('scroll-snap-type', '');
							$reel[0].scrollBy({ left: direction * $items.first().outerWidth(true), behavior: 'smooth' });
						});
				};

				bindArrow($forward, 1);
				bindArrow($backward, -1);

		});

})(jQuery);