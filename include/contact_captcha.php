<?php
require_once __DIR__ . '/site_environment.php';

function contact_captcha_settings($environment)
{
	if ($environment === 'local') {
		return array('enabled' => false, 'site_key' => '', 'secret_key' => '');
	}

	$prefix = $environment === 'development' ? 'DEV' : 'PROD';
	$siteKey = getenv('CONTACT_RECAPTCHA_' . $prefix . '_SITE_KEY');
	$secretKey = getenv('CONTACT_RECAPTCHA_' . $prefix . '_SECRET_KEY');

	return array(
		'enabled' => true,
		'site_key' => $siteKey !== false && $siteKey !== ''
			? $siteKey
			: '6LdQt3QgAAAAAIXTvpIAKuVu0XbBo2CzfUNpl7Qo',
		'secret_key' => $secretKey !== false ? trim($secretKey) : ''
	);
}

function contact_captcha_verify($token, $secretKey, $environment)
{
	if ($secretKey === '' || !function_exists('curl_init')) {
		return false;
	}

	$curl = curl_init('https://www.google.com/recaptcha/api/siteverify');
	curl_setopt_array($curl, array(
		CURLOPT_POST => true,
		CURLOPT_POSTFIELDS => http_build_query(array(
			'secret' => $secretKey,
			'response' => $token
		)),
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_CONNECTTIMEOUT => 3,
		CURLOPT_TIMEOUT => 6,
		CURLOPT_SSL_VERIFYPEER => true,
		CURLOPT_SSL_VERIFYHOST => 2
	));

	$responseBody = curl_exec($curl);
	$httpStatus = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
	$curlFailed = $responseBody === false;
	curl_close($curl);

	if ($curlFailed || $httpStatus !== 200) {
		return false;
	}

	$response = json_decode($responseBody, true);
	if (!is_array($response) || empty($response['success']) || empty($response['hostname'])) {
		return false;
	}

	$hostname = strtolower($response['hostname']);
	$allowedHostnames = $environment === 'development'
		? array('dev.immast.org', 'devimmast.sunpharma.io')
		: array('immast.org', 'www.immast.org');

	return in_array($hostname, $allowedHostnames, true);
}
?>
