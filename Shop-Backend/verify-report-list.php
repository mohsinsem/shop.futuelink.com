<?

include 'header.php';
$txtlqry = $name = $email = $uName = $strWhere = $strWhere1 = $message = '';


require('include/php/filemanager.php');
$filemanager = new FileManager();

$id	= $_REQUEST['id'];

$qry2 = "SELECT  repo.* FROM `verify-report` as repo 
WHERE id = '$id' AND is_from_paymentmethod = 0 Order By id DESC";
$rsReport = $objDBCD14->queryUniqueObject($qry2);

// Query taking alot of time
// $qry = "SELECT  repo.* , op.OrderPaymentId, op.Amount, st.PaymentStatus as 'PaymentStatusText' FROM `verify-report-invoices` as repo 
// LEFT JOIN `tbl_gf_order_payments` as op ON (repo.csv_order_id = op.OrderPaymentId || repo.csv_order_id = op.OrderNoCustom) 
// LEFT JOIN `tbl_gf_ecommerce_pstatus` as st ON op.PaymentStatus = st.PaymentStatusId 
// WHERE report_id = '$id' Order By id DESC";

$qry = "SELECT repo.* , op.OrderPaymentId, op.Amount, st.PaymentStatus as 'PaymentStatusText' FROM `verify-report-invoices` as repo LEFT JOIN `tbl_gf_order_payments` as op ON (repo.csv_order_id = op.OrderNoCustom) LEFT JOIN `tbl_gf_order_payments` as op2 ON (repo.csv_order_id = op2.OrderNoCustom) LEFT JOIN `tbl_gf_ecommerce_pstatus` as st ON op.PaymentStatus = st.PaymentStatusId WHERE report_id = '$id' ORDER BY repo.id DESC";

$rsPayments = $objDBCD14->query($qry);
$count = $objDBCD14->numRows($rsPayments);


$dtFrom		= $rsReport->from_date;
$dtTo		= $rsReport->end_date;

if($dtFrom != '')
	$strWhere .= " AND DATE(PaymentDtTm) >= '" . $dtFrom . "'";
if($dtTo!= '')
	$strWhere .= " AND DATE(PaymentDtTm) <= '" . $dtTo . "'";

$rs = $objDBCD14->queryUniqueObject("SELECT SUM(op.Amount) as 'totalAmountPaid' FROM `verify-report-invoices` as repo LEFT JOIN `tbl_gf_order_payments` as op ON (repo.csv_order_id = op.OrderNoCustom) LEFT JOIN `tbl_gf_order_payments` as op2 ON (repo.csv_order_id = op2.OrderNoCustom) LEFT JOIN `tbl_gf_ecommerce_pstatus` as st ON op.PaymentStatus = st.PaymentStatusId WHERE report_id = '$id' AND op.PaymentMethod = '28' ORDER BY repo.id DESC");

include 'bckdmenu.php'; ?>

