<?php 
	
    require('../../php/startsession.php');
	require('../../php/config.php');
	require('../../../vendor/autoload.php');
	include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
	include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
	$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
	include("../../../".$BACKEND_FOLDER."include/php/config.php");
	include("../../../".$BACKEND_FOLDER."include/php/functions.php");
    if(isset($_SESSION['GSM_FUS_ECustomerId'])){
        
		if(isset($_POST['rowId']) and !empty($_POST['rowId'])){
			for ($i = 0; $i < count($_POST['rowId']); $i++) {
				$recorId  = $_POST['rowId'][$i];
				$objDBCD14->execute("UPDATE tbl_gf_store_services SET SortOrder = '$i' WHERE Id = '$recorId'");
				/* 
				echo "UPDATE tbl_gf_store_services SET SortOrder = '$i' WHERE Id = '$recorId'";
				echo "<br>";
				 */
			}

		}
		
    }else{
        header("location: shop-rtlservices.php");
    }


    
?>