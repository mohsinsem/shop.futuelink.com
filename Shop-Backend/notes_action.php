<?php  

error_reporting(0);
  $BACKEND_FOLDER = '';
   require('../include/php/startsession.php');
   include '../header_includes.php';
   
	if(isset($_POST['idDetails'])) {
		
		$details = $objDBCD14->queryUniqueObject("SELECT * FROM tbl_gf_notes WHERE IsArchieve = 0 AND Id = '".$_POST['idDetails']."'");
		$data['status'] = 1;
		$data['details'] = $details;
		
		echo json_encode($data);
		exit;	
	}
	else if(isset($_POST['isAjax'])) { 
		
		$title = isset($_POST['txtTitle']) ? check_input($_POST['txtTitle'], $objDBCD14->dbh) : '';
		$desc = isset($_POST['txtDescription']) ? check_input($_POST['txtDescription'], $objDBCD14->dbh) : '';
		$date = isset($_POST['scheduleDate']) ? check_input($_POST['scheduleDate'], $objDBCD14->dbh) : '';

		if($_POST['txtTitle']){
			$objDBCD14->execute("INSERT INTO tbl_gf_notes (Title, Description, ReminderDate) 
			VALUES ('$title', '$desc', '$date')");
			
			$Id = $objDBCD14->lastInsertedId();
			$message = 'Note has been added successfully.';
		}
		
		$rsNotesHeader = $objDBCD14->query("SELECT * FROM tbl_gf_notes WHERE IsArchieve = 0 AND ReminderDate = '".date('Y-m-d')."' ORDER BY Id DESC");
		$countNotes = $objDBCD14->numRows($rsNotesHeader);
		
		$htmlNotes = '';
		if($countNotes != 0)
		{
			$i = 1;
			while($row = $objDBCD14->fetchNextObject($rsNotesHeader))
			{
				$htmlBtn = '<a href="javascript:void(0)" class="btn '.($row->IsArchieve == 1 ? 'warning' : 'green').' btn-xs">'.($row->IsArchieve == 1 ? 'Archieve' : 'Pending').'</a>';
			
				$htmlNotes.='<li class="active singleNote" data-id="'.$row->Id.'">
					<div class="d-flex bd-highlight">
						<div class="user_info">
							<span>'.stripslashes($i). '. '.stripslashes($row->Title).'</span>
							<p>'.stripslashes($row->Description).'</p>
							<p class="btn default" style=" padding: 4px; width: 100px; margin-top: 5px; ">'.date('d M Y',strtotime($row->ReminderDate)).'</p>
						</div>
					</div>
				</li>';
				$i++;
			}
		}
		$data['status'] = 1;
		$data['title'] = 'Saved Successfully';
		$data['message'] = $message;
		$data['htmlNotes'] = $htmlNotes;
		
		echo json_encode($data);
		exit;
		
	}
	else if(isset($_POST['idHiddenEdit'])) { 
		
		$id = isset($_POST['idHiddenEdit']) ? check_input($_POST['idHiddenEdit'], $objDBCD14->dbh) : '';
		$title = isset($_POST['txtTitleEdit']) ? check_input($_POST['txtTitleEdit'], $objDBCD14->dbh) : '';
		$desc = isset($_POST['txtDescriptionEdit']) ? check_input($_POST['txtDescriptionEdit'], $objDBCD14->dbh) : '';
		$date = isset($_POST['scheduleDateEdit']) ? check_input($_POST['scheduleDateEdit'], $objDBCD14->dbh) : '';

		if($_POST['idHiddenEdit']){
			$objDBCD14->execute("UPDATE tbl_gf_notes SET Title = '$title', Description = '$desc' , ReminderDate = '$date' WHERE Id = '$id'");
			$message = 'Note has been updated successfully.';
		}
		
		$rsNotesHeader = $objDBCD14->query("SELECT * FROM tbl_gf_notes WHERE IsArchieve = 0 AND ReminderDate = '".date('Y-m-d')."' ORDER BY Id DESC");
		$countNotes = $objDBCD14->numRows($rsNotesHeader);
		
		$htmlNotes = '';
		if($countNotes != 0)
		{
			$i = 1;
			while($row = $objDBCD14->fetchNextObject($rsNotesHeader))
			{
				$htmlBtn = '<a href="javascript:void(0)" class="btn '.($row->IsArchieve == 1 ? 'warning' : 'green').' btn-xs">'.($row->IsArchieve == 1 ? 'Archieve' : 'Pending').'</a>';
			
				$htmlNotes.='<li class="active singleNote" data-id="'.$row->Id.'">
					<div class="d-flex bd-highlight">
						<div class="user_info">
							<span>'.stripslashes($i). '. '.stripslashes($row->Title).'</span>
							<p>'.stripslashes($row->Description).'</p>
							<p class="btn default" style=" padding: 4px; width: 100px; margin-top: 5px; ">'.date('d M Y',strtotime($row->ReminderDate)).'</p>
						</div>
					</div>
				</li>';
				$i++;
			}
		}
		
		//<tr id="rowNote'.$id.'"><td>'.$i.'</td><td><a href="javascript:void(0)" class="singleNote" data-id="'.$id.'">'.stripslashes($title).'</a></td><td width="700">'.stripslashes($desc).'</td><td>'.$htmlBtn.'</td><td>'.date('d M Y',strtotime($date)).'</td><td align="center"> <input type="checkbox" '.($isArchieve == 1 ? 'checked' : '').' id="chkUsers'.$i.'" name="chkUsers[]" value="'.$id.'" /> </td><tr>;
		
		$data['id'] = $id;
		$data['rowTitle'] = $title;
		$data['rowDesc'] = $desc;
		$data['rowDate'] = date('d M Y',strtotime($date));
		$data['status'] = 1;
		$data['title'] = 'Updated Successfully';
		$data['message'] = $message;
		$data['htmlNotes'] = $htmlNotes;
		
		echo json_encode($data);
		exit;
		
	}
?>



