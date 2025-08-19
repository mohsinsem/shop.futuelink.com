<?
	$dUser = 0;
	$rwUN = $objDBCD14->queryUniqueObject("SELECT UserName, DisableUser FROM tbl_gf_customers WHERE CustomerId = '$USER_ID_BTNS'");
	if (isset($rwUN->UserName) && $rwUN->UserName != '')
	{
		$userName = $rwUN->UserName;
		$dUser = $rwUN->DisableUser;
	}
?>
<div class="btn-toolbar">
    <div class="btn-group btn-group-solid">
		<? if (array_key_exists('327', $ARR_ADMIN_FORMS)) { ?>
	        <button type="button" class="btn <? echo $CURRENT_PAGE == 'overview.php' ? 'blue' : 'default'; ?>" onclick="window.location.href='overview.php?id=<?php echo $USER_ID_BTNS; ?>'"><i class="fa fa-user"></i> <? echo $BE_LBL_324; ?></button>
		<? } ?>
        <button type="button" class="btn <? echo $CURRENT_PAGE == 'customer.php' ? 'blue' : 'default'; ?>" onclick="window.location.href='customer.php?id=<?php echo $USER_ID_BTNS; ?>'"><i class="fa fa-user"></i> <? echo $BE_LBL_310; ?></button>
		<? if (array_key_exists('330', $ARR_ADMIN_FORMS)) { ?>
	        <button type="button" class="btn <? echo $CURRENT_PAGE == 'customercredits.php' ? 'blue' : 'default'; ?>" onclick="window.location.href='customercredits.php?userId=<?php echo $USER_ID_BTNS; ?>'"><i class="fa fa-dollar"></i> <? echo $BE_LBL_318; ?></button>
		<? } ?>
		<? if (array_key_exists('331', $ARR_ADMIN_FORMS)) { ?>
	        <button type="button" class="btn <? echo $CURRENT_PAGE == 'customerapi.php' ? 'blue' : 'default'; ?>" onclick="window.location.href='customerapi.php?id=<?php echo $USER_ID_BTNS;?>'"><i class="fa fa-cogs"></i> <? echo $BE_PCK_15; ?></button>
		<? } ?>
		<? if (array_key_exists('329', $ARR_ADMIN_FORMS)) { ?>
	        <button type="button" class="btn <? echo $CURRENT_PAGE == 'customerstatement.php' ? 'blue' : 'default'; ?>" onclick="window.location.href='customerstatement.php?userId=<?php echo $USER_ID_BTNS;?>'"><i class="fa fa-dollar"></i> <? echo $BE_LBL_320; ?></button>
		<? } ?>
		<button type="button" class="btn <? echo $CURRENT_PAGE == 'customerpckg.php' ? 'blue' : 'default'; ?>" onclick="window.location.href='customerpckg.php?userId=<?php echo $USER_ID_BTNS;?>'"><i class="fa fa-gift"></i> Packages</button>
		
        <div class="btn-group btn-group-solid">
            <button type="button" class="btn <? echo $CURRENT_PAGE == 'einvoices.php' ? 'blue' : 'default'; ?> dropdown-toggle" data-toggle="dropdown">
            <i class="fa fa-ellipsis-horizontal"></i> <? echo $BE_LBL_315; ?> <i class="fa fa-angle-down"></i>
            </button>
            <ul class="dropdown-menu">
                <li><a href="einvoices.php?byAdmin=1&userId=<?php echo $USER_ID_BTNS; ?>"><? echo $BE_LBL_316;?></a></li>
                <li><a href="einvoices.php?byAdmin=0&userId=<?php echo $USER_ID_BTNS; ?>"><? echo $BE_LBL_317; ?></a></li>
            </ul>
        </div>
		
		
		<button type="button" class="btn <? echo $CURRENT_PAGE == 'customerlogs.php' ? 'blue' : 'default'; ?>" onclick="window.location.href='customerlogs.php?userId=<?php echo $USER_ID_BTNS;?>'"><i class="fa fa-key"></i> Customer Logs</button>
		
		
		<button type="button" class="btn <? echo $CURRENT_PAGE == 'store_services.php' ? 'blue' : 'default'; ?>" onclick="window.location.href='store_services_overview.php?userId=<?php echo $USER_ID_BTNS;?>'"><i class="fa fa-list-alt"></i> Store Services </button>
		
		
    </div>
</div>
<br />
<h4 class="page-title">
    <b><? echo $BE_USR_HD; ?>:</b> <font style="color:#0044CC;"><? echo $userName; ?></font>
    <? if($CURRENT_PAGE == 'customer.php') { ?>
        &nbsp;&nbsp;&nbsp;
        <input type="hidden" name="hdUStatus" id="hdUStatus" value="<? echo $dUser; ?>" />
        <button type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> class="btn default" id="btnEnDis"><font id="fntStatus" name="fntStatus"><? echo $dUser == '1' ? $BE_LBL_744 : $BE_GNRL_1; ?></font><? echo ' '.$userName; ?></button>
        <img style="display:none;" id="statusULdr" src="../assets/img/loading.gif" border="0" alt="Please wait..." />
    <? } ?>
    <br />
</h4>