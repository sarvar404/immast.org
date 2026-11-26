<?php

  require_once('tblOp.php');
  class video extends tblOp
  {
	 
  	function video($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}

  	function searchVideo($condition,$order,$fields)
  	{
  		
  		$sql="select $fields from video as v inner join hospitalMaster as h on h.hospitalId=v.hospitalId where $condition order by $order";
  		
  		
  		 return $this->getAll_join($sql);
  	}

 	
 
  }
?>

