<?
include 'header.php';
$eu=0;
if(!isset($start))
	$start = 0;

if(isset($_REQUEST["start"]))
	$start = $_REQUEST["start"];

$eu = ($start - 0);
$limit = 50;
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;

$message = $product = $email = $strWhere = $messageError = '';

$isMerchantPanelOnly = 0;
if(isset($_REQUEST['fTypeId']) && $_REQUEST['fTypeId'] == 25){
	$isMerchantPanelOnly = 1;
	//$iFrm = 4;
}

if($_SESSION['IsAdmin'] == 0 && $_SESSION['AdminUserName'] != 'admin@gsmsalman.com'){
	//$strWhere .= " AND EmpId = '".$_SESSION['PMNT_WB_BckId']."'";
}
$del = isset($_REQUEST['del']) ? 1 : 0;
$dis = isset($_REQUEST['dis']) ? $_REQUEST['dis'] : 0;
$cldFrm = isset($_REQUEST['cldFrm']) ? $_REQUEST['cldFrm'] : 0;
$categoryId = isset($_REQUEST['categoryId']) ? check_input($_REQUEST['categoryId'], $objDBCD14->dbh) : 0;
$ftrd = isset($_REQUEST['ftrd']) ? check_input($_REQUEST['ftrd'], $objDBCD14->dbh) : 0;

if($categoryId != '0')
{
	$strWhere .= " AND CategoryId = '$categoryId'";
	$txtlqry .= "&categoryId=$categoryId";
}
if(isset($_REQUEST['userId']) && $_REQUEST['userId'] != '')
{
	$userId = trim(check_input($_REQUEST['userId'], $objDBCD14->dbh));
	if($userId != '')
	{
		$strWhere .= " AND A.CustId = $userId";
	}
}
if(isset($_REQUEST['txtProduct']) && $_REQUEST['txtProduct'] != '')
{
	$product = trim(check_input($_REQUEST['txtProduct'], $objDBCD14->dbh));
	if($product != '')
	{
		$strWhere .= " AND A.ServiceTitle LIKE '%$product%'";
		$txtlqry .= "&txtProduct=$product";
	}
}
if(isset($_REQUEST['txtEmail']) && $_REQUEST['txtEmail'] != '')
{
	$email = trim(check_input($_REQUEST['txtEmail'], $objDBCD14->dbh));
	if($email != '')
	{
		$strWhere .= " AND Ct.UserName LIKE '%$email%'";
		$txtlqry .= "&txtEmail=$email";
	}
}
if(isset($_REQUEST['statusId']) && $_REQUEST['statusId'] != '')
{
	$statusId = trim(check_input($_REQUEST['statusId'], $objDBCD14->dbh));
	if($statusId != '' && $statusId != 0)
	{
		$strWhere .= " AND A.Status = '$statusId%'";
		$txtlqry .= "&txtStatus=$statusId";
	}
}
$arr = getEmailDetails($objDBCD14);
// Product Status
$chkProds 	= isset($_POST['chkProds']) ? $_POST['chkProds'] : '';
if($chkProds)
{
	$messageEmail = 'Service status has been changed.';
	
	// Send Email to Admin
	$emailMsg = '<p style="background:#0097da; margin-bottom:0px; margin-left:0px; margin-right:0px; margin-top:0px; padding:15px; color: #fff; "> 
	'.$messageEmail.' <br />
	
	<div style="background:#ffffff;border-radius:3px;border:1px solid #eaeaea;line-height:18px;margin: 25px 0px;padding:10px 20px">
	<table width="98%" cellspacing="0" cellpadding="0" border="0">
		<tbody>
			<tr>
			  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
				 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Service Name:</p>
			  </td>
			  <td valign="top" align="left">
				 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">#TITLE</p>
			  </td>
		   </tr>
		   <tr>
			  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
				 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Price:</p>
			  </td>
			  <td valign="top" align="left">
				 <p style="padding: 0; margin: 0 0 15px 0; color: #1a1a1a; font: normal 13px Arial,Helvetica,sans-serif; line-height: 20px">#PRICE $</p>
			  </td>
		   </tr>
		   <tr>
			  <td width="160" valign="top" align="left" style="font: bold 13px/20px Arial,Helvetica,sans-serif">
				 <p style="padding: 0; margin: 0 0 15px 0; color: #8c8c8c; display: inline-block; width: 85%">Status</p>
			  </td>
			  <td valign="top" align="left">
				 <p style="padding: 0; margin: 0 0 15px 0; color: #COLOR#; font: bold 14px Arial,Helvetica,sans-serif; line-height: 20px">#MSG</p>
			  </td>
		   </tr>
		</tbody>
	</table>
	</div>';
	
	$statusProductsId = trim(check_input($_REQUEST['statusProducts'], $objDBCD14->dbh));
	
	if($statusProductsId > 0){
		foreach($chkProds as $chkProd){
			
			$objDBCD14->execute("UPDATE tbl_gf_store_services SET Status = '".$statusProductsId."' WHERE Id = '".$chkProd."'");
			
			$color = '#1EAAE7';
			if($statusProductsId == 2){
				$color = '#37ba32';
				$messageEmail = ' Approved ';
			}
			else if($statusProductsId == 3){
				$color = '#FF2E2E';
				$messageEmail = ' Rejected ';
			}
			
			$rsSingleService = $objDBCD14->queryUniqueObject("SELECT Ct.UserName , Ct.FirstName, Ct.LastName , A.Price, A.Status , A.ServiceTitle, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S , tbl_gf_customers Ct WHERE A.Id = B.StoreServiceId AND A.Status = S.Id  AND A.CustId = Ct.CustomerId ");
			
			
			$name = $rsSingleService->FirstName . ' ' . $rsSingleService->LastName;
			$emailMsg = str_replace(array('#TITLE','#PRICE','#COLOR#','#MSG'),array($rsSingleService->ServiceTitle,number_format($rsSingleService->Price,2),$color,$messageEmail),$emailMsg);
			
			// Send Email
			//$rsSingleService->UserName;
			//sendGeneralEmail('ahmedjavedsw15@gmail.com', $arr[0], $arr[1], $name, 'Store Service Status Changed '.$arr[2], '', $emailMsg, $objDBCD14);
			sendGeneralEmail($rsSingleService->UserName, $arr[0], $arr[1], $name, 'Store Service Status Changed '.$arr[2], '', $emailMsg, $objDBCD14);
		}
		
		$message = 'Operation has been completed successfully!';
	}
	else{
		$messageError = 'Please Select Status';
	}
}
/*
if($del == '1')
{
	$prodId = isset($_REQUEST['prodId']) ? check_input($_REQUEST['prodId'], $objDBCD14->dbh) : 0;
	deleteProduct($prodId, $objDBCD14);
	$message = $BE_GNRL_12;
}
*/

