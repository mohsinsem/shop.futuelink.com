<?php
include 'header.php';
$rsCats = $objDBCD14->query("SELECT pp.*, c.UserName,CONCAT(c.FirstName,' ',c.LastName) as FullName,hp.Name FROM tbl_gf_home_packages_purchase as pp JOIN tbl_gf_customers as c on pp.CustId = c.CustomerId LEFT JOIN tbl_gf_store_home_packages as hp ON pp.PckgId = hp.Id ORDER BY Id ASC");
$count = $objDBCD14->numRows($rsCats);
include 'bckdmenu.php';
?>
			
			<div class="row">
				<div class="col-md-12">
					<div id="dvMsg" style="display:none;" class="alert alert-success"></div>
					<div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i>Advertisement Requests
                            </div>
                        </div>
						<div class="portlet-body">
							<div class="table-responsive">
                                <table class="table table-striped table-bordered table-advance table-hover">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Merchant Name</th>
                                    <th>Package Title</th>
                                    <th>Days</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Banner Image</th>
                                    <th>Status</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody id="">
                                    <?php
                                    if($count != 0)
                                    {
										$i = 1;
                                        while($row = $objDBCD14->fetchNextObject($rsCats))
                                        {
                                        ?>
                                            <tr>
                                                <td><? echo $i; ?></td>
                                                <td><?php echo $row->FullName;?></td>
                                                <td><?php echo $row->Name;?></td>
                                                <td><?php echo $row->PckgDays;?></td>
                                                <td><?php echo date('d M Y',strtotime($row->StartDate));?></td>
                                                <td><?php echo date('d M Y',strtotime($row->EndDate));?></td>
                                                <td>
												<? if($row->ThumbImg != ''){ ?>
													<img src="<?php echo getDomainName().'/uplds1/'.$row->ThumbImg; ?>" width="60" />
												<? } ?>
												</td>
                                                <td><?php echo '<span class="label label-'.($row->IsPublished == 1 ? 'success' : 'warning').'">'.($row->IsPublished == 1 ? 'Published' : 'Pending').'</span>';?></td>
                                                <td style="text-align:center" valign="middle">
                                                    <a href="advertisement.php?iFrm=18&id=<?php echo $row->Id;?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" ><i class="fa fa-pencil"></i> </a>
                                                </td>
                                            </tr>
                                        <?
                                        $i++; }
                                    }
                                    else
                                        echo "<tr><td colspan='4'>$BE_GNRL_9</td></tr>";
                                    ?>
                                </tbody>
                                </table>
                                <input type="hidden" name="hw" id="hw" value="5" />
							</div>
						</div>
                    </div>
				</div>
			</div>
			<!-- END PAGE CONTENT-->
		</div>
	</div>
	<!-- END CONTENT -->
</div>
<!-- END CONTAINER -->
<?php include 'footer.php'; ?>
<script type="text/javascript" src="../assets/sortable/jquery-ui-1.7.1.custom.min.js"></script>
