<?php
$rsProducts = $objDBCD14->query("SELECT ProductId, ProductName FROM tbl_gf_products WHERE DisableProduct = 0 AND PaymentOnly = '1' ORDER BY POrderBy, ProductName");
$strResult = '<?phpxml version="1.0" encoding="utf-8"?><Products>';
while($row = $objDBCD14->fetchNextObject($rsProducts))
{
	$pckTitle = htmlspecialchars($row->ProductName);
	$strResult .= "<Product><ProductId>".$row->ProductId."</ProductId><ProductName>$pckTitle</ProductName></Product>";
}
$strResult .= '</Products>';
?>