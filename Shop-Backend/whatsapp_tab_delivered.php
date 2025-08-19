
	<div class="portlet box blue">
		<div class="portlet-title">
			<div class="caption">
				<i class="fa fa-reorder"></i>Delivered Messages
			</div>
		</div>
		<div class="portlet-body">
			<div class="table-responsive">
				<table class="table table-striped table-bordered table-advance table-hover">
				<thead>
				<tr>
					<th><? echo 'Groups'; ?></th>
					<th><? echo 'Description'; ?></th>
					<th><? echo 'Type'; ?></th>
					<th><? echo 'Date'; ?></th>
					<th>Action</th>
				</tr>
				</thead>
				<tbody>
				<?php

				if($schedulesDeliv != 0)
				{
					while($row = $objDBCD14->fetchNextObject($rsSchedulesDeliv))
					{
					// 1 Merchants, 2 Customers, 3 Newsletter Subscriptions
					$groups = '';
					$groupsExploded = explode(',',$row->GroupIds);
					
					foreach($groupsExploded as $singleGrp){
						$groups .='<li>';
						if($singleGrp == 1){
							$groups .= 'Merchants';
						}
						elseif($singleGrp == 2){
							$groups .= 'Customers';
						}
						elseif($singleGrp == 3){
							$groups .= 'Newsletter Subscriptions';
						}
						elseif($singleGrp == 4){
							$groups .= 'Custom Number';
						}
						$groups .='</li>';
					}
					
					?>
						<tr>
							<td>
							<ul>
								<? echo $groups; ?>
							</ul>
							</td>
							<td><?php echo stripslashes($row->Description);?></td>
							<td><?php echo $row->MobType == '1' ? 'Mobile' : ($row->MobType == '2' ? 'WhatsApp' : 'Mobile and WhatsApp');?></td>
							<td nowrap="nowrap"><?php echo $row->ScheduleDate ? date('M d Y',strtotime($row->ScheduleDate)) : '';?></td>
							<? if(!$IS_DEMO) { ?>
								<td style="text-align:center" valign="middle">
									<a href="inform_message.php?id=<? echo $id;?>&del=1&schId=<?php echo($row->UniqueId); ?>#tab_99" onclick="return confirm('<?php echo $BE_LBL_32; ?>')"><i class="fa fa-trash-o"></i></a></td>
							<? } ?>
						</tr>
				<? }
				}else{ ?>
					<tr><td colspan="5"><strong><?php echo $BE_GNRL_9; ?></strong></td></tr>
				<?php } ?>			    			
				</tbody>
				</table>
			</div>
		</div>
	</div>