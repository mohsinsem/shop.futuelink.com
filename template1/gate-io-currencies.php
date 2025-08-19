<? include "template$THEME/shop-front-header.php"; ?>
<link href="<? echo $BASE_URL;?>template1/newTheme/css/style-checkout.css" rel="stylesheet" type="text/css"/>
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
	.customBgCoinIo {
		padding: 2px 9px 30px 8px;
		margin-top: 17px;
		/* background: #e4e4f1; */
		border-radius: 14px;
		color: #050505f5;
		/* height: 105px; */
	}	
	.currencyChains{
		display: none;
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

.touchless-button {
    min-height: 40px;
    margin-top: 20px;
    border-radius: 30px;
    background-color: #3989c6;
    transition: all .4s ease;
    font-family: "Mamo Sans", sans-serif;
    color: #fff;
    font-size: 16px;
    font-weight: 500;
    text-align: center;
    width: 400px;
    border: none;
	margin: 0 auto;
	display: block;
}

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
.bg-green {
    background-color: #103178 !important;
}
.table tbody tr td {
    vertical-align: middle;
    border-color: #d0d4e4;
    /* background: #f7f7f7; */
    font-weight: 700;
}
.mt-5{
    margin-top: 4rem !important;
}
</style>
<div class="container-fluid container-fluid-custom">
 
   <div class="row">
      <div class="col-xl-12">
	   <form method="post" class="cart"  id="form_wallet">
			<div class="card">
				<div class="card-body">
					<div class="row">
			
					<!-- For coin base only -->
					<?php if($PAYMENT_METHOD == 45){ 
						
						$currenciesResponse = getCoinIoCurrencies($objDBCD14);
						$currencies = array();
						if($currenciesResponse['status'] == 'SUCCESS'){
							$currencies = $currenciesResponse['data']['currencies'];
						}

						?>

						<div class="col-md-12">
							<div class="row customBgCoinIo">
								<div class="control-group col-md-12">
									<label class="control-label">Choose Currency*</label>
									<div class="controls">
										<section class="radio-section">
											<div class="radio-list">
											<?php 
												$showCurrencies = array('USDT');
												foreach($currencies as $key=>$single){ 
													if (in_array($single, $showCurrencies)) {
													?>
													<div class="radio-item">
														<input name="txtCurrency" class="txtCurrency" id="radio<?php echo $key ?>" type="radio" <?php echo $key == 0 ? "" : ''; ?> value="<?php echo $single ?>">
													<label for="radio<?php echo $key ?>"><?php echo $single ?></label></div>
												<?php } } ?>	
											</div>
										</section>

									</div>
								</div>
								<div class="control-group col-md-6">
									<div class="currencyChains mt-4">
										<label class="control-label">Choose Network *</label>
										<section class="radio-section">
											<div class="radio-list chainHtml">
												
											</div>
										</section>
									</div>
								</div>

								
								<div class="control-group col-md-6">
									<table class="table mt-5">
										<tbody>
											<tr>
												<td>Invoice #</td>
												<td><?php echo $paymentId; ?></td>
											</tr>
											
											<?php if($isStore == 0){ ?>
												<tr>
													<td>Credits</td>
													<td><?php echo $myCredits; ?> USD</td>
												</tr>
											<?php } ?>

											<tr>
												<td>Payment Method</td>
												<td><?php echo $PAYMENT_METHOD_Name; ?></td>
											</tr>

											
											<tr>
												<td>Customer Name</td>
												<td><?php echo ucfirst($userName); ?></td>
											</tr>
											
										</tbody>
									</table>

									<?php if($isStore == 1){ echo $emailMsg; } ?>
								</div>
								
							</div>

							<input type="submit" class="touchless-button" name="btnPPPro" value="Submit">
						</div>

					<?php } ?>
					</div>
				</div>
			</div>
		 </form>
      </div>
   </div>
</div>
<? include "template$THEME/shop-front-footer.php"; ?>

<script>
	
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

	setTimeout(function() { 
		$('#radio0').trigger('click');
	}, 1500);
</script>