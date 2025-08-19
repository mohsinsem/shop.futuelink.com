<?
include 'header.php';
$txtlqry = $name = $email = $uName = $strWhere = $strWhere1 = $message = '';


//$qry = "SELECT  * FROM `verify-report` WHERE is_from_paymentmethod = 1 Order By id DESC";

$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
$dtTo = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';

if($dtFrom != '')
    $txtlqry .= "&txtFromDt=$dtFrom";
if($dtTo != '')
    $txtlqry .= "&txtToDt=$dtTo";

if($dtFrom != '' && $dtTo != ''){
    $strWhere .= " And DATE(HistoryDtTm) >= '" . $dtFrom . "' AND DATE(HistoryDtTm) <= '" . $dtTo . "'";
    $strWhere1 .= " And DATE(PaymentDtTm) >= '" . $dtFrom . "' AND DATE(PaymentDtTm) <= '" . $dtTo . "'";
}
else
{
    if($dtFrom != ''){
        $strWhere .= " AND DATE(HistoryDtTm) >= '" . $dtFrom . "'";
        $strWhere1 .= " AND DATE(PaymentDtTm) >= '" . $dtFrom . "'";
    }
        
    if($dtTo!= ''){
        $strWhere .= " AND DATE(HistoryDtTm) >= '" . $dtFrom . "'";
        $strWhere1 .= " AND DATE(PaymentDtTm) <= '" . $dtTo . "'";
    }
       
}

//$qry = "SELECT SUBSTRING(Description, LOCATE('#', Description) + 1) AS InvoiceNumber, COUNT(*) as 'NoOfCount', GROUP_CONCAT(HistoryDtTm) as 'AddingDates' FROM tbl_gf_customer_statement as cs WHERE Description LIKE '%Add Funds%' AND YEAR(HistoryDtTm) >= 2024 $strWhere GROUP BY InvoiceNumber HAVING COUNT(*) > 1 ORDER BY HistoryDtTm DESC";

// Type 1 means multiple statements, 2 means payment is paid but statment is not generated.
$qry = "SELECT SUBSTRING(Description, LOCATE('#', Description) + 1) AS InvoiceNumber, COUNT(*) AS NoOfCount, GROUP_CONCAT(HistoryDtTm) AS HistoryDtTm, MAX(HistoryDtTm) AS LastDate, 1 as 'Type', GROUP_CONCAT(Description) as StatementDesc FROM tbl_gf_customer_statement AS cs WHERE Description LIKE '%Add Funds%' AND YEAR(HistoryDtTm) >= 2024 $strWhere GROUP BY InvoiceNumber HAVING COUNT(*) > 1 
UNION ALL 
SELECT op.OrderPaymentId as InvoiceNumber, COUNT(op.OrderPaymentId) AS NoOfCount, PaymentDtTm AS HistoryDtTm, MAX(op.PaymentDtTm) AS LastDate, 2 as 'Type' , GROUP_CONCAT(Description) as StatementDesc FROM tbl_gf_order_payments AS op LEFT JOIN tbl_gf_customer_statement AS cs ON op.OrderPaymentId = SUBSTRING(cs.Description, LOCATE('#', cs.Description) + 1) WHERE op.PaymentStatus = 2  AND IsStore = 0 AND cs.Description IS NULL AND YEAR(op.PaymentDtTm) >= 2024  $strWhere1 GROUP BY op.OrderPaymentId ORDER BY LastDate DESC;";

$rsPayments = $objDBCD14->query($qry);
$count = $objDBCD14->numRows($rsPayments);
include 'bckdmenu.php'; ?>

<style>
	td img{
		width: 19px;
	}
