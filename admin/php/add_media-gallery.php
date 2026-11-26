<?php
ob_start();
session_start();
require_once("../include/header.php");
require_once("../../class/files.php");

$objMediaGallery	= 	new tblOp("media_gallery");

$objHospital 	= new hospitals("hospitalMaster");
$media_gallery 		= isset($_GET['uid']) ? $_GET['uid'] : "";
$arrImgType		= array(".jpg", ".gif", ".png",".JPG", ".GIF", ".PNG",".swf",".flv");	
$strPath		= "uploaded_files/banners/";

if($_POST){
	$_FILES['banner_image']= $_FILES['banner_image'];
	if($media_gallery =="")
	  {
	    $objError	= 	$objMediaGallery->insert($_POST);		
		$media_galleryID		=	$objMediaGallery->insertId();			
		if($_FILES['banner_image']['size']>0){			
		$objError = $objMediaGallery->uploadWithSave("banner_image",$_FILES['banner_image'],$strPath,"banner_".$media_galleryID,"media_gallery_id='$media_galleryID'",$arrImgType);				
		}
	    
		$msg 	= 	"Added Successfully.";header("location:list_media-gallery.php");
	 }
	else
	  {	
		$objError	= $objMediaGallery->update($_POST,"media_gallery_id='$media_gallery'");		
		if($_FILES['banner_image']['size']>0){			
		$objError = $objMediaGallery->uploadWithSave("banner_image",$_FILES['banner_image'],$strPath,"banner_".$media_gallery,"media_gallery_id='$media_gallery'",$arrImgType);				
		}
	  }
	
	header("location:list_media-gallery.php");
}
if($media_gallery){
		$arrGetAll		= $objMediaGallery->getRow("media_gallery_id ='$media_gallery'");
	}$pdid = $_GET['pdid'];
	    if($pdid <> ""){	        
		$arrGetRow =	$objMediaGallery->getSingleField("banner_image","media_gallery_id ='$pdid'");		 
		$path = DIR_ROOT."uploaded_files/banners/".$arrGetRow['banner_image'];		 
		$objError	=	$objMediaGallery->updateField(array('banner_image' => ''),"media_gallery_id ='$pdid'");		 
		if($objError){ 		 	
		unlink($path);		 	
		header("Location:add_mediagallery.php?uid=$pdid&msg=Photo Deleted Successfully");		 
		}		 
		else		 
		{		 	
	header("Location:add_mediagallery.php?uid=$pdid&msg=Error! Could not be deleted");		 
	}	
	}
pageTitle("BANNER MANAGEMENT");
pageLinks($linkId,$msg,2);
?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>
	 <script language="javascript" type="text/javascript" src="../scripts/popcalendar.js"></script>
	<link href="../scripts/popcalendar.css" rel="stylesheet" type="text/css">
	
	<table width="95%" border="0" align="center" cellpadding="5" cellspacing="0" class="form_bg_content" >
	<form name="pageNews" action="" method="post"  enctype="multipart/form-data" onSubmit="return set_frmAction();">
	<tr>
	<td width="39%" align="right"> Title<font color="#FF0000"> *</font> </td>
	<td width="61%" colspan="3" align="left"><font class="normaltext">
	<input name="media_title" type="text" id="media_title" class="textbox" style="width:200px;" 
	value="<?php echo str_replace('<x>','',$arrGetAll['media_title'])?>">
	</font></td>
	</tr>

	<tr>
	<td width="39%" align="right">Image<font color="#FF0000"></font> </td>
	  <td>	  
	  <input type="file" class="textbox" name="banner_image" style="width:250px;" value="">&nbsp;&nbsp;
	  <?php	 if($arrGetAll['banner_image']) {			list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/banners/".$arrGetAll['banner_image']); ?>		
	  <a href="#" onMouseOver="showtrail('<?php echo SITE_ROOT?>uploaded_files/banners/<?php echo $arrGetAll['banner_image']?>','<?php echo $arrGetAll['banner_name']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onMouseOut="hidetrail();">
	  <img src="../images/view.png" width="16" height="16" border="0"></a>&nbsp;&nbsp;		
	  <a href="javascript:void(0)"><img src="../images/cross.gif" width="16" height="16" border="0" onclick="deletePhoto(<?php echo $arrGetAll['media_gallery_id']; ?>)"></a><?php	 } ?>&nbsp;
	  <b style="color:#3D701E" id='boldStuff'><?php echo ($arrGetAll['banner_type'] == '2') ? '(1583*629)px' : ' (1583*629)px'?></b><br /><div class="errortext" id="msgSize"></div>			</td>
	</tr>
 	<tr>
	  <td colspan="4" align="center"></td>
	</tr>
	
   <tr>
	 <td COLSPAN="5" ALIGN="CENTER">
	  <input type="image"  src="../images/save2.jpg" name="Submit"   />&nbsp;&nbsp;
      <a href="javascript:void(0)" onclick="javascript:window.location='add_news.php'">
	   <img src="../images/reset2.jpg" border="0">
	  </a>
	</td>
   </tr>
   </form>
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
			location.href="add_mediagallery.php?pdid="+val;
		} else return void(0);
		
		
	}		
</script>
