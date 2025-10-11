<? include "template$THEME/shop-front-header.php"; 

$isLoginDisable = 0;
$checkIp = ipBlocked($objDBCD14);   
if($checkIp == true){
	$isLoginDisable = 1;	
}
?>
<script src='https://www.google.com/recaptcha/api.js'></script>
<link rel="stylesheet" href="<? echo @$BASE_URL; ?>libraries/country_plugin/build/css/intlTelInput.css">
<style>		
	.user-access-page {
		padding: 50px 0px 50px 0px;
	}
	.main-container{
		padding-bottom: 30px;
	}
	body .theme-button{
		background: linear-gradient(120deg, #103178 0%, #103178 100%);
	}
	.user-access-page .main-container .login-form input{
		border: 1px solid #d3d5de !important;
	}
	.user-access-page .main-container .login-form input{
		height: 45px !important;
	}
	.box .box-category {
		padding: 9px 13px;
	}
	.box-category ul {
		list-style: none;
		padding: 0px;
		margin: 0px;
		line-height: 2.6;
		font-size: 0.9286em;
	}
	.box .box-heading {
		background: #1d4293;
		border-bottom: 1px solid #ddd;
		font-size: 0.9286em;
		font-weight: 700;
		line-height: 1.4;
		padding: 4px 0px;
		margin: 0;
		text-transform: uppercase;
		position: relative;
		-webkit-transition: all 0.25s ease 0s;
		-moz-transition: all 0.25s ease 0s;
		transition: all 0.25s ease 0s;
		border-radius: 6px 6px 0 0;
		-webkit-border-radius: 6px 6px 0 0;
		-moz-border-radius: 6px 6px 0 0;
	}
	
	.fb {
	  background-color: #3B5998;
	  color: white;
	}
	
	.fb:hover {
	  background-color: #3b5998cc;
	  color: white !important;
	}

	.google {
	  background-color: #dd4b39;
	  color: white;
	}
	.google:hover  {
	  background-color: #dd4b39d4;
	  color: white !important;
	}
	.col{
		margin-top: 30px;
	}
	.iti {
		width: 100%;
		margin-bottom: 20px;
	}
	#country{
		margin-bottom: 20px;
	}
	.user-access-page .main-container .login-form input{
		margin-bottom: 2px;
	}
	.help-block{
		color: #aeaeae;
	}

	.inner-box {
		background: #fff;
		border-radius: 12px;
		box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
		padding: 30px;
		height: 100%;
	}
	.inner-box h2 {
		margin-bottom: 20px;
		font-size: 21px !important;
	}
	.product-item {
		display: flex;
		align-items: center;
		gap: 15px;
		margin-bottom: 20px;
		padding-bottom: 20px;
		border-bottom: 1px solid #e9ecef;
	}
	.product-image-placeholder {
		width: 80px;
		height: 80px;
		background-color: #f8f9fa;
		border: 1px solid #e9ecef;
		border-radius: 8px;
		display: flex;
		align-items: center;
		justify-content: center;
		flex-shrink: 0;
		position: relative;
	}
	.placeholder-text {
		color: #6c757d;
		font-size: 20px;
		font-weight: 600;
		text-align: center;
		line-height: 1;
	}
	.product-details h4 {
		margin: 0 0 5px 0;
		color: #333;
		font-size: 16px;
		font-weight: 600;
	}
	.product-details p {
		margin: 0;
		color: #666;
		font-size: 14px;
	}
	.checkout-custom-field{
		line-height: 1.3;
	}
	.user-access-page .main-container .inner-box {
		padding: 35px 29px 10px 29px;
		min-height: 390px;
	}
	.total-section {
		display: flex;
		justify-content: space-between;
		align-items: center;
		padding-top: 2px;
		/* border-top: 2px solid #e9ecef; */
		margin-top: 20px;
	}
	.total-label {
		font-size: 20px;
		font-weight: 600;
		color: #333;
	}
	.total-amount {
		font-size: 24px;
		font-weight: 700;
		color: #333;
	}
	.product-price {
		font-size: 18px;
		font-weight: 600;
		color: #333;
		margin-left: auto;
	}
	.product-image-placeholder img {
		height: 60px;
		border-radius: 7%;
		width: 60px;
	}
	.order-summary h6{
		font-size: 15px;
	}
	@media (min-width: 1200px) {
		.container, .container-lg, .container-md, .container-sm, .container-xl {
			max-width: 1340px;
		}
	}
