<?php
include 'header.php';
$userId = isset($_REQUEST['userId']) ? check_input($_REQUEST['userId'], $objDBCD14->dbh) : 0;
$strWhere = $dtFrom = $dtTo = $type = $email = '';
$txtlqry = "&userId=".$userId;

$type = 1;

$strWhere .= " WHERE CU.Balance != '' AND MerchantAccount = 1 ";
$txtlqry .= "&type=1";


$page_name = $_SERVER['PHP_SELF'];
if(!isset($start)){
	$start = 0;
}
if(isset($_REQUEST["start"])){
	$start = $_REQUEST["start"];
}
$eu = ($start - 0);
$limit = 50;
$thisp = $eu + $limit;
$back = $eu - $limit;
$next = $eu + $limit;

$qry = "SELECT CU.Balance , CU.UserName, CU.FirstName, CU.LastName, CU.Phone, CU.Address FROM `tbl_gf_customers` as CU $strWhere LIMIT 100";

$rsHistory = $objDBCD14->query($qry);

$ARR_KEYS = getDataEncKeys($objDBCD14);									
$customArrayBalance = array();
$totalSum = 0;
while($row = $objDBCD14->fetchNextObject($rsHistory))
{	
	/* if($row->Balance != '')
		{
			$row->balanceCustom = '<b>$'.roundMe(decryptFormData($row->Balance, $ARR_KEYS[0], $ARR_KEYS[1])).'</b>';
		}
	*/
	$row->customBalance = roundMe(decryptFormData($row->Balance, $ARR_KEYS[0], $ARR_KEYS[1]));
	if($row->customBalance > 0){
		$customArrayBalance[] = $row;
		$totalSum+=$row->customBalance;
	}	
}

$price = array_column($customArrayBalance, 'customBalance');
array_multisort($price, SORT_DESC, $customArrayBalance);

include 'bckdmenu.php';
?>
			<div class="row">
				<div class="col-md-10">
					<h3 class="page-title">Top Merchants by Balance</h3>
				</div>
			</div>
			<?
			
			$USER_ID_BTNS = $userId;
			if($USER_ID_BTNS > 0)
				include 'userbtns.php';
            ?>
			<div class="row">
				<div class="col-md-12">
                    <div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i>Top Merchants by Balance 
                            </div>
                        </div>
                        <div class="portlet-body">
							<a href="javasript:void(0)" class="btn blue pull-right">Total Balance: $<?php echo roundMe($totalSum); ?></a>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-advance table-hover">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Balance</th>
                                    <th>Phone</th>
                                    <th>Address</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?
									$k = 1;
                                    foreach($customArrayBalance as $row)
                                    {	
										if($row->customBalance != '')
										{
											$balance = '<b>$'.roundMe($row->customBalance).'</b>';
										}
                                    ?>
                                        <tr>
                                            <td><?php echo $k; ?></td>
                                            <td><?php echo stripslashes($row->FirstName . ' ' . $row->LastName); ?></td>
                                            <td><?php echo stripslashes($row->UserName); ?></td>
                                            <td><?php echo $balance; ?></td>
                                            <td><?php echo stripslashes($row->Phone); ?></td>
                                            <td><?php echo stripslashes($row->Address); ?></td>
                                        </tr>
                                <?
									$k++;
                                    }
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
<? include 'jscomponents.php'; ?>

<script>
	function exportMoneyOutStatement()
	{
		var totalRecords = <? echo $count; ?>;
		
		window.location.href='exportmoneyoutstatementall.php?<? echo trim($txtlqry,'&'); ?>';
	}
</script>