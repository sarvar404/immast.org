<?php
  require_once('tblOp.php');
  class subscribers extends tblOp
  {
  	function subscribers($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}
  	function subscribers_details($from, $COUNT, $condition){
		$sql=" SELECT s.* FROM subscribers AS s
		       LEFT JOIN group_members AS gm ON s.subs_id = gm.subs_id
		       WHERE $condition GROUP BY s.subs_id ORDER BY s.subs_name ASC
		     ";
		return $this->limitQuery($sql, $from, $COUNT);
	}
	function subscribers_details_count($condition){
		$sql=" SELECT s.* FROM subscribers AS s
		       LEFT JOIN group_members AS gm ON s.subs_id = gm.subs_id
		       WHERE $condition GROUP BY s.subs_id ORDER BY s.subs_name ASC
		     ";
		return $this->limitQuery_count($sql);
	}
 	
  }
?>

