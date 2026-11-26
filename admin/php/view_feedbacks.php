<?php
require("../include/header.php");
$objFeedbacks	= new tblOp("feedbacks_user");


         $id = 	isset($_GET['uid']) ? $_GET['uid'] : ""; 
	$arrGetRow		= 	$objFeedbacks->getRow("feedback_id = '$id'");
	

pageTitle("View User Feedbacks");
pageLinks($linkId);
	
	if($id <> "")
	{
	
?>

 <table width="95%" class="form_bg_content" align="center" cellpadding="1" cellspacing="1">
<tr>  <td colspan="4">&nbsp;</td></tr>
<tr>
  <td width="20%"></td>
  <td width="30%">First Name</td>
  <td width="10%" align="left">:</td>
  <td width="40%" ><?php echo $arrGetRow['first_name']?></td>
  </tr>
<tr>
  <td width="20%"></td>
  <td width="30%">Last Name</td>
  <td width="10%" align="left">:</td>
  <td width="40%" ><?php echo $arrGetRow['last_name']?></td>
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
  <td width="30%">Country</td>
  <td width="10%" align="left">:</td>
  <td width="40%" ><?php echo $arrGetRow['country']?></td>
</tr>

<tr>
  <td width="20%"></td>
  <td>Phone</td>
  <td align="left">:</td>
  <td ><?php echo $arrGetRow['phone']?></td>
  </tr>


<tr>
  <td width="20%"></td>
  <td>Post date </td>
  <td align="left">:</td>
  <td ><?php echo date("d F Y",strtotime($arrGetRow['posted_date']))?></td>
</tr>
<tr>
  <td width="20%"></td>
  <td valign="top">Comments </td>
  <td align="left" valign="top">:</td>
  <td style="text-align:justify;"><?php echo nl2br($arrGetRow['comments'])?></td>
</tr>

<tr>
 
  <td align="center" colspan="4" style="padding-left:20px;padding-right:20px"><a href="list_feedbacks.php">Back to list</a></td>
</tr>


<tr>  <td colspan="4">&nbsp;</td><tr>

<tr>  <td colspan="4">&nbsp;</td><tr>
</table>
<br /><br>
<?php
}
require("../include/footer.php");
?>
