<?php
	include("../include/header.php");
	$objEditor 	 = new FCKeditor('link_contents');
	$objLinks	 = new links();
	$objContents = new contents();
	$objEditor->BasePath = "../FCKeditor/";
	$linkId		= 	isset($_GET["linkid"]) ? $_GET["linkid"] : "";
	$contents	= 	isset($_REQUEST["link_contents"]) ? $_REQUEST["link_contents"] : "";
	if($Submit){
		$getCont		=	$objContents->fetchFullRow("link_id = '$linkId'");
		if($getCont['link_id']){
			$objContents->update(array("link_contents" => addslashes($contents)),"link_id='$linkId'");
		}else{
			$objContents->insert(array("link_id" => $linkId, "link_contents" => addslashes($contents)));
		}
    	 $msg="Data Saved";
	}
	$arrGetRow		= $objLinks->fetchFullRow("link_id = '$linkId'");
	$getCont		= $objContents->fetchFullRow("link_id ='$linkId'");
	echo pageTitle($arrGetRow['link_text']);
	FourpageLinks("List Links","displayLinks.php");
?>

<form name="pageContentManager" method="post" action="">
<input type="hidden" name="linkid" id="linkid" value="<?php echo $linkId ?>" />
  <table width="95%" border="0" cellspacing="0" cellpadding="0" align="center" class="form_bg_content">
    <tr>
      <td valign="top"><table width="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td align="left" valign="middle" height="10"></td>
          </tr>
          <tr>
            <td align="left" valign="middle"><center>
                <?php
					$objEditor->ToolbarSet	= "WithoutSaveButton";
					$objEditor->Value		= $getCont['link_contents'];
					$objEditor->Width		= '98%';  
					$objEditor->Height		= 350;  
					$objEditor->Create() ;
				?>
              </center></td>
          </tr>
          <tr>
            <td align="center" height="30"><input type="submit" name="Submit" value="Save" class="button"></td>
          </tr>
        </table></td>
    </tr>
  </table>
</form>
<br />
<?php	include("../include/footer.php");?>
