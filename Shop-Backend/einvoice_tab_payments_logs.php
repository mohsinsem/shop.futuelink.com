<?

    $rsPaymentsLogs = $objDBCD14->query("SELECT * FROM order_payments_logs WHERE PaymentId = '$id' ORDER BY LogId ASC");
    $countPmntsLogs = $objDBCD14->numRows($rsPaymentsLogs);

    $rsPaymentsPaidLogs = $objDBCD14->query("SELECT * FROM tbl_gf_order_payments_add_logs WHERE InvId = '$id' ORDER BY AddId ASC");
    $countPmntsPaidLogs = $objDBCD14->numRows($rsPaymentsPaidLogs);

?>
<div class="portlet box blue">
    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-reorder"></i> Payment Logs
        </div>
    </div>
	<div class="portlet-body">
        <ul class="timeline">
        <table class="table table-bordered">
        <thead>
            <tr>
            <th scope="col">Amount</th>
            <th scope="col">Details</th>
            <th scope="col">Added Date</th>
            </tr>
        </thead>
        <tbody>
            <? 
            if($countPmntsPaidLogs > 0){
            while($rowLgPaid = $objDBCD14->fetchNextObject($rsPaymentsPaidLogs)){ ?>
                <tr>
                <td><? echo $rowLgPaid->AddAmount; ?> USD</td>
                <td><? echo $rowLgPaid->Details; ?></td>
                <td><? echo date("d M Y H:i:s", strtotime($rowLgPaid->CreatedAt)); ?></td>
                </tr>
            <? }
            }
            else{
                echo '<tr><td colspan="3"> No Logs Found </td></tr>';
            }
            ?>    
        </tbody>
        </table>

        <? while($rowLg = $objDBCD14->fetchNextObject($rsPaymentsLogs)){ ?>
        <li class="timeline-card">
            <span aria-hidden="true" class="fa fa-stack fa-2x circle-custom" style="font-size: 1.7rem;"><i aria-hidden="true" class="fa fas fa-circle fa-stack-2x"></i> &nbsp;</span>
            <div class="subcard">
                <h4 class="timeline-title"> <? echo date('d M Y h:i A',strtotime($rowLg->CreatedAt)); ?></h4>
                <p><? echo $rowLg->Details; ?> </p>
            </div>
        </li>
        <? } ?>
        <!-- <li class="timeline-card">
            <span aria-hidden="true" class="fa fa-stack fa-2x circle-custom" style="font-size: 1.7rem;"><i aria-hidden="true" class="fa fas fa-circle fa-stack-2x"></i> &nbsp;</span>
            <div class="subcard">
                <h3 class="timeline-title">Spring 2024 - Summer 2025</h3>
                Construction of Pipeline Trail Tacoma to Orangegate and Trailhead at Orangegate Park South.
            </div>
        </li>
        <li class="timeline-card">
            <span aria-hidden="true" class="fa fa-stack fa-2x circle-custom" style="font-size: 1.7rem;"><i aria-hidden="true" class="fa fas fa-circle fa-stack-2x"></i> &nbsp;</span>
            <div class="subcard">
                <h3 class="timeline-title">Winter 2026 - Fall 2026</h3>
                Construction of Pipeline Trail Tacoma to Orangegate and Trailhead at Orangegate Park South.
            </div>
        </li> -->
        </ul>
    </div>
                        
</div>