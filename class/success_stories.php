<?php

  require_once('tblOp.php');
  class success_stories extends tblOp
  {
	 
  	function success_stories($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}

  	function searchSuccessStories($condition,$order,$fields)
  	{
  		
  		$sql="select $fields from success_stories as s inner join hospitalMaster as h on h.hospitalId=s.hospital_id where $condition order by $order";
  		
  		
  		 return $this->getAll_join($sql);
  	}

 	
 
  }
?>

