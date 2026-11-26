<?php
	ob_start();
	session_start();
	require_once("../include/header.php");
	
	require_once("../../class/files.php");
	
	$obj_fck1           = new FCKeditor('details');	
	$objtitle	    = new tblop('community');
	$objHospitalMaster = new tblOp('hospitalMaster');    $objSpeciality = new tblOp("specialityMaster"); 
	 $hospitalId=$_SESSION['hospitalId'];
	
	$arrImgType	= array(".jpg", ".gif", ".png",".JPG", ".GIF", ".PNG");
	$strPath	= "uploaded_files/community/";

 	
	if($_POST)
	{
	        $_POST["hospitalId"] = $_REQUEST["edit_hospitalId"]?$_REQUEST["edit_hospitalId"]:$_SESSION['hospitalId'];	
		$_POST['details'] = addslashes($_POST['details']);
		
		if($uid=='')
	  	{
	    	$objError1 = $objtitle->getSingleField('title',"communityId='".$_POST['title']."'");
	    	if($objError1 <>"")
	    	{
              $msg = '<span class="errortext"><img src="../images/error.gif" style="padding-top:3px;" />&nbsp;title Already Exist</span>';
            }
            else
            {
				$objError = $objtitle->insert($_POST);	
				$newId	= $objtitle->insertId();
	      		
               		if($_FILES['image'])
		  				$objError = $objtitle->uploadWithSave("image",$_FILES['image'],$strPath,"image_".$newId,"communityId='$newId'",$arrImgType);
		  				
		      

	      $msg = 'a';
	    	}
      	}else{			
			$objError = $objtitle->update($_POST, 'communityId='.$uid);
			$newId    = $uid;

			if($_FILES['image'])
				$objError = $objtitle->uploadWithSave("image",$_FILES['image'],$strPath,"image_".$newId,"communityId='$newId'",$arrImgType);
				
		
			
				//$msg = '<span class="errortext"><img src="../images/tick.gif" width="21" height="20" />&nbsp;'.UPDATED.'</span>';
				//header("location:list_title.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".UPDATED);
				
				//header("location:list_title.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
				header("location:list_community.php?msg=u");
					
	  }
    	
    }
	  
	 if($pdid <> ""){
		 $name     = $arrGetRow['image'];
		 $path     = "../../uploaded_files/community/".$name;
		 $objError = $objtitle->updateField(array('image' => ''),"communityId ='$pdid'");
		 if($objError){ 
		 	header("Location:add_community.php?uid=$pdid&msg=Photo deleted successfully");
		 }
		 else{
		 	header("Location:add_community.php?uid=$pdid&msg=Error! cannot be deleted");
		 }
	}
	 if($hpdid <> ""){
		 $name     = $arrGetRow['headerImage'];
		 $path     = "../../uploaded_files/community/".$name;
		 $objError = $objtitle->updateField(array('headerImage' => ''),"communityId ='$hpdid'");
		 if($objError){ 
		 	header("Location:add_community.php?uid=$hpdid&msg=Photo deleted successfully");
		 }
		 else{
		 	header("Location:add_community.php?uid=$hpdid&msg=Error! cannot be deleted");
		 }
	}
	
	if($_REQUEST['uid'])
	{
          $getData    = $objtitle->getRow("communityId=".$_REQUEST['uid']);
	    $hospitalId=$getData['hospitalId']; 
        }
	
	$page_title = ($uid)?"Edit Health Tips":"Add Health Tips";
	pageTitle($page_title);
	pageLinks($linkId,$msg,2);
	
	
	if($_SESSION['role_id']==1){
	      
	  
	        $ddHospital=$objHospital->getOptions("hospitalId","hospitalName",$hospitalId,"status='1' and group_status='0'","priority,hospitalName ASC");
	        
	     
	}
	else{
	
	      
	        $ddHospital=$objHospital->assignedHospitals("hospitalId","hospitalName",$hospitalId,"h.group_status='0' and h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
	       
	}	

?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	

<form action="" method="post" enctype="multipart/form-data" name="frmAddPG" onSubmit="return validatetitle()">
  <table width="95%" class="form_bg_content" align="center" cellpadding="3" cellspacing="1">
    <tr>
        <td height="20"></td>
    </tr><tr>		<td align="right" width="5%">&nbsp;</td>		<td align="left" width="25%">Speciality<?php echo ASTRIK; ?></td>		<td>		<select name="specialityId" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" >          <option value="">[Select Speciality]</option>          <?php echo $objSpeciality->getOptions("specialityId","speciality",$getDoctor['specialityId'],"status='1'","speciality ASC");?>      </select></td>    </tr>	
    <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%">Title<?php echo ASTRIK; ?></td>
		<td><input name="title" style="width:350px;" type="text" class="input" value="<?php echo $getData['title']?>" style="width:350px;"/></td>
    </tr>
   <!--<tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Hospital</td>
      <td>
       <div style="padding:0px;width:130px;overflow:hidden;">
      <select name="edit_hospitalId" id="hospitalId" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
          <option value="">Select</option>
          <?php echo $ddHospital?>
      </select>
      </div>
      </td>
    </tr>-->
    
     <tr>
     	<td align="right">&nbsp;</td>
      	<td align="left">Image</td>
      	<td>
      		<input name="image" type="file" class="input" style="width:250px;"/>
<?php 		if($getData['image']){
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/community/".$getData['image']);

?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/community/<?php echo $getData['image']?>','<?php echo $getData['image_title']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>
				<!--<a href="javascript:MM_openBrWindow('showPhoto.php?d_id=<?php echo $uid;?>&type=1','','resizable=no,width=200,height=200, scrollbars=yes, left=600, top=400, screenX=250, screenY=100')"><img src="../images/view.png" border="0" />-->
				</a>
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
    </tr>
     <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%" valign="top">Short Description     </td>
		<td>
		<textarea name="short_description" id="photo_desc" class="input" style="width:300px;height:120px"><?php echo $getData['short_description']?></textarea>
		</td>
    </tr>
	
	
	<tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%" valign="top">Short Url</td>
		<td>
		<input name="short_url" style="width:350px;" type="text" class="input" value="<?php echo $getData['short_url']?>" style="width:350px;"/>
		</td>
    </tr>
    
    
     <tr>
	 	<td align="right"></td>
      	<td align="left" colspan="2"></br>Details</td>
    </tr>
    <tr>
      	<td colspan="3" align="center">
<?php
		$obj_fck1->Value	= str_replace('<x>','',stripslashes($getData['details']));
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
			<input type="button" name="Cancel" value="Cancel" class="button" onclick="javascript:location.href='list_title.php'" />-->
			<input type="image"  src="../images/save2.jpg" name="Submit"/>&nbsp;&nbsp;
      <a href="javascript:void(0)" onclick="document.frmAddPG.reset()"><img src="../images/reset2.jpg" border="0"></a>
		</td>
    </tr>
    <tr>
      <td height="10" colspan="3"></td>
    </tr>
  </table>
</form>

<?php
	require_once("../include/footer.php");
	ob_end_flush();
?>

<script language="javascript">
	function deletePhoto(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_community.php?pdid="+val;
		} else return void(0);
	}
	function deleteHeader(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_community.php?hpdid="+val;
		} else return void(0);
	}

function validatetitle()
{
	var f	= document.frmAddPG;
	if(f.title.value == "")
	{
		alert("Enter title");
		f.title.focus();
		return false;
	}
	/*if(f.hospitalId.value == "")
	{
		alert("Select a Hospital");
		f.hospitalId.focus();
		return false;
	}*/
	
	<?php
	if($getData['image']==""){
	?>
	if(f.image.value == "")
	{
		alert("Upload a Image");
		f.image.focus();
		return false;
	}
	<?php
	}
	?>
}

function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);}
  
  document.frmAddPG.title.focus();
</script> 
