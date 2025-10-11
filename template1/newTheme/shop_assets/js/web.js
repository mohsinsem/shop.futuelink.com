
$(document).on('click','.storeProductCopy',function (){		 
  var pId = $(this).attr('data-id');
  var title = $(this).attr('data-title');
  var slug = $(this).attr('data-slug');

  var urlToCopy = storeUrl+'/'+slug;

  // Create a temporary input element
  var tempInput = $('<input>');
  $('body').append(tempInput);

  // Set the input value to the URL
  tempInput.val(urlToCopy).select();

  // Execute the copy command
  document.execCommand('copy');

  // Remove the temporary input element
  tempInput.remove();

  // Provide feedback to the user (you can customize this part)
  //alert('URL copied to clipboard: ' + storeUrl+'?id='+pId);
  
 //alert('URL copied to clipboard: ' + urlToCopy);
  
   swal({
	  title: 'Service '+title+' has been copied',
	  text: "you can share the URL with your friends " + urlToCopy,
	  timer: 4000,
	  type: 'success',
	  showCancelButton: false,
	  showConfirmButton: true
	})	
	
  
});

$(document).on('click','.checkoutProcessStore',function (){	
	$('body').addClass('bodyOpacity');
	$('.ring').removeClass('d-none');
	
	window.location.href = storeUrl+'/storecheckout'
});

$(".zoomImg").elevateZoom({easing : true});

if(isRedirect != 1){
	//store the element
	var $cache = $('.my-sticky-element');

	//store the initial position of the element
	var vTop = $cache.offset().top - parseFloat($cache.css('margin-top').replace(/auto/, 0));
	$(window).scroll(function (event) {
	// what the y position of the scroll is
	var y = $(this).scrollTop();

	// whether that's below the form
	if (y >= vTop) {
	  // if so, ad the fixed class
	  $cache.addClass('stuck');
	} else {
	  // otherwise remove it
	  $cache.removeClass('stuck');
	}
	});

}

var daysLeft = 1;
if(daysLeft > 0){
	
  //setup before functions
	var typingTimer;                //timer identifier
	var doneTypingInterval = 500;  //time in ms, 5 second for example
	var $input = $('#txtStoreProdSearch');

	//on keyup, start the countdown
	$input.on('keyup', function () {
	  clearTimeout(typingTimer);
	  typingTimer = setTimeout(doneTyping, doneTypingInterval);
	});

	//on keydown, clear the countdown 
	$input.on('keydown', function () {
	  clearTimeout(typingTimer);
	});

	//user is "finished typing," do something
	function doneTyping () {
		
	   $('body').addClass('bodyOpacity');
	   $('.ring').removeClass('d-none');
	  //do something
		$.ajax({
			type: "POST",
			async: false,
			dataType: 'JSON',
			url: get_store_product,
			data: {text: $input.val() , customerId: $('#txtCustomerId').val(), type: 'search'},
			success: function (response) {
				
				setTimeout(function(){ 
					$('body').removeClass('bodyOpacity');
					$('.ring').addClass('d-none');
				}, 1000);
				
				if(response.status == 1){
					if(response.countStoreServices < 10){
						$('#loadMore').fadeOut('slow');
					}
					else{
						$('#loadMore').fadeIn('slow');
					}
					$('.storeProducts').html(response.html);
					
					setTimeout(function(){ 
						$(".zoomImg").elevateZoom({easing : true});
					}, 1500);
					
				}
				else{
					swal({
					  title: 'Sorry',
					  text: "No Products Found",
					  timer: 2000,
					  type: 'warning',
					  showCancelButton: false,
					  showConfirmButton: false
					}).then(
					  function () {},
					  // handling the promise rejection
					  function (dismiss) {
						if (dismiss === 'timer') {
						  //console.log('I was closed by the timer')
						}
					  }
					)
				}
			}
		});
	}
	
	if(isRedirect != 1){
		
		$(document).ready(function () {
		 $('.loadMore').css('opacity', '0');	
		let isLoading = false;
		let limit = 10;

		$(window).on("scroll", function () {
			if (isLoading) return;

			// Always get the current 2nd last item
			let $secondLast = $(".clickable").eq($(".clickable").length - 2);

			if ($secondLast.length) {
				let elementTop = $secondLast.offset().top;
				let windowBottom = $(window).scrollTop() + $(window).height();

				// If the 2nd last element is visible
				if (windowBottom >= elementTop) {
					isLoading = true;

					$('body').addClass('bodyOpacity');
					$('.ring').removeClass('d-none');

					var row = Number($('#row').val());
					var count = Number($('#postCount').val());
					row = row + limit;
					$('#row').val(row);

					$.ajax({
						type: "POST",
						dataType: "JSON",
						url: get_store_product,
						data: {
							text: $input.val(),
							customerId: $('#txtCustomerId').val(),
							ctId: $('#txtCatId').val(),
							brId: $('#txtBrandId').val(),
							type: "load_more",
							row: row
						},
						success: function (response) {
							setTimeout(function () {
								$('body').removeClass('bodyOpacity');
								$('.ring').addClass('d-none');
							}, 1500);

							if (response.status == 1) {
								$(response.html).insertAfter('.clickable:last');

								// re-init zoom
								setTimeout(function () {
									$(".zoomImg").elevateZoom({ easing: true });
								}, 1500);

								// re-init tooltips
								setTimeout(function () {
									$(".microtip").microtip({
										bg: true,
										attr: 'title',
										position: 'top',
										textColor: '',
										offset: 8
									});
								}, 500);

								isLoading = false; // ✅ reset so next scroll can load
							} else {
								$('#loadMore').fadeOut('slow');
								isLoading = true; // ✅ block further loads
							}
						},
						error: function () {
							$('body').removeClass('bodyOpacity');
							$('.ring').addClass('d-none');
							isLoading = false;
						}
					});
				}
			}
		});
	});
		
	}
  }
  else{
	  
	/* swal({
	  title: 'Disabled',
	  text: "Store is temporary disabled.",
	  timer: 2000000,
	  type: 'warning',
	  showCancelButton: false,
	  showConfirmButton: false
	})	 */
	
  }
  
  /* if(isDisable == 1){
	  swal({
	  title: 'Disabled',
	  text: "Store is temporary disabled.",
	  timer: 2000000,
	  type: 'warning',
	  showCancelButton: false,
	  showConfirmButton: false
	})
  } */


$(window).on("scroll", function () {
    if ($(this).scrollTop() > 100) { // scroll position (px)
        $(".sidebar").addClass("sticky");
    } else {
        $(".sidebar").removeClass("sticky");
    }
});

// $(document).ready(function () {
//     $('.loadMore').css('opacity', '0').trigger('click');

//     let isLoading = false;

//     $(window).on("scroll", function () {
//         if (isLoading) return;

//         // 🔑 Always recalculate the 2nd last item on scroll
//         let $secondLast = $(".clickable").eq($(".clickable").length - 2);

//         if ($secondLast.length) {
//             let elementTop = $secondLast.offset().top;
//             let windowBottom = $(window).scrollTop() + $(window).height();

//             // If the 2nd last element is visible
//             if (windowBottom >= elementTop) {
//                 console.log("Reached 2nd last div");
//                 isLoading = true;

//                 $('.loadMore').trigger('click');
//             }
//         }
//     });

//     // ✅ Reset isLoading AFTER new records are appended
//     $(document).ajaxComplete(function () {
//         isLoading = false; // allow scroll to trigger again
//     });
// });