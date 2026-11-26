<?php
require_once ("../include/header.php");

$objContent = new FCKeditor('template_content');

	
	$objSubscribers		= new tblOp('subscribers');
	$objGroups			= new tblOp('groups');
	$objGroupmembers	= new tblOp('group_members');
	$objTemplates		= new tblOp('templates');
	$send_newsletter	= new tblOp('send_newsletter');
	
				$clickCount=0;
				if($_POST){	
						
						$error=$objTemplates->update(array("template_content"=>$template_content),"template_id='0'");
						
					if(!$_POST['Send']){
							echo '<script type = "text/javascript">';
							echo "window.open('showMsg.php?template=".$template_id."','','resizable=no,width=800,height=600, scrollbars=yes, left=200, top=50, screenX=250, screenY=100');";
							echo '</script>';
					}
					else{
						$clickCount ++;
						$_POST['send_on']		= date("Y-m-d");
						$_POST['news_subject']	= $_POST['nl_subject'];
						$strSubject				= $_POST['nl_subject'];
						$strFrom				= $_POST['nl_from'];
						$strTemplate			= $objTemplates->getRow("template_id = '{$_POST['template_id']}'");
						$arrGetUpdated			= $objTemplates->getRow("template_id = '0'");
						$grpid                  = $_POST['group_id'];
						$grpid                   =implode("','",$grpid);
						$arrGroupid				= $objGroupmembers->getAll("group_id IN('$grpid') AND gm_status='1'");
						
						$message				= $arrGetUpdated['template_content'] ;
						$temContent				= $strTemplate['template_content'] ;
						$temContent				= addslashes($strTemplate['template_content']);					
						
						eval("\$temContent = \"$temContent\";");
						if($arrGroupid && $clickCount=='1'){
						$erroe2	=	$send_newsletter->insert($_POST);											
						foreach($arrGroupid as $key => $val){
							$strGetRow	= $objSubscribers->getRow("subs_id = '{$val['subs_id']}' AND subs_status='1'");
							$mailChecks	= send_mail($strGetRow['subs_email'],$strSubject,$temContent,$strFrom);
						}

						if($mailChecks)
							 $msg = "Newsletter has been successfully send to the subscribers under the selected group";
							 $nl_subject="";
							 
						}
						else{
							$msg = "No subscribers exist in the selected group!";
						}
						}
					}
	
	$arrGetUpdated	= $objTemplates->getRow("template_id = '0'");
	
	pageTitle("Send Newsletter");
	echo "</br>";
	if($msg)
		require_once("../../include/message_area.php");	
	
?>
     
<form name="frmSend" method="post" action="" enctype="multipart/form-data" >
	<table width="96%" border="0" cellpadding="4" cellspacing="1" class="form_bg_content" align="center">
      <tr>
        <td width="398"  align="right" valign="middle" height="22" class="text"><span class="errortext">* </span>Subject</td>
        <td class="text" align="left" valign="middle" height="22" colspan="2"><input type="text" name="nl_subject" class="textbox" style="width:250px" value="<?php echo $nl_subject?>" />        </td>
      </tr>
      <tr>
        <td width="398" c="c" align="right" valign="middle" height="22" class="text"><span class="errortext">* </span>From</td>
        <td class="text" align="left" valign="middle" height="22" colspan="2"><input type="text" name="nl_from" class="textbox" value="saiwebtel2@gmail.com"  style="width:250px" /></td>
      </tr>
      <tr>
        <td width="398" align="right" valign="middle" height="22" class="text"><span class="errortext">* </span>Select template</td>
        <td width="245" class="deartxt" align="left" valign="middle" height="22"><select name="template_id" class="textbox"  style="width:230px" >
        	  <!--<option value="">Select Template</option>-->
            <?php echo $objTemplates->getOptions("template_id", "template_name", $template_id, "template_id<>'0' AND status = '1'");?>
        </select></td>
        <td width="352" class="normaltext" align="left" valign="middle" height="22"><span class="deartxt"><a href="#" onclick="showMassage()"><img src="../images/view.png" border="0" alt="View Template" /></a></span></td>
      </tr>
      <tr>
        <td align="right" valign="top" height="22" class="text"><span class="errortext">* </span>Select Group</td>
        <td class="deartxt" align="left" valign="middle" height="22"><select name="group_id[]" id="group_id" style="width:230px" multiple size=5 class="text">
                           
                            <?php echo $objGroups->getOptions("group_id","group_name",$group_id);?>
                          </select></td>
        <td class="normaltext" align="left" valign="middle" height="22">&nbsp;</td>
      </tr>
      <tr style="display:none;">
        <td  align="left" valign="middle" height="22" class="text">&nbsp;&nbsp;Message</td>
        <td class="normaltext" align="left" valign="middle" height="22" colspan="2"></td>
      </tr>
      <tr style="display:none;">
        <td height="22" colspan="3"  align="right" valign="middle" class="text">
		<div id="show_template">
            <?php
							//$objContent->ToolbarSet	= "WithoutSaveButton";
							$objContent->Value		= $arrGetUpdated['template_content'];
							$objContent->Width		= "100%";  
							$objContent->Height		= 400;  
							$objContent->Create();
						?>
        </div></td>
      </tr>
      <tr>
        <td width="398" class="normaltext" align="right" valign="middle"></td>
      </tr>
      <tr>
        <td width="398" class="normaltext" align="right" valign="middle" height="22">&nbsp;</td>
        <td class="normaltext" align="center" valign="middle" height="22" colspan="4"><div align="left">
          <a href="#" onclick="showMassage()"><input type="button" src="../images/preview.gif" name="preview" value="Preview"  class="button"></a>
          &nbsp;
            <input type="submit" name="Send" value="Send" class="button" onclick="return checkSend()" />
          &nbsp;
          <input type="reset" name="reset" value="Cancel" class="button"  />
        </div></td>
      </tr>
    </table>	
</form>
 <br />

<?php
	include("../include/footer.php");
?>
<script language="JavaScript">
function checkSend(){
	

	   if(document.frmSend.nl_subject.value==""){
			alert("Please enter subject");
			document.frmSend.nl_subject.focus();
			return false;	
	   }
	   
	   oSelect = document.getElementById ('group_id');

    var iNumSelected = 0;

    for (var iCount=0; oSelect.options[iCount]; iCount++) {
        if (oSelect.options[iCount].selected == true) {
            iNumSelected ++;
        }
    }

    if (iNumSelected==0) {
        alert ('Please select atleast one group');
        return false;
    }
	   
	 
	   
 }

function showMassage(){
	
	sel		= document.frmSend.template_id.selectedIndex;
	selval 	= document.frmSend.template_id.options[sel].value;
	
	window.open('showMsg.php?temp='+selval,'','resizable=no,width=800,height=500, scrollbars=yes, left=200, top=50, screenX=250, screenY=100');
	return;
}

document.frmSend.nl_subject.focus();

</script>


