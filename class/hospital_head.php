<?php
  require_once('tblOp.php');
  class hospital_head extends tblOp
  {
	

  	function hospital_head($tablename)
  	{
  		$this->todays_date = date("Y-m-d");
  		parent::__construct($tablename);
  	}
  	function getAllJoint($condition){
  	      $sql="(select h.isDoctor,h.head_id as head_id,h.name as name,h.designation as designation,h.status,h.image from hospital_head as h where h.isDoctor='0'  and $condition)
  	         union (select h.isDoctor,h.head_id as head_id,concat(d.first_name,' ',d.last_name) as name,d.designation as designation,h.status as status,d.pi_image1 as image  from hospital_head as h inner join doctors as d on d.doctor_id=h.doctorId where h.isDoctor='1'  and $condition)
  	        ";
  	        return $this->joinQuery($sql);
  	}
  	function getRowJoint($condition){
  	        $sql="(select h.head_id as head_id,h.name as name,h.designation as designation,h.status,h.image as image,h.isdoctor,h.doctorId from hospital_head as h where h.isDoctor='0' and h.status='1' and $condition)
  	         union (select h.head_id as head_id,concat(d.first_name,' ',d.last_name) as name,d.designation as designation,h.status as status,d.pi_image1 as image ,h.isdoctor,h.doctorId from hospital_head as h inner join doctors as d on d.doctor_id=h.doctorId where h.isDoctor='1' and h.status='1' and $condition)
  	        ";
  	        return $this->getRow_join($sql);
  	}
 
  }
?>

