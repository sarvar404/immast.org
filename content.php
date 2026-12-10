<?php
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");
$objContent = new tblOp('pagecontents');
$objLinks    = new links('links');
$objSpeciality = new tblOp('specialityMaster');
$splCoeArray = $objSpeciality->getFields("*", "status='1'", "priority", '');
$id = $_GET['linkid'];
$queryId = "SELECT * FROM links WHERE short_url='$id' AND link_status='1'";
$rec = mysqli_query($objLinks->connect(), $queryId);
$fetch = $rec ? mysqli_fetch_array($rec, MYSQLI_ASSOC) : false;
if (!$fetch) {
  http_response_code(404);
  require __DIR__ . '/404.php';
  exit;
}
$linkid  =  $fetch['link_id'];
$getLink =  $objLinks->getRow("link_id=" . $linkid);
$pgContent = $objContent->getRow("link_id='$linkid'");
if (!$pgContent || trim((string) ($pgContent['link_contents'] ?? '')) === '') {
  http_response_code(404);
  require __DIR__ . '/404.php';
  exit;
}
if (in_array($fetch['short_url'], array('training-courses', 'technology-equipment-instruments', 'research-innovation'), true)) {
  if (session_id() === '') {
    session_start();
  }
  if (empty($_SESSION['course_interest_csrf_token'])) {
    $_SESSION['course_interest_csrf_token'] = bin2hex(random_bytes(32));
  }
}
$fetchParent = $objLinks->getFields("link_id,link_text,link_parent_id,short_url,link_url", "link_parent_id='166' AND link_status='1'", "link_priority", "");

?>
<!doctype html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php include('include/header_css.php'); ?>
  <title><?php echo $getLink['link_text'] ?> - IMMAST</title>
  <?php if ($_SERVER["REQUEST_URI"] == '/history-immast') { ?>
    <style>
      .col-sm-9 p img {
        width: 100% !important;
        height: auto !important;
      }
    </style>
  <?php } ?>
  <?php if ($_SERVER["REQUEST_URI"] == '/our-team') { ?>
    <style>
      .query-btn {
        position: fixed;
        font-weight: bold;
        font-size: 20px;
        right: -200px !important;
        top: 65vh;
        padding: 11px 22px;
        color: white;
        background-color: #ff7b00;
        transform-origin: 0 0;
        transform: rotate(-90deg);
        box-shadow: 0px 3px 8.5px rgba(0, 0, 0, 0.438);
        border-radius: 10px 10px 0px 0px;
        border: none !important;
      }

      .query-btn:hover {
        background-color: #3f63b2;
        color: white;
      }
    </style>
  <?php } ?>
</head>

