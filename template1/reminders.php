<? include "template$THEME/shop-header-client.php";  

$custId = $_SESSION['GSM_FUS_ECustomerId'];
$rsSchedules = $objDBCD14->query("SELECT * , GROUP_CONCAT(GroupIds) as GroupIds FROM tbl_gf_schedule_messages WHERE IsSent = 0 AND CustomerId = '$custId' GROUP BY UniqueId ORDER BY ScheduleDate ASC");
$schedules = $objDBCD14->numRows($rsSchedules);


$rsSchedulesDeliv = $objDBCD14->query("SELECT * , GROUP_CONCAT(GroupIds) as GroupIds FROM tbl_gf_schedule_messages WHERE IsSent = 1 AND CustomerId = '$custId' GROUP BY UniqueId ORDER BY ScheduleDate ASC");
$schedulesDeliv = $objDBCD14->numRows($rsSchedulesDeliv);

?>
<!--**********************************
   Content body start
   ***********************************-->
<div class="content-body">
	<!-- row -->
	<div class="container-fluid">
	  <div class="row">
		<div class="card h-auto w-100">
			<div class="card-body">
				<div class="profile-tab">
					<div class="custom-tab-1">
						<?
							if($message != '')
							echo '<div class="alert alert-success">'.$message.'</div>';
							if($messageError != '')
							echo '<div class="alert alert-danger">'.$messageError.'</div>';
						?>
							
						<ul class="nav nav-tabs">
							<li class="nav-item active">
								<a href="#tab_99" data-toggle="tab" class="nav-link show active">General</a>
							</li>
							<li class="nav-item">
								<a href="#tab_100" data-toggle="tab" class="nav-link">Schedules</a>
							</li>
							<li class="nav-item">
								<a href="#tab_101" data-toggle="tab" class="nav-link">Delivered</a>
							</li>
						</ul>
						
						<div class="tab-content" style=" padding: 20px 2px; ">
							<div class="tab-pane active" id="tab_99">
										
							   <div class="row">
								   <div class="col-md-8 basic-form">
									   <form class="form-horizontal" name="frm" method="post" id="frm" enctype="multipart/form-data">
										<div class="form-body">
										
											<div class="form-group">
												<label class="col-md-12 form-label">Numbers:*</label>
												<div class="col-md-12">
													<input type="text" value="" name="txtEmails" class="form-control" required>
												</div>
												<label class="col-md-12 help-block">Ex: (+921234567,+7123456)</label>
											</div>
											
											<div class="form-group">
												<label for="sendType" class="col-md-12 form-label">Send To:</label>
												<div class="col-md-12 radio-list">
													<div class="mb-3 mb-0">
														<div class="form-check radio d-inline-block">
															  <input class="form-check-input radio-inline" type="radio" name="mobType" id="flexRadioDefault4" value="1" checked >
															  <label class="form-check-label" for="flexRadioDefault4">
															  Mobile Number
															  </label>
														</div>
														<div class="form-check radio d-inline-block mx-2">
															  <input class="form-check-input radio-inline" type="radio" name="mobType" id="flexRadioDefault5" value="2">
															  <label class="form-check-label" for="flexRadioDefault5">
															  Whats App
															  </label>
														</div> 
														<div class="form-check radio d-inline-block">
															  <input class="form-check-input radio-inline" type="radio" name="mobType" id="flexRadioDefault6" value="3">
															  <label class="form-check-label" for="flexRadioDefault6">
															  Both
															  </label>
														</div>
													</div>
												</div>
											</div>
											
											<div class="form-group">
												<label class="form-label col-md-12">Description:</label>
												<div class="col-md-12">
													<textarea class="form-control desc noEnter" name="txtDesc" rows="6" required><? echo $desc; ?></textarea>
												</div>
												
											</div>
											<div class="form-group scheduleDate d-none">
												<div class="row col-md-12">
													<label class="col-md-12 form-label">Schedule Date:*</label>
													<div class="col-md-6">
														<input type="text" value="<? echo($scheduleDate);?>" name="scheduleDate" class="form-control datepicker" id="datepicker">
													</div>
													<div class="col-md-6">
														<select name="scheduleTime" id="scheduleTime" class="form-control">
															<? echo get_times(); ?>
														</select>	
													</div>
												</div>
											</div>
											<div class="form-group">
												<label for="sendType" class="col-md-12 form-label">Type:</label>
												<div class="col-md-12 radio-list">
													<div class="mb-3 mb-0">
														<div class="form-check radio d-inline-block">
															  <input class="form-check-input radio-inline sendType" type="radio" name="sendType" id="flexRadioDefault11" value="1" checked >
															  <label class="form-check-label" for="flexRadioDefault11">
															  Send Now
															  </label>
														</div>
														<div class="form-check radio d-inline-block mx-2">
															  <input class="form-check-input radio-inline sendType" type="radio" name="sendType" id="flexRadioDefault51" value="0">
															  <label class="form-check-label" for="flexRadioDefault51">
															  Later
															  </label>
														</div>
													</div>
												</div>
											</div>
										</div>
										<div class="form-actions fluid">
											<div class="col-md-offset-3 col-md-9">
												<button type="submit" class="btn btn-primary">Send Message</button>
											</div>
										</div>
									</form>
								   </div>
								   
								    <div class="col-md-4">
									<div class="card" style="height: 150px; box-shadow: 0px 12px 23px 0px #9a979747;">
										<div class="card-body">
											<div class="media align-items-center invoice-card">
												<div class="media-body">
													<h2 class="fs-30 text-black font-w600"><?php echo $wtsAppPriceSale; ?> USD</h2>
													<span class="fs-18">WhatsApp Per Message Costing</span>
												</div>
												<span class="p-3 border ms-3 rounded-circle">
													<svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
														<path d="M32.3668 9.72969C30.9793 6.78884 28.782 4.31932 26.0137 2.58667C22.1634 0.18354 17.6028 -0.579886 13.1815 0.442442C8.7603 1.45813 4.99628 4.14008 2.59315 7.9904C0.183379 11.8407 -0.580047 16.3947 0.44228 20.8226C1.46461 25.2438 4.14656 29.0079 7.99024 31.411C10.6987 33.1038 13.8056 34 16.9854 34H17.1912C20.3577 33.9602 23.438 33.0441 26.1067 31.3579C26.8834 30.8666 27.1091 29.8443 26.6178 29.0676C26.1266 28.2909 25.1043 28.0652 24.3276 28.5564C22.1833 29.9173 19.7005 30.6542 17.1514 30.6874C14.5358 30.7206 11.98 29.997 9.74944 28.6095C6.64927 26.6711 4.49176 23.644 3.67522 20.0857C2.85869 16.5275 3.46943 12.8631 5.40787 9.76288C9.40424 3.37001 17.8617 1.4183 24.2545 5.41467C26.4851 6.80875 28.2509 8.79366 29.3662 11.157C30.4549 13.4605 30.8797 16.0163 30.5943 18.539C30.4947 19.4484 31.1453 20.2716 32.0614 20.3712C32.9709 20.4708 33.794 19.8202 33.8936 18.9041C34.2455 15.7641 33.7144 12.5909 32.3668 9.72969Z" fill="#2BC155"></path>
														<path d="M22.4914 11.2377L14.4846 19.2445L11.5169 16.2768C10.8663 15.6262 9.81732 15.6262 9.16669 16.2768C8.51605 16.9274 8.51605 17.9764 9.16669 18.6271L13.3095 22.7699C13.6348 23.0952 14.0597 23.2545 14.4846 23.2545C14.9095 23.2545 15.3345 23.0952 15.6598 22.7699L24.8351 13.588C25.4857 12.9373 25.4857 11.8883 24.8351 11.2377C24.1844 10.5937 23.1354 10.5937 22.4914 11.2377Z" fill="#2BC155"></path>
													</svg>
												</span>
											</div>
										</div>
									</div>
									<div class="card" style="height: 150px; box-shadow: 0px 12px 23px 0px #9a979747;">
										<div class="card-body">
											<div class="media align-items-center invoice-card">
												<div class="media-body">
													<h2 class="fs-30 text-black font-w600"><?php echo $telegramPriceSale; ?> USD</h2>
													<span class="fs-18">Mobile Text Per Message Costing</span>
												</div>
												<span class="p-3 border ms-3 rounded-circle">
													<svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
														<path d="M32.3668 9.72969C30.9793 6.78884 28.782 4.31932 26.0137 2.58667C22.1634 0.18354 17.6028 -0.579886 13.1815 0.442442C8.7603 1.45813 4.99628 4.14008 2.59315 7.9904C0.183379 11.8407 -0.580047 16.3947 0.44228 20.8226C1.46461 25.2438 4.14656 29.0079 7.99024 31.411C10.6987 33.1038 13.8056 34 16.9854 34H17.1912C20.3577 33.9602 23.438 33.0441 26.1067 31.3579C26.8834 30.8666 27.1091 29.8443 26.6178 29.0676C26.1266 28.2909 25.1043 28.0652 24.3276 28.5564C22.1833 29.9173 19.7005 30.6542 17.1514 30.6874C14.5358 30.7206 11.98 29.997 9.74944 28.6095C6.64927 26.6711 4.49176 23.644 3.67522 20.0857C2.85869 16.5275 3.46943 12.8631 5.40787 9.76288C9.40424 3.37001 17.8617 1.4183 24.2545 5.41467C26.4851 6.80875 28.2509 8.79366 29.3662 11.157C30.4549 13.4605 30.8797 16.0163 30.5943 18.539C30.4947 19.4484 31.1453 20.2716 32.0614 20.3712C32.9709 20.4708 33.794 19.8202 33.8936 18.9041C34.2455 15.7641 33.7144 12.5909 32.3668 9.72969Z" fill="#2BC155"></path>
														<path d="M22.4914 11.2377L14.4846 19.2445L11.5169 16.2768C10.8663 15.6262 9.81732 15.6262 9.16669 16.2768C8.51605 16.9274 8.51605 17.9764 9.16669 18.6271L13.3095 22.7699C13.6348 23.0952 14.0597 23.2545 14.4846 23.2545C14.9095 23.2545 15.3345 23.0952 15.6598 22.7699L24.8351 13.588C25.4857 12.9373 25.4857 11.8883 24.8351 11.2377C24.1844 10.5937 23.1354 10.5937 22.4914 11.2377Z" fill="#2BC155"></path>
													</svg>
												</span>
											</div>
										</div>
									</div>
									</div>
									
								</div>
							</div>

							<div class="tab-pane" id="tab_100">
								<div class="table-responsive">
									<table class="table table-striped table-bordered table-advance table-hover">
									<thead>
									<tr>
										<th><? echo 'Numbers'; ?></th>
										<th><? echo 'Description'; ?></th>
										<th><? echo 'Type'; ?></th>
										<th><? echo 'Date'; ?></th>
									</tr>
									</thead>
									<tbody>
									<?php
									if($schedules != 0)
									{
										while($row = $objDBCD14->fetchNextObject($rsSchedules))
										{
											
										$groups = '';
										$groupsExploded = explode(',',$row->Numbers);
										foreach($groupsExploded as $single){
											$groups .= $single . '<br/>';
										}
										
										?>
											<tr>
												<td style="width: 240px;">
													<? echo $groups; ?>
												</td>
												<td><?php echo stripslashes($row->Description);?></td>
												<td><?php echo $row->MobType == '1' ? 'Mobile' : ($row->MobType == '2' ? 'WhatsApp' : 'Mobile and WhatsApp');?></td>
												<td nowrap="nowrap"><?php echo $row->ScheduleDate ? date('M d Y',strtotime($row->ScheduleDate)) : 'Instant Message';?></td>
												
											</tr>
									<? }
									}else{ ?>
										<tr><td colspan="5"><strong>No Records found</strong></td></tr>
									<?php } ?>			    			
									</tbody>
									</table>
								</div>
							</div>

							<div class="tab-pane" id="tab_101">
								<div class="table-responsive">
									<table class="table table-striped table-bordered table-advance table-hover">
									<thead>
									<tr>
										<th><? echo 'Numbers'; ?></th>
										<th><? echo 'Description'; ?></th>
										<th><? echo 'Type'; ?></th>
										<th><? echo 'Date'; ?></th>
									</tr>
									</thead>
									<tbody>
									<?php
									if($schedulesDeliv != 0)
									{
										while($row = $objDBCD14->fetchNextObject($rsSchedulesDeliv))
										{
											
										$groups = '';
										$groupsExploded = explode(',',$row->Numbers);
										foreach($groupsExploded as $single){
											$groups .= $single . '<br/>';
										}
										
										?>
											<tr>
												<td style="width: 240px;">
													<? echo $groups; ?>
												</td>
												<td><?php echo stripslashes($row->Description);?></td>
												<td><?php echo $row->MobType == '1' ? 'Mobile' : ($row->MobType == '2' ? 'WhatsApp' : 'Mobile and WhatsApp');?></td>
												<td nowrap="nowrap"><?php echo $row->ScheduleDate ? date('M d Y',strtotime($row->ScheduleDate)) : 'Instant Message';?></td>
												
											</tr>
									<? }
									}else{ ?>
										<tr><td colspan="5"><strong>No Records found</strong></td></tr>
									<?php } ?>			    			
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
  </div>
</div>

<!--**********************************
   Content body end
   ***********************************-->
<? include "template$THEME/shop-footer-client.php";  ?>

<script type="text/javascript" charset="utf-8">

	 $(".sendType").change(function() {
	 
	   if ($(this).val() == 0) {
		   $('.scheduleDate').removeClass('d-none');
	   }
	   else {
		   $('.scheduleDate').addClass('d-none');
	   }
   });
   
    $(function() {
		$( ".datepicker" ).datepicker({ dateFormat: 'yy-mm-dd' });
	});

	$(document).ready(function() {
        // Event handler for keydown inside the textarea
        $('.noEnter').on('keydown', function(e) {
            // If Enter key is pressed (key code 13), prevent default behavior
            if (e.which === 13) {
                e.preventDefault();
            }
        });
    });
</script>
	