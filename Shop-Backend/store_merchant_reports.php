<?php
include 'header.php';
$userId = isset($_REQUEST['userId']) ? check_input($_REQUEST['userId'], $objDBCD14->dbh) : 0;
$strWhere = $dtFrom = $dtTo = $type = $email = '';
$txtlqry = "&userId=".$userId;

$strWhere .= " Where IsDisableMerchantStore = 0 AND MerchantAccount = 1 ";
$txtlqry .= "&type=1";
$merchantId   = isset($_REQUEST['merchantId']) ? check_input($_REQUEST['merchantId'], $objDBCD14->dbh) : '';
$sortId   = isset($_REQUEST['sortId']) ? check_input($_REQUEST['sortId'], $objDBCD14->dbh) : 1;
if($merchantId != '')
{
	$strWhere .= " AND c.CustomerId = '$merchantId'";
}

$orderBy = 'DESC';
if($sortId == 2)
{
	$orderBy = " ASC ";
}

$page_name = $_SERVER['PHP_SELF'];
if(!isset($start)){
	$start = 0;
}
if(isset($_REQUEST["start"])){
	$start = $_REQUEST["start"];
}
$eu = ($start - 0);
$limit = 50;
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;

$rsMerchants = $objDBCD14->query("SELECT CustomerId AS Id, CONCAT(FirstName,' ',LastName) AS Value FROM tbl_gf_customers WHERE  MerchantAccount = 1 AND IsDisableMerchantStore = 0 ORDER BY Value ASC");
$countMerchants = $objDBCD14->numRows($rsMerchants);

$qry = "SELECT   COUNT(o.Id) as 'TotalOrders', SUM(OrderAmount) as 'SalePrice', SUM(oi.Qty) as SaleQty, c.CustomerId,c.StoreConcatLink,ShowStoreHome, CONCAT(c.FirstName,' ',c.LastName) as Name , StoreBrandName
FROM tbl_gf_customers c 
LEFT JOIN tbl_gf_store_orders o ON c.CustomerId=o.StoreId AND o.OrderStatusId = 2 
LEFT JOIN tbl_gf_store_order_items as oi on oi.OrderId = o.Id 
$strWhere GROUP BY c.CustomerId ORDER BY StoreOrdering ASC"; //SalePrice $orderBy

$rsHistory = $objDBCD14->query($qry);

include 'bckdmenu.php';


$url = getDomainName().'/';
?>

<link rel="stylesheet" type="text/css" href="<? echo $url;?>assets/plugins/bootstrap-switch/static/stylesheets/bootstrap-switch.css"/>
<style>
	.has-switch span, .has-switch label{
		font-size: 11px;
		line-height: 11px;
		font-weight: 700;
	}
	.switch {
		position: relative;
		display: inline-block;
		width: 62px;
		height: 20px;
	}

	.switch input {display:none;}

	
	.slider {
	  position: absolute;
	  cursor: pointer;
	  top: 0;
	  left: 0;
	  right: 0;
	  bottom: 0;
	  background-color: #7676769e;
	  -webkit-transition: .4s;
	  transition: .4s;
	  margin: 0px !important;
	}

	.slider:before {
	  position: absolute;
	  content: "";
	  height: 12px;
		width: 12px;
		left: 5px;
		bottom: 4px;
	  background-color: white;
	  -webkit-transition: .4s;
	  transition: .4s;
	}

	input:checked + .slider {
	  background-color: #2ab934;
	}

	input:focus + .slider {
	  box-shadow: 0 0 1px #2196F3;
	}

	input:checked + .slider:before {
	  -webkit-transform: translateX(40px);
	  -ms-transform: translateX(40px);
	  transform: translateX(40px);
	}

	/*------ ADDED CSS ---------*/
	.on
	{
	  display: none;
	}

	.on, .off
	{
	  color: white;
	  position: absolute;
	  transform: translate(-50%,-50%);
	  top: 50%;
	  left: 50%;
	  font-size: 10px;
	  font-family: Verdana, sans-serif;
	  font-weight: 700;
	}

	input:checked+ .slider .on
	{display: block;}

	input:checked + .slider .off
	{display: none;}

	/*--------- END --------*/

	/* Rounded sliders */
	.slider.round {
	  border-radius: 34px !important;
	}
	
	.slider.round:before {
	  border-radius: 50%;
	}