<body>
  
  <?php include('include/header.php'); ?>

  <!-- Inner Banner -->
  <div class="container-fluid inner-banner">
    <?php
    // echo $_SERVER["REQUEST_URI"];
    if ($_SERVER["REQUEST_URI"] == '/about-us') { ?>
      <img src="<?= SITE_ROOT ?>assets/images/about-banner.jpg" alt="">
    <?php } else { ?>
      <img src="<?= SITE_ROOT ?>assets/images/inner-banner.jpg" alt="">
    <?php } ?>


    <!-- breadcrumb -->
    <div class="container">
      <div class="page-title">
        <div class="title"><?php echo $getLink['link_text'] ?></div>
        <div class="breadcrumb-wrapper">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= SITE_ROOT ?>">Home</a></li>
            <!--<li class="breadcrumb-item"><a href="#">About</a></li>-->
            <li class="breadcrumb-item active" aria-current="page"><?php echo $getLink['link_text'] ?></li>
          </ol>
        </div>
      </div>

      <!-- logo -->
      <a class="navbar-brand" href="index.php" title="IMMATS" style="position:absolute; top: 45%; margin-left: 180px; z-index:1;"><img src="<?= SITE_ROOT ?>assets/images/immast-logo.png" alt="IMMAST" style="width:450px;" class="d-none d-sm-block"></a>
    </div>



    <div class="gradient-overlay-bottom">
    </div>

  </div>

  <!-- content area -->
  <div class="container-fluid inner-content">
    <?php if ($_SERVER['REQUEST_URI'] != '/our-team') : ?>
      <div class="container">
      <?php endif; ?>
      <!--<div class="row">

       <?php /*?> <?php if($fetchParent['link_parent_id']=166){ ?>
          <div class="col-sm-3">
            <ul class="left-sub-menus">
			
              <li><a href="" title="" class="active">About Us</a></li>
              <?php
                foreach($fetchParent as $abp)
                {
              ?>
              <li><a href="<?php echo SITE_ROOT?><?=$abp['short_url']; ?>" title=""><?php echo $abp['link_text'] ?></a></li>
              <?php
                }
              ?>  
            
            </ul>
          </div>
          <?php } ?><?php */ ?>-->

      <div class="col-sm-10" style="width:100%;">
        <?php
        if ($pgContent['link_contents'] != '') {
          $pageHtml = stripslashes($pgContent['link_contents']);
          $hostAwareImagePages = array('history-immast', 'our-team', 'our-faculty', 'accreditations-affiliations', 'travelling-to-the-center', 'outbound-education');
          if (in_array($fetch['short_url'], $hostAwareImagePages, true)) {
            $pageHtml = preg_replace_callback(
              '~(<img\b[^>]*\bsrc\s*=\s*)(["\'])(.*?)\2~i',
              function ($matches) {
                $source = html_entity_decode($matches[3], ENT_QUOTES, 'UTF-8');
                $parts = parse_url($source);
                if (!is_array($parts) || empty($parts['path'])) {
                  return $matches[0];
                }

                $host = strtolower($parts['host'] ?? '');
                $path = $parts['path'];
                if ($host === '' && preg_match('~\A/?(?:userfiles|images|assets)/~', $path)) {
                  // CMS root-relative paths must stay inside the active site
                  // base (for example /immast.org/userfiles/ locally).
                  $path = '/' . ltrim($path, '/');
                } elseif (in_array($host, array('immast.org', 'www.immast.org'), true)) {
                  if (!preg_match('~\A/(?:userfiles|images|assets)/~', $path)) {
                    return $matches[0];
                  }
                } elseif ($host === 'preferableprojects.in' && strpos($path, '/immast/userfiles/') === 0) {
                  $path = substr($path, strlen('/immast'));
                } else {
                  return $matches[0];
                }

                $localUrl = SITE_ROOT . ltrim($path, '/');
                if (isset($parts['query'])) {
                  $localUrl .= '?' . $parts['query'];
                }
                if (isset($parts['fragment'])) {
                  $localUrl .= '#' . $parts['fragment'];
                }

                return $matches[1] . $matches[2] . htmlspecialchars($localUrl, ENT_QUOTES, 'UTF-8') . $matches[2];
              },
              $pageHtml
            );
          }
          if ($fetch['short_url'] === 'travelling-to-the-center') {
            $travelMapPlaces = array(
              'Gateway of India',
              'Marine Drive',
              'Chhatrapati Shivaji Maharaj Terminus',
              'Elephanta Caves',
              'Crawford Market',
              'Haji Ali Dargah',
              'Sanjay Gandhi National Park'
            );
            $travelMapIndex = 0;
            $pageHtml = preg_replace_callback(
              '~<iframe\b[^>]*>.*?</iframe>~is',
              function ($matches) use (&$travelMapIndex, $travelMapPlaces) {
                if (!isset($travelMapPlaces[$travelMapIndex])) {
                  return $matches[0];
                }

                $place = $travelMapPlaces[$travelMapIndex++] . ', Mumbai, India';
                $embedUrl = 'https://maps.google.com/maps?q=' . rawurlencode($place) . '&output=embed';
                $directionsUrl = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($place);
                $iframe = preg_replace_callback(
                  '~(\bsrc\s*=\s*)(["\'])(.*?)\2~i',
                  function ($srcMatches) use ($embedUrl) {
                    return $srcMatches[1] . $srcMatches[2] . htmlspecialchars($embedUrl, ENT_QUOTES, 'UTF-8') . $srcMatches[2];
                  },
                  $matches[0],
                  1
                );
                $directionsLink = '<a href="' . htmlspecialchars($directionsUrl, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer" style="display:inline-block;margin:10px;padding:8px 12px;border-radius:4px;background:#3055a6;color:#fff;font-weight:600;text-decoration:none">Get directions</a>';

                return $iframe . $directionsLink;
              },
              $pageHtml
            );
          }
          if (in_array($fetch['short_url'], array('training-courses', 'technology-equipment-instruments', 'research-innovation'), true)) {
            $courseInterestSource = $fetch['short_url'];
            ob_start();
            include __DIR__ . '/include/course_interest_form.php';
            $courseInterestForm = ob_get_clean();
            $pageHtml = preg_replace('~<form\b[^>]*>.*?</form>~is', $courseInterestForm, $pageHtml, 1, $formCount);
            if ($formCount === 0) {
              $pageHtml .= $courseInterestForm;
            }
          }
          echo $pageHtml;
        } else {
        ?>
          Coming Soon.....!
        <?php
        }
        ?>
      </div>
      <?php if ($_SERVER['REQUEST_URI'] != '/our-team') : ?>
      </div>
    <?php endif; ?>
  </div>
  </div>

  <!-- content area -->
  <!-- courses -->
  <!-- calendar -->
  <?php include('include/footer.php'); ?>
</body>

</html>


<!--  -->
