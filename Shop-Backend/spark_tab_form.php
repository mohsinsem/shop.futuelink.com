<form class="form-horizontal" name="frm" method="post" id="frm" enctype="multipart/form-data">
					<div class="form-body">
						
						<div class="form-group">
							<label for="catType" class="col-md-3 control-label">Category:</label>
							<div class="col-md-9 radio-list">
								<label class="radio-inline">
								<input type="radio" name="catType" class="catType" value="1" checked />Groups </label>
								<label class="radio-inline">
								<input type="radio" name="catType" class="catType" value="2"  />Limited Emails </label>
							</div>
						</div>
						
						<div class="form-group groupsDiv">
							<label class="col-md-3 control-label"><? echo "Groups"; ?>:*</label>
							<div class="col-md-3">
								<select name="groupIds[]" id="groupId" class="form-control select2me" multiple>
									<option value=""> Select Group...</option>
									<option value="1"> Merchants </option>
									<option value="2"> Customers </option>
									<!-- <option value="3"> Newsletter Subscriptions</option> -->
								</select>
							</div>
						</div>
						<div class="form-group limitedEmails">
							<label class="col-md-3 control-label">Emails:*</label>
							<div class="col-md-5">
								<input type="text" value="<? echo($txtEmails);?>" name="txtEmails" class="form-control">
							</div>
							<label class="col-md-4 help-block">Ex: (developer@gmai.com,developer1@gmai.com)</label>
						</div>
						<div class="form-group">
							<label class="col-md-3 control-label">Subject:*</label>
							<div class="col-md-9">
								<input type="text" value="<? echo($txtSubject);?>" name="txtSubject" class="form-control">
							</div>
						</div>
						<div class="form-group">
							<label class="col-md-3 control-label">Email Purpose:*</label>
							<div class="col-md-3">
								<select name="typeId" id="typeId" class="form-control typeId">
									<option value=""> Select Type...</option>
									<option value="1"> General </option>
									<option value="2"> Store Advertisement </option>
									<option value="3"> Service Advertisement</option>
								</select>
							</div>
						</div>
						<div class="form-group">
							<label class="col-md-3 control-label">Email Templates:*</label>
							<div class="col-md-9">
								<select name="templateId" id="templateId" class="form-control">
									<option value=""> Select Email Template</option>
									<? while($row = $objDBCD14->fetchNextObject($rsTemplates1)){?>	
										<option value="<? echo $row->Id; ?>"> <? echo $row->Name; ?> </option>
									<? } ?>
								</select>
							</div>
						</div>
						<div class="form-group storeDiv">
							<label class="col-md-3 control-label">Store:*</label>
							<div class="col-md-9">
								<select name="storeId" id="storeId" class="form-control select2me storeId">
									<option value=""> Select Store Owner</option>
									<? while($row = $objDBCD14->fetchNextObject($rsStores)){?>	
										<option value="<? echo $row->CustomerId; ?>"> <? echo $row->MerchantName . ' ('. getDomainName() .'/web/'. $row->StoreConcatLink.')'; ?> </option>
									<? } ?>
								</select>
							</div>
						</div>
						<div class="form-group serviceDiv">
							<label class="col-md-3 control-label">Service:*</label>
							<div class="col-md-9">
								<select name="serviceIds[]" id="serviceId" class="form-control select2me serviceId" multiple >
									<option value=""> Select Service</option>
									<? while($row = $objDBCD14->fetchNextObject($rsServices)){?>	
										<option value="<? echo $row->Id; ?>"> <? echo $row->ServiceTitle .' ('.$row->StoreOwnerName.')'; ?> </option>
									<? } ?>
								</select>
							</div>
						</div>
						
						<div class="form-group">
							<label class="control-label col-md-3"><? echo $BE_CR_2; ?>:</label>
							<div class="col-md-9">
								<textarea class="form-control desc ckeditor" id="desc" name="txtDesc" rows="6"><? echo $desc; ?></textarea>
							</div>
						</div>
						<div class="form-group">
							<label for="txtBanner" class="col-md-3 control-label"><? echo $BE_LBL_58; ?>:</label>
							<div class="col-md-9">
								<input type="file" id="txtBanner" name="txtBanner">
								<p class="help-block">
									.jpg, .gif, .png
								</p>
							</div>
						</div>
						<div class="form-group scheduleDate d-none">
							<label class="col-md-3 control-label">Schedule Date:*</label>
							<div class="col-md-3">
								<input type="text" value="<? echo($scheduleDate);?>" name="scheduleDate" class="form-control" id="datepicker">
							</div>
							<div class="col-md-3">
								<select name="scheduleTime" id="scheduleTime" class="form-control">
									<? echo get_times(); ?>
								</select>	
							</div>
						</div>
						<div class="form-group">
							<label for="sendType" class="col-md-3 control-label">Type:</label>
							<div class="col-md-9 radio-list">
								<label class="radio-inline">
								<input type="radio" name="sendType" class="sendType" value="1" checked />Send Now </label>
								<label class="radio-inline">
								<input type="radio" name="sendType" class="sendType" value="0"  />Later </label>
							</div>
						</div>
					</div>
					<div class="form-actions fluid">
						<div class="col-md-offset-3 col-md-9">
							<button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green">Send Email</button>
						</div>
					</div>
				</form>
				<!-- END FORM-->
				
								
				<div class="portlet box blue">
					<div class="portlet-title">
						<div class="caption">
							<i class="fa fa-reorder"></i>Schedule Emails
						</div>
					</div>
					<div class="portlet-body">
						<div class="table-responsive">
							<table class="table table-striped table-bordered table-advance table-hover">
							<thead>
							<tr>
								<th><? echo 'Groups'; ?></th>
								<th><? echo 'Subject'; ?></th>
								<th><? echo 'Description'; ?></th>
								<th><? echo 'Date'; ?></th>
								<th><? echo 'Sent'; ?></th>
								<th>Action</th>
							</tr>
							</thead>
							<tbody>
							<?php
							if($schedules != 0)
							{
								while($row = $objDBCD14->fetchNextObject($rsSchedules))
								{
									
								// 1 Merchants, 2 Customers, 3 Newsletter Subscriptions
								$groups = '';

								if($row->Category == 2){
									
									// Check if the variable contains a comma
									if (strpos($row->Emails, ',') !== false) {
										$groupsExploded = explode(',', $row->Emails);
									} else {
										$groupsExploded = [$row->Emails]; // If no comma, treat the variable as a single item array
									}

									foreach ($groupsExploded as $singleGrp) {
										$groups .= '<li>'.$singleGrp.'</li>';
									}

								}
								else{
									// Check if the variable contains a comma
									if (strpos($row->GroupIds, ',') !== false) {
										$groupsExploded = explode(',', $row->GroupIds);
									} else {
										$groupsExploded = [$row->GroupIds]; // If no comma, treat the variable as a single item array
									}

									foreach ($groupsExploded as $singleGrp) {
										$groups .= '<li>';
										if ($singleGrp == 1) {
											$groups .= 'Merchants';
										} elseif ($singleGrp == 2) {
											$groups .= 'Customers';
										} elseif ($singleGrp == 3) {
											$groups .= 'Newsletter Subscriptions';
										}
										$groups .= '</li>';
									}
								}
								


								$banner = '';
								if($row->Banner){
									$banner = '<img alt="Banner Image" src="../'."$UPLOAD_FOLDER$THEME".'/'.$row->Banner.'" style="border:0;width: 100%;max-height: 200px;" />';
								}
								
								?>
									<tr>
										<td>
										<ul>
											<? echo $groups; ?>
										</ul>
										</td>
										<td nowrap="nowrap"><?php echo stripslashes($row->Subject);?></td>
										<td><?php echo stripslashes($row->Description);?></td>
										<td nowrap="nowrap"><?php echo $row->ScheduleDate ? date('M d Y',strtotime($row->ScheduleDate)) : '';?></td>
										<td><?php echo $row->IsSent == '1' ? 'Yes' : 'No';?></td>
										<? if(!$IS_DEMO) { ?>
											<td style="text-align:center" valign="middle">
												<a href="spark_email.php?id=<? echo $id;?>&del=1&schId=<?php echo($row->UniqueId); ?>#tab_99" onclick="return confirm('<?php echo $BE_LBL_32; ?>')"><i class="fa fa-trash-o"></i></a></td>
										<? } ?>
									</tr>
							<? }
							}else{ ?>
								<tr><td colspan="6"><strong><?php echo $BE_GNRL_9; ?></strong></td></tr>
							<?php } ?>			    			
							</tbody>
							</table>
						</div>
					</div>
				</div>