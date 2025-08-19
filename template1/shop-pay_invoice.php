<!DOCTYPE html>
<html lang="en">
<head>
  <title>Invoice Pay</title>
  <meta charset="utf-8">
  <link rel="shortcut icon" href="<?php echo @$BASE_URL.'template1/newTheme/images/favicon.png?v=1.4'; ?>" type="image/x-icon" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
  <link rel="stylesheet" href="<?php echo $BASE_URL; ?>template1/newTheme/css/invoice.css?v=1.1">
 <style>
	.name{
		font-size: 21px !important;
	}
	@font-face {
		font-family: "Brittany Signature";
		font-style: normal;
		font-weight: 600;
		src: local("Brittany Signature"), url("https://fonts.cdnfonts.com/s/39082/BrittanySignature-LjyZ.woff") format("woff");
	}
	.signature{
		font-family: "Brittany Signature";
		font-weight: 700;
		margin-left: 15px;
		display: inline-block;
		margin: 0px;
		font-size: 20px;
		border-bottom: 1px solid #cac4c4;
		min-width: 120px;
	}
	.invDiv{
		min-width: 600px;	
		background: #fff;
	}
	.invoice.col-md-8{
		border: 2px solid hsl(199deg 100% 43% / 15%);
		box-shadow: 0 -20px 60px 0 hsl(0deg 0% 86% / 30%);
	}
	.invoice.col-md-12{
		border: none !important;
		box-shadow: 0;
	}
	/* .invoice{
		width: 80%;
	} */
	/* @media only screen and (max-width:480px){
		.invDiv{
			min-width: 100%;	
		}
		.invoice {
			width: 100% !important;
			max-width: 100% !important;
		}
	} */

 </style>
 <script
  src="https://code.jquery.com/jquery-3.5.1.js"
  integrity="sha256-QWo7LDvxbWT2tbbQ97B53yJnYU3WhH/C8ycbRAkjPDc="
  crossorigin="anonymous">
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>

<script>
	$(document).ready(function(){
		$(document).on('change','#pMethod',function (){		  
			var id = $(this).val();
			$.ajax({
				type: "POST",
				async: false,
				url: '<? echo $BASE_URL; ?>get_payment_method_details.php',
				dataType: 'json',
				data: {id: id, payment_id: <? echo $invId; ?>},
				success: function (result) {
					$('.paymentFee').html(result.fee_html);
					$('.paymentFeeOnly').html('$'+result.percentage);
					$('.vatPrice').html('$'+result.vat);
					//$('.flatPrice').html('$'+result.flat);
					$('.grandTotal').html('$'+result.grandtotal);
				}
			});
		});
	});
</script>
</head>

<!------ Include the above in your HEAD tag ---------->
<style>

</style>
<body>

