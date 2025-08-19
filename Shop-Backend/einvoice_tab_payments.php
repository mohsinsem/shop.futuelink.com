<?php


$rsCart = $objDBCD14->query("SELECT o.Id as OrderIdd, o.OrderStatusId, CONCAT(c.FirstName, ' ', c.LastName) AS MerchantName, c.StoreConcatLink, ss.CustId as StoreId, oi.* ,ss.ServiceTitle as 'ProductName', ss.Pic, o.UniqueOrderId FROM tbl_gf_store_order_items oi LEFT JOIN tbl_gf_store_services ss on oi.ServiceId = ss.Id LEFT JOIN tbl_gf_store_orders o on o.Id = oi.OrderId LEFT JOIN tbl_gf_customers as c on c.CustomerId = ss.CustId WHERE o.InvoiceId ='".$id."'");
$count = $objDBCD14->numRows($rsCart);

?>

<form class="horizontal-form" method="post" id="frm" name="frm">
	<div class="row">
		<div class="col-md-10">
			<h3 class="page-title">Merchant Orders</h3>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
			<div class="portlet box blue">
				<div class="portlet-title">
					<div class="caption">
						<i class="fa fa-reorder"></i>Order Items
					</div>
				</div>
				<div class="portlet-body">
					<div align="right" style="margin-bottom: 10px; margin-right: 45px;">
						<!-- <button type="submit" class="btn green" onclick="setValue('1');">Accept</button> -->
						<button type="submit" class="btn red" onclick="setValue('1');"  data-toggle="tooltip" title="Payment will be rebate from Merchant, and will not add to customer">Cancel as charge back</button>
						<button type="submit" class="btn red" onclick="setValue('2');"  data-toggle="tooltip" title="Payment will rebate from merchant, and will re-add to customer">Cancel</button>
					</div>

					<div class="table-responsive">
						<table class="table table-striped table-bordered table-advance table-hover">
						<thead>
						<tr>
							<th>Merchant</th>
							<th>Order#</th>
							<th>Item</th>
							<th>Qty</th>
							<th>Amount (<? echo $currency; ?>)</th>
							<th>Status</th>
							<th style="text-align:center">Action <input type="checkbox" id="chkSelect" name="chkSelect" onClick="selectAllChxBxs('chkSelect', 'chkPayments', <? echo $count; ?>);"> </th>
						</tr>
						</thead>
						<tbody>
						<?
						if($count != 0)
						{
							$i = 0;
							while($row = $objDBCD14->fetchNextObject($rsCart))
							{	
								$status = '';
								if($row->OrderStatusId == '1')
									$status = '<span class="badge badge-primary">Received</span>';
								else if($row->OrderStatusId == '2')
									$status = '<span class="badge badge-success ">Completed</span>';
								else if($row->OrderStatusId == '3')
									$status = '<span class="badge badge-danger">Cancel</span>';
								else if($row->OrderStatusId == '4')
									$status = '<span class="badge badge-info">In Process</span>';
								else if($row->OrderStatusId == '5')
									$status = '<span class="badge badge-warning">Pending</span>';
							?>
								<tr>
									<td><? echo '<a href="overview.php?id='.$row->StoreId.'" target="_blank">' . stripslashes($row->MerchantName) . '</a>'; ?></td>
									<td><? echo stripslashes($row->UniqueOrderId); ?></td>
									<td><? echo stripslashes($row->ProductName); ?></td>
									<td><? echo $row->Qty; ?></td>
									<td><? echo roundMe($row->Qty*$row->Price); ?></td>
									<td><? echo $status; ?></td>
									<td align="center">
										<input type="checkbox" id="chkPayments<? echo $i; ?>" name="chkPayments[]" value="<? echo $row->OrderIdd; ?>">
									</td>
								</tr>
							<?
							$i++;	
							}	
						}
						else
							echo "<tr><td colspan='8'>$BE_GNRL_9</td></tr>";
						?>
						</tbody>
						</table>
					</div>
					<input type="hidden" name="cldFrm" id="cldFrm" value="0" />
				</div>
			</div>
		</div>
	</div>
</form>

<script>
function setValue(i)
{
	document.getElementById('cldFrm').value = i;
}
function validate()
{
	if($("#cldFrm").val() > 0)
	{
		var totalUsers = <? echo $count; ?>;
		var strIds = '0';
		for(var i = 0; i < totalUsers; i++)
		{
			if(document.getElementById('chkPayments'+i).checked)
			{
				strIds += ',' + document.getElementById('chkPayments'+i).value;
			}
		}
		if(strIds == '0')
		{
			alert('<? echo $BE_LBL_53; ?>');
			return false;
		}
		else
			return true;
	}
	else
		return true;
}
$(document).ready(function()
{
	$("#frm").submit(function(){
		return validate();
	});
});
</script>