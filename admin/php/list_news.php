<?php
require("../include/header.php");
$objNewsEvents		= new tblOp("news");



$cond=1;
if (isset($_GET["did"])){
	$objError		= $objNewsEvents->delete("news_id='$did'");
	header("location:list_news.php?msg=d");
}

if ($_GET["sid"]){
	$status			= ($_GET["status"] == "1") ? "0" : "1";
	$objError		= $objNewsEvents->update(array('news_status' => $status), "news_id = '{$_GET["sid"]}'");
	$msg="s";
}

if($_REQUEST['fid']){
				//$objNewsEvents->update(array("featured"=>'N'),"");
				$featured		=	($_GET['featured']=='1') ? '0' : '1';	
				$objNewsEvents->updateField(array("featured"=>$featured)," news_id=".$_REQUEST['fid']);
				$msg="f";
}

	
if($_POST){
	$news_id=	$_POST['news_id'];
	$count	=	count($_POST['news_id']);
	$prty	=	$_POST['priority'];
	for($i=0;$i < $count;$i++){
		$objNewsEvents->update(array("priority"=>$prty[$i]),"news_id=".$news_id[$i]);
	}
}

if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = 1;
}

$_SESSION['search']['searchHospitalId']=$_REQUEST['searchHospitalId'] ? $_REQUEST['searchHospitalId'] :  $_SESSION['search']['searchHospitalId'];
		
		$_SESSION['search']['news_title']=$_REQUEST['news_title'] ? $_REQUEST['news_title'] :  $_SESSION['search']['news_title'];
             
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        
        $from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
	
	$cond=1;
	if($_SESSION['search']['searchHospitalId']){
		$cond.=" and hospitalId={$_SESSION['search']['searchHospitalId']}";	
	}
	
	if($_SESSION['search']['news_title']){
		$cond.=" and news_title like '".$_SESSION['search']['news_title']."%'";	
	}


	
	$getAllNews		= $objNewsEvents->getLimit($from, COUNT,$cond, "priority,featured DESC");
	$totalPages1		= $objNewsEvents->count($cond,"priority");
	$totalPages		= ceil($totalPages1/COUNT);
	 $paginationStr 	= $objNewsEvents->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);


pageTitle("List Media");
	$data_rightLink=rightSideLinks();

?>
<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
<form name="frmsearch" action="" method="POST">
 <tr height="35" valign="middle">
 	<td align="right" >News&nbsp;</td><td>
		<input type="text" name="news_title" id="news_title" class="textbox" style="width:160px" value="<?php echo $_SESSION['search']['news_title']?>">
	</td>
	<?php
	 /*if($_SESSION['role_id']==1){
	        $hospitalData=$objHospital->getOptions("hospitalId","hospitalName",$_SESSION['search']['searchHospitalId'],"status='1'","priority,hospitalName ASC");
	 }
	 else{
	        $hospitalData=$objHospital->assignedHospitals("hospitalId","hospitalName",$_SESSION['search']['searchHospitalId'],"h.status='1' and ur.userId='{$_SESSION['userid']}'","priority,hospitalName ASC");
	 }*/
           
	?>
	<!--<td align="right" >Hospital&nbsp;</td><td>
	<div style="padding:0px;width:130px;overflow:hidden;">
	<select name="searchHospitalId" id="searchHospitalId" class="textbox" onBlur="this.className='textbox';" onMouseDown="this.className='ctrDropDownClick';" onChange="this.className='textbox';">
		<option value="">Select</option>
		<?php echo $hospitalData?>
	</select>
	</div>
	</td>-->
	<input type="hidden" name="flag" value="1" >
	<td><input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="hospitalReset();"><img src="../images/reset2.jpg" border="0" ></a></td><td width="80%"></td>
 </tr>
 
</form>
</table>
<?php pageLinks($linkId,$msg);
	$colspan=$data_rightLink ? "3" : "5";
	if($getAllNews){
	?>
	
	<table border="0" cellpadding="3" cellspacing="1" align="center" width="95%" class="form_bg_content">
	<form name="formname" method="post" action="" enctype="multipart/form-data">
	<tr class="rowhead"> 
	<td width="4%" align="center" height="22" ><strong>SL#</strong></td>
	<td width="6%"  >Priority</td>
	<td width="70%" align="left" ><strong>News </strong></td>
	<td width="25%" align="left"><strong>Posted Date</strong></td>
	<?php if($data_rightLink){ ?>
	<td colspan="4" align="center"><strong>Action</strong></td>
	<?php  } ?>
	</tr>
	<?php
	$i = 1;			
	foreach($getAllNews as $key => $val)
	{
		if($val['news_id']  <> "")
		{
			$featured		=	'<a href="list_news.php?featuredid='.$val['news_id'].'&featured='.$val['featured'].'&pgNo='.$pgNo.'"><img src="../images/applications.gif" width="16" height="16" border=0 alt="Featured"></a>';
		$nonfeatured	=	'<a href="list_news.php?featuredid='.$val['news_id'].'&featured='.$val['featured'].'&pgNo='.$pgNo.'"><img src="../images/applications2.png" width="16" height="16" border=0 alt="Non Featured"></a>';
			?>				 
			<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>> 
			<td height="22" align="center" class="text"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$i)?><input type="hidden" name="news_id[]" value="<?php echo $val['news_id']?>"></td>
			<td style="padding-left:5px" align="center"><input type="text"  name="priority[]"  style="width:25px; text-align:right" class="textbox" value="<?php echo $val['priority']?>"/></td>
			<td align="left" class="text"><?php echo substr($val['news_title'],0,40)?>...</td>
			<td align="left" class="text"><?php echo date("M d,Y",strtotime($val['news_date']))?></td>
			
			<?php if($data_rightLink){ ?>
			<td  align="center"><?php rightSideLinksAction($data_rightLink,$val['news_id'],$val['news_status'],"","","",$val['featured']);?></td>
			<?php  } ?>
			</tr>
	<?php
		$i++;
		}
	}
	?>
	
	</table> 			 
	<table border="0" cellpadding="0" cellspacing="0" align="center" width="95%" class="form_bg_content">
	 <tr >
	                 <td colspan="2"><input  type="image" src="../images/priority.gif" name="submit"  ></td><td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
	        </tr>
	</form>
	</table>
	
	
	
	<?php
	}
	
	if(!$totalPages && $sector_id){
			echo '<table border="0" cellpadding="3" cellspacing="1" align="center" width="96%" >
	<tr class="errortext"> <td align="center"><b>Sorry,There is no data found</b></td></tr></table>';
	}
	?>
	
	
		
<?php
	include("../include/footer.php");
?>
<script language="javascript">
function paginagtionLink(pageNo){
	 location.href='list_news.php?pgNo='+pageNo;
}
function hospitalReset(){
	document.frmsearch.reset();
        location.href='list_news.php?flag=1';

}
</script>
