<?php
require_once("../include/header.php");
require_once("../../class/files.php");
$arrImgType		= array(".jpg", ".gif", ".png",".pdf",".JPG", ".GIF", ".PNG",".swf",".flv",".PDF");
$strPath		= "uploaded_files/articles/";
$strPath_img		= "uploaded_files/thumbimg/";
$objContent 	=	new FCKeditor('details');

$objarticle	=new tblOp("articles");
$article_id 		= isset($_GET['article_id']) ? $_GET['article_id'] : "";
$objHospital 	= new hospitals("hospitalMaster");
$hospitalId=$_SESSION['hospitalId']; 

$uid = $_REQUEST['uid'];

if($_POST){
//pre($_POST);
	$_POST['hospital_id']=$_REQUEST['edit_hospitalId'];
	if($uid == ""){
		$_POST['details']=addslashes($_POST['details']);
		$date = date('Y-m-d',strtotime($_POST['posted_date']));
		$_POST['posted_date_time']=$date;
		$_POST['userId']=$_SESSION['userid'];
		$_POST['type']='2';
		$_POST['view_status']='1';
		if($_POST['article_link_type']=="P"){
			$_POST['details']="";
		}
		$objError	= $objarticle->insert($_POST);
		$newId		=	$objarticle->insertId();
		if(!is_a($objError, "PEAR_Error")){
			$msg 	= 	"Added Successfully.";
		}
	}
	if($uid){	
		$objError	= $objarticle->update($_POST,"article_id='$uid'");
		$newId=$uid;
	}
	$objError	=	$objarticle->uploadWithSave("art_pdf", $_FILES['art_pdf'],$strPath, "pdf_".$newId,"article_id='$newId'", $arrImgType);
	$objError	=	$objarticle->uploadWithSave("art_thumb", $_FILES['art_thumb'],$strPath_img, "img_".$newId,"article_id='$newId'", $arrImgType);
		
}
if($_REQUEST['pdid'] <> ""){
		 $pdid=$_REQUEST['pdid'];
		 $arrGetRow		= $objarticle->getRow("success_story_id ='$pdid'");       
						 
		  if(file_exists(DIR_ROOT."uploaded_files/successStory/".$arrGetRow['image'])){
				                unlink(DIR_ROOT."uploaded_files/successStory/". $arrGetRow['image']);
		  } 
		 
		 $objError = $obj_success_story->updateField(array('image' => ''),"article_id ='$pdid'");
		 if($objError){ 
		 	header("Location:add_successStory.php?uid=$pdid&msg=Photo deleted successfully");
		 }
		 
	}

