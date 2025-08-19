<?
include 'header.php';
$message = '';
$type = isset($_REQUEST['type']) ? check_input($_REQUEST['type'], $objDBCD14->dbh) : 0;
$del = isset($_REQUEST['del']) ? 1 : 0;
if($del == '1' && !$IS_DEMO)
{
	$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
	$objDBCD14->query("DELETE FROM general_home_images WHERE Id = '$id'");
	$message = $BE_GNRL_12;
}
$rsNews = $objDBCD14->query("SELECT* FROM general_home_images ORDER BY Id ASC");
$count = $objDBCD14->numRows($rsNews);
include 'bckdmenu.php';
?>
			<div class="row">
				<div class="col-md-12">
                    <div class="form-group" align="right">
                        <input type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="<?php echo $BE_GNRL_14.' New'; ?>" onclick="window.location.href='thumb.php?type=<? echo $type;?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>'" class="btn yellow" />
                    </div>
				</div>
			</div>

			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
					<div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i>Thumb Images
                            </div>
                        </div>
						<div class="portlet-body">
							<div class="table-responsive">
								<table class="table table-striped table-bordered table-advance table-hover">
								<thead>
								<tr>
                                    <th nowrap="nowrap">Title</th>
                                    <th><? echo $BE_N_2; ?></th>
                                    <th>Thumb Image</th>
									<th></th>
									<th></th>
								</tr>
								</thead>
								<tbody>
								<?
                                if($count != 0)
                                {
									while($row = $objDBCD14->fetchNextObject($rsNews))
    	                            {
        	                        ?>
		                                <tr>
                                            <td><? echo stripslashes($row->Title);?></td>
                                            <td><? echo stripslashes($row->ShortDesc);?></td>
                                            <td>
												<?php if($row->Thumb){ ?>
													<img width="150" src="../uplds1/thumbs/<? echo $row->Thumb;?>"></img>
												<?php } ?>	
											</td>
                                            <td style="text-align:center" valign="middle">
                                            	<a href="thumb.php?id=<? echo $row->Id;?>&type=<? echo $type;?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" ><i class="fa fa-pencil"></i> </a>
											</td>
                                            <td style="text-align:center" valign="middle">
                                                <?php if($row->Type > 0){ ?>
													<a href="home_thumb_images.php?type=<? echo $type;?>&del=1&id=<? echo($row->Id); ?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" onclick="return confirm('<? echo $BE_LBL_32; ?>')"><i class="fa fa-trash-o"></i></a>
												<?php } ?>
											</td>
										</tr>
                                <? }?>
                                <? }else{ ?>
	                                <tr><td colspan="5"><strong><? echo $BE_GNRL_9; ?></strong></td></tr>
                                <? } ?>			    			
								</tbody>
								</table>
							</div>
						</div>
                    </div>

				</div>
			</div>
		</div>
	</div>
</div><? include 'footer.php'; ?>