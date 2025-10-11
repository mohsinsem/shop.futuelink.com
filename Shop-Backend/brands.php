<?php
include 'header.php';
$iFrm = isset($_REQUEST['iFrm']) ? check_input($_REQUEST['iFrm'], $objDBCD14->dbh) : 0;
$dc = isset($_REQUEST['dc']) ? check_input($_REQUEST['dc'], $objDBCD14->dbh) : 0;
$categoryId = isset($_REQUEST['categoryId']) ? check_input($_REQUEST['categoryId'], $objDBCD14->dbh) : 0;
$tblName = 'tbl_gf_category_brands';
$strWhere = '';


$rsCatInfo = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_category WHERE CategoryId = '$categoryId'");

$rsCats = $objDBCD14->query("SELECT * FROM $tblName WHERE CatId = '$categoryId' $strWhere ORDER BY OrderBy");
$count = $objDBCD14->numRows($rsCats);
include 'bckdmenu.php';
$qryString = explode ('&dc', $QUERY_STRING);
if(isset($qryString[0]) && $qryString[0] != '')
	$QUERY_STRING = $qryString[0];
?>
			<div class="row">
                <div class="col-md-12">
					<h2>Brands for <strong><? echo $rsCatInfo->Category; ?></strong></h2>
                    <div class="form-group" align="right">
						
						<a class="btn blue"  href="categories.php<? echo '?iFrm='.$_GET['iFrm'].'&frmId='.$_GET['frmId'].'&fTypeId='.$_GET['fTypeId'];?>">Back</a>
						
                        <input type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="<?php echo 'Add Brand'; ?>" onclick="window.location.href='brand.php?id=0&<? echo $QUERY_STRING; ?>'" class="btn blue" />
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
                                <i class="fa fa-reorder"></i><?php echo 'Brands'; ?>
                            </div>
                        </div>
						<div class="portlet-body">
							<div class="table-responsive">
                                <input type="hidden" name="hw" id="hw" value="7" />
                                <input type="hidden" name="fs" id="fs" value="<? echo $fs; ?>" />
                                <input type="hidden" name="i" id="i" value="14" />
                                <input type="hidden" name="ctId" id="ctId" value="<? echo $categoryId; ?>" />
								<table class="table table-striped table-bordered table-advance table-hover">
								<thead>
								<tr>
                                    <th><?php echo 'Brand'; ?></th>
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
                                            <tr id="listItem_<? echo $row->BrandId; ?>">
                                                <td><a href="brand.php?id=<?php echo $row->BrandId;?>&<? echo $QUERY_STRING; ?>"><?php echo stripslashes($row->BrandName);?></a></td>
												
                                                <td><?php echo $row->IsDisable == '1' ? 'Yes' : 'No';?></td>
                                                <td style="text-align:center" valign="middle">
                                                    <a href="brand.php?id=<?php echo $row->BrandId;?>&<? echo $QUERY_STRING; ?>" ><i class="fa fa-pencil"></i> </a>
												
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
<script language="javascript" src="include/js/modules/brands.js?v=<?=filemtime('include/js/modules/brands.js');?>"></script>