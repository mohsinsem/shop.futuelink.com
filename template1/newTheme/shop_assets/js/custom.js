$(document).ready(function () {
  $(".products_sliderss").removeClass('visibility');	
  $(".slider").slick({
    slidesToShow: 12,
    slidesToScroll: 4,
    prevArrow:
      '<button class="slide-arrow prev-arrow arrows-left"><i class="fas fa-chevron-left"></i></button>',
    nextArrow:
      '<button class="slide-arrow next-arrow arrows-right"><i class="fas fa-chevron-right"></i></button>',
    responsive: [
      {
        breakpoint: 1200,
        settings: {
          slidesToShow: 7,
          slidesToScroll: 1,
          // centerMode: true,
        },
      },
      {
        breakpoint: 800,
        settings: {
          slidesToShow: 5,
          arrows: true,
          slidesToScroll: 2,
          infinite: true,
        },
      },
      {
        breakpoint: 650,
        settings: {
          slidesToShow: 4,
          arrows: true,
          slidesToScroll: 2,
          infinite: true,
        },
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 1,
          infinite: true,
          arrows: true,
          autoplay: true,
          autoplaySpeed: 2000,
        },
      },
    ],
  });


  // -----banner slider------
    var bigimage = $("#big");
    var thumbs = $("#thumbs");
    //var totalslides = 10;
    var syncedSecondary = true;
    bigimage
      .owlCarousel({
        items: 1,
        slideSpeed: 2000,
        nav: false,
        autoplay: true,
        dots: false,
        smartSpeed: 1200,
        loop: true,
        responsiveRefreshRate: 200,
        navText: [
          '<i class="fa fa-arrow-left" aria-hidden="true"></i>',
          '<i class="fa fa-arrow-right" aria-hidden="true"></i>',
        ],
      })
      .on("changed.owl.carousel", syncPosition);

    thumbs
      .on("initialized.owl.carousel", function () {
        thumbs.find(".owl-item").eq(0).addClass("current");
      })
      .owlCarousel({
        items: 5,
        dots: false,
        nav: false,
        navText: [
          '<i class="fa fa-arrow-left" aria-hidden="true"></i>',
          '<i class="fa fa-arrow-right" aria-hidden="true"></i>',
        ],
        smartSpeed: 200,
        slideSpeed: 500,
        slideBy: 4,
        responsiveRefreshRate: 100,
        responsive: {
          0: {
            items: 2,
            nav: true,
          },
          600: {
            items: 3,
            nav: true,
          },
          760: {
            items: 5,
            nav: false,
          },
          1000: {
            items: 5,
          },
        },
      })
      .on("changed.owl.carousel", syncPosition2);

    function syncPosition(el) {
      //if loop is set to false, then you have to uncomment the next line
      //var current = el.item.index;

      //to disable loop, comment this block
      var count = el.item.count - 1;
      var current = Math.round(el.item.index - el.item.count / 2 - 0.5);

      if (current < 0) {
        current = count;
      }
      if (current > count) {
        current = 0;
      }
      //to this
      thumbs
        .find(".owl-item")
        .removeClass("current")
        .eq(current)
        .addClass("current");
      var onscreen = thumbs.find(".owl-item.active").length - 1;
      var start = thumbs.find(".owl-item.active").first().index();
      var end = thumbs.find(".owl-item.active").last().index();

      if (current > end) {
        thumbs.data("owl.carousel").to(current, 100, true);
      }
      if (current < start) {
        thumbs.data("owl.carousel").to(current - onscreen, 100, true);
      }
    }

    function syncPosition2(el) {
      if (syncedSecondary) {
        var number = el.item.index;
        bigimage.data("owl.carousel").to(number, 100, true);
      }
    }

    thumbs.on("click", ".owl-item", function (e) {
      e.preventDefault();
      var number = $(this).index();
      bigimage.data("owl.carousel").to(number, 300, true);
    });

// -----product slider-----
  $(".carousel").slick({
    speed: 500,
    slidesToShow: 4,
    slidesToScroll: 1,
    autoplay: false,
    autoplaySpeed: 2000,
    dots: false,
    prevArrow:
      '<button class="slide-arrow prev-arrow arrows-left slick-prev "><i class="fas fa-chevron-left"></i></button>',
    nextArrow:
      '<button class="slide-arrow next-arrow arrows-right slick-next "><i class="fas fa-chevron-right"></i></button>',
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 3,
          slidesToScroll: 1,
          // centerMode: true,
        },
      },
      {
        breakpoint: 800,
        settings: {
          slidesToShow: 3,
          slidesToScroll: 1,
          dots: false,
          arrows: false,
          infinite: true,
        },
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          dots: false,
          arrows: false,
          infinite: true,
          autoplay: true,
          autoplaySpeed: 2000,
        },
      },
    ],
  });
  $(".carousel_slider").slick({
    speed: 500,
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay: false,
    autoplaySpeed: 2000,
    dots: false,
    arrows: true,
    prevArrow:
      '<button class="slide-arrow prev-arrow slide_arrows_left slick-prev "><i class="fas fa-chevron-left"></i></button>',
    nextArrow:
      '<button class="slide-arrow next-arrow slide_arrows_right slick-next "><i class="fas fa-chevron-right"></i></button>',
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 3,
          slidesToScroll: 1,
          // centerMode: true,
        },
      },
      {
        breakpoint: 800,
        settings: {
          slidesToShow: 2,
          slidesToScroll: 2,
          dots: false,
          arrows: true,
          infinite: true,
        },
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          dots: false,
          arrows: true,
          infinite: true,
          autoplay: true,
          autoplaySpeed: 2000,
        },
      },
    ],
  });
  //-----JS for Price Range slider-----

  $(function () {
    $("#slider-range").slider({
      range: true,
      min: 100,
      max: 500000,
      values: [100, 500000],
      slide: function (event, ui) {
        $("#amount").val("$" + ui.values[0] + " - $" + ui.values[1]);
      },
    });
    $("#amount").val(
      "$" +
        $("#slider-range").slider("values", 0) +
        " - $" +
        $("#slider-range").slider("values", 1)
    );
  });

  //-----collapes hide for mobile-----
  if ($(window).width() < 768) {
    $(".collapse_card").removeClass("show");
  } else {
    $(".collapse_card").addClass("show");
  }

  $(function () {
    $('<span class="add" uk-icon="plus">+</span>').insertAfter(
      ".product-container .product-quantity input"
    );
    $('<span class="sub" uk-icon="minus">-</span>').insertBefore(
      ".product-container .product-quantity input"
    );

    $(".add").click(function () {
      var selectedInput = $(this).prev("input");
      if (selectedInput.val() < 10) {
        selectedInput[0].stepUp(1);
      }
    });

    $(".sub").click(function () {
      var selectedInput = $(this).next("input");
      if (selectedInput.val() > 0) {
        selectedInput[0].stepDown(1);
      }
    });
  });

  $('.search-icon').click(function(){
    $('.search_bar_show').show(500);
    $('.search-icon').hide(500);
    $('.close-icon').show(500);
  });
  $('.close-icon').click(function(){
    $('.search_bar_show').hide(500);
    $('.search-icon').show(500);
    $('.close-icon').hide(500);
  });
  $('.listing_dropdown').click(function(){
    $('.list_open').toggle(500);
    $('.cart_open').hide();
    $('.login_open').hide();
    event.stopPropagation();
  });
   $(body).click(function(){
    $('.list_open').hide();
  });
  $('.login_dropdown_open').click(function(){
    $('.login_open').toggle(500);
    $('.cart_open').hide();
    $('.list_open').hide();
  });
  $('.shopping_cart_open').click(function(){
    $('.cart_open').toggle(500);
    $('.login_open').hide();
    $('.list_open').hide();
  });
  $('.navbar-toggler').click(function(){
    $('.cart_open').hide(500);
    $('.login_open').hide();
    $('.list_open').hide();
  });
  $('.login_dropdown_open').click(function(){
    $('.navbar-collapse.collapse').removeClass('show')
  });
  $('.shopping_cart_open').click(function(){
    $('.navbar-collapse.collapse').removeClass('show')
  });
  $('.listing_dropdown').click(function(){
    $('.navbar-collapse.collapse').removeClass('show')
  });
});


