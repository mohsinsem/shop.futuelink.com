<?
/* ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
 */
//error_reporting(0);

ini_set('memory_limit', '1024M');

include('include/php/config.php');

include($BACKEND_FOLDER.'include/php/config.php');
include($BACKEND_FOLDER."include/php/crypt.php");

include($BACKEND_FOLDER.'include/php/functions.php');

@set_time_limit(0);
include($BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include($BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);

runEmails($objDBCD14);


$return = '';
//$objDBCD14->close();
/* backup the db OR just a table */
function runEmails($objDBCD14, $tables = '*')
{

	$rs = $objDBCD14->query("SELECT * FROM `tbl_gf_customers` WHERE IsOtpVerified = 0 AND OtpEmail = 0 LIMIT 50");
	$count = $objDBCD14->numRows($rs);	
	$arr = getEmailDetails($objDBCD14);
	$BASE_URL = getDomainName();

	if($count != 0)
	{
		while($row = $objDBCD14->fetchNextObject($rs))
		{

			$customerId	= $row->CustomerId;
			$firstName	= $row->FirstName . ' ' . $row->LastName;
			$email		= $row->UserName;

			$otpCode = generatePin(6);

			$codeAndId	= $otpCode.'-'.$customerId;
			
			$codeAndId	= base64_encode($codeAndId);


			$urlOtpCode = $BASE_URL.'/otpverifyemail.php?text='.$codeAndId;

			//Email
			$emailMsg	= '';
			$emailMsg .= '<h2>Verification needed!</h2> </br>
			
			<p>We have detected an account sign-in request from a device.</p> ';

			$emailMsg .= '<p style="margin-top: 15px;">To verify your account is safe, please use the following code to enable your new device.</p> 
			
			<div style="border:#ccc 4px dashed;border-radius:10px;margin:0;margin-bottom:24px;text-align:center">
				<p style="margin-bottom:0;font-size:18px;font-weight:600">Verification Code</p>
				<p style="margin-top:20px;font-size:24px;font-weight:bold;color:#000">'.$otpCode.'</p>
				<p style="margin-top:10px;font-size:18px;font-weight:bold;color:#000"><a href="'.$urlOtpCode.'" target="_blank">Click here to open link</a></p>
			</div>

			<p style="margin:0;margin-bottom:16px;font-size:24px;font-weight:600;color:#263238">That wasnt me!,</p>

			<p style="margin:0;margin-bottom:6px">If the above sign-in attempt wasnt you, please reset your password.</p>';
			

			//$email	= 'ahmedjavedsw15@gmail.com';
			sendGeneralEmail($email, $arr[0], $arr[1], $firstName, 'Verification OTP '.$arr[2], '', $emailMsg, $objDBCD14);
			
			
			$objDBCD14->execute("UPDATE tbl_gf_customers SET OtpCode = '$otpCode', OtpEmail = 1 WHERE CustomerId = '$customerId'");

		}
	}	
}

?>