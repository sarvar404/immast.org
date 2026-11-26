<?php
		
	require_once("../include/header.php");
	require_once("../../class/files.php");
	
	/*require_once(DIR_ROOT."admin/FCKeditor/fckeditor.php"); 
	$objContent1   = new FCKeditor('short_profile');	
	$objContent2   = new FCKeditor('profile');
	
	$obj_fck1   = new FCKeditor('qualification');	
	$obj_fck2   = new FCKeditor('membership');
	$obj_fck3   = new FCKeditor('honours_awards');	
	$obj_fck4   = new FCKeditor('clinical_focus');
	$obj_fck5   = new FCKeditor('procedures');	
	$obj_fck6   = new FCKeditor('clinic_hours');
	
	//$obj_fck7   = new FCKeditor('brief_profile');
	//$obj_fck8   = new FCKeditor('previous_experience');*/
	
	$objDoctors    = new tblOp("doctors");
	$objhospital    = new tblOp("hospitalMaster");
	
	$objSpeciality = new tblOp("specialityMaster"); 
	$objProimage   = new tblOp("profile_image");
	$objNationality= new tblOp("nationality");
	$arrImgType	= array(".jpg", ".gif", ".png",".JPG", ".GIF", ".PNG");
	$strPath	= "uploaded_files/doctors/";
 
	
	if($_POST)
	{
           $_POST['profile'] = addslashes($_POST['profile']);
	  if($uid=='')
	  {
            
            
            //$objError = $objDoctors->getSingleField('enquiry_email',"(enquiry_email='".$_POST['enquiry_email']."' OR doctor_username='".$_POST['doctor_username']."')");
	    	
	    //	$objError1 = $objDoctors->getSingleField('doctor_username',"doctor_username='".$_POST['doctor_username']."'");
	    //	$objError2 = $objDoctors->getSingleField('folder_name',"folder_name='".$_POST['folder_name']."'");
	    	
	    	
	  /* if($objError1 <>"")
	    {
              $msg = '<span class="errortext"><img src="../images/error.gif" style="padding-top:3px;" />&nbsp;Username Already Exist</span>';
            }
            else if($objError2 <>"") {
            	 $msg = '<span class="errortext"><img src="../images/error.gif" style="padding-top:3px;" />&nbsp;Folder Name Already Exist</span>';
            }else{
	*/
	      $_POST['hospitalId']=$_SESSION['hospitalId'];
	
	      $objError = $objDoctors->insert($_POST);	
	      $newId= $objDoctors->insertId();
	     
	    
	     
                if($_FILES['pi_image1'])
		  $objError = $objDoctors->uploadWithSave("pi_image1",$_FILES['pi_image1'],$strPath,"pi_image1_".$newId,"doctor_id='$newId'",$arrImgType);
               
		

	      $msg = 'Successfully Saved';
	    //}
          }else{			
	    $_POST['hospitalId']=$_POST['hospital_id'];    
	    $objError = $objDoctors->update($_POST,'doctor_id='.$uid);
	    $newId    = $uid;
	   	    
	    if($_FILES['pi_image1'])
		  $objError = $objDoctors->uploadWithSave("pi_image1",$_FILES['pi_image1'],$strPath,"pi_image1_".$newId,"doctor_id='$newId'",$arrImgType);
            
	    $msg = '<span class="errortext"><img src="../../images/tick.gif" width="21" height="20" />&nbsp;'.UPDATED.'</span>';
	    header("location:list_doctors.php");
	  }
        }
        
        if($pdid <> ""){
        $arrGetRow =	$objDoctors->getSingleField("pi_image1","doctor_id ='$pdid'");
		 $name = $arrGetRow['pi_image1'];
		 $path = "../../uploaded_files/doctors/".$name;
		 $objError	=	$objDoctors->updateField(array('pi_image1' => ''),"doctor_id ='$pdid'");
		 if($objError){ 
		 	//unlink($path);
		 	header("Location:add_doctors.php?uid=$pdid&msg=Photo deleted successfully");
		 }
		 else
		 {
		 	header("Location:add_doctors.php?uid=$pdid&msg=Error! cannot be deleted");
		 }
	}
        
	
	if($_REQUEST['uid'])
	{
          $getData    = $objDoctors->getRow("doctor_id=".$_REQUEST['uid']);
	      $getDocData = $objProimage->getRow("doctor_id=".$_REQUEST['uid']);
        }
	
	pageTitle("Doctors Management");
	pageLinks($linkId);	

