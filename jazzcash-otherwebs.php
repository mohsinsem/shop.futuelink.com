<? 
require('include/php/startsession.php');
include 'header_includes.php';
include 'shop-header.php';
?>
<link rel = "stylesheet" href = "https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css"/>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> 
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js" integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8shuf57BaghqFfPlYxofvL8/KUEfYiJOMMV+rV" crossorigin="anonymous"></script> 
<script src="https://js.stripe.com/v3/"></script>
	
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>JazzCash</title> 
<style>

.dpx{
  /* display:flex;
  align-items:center;
  justify-content:space-around; */
}
.dpx label{
	line-height: 10px;
    margin: 0px 10px;
}
.option-input {
  -webkit-appearance: none;
  -moz-appearance: none;
  -ms-appearance: none;
  -o-appearance: none;
  appearance: none;
  position: relative;
  top: 5.33333px;
  right: 0;
  bottom: 0;
  left: 0;
  height: 25px;
  width: 25px;
  transition: all 0.15s ease-out 0s;
  background: #cbd1d8;
  border: none;
  color: #fff;
  cursor: pointer;
  display: inline-block;
  margin-right: 0.5rem;
  outline: none;
  position: relative;
  z-index: 1000;
}
.option-input:hover {
  background: #9faab7;
}
.option-input:checked {
  background: #103178;
}
.option-input:checked::before {
  width: 28px;
  height: 28px;
  display:flex;
  /* content: '\f00c'; */
  font-size: 25px;
  font-weight:bold;
  position: absolute;
  align-items:center;
  justify-content:center;
  font-family:'Font Awesome 5 Free';
}
.option-input:checked::after {
  -webkit-animation: click-wave 0.65s;
  -moz-animation: click-wave 0.65s;
  animation: click-wave 0.65s;
  background: #103178;
  content: '';
  display: block;
  position: relative;
  z-index: 100;
}
.option-input.radio {
  border-radius: 50%;
}
.option-input.radio::after {
  border-radius: 50%;
}

@keyframes click-wave {
  0% {
    height: 40px;
    width: 40px;
    opacity: 0.35;
    position: relative;
  }
  100% {
    height: 200px;
    width: 200px;
    margin-left: -80px;
    margin-top: -80px;
    opacity: 0;
  }
}
	.customBgCoinIo {
		padding: 2px 9px 30px 8px;
		margin-top: 17px;
		/* background: #e4e4f1; */
		border-radius: 14px;
		color: #050505f5;
		/* height: 105px; */
	}	
	.iti--separate-dial-code{
		width: 100% !important;
	}
	.chargable{
		background: #e4e4f1;
		font-weight: 700;
	}
	.containerCustom{
		display:none;
	}
	.page-title , h3{
		font-size: 28px;
		margin: 0px;
		padding: 0px;
	}
	.p_email{
		display: none;
	}
	label{
		margin-top: 10px;
	}
	.currencyChains{
		display: none;
	}
	.pay-form {
		margin: 0 auto;
		margin-top: 2%;
		position: relative;
		width: 100%;
		height: auto;
		max-width: 790px;
		padding: 30px;
		border: 2px solid hsl(199deg 100% 43% / 15%);
		border-radius: 20px;
		background-color: #fff;
		box-shadow: 0 -20px 60px 0 hsl(0deg 0% 86% / 30%);
	}
	.pay-h1 {
		margin-top: 15px;
		margin-bottom: 15px;
		color: #000;
		font-size: 19px;
		line-height: 33px;
		font-weight: 400;
		text-transform: none;
		margin: 0px;
	}
	.merchant-card {
		display: flex;
		padding: 15px 30px;
		flex-direction: column;
		justify-content: flex-start;;
		border: 1px hsla(0,0%,74.1%,.15);
		border-radius: 0;
		background-color: rgba(231,231,255,.3);
		
	}
	.touchless-button:hover {
		background-color: #4b8df8ad;
		color: #fff;
	}
	.touchless-button {
		min-height: 40px;
		margin-top: 20px;
		border-radius: 30px;
		background-color: #3989c6;
		transition: all .4s ease;
		font-family: "Mamo Sans",sans-serif;
		color: #fff;
		font-size: 16px;
		font-weight: 500;
		text-align: center;
		width: 400px;
		border: none;
	}
	.alert h2{
		font-size: 25px;
		margin: 10px
	}
	.col img{
		margin-bottom: 19px;
	}
	textarea{height:250px;}
	.pay-h1 span{
		color: #0097da;
		font-weight: 800;
	}
	form{
		 margin-top: 20px;
	}
	@media (max-width: 768px) {
		.touchless-button {
			width: 280px;
		}
		.pay-form , .merchant-card{
			padding: 9px;
		}
		.pay-form {
			width: 100%;
		}
	}

	.radio-chains label{
		background: #e9e9ef !important;
    	color: #1d1d42 !important;
	}
	.radio-item.radio-chains {
		display: inline-block;
		min-width: 50%;
	}
	
