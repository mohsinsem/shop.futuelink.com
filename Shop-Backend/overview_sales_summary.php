<?
/*
$rwLockdAmnt = $objDBCD14->queryUniqueObject("SELECT SUM(Credits) AS LockedAmount FROM tbl_gf_codes WHERE CodeStatusId IN (1, 4) AND UserId = '$USER_ID_BTNS'");
$lockedAmount_IMEI = $rwLockdAmnt->LockedAmount;
$rwLockdAmnt = $objDBCD14->queryUniqueObject("SELECT SUM(Credits) AS LockedAmount FROM tbl_gf_codes_slbf WHERE CodeStatusId IN (1, 4) AND UserId = '$USER_ID_BTNS'");
$lockedAmount_File = $rwLockdAmnt->LockedAmount;
$rwLockdAmnt = $objDBCD14->queryUniqueObject("SELECT SUM(Credits) AS LockedAmount FROM tbl_gf_log_requests WHERE StatusId IN (1, 4) AND UserId = '$USER_ID_BTNS'");
$lockedAmount = $lockedAmount_IMEI + $lockedAmount_File + $rwLockdAmnt->LockedAmount;
///////////////////////////////////////////////
$rwUsedAmnt = $objDBCD14->queryUniqueObject("SELECT SUM(Credits) AS UsedAmount FROM tbl_gf_codes WHERE CodeStatusId = '2' AND UserId = '$USER_ID_BTNS'");
$usedAmntIMEI = $rwUsedAmnt->UsedAmount;
$rwUsedAmnt = $objDBCD14->queryUniqueObject("SELECT SUM(Credits) AS UsedAmount FROM tbl_gf_codes_slbf WHERE CodeStatusId = '2' AND UserId = '$USER_ID_BTNS'");
$usedAmntFile = $rwUsedAmnt->UsedAmount;
$rwUsedAmnt = $objDBCD14->queryUniqueObject("SELECT SUM(Credits) AS UsedAmount FROM tbl_gf_log_requests WHERE StatusId = '2' AND UserId = '$USER_ID_BTNS'");
$usedAmount = $usedAmntIMEI + $usedAmntFile + $rwUsedAmnt->UsedAmount;
$rwPartialPaid = $objDBCD14->queryUniqueObject("SELECT SUM(InvAmount) AS Amount FROM tbl_gf_payment_details A, tbl_gf_payments B WHERE A.InvoiceId = B.PaymentId AND PaymentStatus = 1 AND UserId = '$USER_ID_BTNS' AND ByAdmin = '1'");
$partiallyPaidAmnt = $rwPartialPaid->Amount == '' ? 0 : $rwPartialPaid->Amount;*/
?>

<style>
     .sale-summary li .sale-num{
        font-size: 18px;
        text-align: right;
     }  
     .totalCount{
        margin: 0px;
        font-size: 13px;
        color: #afafb0;
        font-weight: 700;
        display: block;
        text-align: right;
     } 
