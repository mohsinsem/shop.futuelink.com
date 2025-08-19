<?
/* ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
 */
//error_reporting(0);

$urlMain = "https://$_SERVER[HTTP_HOST]/";
$siteUrl = "https://$_SERVER[HTTP_HOST]/paytabs_payments/";
$redirectUrl = "https://$_SERVER[HTTP_HOST]/paytabs_payments/getCustomerPayments.php?text=";

ini_set('memory_limit', '1024M');

include('include/php/config.php');

$BACKEND_FOLDER_LINK = $urlMain.$BACKEND_FOLDER;

include($BACKEND_FOLDER.'include/php/config.php');
include($BACKEND_FOLDER."include/php/crypt.php");

include($BACKEND_FOLDER.'include/php/functions.php');

@set_time_limit(0);
include($BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include($BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);

$invId = 212829;

$rs = $objDBCD14->queryUniqueObject("SELECT TransactionId,PayerEmail,OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat, A.ProductName, ShippingFName,OrderNoAtMerchant FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$invId' AND A.PaymentMethod = '38'");


$transactionId = $rs->TransactionId;
$amount = $rs->Amount;
$userName = $rs->CustName;
$payerEmail = $rs->PayerEmail;

$customerId = $rs->CustomerId;
$myCredits = $rs->Credits;
$INV_AMOUNT = $rs->Amount;
$INV_CURRENCY = $rs->Currency;
$INV_DT = $rs->PaymentDtTm;
$PAYMENT_METHOD = $rs->PaymentMethod;
$AUTO_FILL = $rs->AutoPayment;
$flat = $rs->Flat;
$vat = $rs->Vat;
$shpFname = $rs->ShippingFName;
$orderId = $rs->OrderNoAtMerchant;

$UNLOCKING_INV_ID = $rs->UnlockInvoiceId;
$fees = $rs->Fee;

/* echo "<pre>";
print_r($rs);
exit; */

invoiceEmail('ahmedjavedsw15@gmail.com', 'Admin', $invId, $myCredits, $INV_AMOUNT, $INV_CURRENCY, $INV_DT, $PAYMENT_METHOD, $objDBCD14, 1, $BACKEND_FOLDER_LINK, $userName,'',$fees,$transactionId,'','',$amountCnvtAED,$responseAmount,$isMisMatch,$flat,$vat);
exit;

?>