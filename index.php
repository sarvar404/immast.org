<?php
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");
$objLinks    = new links('links');
$objContent    = new tblOp('pagecontents');
$objTestimonials = new tblOp('success_stories');
$objSpeciality = new tblOp('specialityMaster');
$objNews = new tblOp('news');
$objPress = new tblOp('pressRelease');
$objDoctor = new tblOp('doctors');
$objProduct = new tblOp('products');
$objLogo = new tblOp('bannerManagement');
$obBanner = new tblOp('media_gallery');
$obSocial = new tblOp('greetings');
$indicators = new tblOp('indicators');

$sql = "SELECT * FROM indicators where id = 1";
$result = $indicators->connection->query($sql);
$Healthcare  = $result->fetch_assoc();
// echo "<pre>";
// print_r($Healthcare['indicator_value']);
// die();
$data = [];
if ($result && $result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $data[] = $row;
  }
}

// echo "<pre>";
// print_r($result->fetch_assoc());
// die();

// echo "<pre>";
// print_r($indicators);
// die();

$fetchProduct = $objProduct->getFields("*", "status='1' ", "id desc", 3);

$fetchFooter = $objLinks->getFields("link_id,link_text,link_parent_id,short_url,link_url", "link_parent_id='1' AND link_status='1'", "link_priority", 57);

$AboutArray = $objContent->getFields("link_id,link_contents", "link_id='166'", "");


$testimonialArray = $objTestimonials->getAll("status ='1' and video_file_type='S'", "priority ASC limit 6");

$videoTestimonialArray = $objTestimonials->getAll("status ='1' and video_file_type='S'", "success_story_id DESC limit 2");


/*******************************CODE START FOR PAGE CONTENT*********************************/

$id = $_GET['linkid'] ?? "";



$queryId = "SELECT * FROM links WHERE short_url='$id' AND link_status='1'";

// print_r($queryId);
// die();
$rec = mysqli_query($objLinks->connect(), $queryId);

$fetch = mysqli_fetch_array($rec);

$linkid  =  $fetch['link_id'] ?? "";

$getLink =  $objLinks->getRow("link_id=" . $linkid);

$pgContent = $objContent->getRow("link_id='$linkid'");


// Logo Code start here
$loho_array = $objLogo->getRow("status='1'");
//$banner_array = $obBanner->getRow("status='1'");
$banner_array = $obBanner->getFields("media_title,banner_image", "media_status='1'", "priority", 9);
//$logo_array = $loho_array->getFields("banner_image,fav_icon","status='1'","priority",9);


?>
<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <?php include('include/header_css.php'); ?>
  <link rel="stylesheet" type="text/css" href="<?= SITE_ROOT ?>assets/css/lms_calendar.css">
  <title>Home Page - IMMAST</title>
  <style>
    .navbar-brand {
      width: 250px;
    }

    .navbar-brand img {
      display: none;
    }

    .unmatched-learning-experience .unmatched-title {
      line-height: unset;
    }

    .unmatched-learning-experience .unmatched-title span {
      margin-top: -45px;
    }
  </style>
  <script src="<?php echo SITE_ROOT ?>assets/js/vendor/jquery-3.4.1.min.js"></script>
</head>

