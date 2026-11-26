<?php
		
	require_once("../include/header.php");
	require_once("../../class/files.php");

	
	$objLocation = new tblOp("locationMaster");	
	
	$objhospital    = new tblOp("hospitalMaster");
	
	$objSpeciality 	= new tblOp("specialityMaster"); 
	$objProimage   	= new tblOp("profile_image");

	$arrImgType		= array(".jpg", ".gif", ".png",".JPG", ".GIF", ".PNG");
	$strPath		= "uploaded_files/hospitals/";
 

	if($_POST){
		
		if($uid==''){
			$count = $objhospital->count(1);
			if($count==0){
				$_POST['group_status']=1;		
			}
			//$objError = $objhospital->getSingleField('hospitalName'," hospitalName='".$_POST['hospitalName']."'");	   
			//print_r($objError);			
			
		
			
				$_POST['color']=$_REQUEST['rgb'];
				$objhospital->insert($_POST);
				$newId    = $objhospital->getId();    
				$msg = '<span class="errortext">'.ADDED.'</span>';           
						
		}
		else{
			//$objError = $objhospital->getSingleField('hospitalName'," hospitalName='".$_POST['hospitalName']."' and hospitalId!=$uid");	   
			//print_r($objError);			
			
				
			
				$_POST['color']=$_REQUEST['rgb'];
				$objhospital->update($_POST,'hospitalId='.$uid);
				$newId    = $uid;

				if($uid){
					$imageExists = $objhospital->getSingleField("image",'hospitalId='.$uid);	   	
				}

				if($_FILES['image']['name'] && $imageExists['image']){
					unlink(DIR_ROOT."uploaded_files/hospitals/". $imageExists['image']);
				}    

				$msg = '<span class="errortext">'.UPDATED.'</span>';
			
		}
		
		if(!$objError){
			if($_FILES['image']){
				$objhospital->uploadWithSave("image",$_FILES['image'],$strPath,"image_".$newId,"hospitalId='$newId'",$arrImgType);		
			}  
			
			if($_FILES['header_image']){
				$objhospital->uploadWithSave("header_image",$_FILES['header_image'],$strPath,"header_image_".$newId,"hospitalId='$newId'",$arrImgType);		
			}  
			if($_FILES['logo']){
				$objhospital->uploadWithSave("logo",$_FILES['logo'],$strPath,"logo_".$newId,"hospitalId='$newId'",$arrImgType);		
			}  
			
			
		
			if($_REQUEST['uid'])
			{
				header("location:list_hospitals.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".UPDATED);
			}
			else {
				header("location:setting_hospitals.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&uid=$newId&msg=".ADDED);
		
			}
		}
	}
	
	if($_REQUEST['uid']){
        $getData    = $objhospital->getRow("hospitalId=".$_REQUEST['uid']);
        
		$stateIdArr 	= $objLocation->getSingleField("parentId","locationId={$getData['locationId']}");
		$countryIdArr 	= $objLocation->getSingleField("parentId","locationId={$stateIdArr['parentId']}");

		$getData['countryId'] = $countryIdArr['parentId'];
		$getData['stateId']   = $stateIdArr['parentId'];

    }
    
    
    if($pdid <> ""){
	     $arrGetRow =	$objhospital->getSingleField("image","hospitalId ='$pdid'");
		 $path = DIR_ROOT."uploaded_files/hospitals/".$arrGetRow['image'];
		 $objError	=	$objhospital->updateField(array('image' => ''),"hospitalId ='$pdid'");
		 if($objError){ 
		 	unlink($path);
		 	header("Location:add_hospitals.php?uid=$pdid&msg=Photo Deleted Successfully");
		 }
		 else
		 {
		 	header("Location:add_hospitals.php?uid=$pdid&msg=Error! Could not be deleted");
		 }
	}   
	
	
	    if($lpdid <> ""){
	     $arrGetRow =	$objhospital->getSingleField("header_image","hospitalId ='$lpdid'");
		 $path = DIR_ROOT."uploaded_files/hospitals/".$arrGetRow['header_image'];
		 $objError	=	$objhospital->updateField(array('header_image' => ''),"hospitalId ='$lpdid'");
		 if($objError){ 
		 	unlink($path);
		 	header("Location:add_hospitals.php?uid=$lpdid&msg=Photo Deleted Successfully");
		 }
		 else
		 {
		 	header("Location:add_hospitals.php?uid=$lpdid&msg=Error! Could not be deleted");
		 }
	}  
		
	    if($logodid <> ""){
	     $arrGetRow =	$objhospital->getSingleField("logo","hospitalId ='$logodid'");
		 $path = DIR_ROOT."uploaded_files/hospitals/".$arrGetRow['logo'];
		 $objError	=	$objhospital->updateField(array('logo' => ''),"hospitalId ='$logodid'");
		 if($objError){ 
		 	unlink($path);
		 	header("Location:add_hospitals.php?uid=$lpdid&msg=Photo Deleted Successfully");
		 }
		 else
		 {
		 	header("Location:add_hospitals.php?uid=$lpdid&msg=Error! Could not be deleted");
		 }
	}  
	
	pageTitle(($uid?"Edit":"Add")." Hospital");
	pageLinks($linkId);	
