<?php

?>
<!-- Google Analytics GA4 | Added by Ravi -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-XXXXXXX"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-XXXXXXX');
</script>
<!-- Event snippet for Submit lead form conversion page -->
<script>
gtag('event', 'conversion', {
'send_to': 'AW-17178684762/frqtCIjg9tYaENrat_8_',
'value': 1.0,
'currency': 'INR'
});
</script>

<style>
.overlay-content ul li{list-style:none;}
     .sub-menu {
  display: none;
}
.overlay-content .menu > li.is-open > .sub-menu {
  display: block;
}
.overlay-content .menu > li > .menu-toggle[aria-expanded="true"] {
  color: #fff;
}
#menu ul li{list-style:none;}
ul.sub-menu{
    margin:0;
    padding:0;
}
ul.sub-menu li a{font-size:24px; list-style:none;}
    .overlay-content ul#menu li{list-style:none;}
    ul.sub-menu li{list-style:none;}
ul.sub-menu li .sub-menu li a{font-size:20px;}
</style>

<!-- The overlay -->
            <div id="myNav" class="overlay" aria-hidden="true">
            
              <!-- Button to close the overlay navigation -->
              <a href="javascript:void(0)" class="closebtn" onClick="closeNav()">&times;</a>
            
              <!-- Overlay content -->
              
              
              <!--new menu-->
              <div class="overlay-content">
                  <ul class="menu">
                      <li><a href="<?= SITE_ROOT ?>">Home</a></li>

			<li><a href="//courses.immast.org/my" id="dashboard_link" >Dashboard</a></li>

                      <li><a class="menu-toggle" href="javascript:void(0);" aria-expanded="false" aria-controls="menu-about">About us &raquo;</a>
                        <ul class="sub-menu" id="menu-about">
                          <!--This works fine-->
                          <li><a href="<?= SITE_ROOT?>about-us" title="">About IMMAST</a></li>
                          <li><a href="<?= SITE_ROOT?>history-immast" title="">History</a></li>
                          <li><a href="<?= SITE_ROOT?>vision-quality" title="">Vision/Quality Policy</a></li>
                          <li><a href="<?= SITE_ROOT?>intellectual-property-declaration" title="">Intellectual Property Declaration</a></li>
                          <li><a href="<?= SITE_ROOT?>our-team" title="">Our Team</a></li>
                          <li><a href="<?= SITE_ROOT?>our-faculty" title="">Our Faculty</a></li>
                          <li><a href="<?= SITE_ROOT?>accreditations-affiliations" title="">Accreditations & Affiliations</a></li>
                          
                          <li><a href="<?= SITE_ROOT?>testimonials.php" title="">What they say about us</a></li>
                        </ul>
                      </li>
                      <li><a class="menu-toggle" href="javascript:void(0);" aria-expanded="false" aria-controls="menu-policies">Policies &raquo;</a>
                        <ul class="sub-menu" id="menu-policies">
                          <!--This works fine-->
                          <!-- <li><a href="<?= SITE_ROOT?>privacy-policy" title="">Privacy Policy</a></li>
                          <li><a href="<?= SITE_ROOT?>terms-and-conditions" title="">Terms and Condition</a></li> -->
                          <li><a href="<?= SITE_ROOT?>registrations-and-cancellations-policy" title="">Registrations and Cancellations Policy</a></li>
                          
                        </ul>
                      </li>
                      
                      <li><a href="<?= SITE_ROOT ?>courses-workshops">Courses & Workshops	</a>
                        <!--<ul class="sub-menu">-->
                        
                        <!--  <li><a href="javascript:void(0);">Hybrid &raquo;</a>-->
                        <!--    <ul class="nested sub-menu">-->
                              <!--Here is the problem-->
                        <!--      <li><a href="" title="">Course 1</a></li>-->
                        <!--      <li><a href="" title="">Course 2</a></li>-->
                        <!--    </ul>-->
                        <!--  </li>-->
                        <!--  <li><a href="javascript:void(0);">Fellowship &raquo;</a>-->
                        <!--    <ul class="nested sub-menu">-->
                             
                        <!--      <li><a href="" title="">Course 1</a></li>-->
                        <!--      <li><a href="" title="">Course 2</a></li>-->
                        <!--    </ul>-->
                        <!--  </li>-->
                        <!--  <li><a href="javascript:void(0);">On-Site &raquo;</a>-->
                        <!--    <ul class="nested sub-menu">-->
                              
                        <!--      <li><a href="" title="">Course 1</a></li>-->
                        <!--      <li><a href="" title="">Course 2</a></li>-->
                        <!--    </ul>-->
                        <!--  </li>-->
                        <!--</ul>-->
                      </li>
                      
                      <li><a href="//courses.immast.org/?redirect=0">Calendar</a>
                        <!--<ul class="sub-menu">
                          <!--This works fine-->
                          <!--<li><a href="javascript:void(0);">Fellowships & Observer ships &raquo;</a>
                            <ul class="nested sub-menu">
                              <!--Here is the problem-->
                              <!--<li><a href="//courses.immast.org/?redirect=0" title="">Specialties</a></li>
                              <li><a href="//courses.immast.org/?redirect=0" title="">Calendar</a></li>
                            </ul>
                          </li>-->
                          <!--<li><a href="javascript:void(0);">e Learning Courses &raquo;</a>
                            <ul class="nested sub-menu">-->
                              <!--Here is the problem-->
                              <!--<li><a href="//courses.immast.org/?redirect=0" title="">Specialties</a></li>
                              <li><a href="//courses.immast.org/?redirect=0" title="">Calendar</a></li>
                            </ul>
                          </li>
                          <li><a href="javascript:void(0);">Training Calendar &raquo;</a>
                            <ul class="nested sub-menu">-->
                              <!--Here is the problem-->
                              <!--<li><a href="//courses.immast.org/?redirect=0" title="">As per dates – Month view / week view</a></li>
                              <li><a href="//courses.immast.org/?redirect=0" title="">As per specialty</a></li>
                            </ul>
                          </li>
                        </ul>-->
                      </li>
                      
                      <li><a class="menu-toggle" href="javascript:void(0);" aria-expanded="false" aria-controls="menu-collaborate">Collaborate with us &raquo;</a>
                        <ul class="sub-menu" id="menu-collaborate">
                          <!--This works fine-->
                          <li><a href="<?= SITE_ROOT ?>training-courses" title="">Courses</a></li>
                          <li><a href="<?= SITE_ROOT ?>" title="">Design & Development</a></li>
                          <li><a href="<?= SITE_ROOT ?>technology-equipment-instruments" title="">Technology, Equipment / Instruments</a></li>
                          <li><a href="<?= SITE_ROOT ?>" title="">E learning </a></li>
                          <li><a href="<?= SITE_ROOT ?>research-innovation" title="">Research & Innovations</a></li>
                          <li><a href="<?= SITE_ROOT ?>contact-us.php" title="">Write to Us</a></li>
                        </ul>
                      </li>
                      
                      <li><a class="menu-toggle" href="javascript:void(0);" aria-expanded="false" aria-controls="menu-careers">Careers & Opportunities &raquo;</a>
                        <ul class="sub-menu" id="menu-careers">
                          <!--This works fine-->
                          <li><a href="<?= SITE_ROOT ?>career.php" title="">Internships for Management Graduates / Communication & Media Graduates</a></li>
                          <li><a href="<?= SITE_ROOT ?>career.php" title="">Vacancies / Teaching Positions</a></li>
                        </ul>
                      </li>
                      
                      <!--<li><a href="javascript:void(0);">Alumni Connect &raquo;</a>
                        <ul class="sub-menu">-->
                          <!--This works fine-->
                          <!--<li><a href="<?= SITE_ROOT ?>alumni-connect" title="">Member Services (Complimentary)</a></li>
                          <li><a href="" title="">Register for a Course</a></li>
                          <li><a href="" title="">Book a Practice session (Tissue/Simulator) </a></li>
                          <li><a href="" title="">Request photos/Certificates – Group photo as well as individual photos (contact@immast.org)</a></li>
                          <li><a href="<?= SITE_ROOT ?>knowledge-repository" title="">Access Post-Course material (Link to Knowledge Repository)</a></li>
                        </ul>
                      </li>-->
                      
                      <li><a class="menu-toggle" href="javascript:void(0);" aria-expanded="false" aria-controls="menu-knowledge">Knowledge Repository &raquo;</a>
                        <ul class="sub-menu" id="menu-knowledge">
                          <!--This works fine-->
                          <li><a href="<?= SITE_ROOT ?>knowledge-repository" title="">Submit article</a></li>
                          <!--<li><a href="" title="">Blogs/Newsletters</a></li>
                          <li><a href="" title="">Videos</a></li>
                          <li><a href="" title="">Pre Course/Post Course</a></li>-->
                        </ul>
                      </li>
                      
                      <li><a class="menu-toggle" href="javascript:void(0);" aria-expanded="false" aria-controls="menu-faqs">Frequently Asked Questions &raquo;</a>
                        <ul class="sub-menu" id="menu-faqs">
                          <!--This works fine-->
                          <li><a href="<?= SITE_ROOT?>faqs.php" title="">FAQs</a></li>
                          <li><a href="<?= SITE_ROOT?>travelling-to-the-center" title="">Travelling to the Center</a></li>
                                                    
                        </ul>
                      </li>
                      <!--<li><a href="<?= SITE_ROOT ?>faqs.php">FAQs</a></li>-->
                      
                      <li><a href="<?= SITE_ROOT ?>contact-us.php">Contact Us</a></li>
                      
                      
                      <!--<li>Menu-->
                      <!--  <ul class="sub-menu">-->
                          <!--This works fine-->
                      <!--    <li>Sub Menu-->
                      <!--      <ul class="nested sub-menu">-->
                              <!--Here is the problem-->
                      <!--        <li>Sub sub menu-->
                      <!--          <ul class="nested sub-menu">-->
                                  <!--Here is the problem too-->
                      <!--            <li>Sub sub sub menu</li>-->
                      <!--          </ul>-->
                      <!--        </li>-->
                      <!--      </ul>-->
                      <!--    </li>-->
                      <!--  </ul>-->
                      <!--</li>-->
                       
                    </ul>
                  
              </div>
              <!--new menu-->
              
              
              
              <!--</div>-->
            
            </div>
    <!-- header -->
    <div class="container-fluid inner-header">
      <div class="container">
      <nav class="navbar navbar-light animated bounceInDown" aria-label="Main Navigation">

        <div class="container-fluid">
          <a class="navbar-brand" href="<?= SITE_ROOT?>" title="IMMAST" style="width:250px;"><img src="<?= SITE_ROOT?>assets/images/immast-logo.png" alt="IMMAST" class="d-block d-sm-none" style="width:250px;"></a>
          <!-- menu links -->
          <ul class="menu-links">
            <li><a href="//courses.immast.org/login/" id="login_link">Login / Signup</a></li>
            <li><a href="<?= SITE_ROOT?>virtual-tour/?linkid=virtual-tour" target="_blank" style="padding-right: 0;">Virtual Tour</a></li>
          </ul>

          <a class="navbar-brand" href="<?= SITE_ROOT?>"><img src="<?= SITE_ROOT?>assets/images/logo.svg" alt="IMMAST" id="main-logo" class="main-header-logo" style="display: none;"></a>
          <!--<button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" onclick="openNav()"></span>
          </button>-->
          
	  <div style="display: flex;align-items: center;" >
	  	<span class="menu_text">Menu</span>
	  	<span style="font-size:30px;cursor:pointer; color:#fff;" onClick="openNav()">&#9776;</span>
	  </div>
		
          
          

          <div class="navbar-collapse collapse animated bounceInRight" id="navbarsExample01" style="">
            <ul class="navbar-nav me-auto mb-2">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="<?= SITE_ROOT?>">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>about-us.php">About Us</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT ?>courses-workshops">Courses & Workshops	</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT ?>training-courses">Collaborate with us</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>career.php">Careers &amp; Opportunities</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT ?>alumni-connect">Alumni Connect</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT ?>knowledge-repository">Knowledge Repository</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>faqs.php">FAQs</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>contact-us.php">Contact Us</a>
              </li>

              
            </ul>
          </div>
        </div>
      </nav>
      </div>
    </div>
