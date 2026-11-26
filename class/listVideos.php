<?php
require_once("include/header.php");
$objVideoGallery 	= 	new tblOp("video");
	$condition= " status='1' AND video_upload !='' ";
	$objCategory = new tblOp('category');
	//if($_SESSION['hospital_id'])
		//$condition.=" AND hospitalId='{$_SESSION['hospital_id']}' ";
	
	define("COUNT",8);
	$pgNo	 = $_REQUEST["pgNo"] ? $_REQUEST["pgNo"] : "1";
	$from	 = $pgNo * COUNT - COUNT;
	//echo $from;
	
	$pid =  $_GET["pid"] ? (int)$_GET["pid"] : "";
	$sid	 = $_GET["sid"] ? (int)$_GET["sid"] : "";
	$lid	 = $_GET["lid"] ? (int)$_GET["lid"] : "";
	$urlPgNo = "<td><a href='javascript:void(0)' onclick='paginagtionLink({pgNo})' class=pagelink >{pgTxt}</a></td>";
	
	$slNo    = $from+1;
	
	
	 $objVideo		=	new tblOp("video");
 
 	$pgNo			= 	isset($_REQUEST["pgNo"]) ? (int)$_REQUEST["pgNo"] : (int)1;
		$linkid		=	isset($_REQUEST['linkid']) ? (int)$_REQUEST['linkid']	:"";
		 $vid		=	isset($_REQUEST['vid']) ? (int)$_REQUEST['vid']	:"";
  
      $category_id = $_POST['category_id'];
      //$condition=1;
      
	if($_REQUEST['video_name']){
	        $name=$_REQUEST['video_name'];
	      // $condition.=" and (title like '%$name%' OR short_description like '%$name%')";
	        $condition.=" and keyword like '%$name%'";
	}
	 
	 
      if($_REQUEST['category_id'])
      {
        $condition.=" and category_id=".$_REQUEST['category_id'];
       
      }
 
      
    $getVideos     = $objVideoGallery->getLimit($from, COUNT,$condition, "priority,title");
    
    
    
    $totalPages1   = $objVideoGallery->count($condition);
    $totalPages    = ceil($totalPages1/COUNT);
    $paginationStr = $objVideoGallery->getPageLinkNew($pgNo, $totalPages, $urlPgNo, PAGE_SIZE,"images/");
    
$breadLink=breadLink($_REQUEST).$breadEndText;
include("include/maintab.php");
    if($vid)
         $getVideoData=$objVideo->getRow("id='{$vid}'");
    else
         $getVideoData=$objVideo->getRow("id='{$getVideos[0]['id']}'");	
	
  	
	$ext=explode('.',$getVideoData['video_upload']);
	$ext= strtolower(array_pop($ext));
	
	
?>
<div id="Wrapper-video">
<br>
 <h1>Video Gallery</h1>
<form name ="frm1" method="post" action="" >
<!--<table width="100%" border="0" cellspacing="0" cellpadding="0">
  <tr>
    <td height="35" align="left" valign="top">Home > Videos</td>
  </tr>
</table>-->
<div id="Searcharea">
<form name ="frm1" method="post" action="" >
  <table width="100%" border="0" cellspacing="0" cellpadding="0">
    <tr>
      <td width="197" align="left" valign="top">
          <input name="video_name" type="text" class="video-txtfield" id="textfield" />
     
      </td>
      <td width="116" align="left" valign="top"><input type="submit" style="height:25px;" value="Search Video" class="videoserchbts1" style="width:130px"></td>
      <td width="314" align="left" valign="top">&nbsp;</td>
      <td width="97" align="left" valign="middle" class="styled"><nobr>Search Videos:</nobr></td>
      <td width="164" align="left" valign="top">
      
        <select name="category_id" class="videojumb" id="jumpMenu" onchange="">
          <option value="">All Videos</option>
          <?php echo $objCategory->getOptions("category_id","category_name",$_POST['category_id'],"status='1'","category_name ASC");?>
        </select>
      </td>
      <td align="left" valign="middle">
      <input type="hidden" name="pgNo" value="1">
       <input type="hidden" name="go" value="1">
      <input type ="image" src="images/go2.jpg" alt="" width="25" height="19" class="goimage" /></td>
    </tr>
  </table>
 </form>
</div>
<div id="Mainvideoarea">
<? if($getVideos){
   foreach($getVideos as $key => $val)
   {
    $dataCategory=$objCategory->getRow("category_id='{$val['category_id']}'","","category_name");
?>
  <div class="videobox">
    <table width="203" border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td height="92" align="left" valign="top"><a href="videogallery.php?vid=<?=$val['id']?>&pid=19&sid=22&lid=24&category_id=<?=$val['category_id']?>"><img src="uploaded_files/videogallery/<?=($val['photo'])?$val['photo']:'noImage.gif'?>" alt="" width="125" height="79" /></a></td>
      </tr>
      <tr>
        <td height="20" align="left" valign="top" class="styled"><strong><?=$val['title']?></strong></td>
      </tr>
      <tr>
        <td height="17" align="left" valign="top" class="vired">Posted on:- <?=date("d-M-Y",strtotime($val['news_date']))?></td>
      </tr>
       <tr>
            <td height="17" align="left" valign="top" class="vired" style="font-size:8px">Category:- <?=$dataCategory['category_name']?></td>
          </tr>
          <?
          if($val['view_count']>0){
          ?>
          <tr>
            <td align="left" valign="top"><?=$val['view_count']?> views</td>
          </tr>
          <?
          }
          ?>
    </table>
  </div>
  <?}
  }?>

 
  <?//}?>
  <p>&nbsp;</p>
  <div class="clear"></div>
  <div class="clear"></div>
</div>
<?if($totalPages1){?>
 <table width="100%" border="0" align="right" cellpadding="0" cellspacing="0">
    <tr>
      <td  align="right" width="80%" class="more"><b><nobr>Displaying <?=$slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?=$totalPages1?></nobr></b>&nbsp;&nbsp;
									</td>
									<td align="left"><?=$paginationStr?></td>
						 
						
						</td>
    </tr>
  </table>
  <?}?>
 </form>
 </div>

				
<?php
require_once("include/footer.php");

?>
<script language="javascript">
function paginagtionLink(pageNo){
	 location.href='listVideos.php?pid=19&sid=22&lid=24&pgNo='+pageNo;
}
</script>
