<?
$IMEI_ORDERS_COUNT_TODAY = array();
$yesterday = @date('Y-m-d H:i:s', @strtotime($currDt) - 1 * 3600);
$arrYesDt = explode(' ', $yesterday);
$yesDtOnly = $arrYesDt[0];

$arrCurrDt = explode(' ', $currDt);
$currDtOnly = $arrCurrDt[0];
$arrCurrMY = explode('-', $currDtOnly);
$thisMonth = $arrCurrMY[0].'-'.$arrCurrMY[1].'-01';
$thisYear = $arrCurrMY[0].'-01-01';
$colSize = 2;
$IMEI_ORDERS_COUNT_TODAY = array();
$FILE_ORDERS_COUNT_TODAY = array();
$FILE_ORDERS_2_B_VERIFIED = 0;
$SRVR_ORDERS_COUNT_TODAY = array();
$TOTAL_IMEI_ORDERS_P_IP = 0;
$TOTAL_FILE_ORDERS_P_IP = 0;
$TOTAL_SRVR_ORDERS_P_IP = 0;
if($colSize == '2')
	$colSize = 4;
if($colSize == '4')
	$colSize = 8;




$qry = "	SELECT A.UnlockUserName, A.UnlockUserEmail, A.PaymentMethod as 'PaymentMethodId',  A.ShippingIp, A.ShippingFName, A.ShippingEmail, A.ShippingState,  A.ShippingCity,  A.ShippingZip,  A.ShippingCountry, OrderPaymentId, Amount, Email, OrderPrice, CONCAT(FirstName, ' ', LastName) AS Name, D.PaymentStatus, C.PaymentMethod, DATE(PaymentDtTm) AS PaymentDtTm, 
			Currency, IF(TransactionId IS NULL OR TransactionId = '', '-', TransactionId) AS TransactionId, A.ShippingAmount, A.Fee, D.PaymentStatusId, ShippingAddress, 
			IF(PayerEmail IS NULL OR PayerEmail = '', '-', PayerEmail) AS PayerEmail FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A LEFT JOIN 
			tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId) WHERE A.PaymentStatus = 2 AND A.PaymentStatus = D.PaymentStatusId ORDER BY OrderPaymentId DESC LIMIT 15";
$_SESSION['qryPayments'] = $qry;
$rsPayments = $objDBCD14->query($qry);
$count = $objDBCD14->numRows($rsPayments);


$qryOrd = "SELECT ss.Price, ss.DeliveryTime, oi.Id as OrderItemId, so.RequestedAt, ct.UserName as Email, CONCAT(op.`FirstName`, ' ', op.`LastName`) as CustName , so.OrderStatusId, so.Id as OrderId , sss.ServiceStatus , oi.* ,ss.ServiceTitle, ss.Pic FROM tbl_gf_store_order_items oi 
LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id 
LEFT JOIN tbl_gf_store_orders so on so.Id = oi.OrderId 
LEFT JOIN tbl_gf_customers c on c.CustomerId = so.CustomerId 
LEFT JOIN tbl_gf_order_payments op on op.OrderPaymentId = so.InvoiceId 
LEFT JOIN tbl_gf_store_services_status sss on oi.Status = sss.Id
LEFT JOIN tbl_gf_customers ct on so.CustomerId = ct.CustomerId  
ORDER BY so.Id DESC LIMIT 15";

$rsDataStoreOrders = $objDBCD14->query($qryOrd);
$countStoreOrders = $objDBCD14->numRows($rsDataStoreOrders);

