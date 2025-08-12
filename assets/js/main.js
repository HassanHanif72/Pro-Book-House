// client Slick Slider

$('.client-slider').slick({
  dots: false,
  infinite: true,
  autoplay: true,
  arrows: false,
  autoplaySpeed: 0,
  speed: 7000,
  cssEase: 'linear',
  slidesToShow: 5,
  slidesToScroll: 1,
  responsive: [
    {
      breakpoint: 1024,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
        infinite: true,
        dots: false,
        arrows: false
      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false
      }
    }

  ]
});

// top book slider
$('.top-book-slider').slick({
  centerMode: true,
  dots: false,
  arrows: false,
  centerPadding: '150px',
  autoplay: true,
  slidesToShow: 5,
  slidesToScroll: 1,
  prevArrow: $(".slick-left"),
  nextArrow: $(".slick-right"),
  responsive: [
    {
      breakpoint: 1025,
      settings: {
        arrows: false,
        dots: false,
        autoplay: true,
        centerPadding: '0px',
        slidesToShow: 3
      }
    },
    {
      breakpoint: 600,
      settings: {
        arrows: false,
        dots: false,
        autoplay: true,
        centerPadding: '0px',
        slidesToShow: 1
      }
    },
    {
      breakpoint: 480,
      settings: {
        arrows: false,
        dots: false,
        autoplay: true,
        centerPadding: '0px',
        slidesToShow: 1
      }
    }
  ]
});

// author slider
$('.author-slider').slick({
  centerMode: true,
  dots: false,
  arrows: false,
  centerPadding: '200px',
  autoplay: true,
  slidesToShow: 1,
  slidesToScroll: 1,
  prevArrow: $(".slick-left"),
  nextArrow: $(".slick-right"),
  responsive: [
    {
      breakpoint: 1025,
      settings: {
        arrows: false,
        dots: false,
        autoplay: true,
        centerPadding: '0px',
        slidesToShow: 1
      }
    },
    {
      breakpoint: 600,
      settings: {
        arrows: false,
        dots: false,
        autoplay: true,
        centerPadding: '0px',
        slidesToShow: 1
      }
    },
    {
      breakpoint: 480,
      settings: {
        arrows: false,
        dots: false,
        autoplay: true,
        centerPadding: '0px',
        slidesToShow: 1
      }
    }
  ]
});

// testimonial-slider

$('.testimonial-slider').slick({
  dots: false,
  arrows: false,
  autoplay: true,
  slidesToShow: 1,
  slidesToScroll: 1,
  prevArrow: $(".slick-left"),
  nextArrow: $(".slick-right"),
  responsive: [
    {
      breakpoint: 1025,
      settings: {
        arrows: false,
        dots: false,
        autoplay: true,
        slidesToShow: 1
      }
    },
    {
      breakpoint: 600,
      settings: {
        arrows: false,
        dots: false,
        autoplay: true,
        slidesToShow: 1
      }
    },
    {
      breakpoint: 480,
      settings: {
        arrows: false,
        dots: false,
        autoplay: true,
        slidesToShow: 1
      }
    }
  ]
});

$('.slick-left').on('click', function () {
  $('.top-book-slider').slick('slickPrev');
  $('.author-slider').slick('slickPrev');
  $('.testimonial-slider').slick('slickPrev');
});

$('.slick-right').on('click', function () {
  $('.top-book-slider').slick('slickNext');
  $('.author-slider').slick('slickNext');
  $('.testimonial-slider').slick('slickNext');
});



// Get Quote Form validation

(function () {
  'use strict';
  var forms = document.querySelectorAll('.needs-validation');
  // Loop over them and prevent submission
  Array.prototype.slice.call(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }

      form.classList.add('was-validated');
    }, false);
  });
})();


$(document).ready(function () {
  $('.navdesktop').hover(
    function () {
      $(this).addClass('show');
      $(this).find('.dropdown-navdesktop').first().addClass('show');
    },
    function () {
      $(this).removeClass('show');
      $(this).find('.dropdown-navdesktop').first().removeClass('show');
    }
  );
});

// Sticky header

window.addEventListener("scroll", function () {
  var header = document.querySelector("header");
  header.classList.toggle("sticky", window.scrollY > 0);
})

// end Sticky header



