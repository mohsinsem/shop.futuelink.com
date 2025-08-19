<?php
	require('include/php/startsession.php');
	include("include/php/db_c_n_f_g.php");
	include("include/php/cd14db.class.php");
	$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
	require('include/php/functions.php');
	if($_SESSION["AdminLoginId"] != '')
	{
		$logoutDtTm = setDtTmWRTYourCountry($objDBCD14);
		$objDBCD14->execute("UPDATE tbl_gf_admin_login_log SET LogoutTime = '$logoutDtTm' WHERE Id = ".$_SESSION["AdminLoginId"]);
	}
	$objDBCD14->close();
	
	if(isset($_SERVER['HTTP_REFERER'])){	
		$_SESSION['admin_last_visited_'.$_SESSION['PMNT_WB_BckId']] = $_SERVER['HTTP_REFERER'];
	}
							
	unset($_SESSION['GSM_FUS_ECustomerId']);
	unset($_SESSION['EFName']);
	unset($_SESSION['ELName']);	
	unset($_SESSION['EUserName']);
	unset($_SESSION['EUserPriceGroupId']);
	unset($_SESSION['EUserPhone']);
	unset($_SESSION['EUserAddr']);
	unset($_SESSION['EUserState']);
	unset($_SESSION['EUserCity']);
	unset($_SESSION['EUserZip']);

	// This is for Admin
	unset($_SESSION['LANGUAGE_BE']);
	unset($_SESSION['PMNT_WB_BckId']);
	unset($_SESSION['AdminName']);
	unset($_SESSION['AdminUserName']);	
	unset($_SESSION['AdminLoginId']);
	unset($_SESSION['AdminLogo']);
	unset($_SESSION['AdminRoleId']);
	unset($_SESSION['gsmfsnAdmn_CSRFToken']);
	unset($_SESSION['LOCAL_LANGUAGE']);
	unset($_SESSION['LOCAL_LANG_NAME']);
	unset($_SESSION['IsAdmin']);
	//session_destroy();
	
	$_SESSION['time_tracking_status'] = 0;
	
	echo "<script>window.location = '../shop/login?msg=3'</script>";
?>
