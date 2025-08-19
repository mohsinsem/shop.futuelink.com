<?php
include 'header.php';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$cat_id_record = $message = $date = $productTitle = $price = $costPrice = $supplier = $timeTaken = $existingImage = $existingImageB = $description = $message = $weight = $shortDesc = '';
$status = $showHome = $signal = $featuredProduct = $shipping = $isHot = $isNew = $onSale = $categoryId = 0;

$message = '';
/* echo "<pre>";
print_r($_SESSION['AdminRoleId']);
exit; */

$userId = isset($_REQUEST['userId']) ? check_input($_REQUEST['userId'], $objDBCD14->dbh) : 0;
$pckgId = isset($_POST['pckgId']) ? check_input($_POST['pckgId'], $objDBCD14->dbh) : '';
$pmId = isset($_POST['pmId']) ? check_input($_POST['pmId'], $objDBCD14->dbh) : '';
$desc = isset($_POST['txtDescription']) ? check_input($_POST['txtDescription'], $objDBCD14->dbh) : '';


if($pckgId){
	
	$rowCust = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_customers WHERE CustomerId = '$userId'");
	$rowPckg = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_plans_packages_prices WHERE Id = '$pckgId'");
	$rowMethod = $objDBCD14->queryUniqueObject("SELECT PaymentMethod FROM tbl_gf_payment_methods WHERE PaymentMethodId = '$pmId'");
	
	$fName = $shpFname = $rowCust->FirstName;
	$lName = $rowCust->LastName;
	$userEmail = $shpEmail = $rowCust->UserName;
	$shpAddress = $rowCust->Address;
	$shpState = $rowCust->State;
	$shpCity = $rowCust->City;
	$shpZip = $rowCust->Zip;
	$shpCountry = $rowCust->Country;
	$paymentMethod = $pmId;
    $paymentStatus = 2;
	$id = $rowCust->CustomerId;
	$price = $amount = $rowPckg->Price;
	$isStore = $amount = $rowPckg->IsStore;
	$noOfServices = $rowPckg->NoOfServices;
	$transactionID = date('YHis');
	$dtTm = setDtTmWRTYourCountry($objDBCD14);
	$PAYMENT_METHOD = $rowMethod->PaymentMethod;
	
	$objDBCD14->execute("INSERT INTO tbl_gf_order_payments (OrderPrice, Amount, FirstName, LastName, Email, PaymentMethod, PaymentDtTm, Currency, PaymentStatus,CustomerId,TransactionId,PayerEmail,Fee,ShippingFName,ShippingEmail,ShippingAddress,ShippingState,ShippingCity,ShippingZip,ShippingCountry,IsPckgPurchase) VALUES ('$price', '$price', '$fName', '$lName', '$userEmail', '$paymentMethod', '$dtTm', 'USD', '$paymentStatus', '$id', '$transactionID','$shpEmail','$percentage','$shpFname','$shpEmail','$shpAddress','$shpState','$shpCity','$shpZip','$shpCountry','$pckgId')");
	$invId = $objDBCD14->lastInsertedId();
	
	
	
	$ARR_KEYS = getDataEncKeys($objDBCD14);
    $userBalance = 0;
    if (isset($rowCust->Balance) && $rowCust->Balance != '')
    {
	   // user balance
	 $userBalance = decryptFormData($rowCust->Balance, $ARR_KEYS[0], $ARR_KEYS[1]);
    }
	   
	$cmnts = 'Package added ' . $rowPckg->Title . ' By ' . $_SESSION['AdminName'];
	$objDBCD14->execute("INSERT INTO tbl_gf_customer_statement SET CustomerId = '$id', Credits = '$price', Description = '$desc', 
   			HistoryDtTm = '$dtTm', CreditsLeft = '$userBalance', Comments = '$cmnts', Fee = '0'");
  
	
	$arr = getEmailDetails($objDBCD14);
	//invoiceEmail($arr[4], 'Admin', $invId, $price, $amount, $_SESSION['CurrencyAbb'], $currDtTm, $PAYMENT_METHOD, $objDBCD14, 8, $BACKEND_FOLDER);
	$arr = getEmailDetails($objDBCD14);
	packageOrder($invId,$arr,$objDBCD14);

	$objDBCD14->execute("INSERT INTO tbl_gf_users_packages_prices (PackageId, CustId, Price, InvId,IsStore) VALUES ('$pckgId', '$id', '$amount', '$invId', '$isStore')");
	
	$objDBCD14->execute("UPDATE tbl_gf_customers SET StoreNoOfProductsCanAdd = StoreNoOfProductsCanAdd + '$noOfServices' WHERE CustomerId = '$id'");
	
	$message = 'Package has been added.';
}
				
$rsData = $objDBCD14->query("SELECT * FROM tbl_gf_plans_packages_prices ORDER BY Price ASC");

$rsPMethods = $objDBCD14->query("SELECT PaymentMethodId, PaymentMethod, Fee, Vat, Description, PayMethodTypeId, PayImage FROM tbl_gf_payment_methods WHERE DisablePaymentMethod = 0 AND IsWithDraw = 1");
include 'bckdmenu.php';
?>

<style>
	.d-none{
		display: none;
	}
</style>
<!-- BEGIN PAGE HEADER-->
			<div class="row">
				<div class="col-md-10">
					<h3 class="page-title">
						<? echo $id == '0' ? 'Add Customer Package' : 'Edit Customer Package - '.$productTitle; ?>
                    </h3>
				</div>
				<div class="col-md-2" style="text-align:right;">
                    <a href="customerpckg.php?userId=<? echo $userId;?>" class="btn btn default"><span class="fa fa-angle-double-left"></span> Back To List</a>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<?
					$USER_ID_BTNS = $userId;
					if($USER_ID_BTNS > 0)
						include 'userbtns.php';		
                    if($message != '')
                    	echo '<div class="alert alert-success">'.$message.'</div>';
					?>
                    <div class="tabbable tabbable-custom boxless">
                        <ul class="nav nav-tabs">
                            <li class="active">
                                <a href="#tab_0" data-toggle="tab"><? echo $BE_LBL_380; ?></a>
                            </li>
                        </ul>
						<form action="" method="POST">
                        <div class="tab-content" style="background-color: #fff;">
                            <div class="tab-pane active" id="tab_0">
								<input type="hidden" id="id" name="id" value="<? echo($id); ?>">
								
								
                                <div class="form-group">
									<label class="col-md-3 control-label"  style=""><? echo $BE_MR_26; ?>:*</label>
									<div class="col-md-9">
									<select class="form-control" name="pckgId" id="pckgId" required >
										<option value="">Please select package</option>	
										<?
										$i = 0;
                                        while($row = $objDBCD14->fetchNextObject($rsData))
                                        {
											$type = $row->IsStore == 1 ? ' (Store Package)' : ' (Trading Package)';
                                        ?>
											<option value="<? echo $row->Id; ?>"><? echo $row->Title . ' - Price: ' . $row->Price . '$ - Days: ' . $row->Days . ' ' . $type; ?></option>	
										<? } ?>
									</select>
									</div>
								<br/>
								</div>
								<br/>
                                <div class="form-group">
									<label class="col-md-3 control-label"  style=""><? echo 'Payment Method'; ?>:*</label>
									<div class="col-md-9">
									<select class="form-control" name="pmId" id="pmId"  required >
										<option value="">Please select payment method</option>	
										<?
										$details = $selected = '';
										while($row = $objDBCD14->fetchNextObject($rsPMethods))
										{ 
										?>
											<option value="<? echo $row->PaymentMethodId; ?>"><? echo $row->PaymentMethod; ?></option>	
										<? } ?>
									</select>
									</div>
								<br/>
								</div>
								 <div class="form-group" style="padding-top: 10px;">
									<label class="control-label col-md-3"><? echo 'Statement/Comments'; ?>:</label>
									<div class="col-md-9">
										<textarea class="form-control" name="txtDescription" rows="6"><? echo $description; ?></textarea>
									</div>
								</div>
								
								 <div class="form-group">
									<div class="col-md-offset-6 col-md-6">
										<br/>
										<button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn green"><? echo $BE_LBL_72; ?></button>
									</div>
								</div>
								
                            </div>
                        </div>
						</form>
                    </div>
				</div>
			</div>
			<!-- END PAGE CONTENT-->
		</div>
	</div>
	<!-- END CONTENT -->
</div>
<!-- END CONTAINER -->
<? include 'footer.php'; ?>
<script>
$("#chkSignal").change(function(event){
    if (this.checked){
        $('.bgColor').removeClass('d-none');
    } else {
         $('.bgColor').addClass('d-none');
    }
});

$( function() {
    $( "#datepicker" ).datepicker();
  } );
</script>
<script type="text/javascript" src="../assets/plugins/ckeditor/ckeditor.js"></script>
<? include 'jscomponents.php'; ?>