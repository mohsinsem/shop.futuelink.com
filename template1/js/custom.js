$( document ).ready(function() {
	$(document).on('click','.pdfDownload',function (){	
		var id = $(this).attr('data-id');
		window.location.href = site_url+'invoice_details.php?id='+id;
	});
	$(document).on('click','.pdfDownloadOrder',function (){	
		var id = $(this).attr('data-id');
		window.location.href = site_url+'order_invoice_details.php?id='+id;
	});
	
	$(document).on('click','.showStoreOrderDetailsMerchantPanel',function (){	
	 
		var id = $(this).attr('data-id');
		$.ajax
		({ 
			url: site_url+'include/ajax/modules/store_order_details.php',
			data: {"id": id},
			type: 'post',
			dataType: 'JSON',
			success: function(result)
			{
				if(result.status === false){
					swal({
					  buttons: false,
					  title:'Error',
					  html: result.error_message,
					  timer: 9000,
					  closeOnConfirm: false
					});

				}
				else{
					$('#showModal').modal('show');
					$('#storeOrderHtml').html(result.html);
					$('#modal1').modal('show');
					trimSpaces();
					$('#chkPayments').val(result.orderItemId);
					$('.orderStatus').html(result.orderStatus);
				}
			}
		});
	});
	
	$(document).on('click','.storeProductView , .showModalProductDetailsStore',function (){	
	
		$('body').addClass('bodyOpacity');
		$('.ring').removeClass('d-none');
		 
		var id = $(this).attr('data-id');
		var title = $(this).attr('data-title');
		$.ajax
		({ 
			url: site_url+'product_popup_web.php',
			data: {"id": id , "storeId": $('#txtCustomerId').val()},
			type: 'post',
			success: function(result)
			{
				$('body').removeClass('bodyOpacity');
				$('.ring').addClass('d-none');
				
				$('.product_modal').modal('show');
				$('.productDetials').html(result);
				$('.productName').html(title);
				
				setTimeout(function(){ 
					
					// Re-initialize Slider
					var galleryThumbs = new Swiper('.gallery-thumbs', {
						spaceBetween: 5,
						freeMode: true,
						watchSlidesVisibility: true,
						watchSlidesProgress: true,
						breakpoints: {
							0: {
								slidesPerView: 3,
							},
							992: {
								slidesPerView: 4,
							},
						}
					});
					var galleryTop = new Swiper('.gallery-top', {
						spaceBetween: 10,
						navigation: {
							nextEl: '.swiper-button-next',
							prevEl: '.swiper-button-prev',
						},
						thumbs: {
							swiper: galleryThumbs
						},
					});
					
					// Re-initialize Quanity +/-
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
				}, 200);
			}
		});
	});
	
	$(document).on('click','.showModalProductDetailsMainSite',function (){	
	
		$('body').addClass('bodyOpacity');
		$('.ring').removeClass('d-none');
		 
		var id = $(this).attr('data-id');
		var title = $(this).attr('data-title');
		$.ajax
		({ 
			url: site_url+'product_popup_mainsite.php',
			data: {"id": id},
			type: 'post',
			success: function(result)
			{
				$('body').removeClass('bodyOpacity');
				$('.ring').addClass('d-none');
				
				$('.product_modal').modal('show');
				$('.productDetials').html(result);
				$('.productName').html(title);
				
				setTimeout(function(){ 
					
					var galleryTop = new Swiper('.gallery-top', {
						spaceBetween: 10,
						navigation: {
							nextEl: '.swiper-button-next',
							prevEl: '.swiper-button-prev',
						},
						thumbs: {
							swiper: galleryThumbs
						},
					});
					
					// Re-initialize Quanity +/-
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
				}, 200);
			}
		});
	});
	
	$(document).on('click','.showModalProductDetails',function (){	
		var id = $(this).attr('data-id');
		var title = $(this).attr('data-title');
		$.ajax
		({ 
			url: site_url+'product_popup.php',
			data: {"id": id},
			type: 'post',
			success: function(result)
			{
				$('.product_modal').modal('show');
				$('.productDetials').html(result);
				$('.productName').html(title);
				
				setTimeout(function(){ 
					
					// Re-initialize Slider
					var galleryThumbs = new Swiper('.gallery-thumbs', {
						spaceBetween: 5,
						freeMode: true,
						watchSlidesVisibility: true,
						watchSlidesProgress: true,
						breakpoints: {
							0: {
								slidesPerView: 3,
							},
							992: {
								slidesPerView: 4,
							},
						}
					});
					var galleryTop = new Swiper('.gallery-top', {
						spaceBetween: 10,
						navigation: {
							nextEl: '.swiper-button-next',
							prevEl: '.swiper-button-prev',
						},
						thumbs: {
							swiper: galleryThumbs
						},
					});
					
					// Re-initialize Quanity +/-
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
				}, 200);
			}
		});
	});
	
	$(document).on('click','.addToCartBtnForm',function (){
		var id = $(this).attr('data-id');
		var title = $(this).attr('data-title');
		
		$.ajax
		({ 
			url: site_url+'addtocart.php',
			data : $('.cart').serialize(),
			type: 'post',
			dataType: "json",
			cache: false,
			success: function(result)
			{
				if(result.status === false){
					swal({
					  buttons: false,
					  title:'Error',
					  html: result.error_message,
					  timer: 9000,
					  closeOnConfirm: false
					});

				}
				else{
					$('.product_modal').modal('hide');
				    $('.vincent_cart_item_counter').removeClass('d-none');
           			$('.vincent_cart_item_counter').html(result.p_count);
					$('.cart_html').html(result.htmlCart);
					$('.carPrice').html(result.carPrice);
           			$('#ajxMsg').html(title + result.msgCart);
        			showPopUp();
				}
				//alert(result.error_message);
			}
		});
	});
	$(document).on('click','.addToCartBtnFormStore',function (){
		
		 $('body').addClass('bodyOpacity');
		 $('.ring').removeClass('d-none');
	 
		var id = $(this).attr('data-id');
		var title = $(this).attr('data-title');
		
		$.ajax
		({ 
			url: site_url+'addtocartstore.php',
			data : $('.cart').serialize(),
			type: 'post',
			dataType: "json",
			cache: false,
			success: function(result)
			{
				$('body').removeClass('bodyOpacity');
				$('.ring').addClass('d-none');
				
				if(result.status === false){
					swal({
					  buttons: false,
					  title:'Error',
					  html: result.error_message,
					  timer: 9000,
					  closeOnConfirm: false
					});

				}
				else{
					$('.product_modal').modal('hide');
				    $('.vincent_cart_item_counter').removeClass('d-none');
           			$('.vincent_cart_item_counter').html(result.p_count);
					$('.cart_html').html(result.htmlCart);
					$('.carPrice').html(result.carPrice);
           			$('#ajxMsg').html(title + result.msgCart);
					
					/* if(result.htmlCart == ''){
						$('.cart-image').fadeIn('slow');
						$('.checkOut').addClass('noStoreItemsInCart');
					}
					else{
						$('.cart-image').fadeOut('slow');
						$('.checkOut').removeClass('noStoreItemsInCart');
					} */
					
					if(result.p_count < 1){
						$('.cart-image').removeClass('d-none');
						$('.checkOut').html('Your cart is empty');
					}
					else{
						$('.cart-image').addClass('d-none');
						$('.checkOut').html('Proceed to checkout');
					}
					
					
					$(".microtip").microtip({
					  bg: true, // Set to false to remove .bg class, gradient background, rounded corners and dropdown
					  attr: 'title', // The tooltip text will be read from this attribute
					  position: 'top', // Set to 'top' to position the tooltip above the element
					  textColor: '', // Override the default text color (specified in CSS file)
					  offset: 8 // Amount in pixels tooltip should be offset from the element
					});
					
        			showPopUp();
				}
				//alert(result.error_message);
			}
		});
	});
	$(document).on('click','.showStoreOrderDetails',function (){
		
		var id = $(this).attr('data-id');
		$.ajax
		({ 
			url: site_url+'include/ajax/modules/store_order_details.php',
			data : { id: id },
			type: 'post',
			dataType: "json",
			cache: false,
			success: function(result)
			{
				if(result.status === false){
					swal({
					  buttons: false,
					  title:'Error',
					  html: result.error_message,
					  timer: 9000,
					  closeOnConfirm: false
					});

				}
				else{
					$('#showModal').modal('show');
					$('#storeOrderHtml').html(result.html);
				}
				//alert(result.error_message);
			}
		});
	});
	
	$(document).on('click','.sendApiKeyInEmail',function (){
		$.ajax
		({ 
			url: site_url+'sendApiKeyInEmail.php',
			data: "",
			type: 'post',
			dataType: "json",
			cache: false,
			success: function(result)
			{
				if(result.status === false){
					swal({
					  buttons: false,
					  title:'Error',
					  html: result.error_message,
					  timer: 4000,
					  closeOnConfirm: false
					});
				}
				else{
					swal({
					  buttons: false,
					  title:'Requested Successfully',
					  icon: "success",
					  type: "success",
					  html: 'Email has been sent to your email',
					  timer: 3000,
					  closeOnConfirm: false
					});
					
					setTimeout(function(){ 
						window.location.reload();
					}, 4000);
				}
			}
		});
	});
	$(document).on('click','.checkAdminLogin',function (){
		$.ajax
		({ 
			url: site_url+'checkAdminLogin.php',
			data: "",
			type: 'post',
			dataType: "json",
			cache: false,
			success: function(result)
			{
				if(result.status === false){
					swal({
					  buttons: false,
					  title:'Error',
					  html: result.error_message,
					  timer: 9000,
					  closeOnConfirm: false
					});
				}
				else{
					window.location.href = result.url;
				}
				//alert(result.error_message);
			}
		});
	});
	$(document).on('click','.applyForSales',function (){
		var id = $(this).attr('data-id');
		$.ajax
		({ 
			url: site_url+'apply_for_sales.php',
			data: {"id": id},
			type: 'post',
			dataType: "json",
			cache: false,
			success: function(result)
			{
				if(result.status){
					swal({
					  buttons: false,
					  title:'Requested Successfully',
					  icon: "success",
					  type: "success",
					  html: 'Email has been sent to admin, Please wait for admin response.',
					  timer: 9000,
					  closeOnConfirm: false
					});
					
					setTimeout(function(){ 
						window.location.reload();
					}, 4000);
				}
			}
		});
	});
	$(document).on('click','.showSlider',function (){
		var id = $(this).attr('data-id');
		if(id != ''){
			$.ajax
			({ 
				url: site_url+'get_notification.php',
				data: {"id": id},
				type: 'post',
				dataType: "json",
				cache: false,
				success: function(result)
				{
					if(result.recorId){
						$('.bd-example-modal-md').modal('show');
						$('.itemNotification').html(result.html);
						
						$('.readMsg').attr("data-id",result.recorId);
						$('.prev_slide').attr("data-id",result.rowPrevId);
						$('.next_slide').attr("data-id",result.rowNextId);
						
						setTimeout(function(){ 
							$('.owl-nav').removeClass('disabled');
						}, 500);
					}
				}
			});
		}
		
	});
	$(document).on('click','.readMsg',function (){
		var id = $(this).attr('data-id');
		if(id != ''){
			$.ajax
			({ 
				url: site_url+'get_notification.php',
				data: {"id": id , "type": 'singleSeen'},
				type: 'post',
				dataType: "json",
				cache: false,
				success: function(result)
				{
					
					$('#notificationId'+result.id).fadeOut('slow');
					$('.countNotification').html(result.countRecords);
					
					$('.bd-example-modal-md').modal('show');
					$('.itemNotification').html(result.html);
					
					$('.readMsg').attr("data-id",result.recorId);
					$('.prev_slide').attr("data-id",result.rowPrevId);
					$('.next_slide').attr("data-id",result.rowNextId);
					
					if(result.countRecords <= 0){
						$('.bd-example-modal-md').modal('hide');
						$('.itemNotification').html('0');
					}
					setTimeout(function(){ 
						$('.owl-nav').removeClass('disabled');
					}, 500);
					
				}
			});
		};
	});
});

