<?php
	ob_start();
	session_start();
	require_once("../include/header.php");
	require_once("../../class/speciality.php");
	require_once("../../class/files.php");
		


	$obj_fck1           = new FCKeditor('details');	
	$objSpeciality	    = new speciality('specialityMaster');
	$objspecialityType  = new tblOp('specialityType');
	$objKeyWord= new tblOp("keywords");
	$keyMaster = $objKeyWord->getAll("keyword_status='1'","keyword_name");

	
	$arrImgType	= array(".jpg", ".gif", ".png",".JPG", ".GIF", ".PNG");
	$strPath	= "uploaded_files/speciality/";
 //	$pgNo = $_SESSION['search']['pgNo'] = ($_REQUEST['pgNo'])?$_REQUEST['pgNo']:(($_SESSION['search']['pgNo'])?$_SESSION['search']['pgNo']:1);
 	
	if($_POST)
	{
		$_POST['details'] = addslashes($_POST['details']);
		$cnt = count($_POST['keywords']);
		$keywordIds = implode($_POST['keywords'],",");
		$_POST['keywords'] = $keywordIds;
		$_POST['createdDate']= date('Y-m-d H:i:s');
		
		if($uid=='')
	  	{
	    	$objError1 = $objSpeciality->getSingleField('speciality',"speciality='".$_POST['speciality']."'");
	    	if($objError1 <>"")
	    	{
              $msg = '<span class="errortext"><img src="../images/error.gif" style="padding-top:3px;" />&nbsp;Speciality Already Exist</span>';
            }
            else
            {
				$objError = $objSpeciality->insert($_POST);	
				$newId	= $objSpeciality->insertId();
	      		if($objError){
               		if($_FILES['image'])
		  				$objError = $objSpeciality->uploadWithSave("image",$_FILES['image'],$strPath,"image_".$newId,"specialityId='$newId'",$arrImgType);
		  				
		       if($_FILES['headerImage'])
		  				$objError = $objSpeciality->uploadWithSave("headerImage",$_FILES['headerImage'],$strPath,"headerImage_".$newId,"specialityId='$newId'",$arrImgType);				
             	}

	      $msg = 'a';
	    	}
      	}else{			
			$objError = $objSpeciality->update($_POST, 'specialityId='.$uid);
			$newId    = $uid;

			if($_FILES['image'])
				$objError = $objSpeciality->uploadWithSave("image",$_FILES['image'],$strPath,"image_".$newId,"specialityId='$newId'",$arrImgType);
				
			if($_FILES['headerImage'])
				$objError = $objSpeciality->uploadWithSave("headerImage",$_FILES['headerImage'],$strPath,"headerImage_".$newId,"specialityId='$newId'",$arrImgType);
			
				//$msg = '<span class="errortext"><img src="../images/tick.gif" width="21" height="20" />&nbsp;'.UPDATED.'</span>';
				//header("location:list_speciality.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".UPDATED);
				
				//header("location:list_speciality.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
				header("location:list_speciality.php?msg=u");
					
	  }
    	
    }
	  $pdid = $_GET['pdid'];
	 if($pdid <> ""){
		 $name     = $arrGetRow['image'];
		 $path     = "../../uploaded_files/speciality/".$name;
		 $objError = $objSpeciality->updateField(array('image' => ''),"specialityId ='$pdid'");
		 if($objError){ 
		 	header("Location:add_speciality.php?uid=$pdid&msg=Photo deleted successfully");
		 }
		 else{
		 	header("Location:add_speciality.php?uid=$pdid&msg=Error! cannot be deleted");
		 }
	}		$hpdid = $_GET['hpdid'];
	 if($hpdid <> ""){
		 $name     = $arrGetRow['headerImage'];
		 $path     = "../../uploaded_files/speciality/".$name;
		 $objError = $objSpeciality->updateField(array('headerImage' => ''),"specialityId ='$hpdid'");
		 if($objError){ 
		 	header("Location:add_speciality.php?uid=$hpdid&msg=Photo deleted successfully");
		 }
		 else{
		 	header("Location:add_speciality.php?uid=$hpdid&msg=Error! cannot be deleted");
		 }
	}
	
	if($_REQUEST['uid'])
	{
          $getData    = $objSpeciality->getRow("specialityId=".$_REQUEST['uid']);
		  $keywordIds = explode(",",$getData['keywords']);
	    
    }
	
	$page_title = ($uid)?"Edit Speciality":"Add Speciality";
	pageTitle($page_title);
	pageLinks($linkId,$msg,2);	

?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	

<form action="" method="post" enctype="multipart/form-data" name="frmAddPG" onSubmit="return validateSpeciality()">
  <table width="95%" class="form_bg_content" align="center" cellpadding="1" cellspacing="1">
  	
    <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%">Speciality<?php echo ASTRIK; ?></td>
		<td><input name="speciality" style="width:350px;" type="text" class="input" value="<?php echo $getData['speciality']?>" style="width:350px;"/></td>
    </tr>
   <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Type<?php echo ASTRIK; ?></td>
      <td><select name="specialityTypeId" class="textbox" style="width:250px">
          <option value="">[Select Speciality Type]</option>
		  <option Value="-1" <?php if($getData['specialityTypeId']=='-1') {echo "SELECTED" ;}?>>Centers of Excellence</option>
		  <option Value="1"  <?php if($getData['specialityTypeId']=='1') {echo "SELECTED" ;}?>>Other</option>
          <?php //echo $objspecialityType->getOptions("specialityTypeId","specialityType",$getData['specialityTypeId'],"status='1'","specialityType ASC");?>
      </select></td>
    </tr>
<tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left" valign="top">Page title  </td>
      <td><textarea name="meta_title" class="textbox" style="width:350px; height:40px"><?php echo $getData['meta_title']?></textarea></td>
    </tr> 
<tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left" valign="top">Meta Keywords  </td>
      <td><textarea name="meta_tags" class="textbox" style="width:350px; height:40px"><?php echo $getData['meta_tags']?></textarea></td>
    </tr> 
<tr>
      <td align="right" width="5%" valign="top">&nbsp;</td>
      <td align="left" valign="top">Meta Description  </td>
      <td><textarea name="meta_description" class="textbox" style="width:350px; height:40px"><?php echo $getData['meta_description']?></textarea></td>
    </tr> 
  <tr>
     	<td align="right">&nbsp;</td>
      	<td align="left">Header Image</td>
      	<td>
      		<input name="headerImage" type="file" class="input" style="width:250px;"/> <strong style="color:#3D701E;">(1500px*283px) </strong>
<?php 		if($getData['headerImage']){
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/speciality/".$getData['headerImage']);

?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/speciality/<?php echo $getData['headerImage'] ?>','<?php echo $getData['image_title'] ?>',<?php echo $ImgWidth ?>,<?php echo $ImgHeight ?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>
				<!--a href="javascript:MM_openBrWindow('showPhoto.php?d_id=<?php echo $uid;?>&type=1','','resizable=no,width=200,height=200, scrollbars=yes, left=600, top=400, screenX=250, screenY=100')"><img src="../images/view.png" border="0" />
				</a-->
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deleteHeader(<?php echo $uid; ?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
 </tr>
    
     <tr>
     	<td align="right">&nbsp;</td>
      	<td align="left">thumb Image</td>
      	<td>
      		<input name="image" type="file" class="input" style="width:250px;"/> <strong style="color:#3D701E;">(236px*259px) </strong>
<?php 		if($getData['image']){
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/speciality/".$getData['image']);

?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT ?>uploaded_files/speciality/<?php echo $getData['image'] ?>','<?php echo $getData['image_title']?>',<?php echo $ImgWidth ?>,<?php echo $ImgHeight ?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>
				<!--<a href="javascript:MM_openBrWindow('showPhoto.php?d_id=<?php echo $uid; ?>&type=1','','resizable=no,width=200,height=200, scrollbars=yes, left=600, top=400, screenX=250, screenY=100')"><img src="../images/view.png" border="0" />-->
				</a>
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid; ?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
    </tr>
	
	 <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%">Short Description</td>
		<td>
		<textarea name="short_description"><?php echo $getData['short_description'] ?></textarea>
		</td>
    </tr>
	
	 <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%">Short Url<?php echo ASTRIK; ?></td>
		<td><input name="short_url" style="width:350px;" type="text" class="input" value="<?php echo $getData['short_url'] ?>" style="width:350px;"/></td>
    </tr>
    
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Tag Key Word<?php echo ASTRIK; ?></td>
      <td><select name="keywords[]" class="textbox" style="width:350px; height:120px;" multiple="multiple">
          <option value="">[Select Keyword]</option>
         
          <?php // echo $objSpeciality->getOptions("specialityId","speciality",$getDoctor['specialityId'],"status='1'","speciality ASC"); ?>
          <?php 
		  foreach($keyMaster as $spkey =>$spval){
           if(in_array($spval['keyword_id'],$keywordIds))
            {
            $selected = "selected";
            }
         
          else
          {
            $selected  = "";
          }
          ?>
          <option value="<?php echo $spval['keyword_id'] ?>" <?php echo $selected ?>><?php echo $spval['keyword_name'] ?></option>
          <?php } ?>
      </select></div>
	  (Use Ctrl + Click to select multiple keywords)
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
			<!--<input type="submit" name="Submit" value="<?php echo ($uid ? 'Save' : 'Add'); ?>"  class="button" />&nbsp;&nbsp;
			<input type="button" name="Cancel" value="Cancel" class="button" onclick="javascript:location.href='list_speciality.php'" />-->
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
			location.href="add_speciality.php?pdid="+val;
		} else return void(0);
	}
	function deleteHeader(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_speciality.php?hpdid="+val;
		} else return void(0);
	}

function validateSpeciality()
{
	var f	= document.frmAddPG;
	if(f.speciality.value == "")
	{
		alert("Enter Speciality");
		f.speciality.focus();
		return false;
	}
	if(f.specialityTypeId.value == "")
	{
		alert("Select Speciality Type");
		f.specialityTypeId.focus();
		return false;
	}
	<?php
	if($getData['headerImage']==""){
	?>
	if(f.headerImage.value == "")
	{
		alert("Select Header Image");
		f.headerImage.focus();
		return false;
	}
	<?php
	}
	?>
}

function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);}
  
  document.frmAddPG.speciality.focus();
</script> 
