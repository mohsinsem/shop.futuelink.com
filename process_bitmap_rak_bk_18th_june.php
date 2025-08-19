<?php 
error_reporting(0);
require('include/php/startsession.php');
include 'header_includes.php';
include 'shop-header.php';

$session_id 	= $_SESSION['session_id'];
$API_UserName   =  $_SESSION['API_UserName'];

require_once 'include/php/htmlpurifier/library/HTMLPurifier.auto.php';

$BASE_URL = getBaseUrl();
$purifier = new	HTMLPurifier();

$bFName  = isset($_POST['txtFName']) ? $purifier->purify(check_input($_POST['txtFName'], $objDBCD14->dbh)) : '';
$bLName = isset($_POST['txtLName']) ? $purifier->purify(check_input($_POST['txtLName'], $objDBCD14->dbh)) : '';
$bEmail = $shpEmail = isset($_POST['txtEmail']) ? $purifier->purify(check_input($_POST['txtEmail'], $objDBCD14->dbh)) : '';
$bPhone = isset($_POST['txtPhone']) ? $purifier->purify(check_input($_POST['txtPhone'], $objDBCD14->dbh)) : '';
$addressCC = $shpAddress = isset($_POST['txtAddress']) ? $purifier->purify(check_input($_POST['txtAddress'], $objDBCD14->dbh)) : '';
$stateCC = $shpState = isset($_POST['txtState']) ? $purifier->purify(check_input($_POST['txtState'], $objDBCD14->dbh)) : '';
$cityCC = $shpCity = isset($_POST['txtCity']) ? $purifier->purify(check_input($_POST['txtCity'], $objDBCD14->dbh)) : '';
$zipCC = $shpZip = isset($_POST['txtZip']) ? $purifier->purify(check_input($_POST['txtZip'], $objDBCD14->dbh)) : '';
$countryISO = $shpCountry = isset($_POST['country']) ? $purifier->purify(check_input($_POST['country'], $objDBCD14->dbh)) : '';
$shpIp = getRealUserIp();
$shpFname = $bFName . ' ' . $bLName;
$invId = isset($_POST['invId']) ? $purifier->purify(check_input($_POST['invId'], $objDBCD14->dbh)) : '';
$INV_AMOUNT_DOLLAR = isset($_POST['amount']) ? $purifier->purify(check_input($_POST['amount'], $objDBCD14->dbh)) : '';
$INV_AMOUNT = isset($_POST['amount_converted']) ? $purifier->purify(check_input($_POST['amount_converted'], $objDBCD14->dbh)) : '';
$code = isset($_POST["code"]) ? $purifier->purify(check_input($_POST["code"], $objDBCD14->dbh)) : '';
$bPhone = '+'.$code.$bPhone;

$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PayMethodTypeId = '18'");
$mode = $row->IsLiveMode;
if($mode == 1){
	$domainPayment = 'rakbankpay.gateway';
	$version = '61';
}
else{
	$domainPayment = 'rakbankpay.gateway';
	$version = '56';
}

$allowCountryVat = $row->AllowCountryVat;
$paymentMethodId    = stripslashes($row->PaymentMethodId);
$paymentMethodName    = stripslashes($row->PaymentMethod);
$_SESSION['PAYER_EMAIL'] = $bEmail;


// Check if payment method is blocked in country
$isPMethodBlocked = false;
$checkIfPaymentMethodBlocked = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_countries WHERE ISO = '".$countryISO."'");
if(isset($checkIfPaymentMethodBlocked->BlockedPMethodIds)){
	$explodePaymentMethodIds = explode(',',$checkIfPaymentMethodBlocked->BlockedPMethodIds);
	
	if (in_array($paymentMethodId, $explodePaymentMethodIds)) {
		$isPMethodBlocked = true;
	}
}

if($isPMethodBlocked == true){
	$msgCountry = $paymentMethodName . ' is blocked in ' .$checkIfPaymentMethodBlocked->Country . ', Please proceed again.';
	echo "<script>window.location.href = 'no_more_link.php?block_p_method=1&ct=".$msgCountry."'</script>";
	exit;
}


