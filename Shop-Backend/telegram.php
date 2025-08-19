<?
include 'header.php';
$strWhere = '';
$fName = '';
$lName = '';
$uName = '';
$message = '';
$roleId = 0;
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;

if(isset($_POST['btnSubmit']) && isset($_SESSION['PMNT_WB_BckId']))
{
	$linkPayment 	= isset($_REQUEST['linkPayment']) ? check_input($_REQUEST['linkPayment'], $objDBCD14->dbh) : 0;
	$otherWebs 		= isset($_REQUEST['otherWebs']) ? check_input($_REQUEST['otherWebs'], $objDBCD14->dbh) : 0;
	$checkoutOrders = isset($_REQUEST['checkoutOrders']) ? check_input($_REQUEST['checkoutOrders'], $objDBCD14->dbh) : 0;
	$merchantStores = isset($_REQUEST['merchantStores']) ? check_input($_REQUEST['merchantStores'], $objDBCD14->dbh) : 0;
	$payout 		= isset($_REQUEST['payout']) ? check_input($_REQUEST['payout'], $objDBCD14->dbh) : 0;
	$newRegistration 		= isset($_REQUEST['newRegistration']) ? check_input($_REQUEST['newRegistration'], $objDBCD14->dbh) : 0;
	$newTicket 		= isset($_REQUEST['newTicket']) ? check_input($_REQUEST['newTicket'], $objDBCD14->dbh) : 0;
	$dailyReport 	= isset($_REQUEST['dailyReport']) ? check_input($_REQUEST['dailyReport'], $objDBCD14->dbh) : 0;
	$chatId 	= isset($_REQUEST['chatId']) ? check_input($_REQUEST['chatId'], $objDBCD14->dbh) : '';
	
	$objDBCD14->execute("UPDATE tbl_gf_admin SET LinkPayments = ".$linkPayment.", OtherWebs = ".$otherWebs.", CheckoutOrders = ".$checkoutOrders.", MerchantStoreOrder = ".$merchantStores.", Payout = ".$payout.", NewRegistration = ".$newRegistration." , NewTicket = ".$newTicket." , DailyReport = ".$dailyReport.", ChatId = ".$chatId." WHERE AdminId = $id");
	
	$message = $BE_GNRL_11;	
}


$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_admin WHERE AdminId = '$id'");
include 'bckdmenu.php'; ?>
			<!-- BEGIN PAGE HEADER-->
			<div class="row">
				<div class="col-md-12">
					<!-- BEGIN PAGE TITLE & BREADCRUMB-->
					<h3 class="page-title"><?php echo $row->FirstName . '  ' . $row->LastName . ' - ' . $row->AdminUserName; ?></h3>
				</div>
			</div>
			<!-- END PAGE HEADER-->
			<!-- BEGIN PAGE CONTENT-->
			<div class="row">
				<div class="col-md-12">
					<? if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
					<form class="horizontal-form" method="post" id="frm" name="frm">
                        <div class="portlet box blue">
                            <div class="portlet-title">
                                <div class="caption">
                                    <i class="fa fa-reorder"></i>Telegram Notifications
                                </div>
                            </div>
                            <div class="portlet-body">
                                <div class="table-responsive">
									<label>Please add Telegram Chat ID</label>
									<input class="form-control" type="text" name="chatId" value="<?php echo $row->ChatId; ?>" style="margin-bottom: 10px; width: 300px;">

                                    <table class="table table-striped table-bordered table-advance table-hover">
                                    <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th class="text-center">Allow Notification</th>
                                    </tr>
                                    </thead>
                                    <tbody>
										<tr>
											<td>Links Payments</td>
											<td align="center">
												<div class="checker" id="uniform-chkUsers0"><span><input type="checkbox" id="allowNotification" name="linkPayment" <?php echo ($row->LinkPayments == 1 ? 'checked' : ''); ?> value="1"></span></div>
											</td>
										</tr>
										<tr>
											<td>Other Webs Payments</td>
											<td align="center">
												<div class="checker" id="uniform-chkUsers0"><span><input type="checkbox" id="allowNotification" name="otherWebs" <?php echo ($row->OtherWebs == 1 ? 'checked' : ''); ?> value="1"></span></div>
											</td>
										</tr>
										<tr>
											<td>Checkout Orders</td>
											<td align="center">
												<div class="checker" id="uniform-chkUsers0"><span><input type="checkbox" id="allowNotification" name="checkoutOrders" <?php echo ($row->CheckoutOrders == 1 ? 'checked' : ''); ?> value="1"></span></div>
											</td>
										</tr>
										<tr>
											<td>Merchant Store Orders</td>
											<td align="center">
												<div class="checker" id="uniform-chkUsers0"><span><input type="checkbox" id="allowNotification" name="merchantStores" <?php echo ($row->MerchantStoreOrder == 1 ? 'checked' : ''); ?> value="1"></span></div>
											</td>
										</tr>
										<tr>
											<td>Payout</td>
											<td align="center">
												<div class="checker" id="uniform-chkUsers0"><span><input type="checkbox" id="allowNotification" name="payout" <?php echo ($row->Payout == 1 ? 'checked' : ''); ?> value="1"></span></div>
											</td>
										</tr>
										<tr>
											<td>New Registration</td>
											<td align="center">
												<div class="checker" id="uniform-chkUsers0"><span><input type="checkbox" id="allowNotification" name="newRegistration" <?php echo ($row->NewRegistration == 1 ? 'checked' : ''); ?> value="1"></span></div>
											</td>
										</tr>
										<tr>
											<td>New Ticket</td>
											<td align="center">
												<div class="checker" id="uniform-chkUsers0"><span><input type="checkbox" id="allowNotification" <?php echo ($row->NewTicket == 1 ? 'checked' : ''); ?> name="newTicket" value="1"></span></div>
											</td>
										</tr>
										<tr>
											<td>Daily report</td>
											<td align="center">
												<div class="checker" id="uniform-chkUsers0"><span><input type="checkbox" id="allowNotification" <?php echo ($row->DailyReport == 1 ? 'checked' : ''); ?> name="dailyReport" value="1"></span></div>
											</td>
										</tr>
										<tr>
											<td class="text-right" colspan="2">
												<button type="submit" name="btnSubmit" class="btn green float-right">Update</button>
											</td>
										</tr>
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