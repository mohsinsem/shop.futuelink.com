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

$rsCats = $objDBCD14->query("SELECT tbl_gf_users_packages_prices.* , tbl_gf_plans_packages_prices.Days, tbl_gf_plans_packages_prices.Title FROM tbl_gf_users_packages_prices JOIN tbl_gf_plans_packages_prices on tbl_gf_users_packages_prices.PackageId = tbl_gf_plans_packages_prices.Id WHERE tbl_gf_users_packages_prices.CustId = " . $userId);
$count = $objDBCD14->numRows($rsCats);

include 'bckdmenu.php'; ?>
			<div class="row">
				<div class="col-md-12">
                    <div class="form-group" align="right">
                        <input type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> value="Add Package" onclick="window.location.href='buycustpackage.php?userId=<? echo $userId; ?>'" class="btn yellow" />
                    </div>
				</div>
			</div>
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
                                    <i class="fa fa-reorder"></i>Customer Package History
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-advance table-hover">
                                    <thead>
                                    <tr>
                                        <th><strong>Package Name</strong></th>
										<th><strong>Price</strong></th>
										<th><strong>Days</strong></th>
										<th><strong>Purchase Date</strong></th>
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
                                            <tr>
                                                <td><span class="fs-15 mb-0 text-nowrap text-black"><? echo stripslashes($row->Title); ?></span>
												<td><span class="fs-15 mb-0 text-nowrap text-black">$<? echo stripslashes($row->Price); ?></span>
												<td><span class="fs-15 mb-0 text-nowrap text-black"><? echo stripslashes($row->Days); ?></span>
												<td><span class="text-black"><? echo date(' l, d M Y H:i A', strtotime($row->CreatedAt));?></span></td>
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