</style>    
<div class="col-md-4">
    <div class="portlet sale-summary">
        <div class="portlet-title">
            <div class="caption">
                 Sales/Credits Report
            </div>
        </div>
        <div class="portlet-body">
            <ul class="list-unstyled">
                <li>
                    <span class="sale-info">
                        Current Credits <i class="fa fa-img-up"></i>
                    </span>
                    <span class="sale-num">
                        <? echo $currency.number_format(roundMe($customerCredits), 2); ?>
                    </span>
                </li>
                <!--
                <li>
                    <span class="sale-info">
                        Credits Used
                    </span>
                    <span class="sale-num">
                        <? //echo $currency.roundMe($usedAmount); ?>
                    </span>
                </li>
                <li>
                    <span class="sale-info">
                        Inprocess Credits
                    </span>
                    <span class="sale-num">
                        <? //echo $currency.roundMe($lockedAmount); ?>
                    </span>
                </li>-->
            </ul>
        </div>

        <div class="portlet-title">
            <div class="caption">
                <? echo $BE_LBL_553; ?>
            </div>
        </div>
        <div class="portlet-body">
            <ul class="list-unstyled">
                <li>
                    <span class="sale-info">
                        <? echo $BE_LBL_342; ?> <i class="fa fa-img-down"></i>
                    </span>
                    <span class="sale-num">
                        <? echo $currency.number_format(roundMe($totalReceipts), 2); ?>
                        <span class="totalCount"> Count: <? echo $totalReceiptsCount; ?> </span>
                    </span>
                </li>
                <li>
                    <span class="sale-info">
                        <? echo $BE_LBL_335; ?> 
                        <span class="help-block" style="margin: 0px; font-size: 11px; color: #919191b0; font-weight: 700;"> (With Fee) </span>
                    </span>
                    <span class="sale-num">
                        <? echo $currency.number_format(roundMe($paidInvoices_user + $paidInvoices_admin), 2); ?>
                        <span class="totalCount"> Count: <? echo $rwUserPaidInvCount + $paidInvoices_adminCount; ?> </span>
                    </span>
                </li>
                <li>
                    <span class="sale-info">
                        <? echo $BE_LBL_335; ?>
                        <span class="help-block" style="margin: 0px; font-size: 11px; color: #919191b0; font-weight: 700;"> (Without Fee) </span>
                    </span>
                    <span class="sale-num">
                        <? echo $currency.number_format(roundMe($paidInvoices_user_without_fee + $paidInvoices_admin), 2); ?>
                        <span class="totalCount"> Count: <? echo $rwUserPaidInvCount + $paidInvoices_adminCount; ?> </span>
                    </span>
                </li>
                <li>
                    <span class="sale-info">
                        <? echo $BE_LBL_336; ?>
                    </span>
                    <span class="sale-num">
                        <? echo $currency.number_format(roundMe($unpaidInvoices_admin + $unpaidInvoices_user), 2); ?>
                        <span class="totalCount"> Count: <? echo $unpaidInvoices_adminCount + $unpaidInvoices_userCount; ?> </span>
                    </span>
                </li>
                <li>
                    <span class="sale-info">
                        <? echo 'Paid Invoices Admin'; ?>
                    </span>
                    <span class="sale-num">
                        <? echo $currency.number_format(roundMe($paidInvoices_admin),2); ?>
                        <span class="totalCount"> Count: <? echo $paidInvoices_adminCount; ?> </span>
                    </span>
                </li>
                <li>
                    <span class="sale-info">
                        <? echo 'Unpaid Invoices Admin'; ?>
                    </span>
                    <span class="sale-num">
                        <? echo $currency.number_format(roundMe($unpaidInvoices_admin),2); ?>
                        <span class="totalCount"> Count: <? echo $unpaidInvoices_adminCount; ?> </span>
                    </span>
                </li>

                <li>
                    <span class="sale-info">
                        <? echo 'Cancel Invoices'; ?>
                    </span>
                    <span class="sale-num">
                        <? echo $currency.number_format(roundMe($rowSt->total_cancel),2); ?>
                        <span class="totalCount"> Count: <? echo $rowSt->total_cancel_count; ?> </span>
                    </span>
                </li>

                <li>
                    <span class="sale-info">
                        <? echo 'Rebate Invoices'; ?>
                    </span>
                    <span class="sale-num">
                        <? echo $currency.number_format(roundMe($rowSt->total_rebate),2); ?>
                        <span class="totalCount"> Count: <? echo $rowSt->total_rebate_count; ?> </span>
                    </span>
                </li>

                <!--
                <li>
                    <span class="sale-info">
                        <? //echo $BE_LBL_341; ?>
                    </span>
                    <span class="sale-num">
                        <? //echo $currency.roundMe($minCredits); ?>
                    </span>
                </li>-->
            </ul>
        </div>

    </div>
</div>