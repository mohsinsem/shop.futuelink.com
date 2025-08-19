
<? 
include "template$THEME/shop-header-client.php";
?>
<link rel="stylesheet" href="<? echo 'template1/'; ?>css/chat_style.css">

<!--**********************************
   Content body start
   ***********************************-->
<div class="content-body">
   <!-- row -->
   <div class="container-fluid">
      <div class="row">
         <div class="col-md-12">
            <div class="card">
            <div class="row">
				<div class="col-md-6">
					<div class="wrapper">
					<section class="chat-area">
					  <header>
						<a href="shop-rtlhistory.php" class="back-icon"><i class="fas fa-arrow-left"></i></a>
						<img src="img/um.png" alt="">
						<div class="details">
						  <span><? echo ucwords($chatName); ?></span>
						  <p><? echo ($isOnline == 1 ? 'Online' : 'Offline'); ?></p>
						</div>
					  </header>
					  <div class="chat-box">

					  </div>
					  <form action="#" class="typing-area">
						<input type="text" class="incoming_id" name="incoming_id" value="<?php echo $user_id_chat_with; ?>" hidden>
						<input type="text" class="type" name="type" value="<?php echo $type; ?>" hidden>
						<input type="text" class="order_id" name="order_id" value="<?php echo $id; ?>" hidden>
						<input type="text" name="message" class="input-field" placeholder="Type a message here..." autocomplete="off">
						<button><i class="fab fa-telegram-plane"></i></button>
					  </form>
					</section>
				  </div>
				  </div>

				<div class="col-md-6">				  
					<table class="table table-striped" style="margin-top: 25px;">
						<tr> 
							<td>Order#</td>
							<td><? echo $rowOrder->OrderId; ?></td>
						</tr>
						<tr> 
							<td>Order ID</td>
							<td><? echo $rowOrder->UniqueOrderId; ?></td>
						</tr>
						<tr> 
							<td>Service</td>
							<td><? echo $rowOrder->NameOfService; ?></td>
						</tr>
						<tr> 
							<td>Amount</td>
							<td><? echo number_format($rowOrder->Amount,2); ?></td>
						</tr>
						<tr> 
							<td>Order Date Time</td>
							<td><? echo convertDate($rowOrder->RequestedAt); ?></td>
						</tr>
						<tr> 
							<td>Status</td>
							<td><? 
								$imgIcon = '';	
								if($rowOrder->OrderStatusId == '1') //Received
									$imgIcon = '<img style=""  data-toggle="tooltip"  title="Received" src="'.$BASE_URL.'template1/img/icons/or_received.png"></img>';
								else if($rowOrder->OrderStatusId == '2') //Completed
									$imgIcon = '<img style=""  data-toggle="tooltip"  title="Completed" src="'.$BASE_URL.'template1/img/icons/or_completed.png"></img>';
								else if($rowOrder->OrderStatusId == '3') //Cancel
									$imgIcon = '<img style=""  data-toggle="tooltip"  title="Cancel" src="'.$BASE_URL.'template1/img/icons/or_rejected.png"></img>';
								else if($rowOrder->OrderStatusId == '4') //In Process
									$imgIcon = '<img style=""  data-toggle="tooltip"  title="In Process" src="'.$BASE_URL.'template1/img/icons/or_inprocess.png"></img>';
								else if($rowOrder->OrderStatusId == '5') //Pending
									$imgIcon = '<img style=""  data-toggle="tooltip"  title="Pending" src="'.$BASE_URL.'template1/img/icons/or_pending.png"></img>';
								
								echo($imgIcon);
							 ?></td>
						</tr>
					</table>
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
<? include "template$THEME/shop-footer-client.php";  ?>
 <script language="javascript" src="<? echo 'template1/'; ?>js/chat_js/chat.js?v=<? echo rand_string(5);?>"></script>
	