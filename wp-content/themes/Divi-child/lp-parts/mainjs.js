// ========== COLLECTIONS CAROUSEL ==========
(function() {
  const collections = [
    { title: "Ardesia Stone", images: ["collection-ardesia-stone.jpg","collection-ardesia-stone-2.jpg","collection-ardesia-stone-3.jpg"], desc: "Elegant stone-textured rubber with natural slate appeal." },
    { title: "Earth", images: ["collection-earth.jpg","collection-earth-2.jpg","collection-earth-3.jpg"], desc: "Warm earth tones for organic, grounded spaces." },
    { title: "Fanfare", images: ["collection-fanfare.jpg","collection-fanfare-2.jpg","collection-fanfare-3.jpg"], desc: "Vibrant confetti-speckled surface full of energy." },
    { title: "Fireworks", images: ["collection-fireworks.jpg","collection-fireworks-2.jpg","collection-fireworks-3.jpg"], desc: "Bold colorful flecks on a dark, dramatic base." },
    { title: "Galaxy", images: ["collection-galaxy.jpg","collection-galaxy-2.jpg","collection-galaxy-3.jpg"], desc: "Deep dark surface with subtle cosmic sparkle." },
    { title: "Kaleidoscope", images: ["collection-kaleidoscope.jpg","collection-kaleidoscope-2.jpg","collection-kaleidoscope-3.jpg"], desc: "Geometric multi-color patterns for playful environments." },
    { title: "Kidz Kollection", images: ["collection-kidz.jpg","collection-kidz-2.jpg","collection-kidz-3.jpg"], desc: "Fun, bright designs perfect for children's spaces." },
    { title: "Marathon", images: ["collection-marathon.jpg","collection-marathon-2.jpg","collection-marathon-3.jpg"], desc: "Durable commercial-grade surface built to last." },
    { title: "Muscle", images: ["collection-muscle.jpg","collection-muscle-2.jpg","collection-muscle-3.jpg"], desc: "Heavy-duty black rubber for intense training zones." },
    { title: "Olympic Series", images: ["collection-olympic.jpg","collection-olympic-2.jpg","collection-olympic-3.jpg"], desc: "Premium sport-grade flooring for athletic facilities." },
    { title: "Opulence", images: ["collection-opulence.jpg","collection-opulence-2.jpg","collection-opulence-3.jpg"], desc: "Luxurious dark finish for upscale commercial spaces." },
    { title: "Prism", images: ["collection-prism.jpg","collection-prism-2.jpg","collection-prism-3.jpg"], desc: "Rainbow-inspired sparkle for creative environments." },
  ];
  const grid = document.getElementById('collectionsGrid');
  collections.forEach(function(col) {
    const card = document.createElement('div');
    card.className = 'bg-white border border-cream-dark rounded-lg overflow-hidden hover:shadow-lg transition-all hover:-translate-y-1';
    const slides = col.images.map(function(img, i) {
      return '<div class="carousel-slide"><div class="aspect-square"><img src="assets/' + img + '" alt="' + col.title + ' rubber flooring - view ' + (i+1) + '" class="w-full h-full object-cover" loading="lazy" /></div></div>';
    }).join('');
    card.innerHTML =
      '<div class="collection-carousel rounded-t-lg">' +
        '<div class="carousel-track">' + slides + '</div>' +
        '<button class="carousel-btn prev" aria-label="Previous image">‹</button>' +
        '<button class="carousel-btn next" aria-label="Next image">›</button>' +
      '</div>' +
      '<div class="p-4 md:p-5">' +
        '<h3 class="font-heading text-base md:text-lg font-bold mb-1">' + col.title + '</h3>' +
        '<p class="text-xs md:text-sm text-navy/60 mb-3">' + col.desc + '</p>' +
        '<a href="#contact" class="inline-flex items-center gap-1 text-xs font-semibold text-gold hover:gap-2 transition-all">Request Samples →</a>' +
      '</div>';
    var current = 0;
    var track = card.querySelector('.carousel-track');
    var total = col.images.length;
    card.querySelector('.carousel-btn.prev').addEventListener('click', function(e) {
      e.preventDefault();
      current = (current - 1 + total) % total;
      track.style.transform = 'translateX(-' + (current * 100) + '%)';
    });
    card.querySelector('.carousel-btn.next').addEventListener('click', function(e) {
      e.preventDefault();
      current = (current + 1) % total;
      track.style.transform = 'translateX(-' + (current * 100) + '%)';
    });
    grid.appendChild(card);
  });
})();

// ========== FAQ TOGGLE ==========
function toggleFaq(btn) {
  const answer = btn.nextElementSibling;
  const chevron = btn.querySelector('.faq-chevron');
  const isOpen = answer.classList.contains('open');
  document.querySelectorAll('.faq-answer').forEach(a => a.classList.remove('open'));
  document.querySelectorAll('.faq-chevron').forEach(c => c.classList.remove('open'));
  if (!isOpen) {
    answer.classList.add('open');
    chevron.classList.add('open');
  }
}

// ========== FORM SUBMIT ==========
document.getElementById('contactForm').addEventListener('submit', function(e) {
  e.preventDefault();
  this.innerHTML = '<div class="py-16 text-center"><div class="w-20 h-20 bg-gold/20 rounded-full flex items-center justify-center mx-auto mb-5"><span class="text-gold text-3xl">✓</span></div><h3 class="font-heading text-2xl font-bold mb-2">Thank You!</h3><p class="text-navy/60">We\'ve received your request and will contact you within 24 hours.</p></div>';
});
jQuery(document).ready(function($){

  $('.slick-logo').each(function(index){

    $(this).slick({
      slidesToShow: 5,
      slidesToScroll: 1,
      autoplay: true,
      autoplaySpeed: 0,
      speed: 3000,
      cssEase: 'linear',
      infinite: true,
      arrows: false,
      dots: false,
      pauseOnHover: false,
      variableWidth: false,

      responsive: [
        { breakpoint: 1024, settings: { slidesToShow: 4 }},
        { breakpoint: 768, settings: { slidesToShow: 3 }},
        { breakpoint: 480, settings: { slidesToShow: 2 }}
      ]
    });

    // Alternate direction for rows
    if(index % 2 == 1){
      $(this).slick('slickSetOption','rtl', true, true);
    }

  });

});