<?php
	include("../include/header.php");
	$objGreetings	= new tblOp('greetings');
	
	if($_REQUEST['did']){
		$objGreetings->delete("greetings_id=".$_REQUEST['did']);
	       header("location:list_greetings.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=d");
	}
	if($_REQUEST['sid']){
		$status = ($_GET['status']=='1') ? '0' : '1';	
		$objGreetings->updateField(array("status"=>$status),"greetings_id=".$_REQUEST['sid']);
		$msg="s";
	}				if($_POST)	{		$greetings_id=	$_POST['greetings_id'];		$count	=	count($_POST['greetings_id']);		$prty	=	$_POST['priority'];		for($i=0;$i < $count;$i++){			$ObjErr = $objGreetings->update(array("priority"=>$prty[$i]),"greetings_id='$greetings_id[$i]'");			if(is_a($ObjErr, "PEAR_Error"))			{				header("location:list_social.php?m=1");			}		}	}
	if($_REQUEST['flag']){
		unset($_SESSION['search']);
		$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
	}
	
	 	$_SESSION['search']['greetings_search']=$_REQUEST['greetings_search'] ? $_REQUEST['greetings_search'] : $_SESSION['search']['greetings_search'];
        
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        
		$con =1;
	
		if($_SESSION['search']['greetings_search']){
		//$_GET["pgNo"]=1;
			$con .=" AND greetings_title LIKE '".$_SESSION['search']['greetings_search']."%'";	
		}
	//echo $con;
	
	define("COUNT", 25);
	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href=list_social.php?pgNo={pgNo}&sid=$sid&linkId=$linkId class=pagelink >{pgTxt}</a></td>";
	$slNo    = $from+1;
	
    $arrSpeciality = $objGreetings->getLimit($from, COUNT,$con, "greetings_title ASC");
    $totalPages1   = $objGreetings->count($con);
    $totalPages    = ceil($totalPages1/COUNT);
    $paginationStr = $objGreetings->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	pageTitle("List Social");
	$data_rightLink=rightSideLinks();
	
	
	
?>
<table width="95%" border="0" cellpadding="2" cellspacing="1" align="center" class="tbl_content">
		<!--form name="frmspecialitysearch" action="" method="GET">
		
			<tr height="35" valign="middle">
				<td align="left" >Greetings</td><td><input type="text" name="greetings_search" id="greetings_search" class="textbox" style="width:250px" value="<?php echo $_REQUEST['greetings_search']?>">
				</td>
				<td align="left" ><input type="hidden" name="flag" value="1" class="textbox" style="width:180px">
				<input type="image" src="../images/search.gif"></td>
				<td ><a href="javascript:void(0)" onclick="greetingsReset();">
				<img src="../images/reset2.jpg" border="0" ></a></td><td width="50%"></td>
			</tr>
			</form-->
		</table>
	

	
	
	<?php pageLinks($linkId,$msg,2);
	$colspan=$data_rightLink ? "3" : "5";
	
	?>
	<script>
	function greetingsReset(){
		//document.getElementById('greetings_search').value="";
		//document.getElementById('pgNo').value="1";
		//document.frmspecialitysearch.submit()
		document.frmspecialitysearch.reset();
        location.href='list_greetings.php?flag=1';

	}
	</script>
	
		<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
 			<form action="" method="post" name="frm">
 			<input type="hidden" name="pgNo" id="pgNo" class="textbox" style="width:250px" value="1">
 			<tr>
 				<td valign="top" align="center">
   					<table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
						<tr height="22" class="rowhead">
							<td width="5%"><strong>SL#</strong></td>                             <td width="4%" class="rowhead" ><strong>Priority</strong></td>
							<td width="85%" colspan="<?php echo $colspan?>"><strong>Title </strong></td>
							<?php if($data_rightLink){ ?>
							<td  align="center"><strong>Action</strong></td>
							<?php  } ?>

						</tr>
<?php
	if($arrSpeciality)
	{
	foreach($arrSpeciality as $key=>$val)
	{
		if($val['greetings_id'])					
		{         
?>
						<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?><input  name="greetings_id[]" align="right" type="hidden" value="<?php echo $val['greetings_id']?>" ></td><td style="padding-left:5px" align="center"><input type="text"  name="priority[]"  style="width:25px; text-align:right" class="textbox" value="<?php echo $val['priority']?>"/></td>
							<td colspan="<?php echo $colspan?>"><?php echo $val['greetings_title'];?></td>
							<?php if($data_rightLink){ ?>
							<td align="center">
							<?php rightSideLinksAction($data_rightLink,$val['greetings_id'],$val['status'],$_SESSION['search']['pgNo']);?>
							</td><?php  } ?>
						</tr>
<?php
		} 	
	}		
?>			
					  	<tr>
							<td colspan="2">
								<input  type="image" src="../images/priority.gif" name="submit"  >
							</td>
							<td align="right">Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;
							</td>
							<td colspan="3"> 
								<table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table>
							</td>
						</tr>
<?php } else {?>
						<tr height="22" class="row_even" align="center"><td colspan="5"><strong>No Records Found</strong></td></tr>
<?php } ?>					
					</table>
				</td>
			</tr>
			</form>
		</table>
	

<?php
	require_once("../include/footer.php");
	ob_end_flush();
?>
<script language="javascript">
	function paginagtionLink(pageNo){
		location.href='list_greetings.php?pgNo='+pageNo;
	}
</script>















