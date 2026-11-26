<?php
ob_start();
include("../include/header.php");
include("../../class/links.php");
include("../../class/quick_access.php");

require_once("../../class/files.php");
$objLinks 			= new links('links');
$objQA 			= new quick_access('quick_access');
$objFiles			= new files();



if($_POST){
		
		$strImgPath		= "uploaded_files/links/";
		$arrImgType		= array(".jpg", ".gif", ".png",".JPG", ".GIF", ".PNG");
		
		$newlinkImage	= $_FILES['link_image']['name'];
		

		
		if($_POST['commonContent']==1){
			$_POST['commonContent']="";
		}
		else{
			$_POST['commonContent']=1;
		}
		
		if(!$_POST['link_page'] || $_POST['link_page']==0){
			$_POST['link_page']='N';
		}
		else{
			$_POST['link_page']='Y';
		}
		

		
		if($uid==""){
			$objLinks->insert($_POST);
			$newId = $objLinks->getId();
		}
		else{
			$objLinks->update($_POST,"link_id=".$uid);	
			$newId = $uid;	
		}
		
		if($uid){
				$imageExists = $objLinks->getSingleField("link_image",'link_id='.$uid);	   	
			}

		if($_FILES['link_image']['name'] && $imageExists['image']){
			unlink(DIR_ROOT."uploaded_files/links/". $imageExists['link_image']);
		} 
		
		if($newlinkImage <> ""){
			
			if($_FILES['link_image']['size'] > '0' && $_FILES['link_image']['name'] <> ""){
					$objLinks->uploadWithSave("link_image",$_FILES['link_image'],$strImgPath,"image_".$newId,"link_id='$newId'",$arrImgType);		
			}			
			
		}

		if($_REQUEST['uid'])
		{
			header("location:list_links.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=u");
		}
		else if(!$objError){
			header("location:list_links.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=a");
		
		}
		

}
	if($delImage){			
		$arr	=	$objLinks->getRow("link_id=".$delImage);	
		$objError	=	$objLinks->updateField(array('link_image' => ''),"link_id ='$delImage'");
		header("Location:add_links.php?uid=$delImage");
		
		
	}

$arrGetLinks	= $objLinks->getAsArray();
//print_r($arrGetLinks);

$arrGetCurLinks	= $objLinks->getRow("link_id = '$uid' ");



//print_r($arrGetCurLinks);
$arrGetData		= $objLinks->getFormData();

pageTitle(($uid?"Edit":"Add")." Links");
	pageLinks($linkId);	
	if($msg)
	require_once("../../include/message_area.php");
	
$topParentId = 	$objQA->getTopParent($uid);

if($uid){
	$usersideurl=SITE_ROOT;
	if($data_hospitalTile['folder_name'] && $data_hospitalTile['hospitalId']!=1){
		$usersideurl.=$data_hospitalTile['folder_name']."/";
	}
	$arrparentLink	= $objLinks->getRow("link_id = '{$arrGetCurLinks['link_parent_id']}'");
	$usersideurl.="content/".$arrparentLink['link_parent_id']."_".$arrGetCurLinks['link_parent_id']."_".$arrGetCurLinks['link_id']."_".$arrGetCurLinks['commen_content']."/".convertUrlToHtmlFormat($arrGetCurLinks['link_text']);
}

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
								<td width="35%" align="right" class="titletext"><span class="errortext">* </span> Select parent link</td>
								<td width="65%" align="left"><select <?php echo ($uid==1 || $uid==2 || $uid==3 || $uid==4 || $uid==5 )?"disabled":""?> name="link_parent_id" class="textbox" style="width:253px;height:20px" <?php if($uid!=4){ ?> onchange="checkHomePatient(this.value)" <?php }?>>
								<option value="">Select a parent link</option>
									<option value="0">Others</option>
								<?php
								if($arrGetLinks)
								foreach ($arrGetLinks as $val)
								{
								?>
								<option <?php echo ($arrGetCurLinks['link_parent_id'] == $val['id']) ? "selected" : ""?> value="<?php echo $val['id']?>" <?php echo ($arrGetData['link_parent_id'] == $val['id']) ? "selected" : ""?>>								<?php echo $val['text']?>
								</option>
								<?php
								}
								?>
								</select></td>
								</tr>
								<tr>
								<td class="titletext" align="right"><span class="errortext">* </span> Link name</td>
								<td align="left"><input type="text" name="link_text" class="textbox"style="width:251px" value="<?php echo $arrGetCurLinks['link_text']?>" title="Enter the text to which link has to be given"></td>
								</tr>
