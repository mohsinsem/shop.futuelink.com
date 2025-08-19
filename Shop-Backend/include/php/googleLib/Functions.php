<?php

require_once $BACKEND_FOLDER.'include/php/googleLib/vendor/autoload.php';

class Functions
{
    public function secretKey($title)

    {
        $secretFactory = new \Dolondro\GoogleAuthenticator\SecretFactory();
        $secret = $secretFactory->create($_SERVER['SERVER_NAME'], "GSM Fastest");
        return $secret;
    }

    public function getSecretKey($secretKey)
    {
        return $secretKey;
    }

    public function qrImageGenerator($secret)
    {
        $qrImageGenerator = new \Dolondro\GoogleAuthenticator\QrImageGenerator\EndroidQrImageGenerator();
        $qrImage = $qrImageGenerator->generateUri($secret);
        return $qrImage;
    }

    public function authenticate($secretKey, $code)
    {
        $googleAuthenticator = new \Dolondro\GoogleAuthenticator\GoogleAuthenticator();
        if ($googleAuthenticator->authenticate($secretKey, $code)) 
        {
            return true;
        } else 
        {
            return false;
        }
    }

}
