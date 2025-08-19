<?
include 'header.php';
$txtlqry = $name = $email = $uName = $strWhere = $strWhereP2P = $strWhereWTDraw =$strWhereChrgDraw = $strWhere1 = $message = '';

$strWhereWTDraw .= " And Type = 7 ";
$strWhereChrgDraw .= " And Type = 8 ";

$strWhereP2P .= " And IsTransfer = 1";
$strWhere .=' WHERE A.IsWithDraw = 0 AND A.PaymentStatus = 2  AND A.PaymentMethod > 0 ';
$page_name = $_SERVER['PHP_SELF'];

if(!isset($start))
	$start = 0;

if(isset($_REQUEST["start"]))
	$start = $_REQUEST["start"];

$eu = ($start - 0);
$limit = isset($_POST['records']) ? check_input($_POST['records'], $objDBCD14->dbh) : 50;
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;

$txtlqry .= "&type=1";
$count = 0;
if($_REQUEST['txtFromDt'] != '' || $_REQUEST['pMethodId'] != '' || $_REQUEST['txtPaymentId'] != '')
{
	$dtFrom = isset($_REQUEST['txtFromDt']) ? check_input($_REQUEST['txtFromDt'], $objDBCD14->dbh) : '';
	$dtTo = isset($_REQUEST['txtToDt']) ? check_input($_REQUEST['txtToDt'], $objDBCD14->dbh) : '';
	$pMethodId = isset($_REQUEST['pMethodId']) ? check_input($_REQUEST['pMethodId'], $objDBCD14->dbh) : '';
	$paymentId = isset($_REQUEST['txtPaymentId']) ? check_input($_REQUEST['txtPaymentId'], $objDBCD14->dbh) : '';
	
	if($dtFrom != '')
	{
		$strWhereP2P .= " AND DATE(HistoryDtTm) >= '$dtFrom'";
		$strWhere .= " AND DATE(PaymentDtTm) >= '$dtFrom'";
		$txtlqry .= "&txtFromDt=$dtFrom";
		
		$strWhereWTDraw .= " AND DATE(HistoryDtTm) >= '$dtFrom'";
		$strWhereChrgDraw .= " AND DATE(HistoryDtTm) >= '$dtFrom'";
	}
	if($dtTo != '')
	{
		$strWhereP2P .= " AND DATE(HistoryDtTm) <= '$dtTo'";
		$strWhereWTDraw .= " AND DATE(HistoryDtTm) <= '$dtTo'";
		$strWhereChrgDraw .= " AND DATE(HistoryDtTm) <= '$dtTo'";
		
		$strWhere .= " AND DATE(PaymentDtTm) <= '$dtTo'";
		$txtlqry .= "&txtToDt=$dtTo";
	}
	if($pMethodId != '' && $pMethodId != 0)
	{
		$strWhere .= " AND A.PaymentMethod = '$pMethodId'";
		$txtlqry .= "&paymentMethod=$pMethodId";
	}	
	if($paymentId != '')
	{
		$strWhere .= " AND A.OrderPaymentId = '$paymentId'";
		$txtlqry .= "&paymentId=$paymentId";
	}		
	$qry = "SELECT DISTINCT(OrderPaymentId) , A.OwnerFeeComm, FeeProfit, FlatProfit, A.PaymentMethod as 'PaymentMethodId', Amount, A.Email, OrderPrice, CONCAT(FirstName, ' ', LastName) AS Name, C.PaymentMethod, DATE(PaymentDtTm) AS PaymentDtTm, 
				Currency, IF(TransactionId IS NULL OR TransactionId = '', '-', TransactionId) AS TransactionId, A.Fee, A.Vat, A.Flat, A.RadarFee FROM tbl_gf_order_payments A LEFT JOIN tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId) 
				$strWhere ORDER BY OrderPaymentId DESC " . " LIMIT $eu, $limit";
	
	$rsPayments = $objDBCD14->query($qry);
	$count = $objDBCD14->numRows($rsPayments);	
}
else{
	// update Fee Profit for Admin to payments which are PAID
	updateFeeVatProfitForInvoices($objDBCD14);
}
		
	$rowSettings = $objDBCD14->queryUniqueObject('SELECT CostCredits,SellCredits FROM tbl_gf_email_settings WHERE Id = 1');
	
	$row = $objDBCD14->queryUniqueObject("SELECT COUNT(DISTINCT(OrderPaymentId)) AS TotalRecs FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A LEFT JOIN tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId) $strWhere ORDER BY OrderPaymentId DESC");
	$totalRows = $row->TotalRecs;
	
	
	$rowTotalSum = $objDBCD14->queryUniqueObject("SELECT SUM(FeeProfit) AS TotalFeeProfit , SUM(FlatProfit) AS TotalFlatProfit , SUM(OrderPrice) AS TotalOrderPrice, SUM(OwnerFeeComm) AS TotalCommPrice FROM tbl_gf_order_payments A $strWhere");
	
	$totalSumFeeProfit = $rowTotalSum->TotalFeeProfit;
	$totalFlatProfit = $rowTotalSum->TotalFlatProfit;
	$totalOrderPrice = $rowTotalSum->TotalOrderPrice;
	$totalCommPrice = $rowTotalSum->TotalCommPrice;
	
	$rsP2P = $objDBCD14->queryUniqueObject("SELECT DISTINCT(UniqueCode), SUM(Fee) as 'TotalFee' FROM tbl_gf_customer_statement WHERE CustomerId != '' $strWhereP2P");
	$totalP2PFeeProfit = $rsP2P->TotalFee;

	$wtReport = $objDBCD14->queryUniqueObject("SELECT SUM(Fee) as 'TotalFee' FROM tbl_gf_customer_statement WHERE CustomerId != '' $strWhereWTDraw");
	$totalWTFeeProfit = $wtReport->TotalFee;

	$chrgReport = $objDBCD14->queryUniqueObject("SELECT SUM(Fee) as 'TotalFee' FROM tbl_gf_customer_statement WHERE CustomerId != '' $strWhereChrgDraw");
	$totalChFeeProfit = $chrgReport->TotalFee;

	$grandTotal = 0; 
	$rstrctdCurrId = 2;
	if($rstrctdCurrId > 0)
	{
		$rwCurr = $objDBCD14->queryUniqueObject("SELECT CurrencyAbb, ConversionRate FROM tbl_gf_currency WHERE CurrencyId = '$rstrctdCurrId'");
		if (isset($rwCurr->CurrencyAbb) && $rwCurr->CurrencyAbb != '')
		{
			$cCurr = $rwCurr->CurrencyAbb;
			$cRate = $rwCurr->ConversionRate;
		}
		
		$INV_CURRENCY = $cCurr;
		$totalSumFeeProfitAED = roundMe($totalSumFeeProfit * $cRate);
		$totalFlatProfitAED = roundMe($totalFlatProfit * $cRate);
		$totalCommPriceAED = roundMe($totalCommPrice * $cRate);
		$totalP2PFeeProfitAED = roundMe($totalP2PFeeProfit * $cRate);
		$totalWTFeeProfitAED = roundMe($totalWTFeeProfit * $cRate);
		$totalChFeeProfitAED = roundMe($totalChFeeProfit * $cRate);
		
		
		$totalOrderPriceAED = roundMe($totalOrderPrice * $rowSettings->CostCredits);
		$totalOrderPriceSellAED = roundMe($totalOrderPrice * $rowSettings->SellCredits);
		$totalOrderPriceProfitAED = roundMe($totalOrderPriceSellAED - $totalOrderPriceAED);
	} 
	
	$grandTotal = $totalOrderPriceProfitAED + $totalSumFeeProfitAED + $totalFlatProfitAED + $totalP2PFeeProfitAED + $totalWTFeeProfitAED + $totalChFeeProfitAED + $totalCommPriceAED;
	$grandTotal = number_format((float)$grandTotal, 2, '.', ''); 

