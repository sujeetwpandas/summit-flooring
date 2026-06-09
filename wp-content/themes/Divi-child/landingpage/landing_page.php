<?php 
//Template Name: Landing Page 2
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex,nofollow">
	<?php wp_head(); ?>
	<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Oswald:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Owl Stylesheets -->
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/assets/owlcarousel/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/assets/owlcarousel/assets/owl.theme.default.min.css">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.8.2/css/all.min.css" integrity="sha512-rqQltXRuHxtPWhktpAZxLHUVJ3Eombn3hvk9PHjV/N5DMUYnzKPC1i3ub0mEXgFzsaZNeJcoE0YHq0j/GFsdGg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
	<link rel="stylesheet" type="text/css" href="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/custom.css">
	<style>
		.content .tab-content li {
		    float: none;
		    width: 100%;
		    list-style: none;
		    margin-bottom: 10px;
		}
		h1 {
		    font-size: 45px;
		}
		body .is-layout-flex {
		    display: grid;
		}
		li.wp-social-link.wp-block-social-link {
		    color: #fff !important;
		}
		footer h2 {
		    font-size: 30px;
		    color: #fff;
		}
		.wpcf7-response-output {
		    color: #fff;
		}

		.wpcf7-spinner {
		    display: block;
		}
		.wpforms-container-full .wpforms-form input[type=text], .wpforms-container-full .wpforms-form input[type=email], .wpforms-field-container textarea, .wpforms-container-full .wpforms-form input[type=number] {
		    color: #333 !important;
		    border: none !important;
		    border-bottom: 1px solid #cccccc !important;
		    font-family: 'Montserrat', sans-serif !important;
		    padding-bottom: 5px !important;
		    margin-top: 0px !important;
		}
		label.wpforms-field-label {
		    color: #fff;
		}
		label.wpforms-field-label-inline {
		    color: #fff;
		}
		textarea#wpforms-22674-field_9 {
		    max-height: 110px;
		}
		ul#wpforms-22674-field_5 {
		    max-height: 105px;
		    overflow: auto;
		}
		div.wpforms-container-full {
		    margin: 0 !important;
		}
		.wpforms-container-full .wpforms-form .wpforms-submit-container {
		    display: block !important;
		    justify-content: flex-end !important;
		    text-align: center;
		}
		.banner_form #wpforms-submit-22674 {
		    width: auto;
		    padding: 10px 30px !important;
		    font-weight: 700 !important;
		    font-size: 20px !important;
		    color: #000;
		    background: #ffdb7a !important;
		}
		.banner_form #wpforms-submit-22674:hover {
		    background: #f1b002 !important;
		    color: #fff;
		}
		@media (max-width: 992px){
			h1 {
			    font-size: 30px;
			}
			   .mob-ban {
    background: linear-gradient(355deg, #545454c4, #6e6d6dc9),url('https://summit-flooring.com/wp-content/uploads/2025/04/llanding-bnar.webp') !important;
  }
			p.calltoaction {
			    font-size: 25px;
			    font-weight: 700;
			    line-height: 1.3;
			    text-align: center;
			}

		}
		.banner_text.text-center h1 {
			text-shadow: 0 0 4px #100000;
			color: #fff;
		}
		.testimonial-slider {
    display: flex;
    transition: transform 0.5s ease-in-out;
    width: unset;
  }

  .testimonial-slide {
    flex: 0 0 100%;
    box-sizing: border-box;
    padding: 20px;
  }

  .test_box {
    background: rgba(255, 255, 255, 0.1);
    padding: 20px;
    border-radius: 10px;
  }

  .slider-wrapper {
    width: 100%;
    overflow: hidden;
  }

  .testimonial-section .text-center p {
    color: #fff;
  }

  @media (max-width: 768px) {
    .testimonial-slide {
      padding: 10px;
    }
  }
	</style>

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-TCTPVFKZ');</script>
<!-- End Google Tag Manager -->

</head>
<body>
	<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TCTPVFKZ"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

	<header class="nav">
		<div class="container-fluid">
			<div class="row align-items-center">
				<div class="col-md-3">	
					<div class="logo">
						<img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/logo.webp" alt="Logo" title="Logo" width="150px">
					</div>				
				</div>
				<div class="col-md-9">
					<div class="phone_header text-end">
						<a href="tel:18774963566"><i class="fa fa-phone fa-rotate-90"></i> <span class="number">1 (877) 496-3566</span></a>
					</div>
				</div>
			</div>
		</div>
	</header>
	<section class="w-100 p-3 banner mob-ban" style="background: linear-gradient(269deg, #4c4747a8, #0f0f0f1a),url('https://summit-flooring.com/wp-content/uploads/2025/04/llanding-bnar.webp');">
		<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-7">
				<div class="banner_text text-center">
					<h1>Cork Flooring: Where Style Meets Sustainability. Discover & Request Samples Today</h1>
					<p></p>
					<!-- <div class="button_div">
						<a href="#" class="btn primary">Request Samples</a>
					</div> -->
				</div>
			</div>
			<div class="col-lg-5">
				<div class="banner_form">
					<div class="form_heading">Request Cork Flooring / Wall Cover Samples</div>
					<?php echo do_shortcode('[wpforms id="22674"]'); ?>
				</div>
			</div>
		</div>
		</div>
	</section>
	<section class="section_one">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-4">
					<div class="content_heading">
						<h2>Premium <br> <span class="orange">Cork Flooring</span></h2>
					</div>
				</div>
				<div class="col-lg-8">
					<div class="content_text">
						<p>At Summit International Flooring, we cater to your every flooring need with nationwide shipping. Whether you're embarking on a home renovation or a commercial design project, we specialize in providing exquisite cork and sustainable flooring solutions that combine style, durability, and an eco-friendly touch. Contact us today, and let our experts assist you in transforming your space with elegance and sustainability - your dream floor is just a click away!</p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="section_one pt-0">
		<div class="container">
			<div class="row">
				<div class="col-lg-6">
					<div class="img_box">
						<img src="https://summit-flooring.com/wp-content/uploads/2025/04/why-choose.jpg" alt="" title="" width="500px">
					</div>
				</div>
				<div class="col-lg-6">
					<div class="content">
						<ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
						  <li class="nav-item" role="presentation">
						    <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true"><b>Why Cork Flooring?</b></button>
						  </li>
						  <li class="nav-item" role="presentation">
						    <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false"><b>Why Choose us?</b></button>
						  </li>
						</ul>
						<div class="tab-content" id="pills-tabContent">
						    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
							  	<p>Cork flooring isn't just about aesthetics; it's a testament to responsible living. Cork is a renewable resource harvested from cork oak trees without harming them, making it one of the most sustainable flooring choices available. Its natural insulation properties ensure your rooms stay cozy while reducing energy costs, and it's incredibly durable, standing the test of time in high-traffic areas.</p>
								<!-- <ul>
									<li>Carpet</li>
									<li>Vinyl Flooring</li>
									<li>Turf Flooring</li>
									<li>Leather & Cork Flooring</li>
									<li>Rubber Flooring</li>
									<li>Wall Covering</li>
								</ul> -->
								<div class="button_div text-center">
									<a href="#" class="btn primary">Request Samples</a>
								</div>
							</div>
						  <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
						  		<!-- <p>If you want your design to speak for itself, you’ll need pieces that truly say something. We pride ourselves in having the widest range of unique design materials that truly make a statement.</p> -->
								<ul>
									<li><b>Variety:</b> Explore our diverse cork flooring options, from classic to contemporary, to match your unique style.</li>
									<li><b>Quality:</b> Our precision-crafted cork flooring guarantees long-lasting beauty and functionality.</li>
									<li><b>Eco-Friendly:</b> Opt for cork to support the planet. Our options are environmentally friendly and sustainable.</li>
									<li><b>Guidance:</b> Our experienced team supports you throughout your project.</li>
									<!-- <li>International Partnerships</li>
									<li>Honest Assessment</li> -->
								</ul>
								<div class="button_div text-center">
									<a href="#" class="btn primary">Request Samples</a>
								</div>
						  </div>
						</div>
					</div>
				</div>
			</div>
		</div>		
	</section>
	<section class="section_one pt-0">
		<div class="container">
			<div class="button_div text-center pb-3">
				<h2>Cork Flooring Collection</h2>
			</div>
			<div class="row">
				<div class="col-lg-4">
					<div class="img_box">
						<div id="carouselExampleIndicators33" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators33" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators33" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators33" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/cro1.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/cro2.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/cro3.jpg" class="d-block w-100" alt="...">
						    </div>
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators33" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators33" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte Ecorium</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="img_box">
						<div id="carouselExampleIndicators133" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators133" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators133" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators133" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/3.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/nat1.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/nat2.jpg" class="d-block w-100" alt="...">
						    </div>
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators133" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators133" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte Naturals</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>

					</div>
				</div>
				<div class="col-lg-4">
					<div class="img_box">
						<div id="carouselExampleIndicators144" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators144" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators144" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators144" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/kenko1.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/ken2.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/ken3.jpg" class="d-block w-100" alt="...">
						    </div>
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators144" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators144" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte Kenko</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>

					</div>
				</div>
			</div>
			<div class="row pt-5">
				<div class="col-lg-3">
					<div class="img_box">
						<div id="carouselExampleIndicators244" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators244" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators244" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators244" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/4.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/5.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/6.jpg" class="d-block w-100" alt="...">
						    </div>
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators244" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators244" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte Recolour</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>

					</div>
				</div>
				<div class="col-lg-3">
					<div class="img_box">
						<div id="carouselExampleIndicators344" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators344" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators344" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators344" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/7.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/8.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/tradi3.jpg" class="d-block w-100" alt="...">
						    </div>
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators344" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators344" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte Tradition</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>

					</div>
				</div>
				<div class="col-lg-3">
					<div class="img_box">
						<div id="carouselExampleIndicators444" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators444" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators444" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators444" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/9.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/10.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="https://summit-flooring.com/wp-content/uploads/2025/04/vitadecor.jpg" class="d-block w-100" alt="...">
						    </div>
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators444" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators444" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte Vita Decor</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>

					</div>
				</div>
				<div class="col-lg-3">
					<div class="img_box">
						<div id="carouselExampleIndicators455" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators455" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators455" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators455" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/clasic1.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/clasic2.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/class3.jpg" class="d-block w-100" alt="...">
						    </div>
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators455" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators455" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte Vita Classic</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>

					</div>
				</div>
			</div>
		</div>		
	</section>
	<section class="section_one pt-0">
		<div class="container">
			<div class="button_div text-center pb-3">
				<h2>Wall Panels Collection</h2>
			</div>
			<div class="row">
				<div class="col-lg-8">
					<div class="img_box">
						<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/3d1.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/3d2.jpg" class="d-block w-100" alt="...">
						    </div>
						    <!-- <div class="carousel-item">
						      <img src="images/4.jpg" class="d-block w-100" alt="...">
						    </div> -->
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte 3DForms</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="img_box">
						<div id="carouselExampleIndicators1" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators1" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators1" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators1" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/cari1.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/carico1.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/carico2.jpg" class="d-block w-100" alt="...">
						    </div>
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators1" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators1" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte  Carioca</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>

					</div>
				</div>
			</div>
			<div class="row pt-5">
				<div class="col-lg-4">
					<div class="img_box">
						<div id="carouselExampleIndicators2" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators2" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators2" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators2" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/deco1.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/deco2.jpg" class="d-block w-100" alt="...">
						    </div>
						    <!-- <div class="carousel-item">
						      <img src="images/6.jpg" class="d-block w-100" alt="...">
						    </div> -->
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators2" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators2" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte Decodalle</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>

					</div>
				</div>
				<div class="col-lg-4">
					<div class="img_box">
						<div id="carouselExampleIndicators3" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators3" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators3" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators3" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/grov1.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/gro2.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/gro3.jpg" class="d-block w-100" alt="...">
						    </div>
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators3" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators3" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte Groovy</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>

					</div>
				</div>
				<div class="col-lg-4">
					<div class="img_box">
						<div id="carouselExampleIndicators4" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators4" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators4" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators4" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/mat1.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/mat2.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/mat2.jpg" class="d-block w-100" alt="...">
						    </div>
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators4" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators4" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte Mat</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>

					</div>
				</div>
			</div>
		</div>		
	</section>
	<section class="section_one pt-0">
		<div class="container">
			<div class="row">
				<div class="col-lg-8">
					<div class="img_box">
						<div id="carouselExampleIndicators22" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators22" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators22" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators22" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/modul1.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/modul2.jpg" class="d-block w-100" alt="...">
						    </div>
						    <!-- <div class="carousel-item">
						      <img src="images/4.jpg" class="d-block w-100" alt="...">
						    </div> -->
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators22" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators22" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte Modular</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="img_box">
						<div id="carouselExampleIndicators122" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators122" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators122" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators122" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/rust1.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/rust2.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/rust3.jpg" class="d-block w-100" alt="...">
						    </div>
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators122" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators122" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte RustiCork</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>

					</div>
				</div>
			</div>
			<div class="row pt-5">
				<div class="col-lg-4">
					<div class="img_box">
						<div id="carouselExampleIndicators222" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators222" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators222" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators222" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/story1.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/story2.jpg" class="d-block w-100" alt="...">
						    </div>
						   <!--  <div class="carousel-item">
						      <img src="images/6.jpg" class="d-block w-100" alt="...">
						    </div> -->
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators222" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators222" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte Storywall</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>

					</div>
				</div>
				<div class="col-lg-4">
					<div class="img_box">
						<div id="carouselExampleIndicators322" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators322" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators322" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators322" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/tata1.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/tata2.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/tata3.jpg" class="d-block w-100" alt="...">
						    </div>
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators322" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators322" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte Tatami</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>

					</div>
				</div>
				<div class="col-lg-4">
					<div class="img_box">
						<div id="carouselExampleIndicators422" class="carousel slide" data-bs-ride="carousel">
						  <div class="carousel-indicators">
						    <button type="button" data-bs-target="#carouselExampleIndicators422" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators422" data-bs-slide-to="1" aria-label="Slide 2"></button>
						    <button type="button" data-bs-target="#carouselExampleIndicators422" data-bs-slide-to="2" aria-label="Slide 3"></button>
						  </div>
						  <div class="carousel-inner">
						    <div class="carousel-item active">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/wabi1.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/wabi2.jpg" class="d-block w-100" alt="...">
						    </div>
						    <div class="carousel-item">
						      <img src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/wabi03.jpg" class="d-block w-100" alt="...">
						    </div>
						  </div>
						  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators422" data-bs-slide="prev">
						    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Previous</span>
						  </button>
						  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators422" data-bs-slide="next">
						    <span class="carousel-control-next-icon" aria-hidden="true"></span>
						    <span class="visually-hidden">Next</span>
						  </button>
						</div>
						<div class="img_title">
							<h3>Granorte Wabi</h3>
						</div>
						<div class="button_div text-center">
							<a href="#" class="btn primary">Request Samples</a>
						</div>

					</div>
				</div>
			</div>
		</div>		
	</section>
	
<section class="section_one" style="background: linear-gradient(355deg, #000000d1, #0000002b), url(<?php echo get_stylesheet_directory_uri(); ?>/landingpage/images/testback.jpg);background-size: cover;">
		<div class="container">
			<div class="heading_title text-center">
				<h2 style="color:#fff;">Testimonial</h2>
			</div>
			<div class="slider-wrapper">
      <div class="testimonial-slider" id="testimonialSlider">
				<div class="item1 testimonial-slide">
					<div class="test_box text-center">
						<!-- <h3>Testimonials</h3> -->
						<p>I used their carpet installation service for the first time and and I'm really impressed how great job they did. They were fast, courteous and professional and what is most important the price was very fair. Excellent work. I highly recommend using Summit International Flooring.</p>
						<p>Maria Kirk</p>
					</div>
				</div>
				<div class="item1 testimonial-slide">
					<div class="test_box text-center">
						<!-- <h3>Testimonials</h3> -->
						<p>As an architect, I'm always on the lookout for distinctive flooring solutions for my projects. Summit International Flooring offers an outstanding range of Cork flooring that never fails to impress my clients. Their commitment to quality and innovation truly sets them apart.</p>
						<p>Stephanie Schroeder</p>
					</div>
				</div>
				<!-- <div class="item">
	                <div class="test_box text-center">
	            		<h3>Testimonials</h3>
	            		<p>Summit is one of our go-to vendors for one of a kind materials and boutique service. Everyone is always so friendly and helpful with any needs from samples to material information.  They have helped us on several occasions specify the correct Durawood product for locations throughout our larger projects.</p>
	            		<p>John R</p>
	            	</div>
	            </div> -->
				<div class="item1 testimonial-slide">
					<div class="test_box text-center">
						<!-- <h3>Testimonials</h3> -->
						<p>Steve sold me on some rubber tiles for the gym and turf for my rooftop. You would be hard pressed to find a nicer guy who actually cares about the job you need done. He took care of an issue we had right away, and has stayed in touch to make sure things are still going well.</p>
						<p>Treebee</p>
					</div>
				</div>
			</div>
		</div>
	</div>
	</section>
	<section class="section_one">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-8">
					<div class="content">
						<p class="calltoaction">Looking for something specific? With our extensive range of flooring options, Summit International Flooring is here to assist you. Contact us today!</p>
					</div>
				</div>
				<div class="col-lg-4">
					<div class="button_div text-center">
						<a href="#" class="btn primary">Request Samples</a>
					</div>
				</div>
			</div>
		</div>
	</section>
	<footer id="main-footer">
		<div class="container">
			<div class="row">
				<div class="col-lg-3">
					<div class="img_box">
						<img decoding="async" loading="lazy" src="https://summit-flooring.com/wp-content/uploads/2023/04/SIF_UniqueLuxury_white.webp" alt="Summit International Flooring - Logo White" class="wp-image-20061">
					</div>
					
				</div>
				<div class="col-lg-3">
					<div class="socilicon">
						<ul class="wp-block-social-links has-visible-labels has-icon-color is-style-logos-only is-layout-flex wp-block-social-links-is-layout-flex">
							<li style="color: #fcd21d; " class="wp-social-link wp-social-link-instagram  wp-block-social-link"><a rel=" noopener nofollow" target="_blank" href="https://www.instagram.com/summitinternationalflooring/" class="wp-block-social-link-anchor">
									<svg width="24" height="24" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
										<path d="M12,4.622c2.403,0,2.688,0.009,3.637,0.052c0.877,0.04,1.354,0.187,1.671,0.31c0.42,0.163,0.72,0.358,1.035,0.673 c0.315,0.315,0.51,0.615,0.673,1.035c0.123,0.317,0.27,0.794,0.31,1.671c0.043,0.949,0.052,1.234,0.052,3.637 s-0.009,2.688-0.052,3.637c-0.04,0.877-0.187,1.354-0.31,1.671c-0.163,0.42-0.358,0.72-0.673,1.035 c-0.315,0.315-0.615,0.51-1.035,0.673c-0.317,0.123-0.794,0.27-1.671,0.31c-0.949,0.043-1.233,0.052-3.637,0.052 s-2.688-0.009-3.637-0.052c-0.877-0.04-1.354-0.187-1.671-0.31c-0.42-0.163-0.72-0.358-1.035-0.673 c-0.315-0.315-0.51-0.615-0.673-1.035c-0.123-0.317-0.27-0.794-0.31-1.671C4.631,14.688,4.622,14.403,4.622,12 s0.009-2.688,0.052-3.637c0.04-0.877,0.187-1.354,0.31-1.671c0.163-0.42,0.358-0.72,0.673-1.035 c0.315-0.315,0.615-0.51,1.035-0.673c0.317-0.123,0.794-0.27,1.671-0.31C9.312,4.631,9.597,4.622,12,4.622 M12,3 C9.556,3,9.249,3.01,8.289,3.054C7.331,3.098,6.677,3.25,6.105,3.472C5.513,3.702,5.011,4.01,4.511,4.511 c-0.5,0.5-0.808,1.002-1.038,1.594C3.25,6.677,3.098,7.331,3.054,8.289C3.01,9.249,3,9.556,3,12c0,2.444,0.01,2.751,0.054,3.711 c0.044,0.958,0.196,1.612,0.418,2.185c0.23,0.592,0.538,1.094,1.038,1.594c0.5,0.5,1.002,0.808,1.594,1.038 c0.572,0.222,1.227,0.375,2.185,0.418C9.249,20.99,9.556,21,12,21s2.751-0.01,3.711-0.054c0.958-0.044,1.612-0.196,2.185-0.418 c0.592-0.23,1.094-0.538,1.594-1.038c0.5-0.5,0.808-1.002,1.038-1.594c0.222-0.572,0.375-1.227,0.418-2.185 C20.99,14.751,21,14.444,21,12s-0.01-2.751-0.054-3.711c-0.044-0.958-0.196-1.612-0.418-2.185c-0.23-0.592-0.538-1.094-1.038-1.594 c-0.5-0.5-1.002-0.808-1.594-1.038c-0.572-0.222-1.227-0.375-2.185-0.418C14.751,3.01,14.444,3,12,3L12,3z M12,7.378 c-2.552,0-4.622,2.069-4.622,4.622S9.448,16.622,12,16.622s4.622-2.069,4.622-4.622S14.552,7.378,12,7.378z M12,15 c-1.657,0-3-1.343-3-3s1.343-3,3-3s3,1.343,3,3S13.657,15,12,15z M16.804,6.116c-0.596,0-1.08,0.484-1.08,1.08 s0.484,1.08,1.08,1.08c0.596,0,1.08-0.484,1.08-1.08S17.401,6.116,16.804,6.116z"></path>
									</svg>
									<span class="wp-block-social-link-label">Instagram</span>
								</a>
							</li>

							<li style="color: #fcd21d; " class="wp-social-link wp-social-link-linkedin  wp-block-social-link"><a rel=" noopener nofollow" target="_blank" href="https://www.linkedin.com/company/summit-international-flooring/" class="wp-block-social-link-anchor">
									<svg width="24" height="24" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><path d="M19.7,3H4.3C3.582,3,3,3.582,3,4.3v15.4C3,20.418,3.582,21,4.3,21h15.4c0.718,0,1.3-0.582,1.3-1.3V4.3 C21,3.582,20.418,3,19.7,3z M8.339,18.338H5.667v-8.59h2.672V18.338z M7.004,8.574c-0.857,0-1.549-0.694-1.549-1.548 c0-0.855,0.691-1.548,1.549-1.548c0.854,0,1.547,0.694,1.547,1.548C8.551,7.881,7.858,8.574,7.004,8.574z M18.339,18.338h-2.669 v-4.177c0-0.996-0.017-2.278-1.387-2.278c-1.389,0-1.601,1.086-1.601,2.206v4.249h-2.667v-8.59h2.559v1.174h0.037 c0.356-0.675,1.227-1.387,2.526-1.387c2.703,0,3.203,1.779,3.203,4.092V18.338z"></path></svg>
									<span class="wp-block-social-link-label">LinkedIn</span>
								</a>
							</li>

							<li style="color: #fcd21d; " class="wp-social-link wp-social-link-facebook  wp-block-social-link"><a rel=" noopener nofollow" target="_blank" href="https://www.facebook.com/summitinternationalflooring" class="wp-block-social-link-anchor">
								<svg width="24" height="24" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><path d="M12 2C6.5 2 2 6.5 2 12c0 5 3.7 9.1 8.4 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.3v7C18.3 21.1 22 17 22 12c0-5.5-4.5-10-10-10z"></path></svg><span class="wp-block-social-link-label">Facebook</span></a>
							</li>

							<li style="color: #fcd21d; " class="wp-social-link wp-social-link-pinterest  wp-block-social-link"><a rel=" noopener nofollow" target="_blank" href="https://www.pinterest.com/summitinternationalflooring" class="wp-block-social-link-anchor">
								<svg width="24" height="24" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><path d="M12.289,2C6.617,2,3.606,5.648,3.606,9.622c0,1.846,1.025,4.146,2.666,4.878c0.25,0.111,0.381,0.063,0.439-0.169 c0.044-0.175,0.267-1.029,0.365-1.428c0.032-0.128,0.017-0.237-0.091-0.362C6.445,11.911,6.01,10.75,6.01,9.668 c0-2.777,2.194-5.464,5.933-5.464c3.23,0,5.49,2.108,5.49,5.122c0,3.407-1.794,5.768-4.13,5.768c-1.291,0-2.257-1.021-1.948-2.277 c0.372-1.495,1.089-3.112,1.089-4.191c0-0.967-0.542-1.775-1.663-1.775c-1.319,0-2.379,1.309-2.379,3.059 c0,1.115,0.394,1.869,0.394,1.869s-1.302,5.279-1.54,6.261c-0.405,1.666,0.053,4.368,0.094,4.604 c0.021,0.126,0.167,0.169,0.25,0.063c0.129-0.165,1.699-2.419,2.142-4.051c0.158-0.59,0.817-2.995,0.817-2.995 c0.43,0.784,1.681,1.446,3.013,1.446c3.963,0,6.822-3.494,6.822-7.833C20.394,5.112,16.849,2,12.289,2"></path></svg><span class="wp-block-social-link-label">Pinterest</span></a>
							</li>

							<li style="color: #fcd21d; " class="wp-social-link wp-social-link-twitter  wp-block-social-link"><a rel=" noopener nofollow" target="_blank" href="https://twitter.com/Summit_Flooring" class="wp-block-social-link-anchor">
								<svg width="24" height="24" viewBox="0 0 24 24" version="1.1" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false"><path d="M22.23,5.924c-0.736,0.326-1.527,0.547-2.357,0.646c0.847-0.508,1.498-1.312,1.804-2.27 c-0.793,0.47-1.671,0.812-2.606,0.996C18.324,4.498,17.257,4,16.077,4c-2.266,0-4.103,1.837-4.103,4.103 c0,0.322,0.036,0.635,0.106,0.935C8.67,8.867,5.647,7.234,3.623,4.751C3.27,5.357,3.067,6.062,3.067,6.814 c0,1.424,0.724,2.679,1.825,3.415c-0.673-0.021-1.305-0.206-1.859-0.513c0,0.017,0,0.034,0,0.052c0,1.988,1.414,3.647,3.292,4.023 c-0.344,0.094-0.707,0.144-1.081,0.144c-0.264,0-0.521-0.026-0.772-0.074c0.522,1.63,2.038,2.816,3.833,2.85 c-1.404,1.1-3.174,1.756-5.096,1.756c-0.331,0-0.658-0.019-0.979-0.057c1.816,1.164,3.973,1.843,6.29,1.843 c7.547,0,11.675-6.252,11.675-11.675c0-0.178-0.004-0.355-0.012-0.531C20.985,7.47,21.68,6.747,22.23,5.924z"></path></svg><span class="wp-block-social-link-label">Twitter</span></a>
							</li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3">
					<div class="ratig">
						<figure class="wp-block-image size-full is-resized">
							<img decoding="async" loading="lazy" src="https://summit-flooring.com/wp-content/uploads/2023/01/International_trade_council.webp" alt="" class="wp-image-16203" width="207" height="81">
						</figure>
						<figure class="wp-block-image size-full is-resized">
							<img decoding="async" loading="lazy" src="https://summit-flooring.com/wp-content/uploads/2023/01/accredited_Business.webp" alt="" class="wp-image-16197" width="226" height="110">
						</figure>
					</div>
				</div>
				<div class="col-lg-3">
					<div class="wp-block-group is-layout-flow wp-block-group-is-layout-flow">
						<h2 class="wp-block-heading">Corporate Headquarters</h2>
						<hr class="wp-block-separator has-alpha-channel-opacity">
						<p><strong>Summit International Flooring</strong><br>One Apollo Drive<br>Whippany, NJ 07981<br></p>
						<p><strong>Phone:</strong>&nbsp;<a href="tel:1-973-301-0800">(973) 301-0800</a><br><strong>Toll-Free:</strong> <a href="tel:1-877-496-3566">1-877-496-3566</a><br><strong>Fax:</strong> (973) 301-0802</p>
					</div>
				</div>
			</div>
		</footer>
		<?php wp_footer(); ?>
		<script src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/assets/vendors/jquery.min.js"></script>
    <script src="<?php echo get_stylesheet_directory_uri(); ?>/landingpage/assets/owlcarousel/owl.carousel.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script>
  const slider = document.getElementById('testimonialSlider');
  let currentIndex = 0;
  const totalSlides = slider.children.length;

  function showSlide(index) {
    slider.style.transform = `translateX(-${index * 100}%)`;
  }

  function nextSlide() {
    currentIndex = (currentIndex + 1) % totalSlides;
    showSlide(currentIndex);
  }

  setInterval(nextSlide, 4000); // Change slide every 4 seconds
</script>
          <script type="text/javascript"> _linkedin_partner_id = "7446628"; window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || []; window._linkedin_data_partner_ids.push(_linkedin_partner_id); </script><script type="text/javascript"> (function(l) { if (!l){window.lintrk = function(a,b){window.lintrk.q.push([a,b])}; window.lintrk.q=[]} var s = document.getElementsByTagName("script")[0]; var b = document.createElement("script"); b.type = "text/javascript";b.async = true; b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js"; s.parentNode.insertBefore(b, s);})(window.lintrk); </script> <noscript> <img height="1" width="1" style="display:none;" alt="" src="https://px.ads.linkedin.com/collect/?pid=7446628&fmt=gif" /> </noscript>
</body>
</html>