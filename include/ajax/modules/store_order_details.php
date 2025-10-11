<?php 
	error_reporting(0);
    require('../../php/startsession.php');
	require('../../php/config.php');
	include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
	include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
	$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
	include("../../../".$BACKEND_FOLDER."include/php/config.php");
	include("../../../".$BACKEND_FOLDER."include/php/functions.php");
	 
	$html = '';
    $url = 'https://'.$_SERVER['SERVER_NAME'];
    if (isset($_POST['id'])) { 
	
	   $orderId = isset($_REQUEST['id']) ? $_REQUEST['id'] : 0;
		
	   $rsOrder = $objDBCD14->queryUniqueObject("SELECT ap.APITitle, OI.ItemAPIId, OI.OrderIdFromServer, OP.*, O.UniqueOrderId, OI.Id as OrderItemId, O.StoreId,O.Id, OS.OrderStatus,OS.OrderStatusId, PS.PaymentStatus as PaymentStatusName,PS.PaymentStatusId, P.PaymentMethod,CONCAT(`FirstName`, ' ', `LastName`) as PayerName FROM tbl_gf_store_orders O 
		JOIN tbl_gf_store_order_items OI ON OI.OrderId = O.Id 
		JOIN tbl_gf_order_payments OP ON O.InvoiceId = OP.OrderPaymentId 
		JOIN tbl_gf_payment_methods P ON OP.PaymentMethod = P.PaymentMethodId  
		JOIN tbl_gf_payment_status PS ON PS.PaymentStatusId = OP.PaymentStatus 
		JOIN tbl_gf_order_status OS ON OS.OrderStatusId = O.OrderStatusId
		LEFT JOIN tbl_gf_api ap on ap.APIId = OI.ItemAPIId 
		WHERE O.Id = '".$orderId."' AND O.StoreId = '".$_SESSION['GSM_FUS_ECustomerId']."' GROUP BY O.Id ORDER BY O.Id DESC ");
		
		$rowSettings = $objDBCD14->queryUniqueObject('SELECT StoreDefaultImage FROM tbl_gf_email_settings WHERE Id = 1');
		$imageDef = 'uplds1/'.$rowSettings->StoreDefaultImage;
		
	   if (isset($rsOrder->Id) && $rsOrder->Id != '')
	   {
		   $storeId = $rsOrder->StoreId;
		   $rsStore = $objDBCD14->queryUniqueObject("SELECT A.UserName , CONCAT(FirstName, '', LastName) AS UName FROM tbl_gf_customers A WHERE A.CustomerId = '$storeId'");
		   
		   $storeEmail = $rsStore->UserName;
		   $storeName = $rsStore->UName;
		   
		   $uniqueOrderId = $rsOrder->UniqueOrderId;
		   $orderItemId = $rsOrder->OrderItemId;
		   $total = $rsOrder->Amount;
		   $subTotal = $rsOrder->OrderPrice;
		   $fee = $rsOrder->Fee;
		   $flat = $rsOrder->Flat;
		   $vat = $rsOrder->Vat;
		   $orderNo = $rsOrder->Id;
		   $mobNo = $rsOrder->CustPhone;
		   $city = $rsOrder->ShippingCity;
		   $country = $rsOrder->ShippingCountry;
		   $address = $rsOrder->ShippingAddress;
		   $requestedAt = date('d M Y h:i a',strtotime($rsOrder->PaymentDtTm));
		   $cName = stripslashes($rsOrder->FirstName).' '.stripslashes($rsOrder->LastName);
		   $email = $rsOrder->Email;
		   $transactionId = $rsOrder->TransactionId;
		   $orderStatus = $rsOrder->OrderStatus;
		   $orderStatusId = $rsOrder->OrderStatusId;
		   $apiTitle = $rsOrder->APITitle;
		   $orderIdFromServer = $rsOrder->OrderIdFromServer;
		   //$email = 'ahmedjavedsw15@gmail.com';
		   
		   
		    $OrderStatus = $btn = '';	
			if($orderStatusId == '1') //Received
				$btn = '<button class="btn btn-primary">'.$orderStatus.'</button>';
			else if($orderStatusId == '2') //Completed
				$btn = '<button class="btn btn-success">'.$orderStatus.'</button>';
			else if($orderStatusId == '3') //Cancel
				$btn = '<button class="btn btn-danger">'.$orderStatus.'</button>';
			else if($orderStatusId == '4') //In Process
				$btn = '<button class="btn btn-warning">'.$orderStatus.'</button>';
			else if($orderStatusId == '5') //Pending
				$btn = '<button class="btn btn-warning">'.$orderStatus.'</button>';
			
													
		   $feesTotal = $fee+$vat+$flat;
		   $currency = '$';
		   
		   if($email != '')
		   {
			   $cartAmount = roundMe($rsOrder->Amount).' '.$currency;
			   $orderAmount = roundMe($rsOrder->Amount).' '.$currency;
			   
				$codes = $codesHtml = '';
				$qryCart = "SELECT oi.* ,ss.ServiceTitle, ss.Pic FROM tbl_gf_store_order_items oi LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id WHERE oi.OrderId = '".$orderId."'";
				
				$rowItems = $objDBCD14->query($qryCart);
				$count = $objDBCD14->numRows($rowItems);
		   
				$html .= '
				
				<div class="row">
				<div class="col-md-12" style="margin-bottom: 20px;">
					<div style=" float: right; margin-bottom: 10px; ">'.$btn.'</div>
					<label>Reply</label>
					<textarea class="form-control" id="textString" name="txtCode" rows="6">
						'.get_store_order_item_codes($orderItemId,$objDBCD14).'
					</textarea>
				</div>
				<div class="col-md-6">
					<p style="background: #f5f5f5;margin-bottom:0px;margin-left:0px;margin-right:0px;margin-top:0px;padding: 5px;color: #858b8d;font-weight: 600;"> 
						<span> Order Id: #'.$uniqueOrderId.' </span>
						<span> Tranx Id: '.$transactionId.' </span>
						<span> Name: '.$cName.' </span>
						<span> Mobile No: '.$mobNo.' </span>';

						if($apiTitle != ''){
							$html .= '<span> API: '.$apiTitle.' </span>';
						}
						if($orderIdFromServer != ''){
							$html .= '<span> Order#: '.$orderIdFromServer.' </span>';
						}
							
					$html .= '</p>
				</div>
				<div class="col-md-6">
					<p style="background: #f5f5f5;margin-bottom:0px;margin-left:0px;margin-right:0px;margin-top:0px;padding: 5px;color: #858b8d;font-weight: 600;"> 
						<span> City: '.$city.' </span>
						<span> Country: '.$country.' </span>
						<span> Address: '.$address.' </span>
						<span> Ordered At: '.$requestedAt.' </span>
					</p>
				</div>
				</div>
				<br />
				<table width="100%" cellspacing="0" cellpadding="0" border="0" style="background: #fff;  padding:25px 10px 40px 10px; text-align:left">
				   <thead style="border:1px solid #e5e5e5;background-color:#f5f5f5">
					  <tr>
						 <th style=" font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Image</th>
						 <th style="width: 35%; font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Service</th>
						 <th style="width: 35%; font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Custom Fields</th>
						 <th style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Price</th>
						 <th style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Qty</th>
						 <th style="font-family:Arial,Helvetica,sans-serif;font-size:13px;font-weight:bold;color:#8c8c8c;padding:4px;border:1px solid #e5e5e5;border-width:1px 0 1px 1px">Amount</th>
						
					  </tr>
				   </thead>
				   <tbody>';
				   
				   while($row = $objDBCD14->fetchNextObject($rowItems)){
					   
				   
				   $image = $url.'/'.$imageDef;
				   if(str_replace(' ','',$row->Pic)){
						$image = $url.'/uplds1/'.$row->Pic;	
				   }
				   
				   $qryFields = "SELECT * FROM `tbl_gf_store_order_fields` WHERE OrderServiceId = '".$row->Id."' ORDER BY `Id` ASC";
					
					$rowFields = $objDBCD14->query($qryFields);
					$countFields = $objDBCD14->numRows($rowFields);
					$fields = '-';
					if($countFields > 0){
						$fields = '';
						while($rowField = $objDBCD14->fetchNextObject($rowFields)){
							$fields.= '<p style=" padding: 0px; margin: 2px; ">'.str_replace('_',' ',ucfirst($rowField->MetaKey)) . ': ' .$rowField->MetaValue. '</p>';
						}
					}
				   
			   $html .= '<tr>
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						<img src="'.$image.'" width="60px"></img>                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$row->ServiceTitle.'                                                            
					 </td>
					
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">
						'.$fields.'                                                            
					 </td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Price.'$</td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Qty.'</td>
					 
					 <td style="font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">'.$row->Qty*$row->Price.'$</td>
				  </tr>';
			   }
			   
			   $html .= '<tr>
					 <td colspan="6" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Sub Total: '.$subTotal.'$</td>
				  </tr>';
				  
			   $html .= '
				  <tr>
					 <td colspan="6" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Fee: '.$feesTotal.'$</td>
				  </tr>';
				  
			   $html .= '
				  <tr>
					 <td colspan="6" style="text-align:right; font-family:Arial,Helvetica,sans-serif;font-size:13px;padding:4px;border:1px solid #e5e5e5;border-width:0 1px 1px 1px">Total: '.$total.'$</td>
				  </tr>';
				  
				  
			   $html .= '</tbody>
			</table>';
			// Send Completed Email only if pre-codes set to AUTO
			
			}
	   }
	   else{
			$data['status'] = false;
			$data['html'] = '';
		}
	    
		
		
		if($html != ''){
			$data['status'] = true;
			$data['html'] = $html;
			$data['orderItemId'] = $orderItemId;
			$data['orderStatus'] = $btn;
		}
		else{
			$data['status'] = false;
			$data['html'] = '';
		}
		
		echo json_encode($data);
		exit;
		
   } 

?>