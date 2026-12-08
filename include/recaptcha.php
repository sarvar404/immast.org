<?php
function immast_recaptcha_load_env()
{
	static $loaded = false;
	if ($loaded) {
		return;
	}
	$loaded = true;

	$envFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
	if (!is_readable($envFile)) {
		return;
	}

	$lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
	foreach ($lines as $line) {
		$line = trim($line);
		if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
			continue;
		}

		list($name, $value) = explode('=', $line, 2);
		$name = trim($name);
		$value = trim($value);
		if (!preg_match('/\A[A-Z0-9_]+\z/', $name) || getenv($name) !== false) {
			continue;
		}
		if (strlen($value) >= 2 && (($value[0] === '"' && substr($value, -1) === '"') || ($value[0] === "'" && substr($value, -1) === "'"))) {
			$value = substr($value, 1, -1);
		}

		putenv($name . '=' . $value);
		$_ENV[$name] = $value;
		$_SERVER[$name] = $value;
	}
}

function immast_recaptcha_site_key()
{
	immast_recaptcha_load_env();
	$siteKey = getenv('IMMAST_RECAPTCHA_SITE_KEY');
	if ($siteKey === false || $siteKey === '') {
		$siteKey = getenv('CAREER_RECAPTCHA_SITE_KEY');
	}
	return $siteKey !== false ? trim($siteKey) : '';
}

function immast_recaptcha_secret_key()
{
	immast_recaptcha_load_env();
	$secret = getenv('IMMAST_RECAPTCHA_SECRET_KEY');
	if ($secret === false || trim($secret) === '') {
		$secret = getenv('CAREER_RECAPTCHA_SECRET_KEY');
	}
	return $secret !== false ? trim($secret) : '';
}

function immast_recaptcha_verify($token, $environment)
{
	$secret = immast_recaptcha_secret_key();
	if (!is_string($token) || trim($token) === '' || $secret === '' || !function_exists('curl_init')) {
		return false;
	}

	$postFields = array(
		'secret' => $secret,
		'response' => trim($token)
	);
	if (isset($_SERVER['REMOTE_ADDR']) && $_SERVER['REMOTE_ADDR'] !== '') {
		$postFields['remoteip'] = $_SERVER['REMOTE_ADDR'];
	}

	$curl = curl_init('https://www.google.com/recaptcha/api/siteverify');
	curl_setopt_array($curl, array(
		CURLOPT_POST => true,
		CURLOPT_POSTFIELDS => http_build_query($postFields),
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_CONNECTTIMEOUT => 4,
		CURLOPT_TIMEOUT => 8,
		CURLOPT_SSL_VERIFYPEER => true,
		CURLOPT_SSL_VERIFYHOST => 2
	));

	$responseBody = curl_exec($curl);
	$httpStatus = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
	$requestFailed = $responseBody === false;
	curl_close($curl);
	if ($requestFailed || $httpStatus !== 200) {
		return false;
	}

	$verification = json_decode($responseBody, true);
	if (!is_array($verification) || empty($verification['success']) || empty($verification['hostname'])) {
		return false;
	}

	$allowedHosts = array(
		'local' => array('localhost', '127.0.0.1'),
		'development' => array('dev.immast.org'),
		'production' => array('immast.org', 'www.immast.org')
	);
	$hostname = strtolower($verification['hostname']);
	return in_array($hostname, isset($allowedHosts[$environment]) ? $allowedHosts[$environment] : array(), true);
}
?>
