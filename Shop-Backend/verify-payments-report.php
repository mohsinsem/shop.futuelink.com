<?
include 'header.php';
$txtlqry = $name = $email = $uName = $strWhere = $strWhere1 = $message = '';


require('include/php/filemanager.php');
$filemanager = new FileManager();

if(isset($_FILES)){

	$fileExt = $filemanager->getFileExtension("txtFile");

	// echo "<pre>";
	// print_r($_FILES);
	// print_r($_REQUEST);
	// exit;

	if(isset($_POST['pMethodId']))
	{
		$from_date	= $_POST['txtFromDt'];
		$end_date	= $_POST['txtToDt'];
		$ptype		= $_POST['pMethodId'];
		$customerId		= isset($_POST['customerId']) ? $_POST['customerId'] : 0;

		$objDBCD14->execute("INSERT INTO `verify-report` (from_date, end_date,ptype,is_from_paymentmethod,custId) 
		VALUES ('$from_date', '$end_date', '$ptype',1,$customerId)");
		$message = 'Report has been scheduled, it will take some time to process, please check after 1-2 hours.';
			
	}

}

//$qry = "SELECT  * FROM `verify-report` WHERE is_from_paymentmethod = 1 Order By id DESC";

$qry = "SELECT  vr.* , c.FirstName , c.LastName, c.UserName FROM `verify-report` as vr LEFT JOIN tbl_gf_customers as c on vr.custId = c.CustomerId WHERE is_from_paymentmethod = 1 Order By id DESC";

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
                                                <label class="control-label"><? echo $BE_PM_5; ?></label>
                                                <select name="pMethodId" class="form-control select2me" data-placeholder="<? echo $BE_LBL_256; ?>" required="required">
                                                    <option value="0"><? echo $BE_LBL_256; ?></option>
                                                    <? FillCombo($pMethodId, 'SELECT PaymentMethodId AS Id, PaymentMethod AS Value FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 AND PaymentMethodId = 28 ORDER BY PaymentMethod', $objDBCD14); ?>
                                                </select>
                                            </div>
                                        </div>
										<div class="col-md-3">
                                            <div class="form-group">
                                                <label class="control-label">Customer/ Merchant</label>
                                                <select name="customerId" class="form-control select2me" data-placeholder="<? echo $BE_LBL_256; ?>" required="required">
                                                    <option value="0">Select Customer</option>
                                                    <? FillCombo($customerId, 'SELECT CustomerId AS Id, CONCAT(FirstName, " ", LastName) AS Value FROM tbl_gf_customers WHERE DisableUser = 0 AND MerchantAccount = 1 ORDER BY FirstName ASC', $objDBCD14); ?>
                                                </select>
                                            </div>
                                        </div>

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
                                    <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green greenSubmit" name="submit">Generate Report</button>


									<p class="text text-danger mt-2"><b>Make sure all form feilds are filled, Report will take some time to generate approximately 1-2 hours.</b></p>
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
                                        <th>Report #</th>
                                        <th>Web / Merchant</th>
                                        <th>From Date</th>
                                        <th>End Date</th>
                                        <th>Created At</th>
                                        <th>Status</th>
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
											
											$icon = '';
											$badgeColor = 'warning';	
											$statusText =	'In-Process';
											// check Invoice Type 
											if($row->in_process == 1){	

												$badgeColor = 'warning';
												$icon = '<img style="margin-left: 10px;"  data-toggle="tooltip"  title="Report in Process" src="'.getDomainName().'/img/ajax-loader.gif"></img>';	
											}
											else if($row->in_process == 2){	
												$statusText = 'Complete';
												$badgeColor = 'success';	
											}	

											$link= getDomainName().'/uplds1/'.$row->report_file;

                                        ?>
                                            <tr>
                                            <td><? echo $row->id; ?></td>
                                                <td>
                                                    
                                                    <?  
                                                        if($row->custId > 0){
                                                            echo $row->FirstName . ' ' . $row->LastName;
                                                            echo '</br>' . $row->UserName;
                                                        }
                                                        else {
                                                            echo 'Web';
                                                        }
                                                    ?>
                                                </td>
                                                
                                                <td><? echo date('d M Y',strtotime($row->from_date)); ?></td>
                                                <td><? echo date('d M Y',strtotime($row->end_date)); ?></td>
                                                <td><? echo date('d M Y',strtotime($row->created_at)); ?></td>
												<td>
                                                    <span class="label label-<? echo $badgeColor;?>">
                                                        <? echo $statusText;
															
														?>
                                                    </span>

													
													<?
													if($row->in_process == 1){
														echo $icon;
													}
													?>
													
												</td>

                                                <td style="text-align:center" valign="middle" nowrap="nowrap">

                                                	<a href="verify-payments-list.php?id=<?php echo $row->id;?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" ><i class="fa fa-eye"></i> </a>
													
													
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