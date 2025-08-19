$(document).ready(function()
{
	doCalculations();
	function validate()
	{
		var errors = '';
		if ($("#txtFName").val()=='')
			errors += "- Please Select 'First Name'<br />";
		if ($("#txtLName").val()=='')
			errors += "- Please Select 'Last Name'<br />";
		if ($("#txtUserEmail").val()=='')
			errors += "- Please Select 'User Name'<br />";
		if ($("#txtPwd").val()=='')
			errors += "- Please Select 'Password'<br />";
		if ($("#branchId").val()=='-1')
			errors += "- Please Select 'Branch'<br />";
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, CUST_ERR, 'error');
			return false;
		}
	}

	function validateMe()
	{
		var errors = '';
		if ($("#txtCredits").val()=='')
			errors += "- "+CUST_BC_1+".<br />";
		if(document.getElementById('pMethod1'))
		{
			if(document.getElementById('pMethod1').checked)
			{
				if ($("#txtAddress").val()=='')
					errors += CUST_LBL_13+"<br />";
				if ($("#txtCity").val()=='')
					errors += CUST_LBL_14+"<br />";
				if ($("#txtState").val()=='')
					errors += CUST_LBL_15+"<br />";
				if ($("#txtZip").val()=='')
					errors += CUST_LBL_16+"<br />";
			}
		}
		if (!isFloat(document.getElementById('txtCredits').value))
			errors += "- "+CUST_BC_2+".<br />";
		if($("#minCr").val() != '0' && $("#minCr").val() != '')
		{
			if (parseFloat($("#txtCredits").val()) < parseFloat($("#minCr").val()))
				errors += "- Credits can not be lesser than "+$("#minCr").val()+".<br />";
		}
		if($("#maxCr").val() != '0' && $("#maxCr").val() != '')
		{
			if (parseFloat($("#txtCredits").val()) > parseFloat($("#maxCr").val()))
				errors += "- Credits can not be greater than "+$("#maxCr").val()+".<br />";
		}
		if (errors=='')
			return true;
		else
		{
			$("#dvError").html(errors);
			$("#dvError").show();
			return false;
		}
	}

	function validateBO()
	{
		var errors = '';
		if ($("#txtBOCredits").val()=='')
			errors += "- "+CUST_BC_1+".<br />";
		if (!isFloat(document.getElementById('txtBOCredits').value))
			errors += "- "+CUST_BC_2+".<br />";
		if (errors=='')
			return true;
		else
		{
			showStickyErrorToast(errors, CUST_ERR, 'error');
			return false;
		}
	}

	function doCalculations()
	{
		if (document.getElementById('txtCredits').value && $('#txtCredits').val() != '')
		{
		    if($('select[name=pMethod]').length) {
    			var checkedValue = $('select[name=pMethod]').val();
				//alert(checkedValue);
            }else{
                var myRadio = $('input[name=pMethod]');
    			var checkedValue = myRadio.filter(':checked').val();
            }
			var fee = 0;
			$('#dvAddrInfo').hide();
			if(checkedValue == '1')
			{
				fee = $('#hdFee1').val();
				$('#dvAddrInfo').show();
			}
			else
			{
				fee = $('#hdFee'+checkedValue).val();
			}
			fee = ToDecimal2(fee);
			var maxCredits = $('#hdMaxCredits'+checkedValue).val();
			var minCredits = $('#hdMinCredits'+checkedValue).val();
			var fieldValue = $('#txtCredits').val();
			
			//alert(fieldValue);
			//alert(minCredits);
			
			if(fieldValue == 0 || fieldValue == '' || parseFloat(fieldValue) < parseFloat(minCredits)){
				
				//alert(fieldValue);
				
				$('#txtCredits').val(minCredits);
				$('#txtCreditsMsg').html('(Minimum Credits ' + minCredits+')');
			}
			/* if(fieldValue > maxCredits){
				$('#txtCredits').val(maxCredits);
				$('#txtCreditsMsg').html('(Minimum Credits ' + minCredits+' & Maximum Credits ' + maxCredits+'  )');
			}
			 */
			
			//alert(fieldValue);
			//alert(minCredits);
			
			/* if(parseFloat(fieldValue) < parseFloat(minCredits)){
				alert('Hi');
				$('#txtCredits').val(minCredits)
				if(fieldValue > 0){
					$('#txtCreditsMsg').html('<div class="alert alert-danger" >Minimum Credits ' + minCredits+'</div>');
				}
				else{
					$('#txtCreditsMsg').html('');
				}	
			}else{
				$('#txtCreditsMsg').html('');
			} */
			/* if(minCredits > 0){
				$('#txtCreditsMsg').html('<div class="alert alert-primary" >Minimum Credits ' + minCredits+'</div>');
			}	
			else{
				$('#txtCreditsMsg').html('');
			} */
			
			/* var vat = $('#hdVat'+checkedValue).val();
			if(Trim(vat) == '')
				vat = 0;
			vat = ToDecimal2(vat);
			 */
			
			var vat = 0;	
			var flat = $('#hdFlat'+checkedValue).val();
			if(Trim(flat) == '')
				flat = 0;
			
			var feeRadar = $('#hdRadarFee'+checkedValue).val();
			if(Trim(feeRadar) == '')
				feeRadar = 0;
			
			var feeReal = $('#hdFeeReal'+checkedValue).val();
			if(Trim(feeReal) == '')
				feeReal = 0;
			
			var flatReal = $('#hdFlatReal'+checkedValue).val();
			if(Trim(flatReal) == '')
				flatReal = 0;
			
			var feeTax = $('#hdFeeTax'+checkedValue).val();
			if(Trim(feeTax) == '')
				feeTax = 0;
			
			var feeActual = 0;
			feeActual = fieldValue * (feeReal/100)
			feeActual = parseFloat(feeActual) + parseFloat(flatReal);
			vat = feeActual * (feeTax/100);
			vat = ToDecimal2(vat);
			
			var symbol = $('#currSymbol').val();
			
			if(checkedValue == 32 || checkedValue == 33 || checkedValue == 34){
				// show transaction field only when payment method is Bank Transfers
				$('.transactionIdDiv').fadeIn();
			}
			else{
				$('.transactionIdDiv').fadeOut();
			}
			/*$("#tdTotalPrice").html($('#txtCredits').val() + ' ' + symbol);
			$("#tdPaymentFee").html(fee + ' %');*/
			//var feePercent = Math.round(parseFloat(fee/100));
			var feePercent = ToDecimal2(parseFloat(fee/100));
			var percentage = ToDecimal2(parseFloat($('#txtCredits').val() * feePercent));
			/*$("#tdFeeAmount").html(ToDecimal2(Round(percentage)) + ' ' + symbol);*/
			var price = parseFloat($('#txtCredits').val());
			var totalToPay = parseFloat(percentage)+parseFloat(price);
			
			var current_balance = parseFloat($('.balance').text());			   
			var TOTAL_PAY = 0;
			var TAX_PERCENT = 0;
			var FEE_TAX = '';
			var current_balance = parseFloat($('.balance').text());
			var AMOUNT_WITH_FEE = 0;
			var otherFees = 0;
			var TAX2 = '';
			otherFees = parseFloat(flat)+parseFloat(feeRadar);
			
			if (fee)  
			{
			  var tax_percent = parseFloat(fee/100) * price;
			  var total_pay = current_balance + price;
			  AMOUNT_WITH_FEE = parseFloat(price) + parseFloat(tax_percent);
			  arr = new Array(); 
			  TOTAL_PAY = Round(total_pay);	  
			  TAX_PERCENT = ToDecimal2(tax_percent);	
			  FEE_TAX = 'Transaction Fee : ('+fee+'% + ' + otherFees + ' + ' + vat +')';	
			  TAX2 = '0';	
			  //arr[4] = 'Tax Due';	 
			}
			else
			{
				var tax_percent = 0;
				var total_pay = current_balance + price;
				AMOUNT_WITH_FEE = parseFloat(price) + parseFloat(tax_percent);
				arr = new Array(); 
				TOTAL_PAY = ToDecimal2(total_pay);
				TAX_PERCENT = ToDecimal2(tax_percent);	
				FEE_TAX = 'Transaction Fee : 0%';	
				TAX2 = '0';	
				//arr[4] = 'Tax Due';	
			}
			var VAT_TAX = '';
			if(vat > 0)  
			{
			  var vat_percent = parseFloat(vat/100) * AMOUNT_WITH_FEE;
			  var total_pay = current_balance + AMOUNT_WITH_FEE;
			  TOTAL_PAY = ToDecimal2(parseFloat(total_pay) + parseFloat(vat_percent));
			  VAT_PERCENT = ToDecimal2(vat_percent);
			  VAT_TAX = 'VAT Tax : '+feeTax+'%';	
			  TAX2 = '0';	
			}
			else
			{
				var vat_percent = 0;
				var total_pay = current_balance + AMOUNT_WITH_FEE;
				TOTAL_PAY = ToDecimal2(total_pay);
				VAT_PERCENT = ToDecimal2(vat_percent);	
				VAT_TAX = 'VAT Tax : 0%';	
				TAX2 = '0';	
			}
			
			
			var TAX_PERCENT_WITHFLAT = ToDecimal2(parseFloat(flat) + parseFloat(TAX_PERCENT));
			
			$('.total').html(ToDecimal2(parseFloat(price)+ parseFloat(current_balance)));
			$('.tax').html(ToDecimal2(TAX_PERCENT_WITHFLAT));
			$('.taxname').html(FEE_TAX);
			$('.tax2').html(TAX2);
			$('.vatname').html(VAT_TAX);
			$('.vat').html(vat);
			$('.flat').html(flat);
			//$('.taxname2').html(arr[4]);
			$('.total-paynow').text(ToDecimal2(parseFloat($('#txtCredits').val())+parseFloat($('.tax').text())+parseFloat($('.tax2').text())+parseFloat($('.vat').text())));
			
			$("#grdTotal").val(ToDecimal2(parseFloat(price)+parseFloat(TAX_PERCENT)+parseFloat(TAX2)+parseFloat(VAT_PERCENT)));
			$("#tdTotalToPay").html(ToDecimal2(parseFloat(price)+parseFloat(TAX_PERCENT)+parseFloat(TAX2)+parseFloat(VAT_PERCENT)+parseFloat(flat)));
			
			if($('.updateno').val()==''){
				$('.updateno').val('0');
			}       
			/*$("#tdTotalToPay").html(ToDecimal2(totalToPay) + ' ' + symbol);
			$("#grdTotal").val(ToDecimal2(totalToPay));*/
/*			if(document.getElementById('ppPayment1').checked)
			{
			}
			else if(document.getElementById('ppmPayment2').checked)
			{
				$("#tdTotalPrice").html($('#txtCredits').val() + ' ' + symbol);
				$("#tdPaymentFee").html('0.0 %');
				$("#tdFeeAmount").html('0.00 ' + symbol);
				$("#tdTotalToPay").html(ToDecimal2($('#txtCredits').val()) + ' ' + symbol);
				$("#grdTotal").val(ToDecimal2($('#txtCredits').val()));
			}
			else if(document.getElementById('ppmPayment3').checked)
			{
				$("#tdTotalPrice").html($('#txtCredits').val() + ' ' + symbol);
				$("#tdPaymentFee").html('0.0 %');
				$("#tdFeeAmount").html('0.00 ' + symbol);
				$("#tdTotalToPay").html(ToDecimal2($('#txtCredits').val()) + ' ' + symbol);
				$("#grdTotal").val(ToDecimal2($('#txtCredits').val()));
			}*/
		}
	}
	
	$("#txtCredits").keyup(function(){
		
		var _changeInterval = null;
		// wait untill user type in something
		// Don't let call setInterval - clear it, user is still typing
		clearInterval(_changeInterval)
		_changeInterval = setInterval(function() {
			
    		doCalculations();
			
			clearInterval(_changeInterval)
		}, 1500);
		
	});
	
	function setPaymentDtls(i)
	{
		var dtls = $('#hdDtl'+i).html();
		if(dtls != undefined){
			$("#tdPmntMthdDtls").html(""+dtls);
		}
		else{
			$("#tdPmntMthdDtls").html("");
		}
		if(dtls == "")
			$("#tdPmntMthdDtls").html("-");
	}
	
    $("input[name='pMethod']").on("change", function () {
		setPaymentDtls(this.value);
		doCalculations();
    });
	
	// This is not required
	/* var _changeInterval = null;
    $("input[name='pMethod']").on("keyup", function () {
		
		alert('Hi 1');
		
		 // wait untill user type in something
		// Don't let call setInterval - clear it, user is still typing
		clearInterval(_changeInterval)
		_changeInterval = setInterval(function() {
			
			alert('Hi 2');
			
			setPaymentDtls(this.value);
    		doCalculations();
			
			clearInterval(_changeInterval)
		}, 2000);
			
    
    }); */
	$("#frm").submit(function(){
		return validateMe();
	});
	$("#frmBO").submit(function(){
		return validateBO();
	});
	$("#btnSave").click(function(){
		if(validate())
		{			
			$('#statusLoader').ajaxStart(function() {
				$(this).show();
	
			}).ajaxStop(function() {
				$(this).hide();
			});
			if(document.getElementById('disableUser').checked)
				disableUser = 1;
			else
				disableUser = 0;			
			if(document.getElementById('isAdmin').checked)
				isAdmin = 1;
			else
				isAdmin = 0;			
			$.post("include/ajax/modules/ajxuser.php", 
			   {
				   fName:$('#txtFName').val(), 
				   lName:$('#txtLName').val(),
				   userName:$('#txtUserEmail').val(),
				   userPwd:$('#txtPwd').val(),
				   branchId:$('#branchId').val(),
				   disableUser:disableUser,
				   isAdmin:isAdmin,
				   comments:$('#txtComments').val(),
				   id:$('#id').val()
			   },
				function(response){
					if(response)
					{
						arrResponse = response.split('~');
						if(arrResponse[1] == 1)
						{
						   $('#txtFName').val('');
						   $('#txtLName').val('');
						   $('#txtUserEmail').val('');
						   $('#txtPwd').val('');						   
						}
						$('#txtFName').focus();
						$('#btnSave').disabled = false;
						$("#errors_div").html(arrResponse[0]);
						$("#errors_div").fadeIn("slow");
					}
				});	
		}
	});
});