<?php
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';

$Rate = $Comments = $Satisfied = '';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$table = isset($_REQUEST['table']) ? check_input($_REQUEST['table'], $objDBCD14->dbh) : 0;

if(isset($id))
{
	//$id = base64_decode($id);
	if($table == 'tbl_gf_orders'){
		$type = 1;
	}
	else{
		$type = 2;
	}	
	
	$rowReview = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_customer_reviews WHERE Type = '$type' AND OrderId = $id");
	if (isset($rowReview->OrderId) && $rowReview->OrderId != '')
	{
		$Name = $rowReview->Name;
		$Email = $rowReview->Email;
		$Rate = $rowReview->Rate;
		$Satisfied = $rowReview->Satisfied;
		$Comments = $rowReview->Comments;
		$Ip = $rowReview->Ip;
		
	}
	
	$data['rate'] 		= $Rate;
	$data['comments'] 	= $Comments;
	$data['satisfied'] 	= $Satisfied;
	
	echo json_encode($data);
	exit;
	
}
 
$objDBCD14->close(); ?>