if($uid){
	$arrGetAll		= $objarticle->getRow("article_id ='$uid'");
	//$hospitalId=$arrGetAll['hospital_id'];
	
}

	if($_SESSION['role_id']==1){
	      
	  
	        $ddHospital=$objHospital->getOptions("hospitalId","hospitalName",$hospitalId,"status='1'","priority,hospitalName ASC");
	        
	     
	}
	else{
	
	      
	        $ddHospital=$objHospital->assignedHospitals("hospitalId","hospitalName",$hospitalId,"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
	       
	}

	pageTitle("ARTICLE MANAGEMENT");
	pageLinks($linkId);

?>
<link rel="stylesheet" href="http://code.jquery.com/ui/1.10.3/themes/smoothness/jquery-ui.css" />
    <script src="http://code.jquery.com/jquery-1.9.1.js"></script>
    <script src="http://code.jquery.com/ui/1.10.3/jquery-ui.js"></script>
    <script>
		$(document).ready(
			function () {
			$( "#datepicker" ).datepicker({
				changeMonth: true,//this option for allowing user to select month
				changeYear: true //this option for allowing user to select from year range
			});
		}
	);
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
      <td width="29%" align="right">Article Type<font color="#FF0000"> *</font> </td>
      <td width="71%" colspan="3" align="left"><font class="normaltext">
        <!--<input name="title" type="text" id="title" class="textbox" style="width:300px;" value="<?php echo $arrGetAll['title']?>">
        <select name="article_type" id="article_type" class="textbox" style="width:300px;">
            <option value="">Please Select Speciality</option>
            <?php $sql = @mysqli_query("SELECT * FROM specialityMaster WHERE status='1' ORDER BY priority ");
            while($splArray = mysqli_fetch_array($sql)){
            ?>
            <option value="<?php echo $splArray['specialityId']; ?>" <?php if($splArray['specialityId']==$arrGetAll['article_type']) {echo "SELECTED";}?>><?php echo $splArray['speciality']; ?></option>
            <?php } ?>
            <option value="-55">Other</option>
        </select>
        
        </font></td>
    </tr-->
    
    
    
    <tr>
      <td width="29%" align="right">Title<font color="#FF0000"> *</font> </td>
      <td width="71%" colspan="3" align="left"><font class="normaltext">
        <input name="title" type="text" id="title" class="textbox" style="width:300px;" value="<?php echo $arrGetAll['title']?>">
        </font></td>
    </tr>
	
	 <tr>
      <td width="29%" align="right">Short Url </td>
      <td width="71%" colspan="3" align="left"><font class="normaltext">
        <input name="short_url" type="text" id="short_url" class="textbox" style="width:300px;" value="<?php echo $arrGetAll['short_url']?>">
        </font></td>
    </tr>
	
	<tr>
      <td width="29%" align="right">Posted Date<font color="#FF0000"> *</font> </td>
      <td width="71%" colspan="3" align="left"><font class="normaltext">
        <input name="posted_date" type="text" id="datepicker" class="textbox" style="width:300px;" value="<?php echo $arrGetAll['posted_date_time']?>">
        </font></td>
    </tr>
    <tr>
      <td align="right" valign="top">Short Description </td>
      <td colspan="3" align="left"><textarea name="short_description" id="short_description" class="textbox" style="width:300px;height:80px"><?php echo $arrGetAll['short_description']?>
</textarea></td>
    </tr>
	 <!--tr>
      <td width="29%" align="right">Thumbnail image<font color="#FF0000"> *</font> </td>
      <td width="71%" colspan="3" align="left"><font class="normaltext">
         <input type="file" class="textbox" name="art_thumb" style="width:250px;" value="">
		 
		 <?php
			if($arrGetAll['art_thumb']){	
			?>
			<img src="http://www.saiwebtel.net/client-demo/uploaded_files/thumbimg/<?php echo $arrGetAll['art_thumb'];?>" width="100" height="100"/>	
			<?php
			}				
		?>
        </font>(width:114px and height:84px)</td>
    </tr-->
	
	<tr>
	<td width="39%" align="right">Type<font color="#FF0000"> *</font></td>
		<td width="61%" colspan="3" align="left"><font class="normaltext">
	 <input name="article_link_type" type="radio"  value="D" onclick="showEditorRow();"  <?php echo $arrGetAll['article_link_type'] == "D" ? "checked" : "" ?>/>
			Description	
			
	 <input name="article_link_type" type="radio" value="P" onclick="showPdfRow();"  <?php echo $arrGetAll['article_link_type'] == "P" ? "checked" : "" ?>/>
	  Pdf
		
		
		</td>
	</tr>
	
	
	
	
	<tr id="pdfRiow" style="display:<?php echo $arrGetAll['article_link_type'] == "P" ? "" : "none" ?>">
	
	
	  <td width="39%" align="right">Pdf file</td>
	 
	  <td width="61%" colspan="3">
	  <input type="file" class="textbox" name="art_pdf" style="width:250px;" value="">&nbsp;&nbsp;
	<?php	 if($arrGetAll['art_pdf'] && $arrGetAll['article_link_type']=="P") {	
		list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/articles/".$arrGetAll['art_pdf']); ?>
		<a href="<?php echo SITE_ROOT?>uploaded_files/articles/<?php echo $arrGetAll['art_pdf']?>"><?php echo $arrGetAll['art_pdf']?></a>
<?php	 } ?><br /><div class="errortext" id="msgSize"></div></td>
	</tr>
	
	
  
	
	
	
	<tr id="editorRow" style="display:<?php echo $arrGetAll['article_link_type'] == "D" ? "" : "none" ?>">
	  
	 
	  <td width="61%" colspan="4" align="center">Description
	  <?php
		$objContent->Value	= str_replace('<x>','',stripslashes($arrGetAll['details']));
		$objContent->Width	= "100%";  
		$objContent->Height	= 350;  
		$objContent->Create();
?>  
	  <br /><div class="errortext" id="msgSize"></div></td>
	</tr>
	
	
	
	
	
    <tr>
      <td COLSPAN="5" ALIGN="CENTER"><input type="image"  src="../images/save2.jpg" name="Submit"   />
        &nbsp;&nbsp; <a href="javascript:void(0)" onclick="document.pageContentManager.reset()"><img src="../images/reset2.jpg" border="0"></a> </td>
    </tr>
  </form>
</table>
<br />
<?php
	include("../include/footer.php");
?>
<script>
function set_frmAction(){
    //alert("TEST");
	/*frm=document.pageContentManager;
	var oFCKeditor=FCKeditorAPI.GetInstance('details');
	frm.case_story.value = oFCKeditor.GetXHTML();
	if(frm.case_title.value==""){
		alert("Please enter the Title");
		frm.case_title.focus();
		return false;
	}
	
	if(frm.atricle_type.value==""){
		alert("Please select a article type");
		frm.atricle_type.focus();
		return false;
	}
        
        if(frm.title.value==""){
		alert("Please enter title ");
		frm.title.focus();
		return false;
	}
	
	if(frm.case_story.value==""){
		alert("Please enter  description");
		oFCKeditor.Focus();
		return false;
	}*/
        
        
        if(document.getElementById('article_type').value==''){
         alert("Please Select Article Type");
         document.getElementById('article_type').focus();
         return false;
        }
	
        
        if(document.getElementById('title').value==''){
         alert("Please Enter Title");
         document.getElementById('title').focus();
         return false;
        }
        
        
        if(document.getElementById('short_description').value==''){
         alert("Please Enter Short Description");
         document.getElementById('short_description').focus();
         return false;
        }
        
}

/*document.pageContentManager.case_title.focus();

function deletePhoto(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_successStory.php?pdid="+val;
		} else return void(0);
	}
*/
</script>


<script>
function showPdfRow()
	{
		document.getElementById("pdfRiow").style.display = '';
		document.getElementById("editorRow").style.display='none';
	}
</script>

<script>
function showEditorRow()
	{
		
		document.getElementById("pdfRiow").style.display = 'none';
		document.getElementById("editorRow").style.display='';
		
		
	}
</script>	