<?php
ob_start();
require_once("../include/header.php");

	#... Initialize...
	$objRights	=	new adminRight();	
	$objAdmin	=	new admin();
	$objLinks	=	new adminlinks();	
	
					#..... Update Rights...
	if($Submit)	
	{
		$right	=	implode("|",$_POST['rights']);			
		$isExst = $objRights->getSingleField("userid","userid='$uid'");
		if($isExst)
			$objRights->update(array("rights"=>$right,"userid"=>$uid),"userid='$uid'");			
		else
			$objRights->insert(array("rights"=>$right,"userid"=>$uid));
		header("location:listAdmin.php");
	}

	#...... Create The Structure ....	
	$arrAdmin	=	$objAdmin->fetchFullRow("userid=".$_GET['uid']); 
	
	$arrRight	=	$objRights->fetchFullRow("userid=".$arrAdmin['userid']);
	
	if($arrRight)
		$arrRight	=	explode("|",$arrRight['rights']);	 
	
	$arrLinks	=	$objLinks->fetchAllData();	
	
	$tbl		=	'<table width="100%" border="0" align=center cellpadding=3 cellspacing=1   class=tbl_content>';
	if($arrLinks)
		foreach($arrLinks as $key=>$val){	
			$checked	=	($arrRight) ? (in_array($val['al_id'],$arrRight)) ? "checked" : "" : "" ;
			$tbl	.= (($key+1)%3==1) ? "<tr   class='row_even'>" : "" ;
			$tbl	.=  '<td width=5%><input name=rights[] type="checkbox" value="'.$val['al_id'].'"'.$checked.' class="textbox" style="width:100%">
						</td><td width=25%><b>'.$val["al_text"].'</b></td>';
			$tbl	.= (($key+1)%3==0) ? "</tr>" : "" ;	
	}
	$tbl	.= (($key+1)%3==2) ? "<td></td></tr>" : (($key+1)%3==1) ? "<td></td><td></td></tr>" : "" ;
	$tbl	.= '</table>';
	

 echo pageTitle("Set Rights -".ucfirst($arrAdmin['username']));

?>

<form name="frmRight" action="" method="post">
  <table width="95%" border="0" cellspacing="0" align="center" cellpadding="0">
    <tr>
      <td><?php echo $tbl?></td>
    </tr>
    <tr>
      <td>&nbsp;</td>
    </tr>
    <tr>
      <td><div align="center">
          <input type="submit" name="Submit" value="Set" class="button">
        </div></td>
    </tr>
  </table>
</form>
<?php
 require_once("../include/footer.php"); 
ob_end_flush();
?>
