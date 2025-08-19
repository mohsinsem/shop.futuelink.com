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

$rsData = $objDBCD14->query("SELECT Ct.UserName , S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S , tbl_gf_customers Ct WHERE A.Id = B.StoreServiceId AND A.Status = S.Id  AND A.CustId = Ct.CustomerId AND Ct.CustomerId = '$userId' GROUP BY  A.Id ORDER BY A.Id DESC");
$count = $objDBCD14->numRows($rsData);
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
                                        <th><? echo $BE_PCK_HD_4; ?></th>
                                        <th><? echo 'Customer/Merchant'; ?></th>
                                        <th><? echo $BE_PCK_14; ?></th>
                                        <th><? echo 'Short Details'; ?></th>
                                        <th style="text-align:right;"><? echo 'Status'; ?> </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?
                                    if($count != 0)
                                    {
										$i = 0;
										$strUserIds = '0';
										$ARR_KEYS = getDataEncKeys($objDBCD14);
                                        while($row = $objDBCD14->fetchNextObject($rsData))
                                        {
											if($row->ServiceStatusId == '1') //pending
												$badgeColor =  'warning';
											else if($row->ServiceStatusId == '2') //Success
												$badgeColor =  'success';
											else if($row->ServiceStatusId == '3') //Cancel
												$badgeColor =  'danger';
                                        ?>
                                            <tr>
                                                <td class="highlight"><div class="success"></div><a href="javascript:void(0)"><? echo stripslashes($row->ServiceTitle);?>
												</a>
												</td>
												<td class="highlight">
													<a href="customer.php?id=<? echo $row->Id;?>"><? echo $row->UserName;?></a>
												</td>
												<td><? echo roundMe($row->Price);?></td>
                                                <td><? echo $row->ShortDetails;?></td>
                                                <td>
													<span class="badge badge-<? echo $badgeColor; ?>" style="border-radius: 0px !important; font-weight: 500;"><? echo $row->ServiceStatus; ?></span> 
												</td>
												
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