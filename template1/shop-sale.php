<? include "template$THEME/shop-header-client.php"; 

$openLink = 1;
if (strpos($_SERVER['REQUEST_URI'], "storeorders") !== false){
	$openLink = 0;
}

?>
<!--**********************************
	Content body start
***********************************-->

<style>
	.fa-download{
		font-size: 23px;
		vertical-align: middle;
		margin: 0px 6px;
	}
	.btn-warning:hover {
		background-color: transparent;
		border-color: #148abe !important;
	}
	.fancybox{
		color: #000 !important;
	}
	.fancybox:hover{
		color: #1EAAE7 !important;
		font-weight: 600;
	}
	.search-area-custom{
		float: right;
		width: 100px;
		position: absolute;
		right: 15px;
		top: 12px;
	}
	.search-area-custom .form-control {
		background: #EFEFEF !important;
		border-width: 0px;
		padding-left: 20px;
		min-height: 35px;
		border-radius: 0px !important;
		width: 100%;
	}
	.media-body{
		min-width: 190px;
	}
	
	.field-tip {
    position:relative;
    cursor:pointer;
	color: #1eaae7;
}
.field-tip a{
	color: #1eaae7;
}

    .field-tip .tip-content {
        position:absolute;
        top:-10px; 
        right:9999px;
        width:auto;
		min-width: 200px;
        border: 1px solid black;
        padding: 10px;
        color: #000;
        background: #ececec;
        -webkit-box-shadow:2px 2px 5px #aaa;
           -moz-box-shadow:2px 2px 5px #aaa;
                box-shadow:2px 2px 5px #aaa;
        opacity:0;
        -webkit-transition:opacity 250ms ease-out;
           -moz-transition:opacity 250ms ease-out;
            -ms-transition:opacity 250ms ease-out;
             -o-transition:opacity 250ms ease-out;
                transition:opacity 250ms ease-out;
    }
        
        .field-tip .tip-content:after {
            content:' '; 
            position:absolute;
            top:50%;
            right:-16px; 
            width:0;
            height:0;
            margin-top:-8px; 
            border:8px solid transparent;
            border-right-color:#333;
            transform: rotate(180deg);
        }
		
		
		.select2-selection{
		border: 1px solid #f1f1f1 !important;
		box-shadow: 0px 0px 5px 0px #efefef !important;
		border-radius: 5px !important;
		height: 40px !important;
	}
	.select2-container--default .select2-selection--single .select2-selection__rendered{
		color: #7e7e7e !important;
		line-height: 40px !important;
	}
	
	.scrollBar{
		max-height: 20vh;
		overflow-y: auto;
	}
	
	/* width */
	.scrollBar::-webkit-scrollbar {
	  width: 10px;
	}
	/* Track */
	.scrollBar::-webkit-scrollbar-track {
	  box-shadow: inset 5px 5px 5px grey; 
	  border-radius: 10px;
	}
	 
	/* Handle */
	.scrollBar::-webkit-scrollbar-thumb {
	  background: #fff; 
	  border-radius: 10px;
	}

	/* Handle on hover */
	.scrollBar::-webkit-scrollbar-thumb:hover {
	  background: #1EAAE7; 
	}
	.table{
		background-color: #fff;
		box-shadow: 0px 12px 23px 0px rgb(62 73 84 / 4%);
		border-radius: 0;
	}