$(".searchFormBtn").click(function() {
    $("#searchForm").submit();
});
function showPopUp() {
    var x = document.getElementById("snackbar");
    x.className = "show";
    setTimeout(function() {
        x.className = x.className.replace("show", "");
    }, 3000);
}

$(document).on('click', '.addToCartBtn', function() {
    $("body").addClass("loading");
    var id = $(this).attr('data-id');
    var title = $(this).attr('data-title');
    var qty = $(this).parent().parent().find("input[name=quantity]").val();
    $.ajax({
        type: "POST",
        async: false,
        dataType: "json",
        url: site_url+'addtocart.php',
        data: {
            id: id,
            txtQty: qty
        },
        success: function(result) {
            $('.vincent_cart_item_counter').removeClass('d-none');
            $('.vincent_cart_item_counter').html(result.p_count);
            $('.cart_html').html(result.htmlCart);
            $('.carPrice').html(result.carPrice);
            $('#ajxMsg').html(title + result.msgCart);
            showPopUp();
            $("body").removeClass("loading");
        }
    });
});
$(document).on('click', '.addToCartBtnStore', function() {
     $('body').addClass('bodyOpacity');
	 $('.ring').removeClass('d-none');
	   
    var id = $(this).attr('data-id');
    var title = $(this).attr('data-title');
    var qty = $(this).parent().parent().find("input[name=quantity]").val();
    $.ajax({
        type: "POST",
        async: false,
        dataType: "json",
        url: site_url+'addtocartstore.php',
        data: {
            id: id,
            txtQty: qty,
			storeId: $('#txtCustomerId').val()
        },
        success: function(result) {
			
			if(result.status === false){
				$('body').removeClass('bodyOpacity');
				$('.ring').addClass('d-none');
					
				swal({
				  buttons: false,
				  title:'Error',
				  html: result.error_message,
				  timer: 5000,
				  closeOnConfirm: false
				});

			}
			else{

			setTimeout(function(){ 
				$('body').removeClass('bodyOpacity');
				$('.ring').addClass('d-none');
						
				$('.vincent_cart_item_counter').removeClass('d-none');
				$('.vincent_cart_item_counter').html(result.p_count);
				$('.cart_html').html(result.htmlCart);
				$('.carPrice').html(result.carPrice);
				$('#ajxMsg').html(title + result.msgCart);
				
				if(result.htmlCart == ''){
					$('.cart-image').fadeIn('slow');
					$('.checkOut').addClass('noStoreItemsInCart');
				}
				else{
					$('.cart-image').fadeOut('slow');
					$('.checkOut').removeClass('noStoreItemsInCart');
				}
				
				if(result.p_count < 1){
					$('.cart-image').removeClass('d-none');
					$('.checkOut').html('Your cart is empty');
					$('.checkOut').addClass('noStoreItemsInCart');
				}
				else{
					$('.cart-image').addClass('d-none');
					$('.checkOut').html('Proceed to checkout');
					$('.checkOut').removeClass('noStoreItemsInCart');
				}
				
				$(".microtip").microtip({
				  bg: true, // Set to false to remove .bg class, gradient background, rounded corners and dropdown
				  attr: 'title', // The tooltip text will be read from this attribute
				  position: 'top', // Set to 'top' to position the tooltip above the element
				  textColor: '', // Override the default text color (specified in CSS file)
				  offset: 8 // Amount in pixels tooltip should be offset from the element
				});
				
				showPopUp();
			}, 1000);

			}
        }
    });
});

