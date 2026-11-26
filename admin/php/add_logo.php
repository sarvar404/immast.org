<?php
	require_once("../include/header.php");
	require_once("../../class/files.php");
	include("../../class/links.php");
	
	$obj_fck1           = new FCKeditor('address');
	$objBanner 		= new tblOp('bannerManagement');
	//$objBannerRights 		= new tblOp('banner_rights');
	$objHospital 	= new hospitals("hospitalMaster");
	$objBanPosition = new tblOp('banner_position');
	$objLinks 		= new links('links');
	$arrImgType		= array(".jpg", ".gif", ".png",".JPG", ".GIF", ".PNG",".swf",".flv",".ico");
	$strPath		= "uploaded_files/banners/";
    $arrayHospitals = array();
    $arrayPages		= array();
	
	
	if($_POST){ 

		print_r($_POST);
        $_FILES['banner_image']= $_FILES['banner_image'];
		$_FILES['fav_icon']= $_FILES['fav_icon'];
		$_POST['page_preference']= isset($_POST['page_preference']) ? implode('|',$_POST['page_preference']) : '';
		if($uid==''){
		   $Data = $objBanner->getSingleField('bannerId'," bannerTitle='".$_POST['bannerTitle']."'");	   
			if($Data){
				$msg = '<span class="errortext"><img src="../images/error.gif" style="padding-top:3px;" />&nbsp;Banner Already Exist</span>';					
			}
			else{
				$objError = $objBanner->insert(array("bannerTitle"=>$_REQUEST['bannerTitle'],
				"banner_image"=>$_POST['banner_image'],
				"fav_icon"=>$_POST['fav_icon'],
				"banner_url"=>$_REQUEST['banner_url'],				
				"phone"=>$_REQUEST['phone'],
				"address"=>$_REQUEST['address'],
				"userId"=>$_SESSION['userid'],
				"page_preference" => $_POST['page_preference'],
				"position_id" => $_POST['position_id'],
				"banner_type" => $_POST['banner_type'],
				"createdDate"=>date('Y-m-d H:i:s')));
				$newId    = $objBanner->getId();    
				//$msg = 'a';     
			}  
		}
		else
		{
			//if($uid){
				//$imageExists = $objBanner->getRow("bannerId='$uid'","","banner_image");	   	
                //if($imageExists['banner_type']!=$_POST['banner_type']){
	             //  if(file_exists(DIR_ROOT."uploaded_files/banners/". $imageExists['banner_image'])){
		         //       unlink(DIR_ROOT."uploaded_files/banners/". $imageExists['banner_image']);
	            //    } 
		       // }   
			//}
			
			$arrayPost['bannerTitle']=$_REQUEST['bannerTitle'];
			$arrayPost['banner_url']=$_REQUEST['banner_url'];			
			$arrayPost['address']=$_REQUEST['address'];			
			$arrayPost['position_id']=$_REQUEST['position_id'];
			$arrayPost['banner_type']=$_REQUEST['banner_type'];
			$arrayPost['phone']=$_REQUEST['phone'];
			$arrayPost['total_opd']=$_REQUEST['total_opd'];
			$arrayPost['total_ipd']=$_REQUEST['total_ipd'];
			$arrayPost['total_ot']=$_REQUEST['total_ot'];
			$arrayPost['page_preference']= isset($_REQUEST['page_preference']) ? implode('|',$_REQUEST['page_preference']) : '';
			if($_POST['banner_image']){
			        $arrayPost['banner_image']= $_POST['banner_image'];
			}
			
			if($_POST['fav_icon']){
			        $arrayPost['fav_icon']= $_POST['fav_icon'];
			}
			$objError = $objBanner->update($arrayPost,'bannerId='.$uid);
			$newId    = $uid;
		}

		if($_FILES['banner_image']['size']>0){
			$objError = $objBanner->uploadWithSave("banner_image",$_FILES['banner_image'],$strPath,"banner_".$newId,"bannerId='$newId'",$arrImgType);		
		} 


	if($_FILES['fav_icon']['size']>0){
			$objError = $objBanner->uploadWithSave("fav_icon",$_FILES['fav_icon'],$strPath,"fav_".$newId,"bannerId='$newId'",$arrImgType);		
		}		
		
		if($_REQUEST['uid'])
		{
			header("location:list_banners.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=u");
		}		
	}
	
    if($_REQUEST['uid']){
         $getData    = $objBanner->getRow("bannerId=".$_REQUEST['uid']);
           if($getData[banner_image])  
           {
           	$imageFile=1;
           }
           else
           {
           $imageFile='';
           }
         
         $flashFile="";
	}
 //pre($getData);  
    $pdid = $_GET['pdid'];
     if($pdid <> ""){
	        $arrGetRow =	$objBanner->getSingleField("banner_image","bannerId ='$pdid'");
		 $path = DIR_ROOT."uploaded_files/banners/".$arrGetRow['banner_image'];
		 $objError	=	$objBanner->updateField(array('banner_image' => ''),"bannerId ='$pdid'");
		 if($objError){ 
		 	unlink($path);
		 	header("Location:add_logo.php?uid=$pdid&msg=Photo Deleted Successfully");
		 }
		 else
		 {
		 	header("Location:add_logo.php?uid=$pdid&msg=Error! Could not be deleted");
		 }
	}   
	
	pageTitle(($uid?"Edit":"Add")." Settings");
	pageLinks($linkId);	
	
	//$arrGetData		= $objBanner->getRow("banner_id ='$id'");

	$arrGetLinks	= $objLinks->getAsArray();
	
	//message("a");
