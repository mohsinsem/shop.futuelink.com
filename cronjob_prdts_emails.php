<?
error_reporting(0);
require('include/php/startsession.php');
include 'header_includes.php';
include($BACKEND_FOLDER."include/php/crypt.php");
//include($BACKEND_FOLDER.'include/php/functions.php');


@set_time_limit(0);
include("include/php/db_c_n_f_g.php");
include("include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);

scheduleEmail($objDBCD14);
//$objDBCD14->close();
/* backup the db OR just a table */
function scheduleEmail($objDBCD14, $tables = '*')
{
	// Get Schedule Emails 
	
	$rsSchedules = $objDBCD14->query("SELECT * FROM tbl_gf_cronjob_emails WHERE (ScheduleDate = 0 OR ScheduleDate = '' OR  ScheduleDate LIKE '%".date('Y-m-d')."%' AND Type = 2) ORDER BY ScheduleDate ASC");
	$schedules = $objDBCD14->numRows($rsSchedules);
	
	if($schedules != 0)
	{
		$url = "https://" . $_SERVER['SERVER_NAME'];
		$rwLogo = $objDBCD14->queryUniqueObject("SELECT LogoPath FROM tbl_gf_logo WHERE DisableLogo = 0 AND LogoId = '4'");
		$logoPath = $url."/uplds1/".$rwLogo->LogoPath;

		$ch = curl_init();
	
		// Get Email template of spark whose Id is 53.
		$arr = getEmailDetails($objDBCD14);
		$emailTemplateDetails = list($subject, $contents, $sendCopy) = getEmailContents(53, $objDBCD14);
		$arrSMTP = getSMTPDetails($objDBCD14);
		$fromEmail = 'no_reply@futuelink.com';
		
		while($rowSchedule = $objDBCD14->fetchNextObject($rsSchedules))
		{
			$groupIds = explode(',',$rowSchedule->GroupIds);
			
			$subject = $rowSchedule->Title;
			$txtDesc = $rowSchedule->Description;
			$bannerUrl = $rowSchedule->Banner;
						
			foreach($groupIds as $singleGroup){
				
				// This is for merchants registered in our website
				if($singleGroup == 1){
					
					$rsCustomers = $objDBCD14->query("SELECT CustomerId, UserName, CONCAT(A.FirstName, ' ', A.LastName) AS Name, MerchantAccount FROM tbl_gf_customers A WHERE CustomerId != '' AND UserName != 'admin@gsmsalman.com' ORDER BY A.FirstName ASC");
					$count = $objDBCD14->numRows($rsCustomers);
					
					$k = 0;
					while($row = $objDBCD14->fetchNextObject($rsCustomers))
					{ 
						$customerEmail = $row->UserName;
						$customerName = $row->Name;
						//$customerEmail = "ahmedjavedsw15@gmail.com";
						
						if($customerEmail != ''){
						
							$placeholders  = array("#NAME#","#COMPANY_NAME#","#CONTENTS1#","#SIGNATURE#","#LOGO#","#BANNER#","#LOGO_LINK#", "#COMPANY_EMAIL_ADDRESS#");
							$replacedData = array($customerName,stripslashes($arr[2]),$txtDesc,$arrSMTP[6],$logoPath,$bannerUrl,$url,'<a href="mailto:'.$fromEmail.'" style="color: #0f68b4; font-weight: bold; text-decoration: none">'.$fromEmail.'</a>');
							$subject = str_replace($placeholders, $replacedData, $subject);
							//$subject = isset($_REQUEST['txtSubject']) ? check_input($_REQUEST['txtSubject'], $objDBCD14->dbh) : '';
							$emailMsg = str_replace($placeholders, $replacedData, $contents);
							
							//$customerEmail = "ahmedjavedsw15@gmail.com";
							$RequestParameters = new \stdClass();
							$RequestParameters->options = new \stdClass();
							$RequestParameters->options->sandbox = "false";
							$RequestParameters->content = new \stdClass();
							$RequestParameters->content->from = 'Futue Link Trading FZE <'.$fromEmail.'>';
							$RequestParameters->content->subject = $subject;
							$RequestParameters->content->html = $emailMsg;
							$RequestParameters->recipients[]['address'] = $customerEmail;
								
							curl_setopt($ch, CURLOPT_URL, 'https://api.sparkpost.com/api/v1/transmissions');
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
							curl_setopt($ch, CURLOPT_POST, 1);
							curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($RequestParameters));
							$headers = array();
							$headers[] = 'Accept: application/json';
							$headers[] = 'Authorization: 9e89c9981ec44330524782d101664159462a5649';
							$headers[] = 'Content-Type: application/json';
							curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
							$result = curl_exec($ch);
							
							if (curl_errno($ch)) {
								echo 'Error:' . curl_error($ch);
							}
							
						}
					}
				}
				
				// This is for Customers who have paid the invoices
				else if($singleGroup == 2){
					
					$rsCustomers = $objDBCD14->query("SELECT OrderPaymentId, Email, PayerEmail, CONCAT(FirstName, ' ', LastName) AS Name FROM tbl_gf_order_payments WHERE PayerEmail NOT IN (SELECT UserName FROM tbl_gf_customers) Group BY PayerEmail ORDER BY `OrderPaymentId` DESC");
					$count = $objDBCD14->numRows($rsCustomers);
					
					$k = 0;
					while($row = $objDBCD14->fetchNextObject($rsCustomers))
					{ 
						$customerEmail = $row->PayerEmail;
						$customerName  = $row->Name;
						//$customerEmail = "ahmedjavedsw15@gmail.com";
						if($customerEmail != ''){
						
							placeholders  = array("#NAME#","#COMPANY_NAME#","#CONTENTS1#","#SIGNATURE#","#LOGO#","#BANNER#","#LOGO_LINK#", "#COMPANY_EMAIL_ADDRESS#");
							$replacedData = array($customerName,stripslashes($arr[2]),$txtDesc,$arrSMTP[6],$logoPath,$bannerUrl,$url,'<a href="mailto:'.$fromEmail.'" style="color: #0f68b4; font-weight: bold; text-decoration: none">'.$fromEmail.'</a>');
							$subject = str_replace($placeholders, $replacedData, $subject);
							$emailMsg = str_replace($placeholders, $replacedData, $contents);
							
							//$customerEmail = "ahmedjavedsw15@gmail.com";
							$RequestParameters = new \stdClass();
							$RequestParameters->options = new \stdClass();
							$RequestParameters->options->sandbox = "false";
							$RequestParameters->content = new \stdClass();
							$RequestParameters->content->from = 'Futue Link Trading FZE <'.$fromEmail.'>';
							$RequestParameters->content->subject = $subject;
							$RequestParameters->content->html = $emailMsg;
							$RequestParameters->recipients[]['address'] = $customerEmail;
								
							curl_setopt($ch, CURLOPT_URL, 'https://api.sparkpost.com/api/v1/transmissions');
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
							curl_setopt($ch, CURLOPT_POST, 1);
							curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($RequestParameters));
							$headers = array();
							$headers[] = 'Accept: application/json';
							$headers[] = 'Authorization: 9e89c9981ec44330524782d101664159462a5649';
							$headers[] = 'Content-Type: application/json';
							curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
							$result = curl_exec($ch);
							if (curl_errno($ch)) {
								echo 'Error:' . curl_error($ch);
							}
						}
					}
				}
				// This is for Subscription who have paid the invoices
				else if($singleGroup == 3){
					
					$rsCustomers = $objDBCD14->query("SELECT Email, CONCAT(FName, ' ', LName) AS Name FROM tbl_gf_subscriptions Group BY Email");
					$count = $objDBCD14->numRows($rsCustomers);
					
					$k = 0;
					while($row = $objDBCD14->fetchNextObject($rsCustomers))
					{ 
						$customerEmail = $row->Email;
						$customerName  = $row->Name;
						//$customerEmail = "ahmedjavedsw15@gmail.com";
						if($customerEmail != ''){
						
							placeholders  = array("#NAME#","#COMPANY_NAME#","#CONTENTS1#","#SIGNATURE#","#LOGO#","#BANNER#","#LOGO_LINK#", "#COMPANY_EMAIL_ADDRESS#");
							$replacedData = array($customerName,stripslashes($arr[2]),$txtDesc,$arrSMTP[6],$logoPath,$bannerUrl,$url,'<a href="mailto:'.$fromEmail.'" style="color: #0f68b4; font-weight: bold; text-decoration: none">'.$fromEmail.'</a>');
							$subject = str_replace($placeholders, $replacedData, $subject);
							$emailMsg = str_replace($placeholders, $replacedData, $contents);
							
							//$customerEmail = "ahmedjavedsw15@gmail.com";
							$RequestParameters = new \stdClass();
							$RequestParameters->options = new \stdClass();
							$RequestParameters->options->sandbox = "false";
							$RequestParameters->content = new \stdClass();
							$RequestParameters->content->from = 'Futue Link Trading FZE <'.$fromEmail.'>';
							$RequestParameters->content->subject = $subject;
							$RequestParameters->content->html = $emailMsg;
							$RequestParameters->recipients[]['address'] = $customerEmail;
								
							curl_setopt($ch, CURLOPT_URL, 'https://api.sparkpost.com/api/v1/transmissions');
							curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
							curl_setopt($ch, CURLOPT_POST, 1);
							curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($RequestParameters));
							$headers = array();
							$headers[] = 'Accept: application/json';
							$headers[] = 'Authorization: 9e89c9981ec44330524782d101664159462a5649';
							$headers[] = 'Content-Type: application/json';
							curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
							$result = curl_exec($ch);
							if (curl_errno($ch)) {
								echo 'Error:' . curl_error($ch);
							}
						}
					}
				}
				
				
				
			}	
			
			$id = $rowSchedule->Id;
			$objDBCD14->execute("DELETE FROM tbl_gf_cronjob_emails WHERE Id = '$id'");
		}
	
		curl_close($ch);
	}
	
}

?>