$rs = $objDBCD14->queryUniqueObject("SELECT A.Fee, OrderPaymentId, Email,FirstName,LastName , OrderPrice, CustomerId, Amount, Flat, Currency, DATE(PaymentDtTm) AS PaymentDtTm, UnlockInvoiceId ,ShippingEmail,ShippingAddress,ShippingCity,ShippingCountry,ShippingPhoneNo,Vat FROM tbl_gf_order_payments A WHERE OrderPaymentId = '$invId' AND PaymentStatus = 1");

$invAmount = $rs->Amount;
$credits = $rs->OrderPrice;
$fee = $rs->Fee;
$invVat = $rs->Vat;
$flat = $row->Flat;
$CustomerIdCustom = $rs->CustomerId;

/* $vat = 0;
$rowCountryWithVat = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_country_vat WHERE Country = '".$countryISO."'");
if($rowCountryWithVat){
	$vatPercent = $rowCountryWithVat->Vat;
	$vat = ($credits * $vatPercent) / 100;
}

//over ride vat and vat percent if payment method Allow Country Vat is 0
if($allowCountryVat == 0){
	$vatPercent = $vat = 0;
} */
		
// Again get all info from database and set the total amount;
$rstrctdCurrId = 2;
$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
{
	$cCurr = $rwCurr->CurrencyAbb;
	$cRate = $rwCurr->ConversionRate;
}

$newAmount = ($invAmount);
$INV_CURRENCY = $cCurr;
$INV_AMOUNT = roundMe($newAmount * $cRate);
$INV_AMOUNT = number_format($INV_AMOUNT, 2);

// If invoice VAT is zero then only update VAT, its because if we dnt put this logic the VAT will always update when form submit with ctrl+R
//Update VAT and Amount of Invoice
/* if($invVat == 0){
	$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Amount = '$newAmount' , Vat = '$vat' ,ShippingEmail = '$shpEmail',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',PayerEmail = '$shpEmail',ShippingFname = '$shpFname' WHERE OrderPaymentId = '$invId'");
}
else{
	$objDBCD14->execute("UPDATE tbl_gf_order_payments SET Amount = '$newAmount' WHERE OrderPaymentId = '$invId'");
} */

// Update Shipping info
$objDBCD14->execute("UPDATE tbl_gf_order_payments SET ShippingEmail = '$shpEmail', ShippingPhoneNo='$bPhone',ShippingAddress = '$shpAddress',ShippingState = '$shpState',ShippingCity = '$shpCity',ShippingZip = '$shpZip',ShippingCountry = '$shpCountry',ShippingIp = '$shpIp',PayerEmail = '$shpEmail',ShippingFname = '$shpFname' WHERE OrderPaymentId = '$invId'");

// This logic is becuase when because of round2Digit function its adding , in amount which is 260$ greter and commma is not supported in rak amoun.
$INV_AMOUNT = str_replace(',','',$INV_AMOUNT);
$_SESSION['amount'] = roundMe_2Digits($INV_AMOUNT);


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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
	<form>
		<input type="hidden" id="amount" name="amount" readonly value="<?php echo $_SESSION['amount']; ?>" Placeholder="Enter Amount" />
	</form>
	<div class="loader"></div>
	<div class="loader_msg">Please wait</div>
	
    <head>
        
		<script src="<? echo "https://".$domainPayment.".mastercard.com/checkout/version/".$version."/checkout.js"; ?>" 
		data-error="errorCallback" 
		data-cancel="cancelCallback"
		data-complete="completeCallback"
		></script>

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
                    currency: 'AED',
                    description: 'Ordered products',
                   id: '<?php echo $_SESSION['invId_rakbank']; ?>'
                },
                interaction: {
                    operation: 'PURCHASE', // set this field to 'PURCHASE' for Hosted Checkout to perform a Pay Operation.
                    merchant: {
                        name: '<?php echo $bFName . ' ' . $bLName; ?>',
                        email: '<?php echo $bEmail; ?>',
                        phone: '<?php echo $bPhone; ?>',
                        address: {
                            line1: '<?php echo $addressCC; ?>',
                            line2: ''
                        }    
                    },
					displayControl: {
						paymentConfirmation: "SHOW"
					}
                },
				billing: {
					address: {
						city: '<?php echo $cityCC; ?>',
						postcodeZip: '<?php echo $zipCC; ?>',      
						stateProvince: '<?php echo $stateCC; ?>'    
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