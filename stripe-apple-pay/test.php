<?php

// Set your secret key. Remember to switch to your live secret key in production.
// See your keys here: https://dashboard.stripe.com/apikeys
$stripe = new \Stripe\StripeClient('sk_test_5TZswkaNUlIcjKQYHk31QRWY');

$stripe->applePayDomains->create(['domain_name' => 'example.com']);

?>