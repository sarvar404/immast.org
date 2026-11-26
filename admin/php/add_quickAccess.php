<?php
	include("../include/header.php");
	include("../../class/links.php");
	include("../../class/quick_access.php");
	
	$objQuickAccess = new tblOp("quickaccess");
	$objQAccess 		=  new quick_access('quick_access');
	$objLinkContent	 	= new tblOp('pagecontents');
	$objLinks		 	= new links('links');


if(isset($_POST['frmFlag']) && $_POST['clicked']==1)
{
 
   if(!$_REQUEST['uid'])
   { 
    $cond = "title = '".trim($_POST['title'])."' ";
		$res  = $objQuickAccess->getSingleField("title",$cond);
		
		if(!$res)
		{
		
		   $_POST['link_id'] = $_POST['list_links_id'];
		  echo $_POST['list_links_id'];
		 
		   $objQuickAccess->insert($_POST);
		  
		   if(!$objError)
		   {
		     header("location:list_quickAccess.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&m=1");
		   }
		}
		else
		{
		header("location:add_quickAccess.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=Error - Title Already Exists");
		}
	}
	else
	{
	  
	  $_POST['link_id'] = $_POST['list_links_id'];
	  $objError	= $objQuickAccess->update($_POST,"quickaccess_id=".$_REQUEST['uid']);
	 
		$newId=$_REQUEST['uid'];
		header("location:list_quickAccess.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&m=2");
		
	}
}
	
	if($_REQUEST['uid'])
	{
	   
	  $getData = $objQuickAccess->getRow("quickaccess_id=".$_REQUEST['uid']);
	  //echo $getData['link_id'];
	  echo "<br>";
	 if($getData['link_id'])
	  {
	      $arrLinks = $objLinks->getRow("link_id=".$getData['link_id']);
	     // echo $arrLinks['link_parent_id'];
	      switch($arrLinks['link_parent_id'])
	      {
	      case '1':
	               $link_id = $arrLinks['link_parent_id'];
	               break;
	      case '2' :
	               $link_id = $arrLinks['link_parent_id'];
	               break;
	       case '5' :
	               $link_id = $arrLinks['link_parent_id'];
	                break;  
	       default:
	                $arrSubLinks =  $objLinks->getRow("link_id=".$arrLinks['link_parent_id']);
	                 $link_id = $arrSubLinks['link_parent_id'];
	                 
	                 if($link_id<>1 && $link_id<>2 && $link_id<>5)
	                 {
	                   $arrSubsubLinks =  $objLinks->getRow("link_id=".$link_id);
	                   $link_id = $arrSubsubLinks['link_parent_id'];
	                 }
	                 else
	                 {
	                   $link_id = $arrSubLinks['link_parent_id'];
	                 }
	                 if($link_id==0)
	                 {
	                   $link_id = $arrSubLinks['link_id'];
	                 }
	                break;
	       }      
	  
	   
	}
}	

if(!$link_id)
{
$link_id = $_REQUEST['link_id'];
}
$arrGetLinks	= $objLinks->getAsArray($link_id);
	pageTitle(($uid?"Edit":"Add")." Quick Access");
	pageLinks($linkId);
	
	
	
	
	if($msg)
	require_once("../../include/message_area.php");
?>

<form name="frmSwap" method="post" onsubmit="return validate();" >	
		 <table width="94%" border="0" align="center" cellpadding="1" cellspacing="0" class="tbl_content">
 <input type="hidden" name="clicked" value="0" id ="clicked">
 <input type="hidden" name="type" value="<?php echo $getData['access_type']?>">
    <tr>
      <td width="35%" align="center">Title
          </td>
          <td width="5%">:
          </td>
          
          <td>
          <input type="title" name="title" value="<?php echo $getData['title']? $getData['title']:$_REQUEST['title']?>" class="textbox">
          </td>
          </tr>
          <tr>
          <td align="center">Access Type
          </td>
          <td>:
          </td>
          
          <td>
          <input type="radio" name="access_type" value="L" checked onClick="showLinkPart();" <?php echo $getData['access_type'] == "L" ? "checked" : "" ?>>Link
            <input type="radio" name="access_type" value="U" onclick="showUrlPart();" <?php echo $getData['access_type'] == "U" ? "checked" : "" ?> >Url
          </td>
          </tr>
          
          <tr id ="linkRow" <?phpif($getData && $getData['access_type']=='U'){?> style="display:none"<?php}?>>
          <td align="center">Select link
          </td>
          <td>:
          </td>
          
          <td>
          <?phpif(!$link_id){
          $link_id = $_REQUEST['link_id'];
          }
          ?>
          <select name="link_id" class="textbox" onChange="getSubLinksAll(this.value)">
         
                  		<option value="">Select Main Link</option>
                      <?php echo $objLinks->getOptions("link_id","link_text",$link_id,"link_parent_id='0' ")?>
                    </select>
          </td>
          </tr>
           <tr id="linkRow1" <?phpif($getData && $getData['access_type']=='U'){?> style="display:none"<?php}?> >
          <td align="center">Sub links
          </td>
          <td>:
          </td>
          
          <td>
          <div align="left"  >
           
                 <select  name="list_links_id" class="textbox" style="width:338px;height:20px"  id="mainNewsId">
								<option value="">Select </option>
								
								<?php
								if($arrGetLinks)
								foreach ($arrGetLinks as $val)
								{
								?>
								<option <?php echo ($getData['link_id'] == $val['id']) ? "selected" : ""?> value="<?php echo $val['id']?>" <?php echo ($arrGetData['link_parent_id'] == $val['id']) ? "selected" : ""?>>								<?php echo $val['text']?>
								</option>
								<?php
								}
								?>
								</select>
                      
                      
                    </div>
          </td>
          </tr>
          <tr id="urlRow1" <?phpif($getData && $getData['access_type']=='U'){?> style="display:'';"<?php}else{?>style="display:none;"<?php}?>>
           <td align="center">Link Url
          </td>
          <td>:
          </td>
          
          <td>
          <input type="text" name="link_url" value="<?php echo $getData['link_url']?>" class="textbox">
          </td>
       
          </tr>
          <tr>
          <td>
          </td>
          <td colspan="2">
          <input type="hidden" name="frmFlag" value="1">
			<input type="image"  src="../images/save2.jpg" name="Submit"  onclick="check();"/>&nbsp;&nbsp;
      <a href="javascript:void(0)" onclick="document.frmSwap.reset();document.frmSwap.title.focus();"><img src="../images/reset2.jpg" border="0"></a>
          </td>
          </tr>
  </table>
