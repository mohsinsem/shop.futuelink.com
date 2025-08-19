<?
/* ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
 */
//error_reporting(0);

include('include/php/config.php');

$urlMain = "https://$_SERVER[HTTP_HOST]/";
$BACKEND_FOLDER_LINK = $urlMain.$BACKEND_FOLDER;

include($BACKEND_FOLDER.'include/php/config.php');
include($BACKEND_FOLDER."include/php/crypt.php");

include($BACKEND_FOLDER.'include/php/functions.php');

@set_time_limit(0);
include($BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include($BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);

$arr = getEmailDetails($objDBCD14);

$rowPayment = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_payment_methods WHERE PaymentMethodId = '45'");
$clientIdV2     = $rowPayment->APIUsername;
$secretKey      = $rowPayment->APIPassword;
$domainPayment  = 'openplatform.gateapi.io';
$AUTO_FILL      = $rowPayment->AutoPayment;

//$secretKey = 'x6iz3S2Vy6IW3hYM8nm1J0Bsf-g7jJz1sb0dyvwXyRQ=';
//$clientIdV2 = 'McnGvKvozOogWVRT';
//$order_id = '197069128288178176';

//$sharedSecret = '5ece02f4-708b-4e4c-b0dc-d9c7b521ec17'; // Replace with your actual shared secret
//$payload = file_get_contents('php://input'); // Get the raw request payload
$payload = $_REQUEST; // Get the raw request payload

// For Debugging purpose
$paymenyResponseEmail = json_encode($payload);
$customArrayInEmail = array();
$subject = 'Gate IO Response ' . date('his');
debuggingTransaction('ahmedjavedsw15@gmail.com', 1,1,1,1,1,$objDBCD14,$subject,$customArrayInEmail,$paymenyResponseEmail);

?>