<?php
require("../include/header.php");
$objpressRelease	= new tblOp("pressRelease");
$objNMedia	  		= new tblOp("news_media");
define("COUNT", 25);


	if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = 1;
               $msg="";
        }

		$_SESSION['search']['searchHospitalId']=$_REQUEST['searchHospitalId'] ? $_REQUEST['searchHospitalId'] :  $_SESSION['search']['searchHospitalId'];
		
		$_SESSION['search']['release_title']=$_REQUEST['release_title'] ? $_REQUEST['release_title'] :  $_SESSION['search']['release_title'];
             
                 $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];


$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;

$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
$slNo =$from+1;
$condition=1;


   

if($_GET["did"]){
	$objError		= $objpressRelease->delete("pr_id='{$_GET["did"]}'");
	header("location:list_pressrelease.php?msg=d");
}

if($_REQUEST['sid']){
	$status			= ($_GET["status"] == "1") ? "0" : "1";
	$objError		= $objpressRelease->update(array('pr_status' => $status), "pr_id = '{$_REQUEST['sid']}'");
	$msg="s";
	
}
	if($_POST)
	{
		$pr_id=	$_POST['pr_id'];
		$count	=	count($_POST['pr_id']);
		$prty	=	$_POST['priority'];
		for($i=0;$i < $count;$i++){
			$ObjErr = $objpressRelease->update(array("priority"=>$prty[$i]),"pr_id='$pr_id[$i]'");
			if(is_a($ObjErr, "PEAR_Error"))
			{
				header("location:list_pressrelease.php?m=1");
			}
			
		}
	}


	$condition="1";
	
	if($_SESSION['search']['searchHospitalId']){
		$condition.=" and hospitalId='{$_SESSION['search']['searchHospitalId']}'";	
	}
	if($_SESSION['search']['release_title']){
		$condition.=" and release_title like '".$_SESSION['search']['release_title']."%'";	
	}
	//echo $condition;
	$getAllpress		= $objpressRelease->getLimit($from, COUNT,$condition, "priority,release_date DESC");
	$totalPages1		= $objpressRelease->count($condition,"release_date");
	$totalPages		= ceil($totalPages1/COUNT);
	 $paginationStr 	= $objpressRelease->getPageLinkNew($pgNo, $totalPages, $urlPgNo, PAGE_SIZE);


pageTitle("PRESS RELEASE MANAGEMENT");
	$data_rightLink=rightSideLinks();
	?>
	<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
<form name="frmsearch" action="" method="POST">
 <tr height="35" valign="middle">
 	<td align="right" >Title&nbsp;</td><td>
		<input type="text" name="release_title" id="release_title" class="textbox" style="width:160px" value="<?php echo $_SESSION['search']['release_title']?>">
	</td>
	<?php
	/*
	 if($_SESSION['role_id']==1){
	        $hospitalData=$objHospital->getOptions("hospitalId","hospitalName",$_SESSION['search']['searchHospitalId'],"status='1'","priority,hospitalName ASC");
	 }
	 else{
	        $hospitalData=$objHospital->assignedHospitals("hospitalId","hospitalName",$_SESSION['search']['searchHospitalId'],"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
	 }
           
	?>
	<td align="right" >Hospital&nbsp;</td><td>
	<div style="padding:0px;width:130px;overflow:hidden;">
	<select name="searchHospitalId" id="searchHospitalId" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
		<option value="">Select</option>
		<?php echo $hospitalData?>
	</select>
	</div>
	</td>
	<?php*/?>
	<input type="hidden" name="flag" value="1" >
	<td><input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="hospitalReset();"><img src="../images/reset2.jpg" border="0" ></a></td><td width="80%"></td>
 </tr>
 
</form>
</table>
<?php	
 pageLinks($linkId,$msg);
?>
	

	<?php
	if($getAllpress){
	?>
	<form name="formname" method="post" action="" enctype="multipart/form-data">
	<table border="0" cellpadding="3" cellspacing="1" align="center" width="95%" class="form_bg_content">
	<tr class="rowhead"> 
	<td width="5%" height="22" align="center" class="subhead"><strong>SL#</strong></td>
	<td width="4%" class="rowhead" ><strong>Priority</strong></td>
	<td width="50%" align="left" class="subhead"><strong>Release Title </strong></td>
	
	<!--td width="17%" align="center" class="subhead"><strong>Release Date</strong></td-->
	 <?php if($data_rightLink){ ?>
	<td colspan="3" align="center" class="subhead"><strong>Action</strong></td>
	 <?php  } ?>	
	</tr>
	<?php
	$i = 1;			
	foreach($getAllpress as $key => $val)
	{
		if($val['pr_id']  <> "")
		{
			$getNewsPaper = $objNMedia->getRow("media_id={$val['media_id']}");
			?>				 
			<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>  
			<td height="22" align="center"><?php echo ((COUNT*$pgNo)-COUNT+$i)?><input type="hidden" name="pr_id[]" value="<?php echo $val['pr_id']?>"></td>
			<td style="padding-left:5px" align="center"><input type="text"  name="priority[]"  style="width:25px; text-align:right" class="textbox" value="<?php echo $val['priority']?>"/></td>
			<td align="left">&nbsp;<?php echo substr($val['release_title'],0,40)?>...</td>
			
			<!--td align="center"><?php echo date("M d, Y", strtotime($val['release_date']))?></td-->
			 <?php if($data_rightLink){ ?>
			<td align="center"><?php rightSideLinksAction($data_rightLink,$val['pr_id'],$val['pr_status']);?></td>
			 <?php  } ?>	
			</tr>
	<?php
		$i++;
		}
	}?>


	</table> 			 
	<table border="0" cellpadding="0" cellspacing="0" align="center" width="95%" class="form_bg_content">
	 <tr >
	                 <td colspan="2"><input  type="image" src="../images/priority.gif" name="submit"  ></td><td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
	        </tr>
	
	</table>
	
	</form>
	<?php
	}
	
	if(!$totalPages && $sector_id){
			echo '<table border="0" class="tbl_text"cellpadding="3" cellspacing="1" align="center" width="96%" >
	<tr class="errortext"> <td align="center"><b>Sorry,There is no data found</b></td></tr></table>';
	}
	?>
	

		
<?php
	include("../include/footer.php");
?>
<script>
function paginagtionLink(pageNo){
	
               location.href='list_pressrelease.php?pgNo='+pageNo;
}

function hospitalReset(){
	document.frmsearch.reset();
    location.href='list_pressrelease.php?flag=1';

}
</script>
