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
$limit = 75;
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;
$gnrtKey = isset($_REQUEST['gnrtKey']) ? 1 : 0;
$cldFrm = isset($_REQUEST['cldFrm']) ? $_REQUEST['cldFrm'] : 0;
$userId = isset($_REQUEST['userId']) ? check_input($_REQUEST['userId'], $objDBCD14->dbh) : 0;
if($userId > 0)
{
	$strWhere .= " AND CustomerId = '$userId'";
	$txtlqry .= "&userId=$userId";
}
if(isset($_REQUEST['du']) && $_REQUEST['du'] == '1')
{
	$strWhere .= " AND DisableUser = 1";
	$txtlqry .= "&du=1";
}
$del = isset($_REQUEST['del']) ? 1 : 0;
if($del == '1')
{
	$ids = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
	//deleteCustomer($ids, $objDBCD14);
	// Make it Arcieve
	$objDBCD14->execute("UPDATE tbl_gf_customers SET DisableUser = 1 , ArchiveUser = 1 WHERE CustomerId = $ids");
	$message = str_replace('delete','archive',$BE_GNRL_12);
}
if(isset($_POST['btnSubmit']) && isset($_SESSION['PMNT_WB_BckId']) && $cldFrm == '1')
{
	$userIds = isset($_POST['chkUsers']) ? $_POST['chkUsers'] : 0;
	$selectedUsers = '0';
	if(is_array($userIds))
		$selectedUsers = implode(",", $userIds);
	$allUserIds = isset($_POST['strUserIds']) ? check_input($_POST['strUserIds'], $objDBCD14->dbh) : 0;
	if($allUserIds != '0')
	{
		$objDBCD14->execute("UPDATE tbl_gf_customers SET DisableUser = 0 WHERE CustomerId IN ($allUserIds)");
		$objDBCD14->execute("UPDATE tbl_gf_customers SET DisableUser = 1 WHERE CustomerId IN ($selectedUsers)");
	}
	$message = $BE_GNRL_11;	
}

if(isset($_REQUEST['txtFName']) && $_REQUEST['txtFName'] != '')
{
	$fName = trim(check_input($_REQUEST['txtFName'], $objDBCD14->dbh));
	if($fName != '')
	{
		$strWhere .= " AND FirstName LIKE '%".$fName."%'";
		$txtlqry .= "&txtFName=$fName";
	}
}
if(isset($_REQUEST['txtLName']) && $_REQUEST['txtLName'] != '')
{
	$lName = trim(check_input($_REQUEST['txtLName'], $objDBCD14->dbh));
	if($lName != '')
	{
		$strWhere .= " AND LastName LIKE '%".$lName."%'";
		$txtlqry .= "&txtLName=$lName";
	}
}
if(isset($_REQUEST['txtUName']) && $_REQUEST['txtUName'] != '')
{
	$uName = trim(check_input($_REQUEST['txtUName'], $objDBCD14->dbh));
	if($uName != '')
	{
		$strWhere .= " AND UserName LIKE '%".$uName."%'";
		$txtlqry .= "&txtUName=$uName";
	}
}
if(isset($_REQUEST['planId']) && $_REQUEST['planId'] != '0')
{
	$planId = check_input($_REQUEST['planId'], $objDBCD14->dbh);
	$strWhere .= " AND A.PricePlanId = '$planId'";
	$txtlqry .= "&planId=$planId";
}

if(isset($_REQUEST['pMethodId']) && $_REQUEST['pMethodId'] != '0')
{
	$pMethodId = check_input($_REQUEST['pMethodId'], $objDBCD14->dbh);
	$strWhere .= " AND CPM.PaymentMethodId = '$pMethodId'";
	$txtlqry .= "&pMethodId=$pMethodId";
}

$rsCats2 = $objDBCD14->query("SELECT IsSumSubVerified,A.CustomerId, UserName, CONCAT(A.FirstName, ' ', A.LastName) AS Name, Phone, DisableUser, Phone, City, PricePlan, MerchantAccount, Balance , uk.PackageId, uk.Price as PkgPrice, uk.CreatedAt as PkgDate, pk.title as PckgName, pk.Days FROM tbl_gf_customers A LEFT JOIN tbl_gf_customer_payment_methods CPM ON (A.CustomerId = CPM.CustomerId) LEFT JOIN tbl_gf_price_plans C ON (A.PricePlanId = C.PricePlanId) LEFT JOIN tbl_gf_users_packages_prices uk ON (A.CustomerId = uk.CustId) LEFT JOIN tbl_gf_plans_packages_prices pk ON (pk.Id = uk.PackageId)  WHERE (1) $strWhere GROUP BY uk.CustId, A.CustomerId ORDER BY A.CustomerId,uk.Id  DESC LIMIT $eu, $limit");
$count2 = $objDBCD14->numRows($rsCats2);

