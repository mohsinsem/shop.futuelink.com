$(document).ready(function()
{
	function validatePassword()
	{
		var errors = '';
		if ($("#txtPass").val()=='')
		{
			errors += "- Please Enter Password<br />";
			$("#txtPass").focus();
		}
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
	function validateNL()
	{
		var errors = '';
		if ($("#ltrId").val() == '0')
		{
			errors += "- Please Select Newsletter<br />";
		}
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
	function validateCE()
	{
		var errors = '';
		if (Trim($("#txtCEmailSubj").val()) == '')
		{
			errors += "- Please Enter Subject<br />";
		}
		if (Trim($("#txtCEmailSubj").val()) == '')
		{
			errors += "- Please Enter Message<br />";
		}
		txtCEmailMsg
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, BE_ERR, 'error');
			return false;
		}
	}
	$("#btnChPwd").click(function(){
		$('#statusLoader').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		$.post("include/ajax/modules/ajxoverview.php", 
		   {
			   purpose:'chPwd',
			   id:$('#id').val()
		   },
			function(response){
				if(response)
				{
					showStickyErrorToast(response, '', 'success');
				}
			});	
	});
	$("#btnChPin").click(function(){
		$('#statusLoader').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		$.post("include/ajax/modules/ajxoverview.php", 
		   {
			   purpose:'chPin',
			   id:$('#id').val()
		   },
			function(response){
				if(response)
				{
					showStickyErrorToast(response, '', 'success');
				}
			});	
	});
	$("#btnSave").click(function(){
		$('#statusLoader99').ajaxStart(function() {
			$(this).show();
		}).ajaxStop(function() {
			$(this).hide();
		});
		
		var allowCrdsTrnsfr = 0;
		var addfunds = 0;
		var autoFllCrdts = 0;
		var rmvAllSrvcs = 0;
		var allowAPI = 0;
		var allowPayURL = 0;
		var allowWithDraw = 0;
		var disableUser = 0;
		var newSystemSecurity = 0;
		var allowTrading = 0;
		var allowCountryRest = 0;
		var manualFiles = 0;
		var buyCr = 0;
		var merchant = 0;
		var allowBackend = 0;
		var isDisable = 0;
		var allowPublishServToHome = 0;
		var allowWithDrawUsd = 0;
		var allowOtp = 0;
		
		if(document.getElementById('rdMerchantAccount1').checked)
			merchant = 1;
		if(document.getElementById('rdAllowCrdtTransfr1').checked)
			allowCrdsTrnsfr = 1;
		if(document.getElementById('rdAddFunds1').checked)
			addfunds = 1;
		if(document.getElementById('rdAllowPayFromUrl1').checked)
			allowPayURL = 1;
		if(document.getElementById('rdAllowWithDraw1').checked)
			allowWithDraw = 1;
		if(document.getElementById('rdAllowWithDrawUsd1').checked)
			allowWithDrawUsd = 1;
		if(document.getElementById('rdAllowOtp1').checked)
			allowOtp = 1;
		if(document.getElementById('rdAllowTrading1').checked)
			allowTrading = 1;
		if(document.getElementById('rdAllowRestriction1').checked)
			allowCountryRest = 1;
		if(document.getElementById('rdAllowFiles1').checked)
			manualFiles = 1;
		if(document.getElementById('rdActivate2').checked)
			disableUser = 1;
		if(document.getElementById('rdNewSystemSecurity1').checked)
			newSystemSecurity = 1;
		if(document.getElementById('rdAdminRights1').checked)
			allowBackend = 1;
		if(document.getElementById('rdMerchantStore1').checked)
			isDisable = 1;
		if(document.getElementById('rdAllowServToHome1').checked)
			allowPublishServToHome = 1;
		
		$.post("include/ajax/modules/ajxoverview.php", 
		   {
			   purpose:'save',
			   autoFllCrdts:autoFllCrdts, 
			   allowCrdsTrnsfr:allowCrdsTrnsfr, 
			   addfunds:addfunds, 
			   allowWithDraw:allowWithDraw, 
			   allowWithDrawUsd:allowWithDrawUsd, 
			   allowTrading:allowTrading, 
			   allowCountryRest:allowCountryRest, 
			   manualFiles:manualFiles, 
			   rmvAllSrvcs:rmvAllSrvcs, 
			   allowPayURL:allowPayURL, 
			   allowAPI:allowAPI, 
			   disableUser:disableUser, 
			   merchant:merchant, 
			   newSystemSecurity:newSystemSecurity, 
			   buyCr:buyCr, 
			   allowBackend:allowBackend, 
			   isDisable:isDisable, 
			   allowOtp:allowOtp, 
			   allowPublishServToHome:allowPublishServToHome, 
			   planId:$('#planId').val(), 
			   reason:$('#txtReason').val(), 
			   reasonCreditTransfer:$('#txtReasonCreditTransfer').val(), 
			   reasonAddFunds:$('#txtReasonAddFunds').val(), 
			   reasonPayURL:$('#txtReasonPayURL').val(), 
			   adminGroupId: $('#adminGroupId').val(), 
			   id:$('#id').val()
		   },
			function(response){
				if(response)
				{
					showStickyErrorToast(response, '', 'success');
				}
			});	
	});
	$("#btnChangePwd").click(function(){
		if(validatePassword())
		{
			$('#statusLoader98').ajaxStart(function() {
				$(this).show();
			}).ajaxStop(function() {
				$(this).hide();
			});
			$.post("include/ajax/modules/ajxoverview.php", 
			   {
				   purpose:'changePwd',
				   pwd:$("#txtPass").val(), 
				   id:$('#id').val()
			   },
				function(response){
					if(response)
					{
						showStickyErrorToast(response, '', 'success');
					}
				});	
		}
	});
	$("#btnSendEml").click(function(){
		if(validateNL())
		{
			$('#statusLoader97').ajaxStart(function() {
				$(this).show();
			}).ajaxStop(function() {
				$(this).hide();
			});
			$.post("include/ajax/modules/ajxoverview.php", 
			   {
				   purpose:'sendEml',
				   ltrId:$("#ltrId").val(), 
				   userId:$('#id').val()
			   },
				function(response){
					if(response)
					{
						showStickyErrorToast(response, '', 'success');
					}
				});	
		}
	});
	$("#btnSendCEml").click(function(){
		if(validateCE())
		{
			$('#statusLoader99').ajaxStart(function() {
				$('#statusLoader99').show();
			}).ajaxStop(function() {
				$('#statusLoader99').hide();
			});
			$.post("include/ajax/modules/ajxoverview.php", 
			   {
				   purpose:'sendCEml',
				   subject:$("#txtCEmailSubj").val(), 
				   msg:$('#txtCEmailMsg').val(), 
				   userId:$('#userId').val()
			   },
				function(response){
					if(response)
					{
						showStickyErrorToast(response, '', 'success');
					}
				});	
		}
	});
	$("#btnSendEml_rtl").click(function(){
		if(validateNL())
		{
			$('#statusLoader97').ajaxStart(function() {
				$(this).show();
			}).ajaxStop(function() {
				$(this).hide();
			});
			$.post("include/ajax/modules/ajxoverview.php", 
			   {
				   purpose:'sendEml_rtl',
				   ltrId:$("#ltrId").val(), 
				   email:$('#email').val()
			   },
				function(response){
					if(response)
					{
						showStickyErrorToast(response, '', 'success');
					}
				});	
		}
	});
	$("#btnSendCEml_rtl").click(function(){
		if(validateCE())
		{
			$('#statusLoader99').ajaxStart(function() {
				$('#statusLoader99').show();
			}).ajaxStop(function() {
				$('#statusLoader99').hide();
			});
			$.post("include/ajax/modules/ajxoverview.php", 
			   {
				   purpose:'sendCEml_rtl',
				   subject:$("#txtCEmailSubj").val(), 
				   msg:$('#txtCEmailMsg').val(), 
				   email:$('#email').val()
			   },
				function(response){
					if(response)
					{
						showStickyErrorToast(response, '', 'success');
					}
				});	
		}
	});
});
function showAdminRghts()
{
	if(document.getElementById('rdAdminRights1').checked)
	{
		$('#rwAdmin').show();
	}
	else
		$('#rwAdmin').hide();
}
function showReason()
{
	if(document.getElementById('rdUserStatus1').checked)
	{
		$('#rwReason').hide();
	}
	else
		$('#rwReason').show();
}
function showReasonTransferFunds()
{
	if(document.getElementById('rdAllowCrdtTransfr1').checked)
	{
		$('#rwReasonCreditTransfer').hide();
	}
	else
		$('#rwReasonCreditTransfer').show();
}
function showReasonAddFunds()
{
	if(document.getElementById('rdAddFunds1').checked)
	{
		$('#rwReasonAddFunds').hide();
	}
	else
		$('#rwReasonAddFunds').show();
}
function showReasonPayFromURL()
{
	if(document.getElementById('rdAllowPayFromUrl1').checked)
	{
		$('#rwReasonPayURL').hide();
	}
	else
		$('#rwReasonPayURL').show();
}