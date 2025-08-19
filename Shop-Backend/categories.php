<?php
include 'header.php';
$iFrm = isset($_REQUEST['iFrm']) ? check_input($_REQUEST['iFrm'], $objDBCD14->dbh) : 0;
$dc = isset($_REQUEST['dc']) ? check_input($_REQUEST['dc'], $objDBCD14->dbh) : 0;
$fs = isset($_REQUEST['fs']) ? check_input($_REQUEST['fs'], $objDBCD14->dbh) : 0;
$tblName = 'tbl_gf_package_category';
$strWhere = '';
if($iFrm == '1')
{
	$tblName = 'tbl_gf_log_package_category';
}
else if($iFrm == '2'){
	$tblName = 'tbl_gf_category';
	//$strWhere = ' AND IsMerchantPanelOnly = 0';
}
else if($iFrm == '4'){
	$tblName = 'tbl_gf_category';
	//$strWhere = ' AND IsMerchantPanelOnly = 1';
}
	
else if($iFrm == '3')
	$tblName = 'tbl_gf_home_ecategory';
else
{
	$strWhere = " AND SL3BF = '$fs'";
}
if($dc == '0')
	$strWhere .= ' AND DisableCategory = 0';
$rsCats = $objDBCD14->query("SELECT CategoryId, Category, DisableCategory,IsMerchantPanelOnly FROM $tblName WHERE ArchivedCategory = '0' $strWhere ORDER BY OrderBy");
$count = $objDBCD14->numRows($rsCats);
include 'bckdmenu.php';
$qryString = explode ('&dc', $QUERY_STRING);
if(isset($qryString[0]) && $qryString[0] != '')
	$QUERY_STRING = $qryString[0];
?>
			<? 
			if($iFrm == '1')
				include 'serverservices_header.php';
			else if($iFrm == '0')
				include 'services_header.php';
			?>
			<div class="row">
                <div class="col-md-12">
                    <div class="form-group" align="right">
                        <input type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="<?php echo $BE_GNRL_14.' a '.$BE_CAT_1; ?>" onclick="window.location.href='category.php?id=0&<? echo $QUERY_STRING; ?>'" class="btn blue" />
                        <!--
                        <input type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="Show Disabled Categories" onclick="window.location.href='<? echo $CURRENT_PAGE.'?'.$QUERY_STRING; ?>&dc=1'" class="btn purple" name="btnSubmit" />
                        <input type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="Hide Disabled Categories" onclick="window.location.href='<? echo $CURRENT_PAGE.'?'.$QUERY_STRING; ?>&dc=0'" class="btn green" name="btnSubmit" />-->
                    </div>
                </div>
				<div class="col-md-12">
					<div id="dvMsg" style="display:none;" class="alert alert-success"></div>
					<div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i><?php echo $BE_CAT_HD_1; ?>
                            </div>
                        </div>
						<div class="portlet-body">
							<div class="table-responsive">
                                <input type="hidden" name="hw" id="hw" value="<? echo $iFrm; ?>" />
                                <input type="hidden" name="fs" id="fs" value="<? echo $fs; ?>" />
								<table class="table table-striped table-bordered table-advance table-hover">
								<thead>
								<tr>
                                    <th><?php echo $BE_CAT_1; ?></th>
									<? 
                                    if($iFrm == '3')
                                    	echo '<th>&nbsp;</th>';
                                    ?>
                                    <th><?php echo 'Show Merchant Panel'; ?></th>
                                    <th><?php echo $BE_GNRL_3; ?></th>
									<th></th>
								</tr>
								</thead>
								<tbody id="sortableLst">
									<?php
                                    if($count != 0)
                                    {
                                        $i = 1;
                                        while($row = $objDBCD14->fetchNextObject($rsCats))
                                        {
                                        ?>
                                            <tr id="listItem_<? echo $row->CategoryId; ?>">
                                                <td><i class="fa fa-sort"></i> &nbsp;&nbsp;<a href="category.php?id=<?php echo $row->CategoryId;?>&<? echo $QUERY_STRING; ?>"><?php echo stripslashes($row->Category);?></a></td>
												<? 
                                                if($iFrm == '3')
                                                {
                                                ?>
                                                    <td style="text-align:center" valign="middle">
                                                        <a style="text-decoration:underline" href="assignproducts.php?categoryId=<? echo $row->CategoryId;?>&category=<? echo $row->Category;?>&<? echo $QUERY_STRING; ?>">Assign Products</a>
                                                    </td>
                                                <?	
                                                }
                                                ?>
                                                <td><?php echo $row->IsMerchantPanelOnly == '1' ? 'Yes' : 'No';?></td>
                                                <td><?php echo $row->DisableCategory == '1' ? 'Yes' : 'No';?></td>
                                                <td style="text-align:center" valign="middle">
                                                    <a href="category.php?id=<?php echo $row->CategoryId;?>&<? echo $QUERY_STRING; ?>" ><i class="fa fa-pencil"></i> </a>
													
													<a style="text-decoration:underline" href="brands.php?categoryId=<? echo $row->CategoryId.'&iFrm='.$_GET['iFrm'].'&frmId='.$_GET['frmId'].'&fTypeId='.$_GET['fTypeId'];?>">Brands</a>
                                                </td>
                                            </tr>
                                        <?
                                            $i++;
                                        }
                                    }
                                    else
                                        echo "<tr><td colspan='4'>$BE_GNRL_9</td></tr>";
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
<script type="text/javascript" src="../assets/sortable/jquery-ui-1.7.1.custom.min.js"></script>
<script language="javascript" src="include/js/modules/categories.js?v=<?=filemtime('include/js/modules/categories.js');?>"></script>