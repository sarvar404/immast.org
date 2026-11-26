<?php
	ob_start();
	session_start();
	require_once("../include/header.php");
	
	$obj_fck1           = new FCKeditor('details');	
	$objSpeciality	    = new tblOp('specialityMaster');
	$objTreatment	    = new tblOp('treatmentMaster');
	
	if($_POST)
	{
		$_POST['details'] = addslashes($_POST['details']);
		$_POST['createdDate']= date('Y-m-d H:i:s');
		if($uid=='')
	  	{
	    	$objError1 = $objTreatment->getSingleField('treatment',"treatment='".$_POST['treatment']."'");
	    	if($objError1 <>"")
	    	{
              $msg = '<span class="errortext"><img src="../images/error.gif" style="padding-top:3px;" />&nbsp;Treatment Already Exist</span>';
            }
            else
            {
				$objError = $objTreatment->insert($_POST);	
				$newId	= $objTreatment->insertId();
	      $msg = '<span class="errortext"><img src="../images/tick.gif" width="21" height="20" />&nbsp;'.ADDED.'</span>';
	    	}
      	}else{			
			$objError = $objTreatment->update($_POST, 'treatmentId='.$uid);
			$newId    = $uid;
				//$msg = '<span class="errortext"><img src="../images/tick.gif" width="21" height="20" />&nbsp;'.UPDATED.'</span>';
				header("location:list_treatment.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
	  }
    }
	
	
	
	if($_REQUEST['uid'])
	{
          $getData    = $objTreatment->getRow("treatmentId=".$_REQUEST['uid']);
	    
    }
	
	pageTitle("Add Treatment");
	pageLinks($linkId);	

?>



  <table width="95%" class="form_bg_content" align="center" cellpadding="1" cellspacing="1">
  <form action="" method="post" enctype="multipart/form-data" name="frmAddPG" onSubmit="return validateTreatment()">
  	<tr>
    	<td colspan="3" align="center" height="8"><?php echo $msg; ?></td>
    </tr>
    <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%">Treatment<?php echo ASTRIK; ?></td>
		<td><input name="treatment" style="width:350px;" type="text" class="input" value="<?php echo $getData['treatment']?>" style="width:350px;"/></td>
    </tr>
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Speciality<?php echo ASTRIK; ?></td>
      <td><select name="specialityId" class="textbox">
          <option value="">[Select Speciality]</option>
          <?php echo $objSpeciality->getOptions("specialityId","speciality",$getData['specialityId'],"status='1'","speciality ASC");?>
      </select></td>
    </tr>
    
     <tr>
	 	<td align="right"></td>
      	<td align="left" colspan="2"></br>Details</td>
    </tr>
    <tr>
      	<td colspan="3" align="center">
<?php
		$obj_fck1->Value	=str_replace('<x>','',stripslashes($getData['details']));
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
			<input type="button" name="Cancel" value="Cancel" class="button" onclick="javascript:location.href='list_treatment.php'" />-->
			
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
	
function validateTreatment()
{
	var f	= document.frmAddPG;
	if(f.treatment.value == "")
	{
		alert("Enter Treatment");
		f.treatment.focus();
		return false;
	}
	if(f.specialityId.value == "")
	{
		alert("Select Speciality");
		f.specialityId.focus();
		return false;
	}
}

function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);}
  
  document.frmAddPG.treatment.focus();
</script> 
