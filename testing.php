<?php 
	//include __DIR__ . '/vendor/autoload.php';
	$bot = new \TelegramBot\Api\BotApi('2060004448:AAFxKa694Bb-M0DVLopeDlp6BmE2TAyGvsE');
	echo $botName = $bot->getMe()->getUsername();
	die();