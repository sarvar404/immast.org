<?php
require_once ("../include/header.php");

$objContent 		= 	new FCKeditor('faq_answer');
$objFaq				= 	new tblOP("faq");
$objFU				= 	new tblOP("faq_user");
//$objFUCat			= 	new tblOP("faqcategory");
$objSpeciality 		= 	new tblOp("specialityMaster");

$arrGetRow			= 	$objFaq->getRow("faq_id = '$uid'");
//$getUser			= 	$objFU->getRow("user_id = '{$arrGetRow['user_id']}'");
//$url				=	($arrGetRow['user_id']) ? "listPostedFaq.php" : "listFaq.php";
if($_POST)
{
	$_POST['faq_answer']=addslashes($_POST['faq_answer']);
	if($uid)
	{
		$_POST['status']=1;
		$objError	=	$objFaq->update($_POST,"faq_id=".$uid);
		header("location:list_faq.php?pgNo=$pgNo&msg=u");
		exit;
	}else{
		$_POST['status']='1';
		$_POST['display']='Y';
		$objError	= $objFaq->insert($_POST,array('faq_answer'));
		//$msg 	= 	"a";
	}
}

$arrGetRow		= $objFaq->getRow("faq_id = '$uid'"); //pre($arrGetRow);
$mode			= ($uid) ? 'Edit' : 'Add';
pageTitle("FAQ MANAGEMENT");
pageLinks($linkId,$msg);
//$ddCategory		= $objFUCat->getOptions("category_id","category_name",$arrGetRow['category_id'],"status='1'","category_name ASC");
?>
<table width="95%" border="0" align="center" cellpadding="5" cellspacing="0" class="form_bg_content" >
<form name="pageContentManager" action="" method="post" onSubmit="return checkFaq(this);">	
	<tr>
		<td>&nbsp;</td>
	</tr>
	<tr style="display:none">
	    <td width="98" height="25" align="right" ><font color="#FF0000">*</font>Specility&nbsp;</td>
		<td width="861" colspan="3" align="left" >
		 <select name="speciality_id" class="textbox" style="width:400px;height:20px">
		 <option value="">Select</option>
		 <?php echo  $objSpeciality->getOptions("specialityId","speciality",$arrGetRow['speciality_id'],"status='1'","priority ASC");?></select>
	 </td>
  </tr>
  <tr>
	  <td width="98" height="25" align="right" ><font color="#FF0000">*</font>Question&nbsp;</td>
		<td width="861" colspan="3" align="left" >
	  <input name="faq_question" type="text" id="faq_question" class="textbox" style="width:580px;height:20px" value="<?php echo $arrGetRow['faq_question']?>"></td>
  </tr>
  <tr>
	  <td width="98" height="25" align="right" ><font color="#FF0000">*</font><strong>Answer</strong>&nbsp;</td>
	  <td colspan="3" align="left" valign="top">
	  <input name="frmAction" type="hidden" id="frmAction" value="">
	</font></td>
  </tr>
  <tr>
	<td colspan="4" align="center">
<?php
	//$objContent->ToolbarSet	= 	"WithoutSaveButton";
	$objContent->Value		= 	str_replace('<x>','',stripslashes($arrGetRow['faq_answer']));
	$objContent->Width		= 	'95%';  
	$objContent->Height		= 	'350';  
	$objContent->Create() ;
?>														
</td>
  </tr>
  <?php if($arrGetRow['display']=='N'){  ?>
  <tr>
  	<td>Display
	</td>	<td colspan="3" align="left" valign="top">
	 <select name="display" class="textbox"><option value="Y">Yes</option><option value="N">No</option></select>
	</font></td>
  </tr>
  <?php
  }
  ?>
  <tr>
	<td colspan="4" align="center">&nbsp;</td>
  </tr>
	  <tr>
		<td COLSPAN="5" ALIGN="CENTER">
			 <input type="image"  src="../images/save2.jpg" name="Submit"   />&nbsp;&nbsp;
      <a href="javascript:void(0)" onclick="document.pageContentManager.reset()"><img src="../images/reset2.jpg" border="0"></a></td>
	  </tr>
	  </form>	
</table>
<?php include("../include/footer.php");	?>
<script language="javascript">
function checkFaq(f)
{

	if(f.faq_question.value=="")
	{
		alert("Please Enter Faq Question");
		f.faq_question.focus();
		return false;
	}
	if(getEditorValue('faq_answer')=="")
	{
		alert("Please Enter Faq Answer");
		return false;
	}
}
document.pageContentManager.faq_question.focus();
</script>