$(document).on('click', '.addToCartBtnMainSite', function() {
     $('body').addClass('bodyOpacity');
	 $('.ring').removeClass('d-none');
	   
    var storeid = $(this).attr('data-storeid');
    var id = $(this).attr('data-id');
    var title = $(this).attr('data-title');
    var qty = $(this).parent().parent().find("input[name=quantity]").val();
    $.ajax({
        type: "POST",
        async: false,
        dataType: "json",
        url: site_url+'addtocartmainweb.php',
        data : $('.cart').serialize(),
        success: function(result) {
			if(result.status === false){
				$('body').removeClass('bodyOpacity');
				$('.ring').addClass('d-none');
					
				swal({
				  buttons: false,
				  title:'Error',
				  html: result.error_message,
				  timer: 9000,
				  closeOnConfirm: false
				});

			}
			else{
				$('.product_modal').modal('hide');
				
				setTimeout(function(){ 
					$('body').removeClass('bodyOpacity');
					$('.ring').addClass('d-none');
							
					$('.vincent_cart_item_counter').removeClass('d-none');
					$('.vincent_cart_item_counter').html(result.p_count);
					$('.cart_html').html(result.htmlCart);
					$('.carPrice').html(result.carPrice);
					$('#ajxMsg').html(title + result.msgCart);
					
					showPopUp();
				}, 1000);
			}
        }
    });
});