?>
<script type="text/javascript" src="../tiny_mce/tiny_mce.js"></script>
<script type="text/javascript">
	tinyMCE.init({
		// General options
		//mode : "textareas",
		theme : "advanced",
		plugins : "pagebreak,style,layer,table,save,advhr,advimage,advlink,emotions,iespell,inlinepopups,insertdatetime,preview,media,searchreplace,print,contextmenu,paste,directionality,fullscreen,noneditable,visualchars,nonbreaking,xhtmlxtras,template,wordcount,advlist,autosave",

		// Theme options
		theme_advanced_buttons1 : "save,newdocument,|,bold,italic,underline,strikethrough,|,justifyleft,justifycenter,justifyright,justifyfull,styleselect,formatselect,fontselect,fontsizeselect",
		theme_advanced_buttons2 : "cut,copy,paste,pastetext,pasteword,|,search,replace,|,bullist,numlist,|,outdent,indent,blockquote,|,undo,redo,|,link,unlink,anchor,image,cleanup,help,code,|,insertdate,inserttime,preview,|,forecolor,backcolor",
		theme_advanced_buttons3 : "tablecontrols,|,hr,removeformat,visualaid,|,sub,sup,|,charmap,emotions,iespell,media,advhr,|,print,|,ltr,rtl,|,fullscreen",
		theme_advanced_buttons4 : "insertlayer,moveforward,movebackward,absolute,|,styleprops,|,cite,abbr,acronym,del,ins,attribs,|,visualchars,nonbreaking,template,pagebreak,restoredraft",
		theme_advanced_toolbar_location : "top",
		theme_advanced_toolbar_align : "left",
		theme_advanced_statusbar_location : "bottom",
		theme_advanced_resizing : true,

		// Example content CSS (should be your site CSS)
		content_css : "../css/content.css",

		// Drop lists for link/image/media/template dialogs
		template_external_list_url : "lists/template_list.js",
		external_link_list_url : "lists/link_list.js",
		external_image_list_url : "lists/image_list.js",
		media_external_list_url : "lists/media_list.js",

		// Style formats
		style_formats : [
			{title : 'Bold text', inline : 'b'},
			{title : 'Red text', inline : 'span', styles : {color : '#ff0000'}},
			{title : 'Red header', block : 'h1', styles : {color : '#ff0000'}},
			{title : 'Example 1', inline : 'span', classes : 'example1'},
			{title : 'Example 2', inline : 'span', classes : 'example2'},
			{title : 'Table styles'},
			{title : 'Table row 1', selector : 'tr', classes : 'tablerow1'}
		],

		// Replace values for the template plugin
		template_replace_values : {
			username : "Some User",
			staffid : "991234"
		},
		mode : "specific_textareas",
		editor_selector : "mceEditor"

	});
