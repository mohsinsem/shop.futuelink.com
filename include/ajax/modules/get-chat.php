<?php 
	error_reporting(0);
	require('../../php/startsession.php');
	require('../../php/config.php');
	include("../../../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
	include("../../../".$BACKEND_FOLDER."include/php/cd14db.class.php");
	$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
	include("../../../".$BACKEND_FOLDER."include/php/config.php");
	include("../../../".$BACKEND_FOLDER."include/php/functions.php");
	 
	 
    if(isset($_SESSION['GSM_FUS_ECustomerId'])){
		
        $outgoing_id = $_SESSION['GSM_FUS_ECustomerId'];
        $incoming_id = isset($_POST['incoming_id']) ? $_POST['incoming_id'] : 0;;
        $type = isset($_POST['type']) ? $_POST['type'] : 0;;
        $order_id = isset($_POST['order_id']) ? $_POST['order_id'] : 0;;
        $output = "";
		
        $sql = "SELECT * FROM tbl_gf_messages as MS LEFT JOIN tbl_gf_customers as CT ON CT.CustomerId = MS.outgoing_msg_id WHERE ((outgoing_msg_id = {$outgoing_id} AND incoming_msg_id = {$incoming_id})
        OR (outgoing_msg_id = {$incoming_id} AND incoming_msg_id = {$outgoing_id})) AND order_id = {$order_id} ORDER BY msg_id";
        $rows = $objDBCD14->query($sql);
		$count = $objDBCD14->numRows($rows);
		
        if($count > 0){
            while($row = $objDBCD14->fetchNextObject($rows)){
                if($row->outgoing_msg_id === $outgoing_id){
                    $output .= '<div class="chat outgoing">
					<div class="details">
						<p>'. $row->msg .'</p>
					</div>
					</div>';
                }else{
                    $output .= '<div class="chat incoming">
					<img src="../../../img/um.png" alt="">
					<div class="details">
						<p>'. $row->msg .'</p>
					</div>
					</div>';
                }
            }
        }else{
            $output .= '<div class="text">No messages are available. Once you send message they will appear here.</div>';
        }
        echo $output;
    }else{
        header("location: shop/history");
    }

?>