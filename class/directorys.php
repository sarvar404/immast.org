<?php

  require_once('tblOp.php');
  class directorys extends tblOp
  {
	private $link_test_id=0;
  	function directorys($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}
  
  	function getAllJoin($condition){
  	        $sql="(select d.directory_id,d.title from directory as d inner join related_directory as r on r.directory_id=d.directory_id where r.parent_id='$condition') union (select d.directory_id,d.title from directory as d inner join related_directory as r on r.parent_id=d.directory_id where r.directory_id='$condition' and r.parent_id!='$condition')";
  	        return $this->joinQuery($sql);
  	}
 	
 
  }
?>

