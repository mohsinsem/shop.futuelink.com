<? include "template$THEME/shop-front-header.php"; ?>
<link href="<? echo $BASE_URL;?>template1/newTheme/css/style-checkout.css" rel="stylesheet" type="text/css"/>
<style>
	
	.iti__country-name{
		color: #00000087 !important;
	}
	.iti--separate-dial-code{
		width: 100% !important;
	}
	.bg-green {
		background-color: #103178 !important;
		padding: 10px 0px;
	}
	.Cryonik-header .main-header-wrapper .logo{
		top: -3px;
		left: -30px;
	}
	.card-body{
		padding-left: 20px !important;
	}
   @media screen and (min-width: 992px) {
	   .container-fluid-custom {
			padding: 10px 50px;
	   }
   }
   .userInfo{
	   display: contents;
   }
   .form-control{
	   border: 1px solid #ccccc6;
   }
   .form-group{
	   margin-bottom: 3px !important;
   }
   .margin10{
	   display: block;
	   border: 1px solid #D6D6D6;
	   display: inline-block;
	   padding: 8px;
	   min-height: 130px;
   }
   .feature-box-icon , .feature-box-info{
   display: inline-block;
   }
   .feature-box-info p{
   line-height: 1.3;
   }
   .feature-box-info h4{
   color: #1EAAE7;
   font-weight: 600;
   }
   .customBtn{
   padding: 5px;
   }
   .fa-truck , .fa-support , .fa-dollar{
	margin-right: 7px !important;
   }
   #error_div{
	   display: none;
	   padding: 5px 25px;
   }
   #msg_error{
	   font-size: 19px;
   }
   .error_msg , #countryVat-error{
	   color:red;
	   text-transform: capitalize;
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
    .custom-control{
		display: block !important;
	}
	.custom-control-input{
		position: initial !important;
		opacity: 1 !important;
	}
	.span4 {
		cursor: pointer;
		width: 24.3%;
		vertical-align: text-top;
	}
	.span4 input[type="radio"] {
		position: absolute;
		opacity: 0;
	}
	.span4 input[type="radio"]:checked + div {
		border: 2px solid #216ee0 !important;
		background: #eaf1fe;
		-webkit-transition: ease-in 0.3s;
		-o-transition: ease-in 0.3s;
		transition: ease-in 0.3s;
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
</style>
<div class="container-fluid container-fluid-custom">
   <div class="page-titles">
      <h4>Checkout</h4>
      <ol class="breadcrumb">
         <li class="breadcrumb-item"><a href="javascript:void(0)"><? echo $prodName;?></a></li>
         <li class="breadcrumb-item active"><a href="javascript:void(0)">Checkout</a></li>
      </ol>
   </div>
   <div class="row">
      <div class="col-xl-12">
	   <form method="post" class="cart" action="<? echo $BASE_URL;?>shop-wallet-checkout.php" id="form_wallet">
         <div class="card">
            <div class="card-body">
               <div class="row">
                  <div class="col-lg-4 order-lg-2 mb-4">
                     <h4 class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Details</span>
                     </h4>
                     <ul class="list-group mb-3">
                        <li class="list-group-item d-flex justify-content-between lh-condensed">
                           <div>
                              <h6 class="my-0"><? echo $prodName;?></h6>
                              <small class="text-muted"><? echo $prodDesc;?></small>
                           </div>
                           <span class="text-muted">$<? echo $credits; ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between lh-condensed">
                           <div>
                              <h6 class="my-0">Payment Fee:</h6>
                           </div>
                           <span class="text-muted" style="font-size: 18px; color:RED" id="spnFee">$</span>
                        </li>
						<!--
                        <li class="list-group-item d-flex justify-content-between lh-condensed">
                           <div>
                              <h6 class="my-0">VAT:</h6>
                           </div>
                           <span class="text-muted" style="font-size: 18px; color:RED" id="spnVat">$<? echo '0'; ?></span>
                        </li>
						-->
                        <li class="list-group-item d-flex justify-content-between lh-condensed">
                           <div>
                              <h6 class="my-0">Total Payable Amount:</h6>
                           </div>
                           <span class="text-muted" style="font-size: 18px; color:RED" id="spnFeeTotal">$<? echo $amount; ?></span>
                        </li>
                     </ul>
					 
						 <? if($FUTUELINK_OTHER_API == '0') { ?>
                           <input type="hidden" name="business" value="<? echo $userName_ENC;?>" />
                           <input type="hidden" name="invId" value="<? echo $invId_ENC;?>" />
                           <input type="hidden" name="credits" value="<? echo $credits_ENC;?>" />
                           <input type="hidden" id="hdAmnt" name="hdAmnt" value="<? echo $credits;?>" />
						   <input type="hidden" id="hdVat" name="hdVat" value="<? echo '0';?>" />
                           <input type="hidden" name="amount" value="<? echo $amount_ENC;?>" />
                           <input type="hidden" name="fee" value="<? echo $fee_ENC;?>" />
                           <input type="hidden" name="currency" value="<? echo $currency_ENC;?>" />
                           <input type="hidden" name="ak" value="<? echo $apiKey_ENC;?>" />
                           <input type="hidden" name="uName" value="<? echo $uName_ENC;?>" />
                           <input type="hidden" name="uEmail" value="<? echo $uEmail_ENC;?>" />
                     <? } else if($FUTUELINK_OTHER_API == '1') { ?>
                           <input type="hidden" name="business" value="<? echo $userName;?>" />
                           <input type="hidden" name="invId" value="<? echo $invId;?>" />
                           <input type="hidden" name="credits" value="<? echo $credits;?>" />
						   <input type="hidden" id="hdVat" name="hdVat" value="<? echo '0';?>" />
                           <input type="hidden" id="hdAmnt" name="hdAmnt" value="<? echo $credits;?>" />
                           <input type="hidden" name="amount" value="<? echo $amount;?>" />
                           <input type="hidden" name="fee" value="<? echo $fee;?>" />
                           <input type="hidden" name="currency" value="<? echo $currency;?>" />
                           <input type="hidden" name="ak" value="<? echo $apiKey;?>" />
                           <input type="hidden" name="uName" value="<? echo $uNameCustomer;?>" />
                           <input type="hidden" name="uEmail" value="<? echo $uEmailCustomer;?>" />
                     <? } ?>
                        <input type="hidden" name="successUrl" value="<? echo $successUrl;?>" />
                        <input type="hidden" name="token" value="<? echo $token;?>" />
                        <input type="hidden" name="futuelink" value="<? echo $FUTUELINK_OTHER_API;?>" />
					
					<!--			
					 <ul class="list-group mb-3">
						<li class="list-group-item d-flex justify-content-between lh-condensed" <? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a href="'.$BASE_URL.$BACKEND_FOLDER.'page.php?id=39&type=1&frmId=269&fTypeId=21" target="blank">Edit</a>', $EDIT_TXT); ?>>
							<div>
							  <h6 class="my-0"><i class="fa fa-dollar"></i><? echo $title2;?></h6>
							  <small class="text-muted"><? echo $text2;?></small>
							</div>
						 </li>
						 <li class="list-group-item d-flex justify-content-between lh-condensed" <? if(trim($EDIT_TXT) != '') echo str_replace('ANCHORLINK', '<a href="'.$BASE_URL.$BACKEND_FOLDER.'page.php?id=40&type=1&frmId=269&fTypeId=21" target="blank">Edit</a>', $EDIT_TXT); ?>>
							<div>
							  <h6 class="my-0"><i class="fa fa-support"></i><? echo $title3;?></h6>
							  <small class="text-muted"><? echo $text3;?></small>
							</div>
							
						 </li>
					 </ul>
					 -->
                  </div>
                  <div class="col-lg-8 order-lg-1" style=" padding-left: 20px; ">
                     <h4 class="mb-3">Merchant Name: <? echo $merchantName;?></h4>
                     <h4 class="mb-3">Invoice Id: <? echo $invId;?></h4>
                     
					 <? $prodImg = $BASE_URL."images/ecomwallet.png";?>
						 <div>
							<img alt="" height="300" class="img-responsive" src="<? echo $prodImg;?>"  style="margin-bottom: 25px;">
						 </div>
						 
                     <div class="row">
                        <hr class="mb-4"/>
						
						<div class="userInfo">
							<div class="form-group col-md-6">
								<label class="control-label">First Name*</label>
								<div class="controls"><input type="text" maxlength="50" name="txtFName" id="txtFName" class="form-control" value=""></div>
							</div>
							<div class="form-group col-md-6">
								<label class="control-label">Last Name*</label>
								<div class="controls"><input type="text" name="txtLName" id="txtLName" maxlength="50" class="form-control" value=""></div>
							</div>      
							<div class="form-group col-md-6">
								<label class="control-label">Email*</label>
								<div class="controls"><input type="text" name="txtEmail" id="txtEmail" maxlength="50" class="form-control" value="<? echo $uEmailCustomer; ?>" readonly> </div>
							</div>
							<div class="form-group col-md-6">
								<label class="control-label">Phone # *</label>
								
								<input name="code" id="code" type="hidden" value="<? echo (isset($_POST['code']) ? $_POST['code'] : ''); ?>"/> 
								<input name="iso2" id="iso2" type="hidden" value="<? echo (isset($_POST['iso2']) ? $_POST['iso2'] : ''); ?>"/>
								<div class="controls"><input type="number" name="txtPhone" id="txtPhone" maxlength="50" value="" class="form-control"> </div>
							</div>
							
							<div class="form-group col-md-6">
								<label class="control-label">Address*</label>
								<div class="controls">
									<input class="form-control" name="txtAddress" id="txtAddress" placeholder="" type="text" value=""> 
								</div>
							</div>
							<div class="form-group col-md-6">
								<label class="control-label">State*</label>
								<div class="controls">
									<input class="form-control" name="txtState" id="txtState" placeholder="" type="text" value=""> 
								</div>
							</div>
							<div class="form-group col-md-6">
								<label class="control-label">City*</label>
								<div class="controls">
									<input class="form-control" name="txtCity" id="txtCity" placeholder="" maxlength="50" type="text" value=""> 
								</div>
							</div>
							<div class="form-group col-md-6">
								<label class="control-label">Zip*</label>
								<div class="controls">
									<input class="form-control" name="txtZip" id="txtZip" placeholder="" maxlength="20" type="text" value=""> 
								</div>
							</div>
						</div>
						<div class="clear"></div> 
							
						 <div class="form-group col-md-12">
							<label class="control-label">Country*</label>
							<div class="controls">
							  <select class="form-control" name="country" id="countryVat" required style=" border: 1px solid #ccccc6; ">
								<option value="">Please Select Country</option>
								<? FillCombo('', 'SELECT ISO AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>
								</select> 
							</div>
						</div>
						<div class="form-group col-md-12 currency_binance">
						   <label for="amount">Currency: </label>
						   <select class="form-control" id="currencyBinance" placeholder="Currency you want to Pay" name="currencyBinance">
								<option value="USDT">USDT</option>
								<option value="BUSD">BUSD</option>
						   </select>
						</div>
						
						
                        <div class="d-block my-3  col-md-12">
                        <h4 class="mb-3">Payment Method</h4>
                           <?
                              $k = 0;
							  $firstPaymentMethod = '';
                              while($row = $objDBCD14->fetchNextObject($rsPMethods))
                              { 
								  //First payment method 
								    if($k == 0){
										$firstPaymentMethod = $row->PaymentMethodId;  
								    }
                                  // Ignore Final amount variable
								  $finalAmount = $row->ShopFee + $amount;
								  $percentage = $amount * ($row->ShopFee/100);
								  
								  $newAmount = $percentage+$amount;
								  $flat = $row->Flat;
								  $fee_percentage = $row->FeePercent;
								  
								  $vat = 0;
								  $feeActual = $amount * ($row->FeeReal/100);
								  $feeActual = $feeActual + $row->FlatReal;
								  $flatPercent = $row->FeeTax;
								  $vat = $feeActual * ($row->FeeTax/100);
								  $radarFee = $row->RadarFee;
								  $commFeePmtd = $row->OwnerFeeComm;
								  
								  $commFee = 0;
								  if(isset($row->PaymentMethodId)){
									 $commFee = calculateAdminCommFee($row->PaymentMethodId, $amount, $objDBCD14);
								  }
								
								  $newAmount = $newAmount + $vat +$flat+$radarFee+$commFee;
								  
								  $feeWithHtml = '(' . $fee_percentage . '% + ' . $flat . ' + ' . $vat . ')';
									
								  $imgName = 'images/payment/mobile-payment.png';
								  if($row->PayImage != '')
									$imgName = "uplds$THEME/".$row->PayImage;	
                              ?>
							  <!--
                               <div class="custom-control custom-radio mb-2">
                                  <input id="<? echo stripslashes($row->PaymentMethod); ?>" onclick="calculateShipping();" name="pMethod" value="<? echo $row->PaymentMethodId; ?>" <? if($k == 0) echo 'checked'; ?> type="radio" class="custom-control-input paymentMethod" data-id="<? echo stripslashes($row->PaymentMethodId); ?>" data-fee="<? echo stripslashes($percentage); ?>" data-fee-percent="<? echo stripslashes($fee_percentage); ?>" data-vat="<? echo stripslashes($vat); ?>" data-total="<? echo stripslashes($newAmount); ?>" data-flat="<? echo stripslashes($flat); ?>">
                                  <label class="custom-control-label" for="<? echo stripslashes($row->PaymentMethod); ?>"><? echo stripslashes($row->PaymentMethod); ?></label>
                               </div>
							   -->
							   
							   <label class="span4">
								
								 <input style="margin:0;" id="<? echo stripslashes($row->PaymentMethod); ?>" onclick="calculateShipping();" name="pMethod" value="<? echo $row->PaymentMethodId; ?>" <? if($k == 0) echo 'checked'; ?> type="radio" class="gateways" data-id="<? echo stripslashes($row->PaymentMethodId); ?>" data-fee="<? echo stripslashes($percentage); ?>" data-fee-percent="<? echo stripslashes($fee_percentage); ?>" data-vat="<? echo stripslashes($vat); ?>" data-total="<? echo stripslashes($newAmount); ?>" data-flat="<? echo stripslashes($flat); ?>" data-comm="<? echo $commFee; ?>">
								 
								<div style="height:140px;width: 140px; border-radius: 100%; padding: 0px;text-align: center; align-items: center;justify-content: center; display: flex; margin: 0 auto;">
									<span class="w-100">
										<img src="<? echo $imgName; ?>" class="w-100" style="border-radius: 100%;" />
									</span>
								</div>
								<p class="mt-3" style="line-height: 19px;text-align: center;font-weight: bold; font-size: 14px;"> <? echo stripslashes($row->PaymentMethod); ?></p>
								</label>
										
                           <? 
						   
                               if($k == 0){
                                    echo '<script>
									setTimeout(function(){
										
									document.getElementById("spnFee").innerHTML = "$'.$feeWithHtml.'";
    						        document.getElementById("spnFeeTotal").innerHTML = "$'.$newAmount.'";
    						        document.getElementById("hdVat").value  = "'.$vat.'";
									}, 1500);
									</script>';
                               }
                                
						   $k++;
                              }
                              ?>
                        </div>
					</div>	
                        <hr class="mb-4">
						<input type="hidden" value="<? echo $BASE_URL; ?>" name="baseURL" id="baseURL" />
                        <button class="btn btn-primary btn-lg btn-block checkout" type="submit">Continue to checkout</button>
						
						<div id="error_div" class="alert alert-danger mt-1">
							<span id="msg_error"> </span> 
							<a class="" style=" color: #1eaae7; font-weight: 600; margin-left: 8px; " href="<? echo trim($merchantUrl,"/").'/buycredits.php'; ?>">Click here to go back</a>
						</div>	
							
                  </div>
               </div>
            </div>
         </div>
		 </form>
      </div>
   </div>
</div>
<? include "template$THEME/shop-front-footer.php"; ?>
<script src="<? echo $BASE_URL;?>template1/newTheme/shop_assets/newHtml/js/jquery.validate.js"></script>

<!-- REQUIRED International numbering  -->
<script src="<?php echo @$BASE_URL.'template'.$THEME; ?>/vendor/intel-input/intlTelInput.min.js" ></script>
<link rel="stylesheet" href="<?php echo @$BASE_URL.'template'.$THEME; ?>/vendor/intel-input/intlTelInput.min.css"  />
<script src="<?php echo @$BASE_URL.'template'.$THEME; ?>/vendor/intel-input/utils.js"></script>
	
	<script>
		var input = document.querySelector("#txtPhone");
			window.intlTelInput(input, {
				separateDialCode: true,
				nationalMode:true,
				initialCountry: '<? echo (isset($_POST['iso2']) ? $_POST['iso2'] : 'us');?>',
				customPlaceholder: function (
					selectedCountryPlaceholder,
					selectedCountryData
				) {
					//alert(selectedCountryData.iso2);
					
					$('#code').val(selectedCountryData.dialCode);
					$('#iso2').val(selectedCountryData.iso2);
					return "e.g. " + selectedCountryPlaceholder;
				},
			});
	</script>

<script>
	<? if($firstPaymentMethod == 28){ ?>
		if(<? echo $firstPaymentMethod; ?> == 28){
			$('.userInfo').fadeIn();
			$('.cart').attr('id', 'form_wallet_others');
		}else{
			$('.userInfo').fadeIn();
			$('.cart').attr('id', 'form_wallet');
		}
	<? } ?>
	
    $( ".paymentMethod" ).change(function() {
        
		$('input').removeClass('error');
        var id = $(this).attr('data-id');
		if(id == 28){
			$('.userInfo').fadeIn();
			
			var validator = $( "#form_wallet" ).validate();
			validator.destroy();
 
			$('.cart').attr('id', 'form_wallet_others');
			$('#form_wallet_others').validate({
				ignore: ".ignore",
				rules: {
					country: {
						required: true
					}
				},
				messages: {
					country: {
						required: "<span class='error_msg'>please select country</span>"
					}
				}
			});
			
		}else{
			$('.userInfo').fadeIn();
			$('.cart').attr('id', 'form_wallet');
			var validator = $( "#form_wallet_others" ).validate();
			validator.destroy();
			$('#form_wallet').validate({
				ignore: ".ignore",
				rules: {
					txtAddress: 'required',
					txtState: 'required',
					txtCity: 'required',
					txtZip: 'required',
					txtFName: {
						required: true
					},
					txtLName: {
						required: true
					},
					txtPhone: {
						required: true

					},
					txtEmail: {
						required: true
					},
					country: {
						required: true
					}
				},
				messages: {
					txtAddress: "<span class='error_msg' >please enter address</span>",
					txtState: "<span class='error_msg' >please enter state</span>",
					txtCity: "<span class='error_msg' >please enter city</span>",
					txtZip: "<span class='error_msg' >please enter zip</span>",
					txtFName: {
						required: "<span class='error_msg'>please enter first name</span>"
					},txtLName: {
						required: "<span class='error_msg'>please enter last name</span>"
					},txtPhone: {
						required: "<span class='error_msg'>please enter contact no</span>"
					},
					txtEmail: {
						required: "<span class='error_msg'>please enter email</span>"
					},
					country: {
						required: "<span class='error_msg'>please select country</span>"
					}
				}
			});
			
		}
        var vat = $(this).attr('data-vat:');
        var fee = $(this).attr('data-fee');
        var fee_percent = $(this).attr('data-fee-percent');
        var total = $(this).attr('data-total');
        var flat = $(this).attr('data-flat');
        
        // document.getElementById("spnFee").innerHTML = '$'+fee;
        // document.getElementById("spnFeeTotal").innerHTML = "$"+total;
    });
	
	/* $("#countryVat").change(function () {
		var country = $(this).val();
		var p_id = $("input[name='pMethod']:checked").val();;
		var amount = $('#hdAmnt').val();
		
		$.ajax({
			type: "POST",
			url: " <? echo $BASE_URL; ?>get_country_vat_details.php",
			dataType: "JSON",
			data: {
				country: country,
				amount: amount,
				p_id: p_id
			},
			success: function (response) {
				$('#spnFeeTotal').html('$'+response.amount);
				$('#spnVat').html('$'+response.vat);
				$('#hdVat').val(response.vat);
			}
		});
	}); */
	
	$(document).ready(function(){
		//Form
		$('#form_wallet').validate({
			ignore: ".ignore",
			rules: {
				txtAddress: 'required',
				txtState: 'required',
				txtCity: 'required',
				txtZip: 'required',
				txtFName: {
					required: true
				},
				txtLName: {
					required: true
				},
				txtPhone: {
					required: true

				},
				txtEmail: {
					required: true
				},
				country: {
					required: true
				}
			},
			messages: {
				txtAddress: "<span class='error_msg' >please enter address</span>",
				txtState: "<span class='error_msg' >please enter state</span>",
				txtCity: "<span class='error_msg' >please enter city</span>",
				txtZip: "<span class='error_msg' >please enter zip</span>",
				txtFName: {
					required: "<span class='error_msg'>please enter first name</span>"
				},txtLName: {
					required: "<span class='error_msg'>please enter last name</span>"
				},txtPhone: {
					required: "<span class='error_msg'>please enter contact no</span>"
				},
				txtEmail: {
					required: "<span class='error_msg'>please enter email</span>"
				},
				country: {
					required: "<span class='error_msg'>please select country</span>"
				}
			}
		});
	});
	$(document).ready(function(){
		//Form
		$('#form_wallet_others').validate({
			ignore: ".ignore",
			rules: {
				country: {
					required: true
				}
			},
			messages: {
				country: {
					required: "<span class='error_msg'>please select country</span>"
				}
			}
		});
	});
</script>