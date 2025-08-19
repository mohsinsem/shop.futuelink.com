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

exportDB($objDBCD14);

$return = '';

function exportDB($objDBCD14, $tables = '*')
{
	$rs = $objDBCD14->query("SELECT UserName, CONCAT(FirstName, '', LastName) AS UName, Id, ServiceTitle FROM tbl_gf_store_services LEFT JOIN tbl_gf_customers on tbl_gf_store_services.CustId = tbl_gf_customers.CustomerId WHERE IsDisabled = '0' AND Status < '3' Order By Id DESC");
	$count = $objDBCD14->numRows($rs);
	
	$arr = getEmailDetails($objDBCD14);
	
	if($count > 0){
		while($row = $objDBCD14->fetchNextObject($rs)){
			
			$name = $row->UName;
			$serviceId = $row->Id;
			$title = $row->ServiceTitle;
			$email = $row->UserName;
			$response = checkBlockWord($title,$objDBCD14,1);
			
			if($response != 1){
				
				$errorMsg = '<b>'.ucwords($response) . '</b> word is blocked!';
				// Disable Record
				
				$emailMsg = '<p style="background:#0097da; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> '.$errorMsg.'  You have added a word which is blocked by our system, Service will be disable until you change the word. <br/>
				
				</p> <br />
				
				<a style="background: #e03434; color: #fff; padding: 10px 40px; text-align: center; " href="'.$arr[3].'/shop/rtladd?id='.$serviceId.'" target="_blank">Click here</a><br /><br />
				
				Please click above link to check service.
				
				<br />';
				
				sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $name, 'Service Blocked Word '.$arr[2], '', $emailMsg, $objDBCD14);
				sendGeneralEmail($email, $arr[0], $arr[1], $name, 'Service Blocked Word '.$arr[2], '', $emailMsg, $objDBCD14);
				
				$objDBCD14->execute("UPDATE tbl_gf_store_services SET Status = '3' WHERE Id = '".$serviceId."'");
									
			}		
		}		
	}		
}

?>