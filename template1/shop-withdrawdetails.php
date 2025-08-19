<div role="main" class="main">
    <section class="page-header mb-lg">
    </section>    
    <div class="container">
        <div class="row rowInvoice">
            <div class="">
                <h1 class="h2 heading-primary font-weight-normal">WithDraw Request</h1>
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
            </div>
             
            <br />
            <div class="row">
					<? echo $html; ?>
            </div>

            
            <div class="row">
                <div class="col-md-12">
                    <? if($comments)
                            echo '<div class="alert alert-primary"><strong>Admin Comments: </strong>' . ' ' .$comments.'</div>'; ?>
                </div>
            </div>

        </div>
    </div>
</div>