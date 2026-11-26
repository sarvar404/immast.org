<?php
require("../include/header.php");
$objAskSp		= new tblOp("ask_to_specialist");
$objAskRep		= new tblOp("ask_reports");
$ask_id=$_REQUEST['uid'];
$getData 	= 	$objAskSp->getRow("ask_id =$ask_id");

if($_POST['submit'])
{
	$content='<table width="98%" border="0" align="center" cellpadding="10" cellspacing="0" style="border:1px solid #5D5A55">
  <tr>
  	<td style="color:#000000;font-family:arial;font-size:12px;font-weight:normal">Dear <span style="color:#8E0C46;font-family:arial;font-size:13px"><b>'.$getData['name'].'</b></span><br><br><b>Ref:-Disease:- </b><br>'.$getData['disease'].', <br><br><strong>dated on:- </strong><span style="color:#04355F;font-family:arial;font-size:12px">'.date("d-M-Y",strtotime($getData['submit_date'])).'</span><br><br><strong>Description:-</strong><br>'.$getData['description'].'<br><br><br><br><strong>Reply:-</strong><br>'.$_POST['response'].'<br><br>With regards, FortisHealthCare.<br></td>
  </tr></table>';  	

  	$tomailID=$_POST['email'];
  	
	        if(!send_mail($tomailID,"Replay from FortisHealthCare Hospital",$content,$fromMail))	{
                         $msg="Message was not sent . ";
		}
		else
		{
		    $objError	= 	$objAskSp->update(array('response' =>$_POST['response'],"status"=>'2'),"ask_id=".$ask_id);		

		   if(!is_a($objError,"PEAR_Error"))
			header("location:list_ask_specialist.php?pgNo=$pgNo&ctype=$ctype");
		}
}
		
	$getReport	=	$objAskRep->getAll("ask_id =$ask_id");
	pageTitle("ASK TO SPECIALIST");
	
	
	
	                $str='<br><table width="94%" border="0" cellspacing="0" cellpadding="0" align="center"><tr> <td   valign="middle" align="left">';
	        	$str.='<a href="list_ask_specialist.php?linkId=22&activityId=1&flag=1" class="sidelink"><img src="../images/list.gif" border="0"></a>';     
	        	 
		       $str.='</td></tr></table>';
		echo $str;
	
?>

 <table width="95%"  align="center" cellpadding="0" cellspacing="0">

		<form name="frm" method="post" action="">
		<tr> 
	<td colspan="2" align="center" valign="middle">
	 <table width="100%" class="form_bg_content" align="center" cellpadding="5" cellspacing="1">
          <tr>
        <td width="48%" align="center" colspan="3" class="errortext"><?php echo $msg?></td>
      </tr>
      <tr>
        <td width="48%" align="right" >Name.</td>
        <td width="2%" align="center" >:</td>
        <td width="50%"  align="left"><?php echo $getData['name']?></td>
      </tr>
      <tr>
        <td align="right" >Address </td>
        <td align="center" >:</td>
        <td  align="left"><?php echo $getData['address']?></td>
      </tr>
      <tr>
        <td align="right" valign="top" >Phone</td>
        <td align="center" >:</td>
        <td  align="left" valign="top"><?php echo $getData['phone']?></td>
      </tr>
      <tr>
        <td align="right" valign="top" >Email</td>
        <td width="2%" align="center" >:</td>
        <td  align="left" valign="top"><?php echo $getData['email']?></td>
      </tr>
      <tr>
        <td align="right" valign="top" >Sex</td>
        <td align="center" >:</td>
        <td  align="left" valign="top"><?php echo $getData['sex']?></td>
      </tr>
      <tr>
        <td align="right" valign="top" >Age</td>
        <td align="center" >:</td>
        <td  align="left" valign="top"><?php echo $getData['age']?></td>
      </tr>
      <tr>
        <td align="right" valign="top" >Posted Date</td>
        <td align="center" >:</td>
        <td  align="left" valign="top"><?php echo date('d-F-Y',strtotime($getData['submit_date']))?></td>
      </tr>
      <tr>
        <td align="left" valign="top" ><strong>Disease</strong></td>
        <td align="center" >:</td>
        <td  align="left" valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="3" align="left" valign="top" ><?php echo $getData['disease']?></td>
        </tr>
      <tr>
        <td align="left" valign="top" ><strong>Symptoms</strong></td>
        <td align="center" >:</td>
        <td  align="left" valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="3" align="left" valign="top" ><?php echo $getData['symptoms']?></td>
        </tr>
	  
      <tr>
        <td align="left" valign="top" ><strong>Description</strong></td>
        <td align="center" >:</td>
        <td  align="left" valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="3" align="left" valign="top" ><?php echo $getData['description']?></td>
        </tr>
	  <tr><td colspan="4">&nbsp;</td></tr>
	  <?php
	  if($getReport>0)
	  {
	  ?>
      <tr>
        <td align="right" valign="top" ><strong>Report File</strong></td>
        <td align="center" ><strong>:</strong></td>
        <td  align="left" valign="top">&nbsp;</td>
      </tr>
      <tr>
        <td colspan="3" align="center" valign="top" ><table width="50%" border="0" cellpadding="4" cellspacing="1" class="form_bg_content">
            <tr class="rowhead">
              <td width="67%">File</td>
              <td width="33%" align="center">Download</td>
            </tr>
          <?php
		  foreach($getReport as $key => $val)
		  {
		  ?>
          <tr class="row_even">
            <td><?php echo $val['report_title']?></td>
              <td align="center"><a href="../../uploaded_files/ask_report/<?php echo $val['report']?>" target="_blank"><img src="../images/web_down.png" border="0" alt="Download" /></a></td>
            </tr>
          <?php } ?>
                </table></td>
        </tr>
	  <?php
	  }
	  ?>
    </table>
	  </td>
		</tr>
		<tr> 
			<td colspan="2" align="center" valign="middle">
			<table width="98%" border="0" cellpadding="0" cellspacing="0"  >
					<tr  class="form_bg_content" height="30">
					  <td align="left"   >&nbsp;&nbsp;<strong>Post Reply </strong></td>
			  </tr><tr>
					  <td   colspan="2" align="center"><textarea name="response" class="textbox" style="width:100%;height:100px"><?php echo $getData['response']?></textarea>
<input type="hidden" name="email" value="<?php echo $getData['email']?>">
</td>
					 </tr>
					<tr>
						<td align="center" height="30" colspan="2"><input name="submit" type="submit" value="Send Reply" class="button"></td>
					</tr>	
			  </table>
		  </td>
		  </tr>
  </form>
</table>
<?php
require("../include/footer.php");
?>
