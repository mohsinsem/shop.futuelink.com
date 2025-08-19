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

$arr = getEmailDetails($objDBCD14);

$BASE_URL = getDomainName();

runEmails($objDBCD14,$arr,$BASE_URL);


function runEmails($objDBCD14,$arr,$BASE_URL)
{
	$rs = $objDBCD14->query("SELECT SendReminderEmails, so.UniqueOrderId, ss.Price, ss.DeliveryTime, oi.Id as OrderItemId, so.RequestedAt, ct.UserName as Email, CONCAT(op.`FirstName`, ' ', op.`LastName`) as CustName , so.OrderStatusId, so.Id as OrderId , sss.ServiceStatus , oi.* ,ss.ServiceTitle, ss.Pic, cst.UserName as 'StoreOwnerEmail', cst.UserName as StoreOwnerEmail, CONCAT(op.`FirstName`, ' ', op.`LastName`) as CustName FROM tbl_gf_store_order_items oi 
	LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id 
	LEFT JOIN tbl_gf_store_orders so on so.Id = oi.OrderId 
	LEFT JOIN tbl_gf_customers c on c.CustomerId = so.CustomerId 
	LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = so.InvoiceId 
	LEFT JOIN tbl_gf_store_services_status sss on oi.Status = sss.Id
	LEFT JOIN tbl_gf_customers ct on so.CustomerId = ct.CustomerId  
	LEFT JOIN tbl_gf_customers cst on cst.CustomerId = so.StoreId  
	LEFT JOIN tbl_gf_payment_status pst on op.PaymentStatus = pst.PaymentStatusId  
	WHERE so.StoreId > 0 AND op.PaymentStatus = 2 AND SendReminderEmails < 4 ORDER BY so.Id DESC");
	
	$totalOrders = $objDBCD14->numRows($rs);	

	if($totalOrders > 0){
		while($row = $objDBCD14->fetchNextObject($rs)){	
			// Create DateTime objects for the two dates

			$orderId = $row->Id;
			$uniqueOrderId = $row->UniqueOrderId;

			$date1 = date('Y-m-d h:i');
			$date2 = date('Y-m-d h:i',strtotime($row->RequestedAt));
			
			// Convert dates to Unix timestamps
			$timestamp1 = strtotime($date1);
			$timestamp2 = strtotime($date2);

			// Calculate the difference in hours
			$diffInSeconds = abs($timestamp2 - $timestamp1);
			$hours = $diffInSeconds / 3600; // 3600 seconds in an hour

			$messageDynamic = $dynamicSubject = '';
			$sendEmail = false;

			// First reminder
			if($row->SendReminderEmails == 0 && $hours >= 12){

				$sendEmail = true;
				$dynamicSubject = '1st Reminder For Order #' .$uniqueOrderId; 
				$messageDynamic = 'We wanted to remind you about the Order which is not yet process by you, kindly check it else your credits will be rebate.';
			}
			
			// 2nd reminder
			else if($row->SendReminderEmails == 1 && $hours >= 24){

				$sendEmail = true;
				$dynamicSubject = '2nd Reminder For Order #' .$uniqueOrderId; 
				$messageDynamic = 'We wanted to remind you about the Order which is not yet process by you, kindly check it else your credits will be rebate.';
			}
			else if($row->SendReminderEmails == 2 && $hours >= 36){

				$sendEmail = true;
				$dynamicSubject = 'Final Reminder For Order #' .$uniqueOrderId; 
				$messageDynamic = 'We wanted to remind you about the Order which is not yet process by you, kindly check it else your credits will be rebate.';

			}
			
			if($sendEmail == true){

				storeOrderReminderEmail($orderId, $arr, $objDBCD14, '',$BASE_URL, $messageDynamic, $dynamicSubject);

					
				$objDBCD14->execute("UPDATE tbl_gf_store_orders SET SendReminderEmails = SendReminderEmails + 1 WHERE Id = '".$orderId."'");
						
				echo "Difference in hours: $hours";
				echo "<pre>";
				print_r($row);
				exit;
				
			}
			


		}	
	}	
}

exit;

?>