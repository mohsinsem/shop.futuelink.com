<?php
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");

$id = check_input($_POST['id'], $objDBCD14->dbh);
		
if ($id)
{
	$id = check_input($_POST['id'], $objDBCD14->dbh);
	$result = $objDBCD14->queryUniqueObject("SELECT Phone,CustomerId,UserName,FirstName, LastName,WebLink,ProofIdentType,ProofAddType,ProofIdentFile,ProofAddFile FROM tbl_gf_customers WHERE CustomerId = '$id'");
	
	if (isset($result->CustomerId) && $result->CustomerId != '')
	{
		$email 		= $result->UserName;
		$firstName 	= $result->FirstName;
		$lastName 	= $result->LastName;
		$webLink 	= $result->WebLink;
		$fileIdent 	= $result->ProofIdentFile;
		$fileAdd 	= $result->ProofAddFile;
		$proofIdentType = $result->ProofIdentType;
		$proofAddType 	= $result->ProofAddType;
		$phone 		= $result->Phone;
		$ip 		= getRealUserIp();
		
		$arr = getEmailDetails($objDBCD14);
		
		$message = 'An email has been sent to your email address, please check for further details!';
		
		shopRegistrationEmail($email, $firstName.' '.$lastName, $ip, $id, $objDBCD14,$fileIdent,$fileAdd,$proofIdentType,$proofAddType,$phone,$webLink);
	}
}
$objDBCD14->close();
//echo $msg;
?>