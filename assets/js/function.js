(function ($) {
	"use strict";

	var $window = $(window);
	var $body = $("body");

	/* Sticky Header */
	if ($(".active-sticky-header").length) {
		$window.on("resize", function () {
			setHeaderHeight();
		});

		function setHeaderHeight() {
			$("header.main-header").css(
				"height",
				$("header .header-sticky").outerHeight()
			);
		}

		$(window).on("scroll", function () {
			var fromTop = $(window).scrollTop();
			setHeaderHeight();
			var headerHeight = $("header .header-sticky").outerHeight();
			$("header .header-sticky").toggleClass(
				"hide",
				fromTop > headerHeight + 100
			);
			$("header .header-sticky").toggleClass("active", fromTop > 600);
		});
	}

	/* Slick Menu JS */
	$("#menu").slicknav({
		label: "",
		prependTo: ".responsive-menu",
	});

	if ($("a[href='#top']").length) {
		$("a[href='#top']").click(function () {
			$("html, body").animate({ scrollTop: 0 }, "slow");
			return false;
		});
	}

	/* Home Slider Layout JS */
	const hero_slider_layout = new Swiper(".home-slider-layout .swiper", {
		slidesPerView: 1,
		speed: 1000,
		spaceBetween: 0,
		loop: true,
		autoplay: {
			delay: 4000,
		},
		pagination: {
			el: ".swiper-pagination",
			clickable: true,
		},
	});

	if ($(".testimonial-slider").length) {
		const testimonial_slider = new Swiper(".testimonial-slider .swiper", {
			slidesPerView: 1,
			speed: 1000,
			spaceBetween: 30,
			loop: true,
			autoplay: {
				delay: 3000,
			},
			navigation: {
				nextEl: ".testimonial-button-next",
				prevEl: ".testimonial-button-prev",
			},
			breakpoints: {
				768: {
					slidesPerView: 1,
				},
				991: {
					slidesPerView: 1,
				},
			},
		});
	}

	if ($(".text-anime-style-2").length) {
		let staggerAmount = 0.03,
			translateXValue = 20,
			delayValue = 0.1,
			easeType = "power2.out",
			animatedTextElements = document.querySelectorAll(".text-anime-style-2");

		// animatedTextElements.forEach((element) => {
		// 	let animationSplitText = new SplitText(element, { type: "chars, words" });
		// 	gsap.from(animationSplitText.chars, {
		// 		duration: 1,
		// 		delay: delayValue,
		// 		x: translateXValue,
		// 		autoAlpha: 0,
		// 		stagger: staggerAmount,
		// 		ease: easeType,
		// 		scrollTrigger: { trigger: element, start: "top 85%" },
		// 	});
		// });
	}

	$(".testimonialsslider").show();
	$(".testimonialsslider").slick({
		slidesToShow: 3,
		infinite: false,
		slidesToScroll: 1,
		autoplay: true,
		autoplaySpeed: 2000,
		dots: true,
		arrows: false,
		responsive: [
			{
				breakpoint: 992,
				settings: {
					vertical: false,
					slidesToShow: 2,
				},
			},
			{
				breakpoint: 768,
				settings: {
					vertical: false,
					slidesToShow: 2,
				},
			},
			{
				breakpoint: 680,
				settings: {
					vertical: false,
					slidesToShow: 1,
				},
			},
			{
				breakpoint: 380,
				settings: {
					vertical: false,
					slidesToShow: 1,
				},
			},
		],
	});

	new WOW().init();
})(jQuery);
