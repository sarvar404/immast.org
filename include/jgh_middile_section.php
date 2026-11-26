<figure class="index-middle-panel">
  <main>
    <?php
if($testimonialArray)
{
?>
    <section class="index-middle-left-panel">
      <?php
	if($loho_array["banner_url"])
	{
	?>
      <h2>What patients say About
        <?=$loho_array["banner_url"]?>
      </h2>
      <?php
	}
	else
	{
		?>
      <h2>What patients say About Enter Title</h2>
      <?
	}
	 ?>
      <div class="slider1">
        <?php 
   foreach($testimonialArray as $tA) 
   { 
   ?>
        <section> <a href="<?=SITE_ROOT?>testimonial-details/<?=$tA['short_url']?>">
          <p><?php echo substr($tA['short_description'],0,85)?></p>
          <div class="testimonial-icon">
            <?php
				if($tA['thumb_image'])
				{
				?>
            <img src="<?php echo SITE_ROOT?>uploaded_files/successStory/thumb/<?php echo $tA['thumb_image'] ?>" width="78px" height="80px" style="border-radius:100%" />
            <?php
				}
				else
				{
				?>
            <img src="<?php echo SITE_ROOT?>images/testimonial-icon.png" width="78px" height="80px" />
            <?php
				}
				?>
          </div>
          <div class="name">-<?php echo ucfirst($tA['patient_name']);?></div>
          </a> 
		   		  </section>
        <?php } ?>
		


		 
      </div>
      
  <br>

		  <div style=" margin-top:10px; border-top:1px solid #EBEBEB; width:30%; margin:auto; padding:10px; text-transform:uppercase;"> <a style=" font-size:11px; color:#999;" href="<?php echo SITE_ROOT?>testimonial.php">View All</a></div>	
    </section>
    <?php
}
?>
    <section class="index-middle-right-panel">
      <div class="preventive-img"><img src="<?=SITE_ROOT?>images/preventive-img.png" alt=""></div>
      <h2>Preventive<br/>
        Health<br/>
        Checkup</h2>
      <div class="clear"></div>
      <p>We at SWT believe "Prevention is better than Cure". Moving ahead with this noble theme we have designed a health check program to identify risk factors & early indicators so as to prevent & cure disease before it sets in. The idea is to prevent an illness form occurring & setting you on path of health and wellbeing.</p>
      <a href="#" class="read-more"><img src="<?=SITE_ROOT?>images/previous-icon.png" alt=""></a> </section>
    <div class="clear"></div>
  </main>
</figure>