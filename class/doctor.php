<?php	include_once 'include/head.php';?>
<div id="bodydoctor">
  <?php $page=1; include_once 'include/left_area.php' ?>
  <!--left box end &amp; right box start-->
  <div id="rightdoctor">
    <div class="content">
<?php 	
	if($fetchDoctor['brief_profile']!="")
	{
		echo '<h2>Brief Profile:- </h2>';
		echo '<p style="text-align:justify">'.ucfirst($fetchDoctor['brief_profile']).'</p>';
 	}
	if($fetchDoctor['previous_experience']!="")
	{
		echo '<h2>Previous Experience:- </h2>';
		echo '<p style="text-align:justify">'.ucfirst($fetchDoctor['previous_experience']).'</p>';
 	}
 	   	
	if($fetchDoctor['membership']!="") 
	{ 
		echo '<h2>Membership:-</h2>';
		echo '<p style="text-align:justify">'.ucfirst($fetchDoctor['membership']).'</p>';
	}
	
	if($fetchDoctor['education_fellowship']!="") 
 	{ 
		echo '<h2>Other Achivement/ Fellowships:-</h2>';
		echo '<p style="text-align:justify">'.ucfirst($fetchDoctor['education_fellowship']).'</p>';
	}
	
	if($fetchDoctor['honours_awards']!="") 
 	{ 
		echo '<h2>Awards & Honours:-</h2>';
		echo '<p style="text-align:justify">'.ucfirst($fetchDoctor['honours_awards']).'</p>';
	}
	
	if($fetchDoctor['special_interest']!="") 
 	{ 
		echo '<h2>Special Interests:-</h2>';
		echo '<p style="text-align:justify">'.ucfirst($fetchDoctor['special_interest']).'</p>';
	}
	
?>
      <div class="clearer"></div>
      <div class="d_testi">
        <h1>Press Coverage:-</h1>
        <?php
         echo ($pressArray[0]['thumb_image']) ? '<img align="left" src="uploaded_files/pressrelease/'.$pressArray[0]['thumb_image'].'" alt="" width="89" height="65" />' : '' ;
         echo (strlen($pressArray[0]['short_description']) > 120) ? substr($pressArray[0]['pr_description'],0,120).'&hellip' :$pressArray[0]['pr_description'];
         echo '<p><a href="coverage.php?press='. $pressArray[0]['id'].'&id='.$pressArray[0]['doctor_id'].'">read more...</a></p>';
        ?>
      </div>
      <div class="d_testi">
        <h1>Patient Testimonials:-</h1>
        <img align="left" src="images/profile/pt2.jpg" alt="" />I wanted to write and thank you all and specifically Dr. Neeraj Bhalla, Chairman, for his assistance in caring for my father Mr. R. S. Monga.
        <p><a href="#">read more...</a></p>
      </div>
    </div>
  </div>
</div>
<!--body end footer start-->
<?php
	include_once 'include/foot.php';
?>
