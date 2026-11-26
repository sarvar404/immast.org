<?php

  require_once('tblOp.php');
  class news extends tblOp
  {
	 
  	function news($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}

  	function searchNews($condition,$order,$fields)
  	{
  		
  		$sql="select $fields from news as n inner join hospitalMaster as h on h.hospitalId=n.hospitalId where $condition order by $order";
  		
  		
  		 return $this->getAll_join($sql);
  	}

 	
 
  }
?>

