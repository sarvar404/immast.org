<?php
ob_start();
include("../include/header.php");
include("../../class/links.php");
include("../../class/quick_access.php");

require_once("../../class/files.php");
$objsectionMaster 			= new tblOp('sectionMaster');
$objhomeContent 			= new tblOp('home_sections');
$objLinks			= new tblOp('links');

$objFiles			= new files();



if($_POST){
		
		$strImgPath		= "uploaded_files/home/";
		$arrImgType		= array(".jpg", ".gif", ".png",".JPG", ".GIF", ".PNG");
		
		$newlinkImage	= $_FILES['image']['name'];
		
		if($_REQUEST['section_id']!=13){
                 $dataSection=$objsectionMaster->getRow("sectionId='{$_REQUEST['section_id']}'","","userSideUrl");
                 $url=$dataSection['userSideUrl']."=".$_REQUEST['page_id'];
                }
                else{
                      $dataSection= $objLinks->getRow("link_id='{$_REQUEST['page_id']}'","","link_url"); 
                      $url=$dataSection['link_url']."?lid=".$_REQUEST['page_id'];
                }
		
		$_POST['link']=$url;
		
		if($uid==""){
			
			$objhomeContent->insert($_POST);
			$newId=$objhomeContent->insertId();
		}
		else{
			$objhomeContent->update($_POST,"home_id=".$uid);	
			$newId = $uid;	
		}
		
		if($uid){
				$imageExists = $objhomeContent->getSingleField("link_image",'link_id='.$uid);	   	
		}

		
		

		
		
		
		
		if($newlinkImage <> ""){
			
			if($_FILES['image']['size'] > '0' && $_FILES['image']['name'] <> ""){
					$objhomeContent->uploadWithSave("image",$_FILES['image'],$strImgPath,"image_".$newId,"home_id='$newId'",$arrImgType);		
			}			
			
		}

		if($_REQUEST['uid'])
		{
			header("location:list_homeLinks.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=u");
		}
		else if(!$objError){
			header("location:list_homeLinks.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=a");
		
		}
		

}
	if($pdid <> ""){
	     $arrGetRow =	$objhomeContent->getSingleField("image","home_id ='$pdid'");
		 $path = DIR_ROOT."uploaded_files/home/".$arrGetRow['image'];
		 $objError	=	$objhomeContent->updateField(array('image' => ''),"home_id ='$pdid'");
		 if($objError){ 
		 	unlink($path);
		 	header("Location:add_homeLinks.php?uid=$pdid&msg=d");
		 	exit;
		 }
		
	} 


$arrGetCurLinks	= $objhomeContent->getRow("home_id = '$uid'");


pageTitle(($uid?"Edit":"Add")." Home Links");
	pageLinks($linkId,$msg);	
	


?>

<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<!--<script language="javascript" type="text/javascript" src="../scripts/jquery.js"></script> -->

