<?php
/**
 * Return canonical URLs for known deployment hosts without trusting arbitrary
 * Host or X-Forwarded-Proto header values.
 */
function immast_site_environment()
{
	$host = strtolower(trim(isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost'));

	if (preg_match('/\A(localhost|127\.0\.0\.1)(?::([0-9]{1,5}))?\z/D', $host, $matches)) {
		$port = isset($matches[2]) ? (int) $matches[2] : null;
		if ($port === null || ($port >= 1 && $port <= 65535)) {
			return array(
				'environment' => 'local',
				'is_dev' => false,
				'site_root' => 'http://' . $host . '/immast.org/'
			);
		}
	}

	if (in_array($host, array('dev.immast.org', 'devimmast.sunpharma.io'), true)) {
		return array(
			'environment' => 'development',
			'is_dev' => true,
			'site_root' => 'https://dev.immast.org/'
		);
	}

	if (in_array($host, array('immast.org', 'www.immast.org'), true)) {
		return array(
			'environment' => 'production',
			'is_dev' => false,
			'site_root' => 'https://immast.org/'
		);
	}

	// Unknown or malformed hosts never become part of generated URLs.
	return array(
		'environment' => 'production',
		'is_dev' => false,
		'site_root' => 'https://immast.org/'
	);
}
?>
