<?php
require("../include/header.php");
$objMediaGallery		= new tblOp("media_gallery");

$cond=1;
if (isset($_GET["did"])){
	$objError		= $objMediaGallery->delete("media_gallery_id='$did'");
	header("location:list_media-gallery.php?msg=d");
}

if ($_GET["sid"]){
	$status			= ($_GET["status"] == "1") ? "0" : "1";
	$objError		= $objMediaGallery->update(array('media_status' => $status), "media_gallery_id = '{$_GET["sid"]}'");
	$msg="s";
}


		

if($_POST){

	$media_gallery_id=	$_POST['media_gallery_id'];

	$count	=	count($_POST['media_gallery_id']);

	$prty	=	$_POST['priority'];

	for($i=0;$i < $count;$i++){

		$objMediaGallery->update(array("priority"=>$prty[$i]),"media_gallery_id=".$media_gallery_id[$i]);

	}

}

if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = 1;
}

$_SESSION['search']['searchHospitalId']=$_REQUEST['searchHospitalId'] ? $_REQUEST['searchHospitalId'] :  $_SESSION['search']['searchHospitalId'];
		
		$_SESSION['search']['media_title']=$_REQUEST['media_title'] ? $_REQUEST['media_title'] :  $_SESSION['search']['media_title'];
             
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
	
	if($_SESSION['search']['media_title']){
		$cond.=" and media_title like '".$_SESSION['search']['media_title']."%'";	
	}


	
	$getAllMedia		= $objMediaGallery->getLimit($from, COUNT,$cond, "");
	$totalPages1		= $objMediaGallery->count($cond,"");
	$totalPages		= ceil($totalPages1/COUNT);
	$paginationStr 	= $objMediaGallery->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
    pageTitle("List Banner Management");
	$data_rightLink=rightSideLinks();

?>
<table width="95%" border="0"cellpadding="2" cellspacing="1" align="center" class="tbl_content">
<!--form name="frmsearch" action="" method="POST">
 <tr height="35" valign="middle">
 	<td align="right" >Title&nbsp;</td><td>
		<input type="text" name="media_title" id="media_title" class="textbox" style="width:160px" value="<?php echo $_SESSION['search']['media_title']?>">
	</td>
	<input type="hidden" name="flag" value="1" >
	<td><input type="image" src="../images/search.gif"></td><td><a href="javascript:void(0)" onclick="hospitalReset();"><img src="../images/reset2.jpg" border="0" ></a></td><td width="80%"></td>
 </tr>
 
</form-->
</table>
<?php 
 //pageLinks($linkId,$msg);
?>
 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="list_media-gallery.php?linkId=45&activityId=1&flag=1"><img src="../images/list.gif" border="0"></a>&nbsp;&nbsp;<a href="add_mediagallery.php"><img src="../images/add2.jpg" border="0"></a>	
<?php 
 //$colspan=$data_rightLink ? "3" : "5";
//if($getAllMedia){
	?>
	
	<table border="0" cellpadding="3" cellspacing="1" align="center" width="95%" class="form_bg_content">
	<form name="formname" method="post" action="" enctype="multipart/form-data">
	<tr class="rowhead"> 
	<td width="4%" align="center" height="22" ><strong>SL#</strong></td>
	<td width="6%"  >Priority</td>
	<td width="70%" align="left" ><strong>Title </strong></td>
	<td colspan="4" align="center"><strong>Action</strong></td>
	</tr>
	<?php
	$i = 1;			
	foreach($getAllMedia as $key => $val)
	{
		if($val['media_gallery_id']  <> "")
		{
	      ?>				 
			<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>> 
			<td height="22" align="center" class="text"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$i)?><input type="hidden" name="media_gallery_id[]" value="<?php echo $val['media_gallery_id']?>">
			</td>
			
			<td style="padding-left:5px" align="center"><input type="text"  name="priority[]"  style="width:25px; text-align:right" class="textbox" value="<?php echo $val['priority']?>"/></td>
			
			<td align="left" class="text"><?php echo substr($val['media_title'],0,40)?>...</td>
			<td  align="center">
			  <a href="add_mediagallery.php?uid=<?php echo $val['media_gallery_id']?>">
			   <img border="0" title="Edit" alt="Edit" src="../images/pencil.png">
			  </a>&nbsp;&nbsp;&nbsp;
			  <?php
			   if($val['media_status']==1) 
			    {
			  ?> 
			   <a href="list_media-gallery.php?sid=<?php echo $val['media_gallery_id']?>&status=<?php echo $val['media_status']?>">
			     <img height="16" border="0" width="16" title="Deactivate" alt="Activate" src="../images/active.gif">
			   </a>&nbsp;&nbsp;&nbsp;
			  <?php
			    } else {
			  ?> 
			    <a href="list_media-gallery.php?sid=<?php echo $val['media_gallery_id']?>&status=<?php echo $val['media_status']?>">
			     <img height="16" border="0" width="16" title="Activate" alt="Activate" src="../images/deactive.gif">
			   </a>&nbsp;&nbsp;&nbsp
			  <?php
			    }
			  ?>
			 <a onclick="return window.confirm('Do you want to delete this Record ?')" href="list_media-gallery.php?did=<?php echo $val['media_gallery_id']?>"><img border="0" title="Delete" alt="Delete" src="../images/cross.gif"></a>
			</td>
			
			</tr>
	<?php
		$i++;
		}
	}
	?>
	
	</table> 			 
	<table border="0" cellpadding="0" cellspacing="0" align="center" width="95%" class="form_bg_content">
	 <tr >
	                 <td></td>
					 <td colspan="2"><input  type="image" src="../images/priority.gif" name="submit"  ></td>
					 <td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
	        </tr>
	</form>
	</table>
	
	
	
	
	
	
		
<?php
	include("../include/footer.php");
?>
<script language="javascript">
function paginagtionLink(pageNo){
	 location.href='list_media-gallery.php?pgNo='+pageNo;
}
function hospitalReset(){
	document.frmsearch.reset();
        location.href='list_media-gallery.php?flag=1';

}
</script>