<link href="../../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	
<center>
<table width="95%" border="0" cellspacing="0" cellpadding="0">
<tr><form name="frmLink" method="post" action="" enctype="multipart/form-data" onSubmit="return checkLink();">
<td valign="top" class="normaltext">
		<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0">
		<tr><td colspan="2" valign="top" align="center" height="430">
				<table width="100%" border="0" cellpadding="0" cellspacing="0">
				
				<tr><td valign="top" class="normaltext" align="center">
						<table width="100%" border="0" cellpadding="0" cellspacing="0">
						<tr><td width="100%" align="center" valign="middle" height="22"> 
								<table width="100%" border="0" cellpadding="2" cellspacing="2" class="form_bg_content">
								<tr><td colspan="2">&nbsp;</td></tr>
						
								<tr>
								<td class="titletext" align="right"><span class="errortext">* </span>Title</td>
								<td align="left"><input type="text" name="title" class="textbox"style="width:251px" value="<?php echo $arrGetCurLinks['title']?>" title="Enter the text to which link has to be given"></td>
								</tr>
									<tr>
								<td class="titletext" align="right"><span class="errortext">* </span>Button Text</td>
								<td align="left"><input type="text" name="linktext" class="textbox"style="width:251px" value="<?php echo $arrGetCurLinks['linktext']?>" title="Enter the text "></td>
								</tr>
								<tr>
								

								
										<td style="width:35%" class="titletext" align="right" valign="top">Short Description<span class="errortext">* </span></td>
										<td align="left"><textarea name="description"  class="textbox"  style="width:251px; height:40px"><?php echo $arrGetCurLinks['description']?></textarea></td>
										</tr>
								
										<tr>
										<td class="titletext" align="right">Photo</td>
										<td align="left"><input type="file" name="image"  class="textbox"style="width:251px" >
								
										<?php 		if($arrGetCurLinks['image']){
										?>
										
										<script>
										var flag2=0;
										</script>
										
										<?php
										
						list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/home/".$arrGetCurLinks['image']);

		?>
						<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/home/<?php echo $arrGetCurLinks['image']?>','<?php echo $arrGetCurLinks['image']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>				
						<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>
				
		<?php
			}
		?>
								
										</td>
										</tr>
										
										
										<tr>
								<td class="titletext" align="right"><span class="errortext">* </span>Link Page Section</td>
								<td align="left"><select name="section_id" onchange="callSection(this.value)"><option value="">Select</option>
								<?php echo $objsectionMaster->getOptions("sectionId","section",$arrGetCurLinks['section_id'],"availableToDD='1'")?>
								</select></td>
								</tr>
								<tr>
								<td class="titletext" align="right"><span class="errortext">* </span>Link Title</td>
								<td align="left">
								
								<select name="page_id" id="HomeTab_Content_AreaDiv">
								
								</select></td>
								</tr>
								<tr>
								<td class="titletext" align="left" colspan="2" height="10"></td>
								</tr>
										</table>
										</div>
									</td>
								</tr>	
								
								
								
								
			<tr>
								<td class="titletext" align="left" colspan="2" height="10"></td>
								</tr>					
							
							
								
								
								
								
								<tr>
								<td colspan="2" align="center">  <input type="image"  src="../images/save2.jpg" name="Submit"  tabindex="13" />&nbsp;&nbsp;
      <a href="javascript:void(0)" tabindex="14" onclick="document.frmAddHosp.reset()"><img src="../images/reset2.jpg" border="0"></a></td>
								</tr>
								<tr><td colspan="2">&nbsp;</td></tr>
								</table>
						</td>
						</tr>
						<tr><td colspan="3">&nbsp;</td></tr>
						</table>
				</td>
				</tr>
				</table>
		</td>
		</tr>
		</table>
</td></form>
</tr>
</table>
</center>


<script>
var flag="<?php echo (($_REQUEST['link_parent_id']==4 || $uid==4 )?"1":0)?>";
function checkLink(){
	var f	= document.frmLink;

	if(f.title.value == ""){
		alert('Title');
		f.title.focus();
		return false;
	}
	if(f.linktext.value == ""){
		alert('Button Text');
		f.linktext.focus();
		return false;
	}
	
	
		if(f.description.value == ""){
			alert('Enter Short Description');
			f.description.focus();
			return false;
		}
	       
		<?php
		if($arrGetCurLinks['image']==""){
		?>
		        if(f.image.value == "" ){
			        alert('Please select a file for Upload');
			        f.image.focus();
			        return false;
		        }
		<?php
		}
		?>
		if(f.section_id.value == ""){
			alert('Please  select a section');
			f.section_id.focus();
			return false;
		}
		if(f.page_id.value == ""){
			alert('Please  select a link page');
			f.page_id.focus();
			return false;
		}
	

}
	function deletePhoto(val)
	{
		r=confirm('Are you sure to delete?');
		if(r==true) 
		{
			location.href="add_homeLinks.php?pdid="+val;
		} else return void(0);
		
		
	}

function checkHomePatient(id){

	if(id!=4){//home
		document.getElementById('forHomeDiv').style.display="none";
		flag=0;
	}
	else{
		document.getElementById('forHomeDiv').style.display="inline";
		flag=1;
	}
	
	/*if(id!=2){//patient
		document.getElementById('forPatientDiv').style.display="none";
	}
	else{
		document.getElementById('forPatientDiv').style.display="inline";
	}*/
	//checkPatient(id);//to check if sub links of patient
}


 var $JQ_Obj = jQuery.noConflict();

callSection('<?php echo $arrGetCurLinks['section_id']?>','<?php echo $arrGetCurLinks['page_id']?>');

function callSection(id,selected){


	
			$JQ_Obj.ajax({
				url: "ajaxCommon.php",
				type:'POST',
				data: "action=HOMECONTENTSECTIONS&id="+id+"&selected="+selected,
				cache: false,
				success: function(html){	
					 $JQ_Obj("#HomeTab_Content_AreaDiv").html(html);
				}
			})
	
}
</script>

<?php
	include("../include/footer.php");
ob_end_flush();	
?>
