<?
   include "template$THEME/shop-front-web-header.php";
   //$count = $objDBCD14->numRows($rsMethods);
   ?>
<style>
	
   .qty form{
	   display: none !important;
   }	
   body{
   background: #ffffff !important;
   background: linear-gradient(to bottom, #ffffff 0%,#e1e8ed 100%) !important;
   filter: progid:DXImageTransform.Microsoft.gradient( startColorstr='#ffffff', endColorstr='#e1e8ed',GradientType=0 );
   height: 100%;
   margin: 0;
   background-repeat: no-repeat;
   background-attachment: fixed;
   }
   .list-group-flush>.list-group-item {
		padding: 2px;
	}
	.address .card-body{
		padding: 3px;
	}
	.address{
		padding: 0;
		display: inline-block;
		margin-left: 8px;
	}
   .wrapper-1{
   width:100%;
   height:100vh;
   display: flex;
   flex-direction: column;
   }
   #swal2-content{
	   font-weight: 400 !important;
   }
   .wrapper-2{
   padding :30px;
   text-align:center;
   }
   h1{
   font-family: 'Kaushan Script', cursive;
   font-size:4em;
   letter-spacing:3px;
   color:#5892FF ;
   margin:0;
   margin-bottom:20px;
   background: aliceblue;
   }
   .wrapper-2 p{
   margin:0;
   font-size:1.3em;
   color:#aaa;
   font-family: 'Source Sans Pro', sans-serif;
   letter-spacing:1px;
   ine-height: 26px;
   margin-bottom: 20px;
   }
   .go-home{
   color:#fff;
   background:#5892FF;
   border:none;
   padding:10px 50px;
   margin:30px 0;
   border-radius:30px;
   text-transform:capitalize;
   box-shadow: 0 10px 16px 1px rgba(174, 199, 251, 1);
   }
   .footer-like{
   margin-top: auto; 
   background:#D7E6FE;
   padding:6px;
   text-align:center;
   }
   .footer-like p{
   margin:0;
   padding:4px;
   color:#5892FF;
   font-family: 'Source Sans Pro', sans-serif;
   letter-spacing:1px;
   }
   .footer-like p a{
   text-decoration:none;
   color:#5892FF;
   font-weight:600;
   }
   @media (min-width:360px){
   h1{
   font-size:4.5em;
   }
   .go-home{
   margin-bottom:20px;
   }
   }
   @media (min-width:600px){
   .content{
   max-width:1000px;
   margin: 52px auto;
   }
   .wrapper-1{
   height: initial;
   max-width:620px;
   margin:0 auto;
   margin-top:50px;
   box-shadow: 4px 8px 40px 8px rgba(88, 146, 255, 0.2);
   min-width: 650px;
   } 
   #frm{
   margin-bottom: 20px;
   }
   }
   .card{
   padding: 5px 20px;
   margin-top: 20px;
   }
   label.error{
	   color: red;
   }
   select.error{
	   color: #000 !important;
   }
   
   .boxes .span4 div {
      display: -webkit-box;
      display: -ms-flexbox;
      display: flex;
      padding: 30px;
      -webkit-box-sizing: border-box;
      box-sizing: border-box;
      border: 2px solid #e1e2e7;
      border-radius: 10px;
      -webkit-transition: -webkit-box-shadow 0.4s;
      transition: -webkit-box-shadow 0.4s;
      -o-transition: box-shadow 0.4s;
      transition: box-shadow 0.4s;
      transition: box-shadow 0.4s, -webkit-box-shadow 0.4s;
      position: relative;
	  -left: 28px;
    }
    .boxes .span4 input[type="radio"] {
		position: absolute;
		opacity: 0;
	}
    .boxes .span4{
		margin-left: 30px;
	}
    .boxes .span4 div{
      color: #646a79;
      font-size: 14px;
      line-height: 18px;
    }
    
    .boxes .span4 div:hover {
      -webkit-box-shadow: 0px 3px 5px 0px #e8e8e8;
      box-shadow: 0px 3px 5px 0px #e8e8e8;
    }
    
    .boxes .span4 input[type="radio"]:checked + div:after {
      content: "";
      position: absolute;
      height: 8px;
      display: none;
      width: 8px;
      background: #216fe0;
      right: 20px;
      top: 20px;
      border-radius: 100%;
      border: 3px solid #fff;
      -webkit-box-shadow: 0px 0px 0px 2px #0066ff;
      box-shadow: 0px 0px 0px 2px #0066ff;
    }
    
    .boxes .span4 input[type="radio"]:checked + div {
      border: 2px solid #216ee0 !important;
      background: #eaf1fe;
      -webkit-transition: ease-in 0.3s;
      -o-transition: ease-in 0.3s;
      transition: ease-in 0.3s;
    }
    
    .custom-file-label::after{
        display: none !important;
    }
    .theme-button {
		background: #103178 !important;
		border-color: #103178 !important;
		color: white !important;
		border: 1px solid !important;
		margin-bottom: 35px;
	}
	.theme-button:hover {
		background: #fec739 !important;
		border-color: #fec739 !important;;
	}
	.btn-block {
		display: block;
		width: 100%;
	}
    @media screen and (min-width: 991px) {
		#addressesModalhtml .address{
			max-width: 31.333333%;
		}
	}
    @media screen and (max-width: 991px) {
      .boxes {
        margin: 0 20px;
        -webkit-box-orient: vertical;
        -webkit-box-direction: normal;
        -ms-flex-direction: column;
        flex-direction: column;
        -webkit-box-align: start;
        -ms-flex-align: start;
        align-items: flex-start;
        padding: 40px;
      }
    
      .boxes .span4 {
        width: 100%;
      }
    
      .plan.complete-span4 {
        margin-top: 20px;
      }
    }
	.fa-times{
		color: red;
		margin-left: 10px;
	}
   .ui-widget.ui-widget-content {
		border: 1px solid #c5c5c5;
		max-width: 400px;
		padding: 0.25rem 0.5rem;
		color: #fff;
		text-align: center;
		background-color: #000;
		border-radius: 0.25rem;
	}
   .weight{
      font-size: 12px !important;
      font-weight: 500;
      color: red;
   }
