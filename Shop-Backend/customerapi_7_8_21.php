<?
include 'header.php';
$message = $apiKey = $url = $returnURL = '';
$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;
$USER_ID_BTNS = $id;
$gnrtKey = isset($_REQUEST['gnrtKey']) ? 1 : 0;
if (isset($_POST['btnSave']))
{
	$apiKey = isset($_POST['txtAPIKey']) ? check_input($_POST['txtAPIKey'], $objDBCD14->dbh) : '';
	$url = isset($_POST['txtURL']) ? check_input($_POST['txtURL'], $objDBCD14->dbh) : '';
	$returnURL = isset($_POST['txtReturnURL']) ? check_input($_POST['txtReturnURL'], $objDBCD14->dbh) : '';
	$ARR_KEYS = getDataEncKeys($objDBCD14);
	$encAPIKey = encryptFormData($apiKey, $ARR_KEYS[0], $ARR_KEYS[1]);
	$objDBCD14->execute("UPDATE tbl_gf_customers SET SecretAPIKey = '$encAPIKey', SecretAPIKeyURL = '$url', ReturnURL = '$returnURL' WHERE CustomerId = '$id'");

	//========================================== ADDING LOGIN COUNTRIES ==========================================//
	if(isset($_POST['pMethods']))
	{
		$selectedIds = sizeof($_POST['pMethods']);
		$strData = '';
		for($k = 0; $k < $selectedIds; $k++)
		{
			if($k > 0)
				$strData .= ',';
			$strData .= "('$id', '".check_input($_POST['pMethods'][$k], $objDBCD14->dbh)."')";
		}
		$objDBCD14->execute("DELETE FROM tbl_gf_customer_payment_methods WHERE CustomerId = '$id'");
		if($strData != '')
		{
			$objDBCD14->execute("INSERT INTO tbl_gf_customer_payment_methods (CustomerId, PaymentMethodId) VALUES $strData");
		}
	}
	//========================================== ADDING LOGIN COUNTRIES ==========================================//
	
	$message = $BE_GNRL_11;
}
if($gnrtKey == '1')
{
	$apiKey = '';
	for ($i=0; $i<2; $i++)
	{
		$apiKey .= chr(rand(65,90)).chr(rand(48,57));
	}
	$apiKey .= '-';
	for ($i=0; $i<2; $i++)
	{
		$apiKey .= chr(rand(65,90)).chr(rand(48,57));
	}
	$apiKey .= '-';
	for ($i=0; $i<2; $i++)
	{
		$apiKey .= chr(rand(65,90)).chr(rand(48,57));
	}
	$apiKey .= '-';
	for ($i=0; $i<2; $i++)
	{
		$apiKey .= chr(rand(65,90)).chr(rand(48,57));
	}
	$apiKey .= '-';
	for ($i=0; $i<2; $i++)
	{
		$apiKey .= chr(rand(65,90)).chr(rand(48,57));
	}
}
else
{
	$row = $objDBCD14->queryUniqueObject("SELECT SecretAPIKey, SecretAPIKeyURL, ReturnURL FROM tbl_gf_customers WHERE CustomerId = '$id'");
	if(isset($row->SecretAPIKey) && $row->SecretAPIKey != '')
	{
		$ARR_KEYS = getDataEncKeys($objDBCD14);
		$apiKey = decryptFormData($row->SecretAPIKey, $ARR_KEYS[0], $ARR_KEYS[1]);
		$url = $row->SecretAPIKeyURL;
		$returnURL = $row->ReturnURL;
	}	
}

include 'bckdmenu.php'; ?>
			<div class="row">
				<div class="col-md-12">
					<h3 class="page-title"><? echo $BE_LBL_92; ?></h3>
				</div>
			</div>
			<div class="row">
				<div class="col-md-12">
					<?
					if($USER_ID_BTNS > 0)
						include 'userbtns.php';
                    if($message != '')
                         echo '<div class="alert alert-success">'.$message.'</div>'; ?>
					<div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i><? echo $BE_LBL_92; ?>
                            </div>
                        </div>
                        <div class="portlet-body form">
                            <form class="form-horizontal" name="frm" method="post" id="frm" action="customerapi.php">
								<div class="form-body">
                                    <div class="form-group">
                                        <label class="col-md-3 control-label"><? echo $BE_MR_20; ?>:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" readonly="readonly" required="required" name="txtAPIKey" id="txtAPIKey" value="<? echo($apiKey);?>" />
                                            <a href="customerapi.php?gnrtKey=1&id=<? echo $id;?>" style="text-decoration:underline;"><? echo $BE_LBL_41; ?></a>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">URL:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" maxlength="255" required="required" name="txtURL" id="txtURL" value="<? echo($url);?>" />
                                        </div>
                                        <span class="help-block">
                                            Example: http://example.com OR https://example.com
                                        </span>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Success/Return URL:*</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" required="required" maxlength="255" name="txtReturnURL" value="<? echo($returnURL);?>" />
                                        </div>
                                        <span class="help-block">
                                            Example: http://example.com/invoice.php OR https://example.com/invoice.php
                                        </span>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-md-3 control-label">Allow Payment Methods:*</label>
                                        <div class="col-md-4">
                                            <select multiple="multiple" class="multi-select" id="my_multi_select2" name="pMethods[]">
                                                <? FillSelectedList('SELECT PaymentMethodId AS Id, PaymentMethod AS Value FROM tbl_gf_payment_methods 
														WHERE DisablePaymentMethod = 0 ORDER BY PaymentMethod', "SELECT PaymentMethodId AS Id FROM tbl_gf_customer_payment_methods 
														WHERE CustomerId = '$id'", 'PaymentMethodId', $objDBCD14); ?>
                                            </select>                                                
	                                    </div>
                                    </div>
                                    
                                </div>
                                <div class="form-actions fluid">
                                    <div class="col-md-offset-3 col-md-9">
                                        <button type="submit" <?php if($IS_DEMO) echo 'disabled="disabled"';?> id="btnSave" name="btnSave" class="btn green"><? echo $BE_LBL_72; ?></button>
                                        <input type="hidden" name="id" value="<? echo $id;?>" />
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>
<? include 'footer.php'; ?>
<? include 'jscomponents.php'; ?>