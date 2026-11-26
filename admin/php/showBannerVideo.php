<?php
require_once("../../include/config.php");
	require_once("../../class/tblOp.php");
 $objBanner		=	new tblOp('bannerManagement');
$getVideo=$objBanner->getRow("bannerId='{$_REQUEST['vid']}'");

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<link href="../css/admin.css" rel="stylesheet" type="text/css" />
<title>Fortishealthcare</title>
</head>

<body style="margin:0px" leftmargin="0" rightmargin="0" topmargin="0" bottommargin="0">
<table width="100%" height="100%" border="0" align="center" cellpadding="0" cellspacing="0" bgcolor="#FFFFFF">
  <tr>
    <td width="47%" height="50" rowspan="2" align="left" valign="left" bgcolor="#F9F9F9"><img src="../images/logo.jpg"   /></td>
    <td rowspan="2"  valign="middle" bgcolor="#F9F9F9" >&nbsp;</td>
    <td width="34%"  valign="middle" align="center" bgcolor="#F9F9F9" ><a href="" onclick="window.close();"><img src="../images/close.gif" width="32" height="31" border="0" style="padding-right:10px"/></a></td>
  </tr>
  <tr>
    <td  valign="middle" bgcolor="#F9F9F9" >&nbsp;</td>
  </tr>
  <tr  bgcolor="#D3E6EC" class="tbltxt">
    <td colspan="3" bgcolor="#CCCCCC"  >
	<span style="float:right;"><a href="" onClick="window.close();"></a></span>
<DIV >
<div style="float:right;" ></div>
<DIV id=preview_div >
  <div align="center" style="padding:10px">
<?php
if($getVideo['banner_type']=="F")
{
	 $path=SITE_ROOT."/uploaded_files/banners/".$getVideo['banner_image'];

	$ext=explode('.',$getVideo['banner_image']);
	$ext= strtolower(array_pop($ext));
	if($ext=='swf' || $ext=='flv')
	{

?>
   <embed src="<?php echo $path?>" FlashVars="video=7e5130f9-04d4-4113-8d36-295098cd6f2e" quality="high" bgcolor="#ffffff" width="250" height="200" name="ePlayer" align="middle" allowScriptAccess="sameDomain"  pluginspage="http://www.macromedia.com/go/getflashplayer"></embed>
     <?php 
	 }
	 else
	 {
	 ?>
	 <OBJECT ID="MediaPlayer" WIDTH="400" HEIGHT="300" CLASSID="CLSID:22D6F312-B0F6-11D0-94AB-0080C74C7E95"
STANDBY="Loading Windows Media Player components..." TYPE="<?php echo $contentType?>" style="border:#9FE0FF 2px solid">
      <PARAM NAME="FileName" VALUE="<?php echo $path?>">
      <PARAM name="autostart" VALUE="true">
      <PARAM name="ShowControls" VALUE="true">
      <param name="ShowStatusBar" value="false">
      <PARAM name="ShowDisplay" VALUE="false">
      <EMBED TYPE="<?php echo $contentType?>" SRC="<?php echo $path?>"
WIDTH="250" HEIGHT="200" ShowControls="1" ShowStatusBar="0" ShowDisplay="0" > </EMBED>
    </OBJECT>
	<?php 
	}
	?>
	<?php
	}
	else if($getVideo['banner_image'])
	{
		echo $path=$getVideo['banner_image'];
	}
	?>
  </div>
</DIV>	
</DIV>	</td>
  </tr>
 <tr>
    <td height="36" bgcolor="#F1F1F1" colspan="3"><table width="100%"  border="0" align="center" cellpadding="0" cellspacing="0"  class="netbios">
     <!-- <tr>
        <td  class="companitxt">Copyright &copy; 2008 Free Health.Com. All rights  reserved.</td>
        <td align="right">web designed by SWT&nbsp;&nbsp;&nbsp;</td>
      </tr>-->
    </table></td>
  </tr>
</table>
</body>
</html>
