<?php

/// SETUP - NEED TO BE CHANGED
require_once('./config.php');

$functionname = 'core_course_get_courses';

// REST RETURNED VALUES FORMAT
$restformat = 'json'; //Also possible in Moodle 2.2 and later: 'json'
                     //Setting it to 'json' will fail all calls on earlier Moodle version


$serverurl = $domainname . '/webservice/rest/server.php'. '?wstoken=' . $token . '&wsfunction='.$functionname;
require_once('./curl.php');

$curl = new curl;

$restformat = ($restformat == 'json')?'&moodlewsrestformat=' . $restformat:'';

$resp = $curl->get($serverurl . $restformat);

header('Content-Type: application/json');
echo $resp;

?>
