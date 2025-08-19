<div class="row">
	<div class="col-md-12">
		<div class="form-group" align="right">
			
			<input type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="Add New" onclick="window.location.href='spark_template.php?frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>'" class="btn yellow" />
		</div>
	</div>
</div>

<div class="portlet box blue">
	<div class="portlet-title">
		<div class="caption">
			<i class="fa fa-reorder"></i>Templates
		</div>
	</div>
	<div class="portlet-body">
		<div class="table-responsive">
			<table class="table table-striped table-bordered table-advance table-hover">
			<thead>
			<tr>
				<th><? echo 'Name'; ?></th>
				<th><? echo 'Description'; ?></th>
				<th><? echo 'Sample'; ?></th>
				<th>Action</th>
			</tr>
			</thead>
			<tbody>
			<?php
			if($templates != 0)
			{
				while($row = $objDBCD14->fetchNextObject($rsTemplates))
				{
				?>
					<tr>
						<td nowrap="nowrap"><?php echo stripslashes($row->Name);?></td>
						<td><?php echo stripslashes($row->Description);?></td>
						<td>
						<? if($row->Sample){ ?>
							<a target="_blank" href="img/<?php echo stripslashes($row->Sample);?>">
								<img style="width: 120px; " src="img/<?php echo stripslashes($row->Sample);?>">
							</a>
						<? } ?>	
						</td>
						 <td style="text-align:center" valign="middle" width="5%">
							<a href="spark_template.php?id=<? echo($row->Id); ?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>"><i class="fa fa-pencil"></i></a>
						</td>
					</tr>
			<? }
			}else{ ?>
				<tr><td colspan="2"><strong><?php echo $BE_GNRL_9; ?></strong></td></tr>
			<?php } ?>			    			
			</tbody>
			</table>
		</div>
	</div>
</div>	