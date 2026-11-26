<?php
	ob_start();
	session_start();
	require_once("../include/header.php");
	require_once("../../class/files.php");
	$objPhotoGallery =  new tblOp('virtual_tour');
	$objHospitalMaster = new tblOp('hospitalMaster');
	
	$arrImgType = array(".jpg", ".gif", ".png", ".JPG", ".GIF", ".PNG");
	$arrVideoType	= array(".swf", ".flv",".avi",".wmv",".mov");
	
	$strPath	= "uploaded_files/virtualtour/";
 	  
	if($_POST)
	{
		$_POST['photo_desc'] = addslashes($_POST['photo_desc']);
		$_POST['posted_date']= date('Y-m-d H:i:s');
		if($uid=='')
	  	{
			$_POST['hospitalId']= $_POST['edit_hospitalId'];
			$objError = $objPhotoGallery->insert($_POST);	
			$newId	  = $objPhotoGallery->insertId();
      		if($objError){
           		if($_FILES['photo_thumb'])
	  				$objError=$objPhotoGallery->uploadWithSave("photo_thumb",$_FILES['photo_thumb'],$strPath,"icon_".$newId,"virtual_tour_id='$newId'",$arrImgType);
  				if($_FILES['photo_image'])
  					$objError=$objPhotoGallery->uploadWithSave("photo_image",$_FILES['photo_image'],$strPath,"photo_".$newId,"virtual_tour_id='$newId'",$arrVideoType);	
	  				
         }

	      $msg = '<span class="errortext"><img src="../images/tick.gif" width="21" height="20" />&nbsp;'.ADDED.'</span>';
	    	
      	}else{			
			$_POST['hospitalId']=$_POST['edit_hospitalId'];
			$objError=$objPhotoGallery->update($_POST,"virtual_tour_id=".$uid);	
			$newId    = $uid;

			if($_FILES['photo_thumb'])
	  				$objError=$objPhotoGallery->uploadWithSave("photo_thumb",$_FILES['photo_thumb'],$strPath,"icon_".$newId,"virtual_tour_id='$newId'",$arrImgType);
  				if($_FILES['photo_image'])
  					$objError=$objPhotoGallery->uploadWithSave("photo_image",$_FILES['photo_image'],$strPath,"photo_".$newId,"virtual_tour_id='$newId'",$arrVideoType);	
  					
				header("location:list_virtualTour.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
	  }
    	
    }
	
	if($delImage1){			
		$arr	=	$objPhotoGallery->getRow("id=".$delImage1);	
		$objError=$objPhotoGallery->DeleteImage($delImage1,"photo_image",$arr['photo_image'],'uploaded_files/virtualtour/');
		if($objError){ 
			header("Location:add_virtualTour.php?uid=$delImage1");
		}
		else{
			header("Location:add_virtualTour.php?uid=$delImage1");
		}
	}
	if($delImage2){
		$arr	=	$objPhotoGallery->getRow("id=".$delImage2);
		$objError=$objPhotoGallery->DeleteImage($delImage2,"photo_thumb",$arr['photo_thumb'],'uploaded_files/virtualtour/');
		if($objError){ 
			header("Location:add_virtualTour.php?uid=$delImage2");
		}
		else{
			header("Location:add_virtualTour.php?uid=$delImage2");
		}
	}	
	if($_REQUEST['uid']){
		$getData=$objPhotoGallery->getRow("virtual_tour_id=".$_REQUEST['uid']);
    }
	$page_title = ($uid)?"Edit Virtual Tour":"Add Virtual Tour";
	pageTitle($page_title);
	pageLinks($linkId);	
	
	
	if($_SESSION['role_id']==1){
	      
	  
	        $ddHospital=$objHospital->getOptions("hospitalId","hospitalName",$getData['hospitalId'],"status='1'","priority,hospitalName ASC");
	        
	     
	}
	else{
	
	      
	        $ddHospital=$objHospital->assignedHospitals("hospitalId","hospitalName",$getData['hospitalId'],"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
	       
	}

?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	


  <table width="95%" border="0" class="form_bg_content" align="center" cellpadding="1" cellspacing="1">
  <form action="" method="post" enctype="multipart/form-data" name="frmAddPG" onSubmit="return validatePhotoGallery()">
  	<tr>
    	<td colspan="3" align="center" height="8"><?php echo $msg; ?></td>
    </tr>
	<!--<tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Hospital<?php echo ASTRIK; ?></td>
      <td>
       <div style="padding:0px;width:130px;overflow:hidden;">
      <select name="edit_hospitalId"  class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
      <option value="">Select</option>
          <?php echo $ddHospital?>
      </select>
      </div>
      </td>
    </tr>-->
    	 <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%" valign="top">Title<?php echo ASTRIK; ?></td>
		<td>
		<input type="text" name="photo_title" id="photo_desc" class="input" value="<?php echo $getData['photo_title']?>">
		</td>
    </tr>
    
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Upload Image<?php echo ASTRIK; ?></td>
      <td>
      
      <table  border="0" cellpadding="0" cellspacing="0">
<tr> 
  <td ><input name="photo_thumb" type="file" class="input" style="width:250px;" id="photo_thumb" <?php echo  ($getData['photo_thumb']<>"") ? "disabled": "" ?> />&nbsp;</td>
  <td width="25" ><?php if($getData['photo_thumb']) { 
list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/virtualtour/".$getData['photo_thumb']);
?>
    <a href="#" onMouseOver="showtrail('<?php echo SITE_ROOT?>uploaded_files/virtualtour/<?php echo $getData['photo_thumb']?>','',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onMouseOut="hidetrail();"><img src="../images/info.jpg" border="0" /></a>&nbsp;&nbsp;</td>
  <td  ><a href="javascript:void(0)" onclick="deletePhotoThumb(<?php echo $getData['virtual_tour_id'];?>)"><img src="../images/b_drop.png" border="0" /></a>
    <?php } ?></td>
</tr>
</table>
      
      </td>
    </tr>
    
    
      <!-- <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Video File</td>
      <td>
      
      <table  border="0" cellpadding="0" cellspacing="0">
<tr> 
  <td ><input name="photo_image" type="file" class="input" style="width:250px;" id="photo_image" <?php echo  ($getData['photo_image']<>"") ? "disabled": "" ?> />&nbsp;</td>
  <td width="25" ><?php if($getData['photo_image']) { 

?>
    <a href="#" onclick="javaScript:MM_openBrWindow('showVirtualTour.php?vid=<?php echo $getData['virtual_tour_id']?>','','resizable=no, width=500, height=380, scrollbars=no,top=125,left=120')"><img src="../images/info.jpg" border="0" /></a>&nbsp;&nbsp;</td>
  <td  ><a href="javascript:void(0)" onclick="deletePhotoImage(<?php echo $getData['virtual_tour_id'];?>)"><img src="../images/b_drop.png" border="0" /></a>
    <?php } ?></td>
</tr>
</table>
     
      </td>
    </tr>-->
    
 	
 	 
  
 	 <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%" valign="top">Description<?php echo ASTRIK; ?></td>
		<td>
		<textarea name="photo_desc" id="photo_desc" class="input" style="width:300px;height:120px"><?php echo $getData['photo_desc']?></textarea>
		</td>
    </tr>
    
	<tr>
    	<td height="10" colspan="3">&nbsp;</td>
    </tr>    
    <tr>
		<td colspan="3" align="center">
			<!--<input type="submit" name="Submit" value="<?php echo ($uid ? 'Save' : 'Add');?>"  class="button" />&nbsp;&nbsp;
			<input type="button" name="Cancel" value="Cancel" class="button" onclick="javascript:location.href='list_speciality.php'" />-->
			
			<input type="image"  src="../images/save2.jpg" name="Submit"/>&nbsp;&nbsp;
      <a href="javascript:void(0)" onclick="document.frmAddPG.reset();document.frmAddPG.photo_title.focus();"><img src="../images/reset2.jpg" border="0"></a>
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

window.onLoad =document.frmAddPG.edit_hospitalId.focus();
var arrFileExtImage= new Array();

arrFileExtImage=["gif", "jpg", "png", "GIF", "JPG","PNG","jpeg"];
fileFlag=0;
fileFlagImg=0;
	
	function deletePhotoImage(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_virtualTour.php?delImage1="+val;
		} else return void(0);
	}

function validatePhotoGallery()
{
	var f	= document.frmAddPG;
	if(f.edit_hospitalId.value=="")
	{
	   alert("Please select a hospital");
	   f.edit_hospitalId.focus();
	   return false;
	}
	<?phpif($getData['photo_thumb']==''){?>
	if(f.photo_thumb.disabled!=true)
	{
		if(f.photo_thumb.value==""){
			alert("Please Upload Image.");
			f.photo_thumb.focus();
			return false;
		}
		<?php}?>
		else{
	  		fileExtImg=f.photo_thumb.value.split('.');
		
				for(i=0;i<arrFileExtImage.length;i++)
				{
					if(fileExtImg[fileExtImg.length-1]==arrFileExtImage[i])
					{
						fileFlagImg=1;
						break;
					}
				}
				if(fileFlagImg==0)
				{
					alert('Please Upload  Icon With Extensions .jpg, .gif, .png only');
					return false;
				}
	  }
	}	
	if(f.photo_desc.value==""){
			alert("Please enter description.");
			f.photo_desc.focus();
			return false;
		}
		
}

function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);}
  
  document.frmAddPG.photo_title.focus();
  

</script>
<script>
  
  function deletePhotoThumb(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_virtualTour.php?delImage2="+val;
		} else return void(0);
}
</script> 
