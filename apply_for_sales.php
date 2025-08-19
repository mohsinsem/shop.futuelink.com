<?
require('include/php/startsession.php');
include 'header_includes.php';

if(isset($_SESSION['GSM_FUS_ECustomerId']) && !isset($_POST['type']))
{
	$value = $_POST['id'];
	$RowSettings = $objDBCD14->queryUniqueObject("SELECT ToEmail FROM tbl_gf_email_settings WHERE Id = 1");
	
	$rowUser = $objDBCD14->queryUniqueObject("SELECT CustomerId, UserName, FirstName, LastName,Phone FROM tbl_gf_customers WHERE CustomerId = '".$_SESSION['GSM_FUS_ECustomerId']."'");
	
	$objDBCD14->execute("UPDATE tbl_gf_customers SET IsReqMerchant = '$value' WHERE CustomerId = '".$rowUser->CustomerId."'");
	
	$arr = getEmailDetails($objDBCD14);
	
	if($value == 1){
		
		$IP = $_SERVER['REMOTE_ADDR'];
		$link = $BASE_URL.$BACKEND_FOLDER.'overview.php?id='.$rowUser->CustomerId;
		$emailMsg = '<p style="background:#0097da; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> Request for Sales Manager Account. </p> <br />
		
		<div style="background:#ffffff;border-radius:3px;border:1px solid #eaeaea;line-height:18px;margin: 25px 0px;padding:10px 20px">
		<table width="98%" cellspacing="0" cellpadding="0" border="0">
			<tbody>
			   <tr>
				  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
					 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Name:</p>
				  </td>
				  <td valign="top" align="left">
					 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$rowUser->FirstName . ' ' . $rowUser->LastName .'</p>
				  </td>
			   </tr>
			   <tr>
				  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
					 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Email:</p>
				  </td>
				  <td valign="top" align="left">
					 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$rowUser->UserName .'</p>
				  </td>
			   </tr>
			   <tr>
				  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
					 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Mobile No:</p>
				  </td>
				  <td valign="top" align="left">
					 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$rowUser->Phone .'</p>
				  </td>
			   </tr>
			   <tr>
				  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
					 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">IP Address</p>
				  </td>
				  <td valign="top" align="left">
					 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">'.$IP.'</p>
				  </td>
			   </tr>
			</tbody>
		</table>
		
		<br />
		
		<a style="background: #e03434; color: #fff; padding: 10px 40px; text-align: center; " href="'.$link.'" target="_blank">Click here </a><br /><br />
		
		Please click above link to see profile.
		
		<br />
		</div>';
		sendGeneralEmail($RowSettings->ToEmail, $arr[0], $arr[1], 'Admin', 'Sales Manager Request '.$arr[2], '', $emailMsg, $objDBCD14);
	}
	$resArr['status'] = true;
	$resArr['result'] = $rowUser;
	echo json_encode($resArr);
	exit();
	
		
}
else{
	if(isset($_POST['type'])){
		
		$id = $_POST['id'];
		$type = $_POST['type'];
		$rowUser = $objDBCD14->queryUniqueObject("SELECT CustomerId, UserName, FirstName, LastName FROM tbl_gf_customers WHERE CustomerId = '".$id."'");
		
		$arr = getEmailDetails($objDBCD14);
		if($type == 'accept'){
			
			$msg = 'Your request for Sales Manager account has been accepted';
			$objDBCD14->execute("UPDATE tbl_gf_customers SET MerchantAccount = '1' , IsReqMerchant = '0' WHERE CustomerId = '".$rowUser->CustomerId."'");
		}
		else{
			$msg = 'Your request for Sales Manager account has been rejected';
			$objDBCD14->execute("UPDATE tbl_gf_customers SET MerchantAccount = '0', IsReqMerchant = '2'  WHERE CustomerId = '".$rowUser->CustomerId."'");
		}
		
		// This is for Notification
		$tcktNo = rand_integers(8);
		$ip = $_SERVER['REMOTE_ADDR'];
		$dtTm = setDtTmWRTYourCountry($objDBCD14);
		$hstDesc = $msg;
		$msg1 = convertNextLineToBRTag($hstDesc);
		$objDBCD14->execute("INSERT INTO tbl_gf_tickets (TicketNo, UserId, InvoiceNo, Name, Email, Subject, Message, DtTm, IP, StatusId, ByAdmin,SenderEmail,CardNo,IsNotification,Aid)
			 VALUES ('$tcktNo', '".$rowUser->CustomerId."', '-', '', '', 'Sales Manager Account Request', '$msg1', '$dtTm', '$ip', 1, 0,'','',1,1)");
										 
		$emailMsg = '<p style="background:#0097da; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> '.$msg .' </p> <br />';
		
		sendGeneralEmail($rowUser->UserName, $arr[0], $arr[1], $rowUser->FirstName .' ' . $rowUser->LastName , 'Sales Manager Account Request '.$arr[2], '', $emailMsg, $objDBCD14);
		
		$resArr['msg'] = str_replace('Your','',ucwords($msg));
		$resArr['status'] = true;
		$resArr['result'] = $rowUser;
		echo json_encode($resArr);
		exit();
	}
}

?>
