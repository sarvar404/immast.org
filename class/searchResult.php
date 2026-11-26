<?php 

	include_once("include/header.php");
	include_once("class/tblOp.php");
	include_once("class/doctors.php");
	include_once("class/news.php");
	include_once("class/links.php");
	include_once("class/pressRelease.php");
	include_once("class/mediaStories.php");
	include_once("class/video.php");
	include_once("class/success_stories.php");
	include_once("class/community.php");
	include ("include/function_str_highlight.php");
	$objSearch			=	new	tblOp("search");
	
	$objDirectory			= 	new tblOp("directory");//showDirectory.php
	$objDoctors				= 	new doctors("doctors");//showDoctor.php
	$objHospital			= 	new tblOp("hospitalMaster");//showHospital.php
	$objLinks				= 	new tblOp("links");//showLinks.php
	$objLocationMaster		=	new tblOp("locationMaster");//showLocation.php
	$objNews				= 	new news("news");//showNews.php
	$objPageContents		= 	new links("pagecontents");//showPageContents.php
	$objPressRelease		=	new pressRelease("pressRelease");//showPressRelease.php
	$objmediaStories		=	new mediaStories("mediaStories");//showPressRelease.php
	$objVideo		=	new video("video");//showPressRelease.php
	$objSpecialityMaster	= 	new tblOp("specialityMaster");	//showSpeciality.php
	$objTreatmentMaster	= 	new tblOp("treatmentMaster");
	$objCommunity	= 	new community("community");
	$objSuccessStories		=	new success_stories("success_stories");//showSuccessStories.php
	$objFaq					= 	new tblOp("faq");//showFaq.php
	
	/*
	1.table -directory , fields:-title ,description	
	2.table: doctors, field :short_profile,profile,brief_profile,membership,honours_awards,clinical_focus,procedures
	3.table : hospitalMaster, fields :hospitalName,shortname,address1,address2	
	4.table : links , fields: link_text,short_desc	
	5.table : locationMaster, field:location	
	6.table:news, field :news_title,short_description,news_content	
	7.table: pagecontents, field:link_contents 
	8.table:pressRelease,fields: release_title,
	9.table : specialityMaster, filed : speciality,details    
	10. table: success_stories, fields: case_title,case_story,short_description       	
	11.table: faq ,fields : faq_question,faq_answer	
	*/
	
	define("COUNT",6);
	$pgNo				= 	isset($_GET["pgNo"]) ? $_GET["pgNo"] : 1;
	$txtKey				= 	$_REQUEST["txtKey"];
	//$frmAction			=	isset($_GET["frmAction"]) ?	$_GET["frmAction"] : $_POST["frmAction"];
	//$txtDoc				= 	isset($_GET["txtDoc"]) ? $_GET["txtDoc"] : $_POST["txtDoc"];	
	//$cmbDocDept			= 	isset($_GET["cmbDocDept"]) ? $_GET["cmbDocDept"] : $_POST["cmbDocDept"];	
	$from				= 	$pgNo * COUNT - COUNT;
	$hour				=	date("H");
	$minute				=	date("i");
	$day				=	date("d");
	$searchDate			=	date('Y-m-d H:i:s');
	