<tr>
								<td class="titletext" align="right"><span class="errortext">* </span>User Side Url : </td>
								<td align="left"><?php echo $usersideurl?></td>
								</tr>
								<tr>
								<td class="titletext" align="right">Page title</td>
								<td align="left"><input type="text" name="link_title"  class="textbox"style="width:251px" value="<?php echo $arrGetCurLinks['link_title']?>" title="Enter the title of the page"></td>
								</tr>
								

							
								
										<tr>
										<td class="titletext" align="right">Link image</td>
										<td align="left"><input type="file" name="link_image"  class="textbox"style="width:251px" >
								
										<?php 		if($arrGetCurLinks['link_image']){
									
										
										
						list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/links/".$arrGetCurLinks['link_image']);

		?>
						<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/links/<?php echo $arrGetCurLinks['link_image']?>','<?php echo $arrGetCurLinks['link_image']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>				
						<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $arrGetCurLinks['link_id'];?>)"><img src="../images/b_drop.png" border="0" /></a>
				
		<?php
			}
		?>
								
										
									</td>
								</tr>	
								
								
								
								<tr>
								<td align="right" valign="top" class="titletext">Page keywords</td>
								<td align="left"><textarea name="link_keywords" class="textbox" style="width:251px; height:40px" ><?php echo $arrGetCurLinks['link_keywords']?></textarea></td>
								</tr>
								<tr>
								<td align="right" valign="top" class="titletext">Page description</td>
								<td align="left"><textarea name="link_description" class="textbox" style="width:251px; height:40px"><?php echo $arrGetCurLinks['link_description']?></textarea></td>
								</tr>
								<tr>
								<td class="titletext" align="right">Client link URL</td>
								<td align="left"><input type="text" name="link_url" class="textbox"style="width:251px"  title="Enter the url of the page" value="<?php echo  $arrGetCurLinks['link_url'] ? $arrGetCurLinks['link_url'] : 'content.php' ?>"></td>
								</tr>
								
								<tr>
								<td class="titletext" align="right">Short URL</td>
								<td align="left"><input type="text" name="short_url" class="textbox"style="width:251px"  title="Enter the url of the page" value="<?php echo  $arrGetCurLinks['short_url'] ?>"></td>
								</tr>
								<!--<tr>
								<td class="titletext" align="right"><span class="errortext">* </span> Link status</td>
								<td align="left"><select name="link_status" class="textbox" style="width:253px;height:20px" >
								<option value="A" <?php echo ($arrGetCurLinks['link_status'] == 'A') ? "Selected" : ""?>>Active</option>
								<option value="I" <?php echo ($arrGetCurLinks['link_status'] == 'I') ? "Selected" : ""?>>Inactive</option>
								</select></td>
								</tr> -->
								<tr>
								<td class="titletext" align="right">Need content page</td>
								<td align="left"><input type="checkbox" name="link_page" class="textbox" value="1" style="width:20px" title="If you need a separate page for this link, click" <?php echo ($arrGetCurLinks['link_page'] == 'Y') ? "Checked" : ""?>></td>
								</tr>
								
								<!--<tr>
								<td class="titletext" align="right">Common content for all sites</td>
								<td align="left"><input type="checkbox" name="commonContent" class="textbox" value="1" style="width:20px" <?php echo ($arrGetCurLinks['commonContent'] == '') ? "Checked" : ""?> title="If you need a separate page for this link, click"></td>
								</tr>-->
								<!--<tr>
								<td colspan="2" class="titletext" align="left">
										<div id="forPatientDiv" <?php echo (!($uid==2 || $arrGetCurLinks['link_parent_id']==2 || $topParentId ==2 ) )?"style='display:none;padding-left:70px;'":"" ?>>
											<table  width="100%" border="0" align="center" cellpadding="3" cellspacing="0" class="form_bg_content_hidden_items">
												<tr>
								
													<td width="35%" class="titletext" align="right">Common content for all sites</td>
													<td align="left"><input type="checkbox" name="commonContent" class="textbox" value="1" style="width:20px" title="If you need a separate page for this link, click" <?php echo ($arrGetCurLinks['commonContent'] == '1') ? "Checked" : ""?>></td>
												</tr>
											</table>
										</div>	
									</td>
								</tr>-->
								
								
								
								<tr>
								<td class="titletext" align="left" colspan="2" height="5"></td>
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
	if(f.link_parent_id.value == ""){
		alert('Select Parent Link');
		f.link_parent_id.focus();
		return false;
	}
	if(f.link_text.value == ""){
		alert('Enter Link Name');
		f.link_text.focus();
		return false;
	}
	
	if(flag==1 && flag2!=0){
		if(f.short_desc.value == ""){
			alert('Enter Short Description');
			f.short_desc.focus();
			return false;
		}
	
		if(f.link_image.value == ""){
			alert('Please select a file for Upload');
			f.link_image.focus();
			return false;
		}
	}

}
	function deletePhoto(val)
	{
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_links.php?delImage="+val;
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


/*var $JQ_Obj = jQuery.noConflict();


function checkPatient(id){

//STATE FILTERING
	if(id!="" && id !=2 && id!=4){
			$JQ_Obj.ajax({
				url: "ajaxCommon.php",
				type:'POST',
				data: "action=CHECK_LINKS&id=" + id,
				cache: false,
				success: function(html){	
					var id = parseInt(html);
					if(id==2){
						document.getElementById('forPatientDiv').style.display="inline";
					}
					else{
						document.getElementById('forPatientDiv').style.display="none";
					}
				}
			})
	}
} */
</script>

<?php
	include("../include/footer.php");
ob_end_flush();	
?>