<style>
	td img{
		width: 19px;
	}
	/* tr.bg-success td{
		background: #3cc0513b !important;
	} */
	
	tr.bg-info td {
		background: #00bcd46b !important;
	}
	
	tr.bg-warning td {
		background: #d4cb0061 !important;
	}
	
	tr.bg-danger td {
		background: #e91e6370 !important;
	}
	.label {
		font-size: 13px;
		font-weight: 600;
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
                                    <i class="fa fa-reorder"></i><b> Dates <?php echo date('d M Y',strtotime($rsReport->from_date)) . ' - ' .  date('d M Y',strtotime($rsReport->end_date)) . ' &nbsp &nbsp &nbsp &nbsp Total Invoices: ' . $count; ?> </b>

									<b><?php echo '&nbsp &nbsp  &nbsp &nbsp &nbsp Paid Amount: ' . number_format($rs->totalAmountPaid,2); ?> USD </b>
									<b><?php echo '&nbsp &nbsp &nbsp &nbsp &nbsp File Total Amount: <span id="fileAmount"> </span>'; ?> USD </b>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-advance table-hover">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Order ID</th>
                                        <th>CSV Details</th>
                                        <th>Our System Details</th>
                                        <th>Payment Method</th>
                                        <!-- <th>Rakbank Status</th>
                                        <th>System Status</th> -->
                                        <th>Final Status</th>
                                        <th>Message</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?
                                    if($count != 0)
                                    {
										$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
	
										$totalAmount = 0;
                                        $i = 1;
                                        while($row = $objDBCD14->fetchNextObject($rsPayments))
                                        {
											
											$icon = '';
											$badgeColor = 'danger';	
											$statusText =	'Failed';
											$bgColor 	=	'bg-warning';

											// check Invoice Type 
											if($row->statusInv == 1){	

												$badgeColor = 'success';
												$statusText =	'All Okay';
												$bgColor 	=	'bg-success';
											}
											else if($row->in_process == 2){	
												$statusText ='Amount Mismatch';
												$badgeColor = 'danger';	

												$bgColor 	=	'bg-danger';
											}
											
											else if($row->in_process == 3){	
												$statusText ='Invoice Not found';
												$badgeColor = 'warning';	

												$bgColor 	=	'bg-danger';
											}	
											
											else if($row->in_process == 4){	
												$statusText ='Different Statuses';
												$badgeColor = 'danger';	

												$bgColor 	=	'bg-danger';
											}	
											else if($row->in_process == 5){	
												$statusText ='Not Fouund, Other webs';
												$badgeColor = 'info';	

												$bgColor 	=	'bg-info';
											}	

											if(($row->csv_order_status == 'Failed' && $row->PaymentStatusText == 'Unpaid') || ($row->csv_order_status == 'Authentication Unsuccessful' && $row->PaymentStatusText == 'Unpaid')  || ($row->csv_order_status == 'Authentication Initiated' && $row->PaymentStatusText == 'Unpaid')){
												$badgeColor =   'warning';
												$statusText =	'Unpaid';
												$bgColor 	=	'';
											}

                                        ?>
                                            <tr class="<? echo $bgColor; ?>">
                                                <td><? echo $i; ?></td>
                                                <td><? echo $row->csv_order_id .'</br> Invoice#: ' . $row->OrderPaymentId; ?></td>
                                                <td>
													<? 
														$csv_details	= '';
														$csv_details.= 'Amount AED: '. $row->csv_amount.'</br>';
														$csv_details.= 'Status: '. $row->csv_order_status.'</br>';
														if($row->system_date)
															$csv_details.= 'System Date: '. date('d M Y h:i A', strtotime($row->system_date)).'</br>';
														$csv_details.= 'Rak Date: '. date('d M Y h:i A', strtotime($row->csv_order_date)).'</br>';

														echo $csv_details ?>
												</td>
                                                <td><? 

													if($row->PaymentStatusText == ''){
														$row->PaymentStatusText	= 'Not Found';
													}

													$details	= '';
													$details	.= ' Amount AED: ' . roundMe_2Digits($row->Amount * $rwCurr->ConversionRate).'</br>';
													$details	.= ' Status: ' . $row->PaymentStatusText;
													echo $details; ?>
												</td>
                                                <td><? echo 'Rakbank'; ?></td>
												<!-- <td>
                                                    <span class="label label-<? echo $badgeColor;?>">
                                                        <? 
															echo $row->csv_order_status;
														?>
                                                    </span>
												</td>
												<td>
                                                    <span class="label label-<? echo $badgeColor;?>">
                                                        <? 
															echo $row->PaymentStatusText;
														?>
                                                    </span>
												</td> -->
												<td>
                                                    <span class="label label-<? echo $badgeColor;?>">
                                                        <? 
															echo $statusText;
														?>
                                                    </span>
												</td>
												<td width="350px"><b><? echo $row->finalMessage; ?></b></td>
                                            </tr>
                                    	<?

										if($bgColor == 'bg-success'){
											$totalAmount+=$row->Amount;	
										}			
												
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

$('#fileAmount').html('<? echo $totalAmount; ?>');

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