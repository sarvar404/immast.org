<?php
ob_start();
session_start();
require_once("../include/header.php");
require_once("../../class/files.php");

$objpressRelease	= new tblOp("pressRelease");
$objNMedia	  		= new tblOp("news_media");
$objHospital 		= new hospitals("hospitalMaster");
$obj_fck1           = new FCKeditor('pr_description');	
$pr_id 				= isset($_GET['uid']) ? $_GET['uid'] : "";

$arrImgType			= array(".jpg", ".gif", ".png",".pdf",".doc",".txt");
$strPath			= "uploaded_files/pressrelease";	
$hospitalId			= $_SESSION['hospitalId']; 

if($_POST){
	 $_POST['release_date']=implode("-",array_reverse(explode("-", $_POST['release_date'])));
	//$_POST['release_date']=date("Y-m-d H:i:s");
	if($pr_id =="")
	{
	 
	  $_POST['hospitalId'] = $_POST['edit_hospitalId'];
		$objError	= 	$objpressRelease->insert($_POST);
	
		$newId		=	$objpressRelease->insertId();
		$objError	= 	$objpressRelease->update(array("priority" => $newId),"pr_id ='$newId'");
		
			$msg 	= 	"Added Successfully.";
		
	}
	else{	
		echo $_POST['hospitalId'] = $_POST['edit_hospitalId'];
		$objError	= $objpressRelease->update($_POST,"pr_id='$pr_id'");
		$newId=$pr_id;
		
	}
	
	
	$objError	=	$objpressRelease->uploadWithSave("thumb_image", $_FILES['thumb_image'],$strPath, "thumb_".$newId,"pr_id='$newId'", $arrImgType);
	
	
	$objError	=	$objpressRelease->uploadWithSave("pr_image", $_FILES['pr_image'],$strPath, "pic_".$newId,"pr_id='$newId'", $arrImgType);
	
		
	$objError	=	$objpressRelease->uploadWithSave("pr_pdf", $_FILES['pr_pdf'],$strPath, "pdf_".$newId,"pr_id='$newId'", $arrImgType);
	
	
	header("location:list_pressrelease.php");
}
if($pr_id){
		$arrGetAll		= $objpressRelease->getRow("pr_id ='$pr_id'");
		//pre($arrGetAll);
		$hospitalId=$arrGetAll['hospitalId'];
	}
	
	
	if($pdid <> ""){
	     $arrGetRow =	$objpressRelease->getSingleField("thumb_image","pr_id ='$pdid'");
		 $path = DIR_ROOT."uploaded_files/pressrelease/".$arrGetRow['thumb_image'];
		 $objError	=	$objpressRelease->updateField(array('thumb_image' => ''),"pr_id ='$pdid'");
		 if($objError){ 
		 	unlink($path);
		 	header("Location:add_pressrelease.php?uid=$pdid&msg=d");
		 	exit;
		 }
		
	} 
	
	
	 if($did <> ""){
		 $name     = $arrGetAll['pr_image'];
		 $path     = "../../uploaded_files/pressrelease/".$name;
		 $objError = $objpressRelease->updateField(array('pr_image' => ''),"pr_id ='$did'");
		 header("location:add_pressrelease.php?uid=$did");
	}
	
	
	
		
	if($_SESSION['role_id']==1){
	      
	  
	        $ddHospital=$objHospital->getOptions("hospitalId","hospitalName",$hospitalId,"status='1'","priority,hospitalName ASC");
	        
	     
	}
	else{
	
	      
	        $ddHospital=$objHospital->assignedHospitals("hospitalId","hospitalName",$hospitalId,"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
	       
	}


pageTitle("Press Coverage");
	
 pageLinks($linkId,$msg,2);

?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>
	 <script language="javascript" type="text/javascript" src="../scripts/popcalendar.js"></script>
	<link href="../scripts/popcalendar.css" rel="stylesheet" type="text/css">
	
	<table width="95%" border="0" align="center" cellpadding="5" cellspacing="0" class="form_bg_content" >
	<form name="pagepressRelease" action="" method="post"  enctype="multipart/form-data" onSubmit="return set_frmAction();">
	
	<!--<tr>
	<td width="39%" align="right">Hospital<font color="#FF0000"> *</font> </td>
	<td width="61%" colspan="3" align="left"><font class="normaltext">
	<div style="padding:0px;width:130px;overflow:hidden;">
    <select name="edit_hospitalId" id="hospitalId" class="textbox"  onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
          <option value="">Select</option>
          <?php echo $ddHospital?>
      </select>
      </div>
	</font></td>
	</tr>-->
	<tr>
	<td width="39%" align="right">Release Title<font color="#FF0000"> *</font> </td>
	<td width="61%" colspan="3" align="left"><font class="normaltext">
	<input name="release_title" type="text" id="release_title" class="textbox" style="width:200px;" 
	value="<?php echo str_replace('<x>','',$arrGetAll['release_title'])?>">
	</font></td>
	</tr>
			<tr>
											  			<td  height="25" align="right">Release Date<font color="#FF0000">*</font></td>
														<td><input name="release_date" type="text" id="release_date" size="30" class="textbox" value="<?php echo ($arrGetAll['release_date']) ? date("d-m-Y",strtotime($arrGetAll['release_date'])):date("d-m-Y");?>" readonly/>
														<a href="javascript:;" name="AnchorTo" id="AnchorTo" onclick="popUpCalendar(pagepressRelease.image1, document.getElementById('release_date'), 'dd-mm-yyyy')"><img src="../images/calendar.png" alt="Date Selector" name="image1" hspace="3" border="0" align="absmiddle" id="image1" onmouseover="window.status='Pop up a calendar to select a date';return true" onmouseout="window.status='';return true;"></a><a class="links" href="javascript:ClearTextField(document.getElementById('release_date'));">Clear</a></td>
										  			</tr>
	
	
	  <!--tr >
	  <td width="39%" align="right">Thumb Image</td>
	 
	  <td width="61%" colspan="3">
	  <input type="file" class="textbox" name="thumb_image" style="width:250px;" value="">&nbsp;&nbsp;
<?php	 if($arrGetAll['thumb_image']) {	

		list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/pressrelease/".$arrGetAll['thumb_image']); ?>
		<a href="#" onMouseOver="showtrail('<?php echo SITE_ROOT?>uploaded_files/pressrelease/<?php echo $arrGetAll['thumb_image']?>','<?php echo $arrGetAll['thumb_image']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onMouseOut="hidetrail();"><img src="../images/view.png" width="16" height="16" border="0"></a>&nbsp;<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php	 } ?><br /><div class="errortext" id="msgSize"></div></td>
	</tr-->
	
	<tr>
	<td width="39%" align="right">Press Release Type<font color="#FF0000"> *</font></td>
		<td width="61%" colspan="3" align="left"><font class="normaltext">
	 <input name="pr_link_type" type="radio"  value="D" onclick="showEditorRow();"  <?php echo $arrGetAll['pr_link_type'] == "D" ? "checked" : "" ?>/>
			Description	
			<input name="pr_link_type" type="radio" value="I" onclick="showImageRow();" <?php echo $arrGetAll['pr_link_type'] == "I" ? "checked" : "" ?>/>
			Image
		<input name="pr_link_type" type="radio" value="L" onclick="showLinkRow();"  <?php echo $arrGetAll['pr_link_type'] == "L" ? "checked" : "" ?>/>
			Link
		<input name="pr_link_type" type="radio" value="P" onclick="showPdfRow();"  <?php echo $arrGetAll['pr_link_type'] == "P" ? "checked" : "" ?>/>
	  Pdf
		
		
		</td>
	</tr>
  <tr id="imageRiow1" style="display:<?php echo $arrGetAll['pr_link_type'] == "I" ? "" : "none" ?>">
	  <td width="39%" align="right">Image</td>
	 
	  <td width="61%" colspan="3">
	  <input type="file" class="textbox" name="pr_image" style="width:250px;" value="">&nbsp;&nbsp;
<?php	 if($arrGetAll['pr_image'] && $arrGetAll['pr_link_type']=="I") {	

		list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/pressrelease/".$arrGetAll['pr_image']); ?>
		<a href="#" onMouseOver="showtrail('<?php echo SITE_ROOT?>uploaded_files/pressrelease/<?php echo $arrGetAll['pr_image']?>','<?php echo $arrGetAll['pr_image']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onMouseOut="hidetrail();"><img src="../images/view.png" width="16" height="16" border="0"></a>
<?php	 } ?><br /><div class="errortext" id="msgSize"></div></td>
	</tr>
	 <tr id="imageRiow" style="display:<?php echo $arrGetAll['pr_link_type'] == "L" ? "" : "none" ?>">
	 
	  <td width="39%" align="right">Link</td>
	  <td width="61%" colspan="3">
	  <input type="text" style="width:200px;" class="textbox" name="pr_url" value="<?php echo ($arrGetAll['pr_url'])?>" />	  </td>
	</tr>
	<tr id="pdfRiow" style="display:<?php echo $arrGetAll['pr_link_type'] == "P" ? "" : "none" ?>">
	  <td width="39%" align="right">Pdf file</td>
	 
	  <td width="61%" colspan="3">
	  <input type="file" class="textbox" name="pr_pdf" style="width:250px;" value="">&nbsp;&nbsp;
<?php	 if($arrGetAll['pr_pdf'] && $arrGetAll['pr_link_type']=="P") {	
		list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/pressrelease/".$arrGetAll['pr_pdf']); ?>
		<a href="<?php echo SITE_ROOT?>uploaded_files/pressrelease/<?php echo $arrGetAll['pr_pdf']?>"><?php echo $arrGetAll['pr_pdf']?></a>
<?php	 } ?><br /><div class="errortext" id="msgSize"></div></td>
	</tr>
	<tr id="editorRow" style="display:<?php echo $arrGetAll['pr_link_type'] == "D" ? "" : "none" ?>">
	  
	 
	  <td width="61%" colspan="4" align="center">Description
	  <?php
		$obj_fck1->Value	= str_replace('<x>','',stripslashes($arrGetAll['pr_description']));
		$obj_fck1->Width	= "100%";  
		$obj_fck1->Height	= 350;  
		$obj_fck1->Create();
?>  
	  <br /><div class="errortext" id="msgSize"></div></td>
	</tr>
	<!--<tr>
	<td width="39%" align="right">Image<font color="#FF0000"> *</font></td>
	
	<td align="left" ><input name="pr_image" type="file" id="pr_image" class="textbox"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		<?php 		if($arrGetAll['pr_image']){
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/pressrelease/".$arrGetAll['pr_image']);

?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/pressrelease/<?php echo $arrGetAll['pr_image']?>','<?php echo $arrGetAll['image_title']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>
				
				</a>
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
		</td>
	</tr>-->
	
	
	<td colspan="4" align="center" valign="top"><font class="normaltext">
	
	</font></td>
	</tr>
	<tr>
	<td colspan="4" align="center">		</td>
	</tr>
	<tr>
	<td COLSPAN="5" ALIGN="CENTER">
	<input type="image"  src="../images/save2.jpg" name="Submit"   />&nbsp;&nbsp;
      <a href="javascript:void(0)" onclick="document.pagepressRelease.reset();document.pagepressRelease.release_title.focus();"><img src="../images/reset2.jpg" border="0"></a>			</td>
	</tr></form>
	</table>
	<br />
	
<?php
	include("../include/footer.php");
?>
<script>
function trim(sString){ 
while (sString.substring(0,1) == ' '){
sString = sString.substring(1, sString.length);}
while (sString.substring(sString.length-1, sString.length) == ' '){
sString = sString.substring(0,sString.length-1);}
return sString;}
function set_frmAction(){
	frm=document.pagepressRelease;
	 var oFCKeditor			=	FCKeditorAPI.GetInstance('pr_description');
	 frm.pr_description.value 	= 	oFCKeditor.GetXHTML();
	if(frm.release_title.value==""){
		alert("Please enter the Title");
		frm.release_title.focus();
		return false;
	}
	/*if(frm.hospitalId.value==""){
		alert("Please select a Hospital");
		frm.hospitalId.focus();
		return false;
	}*/
	 var d=0;       
	 var radios = frm.pr_link_type;
	 
   for (var i=0; i <radios.length; i++) {
   if (radios[i].checked) {
    d=1;
     }
    }
   if(d==0){
    alert("Please Select a press release type!");       
    return false;
   }
   if(frm.pr_link_type[0].checked==true)
   {
     
     if(frm.pr_description.value=="")
		{
			alert("Please Enter Description.");
			frm.pr_description.focus();
			return false;
		}
	}
	 if(frm.pr_link_type[1].checked==true)
   {
   <?phpif($arrGetAll['pr_image']==""){?>  
     if(frm.pr_image.value== "")
    {
      alert("Please Upload Image");
      frm.pr_image.focus();
     return false;
     }
 <?php}?>
}
 if(frm.pr_link_type[2].checked==true)
   {
     
     if(frm.pr_url.value=="")
		{
			alert("Please Enter url.");
			frm.pr_url.focus();
			return false;
		}
	}
if(frm.pr_link_type[3].checked==true)
   {
     if(frm.pr_pdf1.value== "")
    {
      alert("Please Upload File");
      frm.pr_pdf1.focus();
     return false;
     } 
}
   
	if(frm.release_date.value==""){
		alert("Please enter the Date");
		frm.release_date.focus();
		return false;
	}
	return true;
}
function Openshowphoto(id){

	window.open('showPhoto.php?type=pressrelease&id='+id,'','width=150,height=150,scrollbars=1,statusbar=no');
}
function deletePhoto(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_pressrelease.php?did="+val+"&uid="+val;
		} else return void(0);
	}
	
	document.pagepressRelease.release_title.focus();
	
	function showImageRow()
	{
		document.getElementById("pdfRiow").style.display = 'none';
		document.getElementById("imageRiow").style.display = 'none';
		document.getElementById("imageRiow1").style.display = '';
		document.getElementById("editorRow").style.display='none';
	}		
function showLinkRow()
	{
		document.getElementById("pdfRiow").style.display = 'none';
		document.getElementById("imageRiow").style.display = '';
		document.getElementById("imageRiow1").style.display = 'none';
		document.getElementById("editorRow").style.display='none';
	}		
	function showPdfRow()
	{
		//
		document.getElementById("imageRiow").style.display = 'none';
		document.getElementById("pdfRiow").style.display = '';
		document.getElementById("imageRiow1").style.display = 'none';
		document.getElementById("editorRow").style.display='none';
	}		
	function showEditorRow()
	{
		//
		document.getElementById("imageRiow").style.display = 'none';
		document.getElementById("pdfRiow").style.display = 'none';
		document.getElementById("editorRow").style.display='';
		document.getElementById("imageRiow1").style.display = 'none';
		
	}
	
	function deletePhoto(val)
	{
		r=confirm('Are you sure to delete?');
		if(r==true) 
		{
			location.href="add_pressrelease.php?pdid="+val;
		} else return void(0);
		
		
	}		
</script>
