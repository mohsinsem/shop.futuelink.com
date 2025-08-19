<div role="main" class="main">
    <section class="page-header mb-lg">
    </section>    
    <div class="container">
        <div class="row rowInvoice">
            <div class="">
                <h1 class="h2 heading-primary font-weight-normal">Invoice # <? echo $id;?> - Cart</h1>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <strong>Status:</strong> 
                    <span class="label label-<? echo $badgeColor;?>">
                        <? echo $pStatus;?>
                    </span>
                </div>
                <div class="col-md-6">
                    <strong>Payment Method:</strong> <? echo $pMethod; ?>
                </div>
            </div>
            <br />
            <div class="row">
                <div class="col-md-6">
                    <strong>Price:</strong> <? echo $currency.''.$oPrice; ?>
                </div>
                <div class="col-md-6">
                    <strong>Transaction Id:</strong> <? echo $transactionId; ?>
                </div>
            </div>
            <br />
            <div class="row">
                <div class="col-md-6">
                    <strong>Fee:</strong> <? echo $currency.''.$fee; ?>
                </div>
                <div class="col-md-6">
                    <strong>Date:</strong> <? echo $paidDtTm; ?>
                </div>
            </div>
            <br />
            <div class="row">
                <div class="col-md-6">
                    <strong>Amount:</strong> <? echo $currency.''.$amount; ?>
                </div>
                <div class="col-md-6">
                    <strong>Payer Email:</strong> <? echo $payerEml; ?>
                </div>
            </div>
             <br />
            <div class="row">
                <div class="col-md-6">
                     <strong>Net Amount:</strong> <? echo $currency.''.roundMe($oPrice+$fee); ?>
                </div>
                <div class="col-md-6">
                    <strong>B-P Email:</strong> <? echo $unlockUEmail; ?>
                </div>
            </div>
             
            <br />
            <div class="row">
                <div class="col-md-6">
                    <strong>B-P Invoice #:</strong> <? echo $unlockInvId; ?>
                </div>
                <div class="col-md-6">
                    <strong>B-P Username:</strong> <? echo $unlockUName; ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-5" style="margin-left: auto;">
                    <div class="row">
						<!--
                		<div class="col-md-6" style="text-align: right;">
                            <strong>Status:</strong> <br/>
                            <span class="label label-<? echo $badgeColor;?>">
                                <? echo $pStatus;?>
                            </span>
                        </div>
						-->
                         <div class="col-md-6" style="margin-top: 25px !important;">
                            <a href="<? echo $BASE_URL.'invoice_details.php?id='.$OrderPaymentId ;?>" class="btn btn-primary pdfDownload" data-id="<? echo $OrderPaymentId; ?>" style=" margin-left: 20px; border-radius: 0px; padding: 4px 15px; line-height: 0px; height: 33px; font-size: 17px; font-weight: 700;">
                    			Download <i class="fa fa-download" data-toggle="tooltip" title="Click to download pdf" aria-hidden="true"></i>
                    		</a>
            	        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>