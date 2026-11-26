<?php
require_once("../../include/config.php");
require_once("../../class/tblOp.php");	
 $objVideo		=	new tblOp('virtual_tour');
$getVideo=$objVideo->getRow("virtual_tour_id='{$_REQUEST['vid']}'");

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<link href="../css/admin.css" rel="stylesheet" type="text/css" />
<title><?php echo DOCUMENT_TITLE?></title>
</head>

<body style="margin:0px" leftmargin="0" rightmargin="0" topmargin="0" bottommargin="0">
<table width="95%" align="center" border="0" cellpadding="4" cellspacing="0" bgcolor="#FFFFFF">
  <tr>
    <td width="47%" height="50" rowspan="2" align="left" valign="left" bgcolor=""><img src="../images/index_08.jpg"/></td>
    <td rowspan="2"  valign="middle" bgcolor="" >&nbsp;</td>
    <td width="34%"  valign="middle" align="center" bgcolor="" ><a href="" onclick="window.close();"><img src="../images/close.gif" width="32" height="31" border="0" style="padding-right:10px"/></a></td>
  </tr>
  <tr>
    <td  valign="middle" bgcolor="#F9F9F9" >&nbsp;</td>
  </tr>
  <tr  bgcolor="" class="tbltxt">
    <td colspan="3" bgcolor="#0191D7"  >
	<span style="float:right;"><a href="" onClick="window.close();"></a></span>
<DIV >
<div style="float:right;" ></div>
<DIV id=preview_div >
  <div align="center" style="padding:10px">
<?php
if($getVideo['photo_image']<>"")
{
	 $path=SITE_ROOT."uploaded_files/virtualtour/".$getVideo['photo_image'];

	$ext=explode('.',$getVideo['photo_image']);
	$ext= strtolower(array_pop($ext));
	
	
	        ?>
	        
                  <table><tr><td>
                  <script type="text/javascript" src="../scripts/flashembed.min.js"></script>
	                <script>
	                var path="<?php echo $path?>";

	                 flashembed("example", 
	
		
		                {
			                src:'../scripts/FlowPlayerLP.swf',
					
			                width: 315, 
			                height: 278
		                },
	
		                {config: {   
			                autoPlay: false,
			                autoBuffering: true,
			                controlBarBackgroundColor:'0x2e8860',
			                initialScale: 'scale',
			                videoFile: path
		                }} 
	                );
		
	                </script>
	                <div id="example">
                  	</div>
                  </td></tr></table>
	        
	<?php}else{?>       
	                
	                    
    <OBJECT ID="MediaPlayer" WIDTH="400" HEIGHT="250" CLASSID="CLSID:22D6F312-B0F6-11D0-94AB-0080C74C7E95"
STANDBY="Loading Windows Media Player components..." TYPE="application/x-oleobject">
<PARAM NAME="FileName" VALUE="<?php echo $path?>">
<PARAM name="autostart" VALUE="true">
<PARAM name="ShowControls" VALUE="true">
<param name="ShowStatusBar" value="false">
<PARAM name="ShowDisplay" VALUE="false">
<EMBED TYPE="application/x-mplayer2" SRC="<?php echo $path?>" NAME="MediaPlayer"
WIDTH="250" HEIGHT="200" ShowControls="1" ShowStatusBar="0" ShowDisplay="0" > </EMBED>
	                <?php
	       
	        
	      
	               
	
	}
	

?>

  </div>
</DIV>	
</DIV>	</td>
  </tr>
 <tr>
    <td height="36" bgcolor="#F1F1F1" colspan="3" align="right"><a href="javascript:void(0);" class="item_nav" style="font-size:12px" onclick="window.close();">Close Window&nbsp;</a></td>
  </tr>
</table>
</body>
</html>
