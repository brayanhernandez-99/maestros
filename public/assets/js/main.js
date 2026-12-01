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

	// Visor: abre la foto o el video encima de la página en vez de en otra pestaña.
		var $lightbox = $('<div class="lightbox"><button type="button" class="lightbox-close" aria-label="Cerrar">&times;</button><img alt="" /><video controls playsinline></video></div>').appendTo($body),
			$lightboxImg = $lightbox.children('img'),
			lightboxVideo = $lightbox.children('video')[0];

		function closeLightbox() {
			$lightbox.removeClass('visible');
			lightboxVideo.pause();
		}

		$('#services .image, #testimonys .image').on('click', function(e) {
			var isVideo = /\.mp4$/.test(this.href);

			e.preventDefault();
			$lightboxImg.toggle(!isVideo);
			$(lightboxVideo).toggle(isVideo);

			if (isVideo) {
				$(this).find('video')[0].pause();
				lightboxVideo.src = this.href;
				lightboxVideo.play();
			}
			else
				$lightboxImg.attr('src', this.href);

			$lightbox.addClass('visible');
		});

		$lightbox.on('click', closeLightbox);
		$(lightboxVideo).on('click', function(e) { e.stopPropagation(); });

		$window.on('keydown', function(e) {
			if (e.key === 'Escape')
				closeLightbox();
		});

	// Videos del carrusel: se reproducen sin sonido al pasar el mouse (escritorio) o al verse en pantalla (móvil).
		var $cards = $('#services video');

		$cards.on('play pause', function(e) {
			$(this).parent().toggleClass('is-playing', e.type === 'play');
		});

		if (window.matchMedia('(hover: hover)').matches)
			$cards.closest('article').on('mouseenter', function() {
				$(this).find('video')[0].play();
			}).on('mouseleave', function() {
				var video = $(this).find('video')[0];
				video.pause();
				video.currentTime = 0;
			});
		else {
			var observer = new IntersectionObserver(function(entries) {
				entries.forEach(function(entry) {
					if (entry.isIntersecting)
						entry.target.play();
					else
						entry.target.pause();
				});
			}, { threshold: 0.6 });

			$cards.each(function() { observer.observe(this); });
		}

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