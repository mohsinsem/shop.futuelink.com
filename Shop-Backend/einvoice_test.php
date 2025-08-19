<?php
include 'header.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$userId = $pMethodId = $pStatusId = $unlockInvId = 0;
$credits = $transactionId = $comments = $message = '';
if($id > 0)
{
	$row = $objDBCD14->queryUniqueObject("SELECT A.CustomerId, PaymentMethod, PaymentStatus, TransactionId, A.Comments, PaymentDtTm, Currency, OrderPrice, Amount, ShippingAmount, 
						Fee, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, MerchantAccount,ShippingFName ,ShippingEmail,ShippingAddress,ShippingState,ShippingCity,ShippingZip,ShippingCountry,ShippingIp,BillingFName
								,BillingEmail,BillingAddress,BillingState,BillingCity,BillingZip,BillingCountry FROM tbl_gf_order_payments A, tbl_gf_customers B WHERE 
						A.CustomerId = B.CustomerId AND OrderPaymentId = '$id'");
	if (isset($row->CustomerId) && $row->CustomerId != '')
	{
		$pMethodId = $row->PaymentMethod;
		$pStatusId = $row->PaymentStatus;
		$transactionId = $row->TransactionId;
		$comments = stripslashes($row->Comments);
		$currency = $row->Currency;
		$paidDtTm = $row->PaymentDtTm;
		$oPrice = $row->OrderPrice;
		$amount = $row->Amount;
		$fee = $row->Fee;
		$shipping = $row->ShippingAmount;
		$unlockInvId = $row->UnlockInvoiceId;
		$unlockUName = $row->UnlockUserName;
		$unlockUEmail = $row->UnlockUserEmail;
		$merchant = $row->MerchantAccount;
		$shpFname = $row->ShippingFName;
		$shpEmail = $row->ShippingEmail;
		$shpAddress = $row->ShippingAddress;
		$shpState = $row->ShippingState;
		$shpCity = $row->ShippingCity;
		$shpZip = $row->ShippingZip;
		$shpCountry = $row->ShippingCountry;
	}
}
include 'bckdmenu.php'; ?>
			<div class="row">
				<div class="col-md-10">
					<h3 class="page-title"><? echo $BE_DB_ICON4; if($id > 0) echo " # $id"; ?></h3>
				</div>
				<div class="col-md-2" style="text-align:right;">
                    <a href="einvoices.php?frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" class="btn btn default"><span class="fa fa-angle-double-left"></span> Back To List</a>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
                    <div class="tabbable tabbable-custom boxless">
                        <ul class="nav nav-tabs">
                            <li class="active">
                                <a href="#tab_0" data-toggle="tab"><? echo $BE_LBL_380; ?></a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane active" id="tab_0">
                                <? include 'einvoice_tab_general.php'; ?>
                            </div>
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php include 'footer.php'; ?>
<script language="javascript" src="include/js/modules/einvoice_test.js?v=<?=rand_string('5');?>"></script>