<?php 
	
    //require('../../../switchlanguage.php');
	include("../../php/db_c_n_f_g.php");
	include("../../php/cd14db.class.php");
	$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
	include("../../php/functions.php");

	require('../../php/startsession.php');

    if( isset( $_SERVER['HTTP_X_REQUESTED_WITH'] ) && ( $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest' )) {
        
		if(isset($_POST['rowId']) and !empty($_POST['rowId'])){
			for ($i = 0; $i < count($_POST['rowId']); $i++) {
				$recorId  = $_POST['rowId'][$i];
				$objDBCD14->execute("UPDATE tbl_gf_customers SET StoreOrdering = '$i' WHERE CustomerId = '$recorId'");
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