$(document).ready(function()
{
	function validate()
	{
		var errors = '';
		if ($("#txtTitleField").val()=='')
			errors += "- Please Enter Product Title<br />";
		if ($("#txtPrice").val()=='')
			errors += "- Please Enter Product Price<br />";
		if (!isFloat($("#txtPrice").val()))
			errors += "- "+BE_87+"<br />";
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
	
	$("#frm").submit(function(){
		return validate();
	});

	$('input[name="rdShipping"]:radio').click(function(){
		if($('input:radio[name=rdShipping]:checked').val() == '0')
		{
			$("#dvWt").hide();
			//$("#dvWtType").hide();
		}
		else if($('input:radio[name=rdShipping]:checked').val() == '1')
		{
			$("#dvWt").show();	
			//$("#dvWtType").show();	
		}
	});
	/*
$('input:radio[name=rdOfferFor]:checked')
*/
	function validatePromo()
	{
		var errors = '';
		if ($("#txtStDt").val() == '')
			errors += "- Please Select Start Date<br />";
		if ($("#txtEndDt").val() == '')
			errors += "- Please Select End Date<br />";
		if (Trim($("#txtPDiscount").val()) == '')
			errors += "- Please Enter Promotion Discount<br />";
		if ($("#txtPDiscount").val() != '')
		{
			if (!isFloat($("#txtPDiscount").val()))
				errors += "- Incorrect Value of Promotion Discount";
		}
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
	$("#btnPriceEml").click(function()
	{
		$('#imgEmlLdr').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		$.post("include/ajax/modules/ajxprodpromo.php", 
		   {
			   id:$("#id").val(), 
			   notes:$("#txtUserNotes").val(), 
			   groupId:$("#uNplanId").val(),
			   purpose:'sendsrvcemail'
		   },
			function(response){
				if(response)
				{
					showStickyErrorToast(response, '', 'success');
				}
			});	
	});
	$("#btnPromo").click(function(){
		if(validatePromo())
		{
			$('#promoLdr').ajaxStart(function() {
				$('#promoLdr').show();
			}).ajaxStop(function() {
				$('#promoLdr').hide();
			});
			$.post("include/ajax/modules/ajxprodpromo.php", 
			   {
				   stDt:$("#txtStDt").val(), 
				   endDt:$("#txtEndDt").val(), 
				   pDiscount:$("#txtPDiscount").val(), 
				   purpose:'save',
				   id:$('#id').val()
			   },
				function(response){
					if(response)
					{
						arrResponse = response.split('~');
						showStickyErrorToast(arrResponse[0], '', 'success');
					}
				});	
		}
	});
});