$rsData = $objDBCD14->query("SELECT Ct.UserName , S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S , tbl_gf_customers Ct WHERE A.Id = B.StoreServiceId AND A.Status = S.Id  AND A.CustId = Ct.CustomerId $strWhere GROUP BY  A.Id ORDER BY A.Id DESC");
$count = $objDBCD14->numRows($rsData);
include 'bckdmenu.php';

?>

			
			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; 
					 
					 if($messageError != '')
                         echo '<div class="alert alert-danger">'.$messageError.'</div>'; 
					 
					 ?>
					<form class="horizontal-form" method="post" id="frm" name="frm" action="store_services.php<? echo ($_REQUEST['userId'] != '' ? '?userId='.$_REQUEST['userId'] : '')?>">
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i><? echo 'Store Services'; ?>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-responsive">
                                    <div class="row">
                                        <div class="col-md-3">
											<!--
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_LBL_219; ?></label>
                                                <select name="categoryId" id="categoryId" class="form-control select2me" data-placeholder="<? echo $BE_LBL_256; ?>">
                                                    <option value="0"><? echo $BE_LBL_255; ?></option>
						                                <? FillCombo($categoryId, "SELECT CategoryId AS Id, Category AS Value FROM tbl_gf_category WHERE DisableCategory = 0 AND IsMerchantPanelOnly = '1' ORDER BY OrderBy, Category", $objDBCD14); ?>
                                                </select>
                                            </div>
											-->
											
											<div class="form-group">
                                                <label class="control-label"><? echo 'Status'; ?></label>
                                                <select name="statusId" id="statusId" class="form-control" data-placeholder="<? echo $BE_LBL_256; ?>">
                                                    <option value="0"><? echo 'Select Status'; ?></option>
						                                <? FillCombo($statusId, "SELECT Id AS Id, ServiceStatus AS Value FROM tbl_gf_store_services_status ORDER BY ServiceStatus", $objDBCD14); ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Service Name'; ?></label>
                                                <input type="text" name="txtProduct" class="form-control" value="<? echo $product;?>" />
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Email'; ?></label>
                                                <input type="text" name="txtEmail" class="form-control" value="<? echo $email;?>" />
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label class="control-label">&nbsp;&nbsp;</label>
                                                <button style="margin-top: 25px;" type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn purple" onclick="setValue('0');document.getElementById('frm').submit();"><? echo $BE_GNRL_BTN_1; ?></button>
                                            </div>
                                        </div>
                                    </div>
									<?
                                    if($count != 0)
                                    {
                                        $rsProdsPgr = $objDBCD14->query("SELECT Ct.UserName , S.Id as 'ServiceStatusId' , S.ServiceStatus, A.* FROM tbl_gf_store_services A, tbl_gf_store_services_cat B , tbl_gf_store_services_status S , tbl_gf_customers Ct WHERE A.Id = B.StoreServiceId AND A.Status = S.Id  AND A.CustId = Ct.CustomerId $strWhere GROUP BY  A.Id ORDER BY A.Id ");
                                        $totalRows = $objDBCD14->numRows($rsProdsPgr);
                                        if($totalRows > $limit)
                                            doPages($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next);
                                    }
                                    ?>
									<!--
                                    <div class="col-md-12">
                                        <div class="form-group" align="right">
                                            <label class="control-label">&nbsp;</label><br />
	                                        <input type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="Show Disabled Products" onclick="document.getElementById('dis').value = '1';setValue('0');" class="btn red" name="btnSubmit" />
                                            <input type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="Show Enabled Products" onclick="document.getElementById('dis').value = '0';setValue('0');" class="btn blue" name="btnSubmit" />
                                            <input type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="<? echo $BE_LBL_72; ?>" onclick="setValue('1');" class="btn green" name="btnSubmit" />
                                        </div>
                                    </div>
									-->
									
									<div class="row" style=" background: #efeeee; padding-top: 10px; margin: 0px; margin-bottom: 10px; ">
										<label class="col-md-4 control-label text-right">
											Please Select checkbox and apply changes
										</label>
										<div class="col-md-5">
											<select class="form-control" id="" name="statusProducts">
												  <option value="">Select Status</option>
												  <? FillCombo($statusId, "SELECT Id AS Id, ServiceStatus AS Value FROM tbl_gf_store_services_status ORDER BY ServiceStatus", $objDBCD14); ?>
											</select>
										</div>
										<div class="col-md-3">
											<div class="form-group">
												<button  type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn yellow" onclick="setValue('2');document.getElementById('frm').submit();">Apply changes to selected</button>
											</div>
										</div>
									</div>
									
                                    <table class="table table-striped table-bordered table-advance table-hover">
                                    <thead>
                                    <tr>
                                        <th><? echo $BE_PCK_HD_4; ?></th>
                                        <th><? echo 'Customer/Merchant'; ?></th>
                                        <th><? echo $BE_PCK_14; ?></th>
                                        <th><? echo 'Short Details'; ?></th>
                                        
                                        <th style="text-align:right;"><? echo 'Admin Status'; ?> </th>
                                        <!-- <th style="text-align:right;"><? echo ''; ?> </th> -->
                                        <th><input type="checkbox" id="chkSelect" name="chkSelect" onClick="selectAllChxBxs('chkSelect', 'chkProds', <? echo $count; ?>);" value="true">
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?
									$strCurrPacks = 0;
                                    if($count != 0)
                                    {
                                        $i = 0;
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
												<? if(!$IS_DEMO) { ?>
                                                    <!--
													<td style="text-align:center" valign="middle" width="5%">
                                                        <a href="store_product.php?id=<? echo($row->Id); ?>"><i class="fa fa-pencil"></i></a>
                                                    </td>
													-->
												<? } ?>
                                                <td align="center">
                                                    <input type="checkbox" id="chkProds<? echo $i; ?>" name="chkProds[]" value="<? print $row->Id; ?>"  />
                                                </td>
                                            </tr>
                                    <?
                                            $i++;
                                        }
                                    }
                                    else
                                        echo "<tr><td colspan='11'>$BE_GNRL_9</td></tr>";
                                    ?>
                                        <input type="hidden" value="0" name="cldFrm" id="cldFrm" />
                                    </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<? include 'footer.php'; ?>
<script>
function validate(cldFrm)
{
	var totalCodes = <? echo $count; ?>;
	//alert(totalCodes);
	var searchType = 1;
	var strIds = '';
	var ctrlName = 'chkProds';
	
	for(var i=0; i<totalCodes; i++)
	{
		//alert(ctrlName+i);
		if(document.getElementById(ctrlName+i).checked)
		{
			arr = document.getElementById(ctrlName+i).value;
			strIds += ',' + arr;
		}
	}
	
	if(strIds == '0')
	{
		alert('Please select a record!');
		return false;
	}
	/* if(cldFrm == 0)
		return strIds;
	else
		return true; */
}
function setValue(i)
{
	document.getElementById('cldFrm').value = i;
}
</script>