?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	
  <table width="95%" class="form_bg_content" align="center" cellpadding="3" cellspacing="0">
    <tr>
      <td colspan="3" align="center" height="20">  <?php echo $msg;?></td>
    </tr>
    <form action="" method="post" enctype="multipart/form-data" name="frmAddHosp" onSubmit="return validateBanner()">
    <!--tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="right" width="25%"><span class="errortext">*</span> Banner For</td>
      <td align="left">
      	<label><input name="banner_type" type="radio" value="1" checked="checked" onclick="return changeValue(this)" value="1" />&nbsp;Home Page</label>
      	<label><input name="banner_type" type="radio" value="2" <?php echo ($getData['banner_type'] == '2') ? 'checked="checked"' : '' ?> onclick="return changeValue(this)" />&nbsp;Sub Page</label>
      </td>
    </tr-->
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="right" width="25%"><span class="errortext">*</span> Title</td>
      <td><input name="bannerTitle" style="width:350px;" type="text" class="input" value="<?php echo $getData['bannerTitle']?>" style="width:350px;" tabindex="1"/></td>
    </tr>
    <tr id="imageRiow1" >
	  <td align="right" width="5%">&nbsp;</td>
	  <td align="right"><span class="errortext">*</span> Logo Image</td>
	  <td>
	  <input type="file" class="textbox" name="banner_image" style="width:250px;" value="">&nbsp;&nbsp;
<?php	 if($getData['banner_image']) {	
		list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/banners/".$getData['banner_image']); ?>
		<a href="#" onMouseOver="showtrail('<?php echo SITE_ROOT?>uploaded_files/banners/<?php echo $getData['banner_image']?>','<?php echo $getData['banner_name']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onMouseOut="hidetrail();"><img src="../images/view.png" width="16" height="16" border="0"></a>&nbsp;&nbsp;
		<!--a href="javascript:void(0)"><img src="../images/cross.gif" width="16" height="16" border="0" onclick="deletePhoto(<?php echo $getData['bannerId']; ?>)"></a-->
<?php	 } ?>&nbsp;<!--b style="color:#3D701E" id='boldStuff'><?php //echo ($getData['banner_type'] == '2') ? '(255*158)px' : ' (319*145)px'?></b--><br />
<div class="errortext" id="msgSize"></div>
		
	</td>
	</tr>
	
	  <tr id="imageRiow1" >
	  <td align="right" width="5%">&nbsp;</td>
	  <td align="right"><span class="errortext"></span> Fav Icon &nbsp;&nbsp;</td> 
	  <td>
	  <input type="file" class="textbox" name="fav_icon" style="width:250px;" value="">&nbsp;&nbsp;<strong>(16px*16px)</strong>