<body>
  <?php include('include/header.php'); ?>

  <!-- Video Banner -->
  <div class="container-fluid home-banner">
    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" data-bs-interval="13000">
      <div class="carousel-indicators">
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3" aria-label="Slide 4"></button>
        <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="4" aria-label="Slide 5"></button>
      </div>
      <div class="carousel-inner">

        <div class="carousel-item active">
          <video class="img-fluid" autoplay loop muted>
            <source src="<?= SITE_ROOT ?>assets/videos/IMMAST-banner-01.mp4" type="video/mp4" />
          </video>
          <div class="carousel-caption d-none d-md-block">
            <h5>Build Confidence & Skills</h5>
            <p class="text-start custom-text">Intensive hands-on practice on breathing-bleeding animal tissue models</p>
          </div>
        </div>

        <div class="carousel-item">
          <video class="img-fluid" autoplay loop muted>
            <source src="<?= SITE_ROOT ?>assets/videos/IMMAST-banner-02.mp4" type="video/mp4" />
          </video>
          <div class="carousel-caption d-none d-md-block">
            <h5>Train in a Simulated OR Setting</h5>
            <p class="text-start custom-text">Immersive environment that replicates OR, complete with real equipment & instruments</p>
          </div>
        </div>

        <div class="carousel-item">
          <video class="img-fluid" autoplay loop muted>
            <source src="<?= SITE_ROOT ?>assets/videos/IMMAST-banner-03.mp4" type="video/mp4" />
          </video>
          <div class="carousel-caption d-none d-md-block">
            <h5>Learn from the Masters</h5>
            <p class="text-start custom-text">Over-the-shoulder training by stalwarts of surgery & medicine</p>
          </div>
        </div>

        <div class="carousel-item">
          <video class="img-fluid" autoplay loop muted>
            <source src="<?= SITE_ROOT ?>assets/videos/IMMAST-banner-04.mp4" type="video/mp4" />
          </video>
          <div class="carousel-caption d-none d-md-block">
            <h5>Shorten Your Learning Curve</h5>
            <p class="text-start custom-text">Optimal blend of repeated hands-on practice & an A to Z programme</p>
          </div>
        </div>

        <div class="carousel-item">
          <video class="img-fluid" autoplay loop muted>
            <source src="<?= SITE_ROOT ?>assets/videos/IMMAST-banner-05.mp4" type="video/mp4" />
          </video>
          <div class="carousel-caption d-none d-md-block">
            <h5>Close-to-life Tissue Models</h5>
            <p class="text-start custom-text">Only training facility to offer breathing-bleeding animal tissue models for individual practice - breathing lungs, pulsating vessels, beating heart..</p>
          </div>
        </div>

      </div>

      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>

    <!-- banner logo -->
    <div class="bannerlogo">
      <img src="<?= SITE_ROOT ?>assets/images/logo.svg" alt="IMMAST">
    </div>

    <!-- gradient overlay -->
    <div class="gradient-overlay">

    </div>

  </div>



  <!-- content area -->
  <div class="container-fluid unmatched-learning-experience">
    <div class="container-fluid">

      <div style="clear:both;"></div>
      <div class="content-custom">
        <?php /*?><img src="<?= SITE_ROOT?>assets/images/unmatched.png" alt="" style="max-width: 35%; float: left; margin-right:15px;"><?php */ ?>
        <p>
          IMMAST, India, is an academic initiative run by doctors for doctors, to enhance skills and propagate safe and standard practices, across all disciplines. It is the only center of its kind in the world that offers hands-on training on near-life animal models, using in-vivo and ex-vivo tissue. The center creates an immersive environment for learning with models that perfectly mimic a live patient, re-created OT setting, and top of the line equipment. <a href="about-us" style="text-decoration: none; color: #3F63B2;">Read more...</a>
        </p>
      </div>
    </div>

    <!-- statistics -->

    <div class="stats-wrapper">
      <div class="row five-cols">
        <!-- 
        <div class="col-sm-2 col-xs-2 col-md-2 col-lg-2 my-2 stats">
         
          <div class="counting" data-count="28000" style="
                        display: inline-block; color:#3055A6
                    ">28000</div><span style="
                        display: inline-block; color:#3055A6; font-size:40px;
                    ">+</span>
          <h5>Healthcare Professional <br>Trained</h5>
        </div> -->
        <div class="col-sm-2 col-xs-2 col-md-2 col-lg-2 my-2 stats">
          <?php
          $sql = "SELECT * FROM indicators where id = 1";
          $result = $indicators->connection->query($sql);
          $Healthcare  = $result->fetch_assoc();
          ?>
          <div class="counting" data-count="<?php echo $Healthcare['indicator_value'] ?? 0 ?>" style="
                        display: inline-block; color:#3055A6
                    "><?php echo $Healthcare['indicator_value'] ?? 0 ?></div><span style="
                        display: inline-block; color:#3055A6; font-size:40px;
                    ">+</span>
          <h5>Healthcare Professional <br>Trained</h5>
        </div>

        <!-- <div class="col-sm-2 col-xs-2 col-md-2 col-lg-2 my-2 stats">
          <div class="counting" data-count="1700" style="
                            display: inline-block; color:#3055A6
                        ">1700</div><span style="
                            display: inline-block; color:#3055A6; font-size:40px;
                        ">+</span>
          <h5>Trainings <br>Conducted</h5>
        </div> -->
        <div class="col-sm-2 col-xs-2 col-md-2 col-lg-2 my-2 stats">
          <?php
          $sql = "SELECT * FROM indicators where id = 2";
          $result = $indicators->connection->query($sql);
          $TrainingsConducted  = $result->fetch_assoc();
          ?>
          <div class="counting" data-count="<?php echo $TrainingsConducted['indicator_value'] ?? 0 ?>" style="
                            display: inline-block; color:#3055A6
                        "><?php echo $TrainingsConducted['indicator_value'] ?? 0 ?></div><span style="
                            display: inline-block; color:#3055A6; font-size:40px;
                        ">+</span>
          <h5>Trainings <br>Conducted</h5>
        </div>

        <div class="col-sm-2 col-xs-2 col-md-2 col-lg-2 my-2 stats">
          <img class="img-fluid" src="https://immast.org/assets/images/acc2.jpg" alt="IMMAST">
        </div>

        <!-- <div class="col-sm-2 col-xs-2 col-md-2 col-lg-2 my-2 stats">
          <div class="counting" data-count="91" style="
                      display: inline-block; color:#3055A6
                  ">91</div><span style="
                      display: inline-block; color:#3055A6; font-size:40px;
                  ">+</span>
          <h5>Structured Certificate <br>Courses</h5>
        </div> -->
        <div class="col-sm-2 col-xs-2 col-md-2 col-lg-2 my-2 stats">
          <?php
          $sql = "SELECT * FROM indicators where id = 3";
          $result = $indicators->connection->query($sql);
          $CertificateCourses  = $result->fetch_assoc();
          ?>
          <div class="counting" data-count="<?php echo $CertificateCourses['indicator_value'] ?? 0 ?>" style="
                      display: inline-block; color:#3055A6
                  "><?php echo $CertificateCourses['indicator_value'] ?? 0 ?></div><span style="
                      display: inline-block; color:#3055A6; font-size:40px;
                  ">+</span>
          <h5>Structured Certificate <br>Courses</h5>
        </div>

        <!-- <div class="col-sm-2 col-xs-2 col-md-2 col-lg-2 my-2 stats">
          <div class="counting" data-count="23" style="
                    display: inline-block; color:#3055A6
                ">23</div>
          <h5>Super <br>Specialties</h5>
        </div> -->
        <div class="col-sm-2 col-xs-2 col-md-2 col-lg-2 my-2 stats">
          <?php
          $sql = "SELECT * FROM indicators where id = 4";
          $result = $indicators->connection->query($sql);
          $SuperSpecialties  = $result->fetch_assoc();
          ?>
          <div class="counting" data-count="<?php echo $SuperSpecialties['indicator_value'] ?? 0 ?>" style="
                    display: inline-block; color:#3055A6
                "><?php echo $SuperSpecialties['indicator_value'] ?? 0 ?></div><!--<span style="
                    display: inline-block; color:#3055A6; font-size:40px;
                ">+</span>-->
          <h5>Super <br>Specialties</h5>
        </div>


      </div>
    </div>



    <!-- 🔴 START – HACK WARNING TICKER (INLINE CSS) -->
    <!--<div style="background-color: red !important; color: white !important; font-size: 26px !important; overflow: hidden; width: 100%;margin-bottom: -3.1rem; margin-top: 20px; position: relative;">
      <p style="white-space: nowrap; animation: scroll-left 30s linear infinite; padding: 10px; font-weight: bold;">
        Please note that the IMMAST contact number <span style="color:black !important">8655659845</span> has been hacked.
        Please do not click any links sent from this number. Please ignore all messages from this number.
      </p>
    </div>-->

    <script>
      const style = document.createElement('style');
      style.innerHTML = `
    @keyframes scroll-left {
      0% { transform: translateX(100%); }
      100% { transform: translateX(-100%); }
    }
  `;
      document.head.appendChild(style);
    </script>
    <!-- 🔴 END – HACK WARNING TICKER -->


    <!-- courses -->
    <!-- calendar -->
    <div class="courses-calendar container-fluid" hidden>
      <div class="container">
        <div class="row">
          <h2>To know more about IMMAST’s unique hands-on training courses, choose a specialty</h2>
          <!-- <h2>Choose a Hands-on Training Course</h2> -->


          <div class="row">
            <div class="text-center p-4">
              <!--<a href="" class="view-all-btn">Choose Your speciality</a>-->
              <select class="view-all-btn" id="category_list" onChange="javascript: category_change();">
                <option>Choose Your Speciality</option>
              </select>
            </div>
          </div>
          <div class="row" id="calendar_html">
            <center>
              <h4>Loading Course Calender ...</h4>
            </center>
          </div>

        </div>
      </div>
    </div>

    <div style="text-align:center;">
      <h1 class="unmatched-title">Unmatched <span style="font-size:20px; color:#3F63B2;">Learning Experience</span></h1>
      <div style="clear:both;"></div>
    </div>

    <!-- <div style="width:100%; text-align: center;">
      <img src="images/unmatched.png" alt="" style="max-width: 50%;">
    </div> -->
    <!-- 
      <div style="clear:both;"></div>
      <div class="content-custom">
        <?php /*?><img src="<?= SITE_ROOT?>assets/images/unmatched.png" alt="" style="max-width: 35%; float: left; margin-right:15px;"><?php */ ?>
        <p>
          IMMAST, India, is an academic initiative run by doctors for doctors, to enhance skills and propagate safe and standard practices, across all disciplines. It is the only center of its kind in the world that offers hands-on training on near-life animal models, using in-vivo and ex-vivo tissue. The center creates an immersive environment for learning with models that perfectly mimic a live patient, re-created OT setting, and top of the line equipment. <a href="about-us" style="text-decoration: none; color: #3F63B2;">Read more...</a>
        </p>
      </div>
    </div> -->
  </div>

  <!-- testimonials -->
 <!-- testimonials -->
  <div class="container-fluid testimonial">
    <div class="container">
      <ul>
        <?php
        $i = 1;
        foreach ($testimonialArray as $tA) {
          // print_r($tA);
        ?>
          <li>
            <a style="color:#003" data-bs-toggle="modal" data-bs-target="#vid<?= $i ?>">
              <div class="get-video">
                <?= $tA['video_file'] ?>
              </div>
              <img src="<?= SITE_ROOT . "uploaded_files/successStory/thumb/" . $tA['thumb_image'] ?>" alt="<?php echo ucfirst($tA['patient_name']); ?>">
              <?php
              if ($i == 4) {
              ?>
                <div style="font-size:16px; color:#2a296c; text-align:center; margin-top:30px; font-family: Open-Sans; font-size:30px; font-weight:700;"><?php /*?><?php echo ucfirst($tA['patient_name']);?><?php */ ?></div>
              <?php
              }
              ?>
              <!-- Modal -->
              <div class="modal fade" id="vid<?= $i ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel"></h5>
                      <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <?php echo $tA['video_script'] ?>
                    </div>
                  </div>
                </div>
              </div>
            </a>
          </li>

        <?php $i++;
        } ?>

      </ul>

    </div>
  </div>
  <div class="container">
    <!-- <iframe width="560" height="315" src="https://www.youtube.com/embed/dRC2aPI1Kjg?si=PcImaBvINXWw0gIi" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe> -->


  </div>


  <?php include('include/footer.php'); ?>

  <script>
    $('.close').click(function() {
      location.reload();
    });
    let category_id = 14;

    let url = '/immastbackend/get_course_calender_design.pl?category_id=' + category_id;
    fetch(url)
      .then((result) => {
        return result.text();
      })
      .then((content) => {
        document.getElementById("calendar_html").innerHTML = content;
      });


    fetch('/immastbackend/get_categories.pl')
      .then((response) => response.json())
      .then((data) => {
        data.courses.map(function(item) {
          $('#category_list').append(`<option value="${item.id}" >${item.name}</option>`);
        });
      }).then(
        function() {
          $("#category_list").val(category_id);
        }
      );

    function category_change(item) {
      // alert('category changed');
      let cat_id = $('#category_list').val();
      window.location.href = '//courses.immast.org/?redirect=0&category=' + cat_id;
    }


    // function submit_form(e){
    //   let xhr = new XMLHttpRequest();
    //   xhr.open("post", url, async = true)
    //   xhr.withCredentials = true
    //   var form = docuement.getElementById(e.id)
    //   var htmlFormData = new FormData(form[0]);
    //   xhr.send(htmlFormData)
    //   xhr.onload = function () {
    //       if (xhr.status == 200) {
    //               alert("form Submitting is successfull.")
    //       }
    //   }
    // }
  </script>


</body>

</html>