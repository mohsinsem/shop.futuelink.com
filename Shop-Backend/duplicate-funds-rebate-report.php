<?php
include 'header.php';
$userId = isset($_REQUEST['userId']) ? check_input($_REQUEST['userId'], $objDBCD14->dbh) : 0;
$strWhere = $dtFrom = $dtTo = $type = $email = '';
$txtlqry = "&userId=".$userId;

$type = 1;

$strWhere .= " WHERE HistoryId > 0 ";
$txtlqry .= "&type=1";

$email = isset($_REQUEST['txtEmail']) ? check_input($_REQUEST['txtEmail'], $objDBCD14->dbh) : '';

$strWhereOrders = $strWhereOpeningBalance = $strWhereClosingBalance = '';
if($_REQUEST['txtEmail'] != '')
{
	$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
	$dtTo = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
	
	if($dtFrom != '')
	{
		$strWhereOpeningBalance .= " AND DATE(RequestedAt) >= '$dtFrom'";
		$strWhereOrders .= " AND DATE(RequestedAt) >= '$dtFrom'";
		$strWhere .= " AND DATE(HistoryDtTm) >= '$dtFrom'";
		$txtlqry .= "&txtFromDt=$dtFrom";
	}
	if($dtTo!= '')
	{
		$strWhereOrders .= " AND DATE(RequestedAt) <= '$dtTo'";
		$strWhereClosingBalance .= " AND DATE(RequestedAt) <= '$dtTo'";
		$strWhere .= " AND DATE(HistoryDtTm) <= '$dtTo'";
		$txtlqry .= "&txtToDt=$dtTo";
	}
}


$qry = "SELECT 
    REPLACE(
        SUBSTRING_INDEX(SUBSTRING_INDEX(s.Description, '#', -1), ')', 1),
        ')', ''
    ) AS InvoiceId,
    s.Description,
    COUNT(*) AS totalInvoices,
    s.Credits,
    s.Comments,
    op.OrderPaymentId,
    op.Email,
    op.PaymentStatus,
    op.PaymentDtTm,
    op.CustomerId
    FROM tbl_gf_customer_statement s
    JOIN tbl_gf_order_payments op 
    ON op.OrderPaymentId = REPLACE(
        SUBSTRING_INDEX(SUBSTRING_INDEX(s.Description, '#', -1), ')', 1),
        ')', ''
    )
WHERE s.Description LIKE '%Add Funds%'
GROUP BY s.Description
HAVING COUNT(*) > 1 Order By op.PaymentStatus,op.OrderPaymentId DESC";

$records = $objDBCD14->query($qry);

include 'bckdmenu.php';
?>

<style>
    td .badge {
        font-size: 13px !important;
        height: 22px;
        padding: 5px 10px 5px 11px;
    }
    table td{
        width: 8%;
    }
</style>

<div class="row">
    <div class="col-md-10">
        <h3 class="page-title">Duplicate Funds</h3>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="portlet box blue">
            <div class="portlet-title">
                <div class="caption">
                    <i class="fa fa-reorder"></i>Duplicate Balance
                </div>
            </div>
            <div class="portlet-body">
                
                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-advance table-hover">
                    <thead>
                    <tr>
                        <th>UserName</th>
                        <th>Description</th>
                        <th>Total Invoices</th>
                        <th>Credits</th>
                        <th>Comments</th>
                        <th style="width: 100px;">Date</th>
                        <th>Status</th>
                        <th width="160">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                        <? 
                        while($row = $objDBCD14->fetchNextObject($records))
                        { 
                            $details = $status = '';

                            if($row->PaymentStatus == 1){
                                $status = '<span class="badge badge-warning"> Unpaid </span>';
                            }

                            else if($row->PaymentStatus == 2){
                                $status = '<span class="badge badge-success"> Paid </span>';
                            }

                            else if($row->PaymentStatus == 3){
                                $status = '<span class="badge badge-danger"> Cancel </span>';
                            }

                            // $checkRebate = $objDBCD14->queryUniqueObject("SELECT * from tbl_gf_customer_statement WHERE Comments LIKE '%Cancel and payment is deducted from your balance%' AND Comments LIKE '%$row->InvoiceId%' AND CustomerId = '$row->CustomerId'");

                            // $details = '<span class="text text-danger"> <b> Not rebated </b></span>';
                            // if($checkRebate->HistoryId){
                            //     $details = '<span class="text text-success"> <b> Fine </b></span>';
                            // }

                        ?>
                            <tr>
                                <td><?php echo $row->Email; ?></td>
                                <td><?php echo $row->Description; ?></td>
                                <td><?php echo $row->totalInvoices; ?></td>
                                <td><?php echo $row->Credits; ?></td>
                                <td><?php echo $row->Comments; ?> </td>
                                <td><?php echo date('d M Y', strtotime($row->PaymentDtTm)); ?> </td>
                                <td><?php echo $status; ?> </td>
                                <td>
                                    <?php echo $details; ?> 

                                    <a style="margin-left: 10px;" target="_blank" href="einvoice.php?id=<?php echo $row->InvoiceId;?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" ><i class="fa fa-eye"></i> </a>
                                </td>

                           <tr>
                        <? } ?>
                    </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<? include 'jscomponents.php'; ?>
