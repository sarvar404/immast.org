<?php
require_once("../../include/config.php");
require_once("../../class/tblOp.php");	
$obj_success_story	=	new tblOp("success_stories");
$vid 			= 	isset($_GET['vid']) ? $_GET['vid'] : "";
$vtype 			= 	isset($_GET['vtype']) ? $_GET['vtype'] : "";
$getVideo		=	$obj_success_story->getRow("success_story_id='$vid'");

if($getVideo['video_file_type']=="F")
{
	$ext	=	explode('.',$getVideo['video_file']);
	$ext	= 	strtolower(array_pop($ext));
	if($ext=='swf' || $ext=='flv')
	{
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>BLK Hospital</title>
</head>
<body bgcolor="#EBECDE" leftmargin="50px;">
<table border="0" style="border:solid 5px #ADC867;"><tr><td align="center">

	<script type="text/javascript" src="../scripts/flashembed.min.js"></script>
	<script>
	var path="<?php echo SITE_ROOT?>uploaded_files/successStory/<?php echo $getVideo['video_file']?>";

	
	 flashembed("example", 
	
		/* 
			first argument supplies standard Flash parameters. See full list:
			http://kb.adobe.com/selfservice/viewContent.do?externalId=tn_12701
		*/
		{
			src:'../scripts/FlowPlayerLP.swf',
			<?php /*?>src:"<?php echo SITE_ROOT?>uploaded_files/videos/<?php echo $getMainVideo['video_file']?>",<?php */?>
			
			width: 315, 
			height: 278
		},
		
		/*
			second argument is Flowplayer specific configuration. See full list:
			http://flowplayer.org/player/configuration.html
		*/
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
<?php
	}
	else
	{
	?>
	<OBJECT ID="MediaPlayer" WIDTH="400" HEIGHT="250" CLASSID="CLSID:22D6F312-B0F6-11D0-94AB-0080C74C7E95" STANDBY="Loading Windows Media Player components..." TYPE="application/x-oleobject">
	<PARAM NAME="FileName" VALUE="<?php echo $getVideo['video_file']?>">
	<PARAM name="autostart" VALUE="true">
	<PARAM name="ShowControls" VALUE="true">
	<param name="ShowStatusBar" value="false">
	<PARAM name="ShowDisplay" VALUE="false">
	<EMBED TYPE="application/x-mplayer2" SRC="<?php echo $getVideo['video_script']?>" NAME="MediaPlayer" WIDTH="250" HEIGHT="200" ShowControls="1" ShowStatusBar="0" ShowDisplay="0" > </EMBED>
	</OBJECT>
	<?php 
	}
}
?>
</td></tr></table>
</body>
</html>
