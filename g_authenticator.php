<?
include 'header_includes.php';
require 'libraries/googleLib/GoogleAuthenticator.php';
$msg = '';

$code = isset($_REQUEST['code']) ? check_input($_REQUEST['code'], $objDBCD14->dbh) : 0;
$ds = isset($_REQUEST['ds']) ? check_input($_REQUEST['ds'], $objDBCD14->dbh) : 0;
$auth_code = isset($_REQUEST['auth_code']) ? check_input($_REQUEST['auth_code'], $objDBCD14->dbh) : 0;

$checkCustomerKey = '';
if($code && $ds == 0)
{
	$rowCheckCustomerKey = $objDBCD14->queryUniqueObject("SELECT GAuthSecret,GAuthCode,GoogleAuth FROM tbl_gf_customers WHERE GAuthCode = '$code'");
	

	if(isset($rowCheckCustomerKey)){
		$checkCustomerKey = $rowCheckCustomerKey->GAuthSecret;
		$google_obj = new GoogleAuthenticator();

		if($checkCustomerKey){
			$secretKey = theString_Decrypt($checkCustomerKey, '800g73@uTH', 10);
		}
		else{
			$secretKey = $google_obj->createSecret(); // CREATING GOOGLE SECRET KEY
		}
		$website = $_SERVER['HTTP_HOST'];

		$qrCodeUrl = '' ;
		$qrCodeUrl = $google_obj->getQRCodeGoogleUrl($website, $secretKey, 'Futue Link');
		
		$gAuthSecret = check_input($_POST['gAuthSecret'], $objDBCD14->dbh);
		if(isset($_POST['gAuthSecret']))
		{
			if($google_obj->verifyCode($gAuthSecret, $auth_code)) {
				if($gAuthSecret != ''){
					$gAuthSecret = encryptThe_String($gAuthSecret, '800g73@uTH', 10);
					$objDBCD14->execute("UPDATE tbl_gf_customers SET GAuthSecret = '$gAuthSecret' ,  GAuthCode = '', GoogleAuth = 1 WHERE GAuthCode = '$code'");	
				}
				
				$msg =  "Google Authenticator is set to your account";
				$gAuth = 1;
			}
			else{
				$msg =  "Google Authenticator code is invalid, Please scan again and proceed with code.";
			}
		}
	}
	else{
		$msg =  "Link is expired, Please contact with admin";
	}
}
else if($code && $ds == 1){
	
	$rowCheckCustomerKey = $objDBCD14->queryUniqueObject("SELECT GAuthSecret,GAuthCode,GoogleAuth FROM tbl_gf_customers WHERE GAuthCode = '$code'");

	
	if(isset($rowCheckCustomerKey)){
		$objDBCD14->execute("UPDATE tbl_gf_customers SET GoogleAuth = '0' ,  GAuthCode = '' ,  GAuthSecret = '' WHERE GAuthCode = '$code'");		
		$msg =  "Google Authenticator is disabled from your account.";
	}
	
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Google Authenticator</title>
        <link rel="stylesheet" type="text/css" href="css_other/gastyle.css" charset="utf-8" />
		<link rel="shortcut icon" href="../template1/newTheme/images/favicon.png?v=1.4" type="image/x-icon" />
    </head>
    <body>
        <div id="container">
            <h1>Google Authenticator</h1>
            <div id='device'>
                <br />
                <? if($msg != '') { ?>
                    <p style="color:red;"><strong><? echo $msg;?></strong></p>
                <? } ?>
				
				<? if($msg == '' || $msg == 'Google Authenticator code is invalid, Please scan again and proceed with code.') { ?>
                <form method="post" action="" style="text-align: center;">
				    <label>Please scan with google authenticator and click to submit</label>
															
                    <div id="imgGAuth" <?php if ($gAuth == '0') echo 'style="display:none;"'; ?>>
						<img src='<?php echo $qrCodeUrl; ?>'/>
					</div>
					
					<h2>Set up Authenticator</h2>
					<p>Enter the 6-digit code that you see in the app</p>
					
					<input name="auth_code" id="auth_code" maxlength="6" placeholder="Enter the 6-digit code *" value="" type="text" class="form-control" required="required">
					<br/>
															
					<input type="hidden" id="gAuthSecret" name="gAuthSecret" value="<?php echo $secretKey; ?>"/>
                    <input type="submit" value="Submit" class="button" name="btnSbmt" style="margin: 0 auto;" />
                </form>
				<? } ?>
            </div>
        </div>
    </body>
</html>
<? include 'footer.php'; ?>