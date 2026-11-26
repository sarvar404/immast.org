<?php
include('../include/config.php');
if($_GET['login'] == "error"){

	$errorMessage = "Username or Password is wrong";	}

$con=mysqli_connect(DB_HOST,DB_USER,DB_PASS,DB_DATABASE);

define("SITE_ROOT", 'https://preferableprojects.in/snh/');

$_queryLogo1 = "SELECT * FROM bannerManagement WHERE status='1'";
$_recLogo1 = mysqli_query($con, $_queryLogo1);
$_fetchLogo1 = mysqli_fetch_array($_recLogo1);
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<?php if($_fetchLogo1['bannerTitle']) {?>
<title><?=$_fetchLogo1['bannerTitle']?></title>
<?php } else {?>
<title>Enter Title</title>
<?php }?>
<link href="css/admin.css" rel="stylesheet" type="text/css" />
<?php
if($_fetchLogo1['fav_icon'])
{
	$favIcon = SITE_ROOT."uploaded_files/banners/".$_fetchLogo1['fav_icon'];
	?>
<link rel="shortcut icon" href="<?=$favIcon?>" type="image/png" width="16" height="16">
	<?php
}
else
{
?>
<link rel="shortcut icon" href="saiwebtel.png" type="image/x-icon">
<?php	
}
?>

</head>



<body onLoad="document.forms[0].username.focus()" bgcolor="#2A7BBA">

<table width="900"  border="0" cellspacing="0" cellpadding="0" align="center"  >

  <tr>

    <td><table  border="0" cellspacing="0" cellpadding="0" align="center">

      <tr>

        <td valign="middle" class="bg"><table  border="0" align="center" cellpadding="0" cellspacing="0" class="main">         

         

          <tr>

            <td><table  border="0" align="center" cellpadding="0" cellspacing="0" id="main" style="margin:30px; " >

              <tr>

                <td valign="top" style="padding-top:30px;">
				<form name="frmLogin" method="post" action="php/verifyLogin.php" onSubmit="return checkLogin(this)">

                  <table width="90%" border="0" align="center" cellpadding="0" cellspacing="0" class="content">

                    <tr>

                      <td colspan="2"><div align="left"><p  >Dear visitor, </p>

                                          <p  >You have entered a restricted area in our website.You need to be specially authorised by the administrator to view and use this page. If you are a valid user, please enter your username and password in the area provided. </p>

                                          <p ><span  >Happy browsing !</span><br />

                                          </p></div></td>

                    </tr>

                    <tr>

                      <td width="17%" rowspan="3" valign="top" style="padding-top:10px;padding-right:50px">
					 <?php

if($_fetchLogo1['banner_image'])
{
	
	$logo1 = SITE_ROOT."uploaded_files/banners/".$_fetchLogo1['banner_image'];
?>	
					  <img src="<?=$logo1?>"  width="279" height="63"/>
<?php
}
else
{
	
	?>
	<img src="images/logo.jpg"  width="279" height="63"/>
	<?php
}
?>
					  
					  </td>

                      <td width="83%"><table width="100%" border="0" cellspacing="3" cellpadding="3" class="content">

                          <?php if($errorMessage){ ?>

						  <tr>

                            <td colspan="2" align="center" class="errortext"><?php echo $errorMessage; ?></td>

                          </tr>

						  <?php } ?>

						  <tr>

                            <td width="24%">Username:</td>

                            <td width="76%"><label>

                              <input name="username" type="text" class="textbox" />

                            </label></td>

                          </tr>

                          <tr>

                            <td>Password:</td>

                            <td><input name="userpassword" type="password" class="textbox" /></td>

                          </tr>

                          <tr>

                            <td>&nbsp;</td>

                            <td><label>

                              <input type="submit"  name="Submit" value="Login" class="button"/>&nbsp;<input type="reset"  name="reset" value="Reset" class="button"/>

                            </label></td>

                          </tr>

                      </table></td>

                    </tr>                                  

                  </table>

                                </form>                </td>

              </tr>

            </table></td>

          </tr>



        </table></td>

      </tr>

    </table></td>

  </tr>

</table>

</body>

</html>

<script>

function checkLogin(f){





   if(f.username.value==""){

		alert("Please Enter User Name");

		f.username.focus();

		return false;

	}

  

   if(f.userpassword.value==""){

   		alert("Please enter the password");

		f.userpassword.focus();

		return false;	

   }

}

</script>