if($msg)
	require_once("../../include/message_area.php");
?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<script language="JavaScript" type="text/JavaScript" src="../scripts/jquery.js"></script>
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	

  <table width="95%" class="form_bg_content" align="center" cellpadding="1" cellspacing="1">
  <form action="" method="post" enctype="multipart/form-data" name="frmAddHosp" onSubmit="return validateHospital()">
   <!-- <tr>
      <td colspan="3" align="center" height="8"><?php echo $msg; ?></td>
    </tr>-->
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left" width="25%">Hospital Name<?php echo ASTRIK; ?></td>
      <td><input name="hospitalName" style="width:350px;" type="text" class="input" value="<?php echo $getData['hospitalName']?>" style="width:350px;" tabindex="1"/></td>
    </tr>
    
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left" width="25%">Shortname</td>
      <td><input name="shortname" style="width:350px;" type="text" class="input" value="<?php echo $getData['shortname']?>" style="width:350px;" tabindex="2"/></td>
    </tr>
    
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Address 1</td>
      <td><input name="address1" style="width:350px;" type="text" class="input" value="<?php echo $getData['address1']?>"  tabindex="3"/></td>
    </tr> <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Address 2</td>
      <td><input name="address2" style="width:350px;" type="text" class="input" value="<?php echo $getData['address2']?>"  tabindex="4" /></td>
    </tr>
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Country<?php echo ASTRIK; ?></td>
      <td><select name="countryId" id="countryId" class="textbox"  tabindex="5" onchange="getState(this.value)">
			<option value="">Select Country</option>
			<?php echo $objLocation->getOptions("locationId","location",$getData['countryId'],"parentId=0 and isState!='1'","location ASC");?>
		</select></td>
    </tr>    
    
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">State<?php echo ASTRIK; ?></td>
      <td><select name="stateId" id="stateId" class="textbox" onchange="getLocation(this.value)" <?php echo $getData['countryId']?"":"disabled"?> tabindex="5">
			<option value="">Select State</option>
			<?php echo $objLocation->getOptions("locationId","location",$getData['stateId'],"parentId={$getData['countryId']}","location ASC");?>
		</select></td>
    </tr>
    
     <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Location<?php echo ASTRIK; ?></td>
      <td><select name="locationId" id="locationId" class="textbox" <?php echo $getData['stateId']?"":"disabled"?> tabindex="5">
			<option value="">Select Location</option>
			<?php echo $objLocation->getOptions("locationId","location",$getData['locationId'],"parentId={$getData['stateId']}","location ASC");?>
		</select></td>
    </tr>
    
     <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Pin</td>
      <td><input name="pin"  tabindex="6" style="width:350px;" type="text" class="input" value="<?php echo $getData['pin']?>"/></td>
    </tr>
    
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Fax</td>
      <td><input name="fax"  tabindex="7" style="width:350px;" type="text" class="input" value="<?php echo $getData['fax']?>"/></td>
    </tr>
    
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Phone<?php echo ASTRIK; ?></td>
      <td><input name="phone"  tabindex="8" style="width:350px;" type="text" class="input" value="<?php echo $getData['phone']?>"/></td>
    </tr>
    
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Email</td>
      <td><input name="email" id="email"  tabindex="9" style="width:350px;" type="text" class="input" value="<?php echo $getData['email']?>"/></td>
    </tr>
   
   <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Emergency No.</td>
      <td><input name="emergencyNo"  tabindex="10" style="width:350px;" type="text" class="input" value="<?php echo $getData['emergencyNo']?>"/></td>
    </tr>
    
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">HelpLine No.</td>
      <td><input name="helpLineNo"  tabindex="11" style="width:350px;" type="text" class="input" value="<?php echo $getData['helpLineNo']?>"/></td>
    </tr>   
     <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Website  </td>
      <td><input name="website"  tabindex="11" style="width:300px;" type="text" class="input" value="<?php echo $getData['website']?>"/></td>
    </tr> 

<tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left" valign="top">Page title  </td>
      <td><textarea name="meta_title" class="textbox" style="width:350px; height:40px"><?php echo $getData['meta_title']?></textarea></td>
    </tr> 
<tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left" valign="top">Meta Keywords  </td>
      <td><textarea name="meta_tags" class="textbox" style="width:350px; height:40px"><?php echo $getData['meta_tags']?></textarea></td>
    </tr> 
<tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left" valign="top">Meta Description  </td>
      <td><textarea name="meta_description" class="textbox" style="width:350px; height:40px"><?php echo $getData['meta_description']?></textarea></td>
    </tr> 
  
    
    <tr>
      <td align="right">&nbsp;</td>
      <td align="left">Hospital Photo<?php echo ASTRIK; ?></td>
      <td><input name="image"   tabindex="12" type="file" class="input" style="width:250px;"/>
<?php 		if($getData['image']){
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/hospitals/".$getData['image']);

?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/hospitals/<?php echo $getData['image']?>','<?php echo $getData['image_title']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>				
				</a>
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
    </tr> 
    
      <tr>
      <td align="right">&nbsp;</td>
      <td align="left">Header Image<?php echo ASTRIK; ?></td>
      <td><input name="header_image"   tabindex="12" type="file" class="input" style="width:250px;"/>
<?php 		if($getData['header_image']){
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/hospitals/".$getData['header_image']);

?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/hospitals/<?php echo $getData['header_image']?>','<?php echo $getData['image_title']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>				
				</a>
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deletePhotoLarge(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
    </tr>
    
   <tr>
      <td align="right">&nbsp;</td>
      <td align="left">Logo<?php echo ASTRIK; ?></td>
      <td><input name="logo"   tabindex="12" type="file" class="input" style="width:250px;"/>
<?php 		if($getData['logo']){
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/hospitals/".$getData['logo']);

?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/hospitals/<?php echo $getData['logo']?>','<?php echo $getData['image_title']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>				
				</a>
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deleteLogo(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
    </tr> 
     
    
    <tr>
    	<td>&nbsp;</td>
        <td valign=top>Color </td>
        
        <td ><input type=hidden name="rgb" id="rgb" value="<?php echo $getData['color']?>">
<table style="background-color:#f6f6f6;border:1px dotted #666;padding:5px;">
<tr>
<td style="border:1px outset #CCF;background-color:#ffe;width=172" align="left">
<div id=temoin style="text-align:left"> </div>

<script language="Javascript" type="text/javascript">
<!--
var total=1657;var X=Y=j=RG=B=0;
var aR=new Array(total);var aG=new Array(total);var aB=new Array(total);
for (var i=0;i<256;i++){
aR[i+510]=aR[i+765]=aG[i+1020]=aG[i+5*255]=aB[i]=aB[i+255]=0;
aR[510-i]=aR[i+1020]=aG[i]=aG[1020-i]=aB[i+510]=aB[1530-i]=i;
aR[i]=aR[1530-i]=aG[i+255]=aG[i+510]=aB[i+765]=aB[i+1020]=255;
if(i<255){aR[i/2+1530]=127;aG[i/2+1530]=127;aB[i/2+1530]=127;}
}
function p(){var jla=document.getElementById('choix');jla.innerHTML=artabus;jla.style.backgroundColor=artabus;document.forms['frmAddHosp'].rgb.value=artabus}
var hexbase=new Array("0","1","2","3","4","5","6","7","8","9","A","B","C","D","E","F");
var i=0;var jl=new Array();
for(x=0;x<16;x++)for(y=0;y<16;y++)jl[i++]=hexbase[x]+hexbase[y];
document.write('<'+'table border="0" cellspacing="0" cellpadding="0" onMouseover="t(event)" onClick="p()">');
var H=W=63;
var W = 163;
for (Y=0;Y<=H;Y++){
	s='<'+'tr height=2>';j=Math.round(Y*(510/(H+1))-255)
	for (X=0;X<=W;X++){
		i=Math.round(X*(total/W))
		R=aR[i]-j;if(R<0)R=0;if(R>255||isNaN(R))R=255
		G=aG[i]-j;if(G<0)G=0;if(G>255||isNaN(G))G=255
		B=aB[i]-j;if(B<0)B=0;if(B>255||isNaN(B))B=255
		s=s+'<'+'td width=2 bgcolor=#'+jl[R]+jl[G]+jl[B]+'><'+'/td>'
	}
	document.write(s+'<'+'/tr>')
}
document.write('<'+'/table>');
var ns6=document.getElementById&&!document.all
var ie=document.all
var artabus=''
function t(e){
source=ie?event.srcElement:e.target
if(source.tagName=="TABLE")return
while(source.tagName!="TD" && source.tagName!="HTML")source=ns6?source.parentNode:source.parentElement
document.getElementById('temoin').style.backgroundColor=artabus=source.bgColor



}
// -->
</script>
<div id=choix style='height:24px;background-color:<?php echo $getData['color']?>'  onClick="document.forms['frmAddHosp'].rgb.value='';this.style.backgroundColor=''"> <?php echo $getData['color']?></div><td></tr>
<tr><td colspan=2 align=center></td></tr>
</table></td>
    </tr>
    
   
 
	<tr>
      <td height="10" colspan="3"></td>
    </tr>    
    <tr>
      <td colspan="3" align="center">
      <input type="image"  src="../images/save2.jpg" name="Submit"  tabindex="13" />&nbsp;&nbsp;
      <a href="javascript:void(0)" tabindex="14" onclick="document.frmAddHosp.reset()"><img src="../images/reset2.jpg" border="0"></a>
      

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
		r=confirm('Are you sure to delete?');
		if(r==true) 
		{
			location.href="add_hospitals.php?pdid="+val;
		} else return void(0);
		
		
	}
	function deletePhotoLarge(val)
	{
		r=confirm('Are you sure to delete?');
		if(r==true) 
		{
			location.href="add_hospitals.php?lpdid="+val;
		} else return void(0);
		
		
	}
	
	function deleteLgo(val)
	{
		r=confirm('Are you sure to delete?');
		if(r==true) 
		{
			location.href="add_hospitals.php?logodid="+val;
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

function validateHospital(){
	var f	= document.frmAddHosp;
	if(f.hospitalName.value == ""){
		alert('Enter Hospital Name');
		f.hospitalName.focus();
		return false;
	}
	if(f.locationId.value == ""){
		alert('Select Location');
		f.locationId.focus();
		return false;
	}
	
	if(f.email.value != "" && (f.email.value.indexOf("@")==-1 || f.email.value.indexOf(".")==-1)){
		alert("Enter a valid Email");
		f.email.focus();
		return false;
	}
	<?php
	if($getData['image']==""){
	?>
	if(f.image.value == ""){
		alert('Please Upload a Photo');
		f.image.focus();
		return false;
	}
	<?php
	}
	?>
	
	<?php
	if($getData['header_image']==""){
	?>
	if(f.header_image.value == ""){
		alert('Please Upload Header Image');
		f.header_image.focus();
		return false;
	}
	<?php
	}
	?>
	
	<?php
	if($getData['logo']==""){
	?>
	if(f.logo.value == ""){
		alert('Please Upload Logo');
		f.logo.focus();
		return false;
	}
	<?php
	}
	?>
}

function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);
}
var f	= document.frmAddHosp;
f.hospitalName.focus();

var $JQ_Obj = jQuery.noConflict();

function getState(id){

//STATE FILTERING
	if(id!=""){
			$JQ_Obj.ajax({
				url: "ajaxCommon.php",
				type:'POST',
				data: "action=STATE_COMBO&id=" + id,
				cache: false,
				success: function(html){	
					$JQ_Obj("#stateId").html(html);
					$JQ_Obj("#stateId").attr('disabled', false);	
					$JQ_Obj("#locationId").attr('disabled', true);				
					$JQ_Obj("#locationId").val('');			
				}
			})
	}else{
		$JQ_Obj("#stateId").attr('disabled', true);				
		$JQ_Obj("#stateId").val('');	
		$JQ_Obj("#locationId").attr('disabled', true);				
		$JQ_Obj("#locationId").val('');		
	}
}


function getLocation(id){

//STATE FILTERING
	if(id!=""){
			$JQ_Obj.ajax({
				url: "ajaxCommon.php",
				type:'POST',
				data: "action=LOCATION_COMBO&id=" + id,
				cache: false,
				success: function(html){	
					$JQ_Obj("#locationId").html(html);
					$JQ_Obj("#locationId").attr('disabled', false);		
				}
			})
	}else{
		$JQ_Obj("#locationId").attr('disabled', true);				
		$JQ_Obj("#locationId").val('');		
	}
}
</script> 
