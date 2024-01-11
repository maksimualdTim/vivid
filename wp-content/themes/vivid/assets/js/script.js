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
document.getElementById('mobile_menu__btn').addEventListener('click', function(e) {
	if(e.target.tagName === 'IMG') {
		return;
	}
		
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
  asNavFor: '.product_view__slider_preview',
    nextArrow: `<svg class="product_arrow_next" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_277_1510)">
<path d="M0.259766 17.7579C0.259766 21.2006 1.28065 24.5661 3.19333 27.4286C5.106 30.2911 7.82456 32.5222 11.0052 33.8396C14.1859 35.1571 17.6858 35.5018 21.0624 34.8302C24.4389 34.1585 27.5405 32.5007 29.9749 30.0663C32.4093 27.632 34.0671 24.5304 34.7387 21.1538C35.4104 17.7772 35.0657 14.2773 33.7482 11.0967C32.4307 7.91599 30.1997 5.19743 27.3371 3.28476C24.4746 1.37208 21.1092 0.351196 17.6665 0.351196C13.0515 0.356188 8.6269 2.19171 5.36359 5.45502C2.10028 8.71833 0.264757 13.1429 0.259766 17.7579ZM22.6187 15.7068C23.1626 16.2509 23.4681 16.9886 23.4681 17.7579C23.4681 18.5272 23.1626 19.265 22.6187 19.809L15.8402 26.5875L13.7891 24.5364L20.5676 17.7579L13.734 10.9229L15.7808 8.87179L22.6187 15.7068Z" fill="#F8F8F8"/>
</g>
<defs>
<clipPath id="clip0_277_1510">
<rect width="34.8134" height="34.8134" fill="white" transform="translate(0.259766 0.351196)"/>
</clipPath>
</defs>
</svg>`,
    prevArrow: `<svg class="product_arrow_prev" width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
<g clip-path="url(#clip0_277_1512)">
<path d="M35.7393 17.758C35.7393 14.3152 34.7184 10.9498 32.8057 8.0873C30.893 5.22478 28.1745 2.99372 24.9938 1.67624C21.8131 0.358767 18.3132 0.0140556 14.9367 0.685698C11.5601 1.35734 8.4585 3.01517 6.02412 5.44954C3.58975 7.88391 1.93192 10.9855 1.26028 14.3621C0.588636 17.7386 0.933347 21.2386 2.25082 24.4192C3.5683 27.5999 5.79935 30.3184 8.66188 32.2311C11.5244 34.1438 14.8898 35.1647 18.3325 35.1647C22.9476 35.1597 27.3721 33.3242 30.6354 30.0608C33.8987 26.7975 35.7343 22.373 35.7393 17.758ZM13.3803 19.809C12.8364 19.265 12.5309 18.5272 12.5309 17.758C12.5309 16.9887 12.8364 16.2509 13.3803 15.7069L20.1588 8.92839L22.2099 10.9795L15.4314 17.758L22.265 24.593L20.2183 26.6441L13.3803 19.809Z" fill="white"/>
</g>
<defs>
<clipPath id="clip0_277_1512">
<rect width="34.8134" height="34.8134" fill="white" transform="translate(35.7393 35.1647) rotate(-180)"/>
</clipPath>
</defs>
</svg>`,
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