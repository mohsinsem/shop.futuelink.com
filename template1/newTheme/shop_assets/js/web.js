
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
		
		$(document).on('click','.loadMore',function (){	
			
			$('body').addClass('bodyOpacity');
			$('.ring').removeClass('d-none');
			
			  var row = Number($('#row').val());
			  var count = Number($('#postCount').val());
			  var limit = 10;
			  row = row + limit;
			  $('#row').val(row);
			  
			//do something
			$.ajax({
				type: "POST",
				async: false,
				dataType: 'JSON',
				url: get_store_product,
				data: {text: $input.val() , customerId: $('#txtCustomerId').val(), type: 'load_more' , 'row':row},
				success: function (response) {
					
					setTimeout(function(){ 
						$('body').removeClass('bodyOpacity');
						$('.ring').addClass('d-none');
					}, 1500);
					
					if(response.status == 1){
						
						$(response.html).insertAfter('.clickable:last')
						//$('.storeProducts').insertAfter($('[id^="NextElement"]').last());html(response.html);
						
						setTimeout(function(){ 
							$(".zoomImg").elevateZoom({easing : true});
						}, 1500);
						
						setTimeout(function(){ 
							$(".microtip").microtip({
							  bg: true, // Set to false to remove .bg class, gradient background, rounded corners and dropdown
							  attr: 'title', // The tooltip text will be read from this attribute
							  position: 'top', // Set to 'top' to position the tooltip above the element
							  textColor: '', // Override the default text color (specified in CSS file)
							  offset: 8 // Amount in pixels tooltip should be offset from the element
							});
						}, 500);
						
					}
					else{
						$('#loadMore').fadeOut('slow');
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