<?php
		
	require_once("../include/header.php");
	require_once("../../class/files.php");
	require_once("../../class/doctors.php");
     
	                 $objContent 	 		= new FCKeditor('profile_content');
	                
	                 $objDoctors    = new doctors("doctors");
	
	$objHHead 		= new tblOp('hospital_head');
	$objHospital 	= new hospitals("hospitalMaster");

	$arrImgType		= array(".jpg", ".gif", ".png",".JPG", ".GIF", ".PNG");
	$strPath		= "uploaded_files/hospitalHead/";
        $hospitalId=$_SESSION['hospitalId'];

	if($_POST){
		$_POST["hospitalId"] = $_REQUEST["edit_hospitalId"]?$_REQUEST["edit_hospitalId"]:$_SESSION['hospitalId'];	
		$_POST['profile_content']=addslashes($_POST['profile_content']);
		
		if($uid==''){
			
			
			
				$objError = $objHHead->insert($_POST);
				$newId    = $objHHead->insertId();
				$msg = 'a';           
			       

			
		}
		else{
		
			$objError = $objHHead->update($_POST,'head_id='.$uid);
			$newId    = $uid;

			if($uid){
				$imageExists = $objHHead->getSingleField("image",'head_id='.$uid);	   	
			}

			if($_FILES['image']['name'] && $imageExists['image']){
				unlink(DIR_ROOT."uploaded_files/hospitalHead/". $imageExists['image']);
			}    

			
		}

		if($_FILES['image']){
			$objError = $objHHead->uploadWithSave("image",$_FILES['image'],$strPath,"head_".$newId,"head_id='$newId'",$arrImgType);		
		}  
		
		if($_REQUEST['uid'] && !$objError)
		{
			header("location:list_hospitalHead.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=u");
		}		
	}
	
	if($_REQUEST['uid']){
                 $getData    = $objHHead->getRow("head_id=".$_REQUEST['uid']);
                 $hospitalId=$getData['hospitalId'];
        }
    
    
      if($pdid <> ""){
	     $arrGetRow =	$objHHead->getSingleField("image","head_id ='$pdid'");
		 $path = DIR_ROOT."uploaded_files/hospitalHead/".$arrGetRow['image'];
		 $objError	=	$objHHead->updateField(array('image' => ''),"head_id ='$pdid'");
		 if($objError){ 
		 	unlink($path);
		 	header("Location:add_hospitalHead.php?uid=$pdid&msg=d");
		 }
		
	}   
	
	pageTitle(($uid?"Edit":"Add")." Hospital Heads");
	pageLinks($linkId,$msg,2);	

	
	
	if($_SESSION['role_id']==1){
	      
	  
	        $ddHospital=$objHospital->getOptions("hospitalId","hospitalName",$hospitalId,"status='1' and group_status='0'","priority,hospitalName ASC");
	        
	     
	}
	else{
	
	      
	        $ddHospital=$objHospital->assignedHospitals("hospitalId","hospitalName",$hospitalId,"h.group_status='0' and h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
	       
	}
	
	
?>
<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>
<link href="../../scripts/ViewImage.css" rel="stylesheet" type="text/css">
<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>	

  <table width="95%" class="form_bg_content" align="center" cellpadding="3" cellspacing="0" border="0">
       <tr>
      <td colspan="3" align="center" height="20"></td>
    </tr>
    <form action="" method="post" enctype="multipart/form-data" name="frmAddHosp" onSubmit="return validateHHead()">
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="right" width="40%">Whether the head is a doctor </td>
      <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<input type="radio" name="isdoctor" value="0" onclick="call_fun_for_file_uploading1(this.value)" checked/> No  <input type="radio" name="isdoctor" value="1" onclick="call_fun_for_file_uploading1(this.value)" <?php echo ($getData['isdoctor']==1 ? 'checked' : '')?>/>Yes</td>
    </tr>
    

    
<tr>
		<td colspan="3">
		<div id="div_show_fileuploading" <?php echo ($getData['isdoctor']=="1" ? "style=display:none" : "")?>>
			<table width="100%" border="0" cellspacing="0" cellpadding="4" class="text">
	         <tr>
            
            <td align="right" valign="middle" height="10" class="form_bg_content_hidden_items" width="10%">Hospital:</td>
             <td align="left" valign="middle" height="10">
             <div style="padding:0px;width:130px;overflow:hidden;">
             <select name="edit_hospitalId" id="edit_hospitalId" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
				<option value="">Select a Hospital</option>
				<?php echo $ddHospital?>
			</select>
             </div>
             </td>
          </tr> 
	 <tr>
	  <td align="right"  width="45%">&nbsp;&nbsp;&nbsp;&nbsp;Name<?php echo ASTRIK; ?></td>
	  <td colspan="2" align="left"><input type="text" name="name" value="<?php echo $getData['name']?>"></td>
	  </tr>
	   <tr>
	  <td align="right"  width="40%">&nbsp;&nbsp;&nbsp;&nbsp;Designation</td>
	  <td colspan="2" align="left"><input type="text" name="designation" value="<?php echo $getData['designation']?>"></td>
	  </tr>
	   <tr>
      
      <td align="right">Photo<?php echo ASTRIK; ?></td>
      <td><input name="image"   tabindex="12" type="file" class="input" style="width:250px;"/>
<?php 		if($getData['image']){
				list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/hospitalHead/".$getData['image']);

?>
				<a href="#" onmouseover="showtrail('<?php echo SITE_ROOT?>uploaded_files/hospitalHead/<?php echo $getData['image']?>','<?php echo $getData['image_title']?>',<?php echo $ImgWidth?>,<?php echo $ImgHeight?>)" onmouseout="hidetrail();"><img src="../images/view.png" border="0" /></a>				
				</a>
				&nbsp;&nbsp;&nbsp;
				<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
    </tr> 
	<tr>
	  <td align="left"><b>&nbsp;&nbsp;&nbsp;&nbsp;Description</b></td>
	  <td colspan="2" align="left">&nbsp;</td>
	  </tr>
	<tr>
	<td colspan="3" align="center">
	<?php
	//$objContent->ToolbarSet	= "WithoutSaveButton";
	$objContent->Value		= str_replace('<x>','',stripslashes($getData['profile_content']));
	$objContent->Width		= "98%";  
	$objContent->Height		= 350;  
	$objContent->Create() ;
	
	
	
	
	?>	</td>
	</tr>
</table>
</div>
<div id="div_show_fileuploading1" <?php echo ($getData['isdoctor']=="1" ? "" : "style=display:none")?>>
	<table width="98%" align="center" cellpadding="3" cellspacing="0" border="0" class="text">
									         <tr>
            
            <td align="right" valign="middle" height="10"  width="50%">Hospital:</td>
             <td align="left" valign="middle" height="10">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
             <select name="edit_hospitalId" id="edit_hospitalId" class="textbox" style="width:120px" onchange="filterDoctor(this.value)">
				<option value="">Select a Hospital</option>
				<?php echo $ddHospital?>
			</select>
             
             </td>
          </tr> 
									<tr><td width="40%" align="right" >
							Doctor Name</td>
									<td >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<select name="doctorId" id="doctorId">
									<option value="">Select</option>
									<?php echo $objDoctors->JointDoctorName("doctor_id","first_name",$getData['doctorId'],"hospitalId='{$_SESSION['hospital_id']}'","first_name","doctor_id,concat(first_name,'',last_name) as first_name")?></select>
						</td></tr></table>
		</div>
		</td>
	</tr>
 
    

    
   
 
	<tr>
      <td height="10" colspan="3"></td>
    </tr>    <tr>
      <td colspan="3" align="center">
      <input type="image"  src="../images/save2.jpg" name="Submit"  tabindex="13" />&nbsp;&nbsp;
      <a href="javascript:void(0)" tabindex="14" onclick="document.frmAddHosp.reset();document.frmAddHosp.HHeadTitle.focus();"><img src="../images/reset2.jpg" border="0"></a>
      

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
			location.href="add_hospitalHead.php?pdid="+val;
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
function validateHHead(){
	var f	= document.frmAddHosp;
	var val = 0;

        for( i = 0; i < f.isdoctor.length; i++ )
        {
                 if( f.isdoctor[i].checked == true )
                         val = f.isdoctor[i].value;
        }
        
         if(f.edit_hospitalId.value == ""){
		        alert('Select a Hospital');
		        f.edit_hospitalId.focus();
		        return false;
	 }
    
	if(val==0){
	
	        if(f.name.value == ""){
		        alert('Enter  Name');
		        f.name.focus();
		        return false;
	        }
		<?php
		if($getData['image']){
		?>
	        if(f.image.value=="" && editId==""){	
		        alert('Select Image for Upload');
		        f.image.focus();
		        return false;
	        }
	        <?php
	        }
	        ?>
	}
	else{
	        if(f.doctorId.value == ""){
		        alert('Select a Doctor');
		        f.doctorId.focus();
		        return false;
	        }
	
	}
		
}

function call_fun_for_file_uploading1(obj){
		if(obj=="0"){
			document.getElementById('div_show_fileuploading').style.display='';
			document.getElementById('div_show_fileuploading1').style.display='none';
		}
		if(obj=="1"){
			document.getElementById('div_show_fileuploading').style.display='none';
			document.getElementById('div_show_fileuploading1').style.display='';
		}
}


function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);
}
 var $JQ_Obj = jQuery.noConflict();
  
	$JQ_Obj(document).ready(function() {  //DIOABEL THE RUGHT CLICK BY MAHESH
        
      
    }); 
function filterDoctor(id){
       
        $JQ_Obj.ajax({
		type: "POST",
		url: "ajaxCommon.php",
		
		data: "hospital_id="+id+"&action=HOSPITALHEADLIST",
		cache: false,
		success: function(html){
			$JQ_Obj("#doctorId").html(html);
		}
	});
}

</script> 