<div id="invoice">
		<?php if(isset($_GET['msg'])){ ?>
		<div class="invoice overflow-auto col-md-8" style="min-height: auto;">
			 <div style="min-width: 600px">
				<header>
					<div class="row">
						<div class="alert alert-success col-md-12 text-center" role="alert">
						  <h2>Invoice No: <?php echo base64_decode($_GET['f']); ?></h2>
						   <h2>Transaction No: <?php echo $_GET['tr_no']; ?></h2>
						  <h2>Message: <?php echo $_GET['msg']; ?></h2>
						</div>
					</div>
				</header>
			</div>
		<?php }else{ ?>
		
	<div class="invoice overflow-auto">
        <div class="invDiv">
            <header>
                <div class="row">
                    <div class="col">
						<a target="_blank" href="<? echo $BASE_URL;?>shop">
							<img width="200" src="<?php echo @$BASE_URL.$LOGO_PATH; ?>">
						</a>	
						
                    </div>
                    <div class="col company-details" style=" <? echo ($isAdminCreated == 1 ? 'max-width: 340px; text-align: left;' : ''); ?>">
						
						<? if($isAdminCreated){ 
							$rsStngs = $objDBCD14->queryUniqueObject('SELECT Company,Address,Phone,ContactUsEmail,SiteURL,BankName,AccountNo FROM tbl_gf_email_settings WHERE Id = 1');
						?>
							<h2 class="name" style="margin-top: 10px;">
							   <? echo $rsStngs->Company; ?>
							</h2>
							<? if($rsStngs->ContactUsEmail){ ?>	
								<div><? echo 'Email: '. $rsStngs->ContactUsEmail; ?></div>
							<? } ?>	
							<? if($rsStngs->Phone){ ?>
								<div><? echo 'Phone no: ' . $rsStngs->Phone; ?></div>
							<? } ?>
							<? if($rsStngs->Address){ ?>
								<div><span width="200"><? echo 'Address: '.$rsStngs->Address;?> <span></div>
							<? } ?>
							<? if($rsStngs->BankName){ ?>
								<div><? echo 'Bank Name: ' . $rsStngs->BankName; ?></div>
							<? } ?>
							<? if($rsStngs->AccountNo){ ?>
								<div><? echo 'Account #: ' . $rsStngs->AccountNo; ?></div>
							<? } ?>
						<? } else if($rowCustomer->FirstName){ ?>
						<h2 class="name" style="margin-top: 10px;">
						   <? echo $rowCustomer->FirstName . ' ' . $rowCustomer->LastName; ?>
						</h2>
						<div>
						<?  echo ($rowCustomer->Address ? $rowCustomer->Address . ', ' : '');
							echo ($rowCustomer->State ? $rowCustomer->State . ', ' : ''); 
							echo $rowCustomer->City;
						?></div>
						<div><? echo $rowCustomer->Phone; ?></div>
						<div><? echo $rowCustomer->UserName; ?></div>
						<? } ?>
						
                    </div>
                </div>
            </header>
            <main>
				
				<div class="row contacts">
                    <div class="col invoice-to">
                       <div class="text-gray-light">INVOICE TO:</div>
                        <h2 class="name">
                           <? echo $firstName . ' ' . $lastName; ?>
                        </h2>
                        <div><? echo $address . ($state ? $state.', ' : ' ' ) .  ($city ? $city .', ' : ' ') . ($country ? $country .' ' : '' ); ?></div>
                        <div><? echo $phone; ?></div>
						
                    </div>
                    <div class="col invoice-details">
                        <h1 class="invoice-id">INVOICE #<? echo $invId; ?></h1>
                        <div class="date">Date of Invoice: <? echo $date; ?></div>
                    </div>
                </div>
				
                <table border="0" cellspacing="0" cellpadding="0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th class="text-left">DESCRIPTION</th>
                            <th class="text-right">Quantity</th>
                            <th class="text-right">PRICE</th>
                            <th class="text-right">TOTAL</th>
                        </tr>
                    </thead>
                    <tbody>
					 <?
					if($totalRecords != 0)
					{
						$total = 0;
						$i = 1;
						while($row = $objDBCD14->fetchNextObject($rsProducts))
						{ ?>
                        <tr>
                            <td class="no"><? echo $i; ?></td>
                            <td class="text-left">
								<h3>
									<? echo $row->Item; ?>
                                </h3>
                            </td>
                            <td class="qty"><? echo $row->Qty; ?></td>
                            <td class="unit">$<? echo $row->Price; ?></td>
                            <td class="total">$<? echo $row->Price*$row->Qty; ?> </td>
                        </tr>
					<? $i++; } } ?>	
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2"></td>
                            <td colspan="2">SUBTOTAL</td>
                            <td>$<? echo $rs->OrderPrice; ?></td>
                        </tr>
						<tr>
                            <td colspan="2"></td>
                            <td colspan="2">Gateway Fee</td>
                            <td >$<span class="paymentFee"><? echo roundMe($rs->Fee + $rs->Flat + roundMe($vat)) . '<span class="flatAndVat"> (' .($feePercent ? $feePercent : '0') .'% + '. $rs->Flat . ') </span>'; ?> </span></td>
                        </tr>
						
						<? if($rs->Vat > 0){ ?>
                        <!--
						<tr>
                            <td colspan="2"></td>
                            <td colspan="2">Vat</td>
                            <td>$<? //echo $rs->Vat; ?></td>
                        </tr>-->
						<? } ?>
						
						<!-- <tr>
                            <td colspan="2"></td>
                            <td colspan="2">Vat</td>
                            <td class="flatPrice">$<?echo roundMe($vat) . '<span class="flatAndVat"> ('. $vatPercent.'%) </span>'; ?></td>
                        </tr> -->
						
						<? if($rs->Discount > 0){ ?>
                        <tr>
                            <td colspan="2"></td>
                            <td colspan="2">Discount</td>
                            <td>$<? echo $rs->Discount; ?></td>
                        </tr>
						<? } ?>
						
                        <tr style=" background: #eeeeee; font-weight: 700; ">
                            <td colspan="2"></td>
                            <td colspan="2">GRAND TOTAL</td>
                            <td class="grandTotal">$<? echo roundMe($rs->Amount); ?></td>
                        </tr>
						<? if(isset($rowCustomer->UserName)){ ?>
                        <tr>
                             <td  colspan="5"><button type="button" data-toggle="modal" data-target="#exampleModal"  class="btn btn-default touchless-button">Pay Securely</button></td>
                        </tr>
						<? } ?>
						 <tr>
                             <td  colspan="5">
								<? if($rs->Discount > 0){ ?>
									<span style=" color: #000; font-size: 16px; font-weight: 500; ">Discount Reason: <? echo $rs->DiscountReason; ?></span>
								<? } ?>
							</td>
                        </tr>
						
                    </tfoot>
                </table>
				
				
				<table class="table align-right table-bordered" style="width:70%;float:left;">
					<div class="signatureDiv" style="margin-top: 14px; ">
						<span style="font-weight: 500; font-size: 20px;"> Signature: </span> 
						<span class="signature"> 
							<? echo $firstName . ' ' . $lastName; ?> 
						</span>
					</div>
				</table>
				
				<? if($isAdminCreated != 1){ ?>
                <div class="notices">
					<div style=" color: red; font-weight: 500; ">NOTICE:</div>
					<div class="notice">Payment method fees will be charge.</div>
				</div>
				<? } ?>
            </main>
            <footer>
            </footer>
        </div>
		
		<? } ?>
        <!--DO NOT DELETE THIS div. IT is responsible for showing footer always at the bottom-->
        <div></div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Payment for <? echo $rowCustomer->FirstName . ' ' . $rowCustomer->LastName; ?></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
	  <form method="post">
      <div class="modal-body">
			<div class="form-group">
				<label>Payment Method:* </label>
				<select class="form-control pMethod" name="pMethod" id="pMethod" required>
					<?
					if($rsPMethodsCount > 1){
						echo '<option value="">Please Select Payment Method</option>';
					}
					
					$hide = 1;
					$k = 0;
					$details = $selected = '';
					while($row = $objDBCD14->fetchNextObject($rsPMethods))
					{ 
					if($row->PaymentMethodId != 36){
					?>
						<option value="<? echo $row->PaymentMethodId; ?>" <? echo $selected; ?> ><? echo $row->PaymentMethod; ?></option>
					<?php $k++; } } ?>
				</select>
				
				
				 <table border="0" cellspacing="0" cellpadding="0" class="modalBody">
                    <tfoot>
                        <tr>
                            <td colspan="2"></td>
                            <td colspan="2">SUBTOTAL</td>
                            <td>$<? echo $rs->OrderPrice+$rs->Discount; ?></td>
                        </tr>
                        <tr>
                            <td colspan="2"></td>
                            <td colspan="2">Gateway Fee</td>
                            <td>$<span class="paymentFee"><? echo $rs->Fee + $rs->Flat + roundMe($vat). '<span class="flatAndVat"> (' .($feePercent ? $feePercent : '0') .'% + '. $rs->Flat . ') </span>'; ?> </span></td>
                        </tr> 
						<!--
                        <tr>
                            <td colspan="2"></td>
                            <td colspan="2">Vat</td>
                            <td>$<? //echo $rs->Vat; ?></td>
                        </tr>
						-->
                        <!-- <tr>
                            <td colspan="2"></td>
                            <td colspan="2">Vat</td>
                            <td class="vatPrice">$<?echo roundMe($vat) . '<span class="flatAndVat"> ('. $vatPercent.'%) </span>'; ?></td>
                        </tr> -->
						<? if($rs->Discount > 0){ ?>
						<tr>
                            <td colspan="2"></td>
                            <td colspan="2">Discount</td>
                            <td class="">$<? echo $rs->Discount; ?></td>
                        </tr>
						<? } ?>
                        <tr style=" background: #eeeeee; font-weight: 700; ">
                            <td colspan="2"></td>
                            <td colspan="2">GRAND TOTAL</td>
                            <td class="grandTotal">$<? echo roundMe($rs->Amount + $vat); ?></td>
                        </tr>
                    </tfoot>
                </table>
				
			</div>
      </div>
		  <div class="modal-footer" style="text-align: center!important; display: block;">
			<button type="submit" class="btn btn-primary touchless-button" style="margin-top: 7px;">Pay</button>
		  </div>
	  </form>
    </div>
  </div>
</div>
<? if($payTypeId == 38){ ?>
	<script language="javascript" src="<? echo $BASE_URL;?>include/js/modules/stripe.js?v=<?=filemtime('include/js/modules/stripe.js');?>"></script>
<? } ?>
</body>


<script>
	$(document).ready(function(){
    if(window.matchMedia("(max-width: 767px)").matches){
        // The viewport is less than 768 pixels wide
		//alert('1');
        $('.invoice').addClass('col-md-12');
		$('.invoice').removeClass('col-md-8');
    } else{
        // The viewport is at least 768 pixels wide
		$('.invoice').addClass('col-md-8');
		$('.invoice').removeClass('col-md-12');
		//alert('2');
    }
});

</script>	
</html>