function searchCont($searchVal,$Key)
{
	$content="";
		if($content=="")
		{
			$content=strstr(strip_tags($searchVal),ucfirst($Key));
		}
		if($content=="")
		{
			$content=strstr(strip_tags($searchVal),strtolower($Key));
		}
		if($content=="")
		{
			$content=strstr(strip_tags($searchVal),strtoupper($Key));
		}
		
		return $content;
}	
	// 	Delete old search for the current session	// 	Delete records from search table before the last hour	

	
	$condDate = date('Y-m-d H:i:s',mktime(date('H')-1,date('i'),date('s'),date('m'),date('d'),date('Y')));
	
	$objSearch->delete("`searchdate` <= '".$condDate."'");
	
	if($txtKey <> ""){
			
			$sql	=	"SELECT * FROM search WHERE searchkey='$txtKey'";
			$rs		=	mysqli_query($sql);
			$ary	=	mysqli_num_rows($rs);
			$rows	=	mysqli_fetch_object($rs);
			$em		=	$rows->searchkey;

			if(!$em){  
			   	
				
				// start Directory Data
				
				$getSearchD  =	$objDirectory->getAll("(title like '%$txtKey%' OR description like '%$txtKey%' OR alias_name like '%$txtKey%' OR full_description like '%$txtKey%') AND status = '1'");
				
				if($getSearchD){
					foreach($getSearchD as $searchVal)
					{
						$searchUrl	=	"detailedCondition.php?id=".$searchVal['directory_id'];
						$cont="";
						$cont		=	searchCont($searchVal['description'],$txtKey);
					
						if($cont<>"")
						{
							$cont=substr($cont, 0, 300);
						}
						$query		=	 mysqli_query("insert into search (searchhead,searchkey,searchcontent,searchurl,searchdate )values('".$searchVal['title']."','". $txtKey."','".$cont."','".$searchUrl."','".$searchDate."')");	
					}
				}
				/*----------------------------------Searching in Directory ends------------------------------------*/

				// start Doctors Profile
				$getSearchDoc 		=	$objDoctors->SearchDoctors("(d.first_name like '%$txtKey%' OR d.last_name like '%$txtKey%' OR d.designation like '%$txtKey%' OR d.short_profile like '%$txtKey%' OR d.profile like '%$txtKey%' OR d.brief_profile like '%$txtKey%' OR d.membership like '%$txtKey%' OR d.honours_awards like '%$txtKey%' OR d.clinical_focus like '%$txtKey%' OR d.procedures like '%$txtKey%' OR d.special_interest like '%$txtKey%' OR education_fellowship like '%$txtKey%') AND d.status = '1' and h.status='1'","d.first_name","d.doctor_id,d.first_name,d.designation,d.last_name,d.short_profile,h.folder_name");
				if($getSearchDoc){
					foreach($getSearchDoc as $searchVal)
					{
						$searchUrl	=	$searchVal['folder_name']."/doctorProfile.php?did=".$searchVal['doctor_id'];
						$cont="";
						//$val = $searchVal['designation']."<br>".$searchVal['qualification'];  
						$cont .=	searchCont($searchVal['designation'],$txtKey);
					
						if($cont<>"")
						{
							$cont=substr($cont, 0, 300);
						}
						else 
						{
						  $cont=substr($searchVal['designation'], 0, 300);
						  //$cont = 'xyz';
						}
						$query		=	 mysqli_query("insert into search (searchhead,searchkey,searchcontent,searchurl,searchdate )values('".$searchVal['first_name']." ".$searchVal['last_name']."','". $txtKey."','".$cont."','".$searchUrl."','".$searchDate."')");	
					}
				}
				/*----------------------------------Searching in Doctors ends------------------------------------*/
				
				// start Hospital
				
				$getSearchH 	=	$objHospital->getAll("(hospitalName like '%$txtKey%' OR shortname like '%$txtKey%' OR address1 like '%$txtKey%' OR address2 like '%$txtKey%') AND status = '1'");
				if($getSearchH){
					foreach($getSearchH as $searchVal)
					{
						$searchUrl	=	$searchVal['shortname']."/index.php?hid=".$searchVal['hospitalId'];
						$cont="";
						$cont		=	searchCont($searchVal['address1'],$txtKey);
					
						if($cont<>"")
						{
							$cont=substr($cont, 0, 300);
						}
						$query		=	 mysqli_query("insert into search (searchhead,searchkey,searchcontent,searchurl,searchdate )values('".$searchVal['hospitalName']."','". $txtKey."','".$cont."','".$searchUrl."','".$searchDate."')");	
					}
				}
				/*----------------------------------Searching in Hospital ends------------------------------------*/
			
				/*
				$getSearchL 	=	$objLinks->getAll("(link_text like '%$txtKey%' OR short_desc like '%$txtKey%') AND status = '1'");
				if($getSearchL){
					foreach($getSearchL as $searchVal)
					{
						$searchUrl	=	"showContent.php?pid=".$searchVal['link_parent_id']."&sid=".$searchVal['link_parent_id']."&lid=".$searchVal['link_id'];
						$cont="";
						$cont		=	searchCont($searchVal['short_desc'],$txtKey);
					
						if($cont<>"")
						{
							$cont=substr($cont, 0, 300);
						}
						$query		=	 mysqli_query("insert into search (searchhead,searchkey,searchcontent,searchurl,searchdate )values('".$searchVal['link_text']."','". $txtKey."','".$cont."','".$searchUrl."','".$searchDate."')");	
					}
				}
				
				

				$getSearchLoc 	=	$objLocationMaster->getAll("location like '%$txtKey%' AND status = '1'");
				if($getSearchLoc){
					foreach($getSearchLoc as $searchVal)
					{
						$searchUrl	=	"showLocation.php?id=".$searchVal['locationId'];
						$cont="";
						$cont		=	searchCont($searchVal['location'],$txtKey);
					
						if($cont<>"")
						{
							$cont=substr($cont, 0, 300);
						}
						$query		=	 mysqli_query("insert into search (searchhead,searchkey,searchcontent,searchurl,searchdate )values('".$searchVal['location']."','". $txtKey."','".$cont."','".$searchUrl."','".$searchDate."')");	
					}
				}
				
				----------------------------------Searching in Location ends------------------------------------*/
				
				
				// start News
				$getSearchN 	=	$objNews->searchNews("(n.news_title like '%$txtKey%' OR n.short_description like '%$txtKey%' OR n.news_content like '%$txtKey%') AND n.news_status = '1' and h.status='1'","n.news_date DESC,n.priority","h.folder_name,n.news_id,n.short_description,n.news_title");
				
				//print_r($getSearchN);
				
				if($getSearchN){
					foreach($getSearchN as $searchVal)
					{
						
						$searchUrl	=	"showNews.php?id=".$searchVal['news_id'];
						if($searchVal['folder_name'])
						        $searchUrl	=	$searchVal['folder_name']."/".$searchUrl;
						
						        
						        
						$cont="";
						echo $cont		=	searchCont(addslashes($searchVal['short_description']),$txtKey);
					
						if($cont<>"")
						{
							$cont=substr($cont, 0, 300);
						}
						
						exit;
						 $query		=	 mysqli_query("insert into search (searchhead,searchkey,searchcontent,searchurl,searchdate )values('".addslashes($searchVal['news_title'])."','". $txtKey."','".$cont."','".$searchUrl."','".$searchDate."')");	
					}
				}
				/*----------------------------------Searching in News ends------------------------------------*/
				
				$getSearchP 	=	$objPageContents->searchContent("p.link_contents like '%$txtKey%' and l.link_status='1' and h.status='1'","l.priority,l.link_text","h.folder_name,l.link_text,p.link_id,p.link_contents,l.link_parent_id");
				if($getSearchP){
					foreach($getSearchP as $searchVal)
					{
						$searchUrl	=	"showContent.php?pid=".$searchVal['link_parent_id']."&sid=".$searchVal['link_parent_id']."&lid=".$searchVal['link_id'];
						if($searchVal['folder_name'])
						        $searchUrl	=	$searchVal['folder_name']."/".$searchUrl;
						$cont="";
						$cont		=	searchCont($searchVal['link_contents'],$txtKey);
					
						if($cont<>"")
						{
							$cont=substr($cont, 0, 300);
						}
						$query		=	 mysqli_query("insert into search (searchhead,searchkey,searchcontent,searchurl,searchdate )values('".$searchVal['link_text']."','". $txtKey."','".$cont."','".$searchUrl."','".$searchDate."')");	
					}
				}
			/*----------------------------------Searching in Page Contents ends------------------------------------*/


			$getSearchPR 	=	$objPressRelease->searchPressRelease("(p.release_title like '%$txtKey%'  OR p.pr_description like '%$txtKey%') AND p.status = '1' and h.status='1'","p.release_date DESC,p.priority","h.folder_name,p.pr_id,p.release_title");
				if($getSearchPR){
					foreach($getSearchPR as $searchVal)
					{
						$searchUrl	=	"showPressRelease.php?id=".$searchVal['pr_id'];
						if($searchVal['folder_name'])
						        $searchUrl	=	$searchVal['folder_name']."/".$searchUrl;
						
						$cont="";
						$cont		=	searchCont($searchVal['release_title'],$txtKey);
					
						if($cont<>"")
						{
							$cont=substr($cont, 0, 300);
						}
						$query		=	 mysqli_query("insert into search (searchhead,searchkey,searchcontent,searchurl,searchdate )values('".$searchVal['release_title']."','". $txtKey."','".$cont."','".$searchUrl."','".$searchDate."')");	
					}
				}
			/*----------------------------------Searching in Press Release ends------------------------------------*/
			
			
			
				$getSearchPR 	=	$objmediaStories->searchMediaStories("(m.story_title like '%$txtKey%'  OR m.ms_description like '%$txtKey%') AND m.status = '1' and h.status='1'","m.story_date DESC,m.priority","h.folder_name,m.ms_id,m.story_title");
				if($getSearchPR){
					foreach($getSearchPR as $searchVal)
					{
						$searchUrl	=	"showMediaStories.php?id=".$searchVal['ms_id'];
						if($searchVal['folder_name'])
						        $searchUrl	=	$searchVal['folder_name']."/".$searchUrl;
						
						$cont="";
						$cont		=	searchCont($searchVal['story_title'],$txtKey);
					
						if($cont<>"")
						{
							$cont=substr($cont, 0, 300);
						}
						$query		=	 mysqli_query("insert into search (searchhead,searchkey,searchcontent,searchurl,searchdate )values('".$searchVal['story_title']."','". $txtKey."','".$cont."','".$searchUrl."','".$searchDate."')");	
					}
				}
			/*----------------------------------Searching in media stories ends------------------------------------*/
			
			
					$getSearchPR 	=	$objVideo->searchVideo("(v.title like '%$txtKey%'  OR v.short_description like '%$txtKey%') AND v.status = '1' and h.status='1'","v.news_date DESC,m.priority","h.folder_name,v.id,v.title,v.category_id");
				if($getSearchPR){
					foreach($getSearchPR as $searchVal)
					{
						$searchUrl	=	"videogallery.php?vid=".$searchVal['id']."&pid=19&sid=22&lid=24&category_id=".$searchVal['category_id'];
						if($searchVal['folder_name'])
						        $searchUrl	=	$searchVal['folder_name']."/".$searchUrl;
						
						$cont="";
						$cont		=	searchCont($searchVal['title'],$txtKey);
					
						if($cont<>"")
						{
							$cont=substr($cont, 0, 300);
						}
						$query		=	 mysqli_query("insert into search (searchhead,searchkey,searchcontent,searchurl,searchdate )values('".$searchVal['title']."','". $txtKey."','".$cont."','".$searchUrl."','".$searchDate."')");	
					}
				}
			/*----------------------------------Searching in Video ends------------------------------------*/
			
	
	
				
					$getSearchPR 	=	$objCommunity->searchCommunity("(c.title like '%$txtKey%'  OR c.short_description like '%$txtKey%' OR c.details like '%$txtKey%') AND c.status = '1' and h.status='1'","c.title","h.folder_name,c.communityId,c.title");
				if($getSearchPR){
					foreach($getSearchPR as $searchVal)
					{
						$searchUrl	=	"showCommunity.php?id=".$searchVal['communityId'];
						if($searchVal['folder_name'])
						        $searchUrl	=	$searchVal['folder_name']."/".$searchUrl;
						
						$cont="";
						$cont		=	searchCont($searchVal['title'],$txtKey);
					
						if($cont<>"")
						{
							$cont=substr($cont, 0, 300);
						}
						$query		=	 mysqli_query("insert into search (searchhead,searchkey,searchcontent,searchurl,searchdate )values('".$searchVal['title']."','". $txtKey."','".$cont."','".$searchUrl."','".$searchDate."')");	
					}
				}
			/*----------------------------------Searching in Community------------------------------------*/
			
			
			
			$getSearchSM 	=	$objSpecialityMaster->getAll("speciality like '%$txtKey%' OR details like '%$txtKey%'  AND status = '1'");
				if($getSearchSM){
					foreach($getSearchSM as $searchVal)
					{
						$searchUrl	=	"showSpeciality.php?id=".$searchVal['specialityId']."&secid=sp";
						$cont="";
						$cont		=	searchCont($searchVal['details'],$txtKey);
					
						if($cont<>"")
						{
							$cont=substr($cont, 0, 300);
						}
						$query		=	 mysqli_query("insert into search (searchhead,searchkey,searchcontent,searchurl,searchdate )values('".$searchVal['speciality']."','". $txtKey."','".$cont."','".$searchUrl."','".$searchDate."')");	
					}
				}
			/*----------------------------------Searching in Speciality ends------------------------------------*/
			
			
			
			
					$getSearchSM 	=	$objTreatmentMaster->getAll("treatment like '%$txtKey%' OR details like '%$txtKey%'  AND status = '1'");
				if($getSearchSM){
					foreach($getSearchSM as $searchVal)
					{
						$searchUrl	=	"showTreatment.php?tid=".$searchVal['treatmentId']."&id=".$searchVal['specialityId']."&secid=sp";
						
						
						$cont="";
						$cont		=	searchCont($searchVal['details'],$txtKey);
					
						if($cont<>"")
						{
							$cont=substr($cont, 0, 300);
						}
						$query		=	 mysqli_query("insert into search (searchhead,searchkey,searchcontent,searchurl,searchdate )values('".$searchVal['treatment']."','". $txtKey."','".$cont."','".$searchUrl."','".$searchDate."')");	
					}
				}
			/*----------------------------------Searching in Treatment ends------------------------------------*/
			
			
			$getSearchSS 	=	$objSuccessStories->searchSuccessStories("(s.case_title like '%$txtKey%' OR s.case_story like '%$txtKey%'  OR s.short_description like '%$txtKey%')  AND s.status = '1' and h.status='1'","s.priority","h.folder_name,s.success_story_id,s.short_description,s.case_title");
				if($getSearchSS){
					foreach($getSearchSS as $searchVal)
					{
						$searchUrl	=	"showTestimonial.php?id=".$searchVal['success_story_id'];
						if($searchVal['folder_name'])
						        $searchUrl	=	$searchVal['folder_name']."/".$searchUrl;
						$cont="";
						$cont		=	searchCont($searchVal['short_description'],$txtKey);
					
						if($cont<>"")
						{
							$cont=substr($cont, 0, 300);
						}
						$query		=	 mysqli_query("insert into search (searchhead,searchkey,searchcontent,searchurl,searchdate )values('".$searchVal['case_title']."','". $txtKey."','".$cont."','".$searchUrl."','".$searchDate."')");	
					}
				}
				
			/*----------------------------------Searching in Success Stories ends------------------------------------*/
			
			$getSearchSS 	=	$objFaq->getAll("faq_question like '%$txtKey%' OR faq_answer like '%$txtKey%'  AND status = '1'");
				if($getSearchSS){
					foreach($getSearchSS as $searchVal)
					{
						$searchUrl	=	"showFaqDetails.php?id=".$searchVal['faq_id'];
						$cont="";
						$cont		=	searchCont($searchVal['faq_answer'],$txtKey);
					
						if($cont<>"")
						{
							$cont=substr($cont, 0, 300);
						}
						$query		=	 mysqli_query("insert into search (searchhead,searchkey,searchcontent,searchurl,searchdate )values('".$searchVal['faq_question']."','". $txtKey."','".$cont."','".$searchUrl."','".$searchDate."')");	
					}
				}

			/*----------------------------------Searching in FAQ ends------------------------------------*/
		}
	}
	
	
	
	
	$urlPgNo		= 	"<td><a href=searchResult.php?pgNo={pgNo}&txtKey=$txtKey class=languagetxt>{pgTxt}</a></td>";
	$slNo =$from+1;	
	$getSearch	 	= 	$objSearch->getLimit($from, COUNT, "searchkey = '$txtKey'");
	$totalPages1		= 	$objSearch->count("searchkey = '$txtKey'");
	$totalRecord	=	$totalPages1;
	$totalPages		= 	ceil($totalPages1/COUNT);
	$searchLink		=	"";
	$msg			=	"Your search returned". $totalRecord." record(s)";
	$paginationStr 	= $objSearch->getPageLinkNew($pgNo, $totalPages, $urlPgNo, COUNT,"images/");
	//echo printHeading("Search Result");
	
	
	$breadLink=" > Search Result";
        include("include/maintab.php");
	
