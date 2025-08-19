<?

require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
$INV_LOGO = '';
$validTransaction = false;
$amountPaid = 0;
$id = isset($_REQUEST['id']) ? $purifier->purify(check_input($_REQUEST['id'], $objDBCD14->dbh)) : '0';
$dates = isset($_REQUEST['dates']) ? $purifier->purify(check_input($_REQUEST['dates'], $objDBCD14->dbh)) : '';
$csrfTkn = isset($_POST['csrfToken']) ? check_input($_POST['csrfToken'], $objDBCD14->dbh) : '';

$concatMain = $concat = $datesMsg = '';
if($id){
	$concatMain = " AND pckhm.Id = '$id' ";
}
if($dates){
	
	$datesExploded = explode('-',$dates);
	
	$startDate = str_replace('.','-',$datesExploded[0]);
	$endDate = str_replace('.','-',$datesExploded[1]);
	
	if($startDate){
		$concat = " WHERE '$startDate' BETWEEN StartDate AND EndDate OR '$endDate' BETWEEN StartDate AND EndDate ";
	}

	//$query = "SELECT pckl.*, pckhm.Name FROM tbl_gf_store_home_packages as pckhm JOIN tbl_gf_home_packages_purchase as pckl ON pckl.PckgId = pckhm.Id $concat ORDER BY pckl.Id DESC ";
	
	/* $query = "SELECT pckl.*, pckhm.Id as PId, pckhm.Name, pckhm.Description, pckhm.ThumbImg, pckhm.PopUpImg, pckhm.PerDayPrice FROM tbl_gf_store_home_packages as pckhm LEFT JOIN tbl_gf_home_packages_purchase as pckl ON pckl.PckgId = pckhm.Id Where $concatMain pckhm.Id NOT IN ( SELECT PckgId FROM tbl_gf_home_packages_purchase t1 $concat) GROUP BY pckhm.Id ORDER BY pckl.Id DESC";
	
	$records = $objDBCD14->query($query); */
	
	$datesMsg = '<div class="text-success"><strong> You have searched between ' . date('d M Y',strtotime($startDate)) . ' - ' . date('d M Y',strtotime($endDate)) .'</strong></div>'; 
	
}

$query = "SELECT pckl.*, pckhm.Id as PId, pckhm.Name, pckhm.Description, pckhm.ThumbImg, pckhm.PopUpImg, pckhm.PerDayPrice FROM tbl_gf_store_home_packages as pckhm LEFT JOIN tbl_gf_home_packages_purchase as pckl ON pckl.PckgId = pckhm.Id Where 1 $concatMain GROUP BY pckhm.Id ORDER BY pckl.Id DESC";
$records = $objDBCD14->query($query);
	
$pckgDetailsCustomer = '';
$customerId = $_SESSION['GSM_FUS_ECustomerId'];

$rowSettings = $objDBCD14->queryUniqueObject("SELECT Company, ToEmail FROM tbl_gf_email_settings");	
 
$pckDetails = "SELECT * FROM tbl_gf_store_home_packages WHERE Id = '$id' ORDER BY Id ASC";
$pckgDetails = $objDBCD14->queryUniqueObject($pckDetails);

$queryCustomerPckg = "SELECT pckl.*, pckhm.Name FROM tbl_gf_home_packages_purchase as pckl JOIN tbl_gf_store_home_packages as pckhm ON pckl.PckgId = pckhm.Id WHERE pckl.CustId = '$customerId' ORDER BY pckl.Id DESC ";

$rowCustomerPckg = $objDBCD14->queryUniqueObject($queryCustomerPckg);


// Gates all dates in database this is for disable purpose.


$usedDatesString = '';
$usedDatesArray = array();
$queryAllDates = "SELECT * FROM `tbl_gf_home_packages_purchase`";
$recordsAllDates = $objDBCD14->query($queryAllDates);
while($rowSingle = $objDBCD14->fetchNextObject($recordsAllDates))
{
	$startDateDb = $rowSingle->StartDate;
	$endDateDb   = $rowSingle->EndDate;
	
	$Variable1 = strtotime($startDateDb);
	$Variable2 = strtotime($endDateDb);
	  
	// Use for loop to store dates into array
	// 86400 sec = 24 hrs = 60*60*24 = 1 day
	for ($currentDate = $Variable1; $currentDate <= $Variable2; 
		$currentDate += (86400)) {										  
		$Store = date('Y-m-d', $currentDate);
		$usedDatesArray[] = $Store;
		$usedDatesString.= '"'.$Store.'"'.',';
	}
}


/* echo "<pre>";
print_r($usedDatesString);
exit; */

if(isset($rowCustomerPckg->Id)){
	$pckgDetailsCustomer = '<div class="alert alert-success" style=" padding: 10px; font-weight: 500; font-size: 22px; text-align: center; ">Your current advertisement is <strong>'.$rowCustomerPckg->Name.'</strong>, and will expire on <strong>'.date('d M Y',strtotime($rowCustomerPckg->EndDate)).'</strong></div>';
}

$message = '';


include "template$THEME/advertisement.php";
include 'clientfooter.php';
?>
