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
if(isset($_REQUEST['txtProduct']) && $_REQUEST['txtProduct'] != '')
{
	$name =$_REQUEST['txtProduct'];
	$objDBCD14->execute("INSERT INTO `tbl_gf_goods` (ServiceTitle) VALUES ('$name')");
	$message = $BE_GNRL_11;
}

if(isset($_REQUEST['delete_id']) && $_REQUEST['delete_id'] != '')
{
	$prodId = isset($_REQUEST['delete_id']) ? check_input($_REQUEST['delete_id'], $objDBCD14->dbh) : 0;

	$objDBCD14->execute("DELETE FROM tbl_gf_goods WHERE Id = ".$prodId);
	$message = 'Service has been deleted.';
}


$rsData = $objDBCD14->query("SELECT * FROM tbl_gf_goods ORDER BY Id DESC");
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
					<form class="horizontal-form" method="post" id="frm" name="frm" action="">
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i><? echo 'Goods/ Services'; ?>
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-responsive">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="control-label"><? echo 'Service Name'; ?></label>
                                                <input type="text" name="txtProduct" class="form-control" required />
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label class="control-label">&nbsp;&nbsp;</label>
                                                <button style="margin-top: 25px;" type="submit" class="btn purple"> Add </button>
                                            </div>
                                        </div>
                                    </div>
									
                                    <table class="table table-striped table-bordered table-advance table-hover">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th><? echo $BE_PCK_HD_4; ?></th>
										<th>Action</th>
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
                                        ?>
                                            <tr>
												<td><? echo $i+1; ?></td>
                                                <td class="highlight">
													<? echo stripslashes($row->ServiceTitle);?>
												</td>
												<td style="" valign="middle" nowrap="nowrap">
													<a class="deleteGoods" data-id="<?= $row->Id ?>" href="javascript:void(0)">
														<i class="fa fa-trash-o"></i>
													</a>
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
$(document).on('click', '.deleteGoods', function () {
    let id = $(this).data('id');

    if (confirm('Are you sure you want to delete this item?')) {
        $.ajax({
            url: window.location.href, // sends request to same page
            type: 'POST',
            data: { delete_id: id },
            success: function (response) {
                // Optional: show toast or success message
				//alert('Service has been deleted successfully.')
                location.reload(); // Reload the page after successful delete
            },
            error: function () {
                alert('Error deleting item.');
            }
        });
    }
});
</script>