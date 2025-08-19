<?php
include 'header.php';
$rsCats = $objDBCD14->query("SELECT * FROM tbl_gf_store_home_packages ORDER BY ID ASC");
$count = $objDBCD14->numRows($rsCats);
include 'bckdmenu.php';
?>
			
			<div class="row">
				<div class="col-md-12">
					<div id="dvMsg" style="display:none;" class="alert alert-success"></div>
					<div class="portlet box blue">
                        <div class="portlet-title">
                            <div class="caption">
                                <i class="fa fa-reorder"></i>Store home packages
                            </div>
                        </div>
						<div class="portlet-body">
							<div class="table-responsive">
                                <table class="table table-striped table-bordered table-advance table-hover">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Title</th>
                                    <th>Description</th>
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
                                                <td><?php echo $row->Name;?></td>
                                                <td><?php echo $row->Description;?></td>
                                                <td style="text-align:center" valign="middle">
                                                    <a href="single_store_publish.php?iFrm=18&id=<?php echo $row->Id;?>&frmId=<? echo $_REQUEST['frmId'];?>&fTypeId=<? echo $_REQUEST['fTypeId']?>" ><i class="fa fa-pencil"></i> </a>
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
