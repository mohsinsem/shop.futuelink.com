<?

require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");

$UserId = $_SESSION['PMNT_WB_BckId'];

if (isset($_POST['startTime'])) {
	
	 // Get the entry ID and end time from the POST data
	$startTime = $_POST["startTime"];
	$endTime = $_POST["stopTime"];
//            $totalTime = $_POST["totalTime"];

	// Step 1: Remove "T" character
	$timestamp = str_replace("T", " ", $startTime);
	// Step 2: Remove "Z" character
	$timestamp = str_replace("Z", "", $timestamp);
	// Step 3: Convert to MySQL datetime format
	$startTime = date("Y-m-d H:i:s", strtotime($timestamp));
	// Step 1: Remove "T" character
	$timestamp = str_replace("T", " ", $endTime);
	// Step 2: Remove "Z" character
	$timestamp = str_replace("Z", "", $timestamp);
	// Step 3: Convert to MySQL datetime format
	$endTime = date("Y-m-d H:i:s", strtotime($timestamp));
	$start = new DateTime($startTime);
	$end = new DateTime($endTime);

	$interval = $start->diff($end);
	$totalTime = $interval->h * 60 + $interval->i;
	// Update the existing time entry with the end time
	
	$objDBCD14->execute("INSERT INTO time_track (start_time,end_time,total_time,user_id) VALUES ('$startTime' ,'$endTime' ,'$totalTime' , '$UserId')");
	$objDBCD14->lastInsertedId();
		
}

?>