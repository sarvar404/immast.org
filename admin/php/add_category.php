<?php
	ob_start();
	session_start();
	require_once("../include/header.php");
	
	$objCategory	= new tblOp('category');
	
	
 	
	if($_POST)
	{
		$_POST['greetings_details'] = addslashes($_POST['greetings_details']);
		$_POST['createdDate']= date('Y-m-d H:i:s');
		if($uid=='')
	  	{
	    	$objError1 = $objCategory->getSingleField('category_name',"category_name='".$_POST['category_name']."'");
	    	if($objError1 <>"")
	    	{
              $msg = '<span class="errortext"><img src="../images/error.gif" style="padding-top:3px;" />&nbsp;Greetings Already Exist</span>';
            }
            else{
            $objError = $objCategory->insert($_POST);	
				$newId	= $objCategory->insertId();
				 $msg = '<span class="errortext"><img src="../images/tick.gif" width="21" height="20" />&nbsp;'.ADDED.'</span>';
            }
           
      	}else{			
			$objError = $objCategory->update($_POST, 'category_id='.$uid);
			$newId    = $uid;

						//$msg = '<span class="errortext"><img src="../images/tick.gif" width="21" height="20" />&nbsp;'.UPDATED.'</span>';
				//header("location:list_speciality.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".UPDATED);
				
				//header("location:list_speciality.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
				//header("location:list_speciality.php");
				header("location:list_category.php");
					
	  }
    	
    }
	  
	
	if($_REQUEST['uid'])
	{
          $getData    = $objCategory->getRow("category_id=".$_REQUEST['uid']);
	    
    }
	
	$page_title = ($uid)?"Edit Greetings":"Add Greetings";
	pageTitle($page_title);
	pageLinks($linkId);	

?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	


  <table width="95%" class="form_bg_content" align="center" cellpadding="1" cellspacing="1">
  <form action="" method="post" enctype="multipart/form-data" name="frmAddPG" onSubmit="return validateGreetings()">
  	<tr>
    	<td colspan="3" align="center" height="8"><?php echo $msg; ?></td>
    </tr>
    <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%">Category Title<?php echo ASTRIK; ?></td>
		<td><input name="category_name" style="width:350px;" type="text" class="input" value="<?php echo $getData['category_name']?>" style="width:350px;"/></td>
    </tr>
  
     
	<tr>
    	<td height="10" colspan="3">&nbsp;</td>
    </tr>    
    <tr>
		<td colspan="3" align="center">
			<!--<input type="submit" name="Submit" value="<?php echo ($uid ? 'Save' : 'Add');?>"  class="button" />&nbsp;&nbsp;
			<input type="button" name="Cancel" value="Cancel" class="button" onclick="javascript:location.href='list_speciality.php'" />-->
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

function validateGreetings()
{
	var f	= document.frmAddPG;
	if(f.category_name.value == "")
	{
		alert("Enter Title");
		f.category_name.focus();
		return false;
	}
	

}

function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);}

document.fAddPG.category_name.focus();

</script> 
