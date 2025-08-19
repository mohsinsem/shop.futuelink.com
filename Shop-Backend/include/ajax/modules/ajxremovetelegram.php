<?

require('../../php/startsession.php');
require('../../../switchlanguage.php');
include("../../php/db_c_n_f_g.php");
include("../../php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../../php/functions.php");


if(isset($_POST['id']) && $_POST['id'] != '')
{
	$objDBCD14->execute("DELETE FROM tbl_gf_telegram_auth WHERE UserId = '".$_POST['id']."'");

}	

echo 'Done';

?>