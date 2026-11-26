<?php
/***************************************************************************
	//Company	       	: <netBios Technologies>
	//Site 				: craftivf.com
	//Page 	         	: Enquiry Details.
	//Created By     	: Jasmin S
	//Created On    	: 30-oct-2009
	
*****************************************************************************/
require("../include/header.php");
$objContact	= new tblOp("patientMaster");
$objhospital	= new tblOp("hospitalMaster");

         $id = 	isset($_GET['uid']) ? $_GET['uid'] : ""; 
	$arrGetRow		= 	$objContact->getRow("userId = '$id'");
	$dataHospital= $objhospital->getSingleField("hospitalName","hospitalId='{$arrGetRow['hospitalId']}'");

pageTitle("PATIENT MASTER");
pageLinks($linkId);
	
	if($id <> "")
	{
	
?>

 <table width="95%" class="form_bg_content" align="center" cellpadding="1" cellspacing="1">
<tr>  <td colspan="4">&nbsp;</td></tr>
<tr>
  <td width="20%"></td>
  <td width="30%">Name</td>
  <td width="10%" align="left">:</td>
  <td width="40%" ><?php echo $arrGetRow['name']?></td>
  </tr>
  
<tr>
  <td width="20%"></td>
  <td><label for="checkbox_row_3">Email</label></td>
  <td align="left">:</td>
  <td ><a href="mailto:<?php echo $arrGetRow['email']?>" class="link"><?php echo $arrGetRow['email']?></a></td></tr>
<tr>
  <td width="20%"></td>
  <td valign="top">Address</td>
  <td align="left">:</td>
  <td ><?php echo nl2br($arrGetRow['address'])?></td></tr>
  <tr>
  <td width="20%"></td>
  <td width="30%">City</td>
  <td width="10%" align="left">:</td>
  <td width="40%" ><?php echo $arrGetRow['city']?></td>
</tr>
<tr>
<td width="20%"></td>
  <td width="30%">State</td>
  <td width="10%" align="left">:</td>
  <td width="40%" ><?php echo $arrGetRow['state']?></td>
</tr>

<tr>
  <td width="20%"></td>
  <td>Phone</td>
  <td align="left">:</td>
  <td ><?php echo $arrGetRow['phone']?></td>
  </tr>
<tr>
  <td width="20%"></td>
  <td>Mobile</td>
  <td align="left">:</td>
  <td ><?php echo $arrGetRow['mobile']?></td>
  </tr>

<tr>
  <td width="20%"></td>
  <td>Post date </td>
  <td align="left">:</td>
  <td ><?php echo date("d F Y",strtotime($arrGetRow['post_date']))?></td>
</tr>
<tr>
  <td width="20%"></td>
  <td>Hospital</td>
  <td align="left">:</td>
  <td ><?php echo $dataHospital['hospitalName']?></td>
</tr>
<tr>
  <td width="20%"></td>
  <td>OPD No </td>
  <td align="left">:</td>
  <td ><?php echo $arrGetRow['opd_no']?></td>
</tr>

<tr>
 
  <td align="center" colspan="4" style="padding-left:20px;padding-right:20px"><?php echo $arrGetRow['comments']?></td>
</tr>


<tr>  <td colspan="4">&nbsp;</td><tr>

<tr>  <td colspan="4">&nbsp;</td><tr>
</table>
<br /><br>
<?php
}
require("../include/footer.php");
?>
