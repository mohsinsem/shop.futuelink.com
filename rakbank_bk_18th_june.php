<?php 
error_reporting(0);
require('include/php/startsession.php');
include 'header_includes.php';
include 'shop-header.php';

$rowPaymentMethodDetails = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '28'");
$mode = $rowPaymentMethodDetails->IsLiveMode;
if($mode == 1){
    $API_UserName = $rowPaymentMethodDetails->APIUsername;
    $API_Password = $rowPaymentMethodDetails->APIPassword;
    $domainPayment = 'rakbankpay.gateway';
    $version = '61';
}
else{
    $API_UserName = $rowPaymentMethodDetails->APIUsernameDev;
    $API_Password = $rowPaymentMethodDetails->APIPasswordDev;
    $domainPayment = 'rakbankpay.gateway';
	$version = '56';
}

$session_id 	= $_SESSION['session_id'];
//$API_UserName   =  $_SESSION['API_UserName'];

?>

<style>
.product-view{
	min-height: 260px !important;
}
.loader {
  border: 16px solid #f3f3f3;
  border-radius: 50%;
  border-top: 16px solid #3498db;
  width: 39px;
  height: 40px;
  left: 49%;
  position: absolute;
  top: 33%;
  -webkit-animation: spin 2s linear infinite; /* Safari */
  animation: spin 2s linear infinite;
}
.loader_msg{
	height: 40px;
    left: 47%;
    top: 48%;
    position: absolute;
    color: #000 !important;
    font-size: 25px;
}
.payamount{
	left: 47%;
    top: 54%;
    position: absolute;
    height: 32px;
    background: #1EAAE7;
    line-height: 27px;
    color: #fff;
    border: 1px solid #fff;
    width: 116px;
}
/* Safari */
@-webkit-keyframes spin {
  0% { -webkit-transform: rotate(0deg); }
  100% { -webkit-transform: rotate(360deg); }
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
</style>
<?
$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
$_SESSION['amount'] = roundMe_2Digits($_SESSION['amount'] * $rwCurr->ConversionRate);
?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<form>
		<input type="hidden" id="amount" name="amount" readonly value="<?php echo $_SESSION['amount']; ?>" Placeholder="Enter Amount" />
	</form>
	<div class="loader"></div>
	<div class="loader_msg">Please wait</div>
	
	<!-- https://rakbankpay.gateway.mastercard.com/checkout/version/56/checkout.js -->
    <head>
        <script src="https://rakbankpay.gateway.mastercard.com/checkout/version/<? echo $version; ?>/checkout.js"
                data-error="errorCallback"
                data-cancel="cancelCallback"
                data-complete="completeCallback"
				>
        </script>

        <script type="text/javascript">
			var amount = document.getElementById("amount").value;
			//alert(amount);
            function errorCallback(error) {
                  alert(JSON.stringify(error));
            }
            function cancelCallback() {
                  console.log('Payment cancelled');
            }
            function completeCallback() {
                //alert('Transaction is completed');
				window.location.href = 'rakbankLatestResponse.php';
				// please use here AJAX and send request to function (Create any Function) use the same session there to get the transaction response.
                //alert(JSON.stringify(result));
            }

            Checkout.configure({
                merchant: '<?php echo $API_UserName; ?>',
                session: {
					id: '<?php echo $session_id; ?>'
				},
                order: {
                    amount: function() {
                        //Dynamic calculation of amount
                        return document.getElementById("amount").value;
                    },
                    <?php
						if($_SERVER["REMOTE_ADDR"] == '72.255.7.248'){
					?>
						currency: 'USD',
					<?php } else { ?>
						currency: 'AED',
					<?php } ?>
                    description: 'Ordered products',
                   id: '<?php echo $_SESSION['invId_rakbank']; ?>'
                },
                interaction: {
                    operation: 'PURCHASE', // set this field to 'PURCHASE' for Hosted Checkout to perform a Pay Operation.
                    merchant: {
                        name: '<?php echo $_SESSION['UserFullName']; ?>',
                        address: {
                            line1: '',
                            line2: ''            
                        }    
                    },
					displayControl: {
						paymentConfirmation: "SHOW"
					}
                }
            });
			
			
			<?php 
			if(isset($_SESSION['invId_rakbank'])){ ?>
				$( document ).ready(function() {
				  // Handler for .ready() called.
				  
					setTimeout(function(){ 
						$('.btn-success').click();	
					}, 1000);
					
					setTimeout(function(){ 
						$('.loader').fadeOut('slow');	
						$('.loader_msg').fadeOut('slow');	
					}, 4000);
						
				});
			<?php } ?>
        </script>
    </head>
    <body>
	<br/>
	
	<div class="clearfix"></div>
	<div class="page-header">
		<div class="container">
			<div class="row">
				<div class="col-md-9">
					<div class="product-view">
						<!--<h2 style="color: #000;"> Click Below Button to Proceed</h2>-->
						<input type="button" value="Pay Amount" class="btn btn-success payamount" onClick="Checkout.showLightbox();" />
					</div>	
				</div>	
			</div>	
		</div>		
	</div>		
        <!--<input type="button" value="Pay with Payment Page" onclick="Checkout.showPaymentPage();" /> -->
	 </body>
<?php include 'footer.php'; ?>