$(document).on('click', '.checkoutProcess', function() {
	$.ajax({
        type: "POST",
        async: false,
        dataType: "json",
        url: site_url+'addtocartmainweb.php',
        data: {
            check_cart: 1
        },
        success: function(result) {
			if(result.p_count == 0){
				swal({
				  buttons: false,
				  title:'Error',
				  html: 'No products in cart',
				  timer: 3000,
				  closeOnConfirm: false
				});
			}
			else{
				window.location.href = site_url+'shop/checkout';
			}
            
        }
    });
});
$(document).on('change', '.loadBrands', function() {
	var catId = $(this).val();
	$.ajax({
        type: "POST",
        async: false,
        dataType: "json",
        url: site_url+'include/ajax/modules/get_brands.php',
        data: {
            catId: catId
        },
        success: function(result) {
			$('#brand').html(result.html);
        }
    });
});
$(window).on('load', function() {
   //$("#cover").hide();
});
var body = document.getElementsByTagName('body')[0];
var removeLoading = function() {
	// In a production application you would remove the loading class when your
	// application is initialized and ready to go.  Here we just artificially wait
	// 3 seconds before removing the class.
	setTimeout(function() {
		body.className = body.className.replace(/loading/, '');
	}, 2000);
};
$(document).on('click', '.removeCartAjx', function() {
    $("body").addClass("loading");
    var id = $(this).attr('data-id');
	var title = $(this).attr('data-title');
    $.ajax({
        type: "POST",
        async: false,
        dataType: "json",
        url: site_url+'removefromcart.php',
        data: {
            id: id,
            type: 1
        },
        success: function(result) {
            $('.vincent_cart_item_counter').html(result.p_count);
            $('.carPrice').html(result.carPrice);
            $('#ajxMsg').html(title + ' has been removed.');
            $('#p_'+result.productId).fadeOut('slow');
            showPopUp();
            $("body").removeClass("loading");
			setTimeout(function(){
				location.reload();
			},1000);
			
        }
    });
});
$(document).on('click', '.removeCartAjxStore', function() {
    $('body').addClass('bodyOpacity');
	$('.ring').removeClass('d-none');
			
    var id = $(this).attr('data-id');
	var title = $(this).attr('data-title');
    $.ajax({
        type: "POST",
        async: false,
        dataType: "json",
        url: site_url+'removefromcartstore.php',
        data: {
            id: id,
            type: 1,
            isRedirect: 1,
			storeId : $('#txtCustomerId').val()
        },
        success: function(result) {
			
			setTimeout(function(){ 
				$('.vincent_cart_item_counter').html(result.p_count);
				$('.carPrice').html(result.carPrice);
				$('#ajxMsg').html(title + ' has been removed.');
				$('.pCart_'+result.productId).fadeOut('slow');
				$('#p_'+result.productId).fadeOut('slow');
				$("input[name='shippingType']:checked").change();

				showPopUp();
				
				if(result.p_count < 1){
					$('.cart-image').removeClass('d-none');
					$('.checkOut').html('Your cart is empty');
				}
				else{
					$('.cart-image').addClass('d-none');
					$('.checkOut').html('Proceed to checkout');
				}
				$('body').removeClass('bodyOpacity');
				$('.ring').addClass('d-none');
				
				if(result.isRedirect == 1){
					location.reload();
				}
				
				if(result.p_count < 1){
					$('.cart-image').removeClass('d-none');
					$('.checkOut').html('Your cart is empty');
				}
				else{
					$('.cart-image').addClass('d-none');
					$('.checkOut').html('Proceed to checkout');
				}
				
				// $(".microtip").microtip({
				//   bg: true, // Set to false to remove .bg class, gradient background, rounded corners and dropdown
				//   attr: 'title', // The tooltip text will be read from this attribute
				//   position: 'top', // Set to 'top' to position the tooltip above the element
				//   textColor: '', // Override the default text color (specified in CSS file)
				//   offset: 8 // Amount in pixels tooltip should be offset from the element
				// });
				
			}, 1500);
						
        }
    });
});
$(document).on('click', '.checkOut', function() {
	
    $('body').addClass('bodyOpacity');
	$('.ring').removeClass('d-none');
			
    var id = $(this).attr('data-id');
    var url = $(this).attr('data-url');
	
    $.ajax({
        type: "POST",
        async: false,
        dataType: "json",
        url: site_url+'check_store_orderprocess.php',
        data: {
            id: id,
            storeUrl: url
        },
        success: function(result) {
			
			$('body').removeClass('bodyOpacity');
			$('.ring').addClass('d-none');	
			
			if(result.allow != 1 && result.loginRequired != 1){
				swal({
				  title: result.tittle,
				  text: result.message,
				  timer: 3000,
				  type: 'warning',
				  showCancelButton: false,
				  showConfirmButton: false
				})
			}
			if(result.loginRequired == 1){
				window.location.href = result.url;
				
			}
			if(result.allow == 1){
				window.location.href = result.url;	
			}
		}
    });
});
/* $(document).on('click', '.noStoreItemsInCart', function() {
   swal({
	  title: 'Empty Cart',
	  text: "Please select products to process.",
	  timer: 2000000,
	  type: 'warning',
	  showCancelButton: false,
	  showConfirmButton: false
	})
}); */
$(document).on('click', '.cartQtyPlus , .cartQtyMinus', function() {
    var id = $(this).attr('data-id');
    var type = $(this).attr('data-type');
    var store = $(this).attr('data-store');
    var qty = $("input[name=qty-input-"+id+"]").val();;
	
    $.ajax({
        type: "POST",
        async: false,
        dataType: "json",
        url: site_url+'quantitymanagefromcart.php',
        data: {
            id: id,
            qty: qty,
            type: type,
            store: store
        },
        success: function(result) {
            $('.vincent_cart_item_counter').html(result.p_count);
            $('.productPrice').html(result.productPrice);
            $('.carPrice').html(result.carPrice);
        }
    });
});
$(document).on('click', '.checkWhoPlaceOrder , .cartQtyMinus', function() {
    var order_id = $(this).attr('data-order');
    var type = $(this).attr('data-type');
   
    $.ajax({
        type: "POST",
        async: false,
        dataType: "json",
        url: site_url+'include/ajax/modules/check_order_details_for_msgs.php',
        data: {
            order_id: order_id,
            type: type
        },
        success: function(result) {
           window.location.href = result.url;
        }
    });
});
$(function() {
    $(".datepicker").datepicker({
        dateFormat: 'yy-mm-dd'
    });
});
function incrementValue(e) {
    e.preventDefault();
    var fieldName = $(e.target).data('field');
    var parent = $(e.target).closest('div');
    var currentVal = parseInt(parent.find('input[name=' + fieldName + ']').val(), 10);
    if (!isNaN(currentVal)) {
        parent.find('input[name=' + fieldName + ']').val(currentVal + 1);
    } else {
        parent.find('input[name=' + fieldName + ']').val(0);
    }
}
function decrementValue(e) {
    e.preventDefault();
    var fieldName = $(e.target).data('field');
    var parent = $(e.target).closest('div');
    var currentVal = parseInt(parent.find('input[name=' + fieldName + ']').val(), 10);
    if (!isNaN(currentVal) && currentVal > 0) {
        parent.find('input[name=' + fieldName + ']').val(currentVal - 1);
    } else {
        parent.find('input[name=' + fieldName + ']').val(0);
    }
}
$('.input-group').on('click', '.button-plus', function(e) {
    incrementValue(e);
});
$('.input-group').on('click', '.button-minus', function(e) {
    decrementValue(e);
});