/* .radio-section {
	display: flex;
	align-items: center;
	justify-content: center;
	height: 100vh;
} */

.radio-item {
    min-width: 143px;
    display: inline-block;
}
.radio-item [type="radio"] {
	display: none;
}
.radio-item + .radio-item {
	margin-top: 15px;
}
.radio-item label {
	display: block;
	padding: 5px 50px;
	background: #1d1d42;
	border: 2px solid rgba(255, 255, 255, 0.1);
	border-radius: 8px;
	cursor: pointer;
	font-size: 16px;
	font-weight: 400;
	min-width: 80px;
	white-space: nowrap;
	position: relative;
	transition: 0.4s ease-in-out 0s;
	color: #fff;
	margin-right: 7px;
	margin-top: 0px;
}
.radio-item label:after,
.radio-item label:before {
	content: "";
	position: absolute;
	border-radius: 50%;
}
.radio-item label:after {
	
	height: 21px;
    width: 20px;
    border: 2px solid #ffcc00;
    left: 21px;
    top: calc(50% - 13px);
}
.radio-item label:before {
	background: #ffcc00;
	height: 20px;
	width: 20px;
	left: 21px;
	top: calc(50%-5px);
	transform: scale(5);
	opacity: 0;
	visibility: hidden;
	transition: 0.4s ease-in-out 0s;
}
.radio-item [type="radio"]:checked ~ label {
	border-color: #524eee;
}
.radio-item [type="radio"]:checked ~ label::before {
	opacity: 1;
	visibility: visible;
	transform: scale(1);
}
  </style>

  <? 
	$LOGO_PATH = '';
	$FAV_ICO = '';
	$THEME = 1;
	$rSetLogo = $objDBCD14->query("SELECT LogoId, LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId IN (4)");
	while($rw = $objDBCD14->fetchNextObject($rSetLogo))
	{
		if (isset($rw->LogoPath) && $rw->LogoPath != '')
		{
			if($rw->LogoId == '4')
				$LOGO_PATH = "uplds$THEME/".$rw->LogoPath;
		}
	}
	
	
	$invId_ENC = isset($_GET['invId']) ? $purifier->purify(check_input($_GET['invId'], $objDBCD14->dbh)) : '';
	$invId = base64_decode($invId_ENC);

	$rowP = $objDBCD14->queryUniqueObject("SELECT IsStore, APIUsername, APIPassword, B.APIUsernameDev, B.APIPasswordDev, B.IsLiveMode, A.PaymentMethod as 'PaymentMethodId', A.ShippingFName,A.PaymentStatus,A.CryptoAmount,A.OrderPaymentId, B.APIUsername, B.APIPassword, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND PaymentStatus = 1 AND A.PaymentMethod = '46' AND  IsRakCronProcess = 0 AND OrderPaymentId = $invId");

	
	$credits = $rowP->Credits;
	$amount = $rowP->Amount;
	$pMethod = $rowP->PaymentMethodId;
	$name = $rowP->ShippingFName;
	$email = $rowP->PayerEmail;
  ?>
