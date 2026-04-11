<?php
/**
 * BigDataCloud — Phone & Email Verification Sample
 * Run: BIGDATACLOUD_API_KEY=your-key php samples/verification.php
 */

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use BigDataCloud\BigDataCloudClient;

$client = BigDataCloudClient::fromEnvironment();

// 1. Phone Validation
echo "=== Phone Validation ===\n";
$phone = $client->verification->validatePhone('+61412345678', 'AU');
echo "Valid:         " . ($phone->isValid ? 'true' : 'false') . "\n";
echo "E.164:         {$phone->e164Format}\n";
echo "International: {$phone->internationalFormat}\n";
echo "National:      {$phone->nationalFormat}\n";
echo "Line Type:     {$phone->lineType}\n";
echo "Country:       {$phone->country->name} ({$phone->country->isoAlpha2})\n";

// 2. Phone Validation (invalid number)
echo "\n=== Phone Validation (invalid number) ===\n";
$invalid = $client->verification->validatePhone('+61199999999', 'AU');
echo "Valid:     " . ($invalid->isValid ? 'true' : 'false') . "\n";
echo "E.164:     {$invalid->e164Format}\n";
echo "Line Type: {$invalid->lineType}\n";

// 3. Phone by IP (pass end user IP — never server IP)
echo "\n=== Phone Validation by IP ===\n";
$byIp = $client->verification->validatePhoneByIp('+442012345678', '8.8.8.8');
echo "Valid:     " . ($byIp->isValid ? 'true' : 'false') . "\n";
echo "E.164:     {$byIp->e164Format}\n";
echo "Line Type: {$byIp->lineType}\n";
echo "Country:   {$byIp->country->name}\n";

// 4. Email Verification
echo "\n=== Email Verification ===\n";
$email = $client->verification->verifyEmail('user@bigdatacloud.com');
echo "Input:          {$email->inputData}\n";
echo "Valid:          " . ($email->isValid ? 'true' : 'false') . "\n";
echo "Syntax Valid:   " . ($email->isSyntaxValid ? 'true' : 'false') . "\n";
echo "Mail Server:    " . ($email->isMailServerDefined ? 'true' : 'false') . "\n";
echo "Spammer Domain: " . ($email->isKnownSpammerDomain ? 'true' : 'false') . "\n";
echo "Disposable:     " . ($email->isDisposable ? 'true' : 'false') . "\n";

// 5. Disposable email
echo "\n=== Email Verification (disposable) ===\n";
$disp = $client->verification->verifyEmail('test@mailinator.com');
echo "Valid:      " . ($disp->isValid ? 'true' : 'false') . "\n";
echo "Disposable: " . ($disp->isDisposable ? 'true' : 'false') . "\n";