</style>

   <div class="content-body" style="min-height: 388px;">
      <div class="container-fluid">
         <div class="row">
            <div class="col-xl-12">
               <div class="card">
                  <div class="card-body" style=" margin-top: 10px; ">
                     <div class="row">
						<div class="col-xl-12">
						<input type="hidden" class="form-control mt-3 mb-3" name="txtCustomerId" value="<? echo $customerId; ?>" id="txtCustomerId" placeholder="">	
                        <?
							$planURL =  strip_param_from_url($planURL, 'ct_id' );
							
                           if ($message != ''){
                           	echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> '.$message.'</div>';
                           }
                           if ($messageShp != ''){
                           	echo '<div class="alert alert-success mt-lg" id="contactSuccess"><strong>Success!</strong> '.$messageShp.'</div>';
                           }
                           if (isset($_REQUEST['msg']) && $_REQUEST['msg'] != ''){
							   
							   $msgExploded = explode('!',$_REQUEST['msg']);
                           	echo '<div class=content> <div class="wrapper-1"> <div class="wrapper-2"> <h1>Thank you !</h1> <p>'.str_replace('_',' ', $msgExploded[0]).'!</p>  <p>Thank you for being our valued customer. We are so grateful for the pleasure of serving you and hope we met your expectations</p> <a class="go-home" href="'.$BASE_URL.'shop/history"> Click here to review order </a> </div> <div class="footer-like"> </div> </div> </div> <link href="https://fonts.googleapis.com/css?family=Kaushan+Script|Source+Sans+Pro" rel="stylesheet">';
                           }
                           if(trim($errorMsg) != ''){
                           	echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Errors!<br /></strong> '.$errorMsg.'</div> <style>.green_footer{margin-top: 300px !important;} </style>';
                           }
                           if (isset($_REQUEST['errormsg']) && $_REQUEST['errormsg'] != ''){
                           	echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Errors!</strong> '.$_REQUEST['errormsg'].'</div> <style>.green_footer{margin-top: 300px !important;} </style>';
                           }
                           ?>
						  </div> 
                        <? if (!isset($_REQUEST['msg'])){ ?>
                        <div class="col-lg-4 order-lg-2 mb-4">
                           <div class="my-sticky-element cartSide">
							   <div class="shopping-cart" id="">
									
									<div class="title f-20 f-500 pa-2">Your Cart</div>
										 
										 <ul class="products">
											
											<?
											$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
											$defaultImg = $rowSettings->StoreDefaultImage;

											$htmlCart = '';
											$totalItems = isset($_SESSION["CART_PRODUCTS_STORE".$storeId]) ? count($_SESSION["CART_PRODUCTS_STORE".$storeId]) : array();	
											
											$total = $subtotal = 0;
											$cartItems = 0;

                                // unset($_SESSION["CART_PRODUCTS_STORE".$storeId]);


                                 // echo "<pre>";
                                 // print_r($_SESSION["CART_PRODUCTS_STORE".$storeId]);
                                 // exit;

                                 // Check Flat Price Costing.
                                 
											$showShipping = 0;
											if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS_STORE".$storeId]))
											{
												foreach ($_SESSION["CART_PRODUCTS_STORE".$storeId] as $cartItem)
												{
													$image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$defaultImg;
													if(str_replace(' ','',$cartItem['productPic'])){
														$image = $BASE_URL.$UPLOAD_FOLDER.$THEME.'/'.$cartItem['productPic'];	
													}
													
													$subtotal += roundMe($cartItem['productPrice'] * $cartItem['productQty']);
													$total = ($total + $subtotal);
                                       
												   $weight = '';
												   // Digital
												   if(isset($cartItem['serviceType']) && $cartItem['serviceType'] == 1){
													  $text = 'Digital Service';
												   }
												   else{
													  

													  // Physical
													  $text = 'Physical Service, Shipping Fee ' . $cartItem['serviceWeight'] * $shpFee .'$ Per quantity';

													  // Flat
													  if(isset($cartItem['shpType']) && $cartItem['shpType'] == 1){
														 $text = 'Physical Service, Shipping Fee ' . $shpFeeFlat . ' USD on Total Order';
														 $weight = 'Flat Price';
													  }
													  else if(isset($cartItem['serviceWeight']) && $cartItem['serviceWeight'] > 0){

                                          // Only show shipping if its physical and weight based
   													 $showShipping = 1;
														 $weight = 'Weight: ' . $cartItem['serviceWeight'] .' KG';
													  }
												   }
                                      
													$htmlCart.= '<li class="product" id="p_'.$cartItem['Id'].'">
													<a href="" class="product-link">
														<span class="product-image">
															<img src="'.$image.'" alt="'.$cartItem['ServiceTitle'].'">
														</span>
														<span class="product-details">
															<h3>'.$cartItem['ServiceTitle'].'</h3>
															<span class="qty-price">
																<span class="qty">
																	Quantity: '.$cartItem['productQty'].'
																	
																	<form action="#" name="qty-form" id="qty-form-1" onsubmit="return false">
																		
																		<button class="minus-button cartQtyMinus" data-id="1" id="minus-button-1">-</button>
																		
																		<input type="number" id="qty-input-3" class="qty-input" step="1" min="1" max="1000" name="qty-input-1" value="'.$cartItem['productQty'].'" pattern="[0-9]*" title="Quantity" inputmode="numeric">
																		
																		<button class="plus-button cartQtyPlus" data-id="1" id="plus-button-1">+</button>
																		<input type="hidden" name="item-price" id="item-price-3" value="5">
																	</form>
																</span>
																<span class="price productPrice">$'.number_format($cartItem['productPrice'],2).'</span>

                                                
															</span>';
                                             
                                             if($weight){
                                                $htmlCart.= '<div>
                                                   <p class="weight">'.$weight.'  <i class="fa fa-info-circle" aria-hidden="true" data-toggle="tooltip" data-placement="top" title="'.$text.'"></i>  </p>
                                                </div>';
                                             }   
                                            
                                             $htmlCart.= '</span>
													</a>
													<a href="javascript:void(0);" data-id="'.$cartItem['Id'].'" data-title="'.cleanText($cartItem['ServiceTitle']).'" title="Remove Item from cart" class="remove-button text-danger removeCartAjxStore">
														<i class="fas fa-times"></i>
													</a>
                                        
                                       
												</li>';	
												
												} }
												
												echo $htmlCart;
												?>	
												
											  <li class="product list-group-item d-flex justify-content-between totalSub">
												 <span>Subtotal</span>
												 <strong id="subTotal"><? echo $_SESSION['CurrencySymbol'].roundMe($subtotal); ?></strong>
											  </li>
											  <li class="product list-group-item d-flex justify-content-between totalSub">
												 <span>Gateway Fee</span>
												 <strong>$<span class="paymentFee"> 0</span></strong>
											  </li>
											  <li class="product list-group-item d-flex justify-content-between totalSub">
												 <span>Shipping Fee</span>
												 <strong>$<span class="shippingFee"> <?php echo $shpFee ?></span></strong>
											  </li>
											  <li class="product list-group-item d-flex justify-content-between totalSub">
												 <span>Grand Total</span>
												 <strong class="grandTotal"><? echo$_SESSION['CurrencySymbol']. roundMe($total); ?></strong>
											  </li>
                                   <li class="product list-group-item justify-content-between" style="display: none;"><p style="padding: 10px;" class="w-100 shippingName badge badge-info"></p></li>
										 </ul>
									 
									 
							   </div>
							   <!--end shopping-cart -->
							</div>
							
                        </div>
                        <div class="col-lg-8 order-lg-1">
						
						<h4 class="mb-3">Billing address <a href="<?php echo @$BASE_URL.'web/'.$storeName1; ?>" style=" font-size: 18px !important; margin-left: 11px; "> <i class="fa fa-arrow-left" aria-hidden="true"></i> Go to store</a> </h4> 
						   <form id="shop_checkout" action="<? echo $planURL; ?>" method="post" onsubmit="return false">
                           <div class="row">
                              <div class="col-md-6 mb-3">
                                 <label for="txtFName">First name*</label>
                                 <input type="text" class="form-control" id="txtFName" name="txtFName" placeholder="" value="<? echo $fName; ?>" required="">
                                 <input type="hidden" name="baseURL" id="baseURL" value="<? echo $BASE_URL; ?>">
                                 <input type="hidden" id="hdSubAmnt" name="hdSubAmnt" value="<? echo $subtotal; ?>">
                                 <input type="hidden" id="hdAmnt" name="hdAmnt" value="<? echo $total; ?>">
                                 <input type="hidden" name="ifShippingAddrs" value="0">
                                 <input type="hidden" name="hdCurr" id="hdCurr" value="$">
                                 <input type="hidden" name="shippingMethod" id="address_id_hidden" value="0">
                                 <!-- <input type="hidden" name="allowShipping" id="allowShipping" value="<? echo ($allowShipping == true ? 1 : 0); ?>"> -->
                                 <div class="invalid-feedback">
                                    Valid first name is required.
                                 </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                 <label for="txtLName">Last name*</label>
                                 <input type="text" class="form-control" id="txtLName" name="txtLName" placeholder="" value="<? echo $lName; ?>" required="">
                                 <div class="invalid-feedback">
                                    Valid last name is required.
                                 </div>
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-md-6 mb-3">
                                 <label for="txtEmail">Email*</label>
                                 <input type="email" class="form-control" id="txtEmail" name="txtEmail" value="<? echo $userEmail; ?>" placeholder="you@example.com">
                                 <div class="invalid-feedback">
                                    Please enter a valid email address for shipping updates.
                                 </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                 <label for="txtMobile">Mobile no*</label>
                                 <input type="text" class="form-control" id="txtMobile" name="txtMobile" value="<? echo $mobile; ?>" placeholder="Mobile no">
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-md-6 mb-3">
                                 <label for="txtAddress">Address*</label>
                                 <input type="text" class="form-control" id="txtAddress" name="txtAddress" value="<? echo $address; ?>" placeholder="1234 Main St" required="">
                                 <div class="invalid-feedback">
                                    Please enter your shipping address.
                                 </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                 <label for="address">City*</label>
                                 <input type="text" class="form-control" name="txtCity" id="txtCity" value="<? echo $city; ?>" placeholder="City" required="">
                              </div>
                           </div>
                           <div class="row">
                              <div class="col-md-6 mb-3">
                                 <label for="address">Notes/Comments</label>
                                 <textarea class="form-control" name="txtNotes" rows="4" placeholder="Any Notes/Comments related to this order"></textarea>
                              </div>
                              <div class="col-md-6 mb-3">
                                 <label class="control-label">Country*</label>
                                 <div class="controls">
                                    <select class="form-control" name="country" id="countryVat">
                                       <option value="">Please Select Country</option>
                                       <? FillCombo($countryISO, 'SELECT ISO AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>
                                    </select>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="clearfix"></div>
                        <? } ?>
                     </div>
                  </div>
				  <? if (!isset($_REQUEST['msg'])){ ?>
                  <div class="col-lg-12">
                     <!--   
                        <hr class="mb-4">
                        <h4 class="mb-3">Payment
                           <div class="icon-container">
                           <i class="fa fa-cc-visa" aria-hidden="true" style="color:navy;"></i>
                           <i class="fa fa-cc-amex" style="color:blue;"></i>
                           <i class="fa fa-cc-mastercard" style="color:red;"></i>
                           <i class="fa fa-cc-discover" style="color:orange;"></i>
                           </div>
                     -->

                     </h4>
                     <div class="d-block my-3">
                        <?
                           $k = 0;
                           $firstPaymentMethod = '';
                           while($row = $objDBCD14->fetchNextObject($rsPMethods))
                           { 
                           	if($k == 0){
                           		$firstPaymentMethod = 'firstPaymentMethod';
                           	}
                           ?>		
                        <div class="custom-control custom-radio mb-2">
                           <input id="<? echo $row->PaymentMethod; ?>" name="pMethod" value="<? echo $row->PaymentMethodId.'|'.$row->PaymentMethod; ?>" type="radio" class="custom-control-input pMethod <? echo $firstPaymentMethod; ?>" <? echo ($k == 0 ? 'checked=""' : ''); ?> required="">
                           <label class="custom-control-label" for="<? echo $row->PaymentMethod; ?>"><? echo $row->PaymentMethod; ?></label>
                        </div>
                        <? $k++; } ?>	
                     </div>

                     <? if($totalShippings > 0 && $showShipping == 1){ ?>
                     <hr class="mb-4">
                     <h4 class="mb-3">Shipping Method</h4>
                     <div class="d-block my-3">
                        <?
                          $l = 0;
                           while($row2 = $objDBCD14->fetchNextObject($rsShippingPMethods))
                           { 
                           ?>		
                           <div class="custom-control custom-radio mb-2">
                              <input id="mt_<? echo $row2->MethodId; ?>" name="shippingType" value="<? echo $row2->MethodId; ?>" type="radio" class="custom-control-input shippingMethod" <? echo ($l == 0 ? 'checked=""' : ''); ?> required="">
                              <label class="custom-control-label" for="mt_<? echo $row2->MethodId; ?>">
                              <? echo $row2->Method; ?>
                              <span class="text-info"><strong><? echo number_format($row2->Price,2) .'$'; ?></strong></span>
                           </label>
                           </div>
                        <?  $l++; } ?>	
                     </div>
                     <? } ?>
					
                     <? if(isset($_SESSION['searchSession']) && $showShipping == 1){ ?>
                     <hr class="mb-4">
                     <h4 class="mb-3">Delivery Address</h4>
                     <div class="d-block my-3">
							<p> <img src="<?php echo @$BASE_URL."template1/img/marker.svg"?>" style=" width: 24px; "></img> <? echo isset($_SESSION['searchSession']) ? $_SESSION['searchSession'] : ''?></p>
                     </div>
                     <? } ?>

						 <hr class="mb-4">
						 <? if($totalPmntMthdscust > 0){ ?>
							<button class="btn theme-button btn-block" type="submit">Place Order</button>
						<? } ?>
						 <div id="oFrmError">
						 </div>
                  </div>
				  <? } ?>
               </div>
            </div>
         </div>
      </div>
   </div>
</form>

<? include "template$THEME/shop-front-footer.php"; ?>


<script src="<? echo $BASE_URL;?>libraries/jquery-validation-1.19.1/dist/jquery.validate.js"></script>
<script>
	var storeId = '<? echo $storeId; ?>';
	var shpId = '<? echo $shpId; ?>';
	
	jQuery.validator.addMethod("lettersonly", function(value, element) {
	return this.optional(element) || /^[a-z\s]+$/i.test(value);
	}, "Only alphabetical characters");
	
	
	$.validator.addMethod("validemail", function(value, element) {
		return this.optional(element) || /^[a-zA-Z0-9._-]+@[a-zA-Z0-9-]+\.[a-zA-Z.]{2,5}$/i.test(value);
	}, "Please enter a valid email address.");
	
	jQuery.validator.addMethod( "phoneno", function(value, element, regexp) {
        var re = new RegExp(regexp);
        return this.optional(element) || re.test(value);
		},
		"Invalid mobile no."
	);
	
	$('#shop_checkout').validate({
		rules: {
			txtFName: {
				required: true,
				lettersonly: true
			},
			txtLName: {
				required: true,
				lettersonly: true
			},
			txtMobile: {
				required: true,
				phoneno: /^(?=.*[0-9])[- +()0-9]+$/
			},
			txtEmail: {
				required: true,
				email: true,
				validemail: true
			},
			txtAddress: "required",
			txtCity: "required",
			country: "required"
		},
		messages: {
			txtFName: {
				required: "<span class='error_msg'>Please enter first name</span>",
				lettersonly: "<span class='error_msg'>Letters only</span>"
			},
			txtLName: {
				required: "<span class='error_msg'>Please enter last name</span>",
				lettersonly: "<span class='error_msg'>Letters only</span>"
			},
			txtMobile: {
				required: "<span class='error_msg'>Please enter mobile no</span>"
			},
			txtEmail: {
				required: "<span class='error_msg'>Please enter email</span>"
			},
			txtAddress: "<span class='error_msg'>Please enter address</span>",
			txtCity: "<span class='error_msg'>Please enter city</span>",
			country: "<span class='error_msg'>Please select country</span>"
		},
		submitHandler: function(form) {
			form.submit();
		}
	});
	
   $(document).ready(function(){
		$(document).on('change','.pMethod',function (){		
			//$("body").addClass("loading");

			var id = $(this).val();
			var country = $('#countryVat').val();
         var shippingMethod = $("input[name='shippingType']:checked").val();
         
         if (shippingMethod == undefined) {
            // Display the selected value (you can use alert, console.log, or update an HTML element)
            shippingMethod = 0;
         } 
         
         
			$.ajax({
				type: "POST",
				async: false,
				url: '<? echo $BASE_URL; ?>get_payment_method_details_store.php',
				dataType: 'json',
				data: {id: id, payment_id: '', type:'order', country:country, storeId:storeId, shippingMethod:shippingMethod},
				success: function (result) {
					$('.paymentFee').html(result.fee_html);
					$('.paymentFeeOnly').html('$'+result.percentage);
					$('.vat').html('$'+result.vat);
					$('.grandTotal').html('$'+result.grandtotal);
					$('.shippingFee').html(result.shippingFee);
					$('.shippingName').html('Delivery Type: ' + result.shippingName);
					$('#hdAmnt').val(result.grandtotal);
               $('#subTotal').html(result.subtotal);
					setTimeout(function(){ $("body").removeClass("loading"); }, 1500);
				}
			});
		});
		

		$(document).on('change','.shippingMethod',function (){		
			//$("body").addClass("loading");

			var id = $("input[name='pMethod']:checked").val();;
			var country = $('#countryVat').val();
         var shippingMethod = $(this).val();
         
         if (shippingMethod == undefined) {
            // Display the selected value (you can use alert, console.log, or update an HTML element)
            shippingMethod = 0;
         } 
         
         
			$.ajax({
				type: "POST",
				async: false,
				url: '<? echo $BASE_URL; ?>get_payment_method_details_store.php',
				dataType: 'json',
				data: {id: id, payment_id: '', type:'order', country:country, storeId:storeId, shippingMethod:shippingMethod},
				success: function (result) {
					$('.paymentFee').html(result.fee_html);
					$('.paymentFeeOnly').html('$'+result.percentage);
					$('.vat').html('$'+result.vat);
					$('.grandTotal').html('$'+result.grandtotal);
					$('.shippingFee').html(result.shippingFee);
					$('.shippingName').html('Delivery Type: ' +result.shippingName);
					$('#hdAmnt').val(result.grandtotal);
               $('#subTotal').html(result.subtotal);
					setTimeout(function(){ $("body").removeClass("loading"); }, 1500);
				}
			});
		});
      
		var first = $('.firstPaymentMethod').val();
		var country = $('#countryVat').val();
		$.ajax({
			type: "POST",
			async: false,
			url: '<? echo $BASE_URL; ?>get_payment_method_details_store.php',
			dataType: 'json',
			data: {id: first, payment_id: '', type:'order', country:country, storeId:storeId, shippingMethod:shpId},
			success: function (result) {
				$('.paymentFee').html(result.fee_html);
				$('.paymentFeeOnly').html('$'+result.percentage);
				$('.vat').html('$'+result.vat);
				$('.grandTotal').html('$'+result.grandtotal);
            $('.shippingFee').html(result.shippingFee);
            $('.shippingName').html('Delivery Type: ' + result.shippingName);
            $('#subTotal').html(result.subtotal);
				$('#hdAmnt').val(result.grandtotal);
			}
		});
		
   });
   
   $(function () {
      $('[data-toggle="tooltip"]').tooltip()
   })
</script>
<script src='<?php echo @$BASE_URL.'template1/newTheme/shop_assets/js/web.js'; ?>' ></script>