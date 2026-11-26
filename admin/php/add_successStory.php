<?php
require_once("../include/header.php");
require_once("../../class/files.php");
$arrImgType		= 	array(".jpg", ".gif", ".png",".JPG", ".GIF", ".PNG");
//$arrVidType		= 	array(".swf",".flv");
$arrVidType		= 	array(".pdf",".doc",".txt");
$strPath		= 	"uploaded_files/successStory/";
$strPaththumb		= 	"uploaded_files/successStory/thumb/";
$objContent 		=	new FCKeditor('case_story');
$objVideo 		=	new FCKeditor('video_content');
$objDoctors			= new tblOp("doctors");
$objCountry			= new tblOp("country");$objSpeciality = new tblOp("specialityMaster"); 
$objHospital 		=	new hospitals("hospitalMaster");
$obj_success_story	=	new tblOp("success_stories");
$dataDoctor=$objDoctors->getAll("status='1'","priority");
$dataCountry=$objCountry->getAll("","country");
$success_story_id 	= 	isset($_GET['success_story_id']) ? $_GET['success_story_id'] : "";
$hospitalId=$_SESSION['hospitalId']; 

if($_POST)
{
      $_POST['doctor_id'] = $_POST['doctorId'];
      $_POST['hospital_id']=$_REQUEST['edit_hospitalId'];
	if($uid == "")
	{	  
		$_POST['case_story']=addslashes($_POST['case_story']);
		$_POST['video_content']=addslashes($_POST['video_content']);
		$_POST['add_date']=date("Y-m-d H:i:s");
		$_POST['userId']=$_SESSION['userid'];
		$_POST['type']='2';
		$_POST['view_status']='1';
		$objError	= $obj_success_story->insert($_POST);		
		$newId		=	$obj_success_story->insertId();	
		if(!is_a($objError, "PEAR_Error"))
		{
			$msg 	= 	"Added Successfully.";
		}
	}
	if($uid)
	{	
		$objError	= $obj_success_story->update($_POST,"success_story_id='$uid'");
		$newId=$uid;
	}
	if($_FILES['image']['size']>0)
	{
		$objError = $obj_success_story->uploadWithSave("image",$_FILES['image'],$strPath,"story_".$newId,"success_story_id='$newId'",$arrImgType);		
	}
	
	
	if($_FILES['thumb_image']['size']>0)
	{
		$objError = $obj_success_story->uploadWithSave("thumb_image",$_FILES['thumb_image'],$strPaththumb,"thumb_story_".$newId,"success_story_id='$newId'",$arrImgType);		
	}
	//pre($_FILES);
	if($_FILES['video_file']['size']>0)
	{		
		$objError = $obj_success_story->uploadWithSave("video_file",$_FILES['video_file'],$strPath,"video_".$newId,"success_story_id='$newId'",$arrVidType);		
	}  
}
      
if($_REQUEST['vdid'] <> "")
{	
		$vdid=$_REQUEST['vdid'];
                $arrGetRow		= $obj_success_story->getRow("success_story_id ='$vdid'");       						 
		if(file_exists(DIR_ROOT."uploaded_files/successStory/".$arrGetRow['video_file']))
		{
			unlink(DIR_ROOT."uploaded_files/successStory/". $arrGetRow['video_file']);
		} 		 
		$objError = $obj_success_story->updateField(array('video_file' => ''),"success_story_id ='$vdid'");
		if($objError)
		{ 
		 	header("Location:add_successStory.php?uid=$vdid&msg=Video deleted successfully");
		}
}
if($_REQUEST['pdid'] <> "")
{
                $pdid=$_REQUEST['pdid'];
                $arrGetRow		= $obj_success_story->getRow("success_story_id ='$pdid'");       						 
		if(file_exists(DIR_ROOT."uploaded_files/successStory/".$arrGetRow['image']))
		{
			unlink(DIR_ROOT."uploaded_files/successStory/". $arrGetRow['image']);
		} 		 
		$objError = $obj_success_story->updateField(array('image' => ''),"success_story_id ='$pdid'");
		if($objError)
		{ 
		 	header("Location:add_successStory.php?uid=$pdid&msg=Photo deleted successfully");
		}		 
}


if($_REQUEST['pdidth'] <> "")
{
                $pdidth=$_REQUEST['pdidth'];
                $arrGetRow		= $obj_success_story->getRow("success_story_id ='$pdidth'");       						 
		if(file_exists(DIR_ROOT."uploaded_files/successStory/thumb/".$arrGetRow['thumb_image']))
		{
			unlink(DIR_ROOT."uploaded_files/successStory/thumb/". $arrGetRow['thumb_image']);
		} 		 
		$objError = $obj_success_story->updateField(array('thumb_image' => ''),"success_story_id ='$pdidth'");
		if($objError)
		{ 
		 	header("Location:add_successStory.php?uid=$pdidth&msg=Photo deleted successfully");
		}		 
}




