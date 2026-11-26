<?php
require_once("../include/header.php");
require_once("../FCKeditor/fckeditor.php");
	
$objContent 	=	new FCKeditor('news_content');

$objProcedure	= new	tblOp("remarkable_procudure");
$objHospital	= new	tblOp("hospitalMaster");

$procedure_id 		= isset($_GET['uid']) ? $_GET['uid'] : "";
$_POST['news_date']=date("Y-m-d H:m:s");


if($_POST["frmAction"] == "update"){
	if($procedure_id == ""){
	 
	             $_POST['posted_date'] =date("Y-m-d",strtotime($_POST['posted_date'])); 
		     $objError	= $objProcedure->insert($_POST);
		
			if(!is_a($objError, "PEAR_Error")){
				$msg 	= 	"a";
			}
	}
	if($procedure_id){	
		$objError	= $objProcedure->update($_POST,"procedure_id='$procedure_id'");
		
			if(!is_a($objError, "PEAR_Error")){
				header("Location:list_procedures.php?msg=u");
			}
		
	}
}

$arrGetAll		= $objProcedure->getRow("procedure_id ='$procedure_id'");
	
	
pageTitle("Remarkable Procedures");

 pageLinks($linkId,$msg,2);


?>
	
	<link href="../scripts/popcalendar.css" rel="stylesheet" type="text/css">
	
	<table width="95%" border="0" align="center" cellpadding="5" cellspacing="0" class="form_bg_content" >
	<form name="pageContentManager" action="" method="post"  enctype="multipart/form-data" onSubmit="return set_frmAction();">
	
	  
	<tr>
	<td width="29%" align="right">Procedure Title<font color="#FF0000"> *</font> </td>
	<td width="71%" colspan="3" align="left"><font class="normaltext">
	<input name="title" type="text" id="title" class="textbox" style="width:300px;" value="<?php echo $arrGetAll['title']?>">
	</font></td>
	</tr>
<tr> 
                                    <td height="25" align="right" class="titletext">Date</td>
                                    <td colspan="3" align="left" valign="top"> <input type="text" name="posted_date" id="posted_date" class="textbox" style="width:100px"value="<?php echo ($arrGetAll['posted_date'] ? date('d-m-Y',strtotime($arrGetAll['posted_date'])) : '')?>"/><a href="javascript:;" name="AnchorTo" id="AnchorTo" onClick="popUpCalendar(pageContentManager.image1, document.getElementById('posted_date'), 'dd-mm-yyyy')"><img src="../images/calendar.png" alt="Date Selector" name="image1" hspace="3" border="0" align="absmiddle" id="image1" onMouseOver="window.status='Pop up a calendar to select a date';return true" onMouseOut="window.status=''; return true;"></a></td>
                                  </tr>
	
	<tr>
	  <td align="left"><b>&nbsp;&nbsp;&nbsp;&nbsp;Description</b><font color="#FF0000"> *</font></td>
	  <td colspan="3" align="left">&nbsp;</td>
	  </tr>
	
	<td colspan="4" align="center" valign="top"><font class="normaltext">
	<input name="frmAction" type="hidden" id="frmAction3" value="update">
	</font></td>
	</tr>
	<tr>
	<td colspan="4" align="center">
	<?php
	$objContent->ToolbarSet	= "WithoutSaveButton";
	$objContent->Value		= $arrGetAll['news_content'];
	$objContent->Width		= "98%";  
	$objContent->Height		= 350;  
	$objContent->Create() ;
	?>	</td>
	</tr>
	<tr>
	<td COLSPAN="5" ALIGN="CENTER">
	 <input type="image"  src="../images/save2.jpg" name="Submit"   />&nbsp;&nbsp;
      <a href="javascript:void(0)" onclick="document.pageContentManager.reset()"><img src="../images/reset2.jpg" border="0"></a></td>
	</tr></form>
	</table>
	<br />
	
<?php
	include("../include/footer.php");
?>
<script>
//cursorfocus();
function set_frmAction(){
	frm=document.pageContentManager;
	var oFCKeditor=FCKeditorAPI.GetInstance('news_content');
	frm.news_content.value = oFCKeditor.GetXHTML();
	if(frm.title.value==""){
		alert("Please enter the Title");
		frm.title.focus();
		return false;
	}
	
	if(frm.news_content.value==""){
		alert("Please enter news description");
		oFCKeditor.Focus();
		return false;
	}
	
}

 document.pageContentManager.title.focus();


</script>