<div class="container-main">
<div class="container">
	<div class="pay-form-wrap pay-form">
		<div class="row-fluid contentment">
			<div class="span8 align-left body-content">
				
                <div class="subcontainerfullwidth merchant-card">
				
				<div class="col text-center">
					<a href="javascript:void(0)">
						<img width="280" src="<?php echo "https://" . $_SERVER['SERVER_NAME'].'/'.$LOGO_PATH; ?>">
					</a>	
				</div>
				<h2 class="pay-h1">Invoice# <? echo $invId; ?></h2>
				
				<table border="0" cellspacing="0" cellpadding="0" class="modalBody">
                    <tfoot>
                        <tr>
                            <td colspan="2"></td>
                            <td colspan="2">Amount</td>
                            <td class="pay-h1"><span>$<?php echo $credits; ?></span></td>
                        </tr>
                       
						
                        <tr class="chargable">
                            <td colspan="2"></td>
                            <td colspan="2">Total Amount</td>
                            <td class="pay-h1"><? echo '<span id="total">$'.($amount).'</span>'; ?></td>
                        </tr>
						
						<?php

						// For JAZZCASH
						if($pMethod == 46){ 
							
							$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE Currency = 'PKR'");
							if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
							{
								$cCurr = $rwCurr->CurrencyAbb;
								$cRate = $rwCurr->ConversionRate;
							}

							//$INV_CURRENCY = $cCurr;
							$CNV_AMOUNT = roundMe_2Digits($amount * $cRate);
							
							
							?>
							<tr class="chargable">
								<td colspan="2"></td>
								<td colspan="2">Chargeable Amount</td>
								<td class="pay-h1"><? echo '<span id="chargable_amount">'.$cCurr.' '.$CNV_AMOUNT.'</span>'; ?></td>
							</tr>
						<? } ?>
						
                    </tfoot>
                </table>
				
					<?php

					$showForm = true;
					
					if(isset($_POST['payAppleBtn']) && $_POST['payAppleBtn'] == 1 && $_POST['pMethod'] == 38){
						$showForm = false;
					}

					if($showForm == true){ ?>
						<form  method="post" name="contact" id="contact" action="process_bitmap_jazzcash.php">

                        <div  class="row">	
			
							<?
							 
                            if(isset($_REQUEST['success']) && $_REQUEST['success'] == '1')
                                echo '<div class="clsError" style="font-size:22px;">Your card has been charged successfully. Credits added to your account!</div>';
                            else if(isset($_REQUEST['success']) && $_REQUEST['success'] == '2')
                                echo '<div class="clsError" style="font-size:22px;">Your card has been charged successfully. Payment in REVIEW, please contact admin to add!</div>';
                            if(isset($_REQUEST['failure']) && $_REQUEST['failure'] != '')
                                echo '<div class="clsError" style="font-size:22px;">Payment failed: '.$_REQUEST['failure'].'</div>';?>
                            <div class="span6">
                                <div class="control-group col-md-6">
                                    <label class="control-label">Full Name*</label>
                                    <div class="controls"><input type="text" maxlength="50" name="txtFName" class="form-control" value="<? echo $name; ?>" readonly /></div>
                                </div>     
                                <div class="control-group col-md-6">
                                    <label class="control-label">Email*</label>
                                    <div class="controls"><input type="text" name="txtEmail" maxlength="50" class="form-control"  value="<? echo $email;?>" readonly /> </div>
                                </div>
								
	                        </div>  

                            <div class="span6">
                                <div class="clear"></div> 

								<!-- For coin base only -->
								<?php 
								
								if($pMethod == 46){ // JazzCash ?>
									
									<div class="">
										<div class="customBgCoinIo">
											<div class="control-group col-md-12">
												<label class="control-label">Choose Type*</label>
												<div class="controls">
													<section class="radio-section">
														<div class="radio-list">
															<div class="radio-item">
																<input name="txtCurrencyJazz" id="radio001" type="radio" value="1" checked>
																<label for="radio001">Credit card</label>
															</div>

															
															<!-- <div class="radio-item">
																<input name="txtCurrencyJazz" id="radio002" type="radio" value="2">
																<label for="radio002">JazzCash Wallet/ Mobile#</label>
															</div> -->

														</div>
													</section>
												</div>
											</div>
										</div>
										<div id="walletForm" style="display: none; padding: 10px 20px;">
											<img src="../jazzcash/img/logo_JazzCash.png" alt="Loading..." style="margin-top: 25px;" />
											<div class="form-group">
												<label for="mobile">Mobile #</label>
												<input type="text" class="form-control" id="walletNumber" name="mobile" placeholder="Enter Mobile #" value="" >
											</div>

											<div class="form-group">
												<label for="cnic">CNIC # (Last 6 digits)</label>
												<input type="text" class="form-control" id="cnic" name="cnic" placeholder="Enter CNIC #" value="" >
											</div>
										</div>
										
									</div>


								<? } ?>

                            </div>
							
							<div class="col-md-12">
								<div class="controls text-center">
									<input type="submit" class="touchless-button" name="btnPPPro" id="submitForm" value="Submit" />

									<div id="loader" style="display:none;">
										<img src="<? echo "https://" . $_SERVER['SERVER_NAME']; ?>/img/preview2.gif" alt="Loading..." style="width: 60px; margin-top: 10px;" />
										<p>Please wait, your request has been processing.</p>
									</div>
									
									<input type="hidden" name="updateData" value="no" />
									<input type="hidden" name="invId" value="<? echo $invId; ?>" />
									<input type="hidden" name="text" value="<? echo $_GET['text']; ?>" />
								</div>
							</div>
                		</div>  
					<?php } ?>
                <div class="clear"></div> 
       
                <hr style="border-top:#eee solid 1px" /> <br />
			</form>
			<hr />
		</div>
    </div>
    <div style="text-align: center;"></div>
            </div>
        </div>        
     </div>                
</div>  



