

$(document).ready(function(){
  $('.publication-flex').slick({
    dots: true,
    infinite: true,
    autoplay: true,
    autoplaySpeed: 5000,
    pauseOnFocus: false,
    pauseOnHover: true,
    pauseOnDotsHover: false,
    slidesToShow: 3,
    slidesToScroll: 1,

    responsive: [
  
      {
       breakpoint: 991,
       settings: {
         slidesToShow: 2,
         slidesToScroll: 1
       }
      },
     {
       breakpoint: 700,
       settings: {
         slidesToShow: 1,
         slidesToScroll: 1
       }
     },
     {
       breakpoint: 480,
       settings: "unslick"
     }
     // You can unslick at a given breakpoint now by adding:
     // settings: "unslick"
     // instead of a settings object
   ]
  });
});