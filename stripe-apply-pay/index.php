<script src="https://js.stripe.com/v3/"></script>

<button id="apple-pay-button">Pay with Apple Pay</button>

<script>

    var stripe = Stripe('pk_live_ZPHuoDL4A8QdyCK20ZUvCpPM');
    var elements = stripe.elements();

    var applePayButton = elements.create('applePay', {
    paymentRequest: {
        country: 'US',
        currency: 'usd',
        total: {
        label: 'Your Product',
        amount: 10, // Amount in cents
        },
    },
    });

    applePayButton.mount('#apple-pay-button');

</script>