?>
<style>
div#Center_Content{
        width:680px;
        float:left;
}
</style>
 <div id="Content">
 
   <div id="Center_Content">
        <h1>Search Result</h1>
<table width="100%" border="0" cellpadding="0" cellspacing="0"  >
 <tr>
	<td>
	<table width="100%" border="0" cellpadding="0" cellspacing="0" align="left">
	<tr> 
		<td height="4" colspan="5"></td>
	</tr>
  	<tr> 
    	<td width="15%" align="left" valign="middle"class="lefttxt1"><b>Keyword&nbsp;:-</b></td>  	    
  	    <td width="25%" align="left" valign="middle"  class="lefttxt1"><font color="#CA0130"><b><?=$_REQUEST['txtKey']?></b></font></td>
  	    <td width="60%" align="center" valign="middle" class="lefttxt1"><b>&nbsp;Your search results returned &nbsp; '<font color="#CA0130"><?=$totalRecord?></font>' &nbsp;record(s)</b></td>
  	</tr>
  	<tr> 
    	<td colspan="4"  valign="top">
			<table width="100%" border="0" cellspacing="0" cellpadding="0"  >
<?php
	if($getSearch){
	foreach($getSearch as $key => $serchVal){
	 $url = $searchVal['searchurl'];
	 if($serchVal['searchid'] <> ""){
	 
	  /***New Code ***/ 
	   if($serchVal['searchcontent']!='') 
	   {  $secontent = $serchVal['searchcontent'];} 
	   else 
	   { 
	    $secontent = '';
	   }
	  
?>
			
			<tr class="<?=($key%2==0? "row_odd" : "row_even") ?>">				
			  <td  class="form_bg_content" style="padding:8px" ><div class="trsubheadblue"><a href="<?php echo $serchVal['searchurl']?>"  class="contentTitle" style="text-decoration:none; padding-left:0px;"><?=substr(ucfirst($serchVal['searchhead']), 0, 30)?></a></div><div class="showContent"><?=str_highlight(substr(strip_tags($secontent), 0, 200), $txtKey,STR_HIGHLIGHT_SIMPLE|STR_HIGHLIGHT_WHOLEWD)."..." ?></div><div align="right" ><a href="<?=$serchVal['searchurl']?>"><img src="images/pressread.jpg" alt="" width="75" height="18" /></a></div></td>
			</tr> 
			<tr>
			        <td height="3"></td>
			</tr>
	  
<?php
		} 
	}
	}