</script>
  <table width="95%" class="form_bg_content" align="center" cellpadding="1" cellspacing="1">
   <form action="" method="post" enctype="multipart/form-data" name="frmAddPG" onSubmit="return checkDoctor()">
    <tr>
      <td colspan="3" align="center" height="8" class="errortext"><?php echo $msg; ?></td>
    </tr>
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left" width="25%">First Name<?php echo ASTRIK; ?></td>
      <td><input name="first_name" style="width:350px;" type="text" class="input" value="<?php echo $getData['first_name']?>" style="width:350px;"/></td>
    </tr><tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Last Name</td>
      <td><input name="last_name" style="width:350px;" type="text" class="input" value="<?php echo $getData['last_name']?>"/></td>
    </tr><tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Gender<?php echo ASTRIK; ?></td>
      <td><!--<input name="designation" style="width:350px;" type="text" class="input" value="<?php echo $getData['designation']?>"/>-->
      <?php
      	$male_status = ($getData['gender']=='male')?'checked':'';
      	$female_status = ($getData['gender']=='female')?'checked':'';
      ?>
      <input type = 'radio' id ='gender' name ='gender'  value= 'male' <?php print $male_status; ?>>
      Male
	  <input type = 'radio' id ='gender' name ='gender'  value= 'female' <?php print $female_status;?>>
	  Female
      </td>
    </tr>
     <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Designation<?php echo ASTRIK; ?></td>
      <td><input name="designation" style="width:350px;" type="text" class="input" value="<?php echo $getData['designation']?>"/></td>
    </tr>
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Speciality<?php echo ASTRIK; ?></td>
      <td><select name="specialityId" class="textbox">
          <option value="">[Select Speciality]</option>
          <?php echo $objSpeciality->getOptions("specialityId","speciality",$getData['specialityId'],"status='1'","speciality ASC");?>
      </select></td>
    </tr>
    <?php
   if($_REQUEST['uid']){
        if($_SESSION['role_id']==1){
                $dataHospital=$objhospital->getOptions("hospitalId","hospitalName",$getData['hospitalId'],"status='1'","priority,hospitalName ASC");
        }
        else{
                $dataHospital=$objHospital->assignedHospitals("hospitalId","hospitalName",$getData['hospitalId'],"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
        }
    ?>
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Hospital<?php echo ASTRIK; ?></td>
      <td><select name="hospital_Id" class="textbox">
          <option value="">[Select Hospital]</option>
          <?php echo $dataHospital?>
      </select></td>
    </tr>
     <?php
     }
     ?>
    
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Nationality<?php echo ASTRIK; ?></td>
      <td><select name="nationality_id" class="textbox">
          <option value="">[Select Nationality]</option>
          <?php echo $objNationality->getOptions("nationality_id","nationality",$getData['nationality_id'],"nationality_status='A'","nationality ASC");?>
      </select></td>
    </tr>
    
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Languages Spoken</td>
      <td><input name="spoken_languages" style="width:350px;" type="text" class="input" value="<?php echo $getData['spoken_languages']?>"/></td>
    </tr>
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Board Certified in</td>
      <td><input name="certified_board" style="width:350px;" type="text" class="input" value="<?php echo $getData['certified_board']?>"/></td>
    </tr>
     <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Primary Place of Work</td>
      <td><input name="primary_work_place" style="width:350px;" type="text" class="input" value="<?php echo $getData['primary_work_place']?>"/>
      </td>
    </tr>
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Email ID For Enquiries<?php echo ASTRIK; ?></td>
      <td><input name="enquiry_email" style="width:350px;" type="text" class="input" value="<?php echo $getData['enquiry_email']?>"/></td>
    </tr>
    <tr>
      <td align="right">&nbsp;</td>
      <td align="left">User Name <?php echo ASTRIK; ?></td>
      <td><input name="doctor_username"  id="doctor_username" type="text" style="width:350px;" class="input" <?php if($_REQUEST['uid']) echo 'disabled'; ?> value="<?php echo $getData['doctor_username']?>" onblur="isExistDocUsername()"/></td>
    </tr>
    <tr>
      <td align="right">&nbsp;</td>
      <td align="left">Password <?php echo ASTRIK; ?></td>
      <td><input name="doctor_password" type="password" class="input" value="<?php echo $getData['doctor_password']?>" style="width:350px;"/></td>
    </tr>
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left" valign="top">Meta Title</td>
      <td><textarea name="meta_title" class="input" style="height:50px;width:350px;"><?php echo $getData['meta_title']?></textarea></td>
    </tr>
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left" valign="top">Meta Keywords</td>
      <td><textarea name="meta_tags" class="input" style="height:50px;width:350px;"><?php echo $getData['meta_tags']?></textarea></td>
    </tr>
    <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left" valign="top">Meta Description</td>
      <td><textarea name="meta_description" class="input" style="height:50px;width:350px;"><?php echo $getData['meta_description']?></textarea></td>
    </tr>
    <tr>
      <td align="right">&nbsp;</td>
      <td align="left">Folder Name <?php echo ASTRIK; ?></td>
      <td><input name="folder_name" id="folder_name" type="text" style="width:350px;" <?php if($_REQUEST['uid']) echo 'disabled'; ?> onblur="isExistFolderName()" class="input" value="<?php echo $getData['folder_name']?>"/></td>
    </tr>
    
    <tr>
      <td align="right">&nbsp;</td>
      <td align="left">Profile Photo</td>
      <td><input name="pi_image1" type="file" class="input" onchange="alert(this.value)" style="width:250px;"/>
<?php 

  if($getData['pi_image1']){
?>
<a href="javascript:MM_openBrWindow('showPhoto.php?d_id=<?php echo $uid;?>&type=1','','resizable=no,width=200,height=200, scrollbars=yes, left=600, top=400, screenX=250, screenY=100')"><img src="../images/view.png" border="0" /></a>
&nbsp;&nbsp;&nbsp;
<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid;?>)"><img src="../images/b_drop.png" border="0" /></a>
<?php
	}
?>
      </td>
    </tr>


   	 <tr>
	 	<td align="right"></td>
      	<td align="left" colspan="2"></br>Qualification</td>
    </tr>
    <tr>
      	<td colspan="3" align="center">
      	<textarea class="mceEditor" name="qualification"><?php echo $getData['qualification']?></textarea>
<?php
		/*$obj_fck1->Value	= $getData['qualification'];
		$obj_fck1->Width	= "80%";  
		$obj_fck1->Height	= 150;  
		$obj_fck1->Create();*/
?>      </td>
    </tr>
   
    <tr>
	 	<td align="right"></td>
      	<td align="left" colspan="2"></br>Membership</td>
    </tr>
    <tr>
      	<td colspan="3" align="center">
      	<textarea class="mceEditor" name="membership"><?php echo $getData['membership']?></textarea>