if($uid)
{
	$arrGetAll	= $obj_success_story->getRow("success_story_id ='$uid'");
	$hospitalId	=$arrGetAll['hospital_id'];	
}


if($_SESSION['role_id']==1)
{
	$ddHospital=$objHospital->getOptions("hospitalId","hospitalName",$hospitalId,"status='1'","priority,hospitalName ASC");	            
}
else
{
	$ddHospital=$objHospital->assignedHospitals("hospitalId","hospitalName",$hospitalId,"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
}

pageTitle("PATIENT STORIES / TESTIMONIAL");
pageLinks($linkId);
?>
<script language="javascript" type="text/javascript">
	var id="<?php echo $arrGetAll['video_file_type']?>";
	//alert(id);
</script>

<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>
	 <script language="javascript" type="text/javascript" src="../scripts/popcalendar.js"></script>
	<link href="../scripts/popcalendar.css" rel="stylesheet" type="text/css">
	
	  <table width="95%" class="form_bg_content" align="center" cellpadding="1" cellspacing="1">
	<form name="pageContentManager" action="" method="post"  enctype="multipart/form-data" onSubmit="return set_frmAction();">
	<tr>
	  <td colspan="4" align="center" class="errortext"><?php echo $msg?></td>
	  </tr>	  	  
	  <!--tr>   	
	  <td width="29%" align="right">Speciality<font color="#FF0000"></font>
	  </td>	
	  <td width="71%" colspan="3" align="left"><font class="normaltext">	
	  <select name="specialityId" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" >         
	  <option value="">[Select Speciality]</option>
	<?php 
	$querySp = "SELECT * FROM specialityMaster WHERE status='1' ORDER BY priority";
	$recSp = mysqli_query($querySp);
	while($fetchSp=mysqli_fetch_array($recSp)) {
	?>  
	<option value="<?php echo $fetchSp['specialityId']?>"<?php if($fetchSp['specialityId']==$arrGetAll['specialityId']) { echo "selected"; }?>><?php echo $fetchSp['speciality']?></option>	
		<?php }?>
	  
	  </select>	
	  </font>
	  </td>	
	  </tr-->	  	  	  
	<tr>   
	<td width="29%" align="right">Title<font color="#FF0000">*</font></td>
	<td width="71%" colspan="3" align="left"><font class="normaltext">
	<input name="case_title" type="text" id="case_title" class="textbox" style="width:300px;" value="<?php echo $arrGetAll['case_title']?>">
	</font></td>
	</tr>
	
	
		<tr>
	<td width="39%" align="right">Meta Title<font color="#FF0000"> *</font> </td>
	<td width="61%" colspan="3" align="left"><font class="normaltext">
	<input name="meta_title" type="text" id="meta_title" class="textbox" style="width:200px;" 
	value="<?php echo str_replace('<x>','',$arrGetAll['meta_title'])?>">
	</font></td>
	</tr>
	
	
	<tr>
	<td width="39%" align="right">Meta Keyword<font color="#FF0000"> *</font> </td>
	<td width="61%" colspan="3" align="left"><font class="normaltext">
	<textarea name="meta_keyword" class="textbox" style="width:300px;height:80px"><?php echo $arrGetAll['meta_keyword']?></textarea>
	</font></td>
	</tr>
	
	
	<tr>
	<td width="39%" align="right">Meta Description<font color="#FF0000"> *</font> </td>
	<td width="61%" colspan="3" align="left"><font class="normaltext">
	 
	
	
	<textarea name="meta_description" class="textbox" style="width:300px;height:80px"><?php echo $arrGetAll['meta_description']?></textarea>
	
	</font></td>
	</tr>
	<!--<tr>   
	<td width="29%" align="right">Doctor<font color="#FF0000">*</font></td>
	<td width="71%" colspan="3" align="left"><font class="normaltext">
	<select name="doctorId" class="textbox">					
					<?php if(!empty($dataDoctor))
					foreach($dataDoctor as $key=>$val)
					{
					?>
					<option <?php if($arrGetRow['doctorId']==$val['doctor_id']){ ?> selected="selected" <?php } ?> value="<?php echo $val['doctor_id']?>"><?php echo $val['first_name']?></option>
					<?php
					}
					?>
					</select>		
						</font></td>
	</tr>-->		
	
	
	<!--tr>
	<td width="29%" align="right">Country Name<font color="#FF0000">*</font></td>
	<td width="71%" colspan="3" align="left"><font class="normaltext">
	<select name="country_id" class="textbox" style="width:250px">					
					
					<option value="">-- Please Select Country --</option>
					<?php if(!empty($dataCountry))
					foreach($dataCountry as $key=>$val)
					{
					?>
					<option <?php if($arrGetAll['country_id']==$val['country_id']){ ?> selected="selected" <?php } ?> value="<?php echo $val['country_id']?>"><?php echo $val['country']?></option>
					<?php
					}
					?>
					</select>		
						</font></td>
	</tr-->
	
	
	
	<tr>     	
      	<td align="right">Thumb Image </td>
      	<td>
      	<input name="thumb_image" type="file" class="input" style="width:250px;"/>
	<?php
	if($arrGetAll['thumb_image'])
	{
		list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/successStory/thumb/".$arrGetAll['thumb_image']);
	?>
	<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/successStory/thumb/<?php echo $arrGetAll['thumb_image']?>','<?php echo $arrGetAll['case_title']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>
	<!--<a href="javascript:MM_openBrWindow('showPhoto.php?d_id=<?php echo $uid;?>&type=1','','resizable=no,width=200,height=200, scrollbars=yes, left=600, top=400, screenX=250, screenY=100')"><img src="../images/view.png" border="0" />-->
	</a>
	&nbsp;&nbsp;&nbsp;
	<a href="javascript:void(0)" onclick="deleteThumbPhoto(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>
	<?php
	}
	?>
	<b> (50px * 51px)  </b>
	</td>
	</tr>
	
	
	<!--tr>     	
      	<td align="right">Image </td>
      	<td>
      	<input name="image" type="file" class="input" style="width:250px;"/>
	<?php
	if($arrGetAll['image'])
	{
		list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/successStory/".$arrGetAll['image']);
	?>
	<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/successStory/<?php echo $arrGetAll['image']?>','<?php echo $arrGetAll['case_title']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>
	<!--<a href="javascript:MM_openBrWindow('showPhoto.php?d_id=<?php echo $uid;?>&type=1','','resizable=no,width=200,height=200, scrollbars=yes, left=600, top=400, screenX=250, screenY=100')"><img src="../images/view.png" border="0" />
	</a>
	&nbsp;&nbsp;&nbsp;
	<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>
	<?php
	}
	?>
	 <b>(427px * 257px)</b>
	</td>
	</tr-->
	
	<tr>
	<td align="right" valign="top">Short Description </td>
	<td colspan="3" align="left"><textarea name="short_description" class="textbox" style="width:300px;height:80px"><?php echo $arrGetAll['short_description']?></textarea></td>
	</tr>
	
	
	<tr>   
	<td width="29%" align="right">Patient Name<font color="#FF0000">*</font></td>
	<td width="71%" colspan="3" align="left"><font class="normaltext">
	<input name="patient_name" type="text" id="patient_name" class="textbox" style="width:300px;" value="<?php echo $arrGetAll['patient_name']?>">
	</font></td>
	</tr>
	
	<!--tr>   
	<td width="29%" align="right">Remarks</td>
	<td width="71%" colspan="3" align="left"><font class="normaltext">
	<input name="remarks" type="text" id="remarks" class="textbox" style="width:300px;" value="<?php echo $arrGetAll['remarks']?>">
	</font></td>
	</tr-->
	
	
	<tr>   
	<td width="29%" align="right">Short Url</td>
	<td width="71%" colspan="3" align="left"><font class="normaltext">
	<input name="short_url" type="text" id="short_url" class="textbox" style="width:300px;" value="<?php echo $arrGetAll['short_url']?>">
	</font></td>
	</tr>
	
	
	<tr>
	<td width="37%" align="right" class="text"><span class="errortext">*</span>Content Type</td>
	<td class="text" width="73%">
	<input type="radio" name="video_file_type" id="video_file_type1"  value="C" <?php echo ($arrGetAll['video_file_type']=='C') ? 'checked="checked"' : ''?> onClick="showOption(this.value)">
	Content
	<input type="radio" name="video_file_type" id="video_file_type2"  value="F" <?php echo ($arrGetAll['video_file_type']=='F') ? 'checked="checked"' : ''?> onClick="showOption(this.value)">
	PDF
	<input type="radio" name="video_file_type" id="video_file_type3"  value="S"  <?php echo ($arrGetAll['video_file_type']=='S') ? 'checked="checked"' : ''?> onClick="showOption(this.value)">
	Script
	</td>
	</tr>
	
	
	<tr id="video_file" style="display:<?php echo ($arrGetAll['video_file_type']=='F') ? '' : 'none'?>">
	<td width="37%" align="right" class="text"> <span class="errortext">*</span> PDF</td>
	<td colspan="2" align="left" width="73%">
	<table border="0" cellspacing="0" cellpadding="2">
	<tr>
	<td align="left">
	<?php
	$disabled="";
	if($arrGetAll['video_file'])
	{
		$disabled="disabled";
	}
	?>	
	<input type="file" name="video_file" id="video_file" class="textbox" style="width:250px" <?php echo $disabled;?>>&nbsp;</td>
	<?php
	if($arrGetAll['video_file'])
	{ 
	?>
			<td width="25">			
			<a href="" onClick="javaScript:MM_openBrWindow('showVideo.php?vid=<?php echo $arrGetAll['success_story_id']?>&vtype=<?php echo $arrGetAll['video_file_type']?>','','resizable=no, width=450, height=380, scrollbars=no,top=125,left=120')"><img src="../images/view.png" border="0" title="Play" /></a></td>
			
			<td >				

			<a href="javascript:void(0)" onclick="deleteVideo(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>				
			</td>
	<?php
	}
	?>
	</tr>
	</table>
	</td>
  	</tr>	
	<tr id="video_path" style="display:<?php echo ($arrGetAll['video_file_type']=='S') ? '' : 'none'?>" >
	<td width="37%" align="right" valign="top" class="text"><font color="#FF0000">*</font>Video Script  </td>
	<td valign="top" width="73%">
	<textarea name="video_script" id="video_script" class="textbox" style="width:250px;height:80px"><?php echo $arrGetAll['video_script']?></textarea>	
	</td>
	<?php
	if($arrGetAll['video_script'])
	{ 
	?>
			<td width="25">			
			<a href="#" onClick="javaScript:MM_openBrWindow('show_script.php?vid=<?php echo $arrGetAll['success_story_id']?>&vtype=<?php echo $arrGetAll['video_file_type']?>','','resizable=no, width=450, height=380, scrollbars=no,top=125,left=120')"><img src="../images/view.png" border="0" title="Play" /></a>
			</td>			
	<?php
	}
	?>
	</tr>
	
	
	<tr id="con"  style="display:<?php echo ($arrGetAll['video_file_type']=='C') ? '' : 'none'?>" >	
	<td colspan="4" align="center">
	<?php	
	$objContent->Value		= str_replace('<x>','',stripslashes($arrGetAll['case_story']));
	$objContent->Width		= "98%";  
	$objContent->Height		= 350;  
	$objContent->Create() ;
	?>
	</td>
	</tr>
	
	<tr>
	<td COLSPAN="5" ALIGN="CENTER">
	 <input type="image"  src="../images/save2.jpg" name="Submit"   />&nbsp;&nbsp;
      <a href="javascript:void(0)" onclick="document.pageContentManager.reset()"><img src="../images/reset2.jpg" border="0"></a>	</td>
	</tr></form>
	</table>
	<br />
	
<?php
	include("../include/footer.php");
?>
<script>
if(id!="S" && id!="C" && id!="F")
{
document.getElementById('con').style.display="";
document.getElementById('video_file_type1').checked="true";
}

function showOption(mode)
	{
		if(mode=="C")
		{
			//alert("me");
			document.getElementById('con').style.display="";
			document.getElementById('video_file').style.display='none';
			document.getElementById('video_path').style.display='none';
		}
		
		if(mode=="S")
		{
			document.getElementById('con').style.display='none';
			document.getElementById('video_file').style.display='none';
			document.getElementById('video_path').style.display='';
		}
		
		if(mode=="F")
		{
			document.getElementById('con').style.display='none';
			document.getElementById('video_file').style.display='';
			document.getElementById('video_path').style.display='none';
		}
	}
function set_frmAction(){
	frm=document.pageContentManager;
	var oFCKeditor=FCKeditorAPI.GetInstance('case_story');
	frm.case_story.value = oFCKeditor.GetXHTML();
	if(frm.case_title.value==""){
		alert("Please enter the Title");
		frm.case_title.focus();
		return false;
	}
	
	
	if(frm.edit_hospitalId.value==""){
		alert("Please select a hospital");
		frm.edit_hospitalId.focus();
		return false;
	}
	
	if(frm.case_story.value==""){
		alert("Please enter  description");
		oFCKeditor.Focus();
		return false;
	}
	
}

document.pageContentManager.case_title.focus();

function deletePhoto(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_successStory.php?pdid="+val;
		} else return void(0);
	}
	
	
	function deleteThumbPhoto(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_successStory.php?pdidth="+val;
		} else return void(0);
	}
	
	
function deleteVideo(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_successStory.php?vdid="+val;
		}
		else return void(0);
	}

	
function MM_openBrWindow(theURL,winName,features){ 
	window.open(theURL,winName,features);
}

</script>
