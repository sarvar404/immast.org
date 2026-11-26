<?php
	
	include("../include/header.php");
	$objcategory = new tblOp("faqcategory");
	define("COUNT",25);

	/*************Starts - DELETE***************/
    if($_REQUEST['did']){    	
    	$objcategory->delete("category_id=".$_REQUEST['did']);    	
    
    	header("location:list_faqcategory.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=d");
    }
	/**************Endss - DELETE***************/
	
	/*************Starts - UPDATE***************/
	if($_REQUEST['sid']){	
		
		$status = ($_GET['status']=='1') ? '0' : '1';
		$objcategory->updateField(array("status"=>$status),"category_id=".$_REQUEST['sid']);
		$msg="s";
	}
	/**************Ends - UPDATE***************/
	
	if($_POST && $_POST['isAdd']){
		$cond = "category = '".trim($_POST['category_name'])."' ";
		$res  = $objcategory -> getSingleField("category_name",$cond);
		
		
		if(!$res){
			$objcategory->insert(array("category_name"=>$_POST['category_name']));	
			header("location:list_faqcategory.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".ADDED);
		}	
		else{
			header("location:list_faqcategory.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Error - category Already Exists");
			
		}	
	}
	
	#...... Update...
	if($_POST && $_POST['isEdit'])	
	{
		$cond = "category_name = '".$_POST['category_name']."' AND category_id!=".$uid;
		$res  = $objcategory -> getSingleField("category_name",$cond);
		if(!$res)
		{
		$objcategory->update(array("category_name"=>$_POST['category_name']),"category_id=$uid");
		header("location:list_faqcategory.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".UPDATED);
		}else
		{
		header("location:list_faqcategory.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Error - Category Already Exists");	
		}
		/*$cond = "category_name = '".trim($_POST['category_name'])."' and category_id!=$uid";
		
		$res  = $objcategory -> getSingleField("category_name",$cond);
	
		if(!$res){
		
			$objcategory->update(array("category_name"=>$_POST['category_name'],"category_id=$uid"));	
				header("location:list_faqcategory.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=".UPDATED);
		}	
		else{
				header("location:list_faqcategory.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Error - category Already Exists");	
		}		*/
	}



	if($_REQUEST['flag']){
               unset($_SESSION['search']);
               $pgNo	 = 1;
        }
     
      
        
    	$_SESSION['search']['category_search']=$_REQUEST['category_search'] ? $_REQUEST['category_search'] : $_SESSION['search']['category_search'];
        
        $_SESSION['search']['pgNo']=$pgNo ? $pgNo : $_SESSION['search']['pgNo'];
        
		$con =1;
	
		if($_SESSION['search']['category_search']){
		//$_GET["pgNo"]=1;
			$cond .=" AND category_name LIKE '".$_SESSION['search']['category_search']."%'";	
		
		}
	
	if($uid){
		//$stateIdArr 	= $objcategory->getSingleField("category_name","category_id=$uid");
		//$countryIdArr 	= $objcategory->getSingleField("category_name","category_id={$stateIdArr['parentId']}");

		//$_SESSION['search']['search_category_id'] = $countryIdArr['category_id'];
		//$_SESSION['search']['search_stateId'] 	= $stateIdArr['category_id'];
		
	}	


	$from	 = $_SESSION['search']['pgNo'] * COUNT - COUNT;
	$sid	 = $_GET["sid"] ? $_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? $_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	$slNo =$from+1;
	
	
	  $cond="1";
	if($_SESSION['search']['category_search']){
		//$_GET["pgNo"]=1;
			$cond .=" AND category_name LIKE '".$_SESSION['search']['category_search']."%'";	
		
		}
    $arrcategory   	= $objcategory->getLimit($from,COUNT,$cond,"category_name");
 
    $totalPages1 	= $objcategory->count($cond);   
    $totalPages  	= ceil($totalPages1/COUNT);
    $paginationStr 	= $objHospital->getPageLinkNew($_SESSION['search']['pgNo'], $totalPages, $urlPgNo, PAGE_SIZE);
	       
	
	pageTitle("List category");
	$data_rightLink=rightSideLinks();
	
	
	
	
	
?>
<script language="JavaScript" type="text/JavaScript" src="../scripts/jquery.js"></script>
<table width="95%" border="0" cellpadding="2" cellspacing="1" align="center" class="tbl_content">
		<form name="frmspecialitysearch" action="" method="GET">
		
			<tr height="35" valign="middle">
				<td align="left" >Category</td><td><input type="text" name="category_search" id="category_search" class="textbox" style="width:250px" value="<?php echo $_REQUEST['category_search']?>">
				</td>
				<td align="left" ><input type="hidden" name="flag" value="1" class="textbox" style="width:180px">
				<input type="image" src="../images/search.gif"></td>
				<td ><a href="javascript:void(0)" onclick="greetingsReset();">
				<img src="../images/reset2.jpg" border="0" ></a></td><td width="50%"></td>
			</tr>
			</form>
		</table>
<script>
	function greetingsReset(){
		//document.getElementById('greetings_search').value="";
		//document.getElementById('pgNo').value="1";
		//document.frmspecialitysearch.submit()
		document.frmspecialitysearch.reset();
        location.href='list_faqcategory.php?flag=1';

	}
	</script>

<?php pageLinks($linkId,$msg,2);?>


<table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" height="300"> 
  <tr><td valign="top" align="center">
   <table width="95%" border="0" cellpadding="2" align="center" cellspacing="1" class="form_bg_content">
		<tr height="22" class="rowhead">
			<td width="4%"><strong>Sl#</strong></td>
			<td width="85%"  nowrap="nowrap"><strong>Category</strong></td>			
			<?php if($data_rightLink){ ?>
			<td  align="center" ><strong>Action</strong></td>
			<?php  } ?>
		</tr>