$(document).ready(function() {
    //$("body").removeClass("loading");
	removeLoading();
	
    /*
     *  Simple image gallery. Uses default settings
     */
    $('.fancybox').fancybox();
    /*
     *  Different effects
     */
});
$(document).ready(function() {
    $(".alert").click(function() {
        $(this).find(".little-list").slideToggle();
    });
    $(".alert-close").click(function() {
        $(this).parent().parent().fadeOut();
    });
});
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        document.querySelector(this.getAttribute('href')).scrollIntoView({
            behavior: 'smooth'
        });
    });
});
$(window).scroll(function() {
    var scroll = $(window).scrollTop();
    //>=, not <=
    if (scroll >= 90) {
        //clearHeader, not clearheader - caps H
        $(".bg-light-green").addClass("sticky-header");
    } else {
        //clearHeader, not clearheader - caps H
        $(".bg-light-green").removeClass("sticky-header");
    }
});
$(document).ready(function($) {
    // Declare the body variable
    var $body = $("body");
    // Function that shows and hides the sidebar cart
    /*
	$(".cart-button, .close-button, #sidebar-cart-curtain").click(function(e) {
        e.preventDefault();
        // Add the show-sidebar-cart class to the body tag
        $body.toggleClass("show-sidebar-cart");
        // Check if the sidebar curtain is visible
        if ($("#sidebar-cart-curtain").is(":visible")) {
            // Hide the curtain
            $("#sidebar-cart-curtain").fadeOut(500);
        } else {
            // Show the curtain
            $("#sidebar-cart-curtain").fadeIn(500);
        }
    });
	*/
	
    // Function that adds or subtracts quantity when a 
    // plus or minus button is clicked
    $body.on('click', '.plus-button, .minus-button', function() {
        // Get quanitity input values
        var qty = $(this).closest('.qty').find('.qty-input');
        var val = parseFloat(qty.val());
        var max = parseFloat(qty.attr('max'));
        var min = parseFloat(qty.attr('min'));
        var step = parseFloat(qty.attr('step'));
        // Check which button is clicked
        if ($(this).is('.plus-button')) {
            // Increase the value
            qty.val(val + step);
        } else {
            // Check if minimum button is clicked and that value is 
            // >= to the minimum required
            if (min && min >= val) {
                // Do nothing because value is the minimum required
                qty.val(min);
            } else if (val > 0) {
                // Subtract the value
                qty.val(val - step);
            }
        }
    });
});

