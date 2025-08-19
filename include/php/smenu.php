<?php
$rwSettings = $objDBCD14->queryUniqueObject('SELECT IMEIServices, FileServices, ServerServices FROM tbl_gf_suppliers WHERE SupplierId = '.$_SESSION['SupplierId']);
$SHOW_IMEI_SERVICES = $rwSettings->IMEIServices;
$SHOW_FILE_SERVICES = $rwSettings->FileServices;
$SHOW_SERVER_SERVICES = $rwSettings->ServerServices;
?>
<div class="nav-collapse collapse">
	<ul class="nav">
		<li class="dropdown">
			<a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="nav-icon shuffle"></i> <? echo $CUST_LBL_152; ?> <b class="caret"></b></a>
			<ul class="dropdown-menu">
				<li><a href="sdashboard.php"><? echo $CUST_LBL_153; ?></a></li>
                <? if($SHOW_IMEI_SERVICES == '1') { ?>
                    <li><a href="simeiorders.php?codeStatusId=1&searchType=1"><b><?php echo $ORDERS_COUNT[1] == '' ? 0 : $ORDERS_COUNT[1];?> <? echo $BE_LBL_231; ?></b></a></li>
                    <li><a href="simeiorders.php?codeStatusId=4&searchType=3"><?php echo $ORDERS_COUNT[4] == '' ? 0 : $ORDERS_COUNT[4];?> <? echo $BE_LBL_247; ?></a></li>
                    <li><a href="simeiorders.php"><? echo $BE_LBL_248 ;?></a></li>
                    <li><a href="sverifyorders.php"><?php echo $IMEI_ORDERS_2_B_VERIFIED;?> <? echo $BE_LBL_233; ?></a></li>
                <? } ?>
                <? if($SHOW_FILE_SERVICES == '1') { ?>
                    <li><a href="codesslbf.php?codeStatusId=1&searchType=1"><b><?php echo $FILE_ORDERS_COUNT[1] == '' ? 0 : $FILE_ORDERS_COUNT[1];?> <? echo $BE_LBL_234; ?></b></a></li>
                    <li><a href="codesslbf.php?codeStatusId=4&searchType=3"><?php echo $FILE_ORDERS_COUNT[4] == '' ? 0 : $FILE_ORDERS_COUNT[4];?> <? echo $BE_LBL_250; ?></a></li>
                    <li><a href="codesslbf.php"> <? echo $BE_LBL_251; ?></a></li>
                    <li><a href="verifyfileorders.php"><?php echo $FILE_ORDERS_2_B_VERIFIED;?> <? echo $BE_LBL_236; ?></a></li>
                <? } ?>
                <? if($SHOW_SERVER_SERVICES == '1') { ?>
                    <li><a href="logrequests.php?codeStatusId=1&searchType=1"><b><?php echo $SERVER_ORDERS_COUNT[1] == '' ? 0 : $SERVER_ORDERS_COUNT[1];?> <? echo $BE_LBL_237; ?></b></a></li>
                    <li><a href="logrequests.php?codeStatusId=4&searchType=3"> <? echo $BE_LBL_253; ?></a></li>
                    <li><a href="logrequests.php"><?php echo $SERVER_ORDERS_COUNT[4] == '' ? 0 : $SERVER_ORDERS_COUNT[4];?> <? echo $BE_LBL_254; ?></a></li>
                    <li><a href="verifyserverorders.php"><?php echo $SERVER_ORDERS_2_B_VERIFIED;?> <? echo $BE_LBL_239; ?></a></li>
                <? } ?>
			</ul>
		</li>
		<li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="nav-icon shuffle"></i> <?php echo $CUST_MENU_STATS; ?><b class="caret"></b></a>
			<ul class="dropdown-menu">
				<?
                if($SHOW_IMEI_SERVICES == '1')
					echo "<li><a href='simeiorders.php'>$CUST_MENU_CODES_2</a></li>";
                if($SHOW_FILE_SERVICES == '1')
                	echo "<li><a href='sfileorders.php'>$CUST_LBL_8</a></li>";
				if($SHOW_SERVER_SERVICES == '1')
					echo "<li><a href='sserverimeiorders.php'>$CUST_LBL_13</a></li>";
				?>
			</ul>
		</li>
		<li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown"><i class="nav-icon shuffle"></i> <? echo $CUST_LBL_176; ?><b class="caret"></b></a>
			<ul class="dropdown-menu">
				<?
                if($SHOW_IMEI_SERVICES == '1')
					echo "<li><a href='spacks.php'>$CUST_LBL_165</a></li>";
                if($SHOW_FILE_SERVICES == '1')
                	echo "<li><a href='spacks.php?sc=1'>$CUST_LBL_166</a></li>";
				if($SHOW_SERVER_SERVICES == '1')
					echo "<li><a href='spacks.php?sc=2'>$CUST_LBL_167</a></li>";
				?>
			</ul>
		</li>
		<li><a href="# class="dropdown-toggle" data-toggle="dropdown" style="color:yellow;"><?php echo $CUST_LBL_183; ?> [<?php echo $myCurrSymbol.' '.roundMe($myCredits); ?>]</a></li>
	</ul>
</div>
      </div>
    </div>
  </div>
</div>