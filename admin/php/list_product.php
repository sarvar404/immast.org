<?php
	include("../include/header.php");
	include("../../class/speciality.php");
	$objProduct	= new tblOp('products');
	
	if($_REQUEST['did']){
		$objProduct->delete("id=".$_REQUEST['did']);
	    header("location:list_product.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=d");
	}
	if($_REQUEST['sid']){
		$status = ($_GET['status']=='1') ? '0' : '1';	
		$objProduct->updateField(array("status"=>$status),"id=".$_REQUEST['sid']);
		$msg="s";
		//header("location:list_product.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
	}
	if($_REQUEST['fid']){
		$featured = ($_GET['featured']=='1') ? '0' : '1';	
		$objProduct->updateField(array("featured"=>$featured),"productId=".$_REQUEST['fid']);
		$msg="f";
		//header("location:list_product.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId");
	}
	if($_REQUEST['flag']){
		unset($_SESSION['search']);
		$pgNo	 = $_GET["pgNo"] ? $_GET["pgNo"] : 1;
	}
	
	if($_POST){
	        $id=	$_POST['productId'];
	        $count	=	count($_POST['productId']);
	        $prty	=	$_POST['priority'];
	        for($i=0;$i < $count;$i++){
		        $objProduct->update(array("priority"=>$prty[$i]),"productId=".$id[$i]);
	        }
	        header("location:list_product.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=p");
        }
	
	 	$_SESSION['search']['product_search']=$_REQUEST['product_search'] ? $_REQUEST['product_search'] : $_SESSION['search']['product_search'];
        
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        
		$con =1;
	
		if($_SESSION['search']['product_search']){
		//$_GET["pgNo"]=1;
			$con .=" AND product LIKE '".$_SESSION['search']['product_search']."%'";	
		}
	//echo $con;
	
	define("COUNT", 25);
	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href=list_product.php?pgNo={pgNo}&sid=$sid&linkId=$linkId class=pagelink >{pgTxt}</a></td>";
	$slNo    = $from+1;
	
    $arrProduct = $objProduct->getLimit($from, COUNT,$con, "priority ASC");
    $totalPages1   = $objProduct->count($con);
    $totalPages    = ceil($totalPages1/COUNT);
    $paginationStr = $objProduct->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	pageTitle("List Product");
	$data_rightLink=rightSideLinks();
	
	
	
?>
<table width="95%" border="0" cellpadding="2" cellspacing="1" align="center" class="tbl_content">
		<form name="frmproductsearch" action="" method="GET">
		<input type="hidden" name="flag" value="1" class="textbox" style="width:180px">
			<tr height="35" valign="middle">
			
				<td align="left" width="50%">Product&nbsp;<!--</td><td>-->
				<input type="text" name="product_search" id="product_search" class="textbox" style="width:250px" value="<?php echo $_REQUEST['product_search']?>">
				</td>
				<td align="left" width="5%">
				<input type="image" src="../images/search.gif"></td>
				<td width="5%"><a href="javascript:void(0)" onclick="productReset();">
				<img src="../images/reset2.jpg" border="0" ></a></td><td width="40%">&nbsp;</td><td>&nbsp;</td>
			</tr>
			</form>
		</table>
	

	<?php 
	
	pageLinks($linkId,$msg,2);
	$colspan=$data_rightLink ? "3" : "5";
	
	?>
	<script>
	function productReset(){
		//document.getElementById('product_search').value="";
		//document.getElementById('pgNo').value="1";
		//document.frmproductsearch.submit()
		document.frmproductsearch.reset();
        location.href='list_product.php?flag=1';

	}
	</script>
	
		<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
 			<form action="" method="post" name="frm">
 			<input type="hidden" name="pgNo" id="pgNo" class="textbox" style="width:250px" value="1">
 			<tr>
 				<td valign="top" align="center">
   					<table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
						<tr height="22" class="rowhead">
							<td width="5%"><strong>SL#</strong></td>
							<td width="6%"  >Priority</td>
							<td width="85%" colspan="<?php echo $colspan?>"><strong>Product </strong></td>
							<?php if($data_rightLink){ ?>
							<td  align="center"><strong>Action</strong></td>
							<?php  } ?>

						</tr>
<?php
	if($arrProduct)
	{
	foreach($arrProduct as $key=>$val)
	{
		if($val['id'])					
		{ 
		//echo $val['featured'];        
?>
						<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
							<td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?><input  name="id[]" align="right" type="hidden" value="<?php echo $val['id']?>" ></td>
							<td style="padding-left:5px" align="center"><input type="text"  name="priority[]"  style="width:25px; text-align:right" class="textbox" value="<?php echo $val['priority']?>"/></td>
							<td colspan="<?php echo $colspan?>"><?php echo $val['name'];?></td>
							<?php if($data_rightLink){ ?>
							<td align="center">
							
							<?php rightSideLinksAction($data_rightLink,$val['id'],$val['status'],$_SESSION['search']['pgNo'],"","",$val['featured']);?>
							</td><?php  } ?>
						</tr>
<?php
		} 	
	}		
?>			
					  	<tr>
							<td colspan="2"><input  type="image" src="../images/priority.gif" name="submit"  ></td>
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
		location.href='list_product.php?pgNo='+pageNo;
	}
</script>