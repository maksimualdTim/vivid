//Слайдер карточек товара
$(document).ready(function() {
$(".multiple-items").slick({
    dots: false,
    infinite: true,
    speed: 500,
    slidesToShow: 4,
    slidesToScroll: 1,
    nextArrow: `<svg class='arrow_next' xmlns="http://www.w3.org/2000/svg" width="47" height="47" viewBox="0 0 47 47" fill="none">
    <g clip-path="url(#clip0_62_79)">
    <path d="M23.5 47C10.5417 47 0 36.4583 0 23.5C0 10.5417 10.5417 0 23.5 0C36.4583 0 47 10.5417 47 23.5C47 36.4583 36.4583 47 23.5 47ZM23.5 1.95833C11.6227 1.95833 1.95833 11.6227 1.95833 23.5C1.95833 35.3773 11.6227 45.0417 23.5 45.0417C35.3773 45.0417 45.0417 35.3773 45.0417 23.5C45.0417 11.6227 35.3773 1.95833 23.5 1.95833ZM30.8046 25.6385C31.9835 24.4596 31.9835 22.5443 30.8046 21.3654L21.2558 11.8146L19.8712 13.1992L29.42 22.75C29.8333 23.1651 29.8333 23.8388 29.42 24.254L19.8771 33.795L21.2616 35.1795L30.8046 25.6385Z" fill="#ED3237"/>
    </g>
    <defs>
    <clipPath id="clip0_62_79">
    <rect width="47" height="47" fill="white"/>
    </clipPath>
    </defs>
    </svg>`,
    prevArrow: `<svg class='arrow_prev' xmlns="http://www.w3.org/2000/svg" width="47" height="47" viewBox="0 0 47 47" fill="none">
    <g clip-path="url(#clip0_62_81)">
      <path d="M23.5 -2.05444e-06C36.4583 -9.21585e-07 47 10.5417 47 23.5C47 36.4583 36.4583 47 23.5 47C10.5417 47 9.21585e-07 36.4583 2.05444e-06 23.5C3.18729e-06 10.5417 10.5417 -3.18729e-06 23.5 -2.05444e-06ZM23.5 45.0417C35.3773 45.0417 45.0417 35.3773 45.0417 23.5C45.0417 11.6227 35.3773 1.95833 23.5 1.95833C11.6227 1.95833 1.95834 11.6227 1.95833 23.5C1.95833 35.3773 11.6227 45.0417 23.5 45.0417ZM16.1954 21.3615C15.0165 22.5404 15.0165 24.4557 16.1954 25.6346L25.7443 35.1854L27.1288 33.8008L17.58 24.25C17.1668 23.8349 17.1668 23.1612 17.58 22.746L27.1229 13.205L25.7384 11.8205L16.1954 21.3615Z" fill="#ED3237"/>
    </g>
    <defs>
      <clipPath id="clip0_62_81">
        <rect width="47" height="47" fill="white" transform="translate(47 47) rotate(-180)"/>
      </clipPath>
    </defs>
  </svg>`,
  responsive:[
    {
        breakpoint: 1170,
        settings: {
            slidesToShow: 3,
        }
    },
    {
        breakpoint: 870,
        settings: {
            slidesToShow: 2,
        }
    },
    {
        breakpoint: 580,
        settings: {
            slidesToShow: 1,
        }
    }
  ]
  });
  
//Слайдер сертификатов
  $(".multiple-items__partners").slick({
    dots: false,
    infinite: true,
    speed: 500,
    slidesToShow: 5,
    slidesToScroll: 1,
    nextArrow: `<svg class='arrow_next__partners' xmlns="http://www.w3.org/2000/svg" width="47" height="47" viewBox="0 0 47 47" fill="none">
    <g clip-path="url(#clip0_62_79)">
    <path d="M23.5 47C10.5417 47 0 36.4583 0 23.5C0 10.5417 10.5417 0 23.5 0C36.4583 0 47 10.5417 47 23.5C47 36.4583 36.4583 47 23.5 47ZM23.5 1.95833C11.6227 1.95833 1.95833 11.6227 1.95833 23.5C1.95833 35.3773 11.6227 45.0417 23.5 45.0417C35.3773 45.0417 45.0417 35.3773 45.0417 23.5C45.0417 11.6227 35.3773 1.95833 23.5 1.95833ZM30.8046 25.6385C31.9835 24.4596 31.9835 22.5443 30.8046 21.3654L21.2558 11.8146L19.8712 13.1992L29.42 22.75C29.8333 23.1651 29.8333 23.8388 29.42 24.254L19.8771 33.795L21.2616 35.1795L30.8046 25.6385Z" fill="#ED3237"/>
    </g>
    <defs>
    <clipPath id="clip0_62_79">
    <rect width="47" height="47" fill="white"/>
    </clipPath>
    </defs>
    </svg>`,
    prevArrow: `<svg class='arrow_prev__partners' xmlns="http://www.w3.org/2000/svg" width="47" height="47" viewBox="0 0 47 47" fill="none">
    <g clip-path="url(#clip0_62_81)">
      <path d="M23.5 -2.05444e-06C36.4583 -9.21585e-07 47 10.5417 47 23.5C47 36.4583 36.4583 47 23.5 47C10.5417 47 9.21585e-07 36.4583 2.05444e-06 23.5C3.18729e-06 10.5417 10.5417 -3.18729e-06 23.5 -2.05444e-06ZM23.5 45.0417C35.3773 45.0417 45.0417 35.3773 45.0417 23.5C45.0417 11.6227 35.3773 1.95833 23.5 1.95833C11.6227 1.95833 1.95834 11.6227 1.95833 23.5C1.95833 35.3773 11.6227 45.0417 23.5 45.0417ZM16.1954 21.3615C15.0165 22.5404 15.0165 24.4557 16.1954 25.6346L25.7443 35.1854L27.1288 33.8008L17.58 24.25C17.1668 23.8349 17.1668 23.1612 17.58 22.746L27.1229 13.205L25.7384 11.8205L16.1954 21.3615Z" fill="#ED3237"/>
    </g>
    <defs>
      <clipPath id="clip0_62_81">
        <rect width="47" height="47" fill="white" transform="translate(47 47) rotate(-180)"/>
      </clipPath>
    </defs>
  </svg>`,
  responsive:[
    {
        breakpoint: 1400,
        settings: {
            slidesToShow: 4,
        }
    },
    {
        breakpoint: 1170,
        settings: {
            slidesToShow: 3,
        }
    },
    {
        breakpoint: 870,
        settings: {
            slidesToShow: 2,
        }
    }
  ]
  });


//Мобильно меню
document.getElementById('mobile_menu__btn').addEventListener('click', function() {
  var mobileMenu = document.getElementById('mobile_menu');
  mobileMenu.classList.toggle('hidden');

  var body = document.getElementById('body');
  body.classList.toggle('body__overflow_hidden');

  var closeButton = document.querySelector('.mobile_menu__close_btn');
  var mobileMenu = document.getElementById('mobile_menu');

  if (closeButton && mobileMenu) {
      closeButton.addEventListener('click', function() {
          mobileMenu.classList.add('hidden');
          body.classList.remove('body__overflow_hidden');
      });
  }

  // Добавляем обработчик события для каждой ссылки в меню
  var menuLinks = mobileMenu.querySelectorAll('a');
  menuLinks.forEach(function(link) {
      link.addEventListener('click', function() {
          // Закрываем меню
          mobileMenu.classList.add('hidden');
          body.classList.remove('body__overflow_hidden');
      });
  });
});

//Маска номера

    $('#phone').inputmask("+\\9\\98-99-999-99-99")


//Плавный скролл до якоря

$('a[href^="#"]').on('click', function() {
  let href = $(this).attr('href');
  let targetOffset = $(href).offset().top - 40;

  $('html, body').animate({
      scrollTop: targetOffset
  });

  return false;
});



//Product Slider

$('.product_view__slider_img').slick({
  slidesToShow: 1,
  slidesToScroll: 1,
  arrows: true,
  fade: true,
  asNavFor: '.product_view__slider_preview'
  });
  $('.product_view__slider_preview').slick({
  slidesToShow: 7,
  slidesToScroll: 1,
  asNavFor: '.product_view__slider_img',
  dots: false,
  centerMode: false,
  focusOnSelect: true,
  responsive:[
    {
        breakpoint: 800,
        settings: {
            slidesToShow: 4,
        }
    },
  ]
  });
  });