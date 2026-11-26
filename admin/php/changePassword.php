<?php
	require_once("../include/header.php");
	$objAdmin	=	new tblOp("admin");
	$arrAdmin	=	$objAdmin->getRow("userid=".$_SESSION['userid']);		
	if($_POST)
	{	
			$oldpass = $_REQUEST['oldpass'];
		$pass1 = $_REQUEST['pass1'];
		$arrPass	=	$objAdmin->getRow("userid=".$_SESSION['userid']." AND userpassword='".$oldpass."'");
		if($arrPass)	{	
			$objError	=	$objAdmin->update(array("userpassword"=>$pass1),"userid=".$_SESSION['userid']);
			if(!is_a($objError, "PEAR_Error"))
			$msg	=	"Successfully Update Your Password";
		}else
			$msg	=	"Existing Password Is Incorrect";
	}
	pageTitle("Change Password");
?>
<table width="95%" border="0" align="center" cellpadding="2" cellspacing="2" class="form_bg_content">
  <form name="recherche" action="" method="post" onsubmit="return checkPass(this)">
    <tr>
     <td colspan="2"><div class="errortext" align="center"><?php echo $msg?></div></td>
    </tr>
    <tr>
      <td width="37%"><div align="right">User Name </div></td>
      <td width="63%"><b><?php echo $arrAdmin['username']?></b></td>
    </tr>
    <tr>
      <td><div align="right">Password</div></td>
      <td><input name="oldpass" type="password" class="textbox" id="oldpass" /></td>
    </tr>
    <tr>
      <td><div align="right">New Password </div></td>
      <td><input name="pass1" type="password" class="textbox" id="pass1"></td>
    </tr>
    <tr>
      <td><div align="right">Re Enter New Password </div></td>
      <td><input name="pass2" type="password" class="textbox" id="pass2"></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
      <td> <input type="image"  src="../images/save2.jpg" name="Submit"   /></td>
    </tr>
    <tr>
      <td></td>
      <td>&nbsp;</td>
    </tr>
  </form>
</table>
<?php	require_once("../include/footer.php");	?>
<script>

function checkPass(objForm)

{
	if(objForm.oldpass.value=="")

	{alert("Enter Your Pasword");	

	objForm.oldpass.focus();

	return false;}
	if(objForm.pass1.value=="")

	{alert("Enter Your New Pasword");	

	objForm.pass1.focus();

	return false;}

			if(objForm.pass2.value=="")

			{alert("Retype New Pasword");	

			objForm.pass2.focus();

			return false;}

	if((objForm.pass1.value)!==(objForm.pass2.value))		

	{alert("Both Password Doesn't Match");	

	objForm.pass1.value="";

	objForm.pass2.value="";	

	objForm.pass1.focus();

	return false;}	

}

document.recherche.oldpass.focus();
</script>
