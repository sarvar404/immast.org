<?php
include('include/config.php');
require_once("class/tblOp.php");
require_once("class/links.php");
require_once("include/mscFunctions.php");
$objContent = new tblOp('pagecontents');

$objLink = new tblOp('links');

$AboutArray = $objContent->getFields("link_id,link_contents", "link_id='166'", "");

$LinkArray = $objLink->getFields("*", "link_id='166'", "");
$objLinks    = new links('links');
$fetchParent = $objLinks->getFields("link_id,link_text,link_parent_id,short_url,link_url", "link_parent_id='166' AND link_status='1'", "link_priority", "");

?>
<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include('include/header_css.php'); ?>
    <title>Enquiry - IMMAST</title>
</head>

<body>
    <?php include('include/header.php'); ?>

    <!-- Inner Banner -->
    <div class="container-fluid inner-banner">
        <img src="<?= SITE_ROOT ?>assets/images/inner-banner.jpg" alt="">

        <!-- breadcrumb -->
        <div class="container">
            <div class="page-title">
                <div class="title">Enquiry Form</div>
                <div class="breadcrumb-wrapper">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= SITE_ROOT ?>">Home</a></li>
                        <!--<li class="breadcrumb-item"><a href="#">About</a></li>-->
                        <li class="breadcrumb-item active" aria-current="page">Enquiry Form</li>
                    </ol>
                </div>
            </div>

            <!-- logo -->
            <a class="navbar-brand" href="index.php" title="IMMATS" style="position:absolute; top: 45%; margin-left: 180px; z-index:1;"><img src="<?= SITE_ROOT ?>assets/images/immast-logo.png" alt="IMMAST" style="width:450px;" class="d-none d-sm-block"></a>
        </div>



        <div class="gradient-overlay-bottom">
        </div>

    </div>
    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;

            font-family: 'Poppins', sans-serif;
        }

        .left-row .box-1 {
            text-align: end;
        }

        .box-1 {
            padding: 1rem;
        }

        .box-1 h2 {
            color: #ffd000;
            font-size: 5.5rem;
            font-weight: 400;
            line-height: .5rem;
            letter-spacing: .45rem;
            text-shadow: 0px 3px 8.5px rgba(0, 0, 0, 0.085);
        }

        .box-1 h2 span {
            color: black;
        }

        .box-1 h3 {
            color: #ec8f4a;
            font-size: 4.5rem;
            font-weight: 500;
            line-height: .1rem;
            letter-spacing: .5rem;
            text-shadow: 0px 3px 8.5px rgba(0, 0, 0, 0.116);
        }

        .box-1 h3 span {
            color: black;
        }

        .box-1 h1 {
            color: #264aad;
            font-size: 15rem;
            font-weight: 900;
            letter-spacing: -1.29rem;
            line-height: 15rem;
            text-shadow: 0px 3px 8.5px rgba(0, 0, 0, 0.397);


        }

        .box-1 p {
            font-size: 1rem;
            font-weight: 700;
            line-height: 1.2rem;
            padding-top: 2rem;
            padding-right: .2rem;
            letter-spacing: .1rem;
            text-shadow: 0px 3px 8.5px rgba(0, 0, 0, 0.397);
        }

        .box-2-1 {
            width: 320px;
            height: 400px;

        }

        .box-2-2 {
            width: 240px;
            height: 400px;

        }

        .box-2-2 h3 {
            font-size: 1.5rem;
        }

        .box-2-2 h5 {
            font-size: 1.3rem;
            line-height: -1.6rem;
        }

        .box-2-2 p {
            font-size: 1rem;
        }

        .imgs {
            height: 100% !important;
            width: 100% !important;
            background-image: url(https://immast.org/images/drsucitra.jpg);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0px 3px 8.5px rgba(0, 0, 0, 0.333);
        }



        .right-row .box-2-2 {
            background-color: #264aad;
            border-radius: 15px;
            color: white;
            padding: 1rem;
            box-shadow: 0px 3px 8.5px rgba(0, 0, 0, 0.333);
        }

        .box-3-1 {
            color: white;
            border-radius: 15px;
            background-color: #ec8f4a;
        }

        .box-3-2 {
            color: white;
            border-radius: 15px;
            background-color: #ffd000;
        }

        .box-3-3 {
            color: white;
            border-radius: 15px;
            background-color: #264aad;
        }

        .box-3-4 {
            color: white;
            border-radius: 15px;
            background-color: #ec8f4a;
        }

        .box-3 {
            padding: 1rem;
            box-shadow: 0px 3px 8.5px rgba(0, 0, 0, 0.333);
        }

        .box-3 h3 {
            font-size: large;
        }

        .box-3 h5 {
            font-size: .8rem;
        }

        .btn {
            color: aliceblue !important;
            background-color: transparent;
            border: none;
            text-shadow: 0px 3px 8.5px rgba(0, 0, 0, 0.333);
            font-weight: 500;
            font-size: smaller;
        }

        .box-3 p {
            display: none;
        }

        .img-2 {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0px 3px 8.5px rgba(0, 0, 0, 0.333);
        }

        @media only screen and (max-width: 1024px) {
            .box-1 h1 {
                font-size: 11rem;
                line-height: 11rem;
            }

            .box-1 h2 {
                font-size: 4rem;
                letter-spacing: .2rem;
            }

            .box-1 h3 {
                font-size: 4rem;
                letter-spacing: .2rem;
            }

            .box-2-1 {
                width: 240px;
                height: 320px;

            }

            .box-2-2 {
                width: 170px;
                height: 320px;
            }

            .box-2-2 h3 {
                font-size: 1.2rem;
            }

            .box-2-2 h5 {
                font-size: .9rem;
                line-height: -1.6rem;
            }

            .box-2-2 p {
                font-size: .7rem;
            }

            .box-3 h3 {
                font-size: .7rem;
                line-height: -.5rem;
            }

            .box-3 h5 {
                font-size: .6rem;
                line-height: -.3rem;
            }

            .box-3 button {
                font-size: .5rem;
            }

        }

        @media only screen and (max-width: 790px) {
            .box-1 h1 {
                font-size: 13.5rem;
                font-weight: 900;
                letter-spacing: -1.29rem;
                line-height: 15rem;
            }

            .box-1 h2 {
                font-size: 4.7rem;
                font-weight: 400;
                line-height: .5rem;
                letter-spacing: .45rem;
            }

            .box-1 h3 {
                font-size: 4.5rem;
                font-weight: 500;
                line-height: .1rem;
                letter-spacing: .5rem;
            }

            .box-2-1 {
                width: 380px;
                height: 400px;

            }

            .box-2-2 {
                width: 350px;
                height: 400px;

            }

            .box-2-2 h3 {
                font-size: 1.2rem;
            }

            .box-2-2 h5 {
                font-size: .9rem;
                line-height: -1.6rem;
            }

            .box-2-2 p {
                font-size: .7rem;
            }

            .box-3 h3 {
                font-size: 1rem;
            }

            .box-3 h5 {
                font-size: .6rem;
            }

            .box-3 p {
                display: block;
            }

            .row1 div {
                width: 300px;
                height: 300px;

            }

            .row2 div {
                width: 300px;
                height: 300px;

            }

            .box-3-1,
            .box-3-2 {
                margin-left: 30px;
            }

            /* .box-3-3,.box-3-4{
                margin-left: 12px;
                margin-right: 13px;
            }  */
        }

        @media only screen and (max-width: 426px) {
            .box-1 h1 {
                font-size: 7.5rem;
                font-weight: 900;
                letter-spacing: -.8rem;
                line-height: 9rem;
            }

            .box-1 h2 {
                font-size: 2.6rem;
                font-weight: 400;
                line-height: .3rem;
                letter-spacing: .3rem;
            }

            .box-1 h3 {
                font-size: 2.5rem;
                font-weight: 500;
                line-height: .1rem;
                letter-spacing: .5rem;
            }

            .box-1 p {
                font-size: .8rem;
            }

            .box-2,
            .row1,
            .row2 {
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 10px;
                flex-direction: column;
            }

            .box-2-1 {
                width: 380px;
                height: 400px;

                margin: 0 2rem;
                margin-bottom: 1rem;
            }

            .box-2-2 {
                width: 380px;
                height: 200px;
                margin: 0 2rem;
            }


        }
    </style>
    <?php
echo 'PHP version: ' . phpversion();

?>
    <!-- content area -->
    <div class="container-fluid mt-1">
        <div class="row left-row">
            <div class="col-lg-7 col-md-12 col-sm-12 box-1">
                <h2> <span class="span1">an</span> imagination</h2>
                <h1>LARGER</h1>
                <h3><span class="span1">than a</span> dream</h3>
                <p>Meet IMMAST's team <br>
                    of professionals transforming ambitious <br>
                    imagination into tangible,groundbreaking reality </p>
            </div>
            <div class="col-lg-5 col-md-12 col-sm-12 box-2">
                <div class="row right-row  ">
                    <div class="col-lg-7 col-md-6 col-sm-12 box-2-1">
                        <div class="imgs">
                            <!-- <img src="https://immast.org/images/drsucitra.jpg" alt="img"> -->
                        </div>

                    </div>
                    <div class="col-lg-5 col-md-6 col-sm-12 box-2-2 position-relative">
                        <h3>Dr. Suchitra V Bindoria</h3>
                        <h5>Vice President, IMMAST</h5>
                        <p>Dr Suchitra V Bindoria is a public health leader, strategist and an innovator, with over 20
                            years of experience in conceptualizing and leading large-scale public health programs.</p>
                        <button class="btn p-1  position-absolute bottom-0 end-0 m-3">Read More</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-lg-6 px-1 ">
                <div class="row mx-1 my-1 row1">
                    <div class="col-lg-3 col-md-6 col-sm-12 my-1 ">
                        <div class="img-2 "> <img class="img-fluid" src="https://immast.org/images/Shikha.png" alt="img"> </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 box-3 box-3-1 position-relative my-1 ml-3">
                        <h3>Shikha Rajagopal Rudraraju</h3>
                        <h5>Assistant Director</h5>
                        <p>A versatile healthcare management professional with rich experience in managing large scale
                            healthcare facilities</p>
                        <button class="btn p-1 btn-warning position-absolute bottom-0 end-0 m-3">Read More</button>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 my-1">
                        <div class="img-2   "> <img class="img-fluid" src="https://immast.org/images/Dr-Nikhil.png" alt="img"></div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 box-3 box-3-2 position-relative my-1 ml-3">
                        <h3>Dr. Nikhil Patel</h3>
                        <h5>Assistant Director</h5>
                        <p>Dr Nikhil Patel is Assistant Director at IMMAST where he coordinates, leads the team, trains,
                            and helps in developing</p>
                        <button class="btn p-1  position-absolute bottom-0 end-0 m-3">Read More</button>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 px-1 ">
                <div class="row mx-1 my-1 row2">
                    <div class="col-lg-3 col-md-6 col-sm-12 box-3 box-3-3 position-relative my-1">
                        <h3>Dr. Nikunj Fofani</h3>
                        <h5>Associate Director – Quality & Research</h5>
                        <p>Dr Vidyunmala Agarwal is a public health expert with a strong track record of success in
                            managing and implementing</p>
                        <button class="btn p-1 position-absolute bottom-0 end-0 m-3">Read More</button>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 my-1">
                        <div class="img-2 "> <img class="img-fluid" src="https://immast.org/images/nikunj.png" alt="img"></div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 box-3 box-3-4 position-relative my-1">
                        <h3>Dr Vidyunmala Agarwal</h3>
                        <h5>Associate Director – Outbound Education</h5>
                        <p>Dr Nikunj Fofani has joined IMMAST team as Associate Director. He is leading the quality
                            assurance,</p>
                        <button class="btn p-1  position-absolute bottom-0 end-0 m-3">Read More</button>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 my-1">
                        <div class="img-2 "> <img class="img-fluid" src="https://immast.org/images/Dr-vidyunmala.png" alt="img"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- content area -->
    <!-- courses -->
    <!-- calendar -->
    <?php include('include/footer.php'); ?>
</body>

</html>