$totalBalance = '';
$balance2 = '';
if($count2 != 0)
{
	$ARR_KEYS2 = getDataEncKeys($objDBCD14);
    while($row2 = $objDBCD14->fetchNextObject($rsCats2))
    {
		if($row2->Balance != '')
		{
			$balance2 = roundMe(decryptFormData($row2->Balance, $ARR_KEYS2[0], $ARR_KEYS2[1]));
			$totalBalance = $totalBalance+$balance2;
		}
    }
}

$rsCats = $objDBCD14->query("SELECT IsSumSubVerified,A.IsOtpVerified,A.CustomerId, UserName, CONCAT(A.FirstName, ' ', A.LastName) AS Name, Phone, DisableUser, Phone, City, PricePlan, MerchantAccount, Balance , uk.PackageId, uk.Price as PkgPrice, uk.CreatedAt as PkgDate, pk.title as PckgName, pk.Days FROM tbl_gf_customers A LEFT JOIN tbl_gf_customer_payment_methods CPM ON (A.CustomerId = CPM.CustomerId) LEFT JOIN tbl_gf_price_plans C ON (A.PricePlanId = C.PricePlanId) LEFT JOIN tbl_gf_users_packages_prices uk ON (A.CustomerId = uk.CustId) LEFT JOIN tbl_gf_plans_packages_prices pk ON (pk.Id = uk.PackageId)  WHERE (1) $strWhere GROUP BY uk.CustId, A.CustomerId ORDER BY A.CustomerId,uk.Id  DESC LIMIT $eu, $limit");

$count = $objDBCD14->numRows($rsCats);

include 'bckdmenu.php'; ?>

<style>
       .notVerified td {
            background: #d84a3812 !important;
        } 
