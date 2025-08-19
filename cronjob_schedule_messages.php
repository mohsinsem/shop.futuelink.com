<?

error_reporting(0);
require 'include/php/startsession.php';
require "include/php/config.php";

include $BACKEND_FOLDER . 'include/php/config.php';
include $BACKEND_FOLDER . 'include/php/functions.php';
include $BACKEND_FOLDER . "include/php/db_c_n_f_g.php";
include $BACKEND_FOLDER . "include/php/cd14db.class.php";
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);


function validatePhoneNumber($phoneNumber) {
    // Define a regular expression pattern for a valid international phone number
    $pattern = '/^\+(?:\d{1,3})?(?:\d{9,14})$/';

    // Use preg_match to check if the phone number matches the pattern
    if (preg_match($pattern, $phoneNumber)) {
        return true; // Valid phone number
    } else {
        return false; // Invalid phone number
    }
}

scheduleMsgs($objDBCD14);
//$objDBCD14->close();
/* backup the db OR just a table */
function scheduleMsgs($objDBCD14, $tables = '*')
{
	// Get Schedule Emails 
	$date = date('Y-m-d H', strtotime('+5 hours')).':00';
	//ScheduleDate = '".$date."' AND 
	
	$rsSchedules = $objDBCD14->query("SELECT * FROM tbl_gf_schedule_messages WHERE (ScheduleDate = '".$date."' || ScheduleDate = '') AND  IsSent = 0 ORDER BY ScheduleDate ASC LIMIT 1");
	$schedules = $objDBCD14->numRows($rsSchedules);
	
	$limit = 100;
	$offset = 0; 
	
	if($schedules != 0)
	{
		
		while($rowSchedule = $objDBCD14->fetchNextObject($rsSchedules))
		{
			$singleGroup = $rowSchedule->GroupIds;
			
			$txtDesc = $rowSchedule->Description;
			$mobType = $rowSchedule->MobType;
			$numbers = $rowSchedule->Numbers;
			
			$offset = $rowSchedule->Counter;
			$total = $rowSchedule->TotalRecords;
			
				if($offset >= $total){
					$id = $rowSchedule->Id;
					$objDBCD14->execute("UPDATE tbl_gf_schedule_messages SET IsSent = 1 WHERE Id = '$id'");
				}
			
				// This is for merchants registered in our website
				if($singleGroup == 1){
					
					$rsCustomers = $objDBCD14->query("SELECT Phone,CustomerId, UserName, CONCAT(A.FirstName, ' ', A.LastName) AS Name, MerchantAccount FROM tbl_gf_customers A WHERE CustomerId != '' AND MerchantAccount = 1 AND IsOtpVerified = 1 ORDER BY A.FirstName ASC LIMIT ".$limit." OFFSET ".$offset."");
					$count = $objDBCD14->numRows($rsCustomers);
					
					$k = 0;
					while($row = $objDBCD14->fetchNextObject($rsCustomers))
					{ 
						$cId = $row->CustomerId;
						
						$customerEmail = $row->UserName;
						$customerName = $row->Name;
						$phNo = str_replace(' ','',$row->Phone);
						
						if($phNo != '' && strlen($phNo) > 7 && validatePhoneNumber($phNo)){
							
							
$text = 'Hi #NAME#,

#Text#

This message has been sent to you Powered by Futuelink.com';

							$finalText = str_replace('#Text#',$txtDesc,$text);
							$finalText = str_replace('#NAME#',$customerName,$finalText);
							
							if($mobType == 1){
								sendTwilioMobileMessage($phNo,$finalText);
							}
							if($mobType == 2){
								
								// update in database.
								$objDBCD14->execute("UPDATE tbl_gf_customers SET IsSent = 1 WHERE CustomerId = '$id'");
								sendTwilioWhatsAppMessage($phNo,$finalText);
							}
							if($mobType == 3){
								sendTwilioWhatsAppMessage($phNo,$finalText);
								sendTwilioMobileMessage($phNo,$finalText);
							}	
						}
					}
					
				}
				
				// This is for Customers who have paid the invoices
				else if($singleGroup == 2){
					
					$rsCustomers = $objDBCD14->query("SELECT ShippingPhoneNo,OrderPaymentId, Email, PayerEmail, CONCAT(FirstName, ' ', LastName) AS Name FROM tbl_gf_order_payments WHERE PayerEmail NOT IN (SELECT UserName FROM tbl_gf_customers) Group BY ShippingPhoneNo ORDER BY `OrderPaymentId` DESC LIMIT ".$limit." OFFSET ".$offset."");
					$count = $objDBCD14->numRows($rsCustomers);
					
					$k = 0;
					while($row = $objDBCD14->fetchNextObject($rsCustomers))
					{ 
						$customerEmail = $row->PayerEmail;
						$customerName  = $row->Name;
						$phNo = str_replace(' ','',$row->ShippingPhoneNo);

						if($phNo != '' && strlen($phNo) > 7 && validatePhoneNumber($phNo)){
							
$text = 'Hi #NAME#,

#Text#

This message has been sent to you Powered by Futuelink.com';

							$finalText = str_replace('#Text#',$txtDesc,$text);
							$finalText = str_replace('#NAME#',$customerName,$finalText);
							
							if($mobType == 1){
								sendTwilioMobileMessage($phNo,$finalText);
							}
							if($mobType == 2){
								sendTwilioWhatsAppMessage($phNo,$finalText);
							}
							if($mobType == 3){
								sendTwilioWhatsAppMessage($phNo,$finalText);
								sendTwilioMobileMessage($phNo,$finalText);
							}	
						}
						
					}
				}
				// This is for Subscription who have paid the invoices
				
				// This is for hinput emails
				else if($singleGroup == 4){
					
					$nosExploded = explode(',',$numbers);
					
					$k = 0;
					foreach($nosExploded as $singleNumber){ 
						
						$phNo = str_replace(' ','',$singleNumber);

						if($phNo != '' && strlen($phNo) > 7 && validatePhoneNumber($phNo)){

							// This is added because of whatsApp Template.							

$text = 'Hi #NAME#,

#Text#

This message has been sent to you Powered by Futuelink.com';

							$finalText = str_replace('#Text#',$txtDesc,$text);
							$finalText = str_replace('#NAME#',$singleNumber,$finalText);
							
							if($mobType == 1){
								sendTwilioMobileMessage($phNo,$finalText);
							}
							if($mobType == 2){
								sendTwilioWhatsAppMessage($phNo,$finalText);
							}
							if($mobType == 3){
								sendTwilioWhatsAppMessage($phNo,$finalText);
								sendTwilioMobileMessage($phNo,$finalText);
							}	
						}
					}
				}
			
			$id = $rowSchedule->Id;
			$objDBCD14->execute("UPDATE tbl_gf_schedule_messages SET Counter = Counter + ".$limit." WHERE Id = '$id'");
		}
	
		curl_close($ch);
	}
	
}

?>