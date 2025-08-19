<?php
namespace Phppot;

class Config
{

    const ROOT_PATH = "https://shop.futuelink.com/stripe-apple-pay/";

    /* Stripe API test keys */
    const STRIPE_PUBLISHIABLE_KEY = "pk_live_ZPHuoDL4A8QdyCK20ZUvCpPM";

    const STRIPE_SECRET_KEY = "sk_live_KvaM3exPtsM7xCFviGyCSuVZ";

    const STRIPE_WEBHOOK_SECRET = "";

    const RETURN_URL = Config::ROOT_PATH . "/success.php";

    /* PRODUCT CONFIGURATIONS BEGINS */
    const PRODUCT_NAME = 'A6900 MirrorLess Camera';

    const PRODUCT_IMAGE = Config::ROOT_PATH . '/images/camera.jpg';

    const PRODUCT_PRICE = '1';

    const CURRENCY = 'usd';

    const US_SHIPPING = 7;

    const UK_SHIPPING = 12;
}