</form>
<script language="javascript">

 var $JQ_Obj = jQuery.noConflict();
  
	$JQ_Obj(document).ready(function() {  //DIOABEL THE RUGHT CLICK BY MAHESH
        
      
    }); 

function checkAllinList(){
	if(document.frmSwap.elements["added_links_id[]"].length == 0){
		alert('Please add atleast one link to the list');
		return false;
	}
	else{
		for(i=0; i<document.frmSwap.elements["added_links_id[]"].length ;i++) 
		{
			document.frmSwap.elements["added_links_id[]"][i].selected=true;		
		}

	return true;
	}	
}
function check()
{
  
  document.getElementById('clicked').value = 1;
  document.frmSwap.submit();
  
}
function swapMainCategory(from_id,to_id)
{	
		var x=document.getElementById(to_id);					
		
		
		var flagf=0;	
		for(i=0; i<document.frmSwap.elements[from_id].length ;i++) 
		{
			flagf=0;
			 if(document.frmSwap.elements[from_id][i].selected)
			 { 
			 		
			 		for(j=0; j<document.frmSwap.elements[to_id].length ;j++) 
					{
						if(document.frmSwap.elements[from_id][i].value == document.frmSwap.elements[to_id][j].value){	
							alert(' Quick Link \''+frmSwap.elements[from_id][i].text+'\' is already present in the list');
							flagf=1;
						}			
					}
					
					if(flagf){
						continue;
					}
					var y=document.createElement('option');
					y.value=document.frmSwap.elements[from_id][i].value;
					y.text=document.frmSwap.elements[from_id][i].text;
				  try
					{
						x.add(y,null);
					}
				  catch(ex)
					{
						x.add(y);
					}   	

					
					//document.frmSwap.elements[from_id].remove(i);
			 }
	
		}
	}

	
function swapRegCategory(from_id,to_id)
{	
		var x=document.getElementById(to_id);
		
		for(i=0; i<document.frmSwap.elements[from_id].length ;i++) 
		{
			 if(document.frmSwap.elements[from_id][i].selected)
			 { 
					document.frmSwap.elements[from_id].remove(i);
					
			 }
	
		}
	}
	
function mainLinkChanged(){

	/*if(document.frmSwap.elements["added_links_id[]"].length > 0){
		for(i=0; i<document.frmSwap.elements["added_links_id[]"].length ;i++){
			document.frmSwap.elements["added_links_id[]"][i].selected=true;		
		}
	}	*/
document.frmSwap.submit();

}	

/*if('<?php echo $uid?>'){

for(i=0; i<document.frmSwap.elements["added_links_id[]"].length ;i++) 
		{
			if(document.frmSwap.elements["added_links_id[]"][i].value == '<?php echo $uid?>')
			document.frmSwap.elements["added_links_id[]"][i].selected=true;		
		}
}*/		
function showLinkPart()
	{
		
		document.getElementById("linkRow").style.display = '';
		document.getElementById("linkRow1").style.display = '';
		document.getElementById("urlRow1").style.display = 'none';
		
	}
	function showUrlPart()
	{
		
		document.getElementById("linkRow").style.display = 'none';
		document.getElementById("linkRow1").style.display = 'none';
		document.getElementById("urlRow1").style.display = '';
		
		
	}
	function getSublinks(id)
{

	var myAjax	=	new Ajax.Request('ajaxCommon.php?action=SUB_LINKS&link_id='+id, {
				method:'get',
				onComplete:function(hr){
					var response	=	hr.responseText;
					$myDoll('mainNewsId').innerHTML	=	response;

				}
			}
		);
	
}

function getSubLinksAll(id){
         $JQ_Obj.ajax({
		type: "POST",
		url: "ajaxCommon.php",
		
		data: "link_id="+id+"&action=SUB_LINKS",
		cache: false,
		success: function(html){
			$JQ_Obj("#mainNewsId").html(html);
		}
	});
}
</script>
<br />
<?php	include("../include/footer.php");?>
