<?php
require('../include/php/config.php');
include("../".$BACKEND_FOLDER."include/php/db_c_n_f_g.php");
include("../".$BACKEND_FOLDER."include/php/cd14db.class.php");
$objDBCD14 = new CD14DB($DB_BASE, $DB_SERVER, $DB_USER, $DB_PASS);
include("../".$BACKEND_FOLDER."include/php/functions.php");
header("Content-Type: application/xml");
$strResult = '';
include 'getservices.php';
@$objDBCD14->close();
echo $strResult;
?>