?>
<div class="portlet">
    <div class="row ">
    	<div class="col-md-9 col-sm-9" style="margin-top: 30px;">
            <ul class="nav nav-tabs">
                <li class="nav-item active">
                    <a href="#tab_transactions" data-toggle="tab" class="nav-link show active">Transactions/Invoices</a>
                </li>
                <li class="nav-item">
                    <a href="#tab_storeorders" data-toggle="tab" class="nav-link">Orders</a>
                </li>
            </ul>

            <div class="tab-content" style=" padding: 20px 2px; ">
                <div class="tab-pane active" id="tab_transactions">
                                
                    <h4 align="left"><strong>Last 15 Paid <? echo $BE_LBL_315; ?></strong></h4>
                    <div class="portlet-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-advance table-hover"   style="width: 100%;">
                            <thead>
                            <tr>
                                <th><? echo $BE_LBL_101; ?></th>
                                <th><? echo $BE_PM_9; ?></th>
                                <th><? echo 'Amount'; ?></th>
                                <th><? echo $BE_LBL_100; ?></th>
                            </tr>
                            </thead>
                            <tbody>
                            <?
                            if($count != 0)
                            {
                                $i = 0;
                                while($row = $objDBCD14->fetchNextObject($rsPayments))
                                {
                                    $dtTm = explode(" ", $row->PaymentDtTm);
                                    if($row->PaymentStatusId == '1') //Unpaid
                                        $badgeColor = 'warning';
                                    else if($row->PaymentStatusId == '2') //Paid
                                        $badgeColor = 'success';
                                    else if($row->PaymentStatusId == '3') //Cancel
                                        $badgeColor = 'danger';
                                    else if($row->PaymentStatusId == '4') //Refunded
                                        $badgeColor = 'info';
                                    else if($row->PaymentStatusId == '5') //Review
                                        $badgeColor = 'info';
                                ?>
                                    <tr>
                                        <td class=""><div class="success"></div><a style="text-decoration:underline;" href="einvoice.php?id=<?php echo $row->OrderPaymentId;?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>"><? echo($row->OrderPaymentId);?></a></td>
                                        
                                        <td><? echo stripslashes($row->Name);?></td>
                                        <td><? echo $row->Currency.' '.roundMe($row->OrderPrice);?></td>
                                        <td><? echo($row->PaymentMethod == '' ? '-' : $row->PaymentMethod);?></td>
                                        
                                    </tr>
                                    <tr>
                                        <td colspan="2"><? echo $BE_PM_12; ?>: <? echo($row->TransactionId);?></td>
                                        <td><? echo $BE_PM_13; ?>: <? echo convertDate($row->PaymentDtTm);?></td>
                                        <td></td>
                                    </tr>
                            <?
                                    $i++;
                                }
                            }
                            else
                                echo "<tr><td colspan='10'>$BE_GNRL_9</td></tr>";
                            ?>
                            </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                
                <div class="tab-pane" id="tab_storeorders">
                                      
                    <h4 align="left"><strong>Last 15 Store Orders <? echo $BE_LBL_315; ?></strong></h4>
                    <div class="portlet-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-advance table-hover"   style="width: 100%;">
                            <thead>
                            <tr>
                                    <th nowrap="nowrap">Sr. #</th>
                                    <th nowrap="nowrap">Order#</th>
                                    <th nowrap="nowrap">Service</th>
                                    <th>Email</th>
                                    <th>Date</th>
                            </tr>
                            </thead>
                            <tbody id="orders">
                                           
                                    <?
                                        $i = 1;
                                        $j = 0;
                                        while($row = $objDBCD14->fetchNextObject($rsDataStoreOrders))
                                        {
                                            $imgIcon = '';	
                                            if($row->OrderStatusId == '1') //Received
                                                $imgIcon = '<img style=""  data-toggle="tooltip"  title="Received" src="'.getDomainName().'/template1/img/icons/or_received.png"></img>';
                                            else if($row->OrderStatusId == '2') //Completed
                                                $imgIcon = '<img style=""  data-toggle="tooltip"  title="Completed" src="'.getDomainName().'/template1/img/icons/or_completed.png"></img>';
                                            else if($row->OrderStatusId == '3') //Cancel
                                                $imgIcon = '<img style=""  data-toggle="tooltip"  title="Cancel" src="'.getDomainName().'/template1/img/icons/or_rejected.png"></img>';
                                            else if($row->OrderStatusId == '4') //In Process
                                                $imgIcon = '<img style=""  data-toggle="tooltip"  title="In Process" src="'.getDomainName().'/template1/img/icons/or_inprocess.png"></img>';
                                            else if($row->OrderStatusId == '5') //Pending
                                                $imgIcon = '<img style=""  data-toggle="tooltip"  title="Pending" src="'.getDomainName().'/template1/img/icons/or_pending.png"></img>';
                                            
                                            
                                        ?>
                                        
                                    <tr class="btn-reveal-trigger <? echo ($row->IsDisabled == 1 ? 'disableRow' : ''); ?>" id="rowId_<? echo $row->OrderItemId; ?>">
                                    
                                        <td class="py-2 firstTd">
                                            <? echo $i; ?>
                                        </td>
                                        
                                        <td class="">
                                            <span data-toggle="tooltip" title="Order Details" class="label showStoreOrderDetailsMerchantPanel" style=" background: #7e7e7e33; color: #000; " data-id="<? echo $row->OrderId; ?>">#<? echo $row->OrderId; ?></span>
                                        </td>
                                        
                                        <td class="">
                                            
                                            
                                            <span>
                                            <? echo $row->ServiceTitle; ?> 
                                            </span>
                                            
                                            <span>
                                            <? echo $row->DeliveryTime; ?>
                                            </span>
                                            
                                            
                                            <span class="" >
                                                <strong class="text text-primary"><? echo $row->Price*$row->Qty; ?> USD</strong>
                                            </span>
                                            
                                        </td>
                                        
                                        <td style=" width: 100px; ">
                                            <span>
                                            <? 
                                                echo $row->CustName . '<br/>';
                                                echo $row->Email;
                                            ?>
                                            </span>
                                        </td>
                                        <td style=" width: 150px; ">
                                            <? 
                                            echo 'Ordered: <br/>' . '<font style="color:#938c8c;">' .$row->RequestedAt . '</font> <br/>'; 
                                            echo 'Replied: <br/>' . '<font style="color:#938c8c;"></font>'; 
                                        
                                        ?>
                                        </td> 
                                        
                                    </tr>
                                    
                                    <?
                                    $i++;
                                    $j++;
                                        }
                                    ?>
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>   

                </div>

            </div>	
        </div>	
        <div class="col-md-3 col-sm-3" style="margin-top: 30px; padding-left: 30px;" >
    	    
        <h4 align="left"><strong>Actions To Do</strong></h4>
        <div class="portlet-body" style="margin-top: 18px;">
        	<table class="table" width="100%">
            	<tbody>
                <tr>
                    <td width="20%">
                        <a href="customermoneyoutstatement.php?frmId=362&fTypeId=15&txtFromDt=<? echo date('Y-m-d'); ?>">
                            <span class="pull-left" style="font-size:16px; color:#3D3D3D;">
                                <b><? echo $rsP2PToday; ?></b>
                            </span>
                        </a>
                    </td>
                    <td width="80%">P2P Transfer </td>
                </tr>
                <tr>
                    <td width="20%">
                        <a href="customerpayoutstatement.php?frmId=367&fTypeId=15&txtFromDt=<? echo date('Y-m-d'); ?>">
                            <span class="pull-left" style="font-size:16px; color:#3D3D3D;">
                                <b><? echo $moneyOut; ?></b>
                            </span>
                        </a>
                    </td>
                    <td width="80%">Withdrawals Reports</td>
                </tr>
                <tr>
                    <td width="20%">
                        <a href="customers_withdraws.php?frmId=355&fTypeId=7&pStatusId=5">
                            <span class="pull-left" style="font-size:16px; color:#3D3D3D;">
                                <b><? echo $rsWithDraws; ?></b>
                            </span>
                        </a>
                    </td>
                    <td width="80%">Payout</td>
                </tr>
                <tr>
                    <td width="20%">
                        <a href="einvoices.php?frmId=274&fTypeId=7&reviewInvoices=4">
                            <span class="pull-left" style="font-size:16px; color:#3D3D3D;">
                                <b><? echo $rsInvoicesSkipCount; ?></b>
                            </span>
                        </a>
                    </td>
                    <td width="80%">Skip Invoices</td>
                </tr>
    			<tr>
                    <td width="20%">
                        <a href="einvoices.php?frmId=274&fTypeId=7&pStatusId=5">
                            <span class="pull-left" style="font-size:16px; color:#3D3D3D;">
                                <b><? echo $rsInvoicesReviewCount; ?></b>
                            </span>
                        </a>
                    </td>
                    <td width="80%">Review Invoices</td>
                </tr>
    			
                <tr>
                    <td colspan="2" style="color:#3D3D3D;"><strong>UnPaid Invoices By Clients</strong></td>
                </tr>
    			
                <tr>
                    <td>
                        <a href="einvoices.php?frmId=274&fTypeId=7&pStatusId=1&reviewInvoices=6">
                            <span class="pull-left" style="font-size:16px; color:#3D3D3D;">
                                <strong><? echo $PENDING_INV; ?></strong>
                            </span>
                        </a>
                    </td>
                    <td><? echo number_format($rowTotalSumUnPaidClientSum,2); ?> USD</td>
                </tr>
    			
                <tr>
                    <td colspan="2" style="color:#3D3D3D;"><strong>UnPaid Invoices By Admin</strong></td>
                </tr>
                <tr>
                    <td>
                        <a href="einvoices.php?frmId=274&fTypeId=7&pStatusId=1&reviewInvoices=2">
                            <span class="pull-left" style="font-size:16px; color:#3D3D3D;">
                                <strong><? echo $PENDING_INV_ADMIN; ?></strong>
                            </span>
                        </a>
                    </td>
                    <td><? echo number_format($rowTotalSumUnPaidAdminSum,2); ?> USD</td>
                </tr>
                
    			<tr>
                    <td width="20%">
                        <a href="tickets.php?frmId=52&fTypeId=12&sId=1">
                            <span class="pull-left" style="font-size:16px; color:#3D3D3D;">
                                <b><? echo $rsTcktsOpen; ?></b>
                            </span>
                        </a>
                    </td>
                    <td width="80%">New Tickets</td>
                </tr>
    			
            	</tbody>
            </table>
        </div>
        </div>
    </div>
</div>

<div class="clearfix"></div>