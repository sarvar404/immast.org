<?php
	ob_start();
	session_start();
	require_once("../include/header.php");
	require_once("../../class/files.php");
	$objVideo  = new tblOp('video');
	$objHospitalMaster = new tblOp('hospitalMaster');
	$objCategory = new tblOp('category');
	$arrImgType	= array(".jpg", ".gif", ".png", ".JPG", ".GIF", ".PNG");
	$arrVideoType	= array(".swf", ".flv", ".wmv",".mov",".avi", ".SWF", ".FLV", ".WMV");
	$strPath	= "uploaded_files/videogallery/";
 	$hospitalId=$_SESSION['hospitalId'];  
 	 $_POST['news_date']=implode("-",array_reverse(explode("-", $_POST['news_date'])));
 	  
	if($_POST['frmFlag'])
	{
		
		switch($_REQUEST['video_type']){
		       
		         case "S":
		                $_POST['video_upload']= $_POST['video_script'];
		        break;
		         case "F":
		                $_FILES['video_upload']= $_FILES['video_upload'];
		        break;
		}
		
		
		
		$_POST['short_description'] = addslashes($_POST['short_description']);
		//$_POST['news_date']= date('Y-m-d H:i:s');
		if($uid=='')
	  	{
			$_POST['hospitalId']= $_SESSION['hospitalId'];			$_POST['video_upload']= $_POST['video_script'];
			$objError = $objVideo->insert($_POST);	
			$newId	  = $objVideo->insertId();
      		if($objError){
           		if($_FILES['photo'])
	  				$objError=$objVideo->uploadWithSave("photo",$_FILES['photo'],$strPath,"photo_".$newId,"id='$newId'",$arrImgType);
  				if($_FILES['video_upload'])
  					$objError=$objVideo->uploadWithSave("video_upload",$_FILES['video_upload'],$strPath,"video_".$newId,"id='$newId'",$arrVideoType);	
	  				
                }

	      $msg = '<span class="errortext"><img src="../images/tick.gif" width="21" height="20" />&nbsp;'.ADDED.'</span>';
	    	
      	}else{			
			
			$arrayPost['hospitalId']=$_REQUEST['add_hospitalId'];
			$arrayPost['title']=$_REQUEST['title'];
			$arrayPost['title']=$_REQUEST['title'];
			$arrayPost['category_id']=$_REQUEST['category_id'];
			$arrayPost['keyword']=$_REQUEST['keyword'];
			
			if($_POST['video_script']){
			        $arrayPost['video_upload']= htmlentities($_POST['video_script']);
			}
			$arrayPost['video_type']=$_REQUEST['video_type'];
			$arrayPost['short_description']=$_REQUEST['short_description'];
			
			
			$objError=$objVideo->update($arrayPost,"id=".$uid);	
			$newId    = $uid;

			if($_FILES['photo'])
	  				$objError=$objVideo->uploadWithSave("photo",$_FILES['photo'],$strPath,"photo_".$newId,"id='$newId'",$arrImgType);
  				if($_FILES['video_upload'])
  					$objError=$objVideo->uploadWithSave("video_upload",$_FILES['video_upload'],$strPath,"video_".$newId,"id='$newId'",$arrVideoType);	
  					
				header("location:list_videogallery.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
	  }
    	
    }
	
	if($delImage1){			
		$arr	=	$objVideo->getRow("id=".$delImage1);	
		$objError=$objVideo->DeleteImage($delImage1,"video_upload",$arr['video_upload'],'uploaded_files/videogallery/');
		if($objError){ 
			header("Location:add_videogallery.php?uid=$delImage1");
		}
		else{
			header("Location:add_videogallery.php?uid=$delImage1");
		}
	}
	if($delImage2){
		$arr	=	$objVideo->getRow("id=".$delImage2);
		$objError=$objVideo->DeleteImage($delImage2,"photo",$arr['photo'],'uploaded_files/videogallery/');
		if($objError){ 
			header("Location:add_videogallery.php?uid=$delImage2");
		}
		else{
			header("Location:add_videogallery.php?uid=$delImage2");
		}
	}	
	if($_REQUEST['uid']){
		$getData=$objVideo->getRow("id=".$_REQUEST['uid']);
		$validationVideo=$getData['video_type']=="S" ? "" : "1";
		$hospitalId=$getData['hospitalId'];
        }
	$page_title = ($uid)?"Edit Video Gallery":"Add Video Gallery";
	pageTitle($page_title);
	pageLinks($linkId);	
	
	
	
	if($_SESSION['role_id']==1){
	      
	  
	        $ddHospital=$objHospital->getOptions("hospitalId","hospitalName",$hospitalId,"status='1'","priority,hospitalName ASC");
	        
	     
	}
	else{
	
	      
	        $ddHospital=$objHospital->assignedHospitals("hospitalId","hospitalName",$hospitalId,"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
	       
	}
	

?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	


  <table width="95%" class="form_bg_content" align="center" cellpadding="4" cellspacing="1">
  	<form action="" method="post" enctype="multipart/form-data" name="frmAddPG" onSubmit="return validateVideoGallery()">
  	<tr>
    	<td colspan="3" align="center" height="8"><?php echo $msg; ?></td>
    </tr>
     <tr style="display:none;">
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%">Category<?php echo ASTRIK; ?></td>
		<td><select name="category_id" class="textbox">
		<option value="">Select a Category</option>
		<?php echo $objCategory->getOptions("category_id","category_name",$getData['category_id'],"status='1'","category_name ASC");?>
		</select></td>
    </tr>
    
 	
 	<!-- <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Hospital</td>
      <td>
      <div style="padding:0px;width:130px;overflow:hidden;">
      <select name="add_hospitalId" id="hospitalId" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
          <option value="">Select</option>
          <?php echo $ddHospital?>
      </select>
      </div>
      </td>
    </tr>-->    <tr>		<td align="right" width="5%">&nbsp;</td>		<td align="left" width="25%">Video Title<?php echo ASTRIK; ?></td>		<td><input name="title" id="title" style="width:300px;" type="text" class="input" value="<?php echo $getData['title']?>" style="width:350px;"/></td>    </tr>
    	<tr>
	<td align="right" width="5%">&nbsp;</td>										  			<td  height="25" align="left">Publish Date<font color="#FF0000"></font></td>
														<td><input name="news_date" type="text" id="news_date" size="30" class="textbox" value="<?php echo ($getData['news_date']) ? date("d-m-Y",strtotime($getData['news_date'])):date("d-m-Y");?>" readonly/>
														<a href="javascript:;" name="AnchorTo" id="AnchorTo" onclick="popUpCalendar(frmAddPG.image1, document.getElementById('news_date'), 'dd-mm-yyyy')"><img src="../images/calendar.png" alt="Date Selector" name="image1" hspace="3" border="0" align="absmiddle" id="image1" onmouseover="window.status='Pop up a calendar to select a date';return true" onmouseout="window.status='';return true;"></a><a class="links" href="javascript:ClearTextField(document.getElementById('news_date'));">Clear</a></td>
										  			</tr>
    
   

    <tr style="display:none;">
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Icon Image<span class="errortext">*</span></td>
      <td>
      
      <table  border="0" cellpadding="0" cellspacing="0">
<tr> 
  <td ><input name="photo" type="file" class="input" style="width:250px;" id="photo" <?php echo  ($getData['photo']<>"") ? "disabled": "" ?> />&nbsp;</td>
  <td width="25" ><?php if($getData['photo']) { 
list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/videogallery/".$getData['photo']);
?>
    <a href="#" onMouseOver="showtrail('<?php echo SITE_ROOT?>uploaded_files/videogallery/<?php echo $getData['photo']?>','',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onMouseOut="hidetrail();"><img src="../images/info.jpg" border="0" /></a>&nbsp;&nbsp;</td>
  <td  ><a href="javascript:void(0)" onclick="deletePhoto(<?php echo $getData['id'];?>)"><img src="../images/b_drop.png" border="0" /></a>
    <?php } ?></td>
</tr>
</table>
      
      </td>
    </tr>
    <!--tr>
	<td align="right" width="5%">&nbsp;</td>
	  <td align="left"> Video Type<span class="errortext">*</span> </td>
	  <td >
	  <input name="video_type" type="radio" onclick="showImageRow();" value="F"  <?php echo $getData['video_type'] == "F" ? "checked" : "" ?>/>
		File
		<input name="video_type" type="radio" value="S" onclick="showScriptRow();" <?php echo $getData['video_type'] == "S" ? "checked" : "" ?>/>
		Script
		
				</td>
	</tr-->
	
	<!--tr  id="scriptRiow" style="display:<?php echo $getData['video_type'] == "S" ? "" : "none" ?>"-->	<tr>
	  <td align="right" width="5%">&nbsp;</td>
	  <td align="left" valign="top"><span class="errortext">*</span> Video Script:</td>
	  <td  valign="top">
	  
	  <textarea name="video_script" class="textarea" style="width:350px;height:100px"><?php
	  if($getData['video_type']=="S"){
	         echo  $getData['video_upload'];
	        
	  }
	  ?></textarea>
	  	  </td>
	  </tr>
	
	
     <tr id="imageRiow" style="display:<?php echo $getData['video_type'] == "F" ? "" : "none" ?>">
     	<td align="right">&nbsp;</td>
      	<td align="left">Video File
      	<input name="contestant_id" type="hidden" id="contestant_id" value="<?php echo $cid?>" class="input">
      	</td>
      	<td>
      		<table border="0" cellspacing="0" cellpadding="0">
<tr> 
<td><input type="file" name="video_upload" class="textbox"  style="width:250px;" <?php echo  ($getData['video_upload']<>"" && $getData['video_type']=="F") ? "disabled": "" ?>></td>
<?php
if($getData['video_upload']<>"" && $getData['video_type']=="F")
{
?>
<td>&nbsp;<a href="#" onClick="javaScript:MM_openBrWindow('showVideo.php?vid=<?php echo $getData['id']?>','','resizable=no, width=500, height=380, scrollbars=no,top=125,left=120')"><img src="../images/info.jpg" width="17" height="16" border="0" /></a></td>
<td>&nbsp;&nbsp;<a href="javascript:void(0)" onclick="deleteVideo(<?php echo $getData['id'];?>)"><img src="../images/b_drop.png" border="0" /></a></td>
<?php } ?>
</tr>
</table>
      </td>
    </tr>
    
 
 	 <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%" valign="top">Description</td>
		<td>
		<textarea name="short_description" id="short_description" class="input" style="width:300px;height:120px"><?php echo $getData['short_description']?></textarea>
		</td>
    </tr>
     <tr>
		<td align="right" width="5%">&nbsp;</td>
		<td align="left" width="25%" valign="top">Keyword</td>
		<td>
		<textarea name="keyword" id="short_description" class="input" style="width:300px;height:120px"><?php echo $getData['keyword']?></textarea>
		</td>
    </tr>
    
	<tr>
    	<td height="10" colspan="3">&nbsp;</td>
    </tr>    
    <tr>
		<td colspan="3" align="center">
			<!--<input type="submit" name="Submit" value="<?php echo ($uid ? 'Save' : 'Add');?>"  class="button" />&nbsp;&nbsp;
			<input type="button" name="Cancel" value="Cancel" class="button" onclick="javascript:location.href='list_speciality.php'" />-->
			
			<input type="hidden" name="frmFlag" value="1">
			<input type="image"  src="../images/save2.jpg" name="Submit"/>&nbsp;&nbsp;
      <a href="javascript:void(0)" onclick="document.frmAddPG.reset();document.frmAddPG.title.focus();"><img src="../images/reset2.jpg" border="0"></a>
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
	function deletePhoto(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_videogallery.php?delImage2="+val;
		} else return void(0);
	}
	function deleteVideo(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_videogallery.php?delImage1="+val;
		} else return void(0);
	}

