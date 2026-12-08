<?php
if (session_id() === '') {
	session_start();
}

if (empty($_SESSION['userid'])) {
	header('HTTP/1.1 403 Forbidden');
	header('Content-Type: text/plain; charset=utf-8');
	exit('Forbidden');
}
?>
