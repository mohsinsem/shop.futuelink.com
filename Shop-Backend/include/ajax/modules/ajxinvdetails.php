<?php
include_once('../../../../include/php/config.php');
require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");
$purpose = $_REQUEST['purpose'];

if ($purpose == 'check_invoice_details')
{
	$id = check_input($_REQUEST['id'], $objDBCD14->dbh);
	$msg = '';
	
	$ROW_ORDER = $objDBCD14->queryUniqueObject("SELECT PaymentId, OrderId, A.FirstName, A.LastName, A.Email, A.OrderStatusId, D.PaymentStatus,E.PaymentStatus as PaymentStatusTxt, OrderStatus, DATE(RequestedAt) AS RequestedAt, A.Email, OrderAmount, D.Vat, D.Flat, A.Currency, Mobile, PaymentId, A.ShippingAmount, CartAmount, PaymentFee FROM tbl_gf_orders A, tbl_gf_order_status C, tbl_gf_order_payments D, tbl_gf_payment_status E WHERE A.PaymentId = D.OrderPaymentId AND A.OrderStatusId = C.OrderStatusId  AND D.PaymentStatus = E.PaymentStatusId WHERE OrderId = '$id'");
	
	if($ROW_ORDER->PaymentStatus == '1') //Unpaid
		$badgeColor = 'warning';
	else if($ROW_ORDER->PaymentStatus == '2') //Paid
		$badgeColor = 'success';
	else if($ROW_ORDER->PaymentStatus == '3') //Cancel
		$badgeColor = 'danger';
	else if($ROW_ORDER->PaymentStatus == '4') //Refunded
		$badgeColor = 'info';
	else if($ROW_ORDER->PaymentStatus == '5') //Review
		$badgeColor = 'info';	
	
	if($ROW_ORDER->OrderStatusId == '1') //Unpaid
		$badgeColorOrder = 'info';
	else if($ROW_ORDER->PaymentStatus == '2') //Paid
		$badgeColorOrder = 'success';
												
	$fName = stripslashes($ROW_ORDER->FirstName);
	$lName = stripslashes($ROW_ORDER->LastName);
	$email = stripslashes($ROW_ORDER->Email);
	$mobile = stripslashes($ROW_ORDER->Mobile);
	$paymentStatusTxt = stripslashes($ROW_ORDER->PaymentStatusTxt);
	$orderStatus = stripslashes($ROW_ORDER->OrderStatus);
	
	$msg.='<table class="table">
	  <tbody>
		<tr>
		  <td>Order Id</td>
		  <td>'.$ROW_ORDER->OrderId.'</td>
		</tr>
		<tr>
		  <td>Name</td>
		  <td>'.$fName . ' ' . $lName .'</td>
		</tr>
		<tr>
		  <td>Email</td>
		  <td>'.$email .'</td>
		</tr>
		<tr>
		  <td>Mobile</td>
		  <td>'.$mobile .'</td>
		</tr>
		<tr>
		  <td>Address</td>
		  <td>'.$address .'</td>
		</tr>
		<tr>
		  <td>Payment Status</td>
		  <td><span class="label label-'.$badgeColorOrder.'">'.$paymentStatusTxt .' </span></td>
		</tr>
		<tr>
		  <td>Order Status</td>
		  <td><span class="label label-'.$badgeColorOrder.'">'.$orderStatus .' </span></td>
		</tr>
	  </tbody>
	</table>';
	
	$objDBCD14->close();
	echo $msg;
}
if ($purpose == 'assign_urself')
{
	$id = check_input($_REQUEST['id'], $objDBCD14->dbh);
	$msgResponse = '';
	
	$ROW_ORDER = $objDBCD14->queryUniqueObject("SELECT AssignedEmployee, PaymentId, OrderId, A.FirstName, A.LastName, A.Email, A.Mobile FROM tbl_gf_orders A WHERE OrderId = '$id'");
	
	$assignedEmployee = $ROW_ORDER->AssignedEmployee;
	$orderId = $ROW_ORDER->OrderId;
	$fName = stripslashes($ROW_ORDER->FirstName);
	$lName = stripslashes($ROW_ORDER->LastName);
	$email = stripslashes($ROW_ORDER->Email);
	$mobile = stripslashes($ROW_ORDER->Mobile);
	
	if($assignedEmployee != 0){
		$ROW_ORDER_Employee = $objDBCD14->queryUniqueObject("SELECT A.AdminId,A.FirstName,A.LastName,A.AdminUserName FROM tbl_gf_admin as A WHERE A.AdminId = '$assignedEmployee'");
		$msg = 'Order Is already assigned to ' . $ROW_ORDER_Employee->FirstName . ' ' . $ROW_ORDER_Employee->LastName;
		
		$dataReponse['status'] = 0;
	}
	else{
		
		$empId = $_SESSION['PMNT_WB_BckId'];
		// Assign to requested Employee Employee
		$objDBCD14->execute("UPDATE tbl_gf_orders SET AssignedEmployee = '$empId' WHERE OrderId = '$orderId'");
		$msg = 'Order Is assigned to you';
		
		$dataReponse['status'] = 1;
		
		// Send Email to admin for assigning order
		$arr = getEmailDetails($objDBCD14);
				
		$emailMsg = '<p style="background:#0097da; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> '.$_SESSION['AdminUserName'].' has been assigned a new order. </p> <br />
		
		<div style="background:#ffffff;border-radius:3px;border:1px solid #eaeaea;line-height:18px;margin: 25px 0px;padding:10px 20px">
		
		<br />
		
		<a style="background: #e03434; color: #fff; padding: 10px 40px; text-align: center; " href="'.$arr[3].'/'.$BACKEND_FOLDER.'order_details.php?id='.$orderId.'" target="_blank">Click here</a><br /><br />
		
		<p>Please click above link to check the further details.</p><br />
		
		</div>';
		sendGeneralEmail($arr[4], $arr[0], $arr[1], $_SESSION['AdminUserName'], 'Order Assign '.$arr[2], '', $emailMsg, $objDBCD14);
	}
	
	
	$dataReponse['msg'] = $msg;
	
	$objDBCD14->close();
	echo $msg;
}
?>