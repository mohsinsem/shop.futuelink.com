<?php
require('include/php/startsession.php');
include 'header_includes.php';
include('include/php/checkshopexpiry.php');
include 'shop-header.php';

$id = isset($_REQUEST['id']) ? check_input($_REQUEST['id'], $objDBCD14->dbh) : 0;

if(isset($id))
{
	$id = base64_decode($id);
	
	if(isset($_REQUEST['type']) && $_REQUEST['type'] == 'delete'){
		$objDBCD14->query("DELETE FROM tbl_gf_order_payment_comments WHERE Id = '$id'");
		$data['status'] = 2;
		$data['id'] = $id;
		echo json_encode($data);
		exit;
	}
	else if(isset($_REQUEST['type']) && $_REQUEST['type'] == 'save'){
		
		$comment = isset($_REQUEST['comment']) ? check_input($_REQUEST['comment'], $objDBCD14->dbh) : '';
		$ipAddress = $_SERVER['REMOTE_ADDR'];
		
		$objDBCD14->execute("INSERT INTO tbl_gf_order_payment_comments (Comment, IpAddress, InvId) VALUES ('$comment', '$ipAddress', '$id')");
		$cmntId = $objDBCD14->lastInsertedId();
		$row = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_order_payment_comments WHERE Id = $cmntId");
		
		$html = '';
		$html .= '<tr id="notificationId'.$row->Id.'">
			<td>'.$row->Comment.'</td>
			<td>'.$row->IpAddress.'</td>
			<td>'.date('d M Y, h:i a', strtotime($row->CreatedAt)).'</td>
			<td class="text-center">
				<a data-id="'.stripslashes(base64_encode($row->Id)).'"  href="javascript:void(0);" class="removeComment"><i class="fa fa-remove" aria-hidden="true"></i></a>
			</td>
		</tr>';
		
		$data['status'] = 1;
		$data['id'] = $cmntId;
		$data['html'] = $html;
		echo json_encode($data);
		exit;
	}
	else{
		$html = '';
		$html .= '
		<form action="" method="POST" style="margin-bottom: 20px;" onsubmit="return false">
			<div class="row">
			<div class="col-md-10">
				<input type="text" value="" id="invComment" name="invComment" class="form-control" required>
			</div>
			<div class="col-md-2">
				<button type="submit" class="btn btn-primary saveComment" data-id="'.stripslashes(base64_encode($id)).'" style="margin-top: 5px;">Save</button>
			</div>
			</div>
		</form>
		<table class="table table-bordered" cellpadding="5" cellspacing="5" width="100%"><tr><th>Comment</th><th>Ip</th><th>Date Time</th><th  class="text-center">Action</th></tr><tbody class="appendTable"><tr></tr>';
		$rowReviews = $objDBCD14->query("SELECT * FROM tbl_gf_order_payment_comments WHERE InvId = $id");
		while($row = $objDBCD14->fetchNextObject($rowReviews))
			{
			if (isset($row->InvId) && $row->InvId != '')
			{
				$html .= '<tr id="notificationId'.$row->Id.'">
					<td>'.$row->Comment.'</td>
					<td>'.$row->IpAddress.'</td>
					<td>'.date('d M Y, h:i a', strtotime($row->CreatedAt)).'</td>
					<td class="text-center">
						<a data-id="'.stripslashes(base64_encode($row->Id)).'"  href="javascript:void(0);" class="removeComment"><i class="fa fa-remove" aria-hidden="true"></i></a>
					</td>
				</tr>';
			}
		}
		$html .= '</tbody></table>';
		
		$data['status'] = 1;
		$data['id'] = $id;
		$data['html'] = $html;
		echo json_encode($data);
		exit;
	}
	
}

?>

<?php 
$objDBCD14->close(); ?>