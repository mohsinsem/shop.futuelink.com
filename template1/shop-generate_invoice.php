<? 
$THEME = 1;
include "template$THEME/shop-header-client.php";
$CUST_CH_114 = 'Phone no'; 
$currency = '$';

?>

<link rel="stylesheet" href="<? echo $BASE_URL; ?>libraries/country_plugin/build/css/intlTelInput.css">
<link rel="stylesheet" href="<? echo $BASE_URL; ?>libraries/country_plugin/build/css/demo.css">
<link href="https://www.jqueryscript.net/css/jquerysctipttop.css?0925" rel="stylesheet" type="text/css">
<style>	 
	.iti{
		display: block !important;
	}
	.iti__selected-flag{
		height: 54px !important;
	}
	#sidebar ul li a span{
		font-size: 15.5px !important;
	}
	#sidebar ul li a i {
		font-size: 1.5em !important;
	}
	@media screen and (max-width:1400px){
	  .iti__selected-flag{
    		height: 39px !important;
    	}  
	}
</style>	 
<div class="content-body">
   <!-- row -->
	<div class="container-fluid">
		  <div class="row">
			 <div class="col-lg-12">
				<div class="">
					<div class="row">
						<div class="col-12">
						  <div class="card">
							<div class="card-header card-header-custom">
							  <h4 class="card-title">Customer Information 
								<a href="<? echo $BASE_URL; ?>shop-bulkinvoices.php" class="btn btn-primary resp_btn mt-md-0 mt-2 generateInvoice">Bulk Import Invoice</a>
							  </h4>
							</div>
							<div class="card-body">
							<form id="invoice_generator" action="<? echo $BASE_URL; ?>shop-generate_invoice.php" method="post">
							  <div class="row form-material">
								<div class="col-xl-3 col-xxl-6 col-md-6 mb-3">
								  <label>First Name*</label>
								  <input type="text" class="form-control" placeholder="First Name" name="fName" id="fName" required>
								  <input type="hidden" class="form-control" name="price" id="price">
								  <input type="hidden" class="form-control" name="discountprice" id="discountprice" value="0">
								  <input type="hidden" class="form-control" name="discountreason" id="discountreason" value="">
								  
								</div>
								<div class="col-xl-3 col-xxl-6 col-md-6 mb-3">
								  <label>Last Name*</label>
								  <input type="text" id="lName" class="form-control" name="lName" placeholder="Last Name">
								</div>
								<div class="col-xl-3 col-xxl-6 col-md-6 mb-3">
								  <label>Email*</label>
								  <input class="form-control" id="email" name="email" placeholder="Email">
								</div>
								<div class="col-xl-3 col-xxl-6 col-md-6">
								  <label>Phone No*</label>
								  <input name="code" id="code" type="hidden" value=""/>
								  <input type="number" class="form-control" name="phone" placeholder="+1 702 123 4567" id="phone">
								</div>
								
								<div class="col-xl-3 col-xxl-6 col-md-6 mb-3">
								  <label>Address*</label>
								  <input class="form-control" id="address" name="address" placeholder="Address">
								</div>
								<div class="col-xl-3 col-xxl-6 col-md-6 mb-3">
								  <label>City*</label>
								  <input class="form-control" id="city" name="city" placeholder="City">
								</div>
								<div class="col-xl-3 col-xxl-6 col-md-6 mb-3">
								  <label>Country* </label>
								   <select class="form-control" name="country" required>
									<option value="">Please Select Country</option>
									<? FillCombo('', 'SELECT ISO AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>
									</select> 
								</div>
							  </div>
							  
								<div class="" style="margin-top: 30px;">
								  <h4 class="card-title">Product Information</h4>
								</div>
								
								<div class="input_fields_wrap">
									<div class="removableDiv row form-material">
										  <div class="col-xl-3 col-xxl-6 col-md-3 mb-3 ">
											<h5 class="text-purple"><strong class="strong-font">Description</strong></h5>
											<div class="ml-2"><input class="form-control" type="text" name="itmDesc[]" Placeholder="Item Description"></div>
										  </div>
										  <div class="col-xl-3 col-xxl-2 col-md-3 mb-3 ">
											<h5 class="text-purple"><strong class="strong-font">Quantity</strong></h5>
											<div class="ml-2"><input class="form-control itmQuant" value="1" type="text" name="itmQuant[]" Placeholder="Item Quantity"></div>
										  </div>
										  <div class="col-xl-3 col-xxl-2 col-md-3 mb-3 ">
											<h5 class="text-purple"><strong class="strong-font">Price	</strong></h5>
											<div class="ml-2"><input class="form-control itmPrice" type="text" name="itmPrice[]" Placeholder="Item Price"></div>
										  </div>
										  <div class="col-xl-3 col-xxl-2 col-md-3 mb-3 text-center">
											<h5 class="text-purple text-center"><strong class="strong-font">Action	</strong></h5>
											<button class="add_field_button text-center btn btn-primary mt-2">Add More</button>
										  </div>
									</div>

								</div>
															  	    <div class="row">
							  	        <div class="col-md-6 ml-auto">
							  	            <table class="table align-right table-bordered">   
        										<tbody>
        											
        											<tr>
        												<td style=" background: aliceblue; color: #1eaae7; border: 1px solid #e0d3d3; "><div align="right"><b>Sub Total:</b></div></td>
        												<td style=" background: aliceblue; color: #1eaae7; border: 1px solid #e0d3d3;" align="right" width="96px"><strong>$<span class="subTotalAmountHtml">0.00</span></strong></td>
        											</tr>
        											<tr>
        												<td style=" background: aliceblue; color: #1eaae7; border: 1px solid #e0d3d3; "><div align="right"><b>Discount:</b></div></td>
        												<td style=" background: aliceblue; color: #1eaae7; border: 1px solid #e0d3d3;" align="right" width="96px"><strong>$<span class="discountAmountHtml">0.00</span></strong></td>
        											</tr>
        											
        											<tr>
        												<td style=" background: aliceblue; color: #1eaae7; border: 1px solid #e0d3d3; "><div align="right"><b>Grand Total:</b></div></td>
        												<td style=" background: aliceblue; color: #1eaae7; border: 1px solid #e0d3d3;" align="right" width="96px"><strong>$<span class="totalAmount">0.00</span></strong></td>
        											</tr>
        											<tr>
        												<td colspan="2" class="text-lg-right text-center">
            												<button type="button" class="btn btn-warning resp_btn mr-2" style="width: 150px" data-toggle="modal" data-target="#myModalDiscount">Add Discount</button>
        												    <button type="submit" class="btn btn-primary resp_btn generateInvoice mt-md-0 mt-2">Generate Invoice</button>
        												</td>
        											</tr>
        										</tbody>
        									</table>
							  	        </div>
							  	    </div>
							    </form>	
							</div>
						  </div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- Trigger the modal with a button -->

<!-- Modal -->
<div id="myModalDiscount" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Add Discount</h4>
      </div>
      <div class="modal-body" style="padding: 0px;">
		<form id="discount_form" action="" method="post">
			<div class="col-xl-12 col-xxl-12 col-md-12 ">
				<label>Dicount Amount ($)</label>
				<div><input class="form-control" type="text" name="discountAmount" id="discountAmount" Placeholder="Dicount Amount ($)"></div>
			</div>
			<br/>
			<div class="col-xl-12 col-xxl-12 col-md-12 ">
				<label>Dicount Reason</label>
				<div><input class="form-control" type="text" name="discountReason" id="discountReason" Placeholder="Dicount Reason"></div>
			</div>
			
			<div class="col-xl-12 col-xxl-12 col-md-12 text-center" style="margin: 20px; 5px;">
				<button type="submit" class="btn btn-primary">Add Discount</button>
			</div>
			
			
		</form>	
      </div>

    </div>

  </div>
</div>

<div class="modal fade links_modal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg">
	<div class="modal-content">
	  <div class="modal-header">
		<h5 class="modal-title title"> </h5>
		<button type="button" class="close" data-dismiss="modal"><span>&times;</span>
		</button>
	  </div>
	  <div class="modal-body text"  style="padding: 0px">
			
	  </div>
	</div>
  </div>
</div>
<input type="text" class="form-control" name="invoiceLink" id="invoiceLink" style="border: 1px solid #fff; color: #fff;">


<!-- REQUIRED CDN  -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"
        integrity="sha512-DNeDhsl+FWnx5B1EQzsayHMyP6Xl/Mg+vcnFPXGNjUZrW28hQaa1+A4qL9M+AiOMmkAhKAWYHh1a+t6qxthzUw=="
        crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.min.css"
	integrity="sha512-yye/u0ehQsrVrfSd6biT17t39Rg9kNc+vENcCXZuMz2a+LWFGvXUnYuWUW6pbfYj1jcBb/C39UZw2ciQvwDDvg=="
	crossorigin="anonymous" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
	integrity="sha512-BNZ1x39RMH+UYylOW419beaGO0wqdSkO7pi1rYDYco9OL3uvXaC/GTqA5O4CVK2j4K9ZkoDNSSHVkEQKkgwdiw=="
	crossorigin="anonymous"></script>
	
<script>

var input = document.querySelector("#phone");
window.intlTelInput(input, {
	separateDialCode: true,
	nationalMode:true,
	customPlaceholder: function (
		selectedCountryPlaceholder,
		selectedCountryData
	) {
		$('#code').val(selectedCountryData.dialCode);
		return "e.g. " + selectedCountryPlaceholder;
	},
});
</script>

<? include "template$THEME/shop-footer-client.php";  ?>

<link rel="stylesheet" href="<? echo $BASE_URL;?>template1/vendor/sweetalert2/dist/sweetalert2.min.css">
<link rel="stylesheet" href="<? echo $BASE_URL;?>libraries/whatsapp/floating-wpp.css">
<script type="text/javascript" src="<? echo $BASE_URL;?>libraries/whatsapp/floating-wpp.js"></script>
<script src="<? echo $BASE_URL;?>template1/vendor/sweetalert2/dist/sweetalert2.min.js" type="text/javascript"></script>
	
<script type="text/javascript">
$(document).ready(function() {
	var max_fields      = 10; //maximum input boxes allowed
	var wrapper   		= $(".input_fields_wrap"); //Fields wrapper
	var add_button      = $(".add_field_button"); //Add button ID
	
	var x = 1; //initlal text box count
	$(add_button).click(function(e){ //on add input button click
		e.preventDefault();
		if(x < max_fields){ //max input box allowed
			x++; //text box increment
			
			$(wrapper).append('<div class="removableDiv row form-material "> <div class="col-xl-3 col-xxl-6 col-md-3 mb-3 "> <div class="ml-2"><input class="form-control" type="text" name="itmDesc[]" Placeholder="Item Description"></div> </div> <div class="col-xl-3 col-xxl-2 col-md-3 mb-3 "> <div class="ml-2"><input class="form-control itmQuant" type="text" name="itmQuant[]" value="1" Placeholder="Item Quantity"></div> </div> <div class="col-xl-3 col-xxl-2 col-md-3 mb-3 "><div class="ml-2"><input class="form-control itmPrice" type="text" name="itmPrice[]"  Placeholder="Item Price"></div> </div> <div class="col-xl-3 col-xxl-2 col-md-3 mb-3 text-center "><button class="add_field_button text-center btn btn-danger remove_field">Remove</button> </div> </div>'); //add input box
		}
	});
	
	$(wrapper).on("click",".remove_field", function(e){ //user click on remove text
		e.preventDefault(); $(this).parent().parent('div').remove(); x--;
	})
});


$('#invoice_generator').validate({
	rules: {
		fName: {
			required: true,
			lettersonly: true
		},
		lName: {
			required: true,
			lettersonly: true
		},
		phone: {
			required: true
		},
		email: {
			required: true
		},
		address: "required",
		city: "required",
		country: "required"
	},
	messages: {
		fName: {
			required: "<span class='error_msg'>Please enter first name</span>",
			lettersonly: "<span class='error_msg'>Letters only</span>"
		},
		lName: {
			required: "<span class='error_msg'>Please enter last name</span>",
			lettersonly: "<span class='error_msg'>Letters only</span>"
		},
		phone: {
			required: "<span class='error_msg'>Please enter contact no</span>"
		},
		email: {
			required: "<span class='error_msg'>Please enter email</span>"
		},
		address: "<span class='error_msg'>Please enter address</span>",
		city: "<span class='error_msg'>Please select city</span>",
		country: "<span class='error_msg'>Please select country</span>"
	},
    submitHandler: function(form) {
		$('#code').val($('.iti__selected-dial-code').html());
        $.ajax({
            url: form.action,
            type: form.method,
            data: $(form).serialize(),
            dataType: 'JSON',
            success: function(response) {
				if(response.status == 0){
					swal({
					  buttons: false,
					  title:response.title,
					  html: response.message,
					  timer: 5000,
					  closeOnConfirm: false
					});
				}
				else{
					
					$('#invoiceLink').val(response.url);
					var phone = response.phone;
					var link_url = response.url;
					var name = response.name;
					
					swal({
					  buttons: true,
					  type:'success',
					  title:response.title,
					  html: response.message,
					  timer: 5000000,
					  closeOnConfirm: true
					}).then(function(isConfirm) {
					  if (isConfirm) {
						location.reload();
					  }
					});
					
					$(function () {
						$('#myButton').floatingWhatsApp({
							phone: phone,
							popupMessage: 'Invoice Link Share?',
							message: "Hi "+name+", Please pay the invoice. " + link_url,
							showPopup: false,
							showOnIE: false,
							headerTitle: 'Welcome!',
							headerColor: '#148abe',
							backgroundColor: '#148abe',
							buttonImage: '<img src="https://img.icons8.com/color/2x/whatsapp.png" />'
						});
					});
				}
            }            
        });
    }
});



$(document).ready(function() {
$('#discount_form').validate({
	rules: {
		discountAmount: "required"
	},
	messages: {
		discountAmount: {
			required: "<span class='error_msg'>Please enter discount amount</span>"
		}
	},
    submitHandler: function(form) {
        var dprice = $('#discountAmount').val();
        var dreason = $('#discountReason').val();
		
		var price = $('#price').val();
		
		$('#discountprice').val(dprice);
		$('#discountreason').val(dreason);
		
		$('.discountAmountHtml').html(dprice);
		$('#price').val(price-dprice)
		$('.totalAmount').html(price-dprice);
		
		$('#myModalDiscount').modal('hide');
    }
});
});


jQuery.validator.addMethod("lettersonly", function (value, element) {
	return this.optional(element) || /^[\u0600-\u065F\u066A-\u06EF\u06FA-\u06FFa-zA-Z]+[\u0600-\u065F\u066A-\u06EF\u06FA-\u06FFa-zA-Z-_ ]*$/.test(value);
});
jQuery.validator.addMethod("regex", function (value, element) {
	return this.optional(element) || /^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,4}\b$/i.test(value);
});
 $(document).ready(function(){
	 $(document).on('keyup','.itmQuant , .itmPrice',function (){ 
		var dprice = $('#discountprice').val();
		
		var Array1 = $("input[name^='itmQuant']").map(function (idx, ele) {
		   return $(ele).val();
		}).get();
		var Array2 = $("input[name^='itmPrice']").map(function (idx, ele) {
		   return $(ele).val();
		}).get();
		
		var Array1 = Array1.toString().split(",");
		var Array2 = Array2.toString().split(",");
		
		let sum = 0;
	    for(let i=0; i < Array1.length; i++) {
		  const product = (Array1[i] * Array2[i]);
		  sum += product;
	    };
		$('.subTotalAmountHtml').html(sum.toFixed(2));
		$('.totalAmount').html(sum.toFixed(2) - dprice);
		$('#price').val(sum.toFixed(2) - dprice);
	 });
	 
	 $(document).on('click','.remove_field',function (){ 
		
		var dprice = $('#discountprice').val();	
		var Array1 = $("input[name^='itmQuant']").map(function (idx, ele) {
		   return $(ele).val();
		}).get();
		var Array2 = $("input[name^='itmPrice']").map(function (idx, ele) {
		   return $(ele).val();
		}).get();
		
		var Array1 = Array1.toString().split(",");
		var Array2 = Array2.toString().split(",");
		
		let sum = 0;
	    for(let i=0; i < Array1.length; i++) {
		  const product = (Array1[i] * Array2[i]);
		  sum += product;
	    };
		$('.subTotalAmountHtml').html(sum.toFixed(2));
		$('.totalAmount').html(sum.toFixed(2) - dprice);
		$('#price').val(sum.toFixed(2) - dprice);
	 });
 });
 
 $(".itmQuant, .itmPrice").on("input", function(evt) {
   var self = $(this);
   self.val(self.val().replace(/[^0-9\.]/g, ''));
   if ((evt.which != 46 || self.val().indexOf('.') != -1) && (evt.which < 48 || evt.which > 57)) 
   {
     evt.preventDefault();
   }
 });
 
   $(".itmQuant, .itmPrice").on("input", function(evt) {
     if (e.which === 13) {
         alert('ENTER WAS PRESSED');
     }
 });
 
 $(document).on('click','.swal2-confirm',function (){
	 location.reload();
 });
 $(document).on('click','.copy',function (){
	 var copyText = document.getElementById("invoiceLink");
	  /* Select the text field */
	  copyText.select();
	  copyText.setSelectionRange(0, 99999); /* For mobile devices */
	  /* Copy the text inside the text field */
	  document.execCommand("copy");
	  /* Alert the copied text */
	  alert("Copied the text: " + copyText.value);
 });
 
 $(document).on('click','.emailInvoice',function (){
	 var url = $(this).attr('data-url');
	 $.ajax({
		url: '<?php echo $BASE_URL.'shop-generate_invoice.php'; ?>',
		type: "POST",
		data: { url : url },
		dataType: 'JSON',
		success: function(response) {
			if(response.status == 1){
				swal({
				  buttons: true,
				  type:'success',
				  title:response.title,
				  html: response.message,
				  timer: 5000000,
				  closeOnConfirm: true
				}).then(function(isConfirm) {
				  if (isConfirm) {
					location.reload();
				  }
				});
			}
		}            
	});
 });
</script>