<?php
		/*$obj_fck2->Value	= $getData['membership'];
		$obj_fck2->Width	= "80%";  
		$obj_fck2->Height	= 150;  
		$obj_fck2->Create();*/
?>      </td>
    </tr>
     
     <tr>
	 	<td align="right"></td>
      	<td align="left" colspan="2"></br>Honours & Awards</td>
    </tr>
    <tr>
      	<td colspan="3" align="center">
      	<textarea class="mceEditor" name="honours_awards"><?php echo $getData['honours_awards']?></textarea>
<?php
	/*	$obj_fck3->Value	= $getData['honours_awards'];
		$obj_fck3->Width	= "80%";  
		$obj_fck3->Height	= 150;  
		$obj_fck3->Create();*/
?>      </td>
    </tr>
    
    <tr>
	 	<td align="right"></td>
      	<td align="left" colspan="2"></br>Clinical Focus</td>
    </tr>
    <tr>
      	<td colspan="3" align="center">
      	<textarea class="mceEditor" name="clinical_focus"><?php echo $getData['clinical_focus']?></textarea>
<?php
	/*	$obj_fck4->Value	= $getData['clinical_focus'];
		$obj_fck4->Width	= "80%";  
		$obj_fck4->Height	= 150;  
		$obj_fck4->Create();*/
?>      </td>
    </tr>
    
    <tr>
	 	<td align="right"></td>
      	<td align="left" colspan="2"></br>Procedures</td>
    </tr>
    <tr>
      	<td colspan="3" align="center">
      	<textarea class="mceEditor" name="procedures"><?php echo $getData['procedures']?></textarea>
<?php
		/*$obj_fck5->Value	= $getData['procedures'];
		$obj_fck5->Width	= "80%";  
		$obj_fck5->Height	= 150;  
		$obj_fck5->Create();*/
?>      </td>
    </tr>
    
    <tr>
	 	<td align="right"></td>
      	<td align="left" colspan="2"></br>Clinic Hours</td>
    </tr>
    <tr>
      	<td colspan="3" align="center">
      	<textarea class="mceEditor" name="clinic_hours"><?php echo $getData['clinic_hours']?></textarea>
<?php
		/*$obj_fck6->Value	= $getData['clinic_hours'];
		$obj_fck6->Width	= "80%";  
		$obj_fck6->Height	= 150;  
		$obj_fck6->Create();*/
?>      </td>
    </tr>
   
 
	<tr>
      <td height="10" colspan="3"></td>
    </tr>    <tr>
      <td colspan="3" align="center">
      <input type="image"  src="../images/save2.jpg" name="Submit"   />&nbsp;&nbsp;
      <a href="javascript:void(0)" onclick="document.frmAddPG.reset()"><img src="../images/reset2.jpg" border="0"></a>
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
		r=confirm('Are you sure to delete');
		if(r==true) 
		{
			location.href="add_doctors.php?pdid="+val;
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

function checkDoctor()
{var f	= document.frmAddPG;

if(f.first_name.value == "")
{
alert("Enter Doctor's First Name");
f.first_name.focus();
return false;}



 var checked = false; 
  var buttons = f.gender; 
  for (var i=0; i<buttons.length; i++)  
  {  
    if (buttons[i].checked) {  
      checked = true; 
      break;  
    }  
   } 
   if(!checked){ 
    alert("Select Gender"); 
   return checked ;}  

if(f.designation.value == "")
{//alert("Please select speciality");
alert("Select Designation");
f.designation.focus();
return false;}

if(f.specialityId.value == "")
{//alert("Please select speciality");
alert("Select Speciality");
f.specialityId.focus();
return false;}





if(f.enquiry_email.value == "" || f.enquiry_email.value.indexOf("@")==-1 || f.enquiry_email.value.indexOf(".")==-1)
{//alert("Please enter valid email address");
alert("Enter Valid Email ID");
f.enquiry_email.focus();
return false;}

if(f.doctor_username.value == "")
{//alert("Enter the Doctor's username");
alert("Enter Doctor's Username");
f.doctor_username.focus();
return false;}

if(f.doctor_password.value == "")
{//alert("Enter the Doctor's password");
alert("Enter Doctor's Password");
f.doctor_password.focus();
return false;}

if(f.folder_name.value == "")
{//alert("Enter the Doctor's password");
alert("Enter Folder Name");
f.folder_name.focus();
return false;}
}

function MM_openBrWindow(theURL,winName,features) { 
  window.open(theURL, winName, features);}

document.frmAddPG.first_name.focus();

</script> 