</style>	
	<div class="container main-page-wrapper user-access-page">
		<?
		
		$rsSetings = $objDBCD14->queryUniqueObject("SELECT CanLoginFrmFb, CanLoginFrmGoogle FROM tbl_gf_email_settings");
		
		$LOGO_PATH = '';
		$FAV_ICO = '';

		$rSetLogo = $objDBCD14->query("SELECT LogoId, LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId IN (4)");
		while($rw = $objDBCD14->fetchNextObject($rSetLogo))
		{
			if (isset($rw->LogoPath) && $rw->LogoPath != '')
			{
				if($rw->LogoId == '4')
					$LOGO_PATH = "uplds$THEME/".$rw->LogoPath;
			}
		}
		?>

		<div class="main-container row">
			<div class="col-md-7">
				<div class="inner-box">

					<? 
						if(trim($errorMsg) != '')
							echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Error! </strong>   '.$errorMsg.'</div>';
						if(isset($_REQUEST['errorMsg']) && $_REQUEST['errorMsg'] != '')
							echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Error! </strong>   '.$_REQUEST['errorMsg'].'</div>';
					?>
					
					<div class="checkout-header">
					<h2>Checkout</h2>
					<p>Complete your order by providing your information and selecting payment method.</p>
					</div>
					
					<?php if($isLoginDisable == 1){
							echo '<div class="alert alert-danger mt-lg" id="contactError"><strong>Error! </strong>Your IP is Blocked, Please contact admin to unblock.</div>';
					}else{ ?>
						<form  method="POST" class="login-form" autocomplete="off">
							<input type="hidden" name="storeId" value="<?php echo htmlspecialchars($_REQUEST['storeId'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" />
							<input type="hidden" name="txtRtlCheckout" value="1" />
							
							<div class="row">
								<div class="form-group col-md-6">
									<label class="mb-1"><strong>E-mail Address*</strong></label>
									<input type="email" value="<? echo $email?>" name="txtEmail" class="form-control" required />
								</div>
								<div class="form-group col-md-6 ">
									<label class="mb-1"><strong>Password*</strong></label>    
									<input type="password" autocomplete="off" class="form-control" name="txtPassword" required />    
								</div>
							</div>
							
							<div class="row">
								<div class="form-group col-md-6 ">
									<label class="mb-1"><strong>Re-Enter Password*</strong></label>    
									<input type="password" autocomplete="off" name="txtRePassword" class="form-control" required />
								</div>
								<div class="form-group col-md-6 ">
									<label class="mb-1"><strong>First Name*</strong></label>
									<input type="text" class="form-control" name="txtFName" value="<? echo $firstName;?>" required />
								</div>
							</div>
							
							<div class="row">
								<div class="form-group col-md-6 ">
									<label class="mb-1"><strong>Last Name*</strong></label>
									<input type="text" name="txtLName" class="form-control" value="<? echo $lastName;?>" required />
								</div>
								<div class="form-group col-md-6 ">
									<label class="mb-1"><strong><? echo $CDVAR155; ?>*</strong></label>
									<input name="code" id="code" type="hidden" value="<? echo (isset($_POST['code']) ? $_POST['code'] : ''); ?>"/> 
									<input name="iso2" id="iso2" type="hidden" value="<? echo (isset($_POST['iso2']) ? $_POST['iso2'] : ''); ?>"/>      
									<input name="txtPhone" id="txtPhone" maxlength="50" type="number" value="<? echo $phone;?>" class="form-control" required="required" autocomplete="off" />      
								</div>
							</div>
							
							<div class="row">
								<div class="form-group col-md-6 ">
									<label class="mb-1"><strong><? echo 'Country'; ?>*</strong></label>
									<div class="">
										<select name="country" class="form-control" required>
											<option value="">Please Select Country</option>
											<? FillCombo($countryId, 'SELECT CountryId AS Id, Country AS Value FROM tbl_gf_countries WHERE DisableCountry = 0 ORDER BY Country', $objDBCD14); ?>
										</select>
									</div>
							
								</div>

								
								<div class="form-group  col-md-6 ">
									<label class="mb-1"><strong>City*</strong></label>
									<input type="text" name="txtCity" class="form-control" value="<? echo $city;?>" required />
								</div>

							</div>
							
							<div class="row">
								<div class="form-group col-md-6 ">
									<label class="mb-1"><strong><? echo 'State'; ?>*</strong></label>
									<input name="txtState" id="txtState" maxlength="50" type="text" value="<? echo $state;?>" class="form-control" required="required" />      
								</div>

								
								<div class="form-group  col-md-6 ">
									<label class="mb-1"><strong>Zip*</strong></label>
									<input type="text" name="txtZip" class="form-control" value="<? echo $zip;?>" required />
								</div>
							</div>
							
							<div class="row">
								<div class="form-group col-md-12">
									<label class="mb-1"><strong>Address*</strong></label>
									<input type="text" name="txtAddress" class="form-control" value="<? echo $address;?>" required />
								</div>
							</div>
							
							<? if($_SERVER['HTTP_HOST'] != 'localhost') { ?>
								<div class="form-group text-center">
								<div class="g-recaptcha" style=" text-align: center; margin: 8px 20%; /* width: 100%; */ " data-sitekey="<? echo $GOOGLE_CAPTCHA_SITE_KEY;?>"></div>
								</div>
							<? } ?>
							<button type="submit" class="theme-button"><span></span>Continue</button>
							<div id="response"> </div>
						</form>
					<? } ?>
				</div> <!-- /.inner-box -->
			</div>
			<div class="col-md-5">
				<div class="inner-box" style="height: auto;">
					<h2>Summary</h2>
					<div class="checkout-right">
						<div class="order-summary">
						<? 
						if($totalItems > 0 && isset($_SESSION["CART_PRODUCTS_STORE".$storeId]))
						{
							$total = 0;
							foreach ($_SESSION["CART_PRODUCTS_STORE".$storeId] as $cartItem)
							{
								$price 		= $cartItem['productPrice'];
								$qty 		= $cartItem['productQty'];	
								$serviceId  = $cartItem['Id'];
								$apiId 		= $cartItem['apiId'];
								$apiServiceId = $cartItem['apiServiceId'];

								$total += ($price*$qty);
								$rwServiceDetails = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_store_services WHERE Id = '$serviceId'");

								$image = !empty($rwServiceDetails->Pic) 
								? $BASE_URL . 'uplds1/' . $rwServiceDetails->Pic 
								: $BASE_URL . 'uplds1/store_services/store_default_img.jpg';

								$fields = '';
								if(isset($cartItem['custom_fields'.$storeId.'_'.$serviceId])){

									foreach ($cartItem['custom_fields'.$storeId.'_'.$serviceId] as $key => $value)
									{
										$fields .= '<p class="checkout-custom-field" style="font-size:11px;color:#666;margin:2px 0;">' . $key. ': <b>'. $value . '</b> </p>';
									}
								}
							?>
								<h6> <? echo $rwServiceDetails->ServiceTitle; ?> </h6>
								<div class="product-item">
									<!-- Default placeholder image when no product image available -->
									<div class="product-image-placeholder">
										<!-- <span class="placeholder-text">AN</span> -->
										<img class="img-fluid img-responsive" src="<? echo $image; ?>" alt="<? echo $rwServiceDetails->ServiceTitle; ?>" />
									</div>
									<div class="product-details">
										<p><? echo ($rwServiceDetails->ServiceType == 1 ? 'Digital' : 'Physical'); ?> Service  <br> </p>

										<p class="checkout-custom-field" style="font-size:11px;color:#666;margin:2px 0;">Quantity: <? echo $qty; ?></p>
										<? echo $fields; ?>     
									</div>
									<div class="product-price">
										$<? echo number_format($price, 2); ?>                   
									</div>
							</div>
						<? } } ?>	

							<div class="total-section">
								<div class="total-label">Total</div>
								<div class="total-amount">$<? echo number_format($total, 2); ?> </div>
							</div>
								</div> <!-- /.inner-box -->
							</div>
						</div> 
					</div> 
				</div> 
			</div> 
	</div> 

