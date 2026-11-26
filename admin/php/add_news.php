<?php
ob_start();
session_start();
require_once("../include/header.php");
require_once("../../class/files.php");

$objNews	= 	new tblOp("news");

$objHospital 	= new hospitals("hospitalMaster");
$obj_fck1           = new FCKeditor('news_content');	
$news_id 		= isset($_GET['uid']) ? $_GET['uid'] : "";

$arrImgType		= 	array(".pdf",".doc",".txt");
$arrNewsImgType = array(".jpg",".gif",".png");
$strPath		=	"uploaded_files/news/";
$strImgPath = 	"uploaded_files/news/";
$strImgPaththumb = 	"uploaded_files/news/thumb/";
	$hospitalId=$_SESSION['hospitalId']; 

if($_POST){
	 $_POST['news_date']=implode("-",array_reverse(explode("-", $_POST['news_date'])));
	//$_POST['news_date']=date("Y-m-d H:i:s");
	if($news_id =="")
	{
	 
	  $_POST['hospitalId'] = $_POST['edit_hospitalId'];
		$objError	= 	$objNews->insert($_POST);
	
		$newId		=	$objNews->insertId();
		$objError	= 	$objNews->update(array("priority" => $newId),"news_id ='$newId'");
		
			$msg 	= 	"Added Successfully.";
		
	}
	else{	
		echo $_POST['hospitalId'] = $_POST['edit_hospitalId'];
		$objError	= $objNews->update($_POST,"news_id='$news_id'");
		$newId=$news_id;
		
	}
	
	
	//$objError	=	$objNews->uploadWithSave("thumb_image", $_FILES['thumb_image'],$strPath, "thumb_".$newId,"news_id='$newId'", $arrImgType);
	
	
		
	$objError	=	$objNews->uploadWithSave("news_pdf", $_FILES['news_pdf'],$strPath, "pdf_".$newId,"news_id='$newId'", $arrImgType);
	$objError	=	$objNews->uploadWithSave("news_image", $_FILES['news_image'],$strImgPath, "img_".$newId,"news_id='$newId'", $arrNewsImgType);
	
	$objError	=	$objNews->uploadWithSave("news_thumb_image", $_FILES['news_thumb_image'],$strImgPaththumb, "thumb_".$newId,"news_id='$newId'", $arrNewsImgType);
	
	
	header("location:list_news.php");
}
if($news_id){
		$arrGetAll		= $objNews->getRow("news_id ='$news_id'");
		//pre($arrGetAll);
		$hospitalId=$arrGetAll['hospitalId'];
	}
	
	
	if($pdid <> ""){
	     $arrGetRow =	$objNews->getSingleField("thumb_image","news_id ='$pdid'");
		 $path = DIR_ROOT."uploaded_files/news/".$arrGetRow['thumb_image'];
		 $objError	=	$objNews->updateField(array('thumb_image' => ''),"news_id ='$pdid'");
		 if($objError){ 
		 	unlink($path);
		 	header("Location:add_news.php?uid=$pdid&msg=d");
		 	exit;
		 }
		
	} 
	
	
	 if($did <> ""){
		 $name     = $arrGetAll['pr_image'];
		 $path     = "../../uploaded_files/news/".$name;
		 $objError = $objNews->updateField(array('pr_image' => ''),"news_id ='$did'");
		 header("location:add_news.php?uid=$did");
	}
	
	
	if($_SESSION['role_id']==1){
	     	        $ddHospital=$objHospital->getOptions("hospitalId","hospitalName",$hospitalId,"status='1'","priority,hospitalName ASC");
	        
	     
	}
	else{
	
	      
	        $ddHospital=$objHospital->assignedHospitals("hospitalId","hospitalName",$hospitalId,"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
	       
	}

pageTitle("NEWS MANAGEMENT");
	
 pageLinks($linkId,$msg,2);

?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>
	 <script language="javascript" type="text/javascript" src="../scripts/popcalendar.js"></script>
	<link href="../scripts/popcalendar.css" rel="stylesheet" type="text/css">
	
	<table width="95%" border="0" align="center" cellpadding="5" cellspacing="0" class="form_bg_content" >
	<form name="pageNews" action="" method="post"  enctype="multipart/form-data" onSubmit="return set_frmAction();">
	
	<!--<tr>
	<td width="39%" align="right">Hospital<font color="#FF0000"> *</font> </td>
	<td width="61%" colspan="3" align="left"><font class="normaltext">
		<div style="padding:0px;width:130px;overflow:hidden;">
    <select name="edit_hospitalId" id="hospitalId" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
          <option value="">Select</option>
          <?php echo $ddHospital?>
      </select>
      	</div>
	</font></td>
	</tr>-->
	<tr>
	<td width="39%" align="right">News Title<font color="#FF0000"> *</font> </td>
	<td width="61%" colspan="3" align="left"><font class="normaltext">
	<input name="news_title" type="text" id="news_title" class="textbox" style="width:200px;" 
	value="<?php echo str_replace('<x>','',$arrGetAll['news_title'])?>">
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
	
	
	<tr>
	<td width="39%" align="right">Short Description<font color="#FF0000"> *</font> </td>
	<td width="61%" colspan="3" align="left"><font class="normaltext">
	<textarea name="short_description" class="textbox" style="width:300px;height:80px"><?php echo $arrGetAll['short_description']?></textarea>
	</font></td>
	</tr>
	
			<tr>
			<td  height="25" align="right">News Date<font color="#FF0000">*</font></td>
			<td><input name="news_date" type="text" id="news_date" size="30" class="textbox" value="<?php echo ($arrGetAll['news_date']) ? date("d-m-Y",strtotime($arrGetAll['news_date'])):date("d-m-Y");?>" readonly/>
			<a href="javascript:;" name="AnchorTo" id="AnchorTo" onclick="popUpCalendar(pageNews.image1, document.getElementById('news_date'), 'dd-mm-yyyy')"><img src="../images/calendar.png" alt="Date Selector" name="image1" hspace="3" border="0" align="absmiddle" id="image1" onmouseover="window.status='Pop up a calendar to select a date';return true" onmouseout="window.status='';return true;"></a><a class="links" href="javascript:ClearTextField(document.getElementById('news_date'));">Clear</a></td>
			</tr>
	
	
	
	<!--tr>
	   <td width="39%" align="right">Upload Thumb Image</td>
	 
	  <td width="61%" colspan="3">
	  <input type="file" class="textbox" name="news_thumb_image" style="width:250px;" value="">&nbsp;&nbsp;
<?php	 if($arrGetAll['news_thumb_image'] <>'') {	
		list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/news/thumb/".$arrGetAll['news_thumb_image']); ?>
		<a href="<?php echo SITE_ROOT?>uploaded_files/news/thumb/<?php echo $arrGetAll['news_thumb_image']?>"><?php echo $arrGetAll['news_thumb_image']?></a>
<?php	 } ?><br /><div class="errortext" id="msgSize"></div>
<b>(82px * 82px)</b>
</td>
	</tr-->
	<tr>
	<td width="39%" align="right">Short Url </td>
	<td width="61%" colspan="3" align="left"><font class="normaltext">
	<input name="short_url" type="text" id="short_url" class="textbox" style="width:200px;" 
	value="<?php echo str_replace('<x>','',$arrGetAll['short_url'])?>">
	</font></td>
	</tr>
	
	
	 <!--tr>
	   <td width="39%" align="right">Upload Large Image</td>
	 
	  <td width="61%" colspan="3">
	  <input type="file" class="textbox" name="news_image" style="width:250px;" value="">&nbsp;&nbsp;
<?php	 if($arrGetAll['news_image'] <>'') {	
		list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/news/".$arrGetAll['news_image']); ?>
		<a href="<?php echo SITE_ROOT?>uploaded_files/news/<?php echo $arrGetAll['news_image']?>"><?php echo $arrGetAll['news_image']?></a>
<?php	 } ?><br /><div class="errortext" id="msgSize"></div>
<b>(720px * 266px)</b>
</td>
	</tr-->
	 
	<tr>
	<td width="39%" align="right">News Type<font color="#FF0000"> *</font></td>
		<td width="61%" colspan="3" align="left"><font class="normaltext">
	 <input name="pr_link_type" type="radio"  value="D" onclick="showEditorRow();"  <?php echo $arrGetAll['pr_link_type'] == "D" ? "checked" : "" ?>/>
			Description	
		<input name="pr_link_type" type="radio" value="L" onclick="showLinkRow();"  <?php echo $arrGetAll['pr_link_type'] == "L" ? "checked" : "" ?>/>
			Link
		<input name="pr_link_type" type="radio" value="P" onclick="showPdfRow();"  <?php echo $arrGetAll['pr_link_type'] == "P" ? "checked" : "" ?>/>
	  Pdf
		
		
		</td>
	</tr>
 	 <tr id="imageRiow" style="display:<?php echo $arrGetAll['pr_link_type'] == "L" ? "" : "none" ?>">
	 
	  <td width="39%" align="right">Link</td>
	  <td width="61%" colspan="3">
	  <input type="text" style="width:200px;" class="textbox" name="news_url" value="<?php echo ($arrGetAll['news_url'])?>" />	  </td>
	</tr>
	<tr id="pdfRiow" style="display:<?php echo $arrGetAll['pr_link_type'] == "P" ? "" : "none" ?>">
	  <td width="39%" align="right">Pdf file</td>
	 
	  <td width="61%" colspan="3">
	  <input type="file" class="textbox" name="news_pdf" style="width:250px;" value="">&nbsp;&nbsp;
<?php	 if($arrGetAll['news_pdf'] && $arrGetAll['pr_link_type']=="P") {	
		list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/news/".$arrGetAll['news_pdf']); ?>
		<a href="<?php echo SITE_ROOT?>uploaded_files/news/<?php echo $arrGetAll['news_pdf']?>"><?php echo $arrGetAll['news_pdf']?></a>
<?php	 } ?><br /><div class="errortext" id="msgSize"></div></td>
	</tr>
	<tr id="editorRow" style="display:<?php echo $arrGetAll['pr_link_type'] == "D" ? "" : "none" ?>">
	  
	 
	  <td width="61%" colspan="4" align="center">Description
	  <?php
		$obj_fck1->Value	= str_replace('<x>','',stripslashes($arrGetAll['news_content']));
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
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/pressNews/".$arrGetAll['pr_image']);

?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/pressNews/<?php echo $arrGetAll['pr_image']?>','<?php echo $arrGetAll['image_title']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>
				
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
      <a href="javascript:void(0)" onclick="javascript:window.location='add_news.php'"><img src="../images/reset2.jpg" border="0"></a>			</td>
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

	frm=document.pageNews;
	 var oFCKeditor			=	FCKeditorAPI.GetInstance('short_description');
	 frm.short_description.value 	= 	oFCKeditor.GetXHTML();
  var arrFileExtImage= new Array();
var arrFileExt=new Array();
arrFileExt=["gif", "jpg", "png", "GIF", "JPG","PNG"];
arrFileExtImage=["pdf","txt","doc"];
fileFlag=0;
fileFlagImg=0;

	if(frm.news_title.value==""){
		alert("Please enter the Title");
		frm.news_title.focus();
		return false;
	}
	if(frm.news_date.value==""){
		alert("Please enter the Date");
		frm.news_date.focus();
		return false;
	}
	if(document.frm.news_image.disabled==false)
	{	
		if(document.frm.news_image.value=="")
		{
			alert("Plaease Upload Image");
			document.frm.news_image.focus();
			return false;
		}
		else
		{
			var fileExt  = document.frm.news_image.value.split('.');			
			for(i=0;i<arrFileExt.length;i++)
			{
				if(fileExt[fileExt.length-1]==arrFileExt[i])
				{
					fileFlag=1;
					break;
				}
			}
			if(fileFlag==0)
			{
				alert('Please Upload File With Extensions - [ '+arrFileExt+' ]');
				document.frm.news_image.focus();
				return false;
			}
		}
	}
	if(frm.hospitalId.value==""){
		alert("Please select a Hospital");
		frm.hospitalId.focus();
		return false;
	}
	 var d=0;       
	 var radios = frm.pr_link_type;
	 
   for (var i=0; i <radios.length; i++) {
   if (radios[i].checked) {
    d=1;
     }
    }
   if(d==0){
    alert("Please Select a  News type!");       
    return false;
   }
   if(frm.pr_link_type[0].checked==true)
   {
     
     if(frm.short_description.value=="")
		{
			alert("Please Enter Description.");
			frm.short_description.focus();
			return false;
		}
	}
	 
 if(frm.pr_link_type[1].checked==true)
   {
     
     if(frm.news_url.value=="")
		{
			alert("Please Enter url.");
			frm.news_url.focus();
			return false;
		}
}
if(frm.pr_link_type[2].checked==true)
 {  
	if(frm.news_pdf.disabled!=true)
	{
		if(frm.news_pdf.value==""){
			alert("Please Upload File.");
			frm.news_pdf.focus();
			return false;
		}
		
		else{
	  		fileExtImg=frm.news_pdf.value.split('.');
		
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
					alert('Please Upload  Icon With Extensions .pdf, .txt, .doc');
					return false;
				}
	  }
	}
}	
   
	
	return true;
}
function Openshowphoto(id){

	window.open('showPhoto.php?type=pressNews&id='+id,'','width=150,height=150,scrollbars=1,statusbar=no');
}
function deletePhoto(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_news.php?did="+val+"&uid="+val;
		} else return void(0);
	}
	
	document.pageNews.news_title.focus();
	
	
function showLinkRow()
	{
		document.getElementById("pdfRiow").style.display = 'none';
		document.getElementById("imageRiow").style.display = '';
		
		document.getElementById("editorRow").style.display='none';
	}		
	function showPdfRow()
	{
		//
		document.getElementById("imageRiow").style.display = 'none';
		document.getElementById("pdfRiow").style.display = '';
	
		document.getElementById("editorRow").style.display='none';
	}		
	function showEditorRow()
	{
		//
		document.getElementById("imageRiow").style.display = 'none';
		document.getElementById("pdfRiow").style.display = 'none';
		document.getElementById("editorRow").style.display='';
		
		
	}
	
	function deletePhoto(val)
	{
		r=confirm('Are you sure to delete?');
		if(r==true) 
		{
			location.href="add_news.php?pdid="+val;
		} else return void(0);
		
		
	}		
</script>