</style>	

			<div class="row">
				<div class="col-md-10">
					<h3 class="page-title">Store Sales</h3>
				</div>
			</div>
			<?
			
			$USER_ID_BTNS = $userId;
			if($USER_ID_BTNS > 0)
				include 'userbtns.php';
            ?>
			<div class="row">
				<div class="col-md-12">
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
										<div class="col-md-4">
											<div class="form-group">
												<label class="control-label">Merchant Name</label><br />
												<select class="form-control form-control-inline input-largest services" type="text" name="merchantId" >
													<option value=""> Select Merchant</option>
													<? while($row = $objDBCD14->fetchNextObject($rsMerchants))
														{	 
															$selected = '';
															if($merchantId == $row->Id){
																$selected = "selected";
															}
															echo '<option value="'.$row->Id.'" '.$selected.'>'.$row->Value.'</option>';
														}
													?>
												</select>
											</div>
										</div>
										<div class="col-md-4">
											<div class="form-group">
												<label class="control-label">Sort By</label><br />
												<select class="form-control form-control-inline input-largest services" type="text" name="sortId" >
													<option value="1" <? echo ($sortId == 1 ? 'selected="selected"' : ''); ?>>Maximum Sale</option>
													<option value="2" <? echo ($sortId == 2 ? 'selected="selected"' : ''); ?>>Minimum Sale</option>
												</select>
											</div>
										</div>
                                        <!--/span-->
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
                    <div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i>Store sales
                            </div>
                        </div>
                        <div class="portlet-body">
							
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-advance table-hover">
                                <thead>
                                <tr>
                                    <th nowrap="nowrap"><strong>#</strong></th>
									<th><strong>Merchant</strong></th>
									<th><strong>Store Link</strong></th>
									<th><strong>Total Orders</strong></th>
									<th><strong>Sale Quantity</strong></th>
									<th><strong>Sale Amount</strong></th>
									<th><strong>Action</strong></th>
                                </tr>
                                </thead>
                                <tbody id="orders">
                                <?
									$k = 1;
                                    while($row = $objDBCD14->fetchNextObject($rsHistory))
                                    {
										$total = $total + $row->SalePrice;	
                                    ?>
                                        <tr id="rowId_<? echo $row->CustomerId; ?>">
                                            <td><span class="text-black"><? echo $k; ?></span></td>
										   <td><span class="text-black"><? echo ucwords($row->Name);?></span></td>
										   <td>
											
										   <p> Branding: <strong> <?php echo $row->StoreBrandName; ?> </strong> </p>
										   <a target="_blank" href="<? echo $url.'web/'. $row->StoreConcatLink; ?>"><? echo $url.'/web/'. $row->StoreConcatLink; ?>
										</a>
										
											
										   <div class="d-block" style="margin-top: 12px;">
										   		<label class="d-block" >Show to main website</label>
												<label class="switch">
													<input type="checkbox" id="togBtn" class="togBtn swtichCheckbox"  <? echo ($row->ShowStoreHome == 1 ? 'checked' : ''); ?> data-id="<? echo $row->CustomerId; ?>" >
													<div class="slider round">
													<!--ADDED HTML -->
													<span class="on">Yes</span>
													<span class="off">No</span>
													<!--END-->
													</div>
												</label>
											</div>	
										</td>
										   <td><span class="text-black"><? echo ($row->TotalOrders ? $row->TotalOrders : '-');?></span></td>
										   <td><span class="text-black"><? echo ($row->TotalOrders ? $row->SaleQty : '-')?></span></td>
										   <td><span class="text-black"><? echo number_format($row->SalePrice,2);?> $</span></td>
										  
										    <td class="">
												<a href="store_reports.php?id=<? echo $row->CustomerId.'&frmId='.$_GET['frmId'].'&fTypeId='.$_GET['fTypeId']; ?>"><i class="fa fa-eye"></i></a>

											</td>
                                        </tr>
                                <?
									$k++;
                                    }
									echo '<tr>
										<td> </td>
										<td> </td>
										<td> </td>
										<td> </td>
										<td> </td>
										<td style=" background: #1eaae7; color: #fff; font-weight: 800; ">'.number_format($total,2).' $</td>
									   
									 </tr>';
                                ?>
                                </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php include 'footer.php'; ?>
<? include 'jscomponents.php'; ?>


<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script src="<? echo $url;?>assets/plugins/bootstrap-switch/static/js/bootstrap-switch.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>


<script>
	
	$(document).ready(function() {
		$('.services').select2();
	});

	

$('.swtichCheckbox').change(function (e) {

var id = $(this).attr('data-id');

var me = $(this);
e.preventDefault();

if ( me.data('requestRunning') ) {
	return;
}
me.data('requestRunning', true);

$.ajax({
	type: "POST",
	dataType: 'JSON',
	url: 'include/ajax/modules/publish_store_to_home.php',
	data: {id: id},
	success: function(response) {
		
	},
	complete: function() {
		me.data('requestRunning', false);
	}
});      

});

$("#orders").sortable({
update : function () {
	serial = $('#orders').sortable('serialize');
	$.ajax({
		type: "post",
		url: "<?php echo $BASE_URL; ?>include/ajax/modules/sortable.php",
		data: serial,
		success: function(data){
			// location.reload();
		},
		error: function(){
			alert("theres an error with AJAX");
		}
	});
}
});

</script>
