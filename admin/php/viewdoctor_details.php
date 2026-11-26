<?php
	ob_start();
	include("../include/header.php");
	$objRan_deatils	=	new randomization_deatils();
	$rnid 		=	$_GET['rnid'];
	$sql 		= 	"SELECT S.study_name,D.doctor_name,D.doctor_username,D.site_id,D.email_id,D.profile,D.country as dr_country,
					 RD.country,RD.site_no,RD.patient_no,RD.patient_dob,RD.randomization_no,RD.treatment_arm_allocated,
					 RD.study_medication_infusion_details,DATE_FORMAT(RD.date,'%d %M % %Y') as created_dtae,RD.rdid
					 FROM randomization_deatils as RD LEFT JOIN study AS S ON RD.study_id = S.study_id 
					 LEFT JOIN doctors AS D ON  RD.doctor_id = D.doctor_id
					WHERE RD.rdid = '$rnid' ";//WHERE D.doctor_id = '$rnid' ";
	$docData	=	$objRan_deatils->joinQueryRow($sql);
	
	pageTitle("&nbsp;Doctor Details");
?>	
<table  border="0" cellpadding="1" cellspacing="1" align="center" width="100%" height="300">	
	<tr height="22">
	  <td align="center" valign="top">
	  <table width="95%" border="0" cellspacing="2" cellpadding="3" class="form_bg_content">		 
		<tr>
		   <td align="left" class="row_odd" valign="top" colspan="4"><b>Randomization details</b></td>
	    </tr>
		<tr>
			<td>&nbsp;</td>			
		    <td align="left" class="text" valign="top"><strong>Randomization Number</strong></td>
		    <td align="center" class="text" valign="top"><strong>:</strong></td>
		    <td align="left" class="text" style="color:green;font-weight:bold;"><?php echo $docData['randomization_no'];?></td>
	    </tr>
		<tr>
		   <td>&nbsp;</td>
		    <td align="left" class="text"><strong>Site Number</strong></td>
		    <td align="center" class="text"><strong>:</strong></td>
		    <td align="left" class="text"><?php echo $docData['site_no'];?></td>
	    </tr> 		
		<tr>
			<td>&nbsp;</td>			
		    <td align="left" class="text" valign="top"><strong>Subject Number</strong></td>
		    <td align="center" class="text" valign="top"><strong>:</strong></td>
		    <td align="left" class="text"><?php echo $docData['patient_no'];?></td>
	    </tr>
		<tr>
		   <td>&nbsp;</td>
		    <td align="left" class="text"><strong>Country</strong></td>
		    <td align="center" class="text"><strong>:</strong></td>
		    <td align="left" class="text"><?php echo $docData['country'];?></td>
	    </tr> 
		<tr>
			<td>&nbsp;</td>			
		    <td align="left" class="text" valign="top"><strong>Date of Birth</strong></td>
		    <td align="center" class="text" valign="top"><strong>:</strong></td>
		    <td align="left" class="text"><?php echo $docData['patient_dob'];?></td>
	    </tr>
		<tr>
			<td>&nbsp;</td>			
		    <td align="left" class="text" valign="top"><strong>Treatment arm allocated</strong></td>
		    <td align="center" class="text" valign="top"><strong>:</strong></td>
		    <td align="left" class="text"><?php echo $docData['treatment_arm_allocated'];?></td>
	    </tr>
		<tr>
			<td>&nbsp;</td>			
		    <td align="left" class="text" valign="top"><strong>Study medication infusion details</strong></td>
		    <td align="center" class="text" valign="top"><strong>:</strong></td>
		    <td align="left" class="text"><?php echo $docData['study_medication_infusion_details'];?></td>
	    </tr>		 
		  <tr>
			<td width="3%" class="text">&nbsp;</td>
			<td width="30%"align="left" class="text"><strong>Doctor Name</strong></td>
			<td width="1%" align="center" class="text"><strong>:</strong></td>
			<td width="60%" align="left" class="text"><?php echo ucfirst($docData['doctor_name']);?></td>
		  </tr>
		  <tr>
			<td>&nbsp;</td>
			<td align="left" class="text"><strong>Study On</strong></td>
			<td width="1%" align="center" class="text"><strong>:</strong></td>
			<td align="left" class="text"><?php echo $docData['study_name'];?></td>
		  </tr>
		  <tr>
			<td>&nbsp;</td>
			<td align="left" class="text"><strong>Randomization No. Created On</strong></td>
			<td width="1%" align="center" class="text"><strong>:</strong></td>
			<td align="left" class="text"><?php echo $docData['created_dtae'];?></td>
		  </tr>		  		  						
		 <tr>
		    <td colspan="4" height="35" align="center"><input type="submit" name="Submit" value="BACK" class="button" style="width:123;height:26;border:none;" onClick="history.back();"></td>
	    </tr>
		</table>
	  </td>
  </tr>
</table><br>	
<?php
	include("../include/footer.php");
?>
