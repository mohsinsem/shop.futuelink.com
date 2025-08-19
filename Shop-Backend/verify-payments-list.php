<?
include 'header.php';
$txtlqry = $name = $email = $uName = $strWhere = $strWhere1 = $message = '';


require('include/php/filemanager.php');
$filemanager = new FileManager();

$id	= $_REQUEST['id'];
$qry = "SELECT  repo.* FROM `verify-report` as repo 
WHERE id = '$id' AND is_from_paymentmethod = 1 Order By id DESC";

$rsReport = $objDBCD14->queryUniqueObject($qry);

$dtFrom		= $rsReport->from_date;
$dtTo		= $rsReport->end_date;
$custId		= $rsReport->custId;

$details = '';

if($dtFrom != '')
	$strWhere .= " AND DATE(PaymentDtTm) >= '" . $dtFrom . "'";
if($dtTo!= '')
	$strWhere .= " AND DATE(PaymentDtTm) <= '" . $dtTo . "'";


if($custId > 0){
	$strWhere .= " AND CustomerId = $custId";
	
	$customerDetails = $objDBCD14->queryUniqueObject("SELECT CustomerId AS Id, CONCAT(FirstName, ' ', LastName) AS Name FROM tbl_gf_customers WHERE CustomerId = " .$custId);

	$details = $customerDetails->Name;
}
		



$rs = $objDBCD14->queryUniqueObject("SELECT COUNT(A.OrderPaymentId) as 'totalInvoices', SUM(OrderPrice) as 'totalAmountPaid' FROM tbl_gf_order_payments A WHERE PaymentStatus = 2 AND A.PaymentMethod = '28' $strWhere");

$qry1 = "SELECT  DATE(PaymentDtTm) AS PaymentDtTm , repo.status_id, repo.JsonData, op.Amount,OrderPaymentId, op.OrderNoCustom, st.PaymentStatus as 'PaymentStatusText', IF(PayerEmail IS NULL OR PayerEmail = '', '-', PayerEmail) AS PayerEmail FROM `verify-report-payment-method` as repo 
LEFT JOIN `tbl_gf_order_payments` as op ON repo.invId = op.OrderPaymentId 
LEFT JOIN `tbl_gf_ecommerce_pstatus` as st ON op.PaymentStatus = st.PaymentStatusId 
WHERE report_id = '$id' Group By OrderPaymentId Order By id DESC";

$rsPayments = $objDBCD14->query($qry1);
$count = $objDBCD14->numRows($rsPayments);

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
                                    <i class="fa fa-reorder"></i><b> <? echo $details;?> Dates <?php echo date('d M Y',strtotime($rsReport->from_date)) . ' - ' .  date('d M Y',strtotime($rsReport->end_date)) . ' &nbsp &nbsp &nbsp &nbsp Total Invoices: ' . $rs->totalInvoices; ?> </b>
									
									<b><?php echo '&nbsp &nbsp &nbsp Paid Amount: ' . number_format($rs->totalAmountPaid,2); ?> USD </b>

                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-advance table-hover">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Invoice ID</th>
                                        <th>Email Address</th>
                                        <th>Payment Method</th>
                                        <th>Amount</th>
                                        <th>Rak Amount</th>
                                        <th>Dates</th>
                                        <th>Status</th>
                                        <th>Final Message</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?
                                    if($count != 0)
                                    {
										$rwCurr = $objDBCD14->queryUniqueObject("SELECT ConversionRate FROM tbl_gf_currency WHERE Currency = 'AED'");
	
                                        $i = 1;
                                        while($row = $objDBCD14->fetchNextObject($rsPayments))
                                        {
											
											$icon = '';
											$badgeColor = 'danger';	
											$statusText =	'Failed';
											$bgColor 	=	'bg-warning';

											$finalMessage = 'Payment is verified and all okay.';
											// check Invoice Type 
											if($row->status_id == 1){	

												$badgeColor = 'success';
												$statusText =	'All Okay';
												$bgColor 	=	'bg-success';
											}
											else if($row->status_id == 2){	
												$statusText = 'Not fine';
												$badgeColor = 'danger';	

												$bgColor 	=	'bg-danger';
												$finalMessage = 'Invoice# '.$row->OrderPaymentId .' is PAID in our system and in Rakbank pay this invoice is not paid. verify it manually.';
											}
											

											$json = json_decode($row->JsonData);
											
											$aedAmount	=	$usdAmount = 0;
											if(isset($json->amount)){

												$aedAmount = $json->amount;
												$usdAmount = roundMe_2Digits($aedAmount / $rwCurr->ConversionRate);

												$difference = abs($row->Amount - $usdAmount);

												if($difference > 2){
													$statusText = 'Not fine';
													$badgeColor = 'danger';	

													$bgColor 	=	'bg-danger';
													$finalMessage = 'Invoice# '.$row->OrderPaymentId .' Amount mismatch.';
												}
												
											}

											$rakDate = '';
											if(isset($json->creationTime)){
												$rakDate = $json->creationTime;
											}

											
											// if(date('dmY',strtotime($rakDate)) != date('dmY',strtotime($row->PaymentDtTm))){	
											// 	$statusText = 'Not fine';
											// 	$badgeColor = 'danger';	

											// 	$bgColor 	=	'bg-danger';
											// 	$finalMessage = 'Invoice# '.$row->OrderPaymentId .' Dates not match.';
											// }
											
											$time1 = strtotime($rakDate);
											$time2 = strtotime($row->PaymentDtTm);
											
											// Calculate the difference in seconds
											$diffInSeconds = abs($time2 - $time1);
											
											// Convert seconds to days
											$dayDifference = $diffInSeconds / (60 * 60 * 24);


											if ($dayDifference > 1) { // You can change 0 to any number of days you want to compare
												$statusText = 'Not fine';
												$badgeColor = 'danger';
												$bgColor = 'bg-danger';
												$finalMessage = 'Invoice# ' . $row->OrderPaymentId . ' Dates not match. Difference in days: ' . $dayDifference;
											}


                                        ?>
                                            <tr class="<? echo $bgColor; ?>">
												<td><? echo $i; 
												
												// echo "<br>";
												// echo date('dmY',strtotime($rakDate));
												// echo "<br>";
												// echo date('dmY',strtotime($row->PaymentDtTm));
												?></td>

												<td><? echo $row->OrderNoCustom .'</br> Invoice#: ' . $row->OrderPaymentId; ?></td>

                                                <td><? echo $row->PayerEmail; ?></td>
                                                <td><? echo 'Rakbank'; ?></td>
												<td>
													
													<? echo '<b>' . $row->Amount; ?> USD</b> 
											
												</td>
												<td>
													
													<? echo '<b>' . $usdAmount; ?> USD</b> <br/>
													<? echo '<b>' . $aedAmount; ?> AED</b>
											
												</td>

												<td>
													<? 
														$csv_details	= '';
														if($row->PaymentDtTm)
															$csv_details.= 'System Date: '. date('d M Y h:i A', strtotime($row->PaymentDtTm)).'</br>';
														$csv_details.= 'Rak Date: '. date('d M Y h:i A', strtotime($rakDate)).'</br>';

														//$csv_details.=  ' Days: ' . $dayDifference;
														echo $csv_details ?>
												</td>

												<td>
                                                    <span class="label label-<? echo $badgeColor;?>">
                                                        <? 
															echo $statusText;
														?>
                                                    </span>
												</td>
												<td width="250px"><b><? echo $finalMessage; ?></b></td>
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