<?php	 if($getData['fav_icon']) {	
		list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/banners/".$getData['fav_icon']); ?>
		<a href="#" onMouseOver="showtrail('<?php echo SITE_ROOT?>uploaded_files/banners/<?php echo $getData['fav_icon']?>','<?php echo $getData['banner_name']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onMouseOut="hidetrail();"><img src="../images/view.png" width="16" height="16" border="0"></a>&nbsp;&nbsp;
		<!--a href="javascript:void(0)"><img src="../images/cross.gif" width="16" height="16" border="0" onclick="deletePhoto(<?php echo $getData['bannerId']; ?>)"></a-->
<?php	 } ?>&nbsp;<!--b style="color:#3D701E" id='boldStuff'><?php //echo ($getData['banner_type'] == '2') ? '(255*158)px' : ' (319*145)px'?></b--><br />
<div class="errortext" id="msgSize"></div>
		
	</td>
	</tr>
	
	
	<tr id="positionId">
	   <td align="right" width="5%">&nbsp;</td>
	  <td align="right"><span class="errortext">* </span>Banner Position</td>
	  <td colspan="2">
	    <select name="position_id" class="textbox" style="width:200px;" >
		<option value="">Select</option>
		<?php echo $objBanPosition->getOptions("position_id", "position", $getData['position_id'])?> 
        </select></td>
	</tr>
	<?php	$page_preference=explode('|',$getData['page_preference']);	?>
	  <tr id="sectionId">
	  <td align="right" width="5%">&nbsp;</td>
	  <td align="right" valign="top"><span class="errortext">* </span>&nbsp;Section</td>
	  <td colspan="2" valign="top">
	  <div id="sectionDiv">
	  <select name="page_preference[]" size="5" multiple="MULTIPLE" class="textbox" id="page_preference" style="width:300px; height:125px;">
		 <option value="-1"  <?php echo (in_array('-1',$page_preference) ? "selected" : "")?> >All Pages </option>
		 <option value="0" <?php echo (in_array('0',$page_preference) ? "selected" : "")?>>Home Page </option>
		 <?php
		 foreach($arrGetLinks as $key => $val)
		 {
		 ?>
		 <option value="<?php echo $val['id']?>" <?php echo (in_array($val['id'],$page_preference) ? "selected" : "")?>><?php echo $val['text']?></option>
		<?php
		}
		?>
      </select>
	  </div>	  </td>
	  </tr>
	  <tr id="imageRiow">
	 <td align="right" width="5%">&nbsp;</td>
	  <td align="right">Short Form</td>
	  <td >
	  <input type="text" style="width:200px;" class="textbox" name="banner_url" value="<?php echo ($getData['banner_url'])?>" />	  </td>
	</tr>				  
	 <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="right" width="25%"><span class="errortext">*</span> Phone Number</td>
      <td><input name="phone" style="width:350px;" type="text" class="input" value="<?php echo $getData['phone']?>" style="width:350px;" /></td>
    </tr>
    
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="right" width="25%"><span class="errortext">*</span> Total OPD
    </td>
      <td><input name="total_opd" style="width:350px;" type="text" class="input" value="<?php echo $getData['total_opd']?>" style="width:350px;" /></td>
    </tr>
    
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="right" width="25%"><span class="errortext">*</span> Total IPD
    </td>
      <td><input name="total_ipd" style="width:350px;" type="text" class="input" value="<?php echo $getData['total_ipd']?>" style="width:350px;" /></td>
    </tr>
    
     <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="right" width="25%"><span class="errortext">*</span> Total OT
    </td>
      <td><input name="total_ot" style="width:350px;" type="text" class="input" value="<?php echo $getData['total_ot']?>" style="width:350px;" /></td>
    </tr>
	
	 <tr>
	 
	  <td align="right">Address</td>
	  
	  <td colspan="3" >
	  <?php

		$obj_fck1->Value	= str_replace('<x>','',stripslashes($getData['address']));

		$obj_fck1->Width	= "100%";  

		$obj_fck1->Height	= 350;  

		$obj_fck1->Create();