</style>
			
			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
					<form action="#" class="horizontal-form" method="post"  id="frmSrch" name="frmSrch" enctype="multipart/form-data">
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i><? echo $BE_LBL_315; ?>
                                </div>
                                <div class="tools">
                                    <a href="javascript:;" id="collapseId" class="expand"></a>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="form-body">
                                    <div class="row">

                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_7; ?></label><br />
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtFromDt" value="<? echo($dtFrom);?>"  required="required" autocomplete="off"/>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_8; ?></label><br />
                                                <input class="form-control form-control-inline input-largest date-picker" type="text" name="txtToDt" value="<? echo($dtTo);?>" required="required"  autocomplete="off"/>
                                            </div>
                                        </div>
										

                                    </div>
                                </div>
                                <div class="form-actions right">
                                    <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green greenSubmit" name="submit">Submit</button>
                                </div>
                            </div>
                        </div>
    
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i>Invoices Report
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-advance table-hover">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Invoice #</th>
                                        <th>Transaction #</th>
                                        <th>Amount</th>
                                        <th>Payment Method</th>
                                        <th>Merchant</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Type</th>
                                        <th>Details</th>
                                        <th style="text-align:center"></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?
                                    if($count != 0)
                                    {
                                        $i = 0;
                                        while($row = $objDBCD14->fetchNextObject($rsPayments))
                                        {
                                                
                                            $invId = str_replace(')','',$row->InvoiceNumber);

                                            $rowSingle = $objDBCD14->queryUniqueObject("SELECT  UnlockInvoiceId, PayFromLink, IsStore, D.PaymentStatusId, OrderPaymentId , A.OrderNoCustom, A.PaymentMethod as 'PaymentMethodId', Amount, CONCAT(FirstName, ' ', LastName) AS Name, D.PaymentStatus, C.PaymentMethod, DATE(PaymentDtTm) AS PaymentDtTm,  AddInvoiceCount, Currency, IF(TransactionId IS NULL OR TransactionId = '', '-', TransactionId) AS TransactionId FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A LEFT JOIN tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId) WHERE A.PaymentStatus = D.PaymentStatusId AND OrderPAymentId = $invId");
                                            

                                            if($rowSingle->PaymentStatusId == '1') //Unpaid
												$badgeColor = 'warning';
											else if($rowSingle->PaymentStatusId == '2') //Paid
												$badgeColor = 'success';
											else if($rowSingle->PaymentStatusId == '3') //Cancel
												$badgeColor = 'danger';
											else if($rowSingle->PaymentStatusId == '4') //Refunded
												$badgeColor = 'info';
											else if($rowSingle->PaymentStatusId == '5') //Review
												$badgeColor = 'info';

                                            //$details = ' ---- ' . $row->NoOfCount . ' ---- ' . $row->Type;    

                                            $details = '';
                                            $statements = ''; 

                                            $classLbl = 'info';
                                            if($row->Type == 2 && $row->NoOfCount == 1){
                                                $details .= ' Statement is not generated'; 
                                                $classLbl = 'warning';
                                            }
                                            if($row->NoOfCount > 1 && ($row->Type == 1 || $row->Type == 2))  {
                                                $details .= ' Added Multiple times ' . $row->NoOfCount; 
                                                $classLbl = 'danger';
                                            } 
                                            
                                            $icon = '';
                                            if($rowSingle->UnlockInvoiceId > 0){	
												$icon = 'Other Webs';	
											}
											else if($rowSingle->PayFromLink == 1){	
												$icon = 'Link';	
											}
											else if($rowSingle->IsStore == 1){	
												$icon = 'Store';	
											}
											else{	
												$icon = 'Credits Purchase';	
											}


                                        ?>
                                            <tr>
                                                <td>
                                                    <? echo $i + 1; ?>
                                                </td>
                                                
                                                <td>
                                                <a style="text-decoration:underline;" href="einvoice.php?id=<?php echo $invId;?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>">
													
                                                    <? echo $invId; ?>
                                                </a>

                                                <? //echo ' <p style="margin-top: 3px;" class="text-danger"><b> No of times add: '.$row->NoOfCount.'</b></p>'
                                                    ?>
                                                </td>
                                                <td><? echo $rowSingle->TransactionId; ?></td>
                                                <td><? echo $rowSingle->Amount; ?> USD </td>
                                                <td><? 
                                                echo $rowSingle->PaymentMethod
                                                // $values = explode(",", $row->AddingDates);

                                                // $i = 1;
                                                // // Displaying the values
                                                // foreach ($values as $value) {
                                                //     echo  $i . '- ' . date('d M Y h:i A',strtotime($value)) . "<br>";  // This will display each value on a new line
                                                //     $i++;
                                                // }
                                                ?></td>

                                                <td>
                                                    <? 
                                                        echo '<b>' . $rowSingle->Name.'</b>'; 
                                                        
                                                    ?>
                                            
                                                </td>
                                                <td><? 
                                                
                                                $values      = explode(",", $row->HistoryDtTm);
                                                $statementsExp  = explode(",", $row->StatementDesc);

                                                $k = 1;
                                                // Displaying the values
                                                foreach ($values as $value) {
                                                    echo  date('d M Y h:i A',strtotime($value)) . "<br>";  // This will display each value on a new line
                                                    $k++;
                                                }

                                                foreach ($statementsExp as $value) {
                                                    $statements.= $value . "<br>";  // This will display each value on a new line
                                                    $k++;
                                                }
                                                
                                                
                                                //echo date('d M Y h:i A',strtotime($row->HistoryDtTm)); ?></td>
                                                <td>
                                                    <span class="label label-<? echo $badgeColor;?>"  style="display: block;">
                                                    <b> <? echo($rowSingle->PaymentStatus);?> </b>
                                                    </span>
                                               </td>

                                               <td> <span class="label label-info"  style="display: block;"> <b><? echo $icon; ?></b> </span> </td>

                                               <td style="width: 200px;">
                                                    <p class="label label-<? echo $classLbl; ?>" style="display: block;">
                                                       <b><? echo $details; ?></b>
                                                    </p>

                                                    <? echo $statements; ?>

                                               </td>

                                            </tr>
                                    	<?
                                            $i++;
                                        }
                                    }
                                    else
                                        echo "<tr><td colspan='7'>$BE_GNRL_9</td></tr>";
                                    ?>
                                    </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </form>
				</div>
			</div>
		</div>
	</div>
</div>


<!-- Modal Generate Link -->
<div class="modal fade" id="showModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
			<div id="linkHtml"></div>
			<div id="reviewTable" style="margin-top: 20px;"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<? 