?>
		</table></td>
	  </tr>
	</table></td>
  </tr>
</table>		
			
	<table border="0" cellpadding="0" cellspacing="0"  width="100%" class="form_bg_content">
	 <tr >
	                 <td align="right">Displaying <?=$slNo?> to <?php echo ($slNo+COUNT-1 <$totalPages1 )?$slNo+COUNT-1:$totalPages1?> of <?=$totalPages1?>&nbsp;&nbsp;</td><td colspan="3"> <table cellpadding="0" cellspacing="0" align="right"><?=$paginationStr?></table><td><tr></table>
</td>
</tr>
</table>
  <div class="clear"></div>
      </div>
      
        <!--Home Page Content Area End Here-->
    <?  include("include/right_column.php");    ?>  
  </div>
	<script language="javascript">
function paginagtionLink(pageNo){
	 location.href='searchResult.php?pgNo='+pageNo+'&txtKey=<?=$_REQUEST['txtKey']?>';
}
</script>
	<div>		 
<?	
 include('include/footer.php');	
 function getDoctorContent($did) 
  {
   $docQuery = "select * from doctors where doctor_id=$did";
   $sqldoc  = mysqli_query($docQuery);
   $recDoc = mysqli_fetch_array($sqldoc);
   return  $recDoc['designation']; 
  } 
?>			