include 'bckdmenu.php'; ?>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title">Profit on vat and fee</h3>
				</div>
				
				<?
				if(isset($_REQUEST['byAdmin']))
					include 'userbtns.php';
				?>
			</div>

			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
					 
			<form action="#" class="horizontal-form" method="post" id="frmSrch" name="frmSrch">
				<div class="portlet box blue">
					<div class="portlet-title">
						<div class="caption">
							<i class="fa fa-reorder"></i><? echo $BE_GNRL_BTN_1; ?>
						</div>
						<div class="tools">
							<a href="javascript:;" class="collapse"></a>
							<a href="javascript:;" class="remove"></a>
						</div>
					</div>
					<div class="portlet-body form">
						<div class="form-body">
							<div class="row">
								<div class="col-md-3">
									<div class="form-group">
										<label class="control-label"><? echo $BE_PM_7; ?></label><br />
										<input class="form-control form-control-inline input-largest date-picker" type="text" name="txtFromDt" value="<? echo($dtFrom);?>" />
									</div>
								</div>
								<!--/span-->
								<div class="col-md-3">
									<div class="form-group">
										<label class="control-label"><? echo $BE_PM_8; ?></label><br />
										<input class="form-control form-control-inline input-largest date-picker" type="text" name="txtToDt" value="<? echo($dtTo);?>" />
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<label class="control-label"><? echo $BE_PM_4; ?></label>
										<input type="text" name="txtPaymentId" value="<? echo($paymentId);?>" class="form-control">
									</div>
								</div>
								<div class="col-md-3">
									<div class="form-group">
										<label class="control-label"><? echo $BE_PM_5; ?></label>
										<select name="pMethodId" class="form-control select2me" data-placeholder="<? echo $BE_LBL_256; ?>">
											<option value="0"><? echo $BE_LBL_256; ?></option>
											<? FillCombo($pMethodId, 'SELECT PaymentMethodId AS Id, PaymentMethod AS Value FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 ORDER BY PaymentMethod', $objDBCD14); ?>
										</select>
									</div>
								</div>
										
							</div>
						</div>
						<div class="form-actions right">
						
							<!--
							<input type="button" <?php //if($IS_DEMO) echo 'disabled="disabled"';?> value="Export Report"  onClick="return exportMoneyOutStatement();" name="btnSubmit" class="btn default" />
							-->
							<button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_GNRL_BTN_1; ?></button>
							<input type="hidden" name="userId" id="userId" value="<? echo $userId; ?>" />
							<input type="hidden" name="start" id="start" value="0" />
						</div>
					</div>
				</div>
			</form>
			
					<form action="#" class="horizontal-form" method="post"  id="frmSrch" name="frmSrch">
                       
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i>Ecommerce <? echo $BE_LBL_315; ?>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-responsive">
                                   
                                    <table class="table table-striped table-bordered table-advance table-hover">
                                    <thead>
                                    <tr>
                                        <th><? echo $BE_LBL_101; ?></th>
                                        <th><? echo 'Email/Name'; ?></th>
                                        <th width="240"><? echo $BE_LBL_657; ?></th>
                                        <th width="180">Fee</th>
                                        <th width="180">Fee Profit</th>
                                        <th width="180">Flat Profit</th>
                                        <th width="180">Commission</th>
                                        <th width="180">Total Profit</th>
                                        <th><? echo $BE_LBL_100; ?></th>
                                        <th><? echo $BE_CODE_5; ?></th>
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
											$badgeColor = 'success';	
											$cssContact = '';
											
											$finalProfit = ($row->FlatProfit+$row->FeeProfit+$row->OwnerFeeComm);	
                                        ?>
                                            <tr>
                                                <td class="highlight"><div class="success"></div>
												<a style="text-decoration:underline; <?php echo $cssContact; ?>" href="einvoice.php?id=<?php echo $row->OrderPaymentId;?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>"><? echo($row->OrderPaymentId);?></a></td>
													
													<td>
														<?	
															
															echo stripslashes($row->Name) . '<br>' . ($row->Email);
															$row->Currency = '';
														?>
													</td>
                                                <td><? echo $row->Currency.' '.$row->OrderPrice; ?></td>
                                                <td><? echo $row->Currency.' '.roundMe($row->Fee);?></td>
                                                <td><? echo $row->Currency.' '.roundMe($row->FeeProfit);?></td>
                                                <td><? echo $row->Currency.' '.roundMe($row->FlatProfit);?></td>
                                                <td><? echo $row->Currency.' '.roundMe($row->OwnerFeeComm);?></td>
                                                <td><? echo $row->Currency.' '.roundMe($finalProfit);?></td>
                                                <td><? echo($row->PaymentMethod == '' ? '-' : $row->PaymentMethod);?></td>
                                                <td>
                                                    <span class="label label-<? echo $badgeColor;?>">
                                                        Paid
                                                    </span>
												</td>
                                            </tr>
                                    <?
                                            $i++;
                                        }
                                    }
									
									echo "<tr>
										<td></td>
										<td></td>
										<td style=' background: #3d323245; font-weight: 700; '>$".number_format((float)$totalOrderPrice, 2, '.', '')."</td>
										<td></td>
										<td style=' background: #3d323245; font-weight: 700; '>$".number_format((float)$totalSumFeeProfit, 2, '.', '')."</td>
										<td style=' background: #3d323245; font-weight: 700; '>$".number_format((float)$totalFlatProfit, 2, '.', '')."</td>
										<td style=' background: #3d323245; font-weight: 700; '>$".number_format((float)$totalCommPrice, 2, '.', '')."</td>
										<td style=' background: #3d323245; font-weight: 700; '>$".number_format((float)($totalSumFeeProfit+$totalFlatProfit+$totalCommPrice), 2, '.', '')."</td>
										<td></td>
										<td></td>
										</tr>
										
										<tr>
										<td></td>
										<td></td>
										<td style=' background: #3d323245; font-weight: 700; '>AED COST ".number_format((float)$totalOrderPriceAED, 2, '.', '')."</td>
										<td></td>
										<td style=' background: #3d323245; font-weight: 700; '>AED ".number_format((float)$totalSumFeeProfitAED, 2, '.', '')."</td>
										<td style=' background: #3d323245; font-weight: 700; '>AED ".number_format((float)$totalFlatProfitAED, 2, '.', '')."</td>
										<td style=' background: #3d323245; font-weight: 700; '>AED ".number_format((float)$totalCommPriceAED, 2, '.', '')."</td>
										<td style=' background: #3d323245; font-weight: 700; '>AED ".number_format((float)($totalSumFeeProfitAED+$totalFlatProfitAED+$totalCommPriceAED), 2, '.', '')."</td>
										<td></td>
										<td></td>
										</tr>
										
										<tr>
										<td></td>
										<td></td>
										<td style=' background: #3d323245; font-weight: 700; '>AED SELL ".number_format((float)$totalOrderPriceSellAED, 2, '.', '')."</td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										<td></td>
										</tr>
										
										<tr>
										<td></td>
										<td></td>
										<td style=' background: #3d323245; font-weight: 700; '>AED PROFIT ".number_format((float)$totalOrderPriceProfitAED, 2, '.', '')."</td>
										<td></td>
										<td style=' background: #3d323245; font-weight: 700; '>P2P PROFIT ".number_format((float)$totalP2PFeeProfit, 2, '.', '')."</td>
										<td style=' background: #3d323245; font-weight: 700; '>Withdraw PROFIT ".number_format((float)$totalWTFeeProfit, 2, '.', '')."</td>
										<td style=' background: #3d323245; font-weight: 700; '>Charge Back ".number_format((float)$totalChFeeProfit, 2, '.', '')."</td>
										<td></td>
										<td></td>
										</tr>
										
										<tr>
										<td></td>
										<td></td>
										<td style=' background: #26a69a; color: #fff; font-weight: 700; '>GRAND TOTAL ".number_format((float)$grandTotal, 2, '.', '')."</td>
										<td></td>
										<td style=' background: #3d323245; font-weight: 700; '>P2P PROFIT AED ".number_format((float)$totalP2PFeeProfitAED, 2, '.', '')."</td>
										<td style=' background: #3d323245; font-weight: 700; '>Withdraw PROFIT AED ".number_format((float)$totalWTFeeProfitAED, 2, '.', '')."</td>
										<td style=' background: #3d323245; font-weight: 700; '>Charge Back AED ".number_format((float)$totalChFeeProfitAED, 2, '.', '')."</td>
										<td></td>
										<td></td>
										</tr>";
                                    ?>
                                    </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </form>
					
					 <?
                        $totalSum = '';
                        if($count != 0)
                        {
                            $row = $objDBCD14->queryUniqueObject("SELECT COUNT(DISTINCT(OrderPaymentId)) AS TotalRecs FROM tbl_gf_ecommerce_pstatus D, tbl_gf_order_payments A 
							LEFT JOIN tbl_gf_payment_methods C ON (A.PaymentMethod = C.PaymentMethodId)   
							$strWhere ORDER BY OrderPaymentId DESC");
                            $totalRows = $row->TotalRecs;
                            
                            if($totalRows > $limit)
                                doPages_DropDown($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next);
                        }
                        ?>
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

<? if(isset($_POST['submit'])){ ?>
		setTimeout(function(){ $('#collapseId').trigger('click'); }, 500);
<?	} ?>

$(document).ready(function(){
   $('#pagingId').change(function(){
	   $('.green').click();
    });
});

$(document).ready(function(){
	
	var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]/".$BACKEND_FOLDER; ?>";
	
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
</script>
<? include 'jscomponents.php'; ?>