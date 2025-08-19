<?php
// Not in use.
exit;
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';
require($BACKEND_FOLDER.'include/php/filemanager.php');

if(!isset($_SESSION['GSM_FUS_ECustomerId'])){
	echo 'You dont have access';
	exit;
}
$message = $errorMsg = $file = '';
$statusCat = 0;
	
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$cldFrm = isset($_REQUEST['cldFrm']) ? $_REQUEST['cldFrm'] : 0;
$catTitle = $message = '';

$customerId = $_SESSION['GSM_FUS_ECustomerId'];
$rwUser = $objDBCD14->queryUniqueObject("SELECT CustomerId,UserName,StoreConcatLink FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
$emailMerchant = $rwUser->UserName;
$storeName = $rwUser->StoreConcatLink;

if (isset($_POST['txtTitle']))
{
	$catTitle = isset($_POST['txtTitle']) ? check_input($_POST['txtTitle'], $objDBCD14->dbh) : '';
	$sendEmail = 0;
	
	$response = checkBlockWord($catTitle,$objDBCD14,0);
	if($response != 1){
		$errorMsg = $response . ' word is blocked!';
	}
	else{
		if(isset($_POST['statusCat'])){
			$statusCat = 0;
		}
		else{
			$statusCat = 1;
		}
		
		if($id == 0){
			
			$checkIfExist = $objDBCD14->queryUniqueObject("SELECT Category FROM tbl_gf_category WHERE IsMerchantPanelOnly = '$customerId' AND Category = '$catTitle'");
			
			if(isset($checkIfExist->Category)){
				$errorMsg = $catTitle . ' already added!';
			}
			else{
				
				$objDBCD14->execute("INSERT INTO tbl_gf_category (Category, IsMerchantPanelOnly, DisableCategory) VALUES ('$catTitle','$customerId','$statusCat')");
				$id = $objDBCD14->lastInsertedId();
				$message = 'Category has been added successfully!';
				$sendEmail = 1;
			}
		}
		else{
			
			$objDBCD14->execute("UPDATE tbl_gf_category SET Category = '$catTitle', IsMerchantPanelOnly = '$customerId' , DisableCategory = '$statusCat' WHERE CategoryId  = '$id'");
			$message = 'Category has been updated successfully!';
			$sendEmail = 1;
		}
		
		if($sendEmail == 1){
			
			$subject = ' Added';
			if(isset($_REQUEST['id'])){
				$subject = ' Updated';
			}
			$arr = getEmailDetails($objDBCD14);
				
			$rowUser = $objDBCD14->queryUniqueObject("SELECT FirstName, LastName FROM tbl_gf_customers WHERE CustomerId = '$customerId'");
			
			$emailMsg = '<p style="background:#0097da; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> '.$rowUser->FirstName . ' ' . $rowUser->LastName .' has '.strtolower($subject).' a category <b>'.$catTitle.'</b> <br/> 
			<a href="'.$BASE_URL.'web/'.$storeName.'" target="_blank" style="color: #f7f7f7; font-weight: 700;"> Store Link: </a> '.$BASE_URL.'web/'.$storeName.' </p> <br />
			';
			
			//sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], 'Admin', 'Category ' . $subject . ' ' .$arr[2], '', $emailMsg, $objDBCD14);
			sendGeneralEmail($arr[4], $arr[0], $arr[1], 'Admin', 'Category ' . $subject . ' ' .$arr[2], '', $emailMsg, $objDBCD14);
		}
		
		
	}
}

if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_category WHERE CategoryId  = '$id'");
	if (isset($row->CategoryId ) && $row->CategoryId  != '')
	{
		$catTitle = stripslashes($row->Category);
		$statusCat = $row->DisableCategory;
	}
}

include "template$THEME/shop-addcategory.php";
include 'footer.php';
?>