?> </td>
	</tr>
	
	

	<tr>
      <td height="10" colspan="3"></td>
    </tr>    <tr>
      <td colspan="3" align="center">
      <input type="image"  src="../images/save2.jpg" name="Submit"  tabindex="13" />&nbsp;&nbsp;
      <a href="javascript:void(0)" tabindex="14" onclick="document.frmAddHosp.reset();document.frmAddHosp.bannerTitle.focus();"><img src="../images/reset2.jpg" border="0"></a>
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
 var $JQ_Obj = jQuery.noConflict();
	function deletePhoto(val)
	{
		r=confirm('Are you sure to delete?');
		if(r==true) 
		{
			location.href="add_logo.php?pdid="+val;
		} else return void(0);
		
		
	}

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
	function isExistFolderName()
	{
		var folder_name =$('#folder_name').val();
		$.ajax({
			type: "POST",
			url: "jquery_ajax.php",
			data: "task=DOCTOR_FOLDER_NAME_DUPLICATION&folder_name="+folder_name,
			cache: false,
			success: function(rs){
		
				if(rs==1){
					alert('Folder Name Already Exists.');
					$('#folder_name').val('');
					$('#folder_name').focus();
					return false;
				}else{
					return true;
				}
			}
		});	
	}
var editId="<?php echo $uid?>";
function validateBanner(){
	var f	= document.frmAddHosp;
	if(f.bannerTitle.value == ""){
		alert('Please Enter Title');
		f.bannerTitle.focus();
		return false;
	}
		
	<?php
	 if($imageFile=="") {
	 ?>	
		if(f.banner_image.value=="")
		{
				alert("Please upload image");
				f.banner_image.focus();
				return false;
		}	
	<?php
	
	}
	
	?>
		if(f.phone.value=="")
		{
			alert("Please Enter phone number");
			f.phone.focus();
			return false;
		}
if(f.banner_type[1].checked == true){
	if(f.position_id.value=="" )
	{
		alert("Please Select the Banner Position");
		f.position_id.focus();
		return false;
	}
	if(f.page_preference.value=="")
	{
		alert("Please Select the Section");
		f.page_preference.focus();
		return false;
	}
}
}

function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);
}
var f	= document.frmAddHosp;
f.bannerTitle.focus();


	function showScriptRow()
	{
		document.getElementById("scriptRiow").style.display = '';
		document.getElementById("imageRiow").style.display = 'none';
		document.getElementById("imageRiow1").style.display = 'none';
		document.getElementById("flashRow").style.display='none';
	}

	function showImageRow()
	{
		document.getElementById("scriptRiow").style.display = 'none';
		document.getElementById("imageRiow").style.display = '';
		document.getElementById("imageRiow1").style.display = '';
		document.getElementById("flashRow").style.display='none';
	}		

	function showFlashRow()
	{
		document.getElementById("flashRow").style.display='';
		document.getElementById("scriptRiow").style.display = 'none';
		document.getElementById("imageRiow").style.display = 'none';
		document.getElementById("imageRiow1").style.display = 'none';
	}
	function mainLinkChanged(id,selected){
                   $JQ_Obj.ajax({
				url: "ajaxCommon.php",
				type:'POST',
				data: "action=BANNERSECTIONS&id="+id+"&selected="+selected,
				cache: false,
				success: function(html){	
					 $JQ_Obj("#page_preference").html(html);
				}
			})
                
        }
  	<?php 
  	if($getData['banner_type'] == '2') 
  	{ 
  	?>
  		document.getElementById("sectionId").style.display = '';
  		document.getElementById("positionId").style.display = '';
     <?php  
     } 
     else 
     { 
     ?>  
  		document.getElementById("sectionId").style.display = 'none';
  		document.getElementById("positionId").style.display = 'none';
  	<?php 
  	} 
  	?>
	function changeValue(obj)
	{
     	  if(obj.value=='1')
     	  {
     	  	document.getElementById("sectionId").style.display = 'none';
     	  	document.getElementById("positionId").style.display = 'none';
     	  	document.getElementById('boldStuff').innerHTML = '(319*145)px';

     	  	//$('#sectionId').hide();
     	  	//$('#positionId').hide();
     	  	
     	  }
     	  else
     	  {
     	  	document.getElementById("sectionId").style.display = '';
     	  	document.getElementById("positionId").style.display = '';
     	  	document.getElementById('boldStuff').innerHTML = '(255*158)px';
     	  }
    }   
        
        
</script> 
