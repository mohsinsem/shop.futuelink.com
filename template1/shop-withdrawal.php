<? include "template$THEME/shop-header-client.php"; ?>
<style>
	.fa-download{
		font-size: 23px;
		vertical-align: middle;
		margin: 0px 6px;
	}
	td:nth-child(2) > span{
		display: inline-block;
		width: 130px;
		white-space: nowrap;
		overflow: hidden !important;
		text-overflow: ellipsis;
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
</style>
<!--**********************************
	Content body start
***********************************-->
<div class="content-body">					
	<div class="container-fluid">
		<div class="form-head mb-4">
			<h2 class="text-black font-w600 mb-0">My Withdrawal Requests</h2>
		</div>
		<div class="row">
		
			<div class="col-lg-12">
			
			<? if($checkWithDraw == 1){  ?>
			   
				<? if(isset($_REQUEST['message']) && $_REQUEST['message'] != '')
						echo '<div class="alert alert-success text-center" role="alert">'.$_REQUEST['message'].'</div>';
				?>
				<div class="table-responsive table-hover fs-14">
					<table class="table display mb-4 dataTablesCard " id="example5">
						<thead>
							<tr>
                                <th><strong>Name</strong></th>
                                <th><strong>Amount</strong></th>
                                <th><strong>Fee</strong></th>
                                <th><strong>Flat</strong></th>
                                <th><strong>Type</strong></th>
                                <th><strong>Method</strong></th>
                                <th><strong>Date</strong></th>
                                <th><strong>Transaction ID</strong></th>
                                <th><strong>Status</strong></th>
                                <th><strong>Action</strong></th>
							</tr>
						</thead>
						<tbody>
                            <?
                            if($totalRecords != 0)
                            {
                                $i = 0;
                                while($row = $objDBCD14->fetchNextObject($rs))
                                {
									$row->Currency = '';	
									if($row->PaymentStatusId == '1') //Unpaid
										$badgeColor = 'btn-dark';
									else if($row->PaymentStatusId == '2') //Paid
										$badgeColor = 'btn-success';
									else if($row->PaymentStatusId == '3') //Cancel
										$badgeColor = 'btn-danger';
									else if($row->PaymentStatusId == '4') //Refunded
										$badgeColor = 'btn-info';
									else if($row->PaymentStatusId == '5') //Review
										$badgeColor = 'btn-warning';
									
									$reviewText = '';
									$cssContact = '';	
                                ?>
                                    <tr>
                                        <td><span class="fs-15 mb-0 text-nowrap text-black"><? echo (stripslashes($row->ShippingFName) ? stripslashes($row->ShippingFName) : $row->Email);?></span>
										
										</td>
                                        <td><h6 class="text-black"><? echo $row->Currency.''.roundMe($row->OrderPrice);?></h6></td>
                                        <td><h6 class="text-black"><? echo $row->Currency.''.roundMe($row->Fee);?></h6></td>
                                        <td><h6 class="text-black"><? echo $row->Currency.''.roundMe($row->Flat);?></h6></td>
                                        <td><h6 class="label label-primary"><? echo $row->USDInvoiceId > 0 ? 'USD' : 'Normal' ;?></h6></td>
                                        <td><span class="text-black"><? echo($row->PaymentMethod == '' ? '-' : $row->PaymentMethod);?></span></td>
                                        <td><span class="text-black"><? echo convertDate($row->PaymentDtTm);?></span></td>
                                        <td><span class="text-black"><? echo stripslashes($row->TransactionId);?></span></td>
										<td>
											<a href="javascript:void(0)" class="btn <? echo $badgeColor;?> btn-rounded"><? echo($row->PaymentStatus);?></a>
										</td>
										<td>
											<a style="display:inline-block;" href="<? echo $BASE_URL; ?>shop-withdrawdetails.php?id=<?php echo($row->OrderPaymentId);?>" class="fancybox fancybox.ajax text-black font-w500" >	
												<i class="flaticon-381-zoom-in" data-toggle="tooltip" title="View Details #<? echo $row->OrderPaymentId;?>" aria-hidden="true"></i>
											</a>
										</td>
                                    </tr>
                            <?
                                    $i++;
                                }
                            }
                            else
                                echo '<tr><td colspan="8" style=" text-align: center; "><strong>No Orders Found!</strong></td></tr>';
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
			<? } else {   echo '<div class="alert alert-danger"><b>You dnt have access to withdrawamount, please talk to admin!</b>.</div>';  } ?>
			</div>
		</div>
	</div>
</div>
<!--**********************************
	Content body end
***********************************-->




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

<? include "template$THEME/shop-footer-client.php"; ?>
<script>
	$(document).ready(function(){
	  $('[data-toggle="tooltip"]').tooltip();   
	});
	$( ".status" ).change(function() {
	    var newurl = window.location.protocol + "//" + window.location.host + window.location.pathname + '?status='+$(this).val();
        window.history.pushState({path:newurl},'',newurl);
		window.location.reload();
	});
	
	
	$(document).ready(function(){
	
	var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]"; ?>";
	
    $(document).on('click','a.reviewLink',function (){
        var id = $(this).attr('data-id');
		var name = $(this).attr('data-name');
		var link = url+'/review.php?invId='+id;
		
		$.ajax({
			url: url+"/get_review.php",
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


</script>