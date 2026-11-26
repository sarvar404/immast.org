<?php

	require_once("../include/header.php");

	require_once("../../class/files.php");

	$objContent1   = new FCKeditor('short_profile');	

	$objContent2   = new FCKeditor('profile');

	$obj_fck1   	= new FCKeditor('qualification');	

	$obj_fck2   	= new FCKeditor('membership');

	$obj_fck3   	= new FCKeditor('honours_awards');	

	//$obj_fck4   = new FCKeditor('clinical_focus');

	$obj_fck4   	= new FCKeditor('previous_experience');

	$obj_fck5   	= new FCKeditor('procedures');	

	//$obj_fck6   = new FCKeditor('clinic_hours');

	$obj_fck6   	= new FCKeditor('opd_schedule');

	$obj_fck7   	= new FCKeditor('education_fellowship');

	$obj_fck8   	= new FCKeditor('previous_experience1');

	#$obj_fck8   	= new FCKeditor('news_media');

	$obj_fck9   	= new FCKeditor('brief_profile');

	$obj_fck10  	= new FCKeditor('opdschedule');

	$objDoctors    = new tblOp("doctors");

	$objHospital 	= new hospitals("hospitalMaster");

	$objDocHospitals = new tblOp("doctor_hospitals");

	$objSpeciality = new tblOp("specialityMaster"); 

	$objProimage   = new tblOp("profile_image");

	$objNationality= new tblOp("nationality");

	$objPrefix= new tblOp("doctor_prefix");
	
	$objKeyWord= new tblOp("keywords");

	$keyMaster = $objKeyWord->getAll("keyword_status='1'","keyword_name");
	$spMaster = $objSpeciality->getAll("status='1'","speciality");

	$arrImgType	= array(".jpg", ".gif", ".png",".JPG", ".GIF", ".PNG");

	$arrayHospitals=array();

	$strPath	= "uploaded_files/doctors/";

    $hospitalSelectedId=$_SESSION['hospitalId'];

    $hdid=$_REQUEST['hdid'];

    $defaultNationality="86";

	

	if($_POST)

	{

       $_POST['profile'] = addslashes($_POST['profile']);

       $_POST['qualification'] = addslashes($_POST['qualification']);

       $_POST['brief_profile'] = addslashes($_POST['brief_profile']);       

       $_POST['membership'] = addslashes($_POST['membership']); 

       $_POST['honours_awards'] = addslashes($_POST['honours_awards']);

       $_POST['procedures'] = addslashes($_POST['procedures']);  

       $_POST['clinic_hours'] = addslashes($_POST['clinic_hours']);  
       
        $_POST['specialityId'] = implode(',',$_POST['specialityId']);  

       $_POST['hospitalId']= $_POST['add_hospital_Id'];
	    $cnt = count($_POST['keywords']);
       $keywordIds = implode($_POST['keywords'],",");
		
		$_POST['keywords'] = $keywordIds;  	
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

	      $objError = $objDoctors->insert($_POST);	

	      $newId= $objDoctors->insertId();

	      $hospital_preference 	= $_POST["hospital_preference"];

	      foreach($hospital_preference as $hosp)

	      {

	            $objDocHospitals->insert(array("doctor_id"=>$newId,"hospitalId"=>$hosp));

	      }

          if($_FILES['pi_image1'])

			  $objError = $objDoctors->uploadWithSave("pi_image1",$_FILES['pi_image1'],$strPath,"pi_image1_".$newId,"doctor_id='$newId'",$arrImgType);

		 if($_FILES['header_image'])

			  $objError = $objDoctors->uploadWithSave("header_image",$_FILES['header_image'],$strPath,"header_image_".$newId,"doctor_id='$newId'",$arrImgType);	  

               

	      $msg = 'a';

	    //}

          }else{			

	     

	    $objError = $objDoctors->update($_POST,'doctor_id='.$uid);

	    $objError =$objDocHospitals->delete("doctor_id=".$uid);

	    $newId    = $uid;

	    $hospital_preference 	= $_POST["hospital_preference"];

	      foreach($hospital_preference as $hosp)

	      {

	            $objDocHospitals->insert(array("doctor_id"=>$newId,"hospitalId"=>$hosp));

	

		     }

	    $newId    = $uid;

	   	    

	    if($_FILES['pi_image1'])

		  $objError = $objDoctors->uploadWithSave("pi_image1",$_FILES['pi_image1'],$strPath,"pi_image1_".$newId,"doctor_id='$newId'",$arrImgType);

             if($_FILES['header_image'])

		  $objError = $objDoctors->uploadWithSave("header_image",$_FILES['header_image'],$strPath,"header_image_".$newId,"doctor_id='$newId'",$arrImgType);

		  

	    $msg = '<span class="errortext"><img src="../../images/tick.gif" width="21" height="20" />&nbsp;'.UPDATED.'</span>';

	    header("location:list_doctors.php?msg=u");

	  }

        }

        

        if($pdid <> ""){

		$arrGetRow =	$objDoctors->getSingleField("pi_image1","doctor_id ='$pdid'");

		 $name = $arrGetRow['pi_image1'];

		 $path = DIR_ROOT."uploaded_files/doctors/".$name;

		 if(file_exists($path)){

				                unlink($path);

		 } 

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

	

	if($hdid <> "")

	{

		$arrGetRow =	$objDoctors->getSingleField("header_image","doctor_id ='$hdid'");

		$name = $arrGetRow['header_image'];

		$path = DIR_ROOT."uploaded_files/doctors/".$name;

		if(file_exists($path)){

			                unlink($path);

		} 

		$objError	=	$objDoctors->updateField(array('header_image' => ''),"doctor_id ='$hdid'");

		if($objError){ 

			//unlink($path);

			header("Location:add_doctors.php?uid=$hdid&msg=Header Image deleted successfully");

		}

		else

		{

			header("Location:add_doctors.php?uid=$hdid&msg=Error! cannot be deleted");

		}		

	}

	

        

	

	if($_REQUEST['uid'])

	{

        $getDoctor    = $objDoctors->getRow("doctor_id=".$_REQUEST['uid']);

	      $getDocData = $objProimage->getRow("doctor_id=".$_REQUEST['uid']);
		   $keywordIds = explode(",",$getDoctor['keywords']);

	      $hospitalSelectedId= $getDoctor['hospitalId'];

	      $getdoc_hospitals  = $objDocHospitals->getAll("doctor_id=".$_REQUEST['uid']);

	      if($getdoc_hospitals){

	      foreach($getdoc_hospitals as $vkey)

	      {

	         $arrayHospitals[]=$vkey['hospitalId'];

	      }

	    }

	      $defaultNationality=$getDoctor['nationality_id'];

        }

	//print_r($getDoctor);

	pageTitle("Doctors Management");

	pageLinks($linkId,$msg,2);	



?>

<script language="javascript" type="text/javascript" src="../scripts/ViewImage.js"></script>

<link href="../../scripts/ViewImage.css" rel="stylesheet" type="text/css">

<DIV id=preview_div style="DISPLAY: none; Z-INDEX: 110; POSITION: absolute"></DIV>



  <table width="95%" class="form_bg_content" align="center" cellpadding="1" cellspacing="1">

   <form action="" method="post" enctype="multipart/form-data" name="frmAddPG" onSubmit="return checkDoctor()">

   <tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left" width="25%">Prefix<?php echo ASTRIK; ?></td>

      <td><select name="doctor_prefix" id="doctor_prefix" class="input" style="width:55px;">

      <?php echo $objPrefix->getOptions("prefix_id","prefix",$getDoctor['doctor_prefix'],"status='1'","prefix ASC"); ?>

      </select></td>

    </tr>

    <tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left" width="25%">First Name<?php echo ASTRIK; ?></td>

      <td><input name="first_name" style="width:350px;" type="text" class="input" value="<?php echo $getDoctor['first_name']  ?>" style="width:350px;"/></td>

    </tr>

    <tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Last Name</td>

      <td><input name="last_name" style="width:350px;" type="text" class="input" value="<?php echo $getDoctor['last_name'] ?>"/></td>

    </tr>

    <!--tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Gender<?php echo ASTRIK;  ?></td>

      <td><!--<input name="designation" style="width:350px;" type="text" class="input" value="<?php echo $getDoctor['designation'] ?>"/>

      <?php

      	$male_status = ($getDoctor['gender']=='male')?'checked':'';

      	$female_status = ($getDoctor['gender']=='female')?'checked':'';

       ?>

      <input type = 'radio' id ='gender' name ='gender'  value= 'male' <?php print $male_status;  ?>>

      Male

	  <input type = 'radio' id ='gender' name ='gender'  value= 'female' <?php print $female_status; ?>>

	  Female

      </td>

    </tr-->

     <tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Designation<?php echo ASTRIK;  ?></td>

      <td><input name="designation" style="width:350px;" type="text" class="input" value="<?php echo $getDoctor['designation'] ?>"/></td>

    </tr>

    <tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Speciality<?php echo ASTRIK;  ?></td>

      <td><select name="specialityId[]" class="textbox" style="width:350px; height:120px;" multiple>

          <option value="">[Select Speciality]</option>

          <?php //echo $objSpeciality->getOptions("specialityId","speciality",$getDoctor['specialityId'],"status='1'","speciality ASC"); ?>
          
           <?php
           
           $specialityIdArr =explode(',',$getDoctor['specialityId']);
		  foreach($spMaster as $spkey =>$spval){
           if(in_array($spval['specialityId'],$specialityIdArr))
            {
            $selected = "selected";
            }
         
          else
          {
            $selected  = "";
          }
           ?>
          <option value="<?php echo $spval['specialityId'] ?>" <?php echo $selected ?>><?php echo $spval['speciality'] ?></option>
          <?php } ?>

      </select></td>

    </tr>

    <?php

  

       /* if($_SESSION['role_id']==1){

                $dataHospital=$objHospital->getOptions("hospitalId","hospitalName",$hospitalSelectedId,"status='1' and group_status='0'","priority,hospitalName ASC");

                $dataHospital1=$objHospital->getMultipleOptions("hospitalId", "hospitalName", $arrayHospitals, "status='1' and hospitalId!=".$hospitalSelectedId, "group_status DESC,hospitalName ASC");

        }

        else{

                $dataHospital=$objHospital->assignedHospitals("hospitalId","hospitalName",$hospitalSelectedId,"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");

                 $dataHospital1=$objHospital->assignedHospitalsMultipleOption("hospitalId", "hospitalName", $arrayHospitals, "h.status='1' and hospitalId!=".$hospitalSelectedId." and ur.userId='{$_SESSION['userid']}'", "group_status DESC,hospitalName ASC");  

        }*/

     ?>

    <!--<tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Primary Hospital<?php echo ASTRIK;  ?></td>

      <td><div style="padding:0px;width:130px;overflow:hidden;"><select name="add_hospital_Id" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">

          <option value="">[Select Hospital]</option>

          <?php echo $dataHospital ?>

      </select></div></td>

    </tr>

     	<tr>

    	<td align="right" width="5%">&nbsp;</td>

	  <td align="left">Secondary Hospitals</td>

	  <td  valign="top">

	  <div id="sectionDiv">

	  

	  <select name="hospital_preference[]"  multiple="MULTIPLE" class="textbox" id="hospital_preference" style="width:350px; height:120px;">

	  

		<?php

	

		 echo '<option value="a" '.((in_array('a', $arrayHospitals)) ? "selected" : "").'>All Sites</option>';

			 echo $dataHospital1 ?>

      </select>

	  </div>	  </td>

	  </tr>-->

    

    <!--tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Nationality<?php echo ASTRIK;  ?></td>

      <td><select name="nationality_id" class="textbox">

          <option value="">[Select Nationality]</option>

          <?php echo $objNationality->getOptions("nationality_id","nationality",$defaultNationality,"nationality_status='A'","nationality ASC"); ?>

      </select></td>

    </tr-->

    

    <!--tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Languages Spoken</td>

      <td><input name="spoken_languages" style="width:350px;" type="text" class="input" value="<?php echo $getDoctor['spoken_languages'] ?>"/></td>

    </tr-->

      

     

   <!-- <tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Board Certified in</td>

      <td><input name="certified_board" style="width:350px;" type="text" class="input" value="<?php//=$getDoctor['certified_board'] ?>"/></td>

    </tr>

     <tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Primary Place of Work</td>

      <td><input name="primary_work_place" style="width:350px;" type="text" class="input" value="<?php//=$getDoctor['primary_work_place'] ?>"/>

      </td>

    </tr>-->

    <!--tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Email ID For Enquiries<?php echo ASTRIK;  ?></td>

      <td><input name="enquiry_email" style="width:350px;" type="text" class="input" value="<?php echo $getDoctor['enquiry_email'] ?>"/></td>

    </tr-->

     

     <!--tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Telephone No:</td>

      <td><input name="contactno" style="width:350px;" type="text" class="input" value="<?php echo $getDoctor['contactno'] ?>"/></td>

    </tr-->

     <!--tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">For Appoitment Call:</td>

      <td><input name="mobileno" style="width:350px;" type="text" class="input" value="<?php echo $getDoctor['mobileno'] ?>"/></td>

    </tr-->

    <!--tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Personal Website</td>

      <td><input name="personal_website" style="width:350px;" type="text" class="input" value="<?php echo $getDoctor['personal_website'] ?>"/></td>

    </tr>

    

    <tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Facebook Link</td>

      <td><input name="facebook_link" style="width:350px;" type="text" class="input" value="<?php echo $getDoctor['facebook_link'] ?>"/></td>

    </tr-->

    

    

    

    <!--tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Blog Link</td>

      <td><input name="blog_link" style="width:350px;" type="text" class="input" value="<?php echo $getDoctor['blog_link'] ?>"/></td>

    </tr>

    

    

    

    

    <tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Linkedin Link</td>

      <td><input name="linkedin_link" style="width:350px;" type="text" class="input" value="<?php echo $getDoctor['linkedin_link'] ?>"/></td>

    </tr-->

    

    

    

    

    <!--<tr>

      <td align="right">&nbsp;</td>

      <td align="left">User Name <?php echo ASTRIK;  ?></td>

      <td><input name="doctor_username"  id="doctor_username" type="text" style="width:350px;" class="input"  value="<?php echo $getDoctor['doctor_username'] ?>" onblur="isExistDocUsername()"/></td>

    </tr>-->

    <!--<tr>

      <td align="right">&nbsp;</td>

      <td align="left">Password <?php echo ASTRIK;  ?></td>

      <td><input name="doctor_password" type="password" class="input" value="<?php echo $getDoctor['doctor_password'] ?>" style="width:350px;"/></td>

    </tr>-->

    <!--tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left" valign="top">Special Interests</td>

      <td-->	

	<!--<input name="special_interest" style="width:350px;" type="text" class="input" value="<?php//=$getDoctor['special_interest'] ?>"/>-->

	<!--textarea name="special_interest" style="height:50px;width:350px;" class="input" ><?php echo $getDoctor['special_interest'] ?></textarea-->      

      </td>

    </tr>

    <tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left" valign="top">Meta Title</td>

      <td><textarea name="meta_title" class="input" style="height:50px;width:350px;"><?php echo $getDoctor['meta_title'] ?></textarea></td>

    </tr>

    <tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left" valign="top">Meta Keywords</td>

      <td><textarea name="meta_tags" class="input" style="height:50px;width:350px;"><?php echo $getDoctor['meta_tags'] ?></textarea></td>

    </tr>

    <tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left" valign="top">Meta Description</td>

      <td><textarea name="meta_description" class="input" style="height:50px;width:350px;"><?php echo $getDoctor['meta_description'] ?></textarea></td>

    </tr>
<!--
    <tr>

      <td align="right">&nbsp;</td>

      <td align="left">Folder Name <?php echo ASTRIK;  ?></td>

      <td><input name="folder_name" id="folder_name" type="text" style="width:350px;" <?php if($_REQUEST['uid']) echo 'disabled';  ?> onblur="isExistFolderName()" class="input" value="<?php echo $getDoctor['folder_name'] ?>"/></td>

    </tr>
-->
    

    

    

    <tr>

      <td align="right">&nbsp;</td>

      <td align="left">Profile Photo</td>

      <td><input name="pi_image1" type="file" class="input" style="width:250px;"/>

<?php	 if($getDoctor['pi_image1']) {	

		list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/doctors/".$getDoctor['pi_image1']);  ?>

		<a href="#" onMouseOver="showtrail('<?php echo SITE_ROOT ?>uploaded_files/doctors/<?php echo $getDoctor['pi_image1'] ?>','<?php echo $getDoctor['first_name'] ?>',<?php echo $ImgWidth ?>,<?php echo $ImgHeight ?>)" onMouseOut="hidetrail();"><img src="../images/view.png" width="16" height="16" border="0"></a>&nbsp;&nbsp;&nbsp;

<a href="javascript:void(0)" onclick="deletePhoto(<?php echo $uid; ?>)"><img src="../images/b_drop.png" border="0" /></a>

<?php	 }  ?>

      </td>

    </tr>

    <tr>

      <td align="right">&nbsp;</td>

      <td align="left">Header Image</td>

      <td><input name="header_image" type="file" class="input" style="width:250px;"/>

<?php	 if($getDoctor['header_image']) {	

		list($ImgWidth, $ImgHeight, $type, $attr) = getimagesize(DIR_ROOT."uploaded_files/doctors/".$getDoctor['header_image']);  ?>

		<a href="#" onMouseOver="showtrail('<?php echo SITE_ROOT ?>uploaded_files/doctors/<?php echo $getDoctor['header_image'] ?>','<?php echo $getDoctor['first_name'] ?>',<?php echo $ImgWidth ?>,<?php echo $ImgHeight ?>)" onMouseOut="hidetrail();"><img src="../images/view.png" width="16" height="16" border="0"></a>&nbsp;&nbsp;&nbsp;

<a href="javascript:void(0)" onclick="deleteHeader(<?php echo $uid; ?>)"><img src="../images/b_drop.png" border="0" /></a>

<?php	 }  ?>

      </td>

    </tr>





<tr>

      <td align="right" width="5%">&nbsp;</td>

      <td align="left">Short Url</td>

      <td><input name="short_url" style="width:350px;" type="text" class="input" value="<?php echo $getDoctor['short_url'] ?>"/></td>

    </tr>


	 <tr>
      <td align="right" width="5%">&nbsp;</td>
      <td align="left">Tag Key Word<?php echo ASTRIK;  ?></td>
      <td><select name="keywords[]" class="textbox" style="width:350px; height:120px;" multiple="multiple">
          <option value="">[Select Keyword]</option>
         
          <?php// echo $objSpeciality->getOptions("specialityId","speciality",$getDoctor['specialityId'],"status='1'","speciality ASC"); ?>
          <?php 
		  foreach($keyMaster as $spkey =>$spval){
           if(in_array($spval['keyword_id'],$keywordIds))
            {
            $selected = "selected";
            }
         
          else
          {
            $selected  = "";
          }
           ?>
          <option value="<?php echo $spval['keyword_id'] ?>" <?php echo $selected ?>><?php echo $spval['keyword_name'] ?></option>
          <?php } ?>
      </select></div>
	  (Use Ctrl + Click to select multiple keywords)
	  </td>
    </tr>




<tr>

	 	<td align="right"></td>

      	<td align="left" colspan="2"></br>Brief Profile</td>

    </tr>

    <tr>

      	<td colspan="3" align="center">

      	

<?php

		$obj_fck9->Value	= str_replace('<x>','',stripslashes($getDoctor['brief_profile']));

		$obj_fck9->Width	= "100%";  

		$obj_fck9->Height	= 350;  

		$obj_fck9->Create();

 ?>      </td>

    </tr>





	
	
	
	<tr>

	 	<td align="right"></td>

      	<td align="left" colspan="2"></br>Contact details </td>

    </tr>

    <tr>

      	<td colspan="3" align="center">

      	

<?php

		$obj_fck4->Value	= str_replace('<x>','',stripslashes($getDoctor['previous_experience']));

		$obj_fck4->Width	= "100%";  

		$obj_fck4->Height	= 350;  

		$obj_fck4->Create();

 ?>      </td>

    </tr>


	
	
	
	 <tr>

	 	<td align="right"></td>

      	<td align="left" colspan="2"></br>Professional Memberships</td>

    </tr>

    <tr>

      	<td colspan="3" align="center">

      

<?php

		$obj_fck2->Value	= str_replace('<x>','',stripslashes($getDoctor['membership']));

		$obj_fck2->Width	= "100%";  

		$obj_fck2->Height	= 350;  

		$obj_fck2->Create();

 ?>      </td>

    </tr>


	
	
	
	
	 <tr>

	 	<td align="right"></td>

      	<td align="left" colspan="2"></br>Qualification</td>

    </tr>

    <tr>

      	<td colspan="3" align="center">

      

<?php

		$obj_fck7->Value	= str_replace('<x>','',stripslashes($getDoctor['education_fellowship']));

		$obj_fck7->Width	= "100%";  

		$obj_fck7->Height	= 350;  

		$obj_fck7->Create();

 ?>      </td>

    </tr>
	
	<!--
	
   	 <tr>

	 	<td align="right"></td>

      	<td align="left" colspan="2"></br>Qualification<?php echo ASTRIK;  ?></td>

    </tr>

    <tr>

      	<td colspan="3" align="center">

      	

<?php

		$obj_fck1->Value	= str_replace('<x>','',stripslashes($getDoctor['qualification']));

		$obj_fck1->Width	= "100%";  

		$obj_fck1->Height	= 350;  

		$obj_fck1->Create();

 ?>      </td>

    </tr>

   -->

   
<!--tr>

	 	<td align="right"></td>

      	<td align="left" colspan="2"></br>Awards & Honours  </td>

    </tr-->

    <!--tr>

      	<td colspan="3" align="center">

      	

<?php

		$obj_fck3->Value	= str_replace('<x>','',stripslashes($getDoctor['honours_awards']));

		$obj_fck3->Width	= "100%";  

		$obj_fck3->Height	= 350;  

		$obj_fck3->Create();

 ?>      </td>

    </tr-->
    

  

 

     <tr>
	 	<td align="right"></td>
      	<td align="left" colspan="2"></br>Previous Experience</td>
    </tr>
    <tr>
      	<td colspan="3" align="center">
<?php
		$obj_fck8->Value	= str_replace('<x>','',stripslashes($getDoctor['previous_experience1']));
		$obj_fck8->Width	= "100%";  
		$obj_fck8->Height	= 350;  
		$obj_fck8->Create();
 ?>      </td>
    </tr>

    

     

    <!--tr>

	 	<td align="right"></td>

      	<td align="left" colspan="2"></br>News / Press & Media Coverage</td>

    </tr>

    <tr>

      	<td colspan="3" align="center">

      	

<?php

	//	$obj_fck8->Value	= str_replace('<x>','',stripslashes($getDoctor['news_media']));

	//	$obj_fck8->Width	= "100%";  
//
	//	$obj_fck8->Height	= 350;  

		//$obj_fck8->Create();

 ?>      </td>

    </tr-->

   

    

    <tr>

	 	<td align="right"></td>

      	<td align="left" colspan="2"></br>Opd Schedule</td>

    </tr>

    <tr>

      	<td colspan="3" align="center">

      	

<?php

		$obj_fck10->Value	= str_replace('<x>','',stripslashes($getDoctor['opdschedule']));

		$obj_fck10->Width	= "100%";  

		$obj_fck10->Height	= 350;  

		$obj_fck10->Create();

 ?>      </td>

    </tr>





    

   <!-- <tr>

	 	<td align="right"></td>

      	<td align="left" colspan="2"></br>Procedures</td>

    </tr>

    <tr>

      	<td colspan="3" align="center">

      

<?php

		$obj_fck5->Value	= str_replace('<x>','',stripslashes($getDoctor['procedures']));

		$obj_fck5->Width	= "80%";  

		$obj_fck5->Height	= 150;  

		$obj_fck5->Create();

 ?>      </td>

    </tr>-->

 <!--   

    <tr>

	 	<td align="right"></td>

      	<td align="left" colspan="2"></br>OPD Schedule</td>

    </tr>

    <tr>

      	<td colspan="3" align="center">

      	

<?php

		$obj_fck6->Value	= str_replace('<x>','',stripslashes($getDoctor['opdschedule']));

		$obj_fck6->Width	= "80%";  

		$obj_fck6->Height	= 150;  

		$obj_fck6->Create();

 ?>      </td>

    </tr>-->

    

 

	<tr>

      <td height="10" colspan="3"></td>

    </tr>    <tr>

      <td colspan="3" align="center">

      <input type="image"  src="../images/save2.jpg" name="Submit"   />&nbsp;&nbsp;

      <a href="javascript:void(0)" onclick="javascript:window.location='add_doctors.php'"><img src="../images/reset2.jpg" border="0"></a>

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

window.onLoad = document.frmAddPG.first_name.focus();

	function deletePhoto(val)

	{

		r=confirm('Are you sure to delete');

		if(r==true) 

		{

			location.href="add_doctors.php?pdid="+val;

		} else return void(0);

		

		

	}

	

	function deleteHeader(val)

	{

		r=confirm('Are you sure to delete');

		if(r==true) 

		{

			location.href="add_doctors.php?hdid="+val;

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

var oFCKeditor			=	FCKeditorAPI.GetInstance('qualification');

	 f.qualification.value 	= 	oFCKeditor.GetXHTML();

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



if(f.add_hospital_Id.value == "")

{//alert("Please select speciality");

alert("Select a Hospital");

f.add_hospital_Id.focus();

return false;}





if(f.nationality_id.value == "")

{//alert("Please select speciality");

alert("Select a Nationality");

f.nationality_id.focus();

return false;}



if(f.enquiry_email.value == "" || f.enquiry_email.value.indexOf("@")==-1 || f.enquiry_email.value.indexOf(".")==-1)

{//alert("Please enter valid email address");

alert("Enter Valid Email ID");

f.enquiry_email.focus();

return false;}



/*

if(f.contactno.value == "")

{//alert("Enter the Doctor's username");

alert("Enter phone no");

f.contactno.focus();

return false;}



if(f.contactno.value!= "")

{//alert("Enter the Doctor's username");

if(isNaN(f.contactno.value)){

alert("Contact No should be numeric");

f.contactno.focus();

return false;

}

}

if(f.mobileno.value == "")

{//alert("Enter the Doctor's username");

alert("Enter mobile no");

f.mobileno.focus();

return false;}



if(f.mobileno.value!= "")

{//alert("Enter the Doctor's username");

if(isNaN(f.mobileno.value)){

alert("Mobile No should be numeric");

f.mobileno.focus();

return false;

}

}

*/

//if(f.doctor_username.value == "")

//{//alert("Enter the Doctor's username");

//alert("Enter Doctor's Username");

//f.doctor_username.focus();

//return false;}



//if(f.doctor_password.value == "")

//{//alert("Enter the Doctor's password");

//alert("Enter Doctor's Password");

//f.doctor_password.focus();

//return false;}



if(f.folder_name.value == "")

{//alert("Enter the Doctor's password");

alert("Enter Folder Name");

f.folder_name.focus();

return false;}

 if(f.qualification.value=="")

		{

			alert("Please Enter Qualification.");

			f.qualification.focus();

			return false;

		}

	

}



function MM_openBrWindow(theURL,winName,features) { 

  window.open(theURL, winName, features);}



document.frmAddPG.first_name.focus();



</script> 

