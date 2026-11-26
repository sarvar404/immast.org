<?php
error_reporting(0);
	if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN')
		define("PATH_SEPARATOR", ";");
	else
		define("PATH_SEPARATOR", ":");
	/*import_request_variables("gP");
	import_request_variables("gp");*/
	
	
	$osDateInstall_array = array("a" => "p","b" => "g", "c" => "s");
	extract($osDateInstall_array);

	/* Live */
	define("DB_USER", "root");
	define("DB_PASS", "");
	define("DB_DATABASE", "c0_immast_site");
	define("DB_HOST", "127.0.0.1");	
	$siteScheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
	$sitePath = in_array(strtolower($_SERVER['HTTP_HOST'] ?? ''), array('localhost', '127.0.0.1')) ? '/immast.org/' : '/';
	define("SITE_ROOT", $siteScheme . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $sitePath);

	define("DIR_ROOT", dirname(__DIR__) . DIRECTORY_SEPARATOR);	
	define("STAR", "&nbsp;<span class='error'>*</span>");
	define('DOCUMENT_TITLE','Sehgal Neo Hospital');
	define("NO_DATA_FOUND","There is no data found");
	define("ASTRIK","<span class='errortext'>*</span>");
	define("STATUS","Status changed Successfully.");
	define("DELETED","Deleted the Record Successfully.");
	define("PRIORITY","Priority Updated Successfully.");
	define("PADDING",5);
	define('FOOTER_TITLE','Jaipur Golden');
	define("ADMIN_MAIL_ID"," ");
	define("AUTH_HOST", "localhost");
	define("AUTH_MAIL", "");
	define("AUTH_PASS", "");
	
	
	
	// $actual_link = "http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
	// if($actual_link=="http://www.jghdelhi.net/index.php"){
	// header("Location: http://www.jghdelhi.net", true, 301);
	// } 
/*

if ( in_array( strtolower( ini_get( 'magic_quotes_gpc' ) ), array( '1', 'on' ) ) )

{

    $_POST = array_map( 'stripslashes', $_POST );

    $_GET = array_map( 'stripslashes', $_GET );

    $_COOKIE = array_map( 'stripslashes', $_COOKIE );

}

*/
$connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_DATABASE);


?>

