function promotionTimer(PROMO_DATE, idTimer)
{
//    var countDownDate = new Date("Jul 15, 2018 15:37:25").getTime();
    var countDownDate = new Date(PROMO_DATE).getTime();
    // Update the count down every 1 second
    var x = setInterval(function() {
    
	// Get todays date and time
	var now = new Date().getTime();
	// Find the distance between now an the count down date
	var distance = countDownDate - now;
    
	// Time calculations for days, hours, minutes and seconds
	var days = Math.floor(distance / (1000 * 60 * 60 * 24));
	var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
	var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
	var seconds = Math.floor((distance % (1000 * 60)) / 1000);
    
	// Display the result in the element with id="promoTimer"
	var timerTxt = '';
	if(days > 0)
		timerTxt = days + " days ";
	timerTxt = timerTxt + hours + " hr " + minutes + " min " + seconds + " sec";
	//document.getElementById(idTimer).innerHTML = days + "d " + hours + "h " + minutes + "m " + seconds + "s ";
	document.getElementById(idTimer).innerHTML = timerTxt;
    
      // If the count down is finished, write some text 
/*      if (distance < 0) {
        clearInterval(x);
        document.getElementById(idTimer).innerHTML = "EXPIRED";
      }*/
    }, 100);
}