include 'footer.php';
?>
<script type="text/javascript">
function validate()
{
	var totalPayments = <? echo $count; ?>;
	var strIds = '0';
	for(var i=0; i<totalPayments; i++)
	{
		if(document.getElementById('chkPayments'+i).checked)
		{
			arr = document.getElementById('chkPayments'+i).value.split('|');
			strIds += ',' + arr[0];
		}
	}
	if(strIds == '0')
	{
		alert('<? echo $BE_LBL_53; ?>');
		return false;
	}
	if(confirm('Are your sure you want to delete the payment(s)?'))
	{
		document.getElementById('cldFrm').value = '1';
		return true;
	}
	else
		return false;
}
function exportPayments()
{
	var totalPayments = <? echo $count; ?>;
	var strIds = '0';
	for(var i=0; i<totalPayments; i++)
	{
		if(document.getElementById('chkPayments'+i).checked)
		{
			arr = document.getElementById('chkPayments'+i).value.split('|');
			strIds += ',' + arr[0];
		}
	}
	window.location.href='exportrinvoices.php?ids='+strIds;
}

function exportPaymentEmails()
{
	var totalPayments = <? echo $count; ?>;
	var strIds = '0';
	for(var i=0; i<totalPayments; i++)
	{
		if(document.getElementById('chkPayments'+i).checked)
		{
			arr = document.getElementById('chkPayments'+i).value.split('|');
			strIds += ',' + arr[0];
		}
	}
	window.location.href='exportrinvoicesclientsemails.php?ids='+strIds;
}
<? if(isset($_POST['submit'])){ ?>
		setTimeout(function(){ $('#collapseId').trigger('click'); }, 500);
<?	} ?>

$(document).ready(function(){
   $('#pagingId').change(function(){
	   $('.greenSubmit').click();
    });
});

$(document).ready(function(){
	
	var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]/".$BACKEND_FOLDER; ?>";
	
	//alert(url);
	
    $(document).on('click','a.reviewLink',function (){
        var id = $(this).attr('data-id');
		var name = $(this).attr('data-name');
		var link = url+'review.php?invId='+id;
		
		$.ajax({
			url: url+"get_review.php",
			type: "post",
			data: {id:id},
			success: function (response) {
				$('#showModal').modal('show');
				$('.modal-title').html('Customer Review');
				$('#linkHtml').html('<h4>Link: <a href="'+link+'">'+link+' </a></h4>');
				$('#linkHtml').html('<input type="text" value="'+link+'" id="myInput" class="form-control"> <button onclick="myFunction()" class="btn btn-primary" style="margin-top: 11px;">Copy text</button>');
				
				$('#reviewTable').html(response);
			},
			error: function(jqXHR, textStatus, errorThrown) {
			   console.log(textStatus, errorThrown);
			}
		});
    });
	
    $(document).on('click','.reportTrans',function (){
        var id = $(this).attr('data-id');
		
		$.ajax({
			url: url+"include/ajax/modules/maxmind_report_transaction.php",
			type: "post",
			data: {id:id},
			success: function (response) {
				alert(response);
			},
			error: function(jqXHR, textStatus, errorThrown) {
			   console.log(textStatus, errorThrown);
			}
		});
    });
	
    $(document).on('click','.verifyPayment',function (){
        var id = $(this).attr('data-id');
		
		$.ajax({
			url: url+"include/ajax/modules/verify_skip_transaction.php",
			type: "post",
			data: {id:id},
			success: function (response) {
				alert(response);
			},
			error: function(jqXHR, textStatus, errorThrown) {
			   console.log(textStatus, errorThrown);
			}
		});
    });
});	
function myFunction() {
  /* Get the text field */
  var copyText = document.getElementById("myInput");

  /* Select the text field */
  copyText.select();
  copyText.setSelectionRange(0, 99999); /* For mobile devices */

  /* Copy the text inside the text field */
  document.execCommand("copy");

  /* Alert the copied text */
  alert("Copied the text: " + copyText.value);
}


$(document).ready(function(){
	
	var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]"; ?>";
	$(document).on('click','a.showPayTabCustomerLink',function (){
        var id = $(this).attr('data-id');
        var name = $(this).attr('data-name');
		var link = url+'/shop/pay_invoice?f='+id;
		
		$('#showModal').modal('show');
		$('.modal-title').html('Customer ' +name);
		$('#linkHtml').html('<h4>Link: <a href="'+link+'">'+link+' </a></h4>');
		$('#linkHtml').html('<input type="text" value="'+link+'" id="myInput" class="form-control"> <button onclick="myFunction2()" class="btn btn-primary" style="margin-top: 11px;">Copy text</button>');
				
		
    });
});	

function myFunction2() {
  /* Get the text field */
  var copyText = document.getElementById("myInput");

  /* Select the text field */
  copyText.select();
  copyText.setSelectionRange(0, 99999); /* For mobile devices */

  /* Copy the text inside the text field */
  document.execCommand("copy");

  /* Alert the copied text */
  alert("Copied the text: " + copyText.value);
}

$(function () {
  $('[data-toggle="tooltip"]').tooltip()
})
</script>
<? include 'jscomponents.php'; ?>