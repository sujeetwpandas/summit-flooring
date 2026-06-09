<?php
/**
 * Template Name: Landing Premium-Flooring
 */
 ?>

<?php get_header()?>

<meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex">
  <title>Summit International Flooring — Premium Rubber Flooring for Commercial Spaces</title>
  <meta name="description" content="Trusted by gyms, hospitals, and schools nationwide. Professional rubber flooring installation backed by warranty and 15+ years of experience." />
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            heading: ['Playfair Display', 'Georgia', 'serif'],
            body: ['Open Sans', '-apple-system', 'sans-serif'],
          },
          colors: {
            navy: { DEFAULT: '#1e2351', light: '#2d3468' },
            gold: { DEFAULT: '#d4a935', light: '#dbb94d' },
            cream: { DEFAULT: '#f5f0e8', dark: '#ece5d9' },
            summit: { dark: '#141736' },
          },
        },
      },
    }
  </script>
  
  <link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/lp-parts/main.css?ver=<?php echo rand(9999, 999999); ?>" />
  <style>
  html, body {
  overflow-x: hidden;
  overflow-y: auto;
}

section {
  min-height: 100vh;
  height: auto;
}
  #top-header, #main-header, #main-footer{
    display: none !important;
  }
  .dsp-none{
    display: none !important;
  }
  
.et_pb_slider_with_text_overlay .et_pb_text_overlay_wrapper {
    padding: 22px !important;
}

#wpforms-29316-field_35, #wpforms-29316-field_8, #wpforms-29316-field_6, #wpforms-29316-field_14, #wpforms-29316-field_39, #wpforms-29316-field_40{
    margin-top:0px !important;
    padding-bottom: 12px !important;
    border-bottom: none !important;
    height: 45px;
}  

#wpforms-29316-field_36-container, #wpforms-29316-field_37-container, #wpforms-29316-field_38-container{
    margin-bottom: 0px !important;
   }
   
div.wpforms-container-full .wpforms-field.wpforms-field-select-style-modern .choices .choices__inner .choices__list--multiple:empty + .choices__input{
    padding: 14px 10px !important;
}  

div.wpforms-container-full .wpforms-form .wpforms-field .wpforms-field-row:last-of-type{
    border-radius: 8px;
} 

  /* Form wrapper */
.estimate-form {
    background: #f2f2f2 !important;
    padding: 40px !important;
    border-radius: 10px !important;
}

div.wpforms-container .wpforms-form .choices__inner{
    border: none !important;
    background-color: transparent !important;
}

.choices.wpforms-field-row.wpforms-field-large {
  background-color: #f5f0e8;
}

/* Inputs */
.estimate-form input,
.estimate-form select,
.estimate-form textarea {
    background: #f5f0e8 !important;
    border: 1px solid #eee7dc !important;
    border-radius: 6px !important;
    padding: 14px 16px !important;
    font-size: 0.875rem !important;
    line-height: 1.25rem !important;
    color: inherit !important;
    margin-top: 0px !important;
    font-family: inherit !important;
    font-weight: 400 !important;
    border-bottom: none !important;
}

/* Placeholder */
.estimate-form input::placeholder,
.estimate-form textarea::placeholder {
    color: #7d8ca1 !important;
}

/* Dropdown arrow spacing */
.estimate-form select {
    appearance: none !important;
}

/* Textarea */
.estimate-form textarea {
    min-height: 120px !important;
}

/* Button */
.estimate-form .wpforms-submit {
    background: #d4a935 !important;
    color: #0a2c73 !important;
    font-weight: 600 !important;
    font-size: 16px !important;
    padding: 16px !important;
    width: 100% !important;
    border-radius: 2px !important;
    border: none !important;
}

#wpforms-submit-29316{
   background: #d4a935 !important; 
   border-radius: 2px !important;
   border: none !important;
   font-size: 16px !important;
   padding-bottom: 16px !important;
   padding-top: 16px !important;
}

/* Button hover */
.estimate-form .wpforms-submit:hover {
    background: #b88f25 !important;
}

.estimate-form {
    background: #fff !important;
    padding: 35px !important;
    border-radius: 10px !important;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08) !important;
}

.et_pb_slider_with_text_overlay .et_pb_text_overlay_wrapper {
    padding-left: 10px !important;
}

.et_pb_slide_image img{
    height: 360px !important;
}

.et_pb_slide {
  padding: 0 0% !important;
  }

.et_pb_bg_layout_dark .et_pb_slide_description {
  text-shadow: none !important;
}

.et-pb-arrow-next, .et-pb-arrow-prev {
    position: absolute;
  top: 50%;
  transform: translateY(-50%);
  width: 28px;
  height: 28px;
  background: rgba(255,255,255,0.8);
  backdrop-filter: blur(4px);
  border-radius: 50%;
  border: none;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.2s;
  font-size: 14px;
  color: #1e2351;
  margin-right: 10px;
  margin-left: 10px;
}

.et_pb_slide_description{
    padding-bottom:10px !important;
} 

.et_pb_text_overlay_wrapper {
    margin-top: 156px !important;
}
.et_pb_slides .et_pb_slider_container_inner {  
  vertical-align: inherit !important;
}

.et_pb_slide_image{
    height: 200px;
}

