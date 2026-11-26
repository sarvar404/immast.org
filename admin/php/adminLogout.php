<?php        ob_start();
        session_start();
        print_r($_SESSION);
        unset($_SESSION);
        
        print_r($_SESSION);
        session_destroy();
	header("Location: ../index.php?loginStatus=loggedout");
?>
