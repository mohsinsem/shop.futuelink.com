<?

error_reporting(0);
require 'include/php/startsession.php';
require "include/php/config.php";

include $BACKEND_FOLDER . 'include/php/config.php';
include $BACKEND_FOLDER . 'include/php/functions.php';
include $BACKEND_FOLDER . "include/php/db_c_n_f_g.php";
include $BACKEND_FOLDER . "include/php/cd14db.class.php";
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);

scheduleEmail($objDBCD14);
//$objDBCD14->close();
/* backup the db OR just a table */
function scheduleEmail($objDBCD14, $tables = '*')
{
	// Get Schedule Emails 
	$date = date('Y-m-d');
	//ScheduleDate = '".$date."' AND 
	

	//$rsSchedules = $objDBCD14->query("SELECT * FROM tbl_gf_schedule_emails WHERE IsSent = 0 AND ScheduleDate LIKE '%".$date."%' ORDER BY ScheduleDate ASC LIMIT 1");

	$rsSchedules = $objDBCD14->query("SELECT *, ScheduleTime, DATE_ADD(NOW(), INTERVAL 5 HOUR) AS ActualTimePK , HOUR(DATE_ADD(NOW(), INTERVAL 5 HOUR)) AS AdjustedHour FROM tbl_gf_schedule_emails WHERE IsSent = 0 AND ScheduleDate = DATE(DATE_ADD(NOW(), INTERVAL 5 HOUR)) AND ( ScheduleTime = '00:00' OR (HOUR(ScheduleTime) = HOUR(DATE_ADD(NOW(), INTERVAL 5 HOUR)) AND ScheduleDate = DATE(DATE_ADD(NOW(), INTERVAL 5 HOUR))) ) ORDER BY ScheduleDate ASC LIMIT 1");;
	$schedules = $objDBCD14->numRows($rsSchedules);
	
	$limit = 50;
	$offset = 0; 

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
		$fromEmail = $arr[5];
		
		while($rowSchedule = $objDBCD14->fetchNextObject($rsSchedules))
		{
			$singleGroup = $rowSchedule->GroupIds;
			
			$subject = $rowSchedule->Subject;
			$txtDesc = $rowSchedule->Description;
			$bannerUrl = $rowSchedule->Banner;
			$emailsMultiple = $rowSchedule->Emails;
			$offset = $rowSchedule->Counter;
			$total = $rowSchedule->TotalRecords;

				if($offset >= $total){
					$id = $rowSchedule->Id;
					$objDBCD14->execute("UPDATE tbl_gf_schedule_emails SET IsSent = 1 WHERE Id = '$id'");
				}
			
				$placeholders  = array("#NAME#","#COMPANY_NAME#","#CONTENTS1#","#SIGNATURE#","#LOGO#","#BANNER#","#LOGO_LINK#", "#COMPANY_EMAIL_ADDRESS#");
				$replacedData = array($customerName,stripslashes($arr[2]),$txtDesc,$arrSMTP[6],$logoPath,' ',$url,'<a href="mailto:'.$fromEmail.'" style="color: #0f68b4; font-weight: bold; text-decoration: none">'.$fromEmail.'</a>');
				$subject = str_replace($placeholders, $replacedData, $subject);
				//$subject = isset($_REQUEST['txtSubject']) ? check_input($_REQUEST['txtSubject'], $objDBCD14->dbh) : '';
				$emailMsg = str_replace($placeholders, $replacedData, $contents);
				
				// This is for merchants registered in our website
				if($singleGroup == 1){
					
					$rsCustomers = $objDBCD14->query("SELECT CustomerId, UserName, CONCAT(A.FirstName, ' ', A.LastName) AS Name, MerchantAccount FROM tbl_gf_customers A WHERE CustomerId != '' AND MerchantAccount = 1 AND IsOtpVerified = 1 ORDER BY A.FirstName ASC LIMIT ".$limit." OFFSET ".$offset."");
					$count = $objDBCD14->numRows($rsCustomers);
					
					$k = 0;
					while($row = $objDBCD14->fetchNextObject($rsCustomers))
					{ 
						$customerEmail = $row->UserName;
						$customerName = $row->Name;
						//$customerEmail = "ahmedjavedsw15@gmail.com";
						
						if($customerEmail != ''){
						
							//$customerEmail = "ahmedjavedsw15@gmail.com";
							$RequestParameters = new \stdClass();
							$RequestParameters->options = new \stdClass();
							$RequestParameters->options->sandbox = "false";
							$RequestParameters->content = new \stdClass();
							$RequestParameters->content->from = 'Futue Link Trading FZE' . $fromEmail;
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
					
					$rsCustomers = $objDBCD14->query("SELECT OrderPaymentId, Email, PayerEmail, CONCAT(FirstName, ' ', LastName) AS Name FROM tbl_gf_order_payments WHERE PayerEmail NOT IN (SELECT UserName FROM tbl_gf_customers) Group BY PayerEmail ORDER BY `OrderPaymentId` DESC LIMIT ".$limit." OFFSET ".$offset."");
					$count = $objDBCD14->numRows($rsCustomers);
					
					$k = 0;
					while($row = $objDBCD14->fetchNextObject($rsCustomers))
					{ 
						$customerEmail = $row->PayerEmail;
						$customerName  = $row->Name;
						//$customerEmail = "ahmedjavedsw15@gmail.com";
						if($customerEmail != ''){
						
							/* $placeholders  = array("#NAME#","#COMPANY_NAME#","#CONTENTS1#","#SIGNATURE#","#LOGO#");
							$replacedData = array($customerName,stripslashes($arr[2]),$txtDesc,$arrSMTP[6],$arrSMTP[9]);
							$subject = str_replace($placeholders, $replacedData, $subject);
							$emailMsg = str_replace($placeholders, $replacedData, $contents);
							 */
							//$customerEmail = "ahmedjavedsw15@gmail.com";
							$RequestParameters = new \stdClass();
							$RequestParameters->options = new \stdClass();
							$RequestParameters->options->sandbox = "false";
							$RequestParameters->content = new \stdClass();
							$RequestParameters->content->from = 'Futue Link Trading FZE' . $fromEmail;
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
						
							/* $placeholders  = array("#NAME#","#COMPANY_NAME#","#CONTENTS1#","#SIGNATURE#","#LOGO#");
							$replacedData = array($customerName,stripslashes($arr[2]),$txtDesc,$arrSMTP[6],$arrSMTP[9]);
							$subject = str_replace($placeholders, $replacedData, $subject);
							$emailMsg = str_replace($placeholders, $replacedData, $contents);
							 */
							//$customerEmail = "ahmedjavedsw15@gmail.com";
							$RequestParameters = new \stdClass();
							$RequestParameters->options = new \stdClass();
							$RequestParameters->options->sandbox = "false";
							$RequestParameters->content = new \stdClass();
							$RequestParameters->content->from = 'Futue Link Trading FZE' . $fromEmail;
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
				// This is for hinput emails
				else if($singleGroup == 4){
					
					$emailsExploded = explode(',',$emailsMultiple);
					
					$k = 0;
					foreach($emailsExploded as $singleEmail){ 
						$customerEmail = $singleEmail;
						$customerName  = '';
						//$customerEmail = "ahmedjavedsw15@gmail.com";
						if($customerEmail != ''){
						
							/* $placeholders  = array("#NAME#","#COMPANY_NAME#","#CONTENTS1#","#SIGNATURE#","#LOGO#");
							$replacedData = array($customerName,stripslashes($arr[2]),$txtDesc,$arrSMTP[6],$arrSMTP[9]);
							$subject = str_replace($placeholders, $replacedData, $subject);
							$emailMsg = str_replace($placeholders, $replacedData, $contents);
							 */
							
							//$customerEmail = "ahmedjavedsw15@gmail.com";
							$RequestParameters = new \stdClass();
							$RequestParameters->options = new \stdClass();
							$RequestParameters->options->sandbox = "false";
							$RequestParameters->content = new \stdClass();
							$RequestParameters->content->from = 'Futue Link Trading FZE' . $fromEmail;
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
			
			$id = $rowSchedule->Id;
			$objDBCD14->execute("UPDATE tbl_gf_schedule_emails SET Counter = Counter + ".$limit." WHERE Id = '$id'");

		}
	
		curl_close($ch);
	}
	
}

?>