.et_pb_slide_image img{
  width: 100%;
}

.wpforms-form .wpforms-field-container .wpforms-field.wpforms-field-content {
  padding-top: 0px !important; 
 }
 
.hr-back::before{
  content: "";
position: absolute;
top: 35px;
left: 0;
width: 100%;
height: 2px;
background: #cfcfcf;
z-index: -1;  
}  

@media (min-width: 981px) {
  .et_pb_gutters3 .et_pb_column, {
    margin-right: 2% !important;
  }
  .et_pb_column_1_4 .et_pb_slide_image {
    margin: 0% 0 0 !important;
  }   
 } 
 
 @media and (min-width: 786px) {  
    .hr-back::before{
        content: "";
        display: none !important;
        background: #ece5d9 !important;
        height: 0px;
        position: absolute;
        top: 35px;
        left: 0;
        width: 100%;
        z-index: -1; 
    } 
 } 
  
  @media and (max-width:768px){
    .dsp-no-mob{
        display: none !important;
    }      
  }
  
    @media and (max-width:767px){    
    .et_pb_slide_image{
        display: block !important;
        margin-top: 0% !important;
    }
  }


  .headertwo-top,
  #top{
    background: #000 !important;
  }

@media (max-width: 479px) {
    .et_pb_row .et_pb_column.et_pb_column_1_4.et-last-child, .et_pb_row .et_pb_column.et_pb_column_1_4:last-child, .et_pb_row .et_pb_column.et_pb_column_1_5.et-last-child, .et_pb_row .et_pb_column.et_pb_column_1_5:last-child, .et_pb_row .et_pb_column.et_pb_column_1_6.et-last-child, .et_pb_row .et_pb_column.et_pb_column_1_6:last-child {
        margin-bottom: 0;
        top: 50px;
    }
    .et_builder_inner_content {
        position: relative;
        z-index: 1;
        top: -20px !important;
    }
    .container-s {
      max-width: 1280px;
      margin: 0 auto;
      padding-left: 1.25rem;
      padding-right: 1.25rem;
      padding-top: 5em;
      padding-bottom: 5em;
  }
  .et_pb_row_0.et_pb_row {
    
    padding-bottom: 75px !important;
  }
}




.et_pb_slider .et_pb_slide_description {
    animation: none !important;
    transition: none !important;
}

.et_pb_slider .et_pb_slide_title,
.et_pb_slider .et_pb_slide_content,
.et_pb_slider .et_pb_button_wrapper {
    animation: none !important;
    transition: none !important;
    transform: none !important;
    opacity: 1 !important;
}

.et-pb-arrow-next, .et-pb-arrow-prev{
  top: 45% !important;
}

@media (max-width: 767px) {
div.et_pb_section.et_pb_section_0 {
    background-size: cover !important;
    background-position: center center !important;
}
}
  </style>
</head>


   <!-- ========== HEADER ========== -->
  <header id="top" class="headertwo-top fixed top-0 left-0 right-0 z-50 bg-navy/95 backdrop-blur-md shadow-lg">
    <div class="container-s flex items-center justify-between h-16 md:h-[72px]">
      <div class="flex items-center gap-3">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/summit-logo.webp" alt="Summit International Flooring" class="h-10 w-auto" />
          <div class="text-left">
          <p class="font-heading text-lg font-bold text-white tracking-wide" style="padding-bottom: 0em;">SUMMIT INTERNATIONAL FLOORING</p>
          <p class="text-sm text-white/60">Premium Rubber Flooring Solutions</p>
          </div> 
        </div>
      <div class="flex items-center gap-3">
        <a href="tel:18774963566" class="hidden sm:inline-flex items-center gap-1.5 text-sm text-white/80 hover:text-gold transition-colors">
          📞 1 (877) 496-3566
        </a>
        <a href="#lp-form" class="inline-flex items-center px-5 py-2.5 bg-gold text-navy font-semibold text-sm rounded shadow hover:brightness-110 transition-all">
          Request Samples
        </a>
      </div>
    </div>
  </header>
  
  <?php the_content()?>

  <!-- ========== FOOTER ========== -->
  <footer class="bg-navy py-10 pb-20 md:pb-10">
    <div class="container-s">
      <div class="flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <img src="<?php echo get_stylesheet_directory_uri(); ?>/assets/summit-logo.webp" alt="Summit International Flooring" class="h-10 w-auto" />
          <div class="text-left">
          <p class="font-heading text-lg font-bold text-white tracking-wide" style="padding-bottom: 0em;">SUMMIT INTERNATIONAL FLOORING</p>
          <p class="text-sm text-white/60">Premium Rubber Flooring Solutions</p>
          </div>
        </div>
        <p class="text-sm text-white/50">© 2026 Summit International Flooring. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <!-- ========== STICKY MOBILE CTA ========== -->
  <div class="mobile-cta fixed bottom-0 left-0 right-0 z-50 bg-navy border-t border-white/10 px-4 py-3 md:hidden">
    <a href="tel:18774963566" class="flex items-center justify-center gap-2 w-full py-3 bg-gold text-navy font-bold rounded shadow">
      📞 Call Now — 1 (877) 496-3566
    </a>
  </div>

  
  
<?php get_footer()?>