$( document ).ready(function() {
	//alert( "ready!" );
	function setCookie(cname, cvalue, exdays) {
		var d = new Date();
		d.setTime(d.getTime() + (exdays*24*60*60*1000));
		var expires = "expires="+ d.toUTCString();
		document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
	}
	function getCookie(cname) {
		var name = cname + "=";
		var decodedCookie = decodeURIComponent(document.cookie);
		var ca = decodedCookie.split(';');
		for(var i = 0; i <ca.length; i++) {
			var c = ca[i];
			while (c.charAt(0) == ' ') {
				c = c.substring(1);
			}
			if (c.indexOf(name) == 0) {
				return c.substring(name.length, c.length);
			}
		}
		return "";
	}
	
	if ($('PopupBox').length){
		var modal = document.getElementById('PopupBox');
		var btn = document.getElementById("myBtn");
		var span = document.getElementsByClassName("closePopUp")[0];
		var jonNowLink=document.getElementById("jonNowLink");
		
		btn.onclick = function() {
			modal.style.display = "block";
		}
		span.onclick = function() {
			modal.style.display = "none";
			//setCookie('telgram','yes','1000');
		}
		jonNowLink.onclick = function() {
			modal.style.display = "none";
			setCookie('telgram','yes','100');
		}
		window.onclick = function(event) {
			if (event.target == modal) {
				// modal.style.display = "none";
			}
		}
		var cName = getCookie("telgram");
		//alert(cName);
		if (cName == "") {
			modal.style.display = "block";
			setTimeout(function(){
				$("#closePopUp").show();

			},10000);
		}
	}

});

function trimSpaces(){
	s = document.getElementById("textString").value;
	s = s.replace(/(^\s*)|(\s*$)/gi,"");
	s = s.replace(/[ ]{2,}/gi," ");
	s = s.replace(/\n /,"\n");
	document.getElementById("textString").value = s;
}