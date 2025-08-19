<div class="portlet box blue">
    <div class="portlet-title">
        <div class="caption">
            <i class="fa fa-reorder"></i>Payments
        </div>
    </div>
    <div class="portlet-body form">
		<div class="form-body">
			<div class="form-group">
				<label class="col-md-2 control-label"><? echo 'On Hold USD Payments Days'; ?>:</label>
				<div class="col-md-4">
					<input type="text" class="form-control" name="txtOnHold" id="txtOnHold" value="<?php echo($on_hold);?>" />
				</div>
			</div>
		</div>
		<div class="form-actions fluid">
			<div class="col-md-offset-4 col-md-8">
				<button type="button" <?php if($IS_DEMO) echo 'disabled="disabled"';?> id="btnOnHold" name="btnOnHold" class="btn green"><? echo $BE_LBL_72; ?></button>
				<img id="imgOnHold" style="display:none;" src="../assets/img/loading.gif" border="0" alt="Please wait..." />
			</div>
		</div>
    </div>
</div>