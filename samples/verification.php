<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use BigDataCloud\BigDataCloudClient;

$client = BigDataCloudClient::fromEnvironment();
$api = $client->verification;

$email = $api->verifyEmail(BigDataCloudClient::EXAMPLE_EMAIL);
echo 'email ', json_encode($email->isValid), PHP_EOL;

$phone = $api->validatePhone(BigDataCloudClient::EXAMPLE_PHONE, BigDataCloudClient::EXAMPLE_COUNTRY_CODE);
echo $phone->e164Format, PHP_EOL;

$byIp = $api->validatePhoneByIp(BigDataCloudClient::EXAMPLE_PHONE, BigDataCloudClient::EXAMPLE_IP);
echo $byIp->lineType, PHP_EOL;
