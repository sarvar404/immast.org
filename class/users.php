<?php

  require_once('tblOp.php');
  class users extends tblOp
  {
	 
  	function users($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}
  	
  	function get_user_listing($cond,$from,$count){
  		
  		$sql = "Select um.*,rm.role from admin um 
  		inner join roleMaster rm on um.role_id=rm.role_id
        where $cond order by name";
  		
  		return $this->limitQuery($sql,$from,$count);
  	}
  	
  	function get_user_listing_count($cond){
  		
  		$sql = "Select userid from admin um
  		inner join roleMaster rm on um.role_id=rm.role_id
        where $cond ";
  		return $this->custom_count($sql);
  	}
  	
  	/*function getusersettings($cond=1,$cond2=1){
  		$sql="select `treatmentId`,`treatment`,hospitalId from treatmentMaster left join (select tm.`treatmentId`,`treatment`,hospitalId from treatmentMaster tm left join hospitalSettings hs on tm.`treatmentId`=hs.`treatmentId` where $cond) as tbl using (treatmentId) where $cond2";
  		return $this->joinQuery($sql);  	
  	}*/
  	
  	function getUserSettings1($cond=1,$cond2=1){
  		
  		/*echo $sql="select `activityId`,`activity`,userid from activityMaster as a inner join sectionActivityRelation as sa on sa.activityId=a.activityId left join (select am.`activityId`,`activity`,userid from activityMaster am left join userRights ur on am.`activityId`=ur.`activityId` where $cond) as tbl using (activityId)";
  		*/
  		
  		echo $sql="SELECT s.section, a.activityId, a.activity,ur.userid
FROM sectionActivityRelation AS sa
INNER JOIN activityMaster AS a ON a.activityId = sa.activityId
INNER JOIN sectionMaster AS s ON s.sectionId = sa.sectionId
LEFT JOIN userRights AS ur ON ur.sectionId = sa.sectionId
AND $cond where $cond2
GROUP BY s.sectionId, a.activityId ";
  		
  		
  		return $this->joinQuery($sql);
  	
  	}
  	
  	function getUserSettings($cond=1,$cond2=1){
  		
  	/*	$sql="select `activityId`,`activity`,userid from activityMaster  left join (select am.`activityId`,`activity`,userid from activityMaster am left join userRights ur on am.`activityId`=ur.`activityId` where $cond) as tbl using (activityId)";*/
  		
  		//echo $sql="select am2.`activityId`,`activity`,userid from activityMaster am2 inner join sectionActivityRelation sar on sar.activityId=am2.activityId left join (select am.`activityId`,`activity`,userid from activityMaster am left join userRights ur on am.`activityId`=ur.`activityId`  where $cond) as tbl using (activityId) where $cond2";
  			
  		$sql="SELECT am2.`activityId` , am2.`activity` , tbl.userid FROM activityMaster am2
			INNER JOIN sectionActivityRelation sar ON sar.activityId = am2.activityId
			LEFT JOIN (
				SELECT am.`activityId` , `activity` , userid FROM activityMaster am
					LEFT JOIN userRights ur ON am.`activityId` = ur.`activityId`
					WHERE $cond
			) AS tbl ON tbl.activityId = sar.activityId WHERE $cond2 order by activity";

  		return $this->joinQuery($sql);
  	
  	}
 	
 
  }
?>

