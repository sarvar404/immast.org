<?php
	ob_start();
	include("../include/header.php");
	include("../../class/doctors.php");
	$objDoctors =  new doctors('doctors');
	$docid 	    = $_GET['docid'];
	 
	$sql 	    = "SELECT S.speciality_name, L.location_name, D.first_name, D.last_name,D.designation, D.opdschedule, D.enquiry_email,D.meta_title, D.meta_tags, D.short_profile,D.profile, D.doctor_username ,D.doctor_password, PI.pi_image1, PI.pi_image2, PI.pi_image3 FROM profile_image AS PI, doctors AS D  LEFT JOIN speciality AS S ON D.speciality_id = S.speciality_id LEFT JOIN location AS L ON D.location_id= L.location_id WHERE D.doctor_id = '$docid' AND PI.doctor_id = '$docid' GROUP BY D.doctor_id";
	//$docData	=	$objDoctors->joinQueryRow($sql);
	$docData	=	$objDoctors->get_doctor_details("d.doctor_id = '$docid'");
	pageTitle("Doctor Details");
?>	
<table  border="0" cellpadding="1" cellspacing="1" align="center" width="100%" height="300">	
 <tr height="22">
  <td align="center" valign="top">
   <table width="95%" border="0" cellspacing="2" cellpadding="3" class="form_bg_content">
    <tr>
     <td align="left" class="row_odd" valign="top" colspan="5"><b>Doctor details</b></td>
    </tr>
    <tr>
     <td width="3%" class="text">&nbsp;</td>     <td width="30%"align="left" class="text"><strong>Name</strong></td>
     <td width="1%" align="center" class="text"><strong>:</strong></td>
     <td width="60%" align="left" class="text" style="color:green;font-weight:bold;">Dr. <?php echo ucfirst($docData['format_name']);?></td>
     <td align="right"><img src="../../uploaded_files/doctors/<?php echo $docData['pi_image1'];?>" width="180" height="135"></td>
    </tr>
    <tr>
     <td width="3%" class="text">&nbsp;</td>
     <td width="30%"align="left" class="text"><strong>Gender</strong></td>
     <td width="1%" align="center" class="text"><strong>:</strong></td>
     <td width="60%" align="left" class="text"><?php echo ucfirst($docData['gender']);?></td>
    </tr>
    <tr>
     <td width="3%" class="text">&nbsp;</td>
     <td width="30%"align="left" class="text"><strong>Designation</strong></td>
     <td width="1%" align="center" class="text"><strong>:</strong></td>
     <td width="60%" align="left" class="text"><?php echo ucfirst($docData['designation']);?></td>
    </tr>
    <tr>
     <td width="3%" class="text">&nbsp;</td>
     <td width="30%"align="left" class="text"><strong>Speciality</strong></td>
     <td width="1%" align="center" class="text"><strong>:</strong></td>
     <td width="60%" align="left" class="text"><?php echo ucfirst($docData['speciality_name']);?></td>
    </tr>
    <tr>
     <td width="3%" class="text">&nbsp;</td>
     <td width="30%"align="left" class="text"><strong>Location</strong></td>
     <td width="1%" align="center" class="text"><strong>:</strong></td>
     <td width="60%" align="left" class="text"><?php echo ucfirst($docData['location_name']);?></td>
    </tr>
    <tr>
     <td>&nbsp;</td>
     <td align="left" class="text"><strong>Nationality</strong></td>
     <td width="1%" align="center" class="text"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['nationality'];?></td>
    </tr>
    <tr>
    
     <tr>
     <td>&nbsp;</td>
     <td align="left" class="text"><strong>Languages Spoken</strong></td>
     <td width="1%" align="center" class="text"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['spoken_languages'];?></td>
    </tr>
    <tr>
     <tr>
     <td>&nbsp;</td>
     <td align="left" class="text"><strong>Board Certified in</strong></td>
     <td width="1%" align="center" class="text"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['certified_board'];?></td>
    </tr>
    <tr>
    <tr>
     <td>&nbsp;</td>
     <td align="left" class="text"><strong>Primary Place of Work</strong></td>
     <td width="1%" align="center" class="text"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['primary_work_place'];?></td>
    </tr>
    <tr>
    <tr>
     <td>&nbsp;</td>
     <td align="left" class="text"><strong>Email ID For Enquiries</strong></td>
     <td align="center" class="text"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['enquiry_email'];?></td>
    </tr>
     <td>&nbsp;</td>
     <td align="left" class="text"><strong>User Name</strong></td>
     <td align="center" class="text"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['doctor_username'];?></td>
    </tr>
    <tr>
     <td>&nbsp;</td>
     <td align="left" class="text"><strong>Password</strong></td>
     <td align="center" class="text"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['doctor_password'];?></td>
    </tr>
    <tr>
     <td>&nbsp;</td>
     <td align="left" class="text"><strong>Meta Title</strong></td>
     <td align="center" class="text"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['meta_title'];?></td>
    </tr>
    <tr>
     <td>&nbsp;</td>
     <td align="left" class="text"><strong>Meta Tags</strong></td>
     <td align="center" class="text"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['meta_tags'];?></td>
    </tr>  
    <tr>
     <td>&nbsp;</td>
     <td align="left" class="text"><strong>Folder Name</strong></td>
     <td align="center" class="text"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['folder_name'];?></td>
    </tr> 
    <!--
    <tr>
     <td colspan="4">
      <table width="90%" align="center" cellpadding="0" cellspacing="0" border="0">
       <tr>
        <td><img src="../../uploaded_files/doctors/<?php echo $docData['pi_image1'];?>" width="180" height="135"></td>
        <td><img src="../../uploaded_files/doctors/<?php echo $docData['pi_image2'];?>" width="180" height="135"></td>
        <td><img src="../../uploaded_files/doctors/<?php echo $docData['pi_image3'];?>" width="180" height="135"></td>
       </tr>
      </table>
     </td>
    </tr>-->
    <tr>
     <td>&nbsp;</td>			
     <td align="left" class="text" valign="top"><strong>Qualification</strong></td>
     <td align="center" class="text" valign="top"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['qualification'];?></td>
    </tr>		
    <tr>
     <td>&nbsp;</td>			
     <td align="left" class="text" valign="top"><strong>Membership</strong></td>
     <td align="center" class="text" valign="top"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['membership'];?></td>
    <tr>
     <tr>
     <td>&nbsp;</td>			
     <td align="left" class="text" valign="top"><strong>Honours & Awards</strong></td>
     <td align="center" class="text" valign="top"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['honours_awards'];?></td>
    <tr>
    <tr>
     <td>&nbsp;</td>			
     <td align="left" class="text" valign="top"><strong>Clinical Focus</strong></td>
     <td align="center" class="text" valign="top"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['clinical_focus'];?></td>
    <tr>
    
     <tr>
     <td>&nbsp;</td>			
     <td align="left" class="text" valign="top"><strong>Procedures</strong></td>
     <td align="center" class="text" valign="top"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['procedures'];?></td>
    <tr>
    
    <tr>
     <td>&nbsp;</td>			
     <td align="left" class="text" valign="top"><strong>Clinical Hours</strong></td>
     <td align="center" class="text" valign="top"><strong>:</strong></td>
     <td align="left" class="text"><?php echo $docData['clinic_hours'];?></td>
    <tr>
    
     <td colspan="4" height="35" align="center"><input type="submit" name="Submit" value="BACK" class="button" onClick="history.go(-1);"></td>
    </tr>
   </table>
  </td>
 </tr>
</table><br>	
<?php
	include("../include/footer.php");
?>