</style>    
			<div class="row">
				<div class="col-md-12">
                    <div class="form-group" align="right">
                        <input type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="Add a Customer" onclick="window.location.href='customer.php'" class="btn yellow" />
                    </div>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
					<form action="customers.php" class="horizontal-form" method="post" id="frm" name="frm">
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i><? echo $BE_GNRL_BTN_1.' '.$BE_LBL_850; ?>
                                </div>
                                <div class="tools">
                                    <a href="javascript:;" class="collapse"></a>
                                </div>
                            </div>
                            <div class="portlet-body form">
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_USR_4; ?></label>
                                                <input type="text" placeholder="Enter First Name" name="txtFName" value="<? echo($fName);?>" class="form-control">
                                            </div>
                                        </div>
                                        <!--/span-->
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_USR_5; ?></label>
                                                <input type="text" name="txtLName" placeholder="Enter Last Name" value="<? echo($lName);?>" class="form-control">
                                            </div>
                                        </div>
                                        <!--/span-->
                                    </div>
                                    <!--/row-->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_LBL_345; ?></label>
                                                <input type="text" name="txtUName" placeholder="Enter Username" value="<? echo($uName);?>" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_LBL_18; ?></label>
                                                <select name="planId" id="planId" class="form-control select2me" data-placeholder="<? echo $BE_LBL_272; ?>">
                                                    <option value="0"><? echo $BE_LBL_272; ?></option>
                                                    <? FillCombo($planId, 'SELECT PricePlanId AS Id, PricePlan AS Value FROM tbl_gf_price_plans WHERE DisablePricePlan = 0 ORDER BY PricePlan', $objDBCD14); ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <!--/row-->
                                    <div class="row">
										<div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo $BE_PM_5; ?></label>
                                                <select name="pMethodId" class="form-control select2me" data-placeholder="<? echo $BE_LBL_256; ?>">
                                                    <option value="0"><? echo $BE_LBL_256; ?></option>
                                                    <? FillCombo($pMethodId, 'SELECT PaymentMethodId AS Id, PaymentMethod AS Value FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 ORDER BY PaymentMethod', $objDBCD14); ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-actions right">
                                    <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green" onclick="setValue('0');"><? echo $BE_GNRL_BTN_1; ?></button>
                                </div>
                            </div>
                        </div>
    
						<?
                        if($count != 0)
                        {
                            $rsCats3 = $objDBCD14->query("SELECT A.CustomerId FROM tbl_gf_customers A LEFT JOIN tbl_gf_customer_payment_methods CPM ON (A.CustomerId = CPM.CustomerId) WHERE (1) $strWhere GROUP BY A.CustomerId ORDER BY A.CustomerId DESC");
                            $totalRows = $count2 = $objDBCD14->numRows($rsCats3);;
                            if($totalRows > $limit)
                                doPages($page_name, $back, $start, $txtlqry, $totalRows, $limit, $eu, $pLast, $thisp, $next);
                        }
                        ?>
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i><? echo $BE_LBL_850; ?>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-responsive">
                                    <p align="right">
                                        
                                        <a href="javasript:void(0)" class="btn blue"><?php echo 'Total Balance: $' .$totalBalance; ?></a>
                                        
                                        <input type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="<? echo $BE_LBL_664; ?>" class="btn blue" onClick="window.location.href = 'downloadusers.php?i=2<? echo $txtlqry; ?>'" />
                                        <input type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="<? echo $BE_LBL_309; ?>" onClick="setValue('1');" class="btn green" name="btnSubmit" />
										
                                        
										<!--
										<a href="withdraw_customers.php" class="btn yellow" >Withdrawal</a>
                                        
										
										<input <?php //if($IS_DEMO) echo 'disabled="disabled"';?> type="button" value="<? //echo $BE_GNRL_13; ?>" class="btn red" onClick="deleteUsers();" />
										-->
                                    </p>
                                    <table class="table table-striped table-bordered table-advance table-hover">
                                    <thead>
                                    <tr>
                                        <th><? echo $BE_LBL_345; ?></th>
                                        <th><? echo $BE_USR_9; ?></th>
                                        <th>Balance</th>
                                        <th><? echo $BE_USR_6; ?></th>
                                        <th>City</th>
                                        <th><? echo $BE_LBL_18; ?></th>
                                        <th></th>
                                        <th></th>
                                        <th>Action</th>
										<!--
                                        <th style="text-align:center"><input type="checkbox" id="chkSelect" name="chkSelect" onClick="selectAllChxBxs('chkSelect', 'chkUsers', <? echo $count; ?>);">
                                        </th>
										-->
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?
                                    if($count != 0)
                                    {
										$i = 0;
										$strUserIds = '0';
										$ARR_KEYS = getDataEncKeys($objDBCD14);
                                        while($row = $objDBCD14->fetchNextObject($rsCats))
                                        {
											$strUserIds .= ','.$row->CustomerId;
											$fontColor = '';
											$balance = '-';
                                            $otpVerified = ''; 
                                            
                                            if($row->IsOtpVerified != '1')
                                                $otpVerified = 'notVerified';

											if($row->DisableUser == '1')
												$fontColor = ' style="color:grey;"';
											if($row->Balance != '')
											{
												$balance = '<b>$'.roundMe(decryptFormData($row->Balance, $ARR_KEYS[0], $ARR_KEYS[1])).'</b>';
											}
											
                                            $sumsubVerified = '<i class="fa fa-times" aria-hidden="true" style="color: red;" title="SumSub Not verified"></i>';
                                            if($row->IsSumSubVerified == 1)
                                                $sumsubVerified = '<i class="fa fa-check" aria-hidden="true" style="color: green;" title="SumSub verified"></i>';


											$PckgName = '';
											if($row->PkgDate){												
												$dt1 = strtotime(date('Y-m-d')); //Enter your first date
												$dt2 = strtotime(date('Y-m-d',strtotime($row->PkgDate))); //Enter your second date
												$daysLeft =  $row->Days - abs(($dt1 - $dt2) / (60 * 60 * 24));
												
												if($daysLeft > 0){ 
													$PckgName = $row->PckgName;
												}
											}
											
                                        ?>
                                            <tr class="<? echo $otpVerified; ?>">
                                                <td class="highlight"><div class="success"></div><a style="text-decoration:underline;" href="customer.php?id=<? echo $row->CustomerId; ?>">
                                                    <? 
                                                        echo $sumsubVerified . '&nbsp &nbsp';

                                                        echo stripslashes($row->UserName);
                                                        if($row->IsOtpVerified != '1'){
                                                    ?>
                                                        <img src="img/otp_not_verified.png" style="width: 23px; margin-left: 20px; float: right" title="OTP not Verified"></img>
                                                    <? }  
                                                    
                                                    
                                                    ?>
                                                    </a></td>
                                                <td><a class="showPayTabCustomerLink" style="color: #000;" data-id="<? echo stripslashes(base64_encode($row->CustomerId.'|'.$row->Name));?>" data-name="<? echo stripslashes($row->Name);?>" href="javascript:void(0);"><? echo stripslashes($row->Name) ;?></a> 
												<? if($PckgName){ ?>
													<sup class="" style="background: #4d90fe;padding: 2px;color: #fff;"><? echo stripslashes($PckgName); ?></sup></td>
                                                <? } ?>
												<td><? echo $balance;?></td>
                                                <td><? echo stripslashes($row->Phone);?></td>
                                                <td><? echo stripslashes($row->City);?></td>
                                                <td><? echo $row->PricePlan == '' ? '-' : stripslashes($row->PricePlan); ?></td>
                                                <td style="text-align:center" valign="middle"><a href="eorders.php?cId=<? echo $row->CustomerId;?>" class="btn default btn-xs blue"><? echo $BE_DB_ICON2;?></a></td>
                                                <td style="text-align:center" valign="middle" nowrap="nowrap">
													
													<a title="Edit Customer Details" href="customer.php?id=<? echo $row->CustomerId ;?>"<i class="fa fa-pencil"></i></a>&nbsp;
													<a title="Customer Statement" href="customerstatement.php?userId=<? echo $row->CustomerId;?>"><i class="fa fa-usd"></i></a>&nbsp;
													<a title="Add/Rebate Credits" href="customercredits.php?userId=<? echo $row->CustomerId;?>"><i class="fa fa-money"></i></a>&nbsp;
													<a title="Merchant API" href="customerapi.php?id=<? echo($row->CustomerId);?>"><i class="fa fa-cog"></i></a>
                                                   <a title="Overview" href="overview.php?id=<? echo($row->CustomerId);?>"><i class="fa fa-info-circle"></i></a>
                                                    
                                                </td>
                                                <td align="center" style="display: flex; ">
													
                                                    <input type="checkbox" id="chkUsers<? echo $i; ?>" name="chkUsers[]" value="<? echo $row->CustomerId; ?>" <? if($row->DisableUser == '1') echo 'checked'; ?> /> &nbsp
													<a  onClick="deleteSingleUser('<? echo $row->CustomerId; ?>','<? echo stripslashes($row->Name);?>');" href="javascript:void(0)" class="btn default btn-xs red deleteSingleUser">Archive</a>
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


<!-- Modal Generate Link -->
<div class="modal fade" id="showModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- END CONTAINER -->
<? include 'footer.php'; ?>
<script>
function setValue(i)
{
	document.getElementById('cldFrm').value = i;
}
function deleteSingleUser(id,name)
{
	if(id)
	{
		if(confirm('<?php echo "Are you sure you want to archive '+name+' user ?"; ?>'))
			window.location.href = 'customers.php?id='+id+'&del=1&start=<? echo $start.$txtlqry; ?>';
	}
}
function deleteUsers()
{
	var strIds = validate();
	if(strIds != false)
	{
		if(confirm('<?php echo $BE_LBL_150; ?>'))
			window.location.href = 'customers.php?id='+strIds+'&del=1&start=<? echo $start.$txtlqry; ?>';
	}
}
function validate(cldFrm)
{
	var totalUsers = <? echo $count; ?>;
	var strIds = '0';
	for(var i = 0; i < totalUsers; i++)
	{
		if(document.getElementById('chkUsers'+i).checked)
		{
			strIds += ',' + document.getElementById('chkUsers'+i).value;
		}
	}
	if(strIds == '0')
	{
		alert('<? echo $BE_LBL_53; ?>');
		return false;
	}
	else
		return strIds;
}

$(document).ready(function(){
	
	var url = "<?php echo $actual_link = "https://$_SERVER[HTTP_HOST]"; ?>";
	
    $(document).on('click','a.showPayTabCustomerLink',function (){
        var id = $(this).attr('data-id');
        var name = $(this).attr('data-name');
		var link = url+'/paytabs_payments/getCustomerPayments.php?text='+id;
		$('#showModal').modal('show');
		$('.modal-title').html('Customer ' +name);
		$('.modal-body').html('<h4>Link: <a href="'+link+'">'+link+' </a></h4>');
		$('.modal-body').html('<input type="text" value="'+link+'" id="myInput" class="form-control"> <button onclick="myFunction()" class="btn btn-primary" style="margin-top: 11px;">Copy text</button>');
		
    });
});	
function myFunction() {
  /* Get the text field */
  var copyText = document.getElementById("myInput");

  /* Select the text field */
  copyText.select();
  copyText.setSelectionRange(0, 99999); /* For mobile devices */

  /* Copy the text inside the text field */
  document.execCommand("copy");

  /* Alert the copied text */
  alert("Copied the text: " + copyText.value);
}
</script>