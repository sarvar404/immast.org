<?php

  require_once('tblOp.php');
  class quick_access extends tblOp
  {
	private $link_test_id=0;
  	function quick_access($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}
  
  	function getQAccess_list($cond,$from,$count)
  	{
  		
  		$sql = "SELECT l.link_id,link_text,link_parent_id FROM `quick_access` qa inner join links l on l.link_id=qa.link_id  WHERE $cond order by link_text";

  		return $this->limitQuery($sql,$from,$count);
  	}
  	
  	function getQAccess_list_count($cond)
  	{
  		
  		$sql = "SELECT l.link_id,link_text,link_parent_id FROM `quick_access` qa inner join links l on l.link_id=qa.link_id  WHERE $cond";
  		return $this->custom_count($sql);
  	}
  	
  	function getQuickAccessAddedLinks($cond){
  		$sql = "SELECT l.link_id,link_text,link_parent_id FROM `quick_access` qa inner join links l on l.link_id=qa.link_id  WHERE $cond order by link_text";
  		return $this->joinQuery($sql);
  	}
  	
  	function getSublist($cond){
  		echo $sql = "SELECT link_id,link_text FROM links l WHERE $cond and link_status='1' order by link_priority,link_text";
  		return $this->joinQuery($sql);  	
  	}
  	
  	function getTopParent($link_id){
  		$sql="SELECT `link_parent_id` FROM `links` WHERE link_id=$link_id";
  		
  		$parent_id = $this->joinQueryOne($sql); 
  		
  		if($parent_id!=0){  			
  			return $this->getTopParent($parent_id);
  		}
  		else{
  			$link_test_id = $link_id;  			
  		}
  		
  		return $link_test_id;
  	}
 	
 
  }
?>

