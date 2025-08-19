<?

include 'header.php';

$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$statusId = 0;
$message = '';

if(isset($_POST['url'])) { 
	
	$url = $_POST['url'];
	$urlExplode = explode('f=',$url);
	$invId = base64_decode($urlExplode[1]);
	
	$rs = $objDBCD14->queryUniqueObject("SELECT FirstName,LastName,PayerEmail FROM tbl_gf_order_payments A WHERE OrderPaymentId = '$invId' AND PaymentStatus = 1");
	
	$name = $rs->FirstName . ' ' . $rs->LastName;
	$email = $rs->PayerEmail;
	customInvoiceEmail($email,$name,$invId,$objDBCD14,$BASE_URL);
	
	$data['status'] = 1;
	$data['title'] = 'Email';
	$data['message'] = 'Email has been sent to customer';
	$data['status'] = 1;
	
	echo json_encode($data);
	exit;
	
}
include 'bckdmenu.php'; ?>
<style>	 
	.iti{
		display: block !important;
	}
</style>	
<link rel="stylesheet" href="../libraries/country_plugin/build/css/intlTelInput.css">
<link rel="stylesheet" href="../libraries/country_plugin/build/css/demo.css">
<link href="https://www.jqueryscript.net/css/jquerysctipttop.css?0925" rel="stylesheet" type="text/css">
<style>
	.form-control{
		margin-bottom: 10px;
	}
	.frmSearch {border: 1px solid #a8d4b1;background-color: #c6f7d0;margin: 2px 0px;padding:40px;border-radius:4px;}
	#country-list{float:left;list-style:none;margin-top:-3px;padding:0;width:190px;position: absolute; z-index: 99; width: 94%;}
	#country-list li{padding: 10px; background: #f0f0f0; border-bottom: #bbb9b9 1px solid;}
	#country-list li:hover{background:#ece3d2;cursor: pointer;}
	
	#customer-list{float:left;list-style:none;margin-top:-3px;padding:0;width:190px;position: absolute; z-index: 99; width: 94%;}
	#customer-list li{padding: 10px; background: #f0f0f0; border-bottom: #bbb9b9 1px solid;}
	#customer-list li:hover{background:#ece3d2;cursor: pointer;}
	
	#search-box{padding: 10px;border: #a8d4b1 1px solid;border-radius:4px;}
	.error_msg{
		color: red;
	}
	.swal2-popup{
		width: 500px !important;
		font-size: 17px !important; 
	}
	.copyImageDiv a img{
		width: 74px;
		margin: 0px 3px 15px 33px;
	}
	.swal2-confirm{
		padding: 6px 30px 10px 30px !important;
	}
</style>


			<div class="row">
				<div class="col-md-10">
					<h3 class="page-title">Collect Payment</h3>
				</div>
				<div class="col-md-2" style="text-align:right;">
                    <a href="eorders.php?frmId=265&fTypeId=22" class="btn btn default"><span class="fa fa-angle-double-left"></span> Back To List</a>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
                    <div class="tabbable tabbable-custom boxless">
                        <ul class="nav nav-tabs">
                            <li class="active">
                                <a href="#tab_0" data-toggle="tab">Collect Payment</a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane active" id="tab_0">
                                <div class="portlet box blue">
									<div class="portlet-title">
										<div class="caption">
											<i class="fa fa-reorder"></i>Collect Payment
										</div>
									</div>
									<div class="portlet-body form">
										<div class="row">
						<div class="col-12">
						  <div class="card" style=" padding: 10px 29px; ">
							<div class="card-header card-header-custom">
							  <h4 class="card-title">Customer Information</h4>
							</div>
							<div class="card-body">
							<form id="invoice_generator" action="generate_invoice.php" method="post">
							  <div class="row form-material">
								<div class="col-xl-3 col-xxl-6 col-md-6 mb-3">
								  <label>First Name*</label>
								  <input type="text" class="form-control" placeholder="First Name" name="fName" id="fName"  autocomplete="off" required>
								  <input type="hidden" class="form-control" name="price" id="price">
								  <input type="hidden" class="form-control" name="discountprice" id="discountprice" value="0">
								  <input type="hidden" class="form-control" name="discountreason" id="discountreason" value="">
								  <div id="suggesstion-box"></div>
								  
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
								  <input type="text" class="form-control" name="phone" placeholder="+1 702 123 4567" id="phone">
								</div>
								
								<div class="col-md-12">
								</div>
								<div class="col-xl-3 col-xxl-6 col-md-6 mb-3">
								  <label>Addres*</label>
								  <input class="form-control" id="address" name="address" placeholder="Addres">
								</div>
								<div class="col-xl-3 col-xxl-6 col-md-6 mb-3">
								  <label>City*</label>
								  <input class="form-control" id="city" name="city" placeholder="City">
								</div>
								<div class="col-xl-3 col-xxl-6 col-md-6 mb-3">
								  <label>State*</label>
								  <input class="form-control" id="state" name="state" placeholder="State">
								</div>
								<div class="col-xl-3 col-xxl-6 col-md-6 mb-3">
								  <label>Zip*</label>
								  <input class="form-control" id="zip" name="zip" placeholder="Zip">
								</div>
								<div class="col-xl-3 col-xxl-6 col-md-6 mb-3">
								  <label>Country* </label>
								   <select class="form-control" name="country" id="country" required>
									<option value="">Please Select Country</option>
									<? FillCombo('', 'SELECT ISO AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>
									</select> 
								</div>
								<div class="col-xl-3 col-xxl-6 col-md-6 mb-3">
								  <label>Customer* </label>
									<input type="hidden" class="form-control" placeholder="Customer Email" name="custID" id="custID">
									<input type="text" class="form-control" placeholder="Customer Email" name="custEmail" id="custEmail"  autocomplete="off" required>
									<div id="suggesstion-box-customer"></div>
								</div>
							  </div>
							  
							   <div class="portlet box blue" style="margin-top: 20px;margin-bottom: 0px;">
									<div class="portlet-title">
										<div class="caption">
											Product Information
										</div>
									</div>
								</div>
								
								
								<div class="input_fields_wrap table table-bordered" style="padding: 5px;">
									<div class="removableDiv row form-material ">
										  <div class="col-xl-3 col-xxl-6 col-md-3 mb-3 ">
											<h5 class="text-purple"><strong class="strong-font">Description</strong></h5>
											<div><input class="form-control" type="text" name="itmDesc[]" Placeholder="Item Description"></div>
										  </div>
										  <div class="col-xl-3 col-xxl-2 col-md-3 mb-3 ">
											<h5 class="text-purple"><strong class="strong-font">Quantity</strong></h5>
											<div><input class="form-control itmQuant" value="1" type="text" name="itmQuant[]" Placeholder="Item Quantity"></div>
										  </div>
										  <div class="col-xl-3 col-xxl-2 col-md-3 mb-3 ">
											<h5 class="text-purple"><strong class="strong-font">Price	</strong></h5>
											<div><input class="form-control itmPrice" type="text" name="itmPrice[]" Placeholder="Item Price"></div>
										  </div>
										  <div class="col-xl-3 col-xxl-2 col-md-3 mb-3 ">
											<h5 class="text-purple text-center"><strong class="strong-font">Action	</strong></h5>
											<button class="add_field_button text-center btn btn-primary" style=" text-align: center; margin: 0 auto; display: block; ">Add More</button>
										  </div>
									</div>
								</div>
								
								
									<table class="table align-right table-bordered" style="width:33%;float:right; margin-top: 20px;">   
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
												<td colspan="2">
												<button type="button" class="btn btn-warning" data-toggle="modal" data-target="#myModalDiscount">Add Discount</button>
												<button type="submit" class="btn btn-primary generateInvoice">Generate Invoice</button></td>
											</tr>
										</tbody>
									</table>
								
								<!--<div id="myButton"></div>-->
								
							</form>	
							</div>
						  </div>
					<input type="text" class="form-control" name="invoiceLink" id="invoiceLink" style="border: 1px solid #fff; color: #fff; width: 80%; margin: 0 auto;">
					</div>
				</div>
									</div>
								</div>
									
                            </div>
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>
<? include 'footer.php'; ?>
<script language="javascript" src="include/js/modules/eorder.js?v=<?=rand_string(10);?>"></script>
<script src="../libraries/jquery-validation-1.19.1/dist/jquery.validate.js"></script>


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
      <div class="modal-body" style="padding: 0px;height: 200px">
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
			
			<div class="col-xl-12 col-xxl-12 col-md-12 text-center">
				<button type="submit" class="btn btn-primary" style=" float: right; ">Add Discount</button>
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
	  <div class="modal-body text"  style="padding: 0px; ">
			
	  </div>
	</div>
  </div>
</div>

<link rel="stylesheet" href="../libraries/sweetalert2/sweetalert2.min.css">
<link rel="stylesheet" href="../libraries/whatsapp/floating-wpp.css">
<script type="text/javascript" src="../libraries/whatsapp/floating-wpp.js"></script>
<script type="text/javascript" src="../libraries/sweetalert2/sweetalert2.min.js"></script>
<script type="text/javascript" src="../libraries/sweetalert2/sweetalert.init.js"></script>
	
<script type="text/javascript">

// AJAX call for autocomplete 
$(document).ready(function(){
	$("#fName").keyup(function(){
		$.ajax({
		type: "POST",
		dataType: "JSON",
		url: '<?php echo $BASE_URL.'order_product_details.php'; ?>',
		data:'keyword='+$(this).val(),
		beforeSend: function(){
			$("#fName").css("background","#FFF url(img/LoaderIcon.gif) no-repeat 165px");
		},
		success: function(data){
			$("#suggesstion-box").show();
			$("#suggesstion-box").html(data.html);
			$("#fName").css("background","#FFF");
		}
		});
	});
});
// AJAX call for autocomplete 
$(document).ready(function(){
	$("#custEmail").keyup(function(){
		$.ajax({
		type: "POST",
		dataType: "JSON",
		url: '<?php echo $BASE_URL.'order_product_details.php'; ?>',
		data:'keyword_customer='+$(this).val(),
		beforeSend: function(){
			$("#custEmail").css("background","#FFF url(img/LoaderIcon.gif) no-repeat 165px");
		},
		success: function(data){
			setTimeout(function(){ 
				if(data.count < 1){
					swal({
					  buttons: true,
					  type:'success',
					  title: 'Merchant Not Found',
					  html: 'Merchant Not Found, Please check email again.',
					  timer: 3000,
					  closeOnConfirm: true
					})
				}
			}, 1000);
			$("#suggesstion-box-customer").show();
			$("#suggesstion-box-customer").html(data.html);
			$("#custEmail").css("background","#FFF");
		}
		});
	});
});
//To select country name
function selectUser(val) {
//$("#fName").val(val);
//$("#suggesstion-box").hide();
}

$(document).ready(function() {
	var max_fields      = 10; //maximum input boxes allowed
	var wrapper   		= $(".input_fields_wrap"); //Fields wrapper
	var add_button      = $(".add_field_button"); //Add button ID
	
	var x = 1; //initlal text box count
	$(add_button).click(function(e){ //on add input button click
		e.preventDefault();
		if(x < max_fields){ //max input box allowed
			x++; //text box increment
			
			$(wrapper).append('<div class="removableDiv row form-material" style="margin-top: 10px;"> <div class="col-xl-3 col-xxl-6 col-md-3 mb-3 "> <div><input class="form-control" type="text" name="itmDesc[]" Placeholder="Item Description"></div> </div> <div class="col-xl-3 col-xxl-2 col-md-3 mb-3 "> <div><input class="form-control itmQuant" type="text" name="itmQuant[]" value="1" Placeholder="Item Quantity"></div> </div> <div class="col-xl-3 col-xxl-2 col-md-3 mb-3 "><div><input class="form-control itmPrice" type="text" name="itmPrice[]"  Placeholder="Item Price"></div> </div> <div class="col-xl-3 col-xxl-2 col-md-3 mb-3 "><button class="add_field_button text-center btn btn-danger remove_field" style=" text-align: center; margin: 0 auto; display: block; ">Remove</button> </div> </div>'); //add input box
		}
	});
	
	$(wrapper).on("click",".remove_field", function(e){ //user click on remove text
		e.preventDefault(); $(this).parent().parent('div').remove(); x--;
	})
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
		url: '<?php echo getDomainName().'/shop-generate_invoice.php'; ?>',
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
 
 $(document).on('click','.selectUser',function (){
	 var id = $(this).attr('data-id');
	 $.ajax({
		url: '<?php echo $BASE_URL.'order_product_details.php'; ?>',
		type: "POST",
		data: { order_payment_id : id },
		dataType: 'JSON',
		success: function(response) {
			
			//$("#fName").attr('autocomplete', 'off');
			$("#fName").val(response.fName);
			$("#lName").val(response.lName);
			$("#email").val(response.email);
			$("#phone").val(response.phone);
			$("#address").val(response.address);
			$("#city").val(response.city);
			$("#country").val(response.country);
			$("#suggesstion-box").hide();
		}            
	});
 });
 $(document).on('click','.selectCustomer',function (){
	 var id = $(this).attr('data-id');
	 var email = $(this).attr('data-email');
	 $("#custID").val(id);
	 $("#custEmail").val(email);
	 $("#suggesstion-box-customer").hide();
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
		state: {
			required: true
		},
		zip: {
			required: true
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
		state: {
			required: "<span class='error_msg'>Please enter state</span>"
		},
		zip: {
			required: "<span class='error_msg'>Please enter zip</span>"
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
						$('.invMsg').css('display','none');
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
</script>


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