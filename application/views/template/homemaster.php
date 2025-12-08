<!DOCTYPE html>
<html lang="zxx">

<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Awaiken">
    <title>Northgate Dental</title>

    <link rel="shortcut icon" type="image/x-icon" href="favicon.ico">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Kadwa:wght@400;700&family=Raleway:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" rel="stylesheet"
        crossorigin="anonymous">
    <link href="<? echo site_url('assets/css/bootstrap.min.css')?>" rel="stylesheet" media="screen">
    <link href="<? echo site_url('assets/css/slicknav.min.css')?>" rel="stylesheet">
    <link rel="stylesheet" href="<? echo site_url('assets/css/swiper-bundle.min.css')?>">
    <link href="<? echo site_url('assets/css/all.css')?>" rel="stylesheet" media="screen">
    <link href="<? echo site_url('assets/css/custom.css')?>" rel="stylesheet" media="screen">
</head>

<body>


    <?php $this->load->view('includes/header.php');?>

    <main>
        <?php $this->load->view('includes/homebanner.php');?>
        <?php $this->load->view($main);?>
    </main>
    <?php $this->load->view('includes/footer.php');?>







    <script src="<? echo site_url('assets/js/jquery-3.7.1.min.js')?>"></script>
    <!-- Jquery Slick-->
    <script src='https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js'></script>
    <script src="<? echo site_url('assets/js/bootstrap.min.js')?>"></script>
    <script src="<? echo site_url('assets/js/validator.min.js')?>"></script>
    <script src="<? echo site_url('assets/js/jquery.slicknav.js')?>"></script>
    <script src="<? echo site_url('assets/js/swiper-bundle.min.js')?>"></script>
    <script src="<? echo site_url('assets/js/jquery.waypoints.min.js')?>"></script>
    <script src="<? echo site_url('assets/js/jquery.counterup.min.js')?>"></script>
    <script src="<? echo site_url('assets/js/jquery.magnific-popup.min.js')?>"></script>
    <script src="<? echo site_url('assets/js/SmoothScroll.js')?>"></script>
    <script src="<? echo site_url('assets/js/parallaxie.js')?>"></script>
    <script src="<? echo site_url('assets/js/gsap.min.js')?>"></script>
    <script src="<? echo site_url('assets/js/ScrollTrigger.min.js')?>"></script>
    <script src="<? echo site_url('assets/js/function.js')?>"></script>
<script>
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
</script>




</body>

</html>