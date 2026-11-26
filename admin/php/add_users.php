<?php
   require_once("../include/header.php");
   include("../../class/users.php");
   $objUsers =  new users('admin');	
   $objRoles = new tblOp("roleMaster");

  if($_POST){
		$objError="";
		if($uid==''){
			$objError = $objUsers->getSingleField('username'," username='".$_POST['username']."'");	    	
			if($objError <>""){
				$msg = '<span class="errortext"><img src="../images/error.gif" style="padding-top:3px;" />&nbsp;Username Already Exist</span>';
			}
			else{
				$objUsers->insert($_POST);	
				$newId    = $objUsers->getId();    		
				$msg = '<span class="errortext">'.ADDED.'</span>';            
			}
		}
		else{
			$objUsers->update($_POST,'userid='.$uid);
			$newId    = $uid;
			$msg = '<span class="errortext">'.UPDATED.'</span>';
		}	
		
		
		if($_REQUEST['uid'] && !$objError)
		{
			header("location:list_users.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=u");
		}
		else if(!$objError){
			header("location:setting_users.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&uid=$newId&m=a");
		
		}	
		
	}
	
	if($_REQUEST['uid']){
         $getData    = $objUsers->getRow("userid=".$_REQUEST['uid']);
    }
    
    if($objError && $_POST){
    	unset($_POST['username']);
    	$getData = $_POST;
    }
   
	
	pageTitle(($uid?"Edit":"Add")." User");
	pageLinks($linkId);	
 if($msg)
	require_once("../../include/message_area.php");
?>


  <table width="95%" class="form_bg_content" align="center" cellpadding="3" cellspacing="0">
  <form action="" method="post" name="formAddUser" onSubmit="return validateUser()">
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      
    </tr>
   
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left" width="25%">Name<?php echo ASTRIK; ?></td>
      <td><input name="name" type="text" class="input" value="<?php echo $getData['name']?>" style="width:350px;" tabindex="1"/></td>
    </tr>
    
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left" width="25%">Username<?php echo ASTRIK; ?></td>
      <td><input name="username" <?php echo $_REQUEST['uid']?"readonly":""?>  type="text" class="input" value="<?php echo $getData['username']?>" style="width:350px;" tabindex="2"/></td>
    </tr>
    
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Password<?php echo ASTRIK; ?></td>
      <td><input name="userpassword" style="width:350px;" type="text" class="input" value="<?php echo $getData['userpassword']?>"  tabindex="3"/></td>
    </tr>
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Role<?php echo ASTRIK; ?></td>
      <td><select name="role_id" id="role_id" class="textbox"  tabindex="5">
			<option value="">Select Role</option>
			<?php echo $objRoles->getOptions("role_id","role",$getData['role_id'],"","role ASC");?>
		</select></td>
    </tr>    
    
     
	<tr>
      <td height="10" colspan="3"></td>
    </tr>    <tr>
      <td colspan="3" align="center">
      <input type="image"  src="../images/save2.jpg" name="Submit"  tabindex="13" />&nbsp;&nbsp;
      <a href="javascript:void(0)" tabindex="14" onclick="document.formAddUser.reset();document.formAddUser.name.focus()"><img src="../images/reset2.jpg" border="0"></a>
      

     </td>
    </tr>
    <tr>
      <td height="10" colspan="3"></td>
    </tr>
    </form>
  </table>

<?php
	require_once("../include/footer.php");
	ob_end_flush();
?>
<script language="javascript">


	function isExistDocUsername()
	{
		var doctor_username =$('#doctor_username').val();
		$.ajax({
			type: "POST",
			url: "jquery_ajax.php",
			data: "task=DOCTOR_USER_DUPLICATION&doctor_username="+doctor_username,
			cache: false,
			success: function(rs){
		
				if(rs==1){
					alert('Username Already Exists.');
					$('#doctor_username').val('');
					$('#doctor_password').val('');
					$('#doctor_username').focus();
					return false;
				}else{
					return true;
				}
			}
		});	
	}
	
function validateUser(){
	var f	= document.formAddUser;
	if(f.name.value == ""){
		alert('Enter Name');
		f.name.focus();
		return false;
	}
	
	if(f.username.value == ""){
		alert('Enter Username');
		f.username.focus();
		return false;
	}
	
	if(f.userpassword.value == ""){
		alert('Enter Password');
		f.userpassword.focus();
		return false;
	}
	
	if(f.role_id.value == ""){
		alert('Select Role');
		f.role_id.focus();
		return false;
	}	

}


function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);
}
var f	= document.formAddUser;
f.name.focus();
</script> 