<?php
	
	if($arrcategory){
	
	foreach($arrcategory as $key=>$val)
	{
	
	         
?>

	<!--	<tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
			<td align="center"><?php echo ((COUNT*$pgNo)-COUNT+$key+1)?><input  name="category_id[]" align="right" type="hidden" value="<?php echo $val['category_id']?>" ></td>
			
			<td nowrap="nowrap" colspan=3><?php echo $val['category']?></td>
			
			<td align="center" >
			<?php 

			rightSideLinksAction($data_rightLink,$val['category_id'],$val['status'],$pgNo);?>
			
			</td>
		   </tr> -->
		  <?php 
	if($uid<>$val['category_id'])	{				
?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <td align="center"><?php echo ((COUNT*$_SESSION['search']['pgNo'])-COUNT+$key+1)?></td>
    <td ><?php echo $val['category_name']?></td>
    <?php if($data_rightLink){ ?>
    <td  align="center"><?php 

			rightSideLinksAction1($data_rightLink,$val['category_id'],$val['status'],$_SESSION['search']['pgNo'],$_REQUEST['state_category_id']);?></td>
			<?php  } ?>
   </tr>
  <?php } else { ?>
  <tr <?php echo (($key+1)%2==0) ? 'class=row_even' : 'class=row_odd' ?>>
    <form name="frmUserManagerUpdate" action="" method="post"  onsubmit="return checkcategoryName(this)">
      <td></td>
      <td ><input name="category_name" type="text" id="category_name" class="textbox" style="width:100%" value="<?php echo $val['category_name']?>"></td>
      <td  align="center"><input type="image" src="../images/save2.jpg" id="add" value="Add"></td>
      <input type="hidden" name="isEdit" id="isEdit" value="1">
      <input type="hidden" name="h_stateId" id="h_stateId" value="<?php echo $_SESSION['search']['search_stateId']?>">
      <input type="hidden" name="category_id" id="category_id" value="<?php echo $_SESSION['search']['search_category_id']?>">

      
    </form>
  </tr>
  <?php	
  			}		   

		 	
	}	
	}
	if($uid ==""){		?>
  <tr class="row_even" height="22"><td colspan="3" ><table width="100%" border="0" cellpadding="2" align="center" cellspacing="0" id="div_category" style="display:none"> <tr>
    <form name="frmUserManagerAdd" action="" method="post" onsubmit="return checkcategoryName(this)">
     <td></td>
      <td ><input name="category_name" type="text" id="category_name" class="textbox" style="width:500px"></td>
      <td  align="center"><input type="image" src="../images/save2.jpg" id="add" value="Add"></td>
      <input type="hidden" name="isAdd" id="isAdd" value="1">
      <input type="hidden" name="h_stateId" id="h_stateId" value="<?php echo $_SESSION['search']['search_stateId']?>">
      <input type="hidden" name="category_id" id="category_id" value="<?php echo $_SESSION['search']['search_category_id']?>">
    </td></tr></form></table>
  </tr>
  <?php }
		
	
	if($arrcategory){
?>			
		
		  <tr>
	               <td></td><td align="right" >Displaying <?php echo $slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?php echo $totalPages1?>&nbsp;&nbsp;</td><td > <table cellpadding="0" cellspacing="0" align="right"><?php echo $paginationStr?></table></td>
	        </tr>
<?php
}
else{
?>
<tr>
	                 <td colspan="3" align="center">No records found!</td>
	        </tr>
<?php
}
?>	        
	</table>
	</td></tr>
	
	</table>
	

	
	
	
<?php
	require_once("../include/footer.php");
	ob_end_flush();
?>
<script language="javascript">


function paginagtionLink(pageNo){
               location.href='list_faqcategory.php?pgNo='+pageNo+'&category_id=<?php echo $_REQUEST['category_id']?>&lid=<?php echo $lid?>&sid=<?php echo $sid?>&linkId=<?php echo $linkId?>';
}


function submitState(id){
	document.frmsearch.submit();	
}
</script>



<script>
function checkcategoryName(objForm)
{
	
	if(document.getElementById('category_name').value=="")
	{
		alert('Enter category Name');
		document.getElementById('category_name').focus();
		return false;
	}
	

	if($JQ_Obj("#search_stateId").val()=="" || $JQ_Obj("#search_stateId").attr("disabled"))
	{
		alert('Select a State');		
		document.getElementById('search_stateId').focus();
		return false;
	}
	
	document.getElementById('category_id').value=document.getElementById('search_category_id').value;
	document.getElementById('h_stateId').value=document.getElementById('search_stateId').value;
	
	
	return true;

}
function funshowpanel(){
       document.getElementById('div_category').style.display="";
       document.getElementById('category_name').focus();
}	

var $JQ_Obj = jQuery.noConflict();


function getState(id){

//STATE FILTERING
	if(id!=""){
			$JQ_Obj.ajax({
				url: "ajaxCommon.php",
				type:'POST',
				data: "action=STATE_COMBO&id=" + id,
				cache: false,
				success: function(html){	
					$JQ_Obj("#search_stateId").html(html);
					$JQ_Obj("#search_stateId").attr('disabled', false);		
				}
			})
	}else{
		$JQ_Obj("#search_stateId").attr('disabled', true);				
		$JQ_Obj("#search_stateId").val('');		
	}
}

function categoryReset(){
	 document.frmsearch.reset();
     category.href='list_faqcategory.php?flag=1';
}
</script>