function validateVideoGallery()
{
	var f	= document.frmAddPG;
	if(f.title.value == "")
	{
		alert("Please Enter Title");
		f.title.focus();
		return false;
	}
	if(f.news_date.value == "")
	{
		alert("Enter Select Date");
		f.news_date.focus();
		return false;
	}
	/*if(f.add_hospitalId.value == "")
	{
		alert("Select a Hospital");
		f.add_hospitalId.focus();
		return false;
	}*/
	if(f.video_script.value == "")
	{
		alert("Please Enter Video Script");
		f.video_script.focus();
		return false;
	}
	
	
	
	 var d=0;       
	 var radios = f.video_type;
         for (var i=0; i <radios.length; i++) {
          if (radios[i].checked) {
                 d=1;
          }
         }
         if(d==0){
                 alert("select a Video type!");       
                 return false;
                 
         } 
         
         if(f.video_type[0].checked == true)
	{
	<?php
	 if($validationVideo==""){
	?>
		if(f.video_upload.value=="")
		{
			alert("Please Upload Video File.");
			f.video_upload.focus();
			return false;
		}
		<?php
		}
		?>
	}  
         
       
         if(f.video_type[1].checked == true)
	{
		if(f.video_script.value=="")
		{
			alert("Please Enter Video Script.");
			f.video_script.focus();
			return false;
		}
	}
	
	
	
	
}

function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);}
  
  document.frmAddPG.title.focus();
  
  
  	function showScriptRow()
	{
		document.getElementById("scriptRiow").style.display = '';
		document.getElementById("imageRiow").style.display = 'none';
		
		
	}

	function showImageRow()
	{
		document.getElementById("scriptRiow").style.display = 'none';
		document.getElementById("imageRiow").style.display = '';
		
		
	}
</script> 
