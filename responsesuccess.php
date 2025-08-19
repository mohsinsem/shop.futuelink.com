<html>
  <head>
    <link href="https://fonts.googleapis.com/css?family=Nunito+Sans:400,400i,700,900&display=swap" rel="stylesheet">
	 <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">	
  </head>
    <style>
      body {
        text-align: center;
        padding: 40px 0;
        background: #EBF0F5;
      }
        h1 {
          color: #88B04B;
          font-family: "Nunito Sans", "Helvetica Neue", sans-serif;
          font-weight: 900;
          font-size: 40px;
          margin-bottom: 10px;
        }
        p {
          color: #404F5E;
          font-family: "Nunito Sans", "Helvetica Neue", sans-serif;
          font-size:20px;
          margin: 0;
        }
      i {
        color: #9ABC66;
		font-size: 45px;
		line-height: 60px;
		margin-left: -15px;
      }
      .card {
        background: white;
		padding: 30px;
		border-radius: 4px;
		box-shadow: 0 2px 3px #c8d0d8;
		display: inline-block;
		margin: 0 auto;
      }

	.gradient-custom {
		/* fallback for old browsers */
		background: #cd9cf2;

		/* Chrome 10-25, Safari 5.1-6 */
		background: -webkit-linear-gradient(to top left, rgba(205, 156, 242, 1), rgba(246, 243, 255, 1));

		/* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
		background: linear-gradient(to top left, rgba(205, 156, 242, 1), rgba(246, 243, 255, 1))
		}

		.fw-bold {
			font-weight: 700!important;
		}

		.mb-0 {
			margin-bottom: 0!important;
		}	

		.pt-2 {
			padding-top: 0.5rem!important;
		}

		.justify-content-between {
			justify-content: space-between!important;
		}
		.d-flex {
			display: flex!important;
		}
    </style>
    <body>

	<?php 

		$rsMerchant = $objDBCD14->queryUniqueObject("SELECT OrderPaymentId, PayerEmail, OrderPrice AS Credits, Email, CONCAT(`FirstName`, ' ', `LastName`) as CustName, CustomerId, Amount, Currency, DATE(PaymentDtTm) AS PaymentDtTm, AutoPayment, A.Fee, B.PaymentMethod, UnlockInvoiceId, UnlockUserName, UnlockUserEmail, A.Flat , A.Vat, ShippingAddress,ShippingCountry FROM tbl_gf_order_payments A, tbl_gf_payment_methods B WHERE A.PaymentMethod = B.PaymentMethodId AND OrderPaymentId = '$paymentId'");
	?>
      <div class="card">
		<div class="col text-center">
			<a target="_blank" href="<? echo "https://" . $_SERVER['SERVER_NAME'];?>">
				<img width="280" src="<?php echo "https://" . $_SERVER['SERVER_NAME'].'/'.$LOGO_PATH; ?>">
			</a>	
		</div>

        <h1>Success   
		<div style="border-radius: 200px;height: 56px;width: 73px;background: #F8FAF5;margin: 0 auto;display: inline-block;">
			<i class="checkmark">✓</i>
		</div> 
		</h1> 
        <p class="alert alert-success"><? echo $message; ?></p>
		<section class="h-100 gradient-custom">
		  <div class="container py-5 h-100">
			<div class="row justify-content-center align-items-center h-100" style="padding: 15px; background: #fff;">
			  <div class="col-lg-12 col-xl-8">
				<div class="" style="border-radius: 10px;">
				  <div class="card-body p-4">
					<div class="d-flex justify-content-between pt-2">
					  <p class="fw-bold mb-0">Order Details</p>
					  <p class="text-muted mb-0"><span class="fw-bold me-4">Billing Details</span></p>
					</div>	

					<div class="d-flex justify-content-between pt-2">
					  <p class="text-muted mb-0 bg-primary text-white" style=" font-weight: 700; font-size: 21px; text-transform: capitalize; padding: 0px 11px; ">Merchant Name: <? echo $rsMerchant->CustName; ?></p>
					  <p class="text-muted mb-0"><span class="me-4">City: </span> <? echo cleanText($addressResponse); ?></p>
					</div>

					<div class="d-flex justify-content-between pt-2">
					  <p class="text-muted mb-0">Customer: <? echo cleanText($nameResponse); ?></p>
					  <p class="text-muted mb-0"><span class="me-4">Country: </span> <? echo cleanText($countryResponse); ?></p>
					</div>
					<div class="d-flex justify-content-between pt-2">
					  <p class="text-muted mb-0">IP Address: <? echo $ipResponse; ?></p>
					</div>
					<div class="d-flex justify-content-between pt-2">
					  <p class="text-muted mb-0">Transaction Id: <? echo $transactionId; ?></p>
					</div>
					<div class="d-flex justify-content-between pt-2">
					  <p class="text-muted mb-0">Invoice Number: <? echo $paymentId; ?></p>
					</div>

					<div class="d-flex justify-content-between">
					  <p class="text-muted mb-0">Invoice Date: <? echo date('d M Y h:i a')?></p>
					</div>

				  </div>
				<div style="background-color: #103178; border-bottom-left-radius: 10px; border-bottom-right-radius: 10px; padding: 7px; color: #fff; font-weight: 700; margin-top: 30px;">
					<h5 style="font-size: 24px;">Total Paid: $<? echo $INV_AMOUNT; ?></h5>
				</div>
	
				</div>
			  </div>
			</div>
		  </div>
		</section>

		<? 
			/* echo '<div class="product-view">
				<h1>Order Details: </h1>
				<h3>Response Status = '.$responseStatus.'</h3>
				<h3>Invoice Id = '.$paymentId.'</h3>
				<h3>Amount = '.$INV_AMOUNT.'</h3>
				<h3>Currency = USD </h3> 
				<br/>';
				echo '
				<h2>Billing Address: </h2>
				<h3>City = '.cleanText($rs->ShippingAddress).'</h3>
				<h3>Country = '.cleanText($rs->ShippingCountry).'</h3> <br/>';
				echo '
				<h2>Customer Information: </h2>
				<h3>Name = '.cleanText($rs->ShippingFName) .'</h3> <br/>';
				echo '
				<br/>
				<h3>IP Address = '.$_SERVER['REMOTE_ADDR'].'</h3> <br/>
			</div>'; */
		?>
      </div>
    </body>
</html>