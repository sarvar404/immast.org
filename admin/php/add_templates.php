<?php
	ob_start();
	session_start();
	require_once("../include/header.php");
	
	$obj_fck1           = new FCKeditor('template_content');	
	$objTemplates	= new tblOp('templates');
	
	if($_POST)
	{
		$_POST['template_content'] = addslashes($_POST['template_content']);
		
		if($uid=='')
	  	{
	    	$_POST['createdDate']= date('Y-m-d H:i:s');
	    	$objError1 = $objTemplates->getSingleField('template_name',"template_name='".$_POST['template_name']."'");
	    	if($objError1 <>"")
	    	{
              $msg = '<span class="errortext"><img src="../images/error.gif" style="padding-top:3px;" />&nbsp;Treatment Already Exist</span>';
            }
            else
            {
				$objError = $objTemplates->insert($_POST);	
				$newId	  = $objTemplates->insertId();
	      		$msg      = '<span class="errortext"><img src="../images/tick.gif" width="21" height="20" />&nbsp;'.ADDED.'</span>';
	    	}
      	}else{			
			$objError = $objTemplates->update($_POST, 'template_id='.$uid);
			$newId    = $uid;
			
				//$msg = '<span class="errortext"><img src="../images/tick.gif" width="21" height="20" />&nbsp;'.UPDATED.'</span>';
				header("location:list_templates.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
	  }
    }
	
	if($_REQUEST['uid'])
	{
          $getData    = $objTemplates->getRow("template_id=".$_REQUEST['uid']);
	    
    }
	
	$page_title = ($uid)?"Edit Template":"Add Template";
	pageTitle($page_title);
	pageLinks($linkId);	

?>


  <table width="95%" class="form_bg_content" align="center" cellpadding="1" cellspacing="1">
  	<form action="" method="post" enctype="multipart/form-data" name="frmAddPG" onSubmit="return validateTemplates()">
  	<tr>
    	<td colspan="3" align="center" height="8"><?php echo $msg; ?></td>
    </tr>
    <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%">Template Name<?php echo ASTRIK; ?></td>
		<td><input name="template_name" style="width:350px;" type="text" class="input" value="<?php echo $getData['template_name']?>" style="width:350px;"/></td>
    </tr>
   
     <tr>
	 	<td align="right"></td>
      	<td align="left" colspan="2"></br>Template Content</td>
    </tr>
    <tr>
      	<td colspan="3" align="center">
<?php
		$obj_fck1->Value	= stripslashes($getData['template_content']);
		$obj_fck1->Width	= "100%";  
		$obj_fck1->Height	= 350;  
		$obj_fck1->Create();
?>      </td>
    </tr>
	<tr>
    	<td height="10" colspan="3">&nbsp;</td>
    </tr>    
    <tr>
		<td colspan="3" align="center">
			<!--<input type="submit" name="Submit" value="<?php echo ($uid ? 'Save' : 'Add');?>"  class="button" />&nbsp;&nbsp;
			<input type="button" name="Cancel" value="Cancel" class="button" onclick="javascript:location.href='list_templates.php'" />-->
			
			<input type="image"  src="../images/save2.jpg" name="Submit"/>&nbsp;&nbsp;
      <a href="javascript:void(0)" onclick="document.frmAddPG.reset()"><img src="../images/reset2.jpg" border="0"></a>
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
function validateTemplates()
{
	var f	= document.frmAddPG;
	if(f.template_name.value == "")
	{
		alert("Enter Template Name");
		f.template_name.focus();
		return false;
	}
	
}
function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);
}

document.frmAddPG.template_name.focus();

</script> 
