<link rel = "stylesheet" href = "https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css"/>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script> 
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js" integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8shuf57BaghqFfPlYxofvL8/KUEfYiJOMMV+rV" crossorigin="anonymous"></script> 
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Merchant Payments</title> 
<style>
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
	.pay-form {
		margin: 0 auto;
		margin-top: 8%;
		position: relative;
		width: 100%;
		height: auto;
		max-width: 640px;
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
		height: 500px;
		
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
  </style>

  <? 
	use GuzzleHttp\Client;
	use IEXBase\TronAPI\Provider\HttpProvider;
	use IEXBase\TronAPI\Tron;
	// use IEXBase\TronAPI\Tron;
	$urlMain = "https://$_SERVER[HTTP_HOST]/";
	$siteUrl = "https://$_SERVER[HTTP_HOST]/paytabs_payments/";

	include('include/php/config.php');
	$BACKEND_FOLDER_URL = $urlMain.$BACKEND_FOLDER;
	include($BACKEND_FOLDER."include/php/crypt.php");

	include($BACKEND_FOLDER.'include/php/config.php');
	include($BACKEND_FOLDER.'include/php/functions.php');
	include($BACKEND_FOLDER."include/php/db_c_n_f_g.php");
	include($BACKEND_FOLDER."include/php/cd14db.class.php");

	$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);

	$LOGO_PATH = '';
	$FAV_ICO = '';
	$THEME = 1;
	
	$invId = $_GET['invId'];
	$jsonId = base64_decode($invId);

	$paymentDetails = $objDBCD14->queryUniqueObject("SELECT op.*, ct.FirstName as CFirstName, ct.LastName as CLastName, pm.PaymentMethod as PaymentMethodName FROM tbl_gf_order_payments as op 
	LEFT JOIN tbl_gf_customers as ct ON op.CustomerId = ct.CustomerId 
	LEFT JOIN tbl_gf_payment_methods as pm ON op.PaymentMethod = pm.PaymentMethodId 
	WHERE op.OrderPaymentId = $jsonId AND op.PaymentStatus = 1");
	
	$rSetLogo = $objDBCD14->query("SELECT LogoId, LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId IN (4)");
	while($rw = $objDBCD14->fetchNextObject($rSetLogo))
	{
		if (isset($rw->LogoPath) && $rw->LogoPath != '')
		{
			if($rw->LogoId == '4')
				$LOGO_PATH = "uplds$THEME/".$rw->LogoPath;
		}
	}
	
	require 'tron-final/vendor/autoload.php'; // Include necessary libraries
	
	$fullNodeUrl = 'https://api.trongrid.io'; // Replace with the URL of a TRON full node
	$httpProvider = new HttpProvider($fullNodeUrl);
	$tron = new Tron($httpProvider); // Replace with the URL of a TRON full node
	
	$arr = getEmailDetails($objDBCD14);
	
	if(isset($paymentDetails->OrderPaymentId)){
		
	$recipientAddress 	= $paymentDetails->TronAddress;
	
		if(isset($_REQUEST['txtSendAddress']) && isset($_REQUEST['invId'])){
			
			// Define transaction details
			$senderAddress 		= $_REQUEST['txtSendAddress'];
			
			$amountTRX 			= $paymentDetails->Amount;
			$privateKey 		= $_REQUEST['txtSendPKey']; // Replace with the sender's private key
			
			$tron->setPrivateKey($privateKey);

			$res =  $tron->sendTransaction( $recipientAddress, $amountTRX, null, $senderAddress);
			// res is in Array
			
			
			//debuggingTransaction('ahmedjavedsw15@gmail.com', $paymentId, $rs->AutoPayment,$transactionId,$resultFinal,$statusFinal,$objDBCD14,'Inside Condition');
			if(isset($res['result']) && isset($res['txID']) && $res['result'] == '1' && $res['txID'] != '')
			{	
				$customerId 	= $paymentDetails->CustomerId;
				$myCredits 		= $paymentDetails->OrderPrice;
				$INV_AMOUNT 	= $paymentDetails->Amount;
				$INV_CURRENCY 	= '$';
				$INV_DT 		= $paymentDetails->PaymentDtTm;
				$PAYMENT_METHOD = $paymentDetails->PaymentMethodName;
				$userName 		= $paymentDetails->CFirstName . ' ' . $paymentDetails->CLastName;
				$transactionId  = $res['txID'];
				$fees		    = 0;
				$isMisMatch		= 0;
				$flat			= 0;
				$vat			= 0;
				
				$objDBCD14->execute("UPDATE tbl_gf_order_payments SET TransactionId = '$transactionId', PaymentStatus = '2' WHERE OrderPaymentId = '$jsonId'");

				//invoiceEmail('ahmedjavedsw15@gmail.com', 'Admin', $paymentId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName,'','',$transactionId,'','',$amountCnvtAED,$responseRakPayment,$isMisMatch);
				
				$message = "Credits Payment has been made successfully!";
				$comments = 'Credits added';
				
				
				updateCustomerBalance($jsonId, $customerId, 'add', $objDBCD14,'',$comments,$fees,2);
				$ac = 1;

				invoiceEmail($arr[4], 'Admin', $jsonId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','',$INV_AMOUNT,$INV_AMOUNT,$isMisMatch,$flat,$vat);
			
				invoiceEmail('ahmedjavedsw15@gmail.com', 'Admin', $jsonId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER, $userName,'',$fees,$transactionId,'','','','',$isMisMatch,$flat,$vat);
			
			
					echo '
						<style>
							h3 , h2{
								margin: 7px 5px !important;
							}
						</style>
						<div class="clearfix"></div>
						<div class="page-header">
							<div class="container">
								<div class="row">
									<div class="col-md-9">
										<div class="product-view">
											<h2>Order Details: </h2>
											<h3>Response Status = Paid</h3>
											
											<h3>Status = '.$message.'</h3>
											<h3 style="background-color: #32CD32; color: #fff; padding: 4px; ">Invoice Id = '.$jsonId.'</h3>
											<h3>Amount = '.$INV_AMOUNT.'</h3>
											<h3>Currency = '.$INV_CURRENCY.'</h3> 
											<br/>';
											echo '
											<h2>Customer Information: </h2>
											<h3>Name = '.$paymentDetails->CFirstName . ' ' . $paymentDetails->CLastName .'</h3> <br/>';
											echo '
											
										</div>	
									</div>	
								</div>	
							</div>		
						</div>
						';
			}
			else{
				echo 'Failed, Please try again';
			}
			exit;
			
			/* echo "<pre>";
			print_r($res);
			exit;
	 */
		}
	}
	else{
		
		echo '<script>
			$( document ).ready(function() {
				window.location = "'.$urlMain.'";
			});
		</script>';
		exit;
	}
	
  ?>
<div class="container-main">
<div class="container">
	<div class="pay-form-wrap pay-form">
		<div class="row-fluid contentment">
			<div class="span8 align-left body-content">
				
                <div class="subcontainerfullwidth merchant-card">
				
				<div class="col text-center">
					<a target="_blank" href="<? echo $BASE_URL;?>shop">
						<img width="280" src="<?php echo "https://" . $_SERVER['SERVER_NAME'].'/'.$LOGO_PATH; ?>">
					</a>	
				</div>
				<h2 class="pay-h1"><b>Tron Wallet Payment</b></h2>
				
				<table border="0" cellspacing="0" cellpadding="0" class="modalBody">
                    <tfoot>
                        <tr>
                            <td colspan="2"></td>
                            <td colspan="2">Total Amount</td>
                            <td class="pay-h1"><span>$<?php echo $paymentDetails->OrderPrice; ?></span></td>
                        </tr>
                      
						
                        <tr class="chargable">
                            <td colspan="2"></td>
                            <td colspan="2">Reciever Details</td>
                            <td class="pay-h1"><? echo '<span id="total">'.($paymentDetails->CFirstName . ' ' . $paymentDetails->CLastName).'</span>'; ?></td>
                        </tr>
						
                    </tfoot>
                </table>
					<form  method="post" name="contact" id="contact" >
                        <div  class="row">
							<?
							 
							if(isset($_REQUEST['success']) && $_REQUEST['success'] == '1')
								echo '<div class="clsError" style="font-size:22px;">Your card has been charged successfully. Credits added to your account!</div>';
							else if(isset($_REQUEST['success']) && $_REQUEST['success'] == '2')
								echo '<div class="clsError" style="font-size:22px;">Your card has been charged successfully. Payment in REVIEW, please contact admin to add!</div>';
							if(isset($_REQUEST['failure']) && $_REQUEST['failure'] != '')
								echo '<div class="clsError" style="font-size:22px;">Payment failed: '.$_REQUEST['failure'].'</div>';?>
							<div class="span6">
								<div class="control-group col-md-12">
									<label class="control-label">Reciever Address*</label>
									<div class="controls"><input type="text" name="txtRecAddress" maxlength="100" class="form-control"  value="<?php 
									echo $recipientAddress; ?>" required readonly /></div>
								</div>      
								<div class="control-group col-md-12">
									<label class="control-label">Your Tron Address*</label>
									<div class="controls"><input type="text" name="txtSendAddress" maxlength="100" class="form-control"  value="" required /> </div>
								</div>     
								<div class="control-group col-md-12">
									<label class="control-label">Your Tron PrivateKey*</label>
									<div class="controls"><input type="text" name="txtSendPKey" maxlength="200" class="form-control"  value="" required /> </div>
								</div>    
								<div class="col-md-12">
									<div class="controls text-center">
										<input type="submit" class="touchless-button" name="btnPPPro" value="Submit" />
									</div>
								</div>
							</div>  	
						</div>   
					</form>
                <div class="clear"></div> 
       
                <hr style="border-top:#eee solid 1px" /> <br />
			<hr />
		</div>
    </div>
    <div style="text-align: center;"></div>
            </div>
        </div>        
     </div>                
</div>  



<script>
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
</script>

