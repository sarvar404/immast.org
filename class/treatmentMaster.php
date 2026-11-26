<?
  require_once('tblOp.php');
  class treatmentMaster extends tblOp
  {
	 
  	function treatmentMaster($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}

  	function searchTreatmentMaster($condition,$order,$fields)
  	{
  		
  		$sql="select $fields from treatmentMaster as t inner join hospitalMaster as h on h.hospitalId=s.hospital_id where $condition order by $order";
  		return $this->getAll_join($sql);
  	} 
  }
?>

