<? 
include "template$THEME/shop-header-client.php";
$CUST_CH_114 = 'Phone no'; 
$currency = '$';


?>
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
<!--**********************************
   Content body start
   ***********************************-->
 
<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <div class="col-lg-12">
            <div class="">
				<div class="row">
					<div class="col-xl-12">
						<div class="row">
							<div class="col-xl-12">
								<div class="card">
									<?
									if(isset($_REQUEST['success']) && $_REQUEST['success'] == '1')
										echo '<div class="clsError alert alert-success" style="font-size:22px;">Your card has been charged successfully and credits have been added into your account!</div>';
									else if(isset($_REQUEST['success']) && $_REQUEST['success'] == '2')
										echo '<div class="clsError alert alert-success" style="font-size:22px;">Your card has been charged successfully. Please contact admin to add credits into your account!</div>';
									if(isset($_REQUEST['failure']) && $_REQUEST['failure'] != '')
										echo '<div class="clsError alert alert-danger" style="font-size:22px;">Payment failed: '.$_REQUEST['failure'].'</div>';
									if($message != '')
										echo '<div class="clsError alert alert-danger" style="font-size:22px;">'.$message.'</div>';
									if(isset($_REQUEST['msg']))
										echo '<div class="clsError alert alert-success" style="font-size:22px;">'.$_REQUEST['msg'].'</div>';
									if(isset($_REQUEST['msg_error']))
										echo '<div class="clsError alert alert-danger" style="font-size:22px;">'.$_REQUEST['msg_error'].'</div>';
									?>
									
									<div class="card-body border-bottom">
										<div>
										<form method="post" >
											<div class="card card-body" style="padding: 20px; margin-bottom : 40px; background: #f1f1f199; ">
												<div class="form-row">
																					
																				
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
																			
																			<tr>
																				<td>Payment Method</td>
																				<td><?php echo $PAYMENT_METHOD_Name; ?></td>
																			</tr>

																			
																			<tr>
																				<td>Credits</td>
																				<td><?php echo $invCredits; ?> </td>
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
													</form>								
													<?php } ?>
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
   </div>
</div>
<!--**********************************
   Content body end
   ***********************************-->
<? include "template$THEME/shop-footer-client.php";  ?>
 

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
	}, 500);
</script>
	
		