</style>
<div class="content-body">
	<!-- row -->
	<div class="container-fluid">
		<div class="form-head mb-4">
			<h2 class="text-black font-w600 mb-0">Store Orders</h2>
		</div>
		<div class="row">
			<form action="#" class="horizontal-form" method="post" id="frmSrch" name="frmSrch" style="width:100%">
				<div class="row">
				<div class="col-md-10">
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label class="control-label">Service Name</label><br />
								<select class="form-control form-control-inline input-largest" type="text" name="serviceId" >
									<option value=""> Select Service</option>
									<? 
									while($row = $objDBCD14->fetchNextObject($rsDataStoreServices))
									{
										echo '<option value="'.$row->Id.'" '.($serviceId == $row->Id ? 'selected="selected"' : '').'>'.$row->ServiceTitle.'</option>';
									} ?>
								</select>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label class="control-label">From Date</label><br />
								<input autocomplete="off" class="form-control form-control-inline input-largest datepicker" type="text" name="txtFromDt" value="<? echo($dtFrom);?>" />
							</div>
						</div>
						<!--/span-->
						<div class="col-md-4">
							<div class="form-group">
								<label class="control-label">To Date</label><br />
								<input  autocomplete="off" class="form-control form-control-inline input-largest datepicker" type="text" name="txtToDt" value="<? echo($dtTo);?>" />
							</div>
						</div>
						
					</div>
				</div>
				
				<div class="col-md-2 text-center">
					<label class="control-label" style="color: #f9f9f9;">To Date</label><br />
					<button type="submit" class="btn btn-primary" style=" margin-top: 7px; ">Search</button>
					<input type="hidden" name="userId" id="userId" value="<? echo $userId; ?>" />
					<input type="hidden" name="start" id="start" value="0" />
				</div>
		</div>
				
		</form>
		
			<div class="" style="margin-top: 20px; width: 100%;">
				<div class="table-responsive table-hover fs-14">
					<table class="table display mb-4  " id="example5">
						<thead>
							<tr>
								<th nowrap="nowrap"><strong>#</strong></th>
								<th><strong>Service Name</strong></th>
								<th><strong>Total Orders</strong></th>
								<th><strong>Cost Amount</strong></th>
								<th><strong>Sale Amount</strong></th>
								<th><strong>Sale Quantity</strong></th>
								<th><strong>Profit</strong></th>
									
							</tr>
						</thead>
						<tbody>
						
                            <?
                            if($countSale != 0)
                            {
								$total = 0;
                                $i = 1;
                                while($row = $objDBCD14->fetchNextObject($rsSale))
                                {
									$profit = number_format($row->SalePrice-$row->CostPrice,2);
									$total = $total + $row->SalePrice;
									$totalProfit += $profit;
                                ?>
                                    <tr>
                                       <td><span class="text-black"><? echo $i; ?></span></td>
                                       <td><span class="text-black"><? echo $row->ServiceTitle; ?></span></td>
                                       <td><span class="text-black"><? echo $row->TotalOrders; ?></span></td>
                                       <td><span class="text-black"><? echo number_format($row->CostPrice,2); ?> $</span></td>
                                       <td><span class="text-black"><? echo number_format($row->SalePrice,2); ?> $</span></td>
                                       <td><span class="text-black"><? echo $row->SaleQty; ?></span></td>
                                       <td><span class="text-black"><? echo $profit; ?></span></td>
                                       
                                    </tr>
                            <?
                                    $i++;
									
                                }
								
								
									 echo '<tr class="noHover">
										<td> </td>
										<td> </td>
										<td> </td>
										<td> </td>
										<td  style=" background: #1eaae7; color: #fff; font-weight: 800; ">'.number_format($total,2).' $</td>
										<td> </td>
										<td style=" background: #1eaae7; color: #fff; font-weight: 800; ">'.number_format($totalProfit,2).' $</td>
									 
									 </tr>';
                            }
                            else
                                echo '<tr><td colspan="5" style=" text-align: center; "><strong>No Sale Found!</strong></td></tr>';
                            ?>
                        </tbody>
						
					</table>
					
					<div class="toolbar-bottom">
                        <div class="toolbar">
                            <div class="sorter">
                            </div>
                        </div>
                    </div>
					
				</div>
				
			</div>
		</div>
	</div>
</div>
<!--**********************************
	Content body end
***********************************-->


<!-- Modal Generate Link -->
<div class="modal fade" id="showModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="min-width: 700px;">
    <div class="modal-content">
      <div class="modal-body"  style=" height: 500px; overflow-y: scroll; ">
			<div id="storeOrderHtml"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Generate Link -->
<div class="modal fade" id="showModalOrder" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document" style="min-width: 700px;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
		<a href="javascript:void(0)" class="" id="orderStatus" style=" margin-right: 25px; color: #fff"></a>
		
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" style=" padding: 0px; ">
			<div id="tableModalOrder"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<? include "template$THEME/shop-footer-client.php"; ?>
