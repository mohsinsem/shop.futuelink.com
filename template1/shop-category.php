<? include "template$THEME/shop-header-client.php"; ?>
<!--**********************************
	Content body start
***********************************-->

<style>
	.form-body{
		margin-top: 20px;
	}
	th:nth-child(2), th:nth-child(3){
		text-align: center;
	}
	td:nth-child(2), td:nth-child(3){
		text-align: center;
	}
	
</style>
<div class="content-body">
	<!-- row -->
	<div class="container-fluid">
		<div class="form-head mb-4">
			<h2 class="text-black font-w600 mb-0">Store Services Category</h2>
					
		</div>
		<div class="row">
			<div class="col-lg-12">
			
				<? if(isset ($_SESSION['GSM_FUS_ECustomerId']) && $_SESSION['GSM_FUS_ECustomerId'] != '' && $isMerchant == 1 && $isDisableMerchantStore == 0 && $storeName == ''){ ?>
					
					<a href="javascript:void(0)" class="ctButtons btn btn-rounded btn-primary cantAdd" style="margin-bottom: 10px; "><span class="btn-icon-start"><i class="fa fa-plus color-primary"></i></span> Add New </a>
				
				<? }else{ ?>
				
					<a href="<? echo $BASE_URL;?>shop/addcategory" class="ctButtons btn btn-rounded btn-primary" style="margin-bottom: 10px; "><span class="btn-icon-start"><i class="fa fa-plus color-primary"></i></span> Add New </a>
				
				<? } ?>
				
				
				
				<div class="table-responsive table-hover fs-14">
					<table class="table display mb-4 dataTablesCard " id="example5">
						<thead>
							<tr>
								<th><strong>Category Name</strong></th>
                                <th><strong>Status</strong></th>
                                <th><strong>Action</strong></th>
							</tr>
						</thead>
						<tbody>
                            <?
                            if($totalRecords != 0)
                            {
                                $i = 0;
                                while($row = $objDBCD14->fetchNextObject($rs))
                                {
                                ?>
                                    <tr>
                                       
										<td><span class="text-black text-nowrap"> <?php echo ($row->Category ? $row->Category : '-'); ?> </span></td>
										
										<td><span class="inline-text-tag badge badge<?php echo ($row->DisableCategory == 0 ? '-success' : '-danger'); ?>"> 
										<?php echo ($row->DisableCategory == 0 ? 'Enable' : 'Disable'); ?> </span></td>
										
										<td>
											<a href="<? echo $BASE_URL.'shop/addcategory/'.$row->CategoryId;?>">
												<i class="fa fa-edit color-primary"> Edit </i>
											</a>
										</td>
                                    </tr>
                            <?
                                    $i++;
                                }
                            }
                            else
                                echo '<tr><td colspan="6" class="text-center">No Records Found!</td></tr>';
                            ?>
                        </tbody>
					</table>
					<div class="toolbar-bottom">
                        <div class="toolbar">
                            <div class="sorter">
                               
                            </div>
                        </div>
						
                    </div>
				</div>
			</div>
		</div>
	</div>
</div>
<!--**********************************
	Content body end
***********************************-->

<? include "template$THEME/shop-footer-client.php"; ?>

	<script>
	$(document).on('click','.cantAdd',function (){		
		swal({
		  title: 'Add Store Link',
		  text: "Please set a link of your store then you can add categories",
		  timer: 7000,
		  type: 'warning',
		  confirmButtonText: "Go to profile",
		  showCancelButton: false,
		  showConfirmButton: true
		}).then(
		  function () {
			  window.location = "<? echo $BASE_URL.'shop/account'; ?>";
		  },
		 
		)
	});
	</script>