<? include "template$THEME/shop-front-footer.php"; ?>


<script>
	$(document).ready(function () {
	$('#frmCheckEmail').on('submit', function (e) {
		e.preventDefault();

		$('#response').stop(true, true).fadeIn(); // stop old animations

		let email = $('#email').val()?.trim() || '';
		let captchaResponse = grecaptcha.getResponse(); // ✅ Google reCAPTCHA check

		// Validation logic
		if (email === '' && captchaResponse === '') {
		showMessage('Please fill out all fields.', 'red');
		return;
		} else if (email === '') {
		showMessage('Please enter your email.', 'red');
		return;
		} else if (captchaResponse === '') {
		showMessage('Please complete the captcha.', 'red');
		return;
		}

		// AJAX call
		$.ajax({
		url: 'include/ajax/modules/check_email_exist.php',
		type: 'POST',
		dataType: 'json',
		data: { email: email, 'g-recaptcha-response': captchaResponse },
		beforeSend: function () {
			showMessage('Checking...', 'black', false); // no fadeout for loading
		},
		success: function (res) {
			showMessage(res.message, res.status === 'success' ? 'green' : 'red');
		},
		error: function () {
			showMessage('Something went wrong. Try again later.', 'red');
		}
		});
	});

	// 🔹 Helper function to show + fade out messages
	function showMessage(message, color = 'black', autoHide = true) {
		$('#response')
		.html(`<p style="color:${color};">${message}</p>`)
		.fadeIn();

		if (autoHide) {
		$('#response').delay(3000).fadeOut(500);
		}
	}
	});


	$(document).ready(function () {
		// Parse current URL
		const url = new URL(window.location.href);
		
		// Check if 'errorMsg' parameter exists
		if (url.searchParams.has('errorMsg')) {

			// Get the message if you need it
			let errorMsg = url.searchParams.get('errorMsg');

			// Example: Show it on page
			//$('#response').html('<p style="color:red;">' + errorMsg + '</p>');

			// Remove 'errorMsg' from URL (without reload)
			url.searchParams.delete('errorMsg');
			window.history.replaceState({}, document.title, url.pathname + url.search);

			// Optionally fade out message after 3 seconds
			setTimeout(() => $('.alert-danger').fadeOut(500), 3000);
		}
	});
</script>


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