<script>

	$(document).ready(function() {
		// Function to check and toggle the form based on the selected radio button
		function toggleForm() {
			if ($('input[name="txtCurrencyJazz"]:checked').val() == '2') {
				$('#walletForm').show(); // Show form if JazzCash is selected

				$('.touchless-button').attr('id', 'submitForm');
			} else {
				$('#walletForm').hide(); // Hide form for other options
				$('.touchless-button').removeAttr('id', 'submitForm');
			}
		}

		// Trigger the function on page load and when a radio button is changed
		toggleForm();
		$('input[name="txtCurrencyJazz"]').change(function() {
			toggleForm();
		});
	});

	$('#submitForm').click(function(e) {
        if ($('input[name="txtCurrencyJazz"]:checked').val() == '2') {

			$('#loader').show();
			$(this).prop('disabled', true);

			setTimeout(function() { 
				var mobileNumber = $('#walletNumber').val();
				var cnic = $('#cnic').val();
				
				e.preventDefault();
				var isValid = true;

				// Mobile number validation: must be 11 digits (example for Pakistani number)
				if (!/^\d{11}$/.test(mobileNumber)) {
					alert("Please enter a valid 11-digit mobile number.");
					isValid = false;

				}
				
				// CNIC validation: must be 13 digits
				if (!/^\d{6}$/.test(cnic)) {
					alert("Please enter a valid last 6-digit CNIC.");
					isValid = false;
				}

				
				if ($('input[name="txtFName"]').val() === "") {
					isValid = false;
				}
				if ($('input[name="txtLName"]').val() === "") {
					isValid = false;
				}
				if ($('input[name="txtEmail"]').val() === "") {
					isValid = false;
				}
				if ($('input[name="txtPhone"]').val() === "") {
					isValid = false;
				}
				if ($('input[name="txtAddress"]').val() === "") {
					isValid = false;
				}
				if ($('input[name="txtCity"]').val() === "") {
					isValid = false;
				}

				
				if (isValid) {

					$('#loader').show();
					$('#submitForm').prop('disabled', true);

					$('#contact').submit();
				} else {

					$('#loader').hide();
					$('#submitForm').prop('disabled', false);

					alert("Please fill all the fields.");
				}
				
			}, 2000);
			
           

        }
		else{


			e.preventDefault();

			var isValid = true;
			
			if ($('input[name="txtFName"]').val() === "") {
				isValid = false;
			}
			if ($('input[name="txtLName"]').val() === "") {
				isValid = false;
			}
			if ($('input[name="txtEmail"]').val() === "") {
				isValid = false;
			}
			if ($('input[name="txtPhone"]').val() === "") {
				isValid = false;
			}
			if ($('input[name="txtAddress"]').val() === "") {
				isValid = false;
			}
			if ($('input[name="txtCity"]').val() === "") {
				isValid = false;
			}

			
			if (isValid) {

				$('#loader').show();
				$(this).prop('disabled', true);

				$('#contact').submit();
			} else {
				alert("Please fill all the fields.");
			}
		}
    });

	/* $(document).on('change','#countryVat',function (){		  
		var country = $(this).val();
		//alert(country);
		$.ajax({
			type: "POST",
			url: '<? echo "https://" . $_SERVER['SERVER_NAME']; ?>/get_country_vat_details.php',
			dataType: 'json',
			data: {country: country, invId: <?php echo $invId; ?>},
			success: function (result) {
				$('#amount_converted').val(result.amount_aed);
				$('#total').html('$'+result.amount);
				$('#vat').html('$'+result.vat);
				$('#vatPercent').html(result.vatPercent);
				$('#chargable_amount').html('AED '+result.amount_aed);
			}
		});
	}); */

	$(document).on('change','.txtCurrency',function (){		  
		var currency = $(this).val();
		//alert(country);
		$.ajax({
			type: "POST",
			url: '<? echo "https://" . $_SERVER['SERVER_NAME']; ?>/include/ajax/modules/get_gateio_currency_chains.php',
			dataType: 'json',
			data: {currency: currency},
			success: function (result) {
				
				$('.currencyChains').css('display','block');

				$('.chainHtml').html(result.html);
			}
		});
	});
</script>



	<!-- REQUIRED International numbering  -->
	<script src="../template1/vendor/intel-input/intlTelInput.min.js" ></script>
	<link rel="stylesheet" href="../template1/vendor/intel-input/intlTelInput.min.css"  />
	<script src="../template1/vendor/intel-input/utils.js"></script>
		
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

<? 
if($payTypeId == 20){
	exit;	
}		
// Gate IO
if($_POST['pMethod'] == 45){ ?>
	<script> 
		setTimeout(function() { 
			$('#radio0').trigger('click');
		}, 1500);
	</script>
<?php }	
?>
