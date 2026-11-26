<?php
	include("../include/header.php");
	require_once("../../class/links.php");
	
	$objEditor 	 		= new FCKeditor('link_contents');
	$objLinks	 		= new links('links');
	$objLinkContent	 	= new tblOp('pagecontents');
	$objHospital	 	= new tblOp('hospitalMaster');
	
	

	if($_POST){
		$_REQUEST["edit_hospitalId"] = $_REQUEST["edit_hospitalId"]?$_REQUEST["edit_hospitalId"]:$_SESSION['hospitalId'];	
		$contents		= 	isset($_REQUEST["link_contents"]) ? $_REQUEST["link_contents"] : "";
		
		$commonToAllSites	=	$objLinks->getSingleField("commonContent","link_id = '$uid'");
		
		if($commonToAllSites['commonContent']==""){
			$hospId = 0;
			$getCont		=	$objLinkContent->getSingleField("content_id","link_id = '$uid' and hospitalId=0");
			$comContent=1;        
		}
		else{
			$hospId = $_REQUEST["edit_hospitalId"];
			$getCont['content_id']=$_REQUEST['content_edit_id'];
			$comContent=0;
		}
		
		if($getCont['content_id']){
			$dupRec = $objLinkContent->getSingleField("content_id","link_id = '$uid' and hospitalId=$hospId and content_id !={$getCont['content_id']}");
			
			if(!$dupRec){
				$objLinkContent->update(array("link_contents" => addslashes($contents),"hospitalId"=>$hospId),"content_id='{$getCont['content_id']}' ");
				header("location:list_links.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg=u&cc=$comContent");
				exit;
			}
			else{
				header("location:list_links.php?pgNo=$pgNo&lid=$lid&linkId=$linkId&msg_error=Error - Content already set for the selected hospital");
				exit;
			}	
			
		}else{
			$objLinkContent->insert(array("link_id" => $uid, "link_contents" => addslashes($contents),"hospitalId"=>$hospId));
			header("location:list_links.php?pgNo=$pgNo&lid=$lid&sid=$sid&linkId=$linkId&msg=a&cc=$comContent");
		}
		
		
    	
	}
	
	//home,toplink,patient,left link,footer
	//$arrGetRow		= $objLinks->fetchFullRow("link_id = '$link_id'");
	/*$commonToAllSites	=	$objLinks->getSingleField("commonContent","link_id = '$uid'");
		
	if($commonToAllSites['commonContent']==""){
		$getCont = $objLinkContent->getRow("link_id ='$uid' and hospitalId=0","link_id");	
	}
	else{
		$getCont = $objLinkContent->getRow("link_id ='$uid' and hospitalId={$_SESSION['hospitalId']}","link_id");
	}*/	
	
	if($uid){
		$getCont = $objLinkContent->getRow("link_id ='$uid'","link_id");		
	}

	

	//$hospN = $objHospital->getSingleField("hospitalName","hospitalId={$_SESSION['hospitalId']}");
	$linkN = $objLinks->getSingleField("link_text","link_id=$uid");
	pageTitle($linkN['link_text']." - ".$hospN['hospitalName']);
	pageLinks($linkId);
?>



  <table width="95%" border="0" cellspacing="0" cellpadding="0" align="center" class="form_bg_content">
  <form name="pageContentManager" method="post" action="">
    <tr>
      <td valign="top"><table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td align="left" valign="middle" height="10"></td>
          </tr>
          
          <?php if($getCont && $commonToAllSites['commonContent']==1){?>
          <!--<tr>
            <td align="left" valign="middle" height="10" class="form_bg_content_hidden_items" width="10%">Hospital:</td>
             <td align="left" valign="middle" height="10">
             <select name="edit_hospitalId" id="edit_hospitalId" class="textbox" style="width:120px">
				<?php echo $objHospital->getOptions("hospitalId","hospitalName",$getCont['hospitalId'],"","hospitalName ASC");?>
			</select>
             
             </td>
          </tr>   
          <tr>       
          	<td colspan=2>&nbsp;</td>
          </tr>	-->
          
          <?php }?>
          
          <tr>
            <td align="left" valign="middle" colspan=2><center>
                <?php
					//$objEditor->ToolbarSet	= "WithoutSaveButton";
					$objEditor->Value		= str_replace('<x>','',stripslashes($getCont['link_contents']));
					$objEditor->Width		= '98%';  
					$objEditor->Height		= 350;  
					$objEditor->Create() ;
				?>
              </center></td>
          </tr>
          <tr>
            <td align="center" height="30" colspan=2> <input type="image"  src="../images/save2.jpg" name="Submit"  tabindex="13" /></td>
          </tr>
        </table></td>
    </tr>
    	<input type="hidden" name="content_edit_id" value="<?php echo $getCont['content_id']?>">
    </form>
  </table>

<br />
<?php	include("../include/footer.php");?>
