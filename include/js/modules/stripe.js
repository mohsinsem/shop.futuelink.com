var space;
jQuery(document).ready(function(){
jQuery(document).find('.stripe-button-el').trigger('click');
	space = function(str,after){
		 if (!str) {
    }
    after = after || 4;
    var v = str.replace(/[^\d0-9]/g, ''),
        reg = new RegExp(".{" + after + "}", "g");
    return v.replace(reg, function (a) {
        return a + ' ';
    });
}
jQuery('#card_number').keyup(function(e){
  this.value = space(this.value, 4);
});
jQuery('#security_code').keyup(function(e)
{
  if (/\D/g.test(this.value))
  {
    // Filter non-digits from input value.
    this.value = this.value.replace(/\D/g, '');
  }
});
jQuery('#expiry_date').keypress(function (e) {
    var regex = new RegExp("^[0-9 /]+$");
    var str = String.fromCharCode(!e.charCode ? e.which : e.charCode);
    if (regex.test(str)) {
        return true;
    }

    e.preventDefault();
    return false;
});
});