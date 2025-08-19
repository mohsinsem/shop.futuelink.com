<?
include 'header.php';
$strWhere = $fName = $lName = $uName = $txtlqry = $message = $email = '';
$strWhere .= ' AND ArchiveUser = 0';
$planId = '0';
$page_name = $_SERVER['PHP_SELF'];
if(!isset($start))
	$start = 0;

if(isset($_REQUEST["start"]))
	$start = $_REQUEST["start"];
$eu = ($start - 0);
$limit = 50;
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;
$gnrtKey = isset($_REQUEST['gnrtKey']) ? 1 : 0;
$cldFrm = isset($_REQUEST['cldFrm']) ? $_REQUEST['cldFrm'] : 0;
$userId = isset($_REQUEST['userId']) ? check_input($_REQUEST['userId'], $objDBCD14->dbh) : 0;

$userId = isset($_REQUEST['userId']) ? check_input($_REQUEST['userId'], $objDBCD14->dbh) : 0;

$rs = $objDBCD14->query("SELECT CategoryId, Category, DisableCategory FROM tbl_gf_category WHERE ArchivedCategory = '0' AND IsMerchantPanelOnly = '$userId' ORDER BY OrderBy");
$count = $objDBCD14->numRows($rs);


include 'bckdmenu.php'; ?>
			<div class="row">
				<div class="col-md-12">
					<? 
					$USER_ID_BTNS = $userId;
					if($USER_ID_BTNS > 0)
						include 'userbtns.php';	
					if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
					<form action="customers.php" class="horizontal-form" method="post" id="frm" name="frm">
                        
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i>Store Services
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-advance table-hover">
                                    <thead>
                                    <tr>
                                        <th><strong>Category Name</strong></th>
										<th><strong>Status</strong></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?
                                    if($count != 0)
                                    {
										$i = 0;
										$strUserIds = '0';
										$ARR_KEYS = getDataEncKeys($objDBCD14);
                                        while($row = $objDBCD14->fetchNextObject($rs))
                                        {
										
                                        ?>
                                            <tr>
                                                <td><span class="text-black text-nowrap"> <?php echo ($row->Category ? $row->Category : '-'); ?> </span></td>
										
												<td><span class="inline-text-tag badge badge<?php echo ($row->DisableCategory == 0 ? '-success' : '-danger'); ?>"> 
												<?php echo ($row->DisableCategory == 0 ? 'Enable' : 'Disable'); ?> </span></td>
												
                                            </tr>
											
                                    <?
                                            $i++;
                                        }
                                    }
                                    else
                                        echo "<tr><td colspan='8'>$BE_GNRL_9</td></tr>";
                                    if(isset($_REQUEST['du']) && $_REQUEST['du'] == '1')
										echo '<input type="hidden" name="du" value="1" />';
                                    ?>
                                        <input type="hidden" value="0" name="cldFrm" id="cldFrm" />
                                        <input type="hidden" value="<? echo $strUserIds; ?>" name="strUserIds" />
                                    </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </form>
				</div>
			</div>
			<!-- END PAGE CONTENT-->
		</div>
	</div>
	<!-- END CONTENT -->
</div>

<!-- END CONTAINER -->
<? include 'footer.php'; ?>