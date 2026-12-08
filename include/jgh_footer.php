


    <!-- footer start -->
        <div class="footer2-section section section-padding">
        <div class="container">
            <div class="row learts-mb-n40">

                <div class="col-lg-6 learts-mb-40">
                    <div class="widget-about">
                        <img src="assets/images/logo/logo-2.webp" alt="">
                        
                    </div>
                </div>

                <div class="col-lg-4 learts-mb-40">
                    <div class="row">
                        <div class="col">
                            <ul class="widget-list">
                                <li><a href="<?= SITE_ROOT?>">Home</a></li>
                                <li><a href="<?= SITE_ROOT?>about-us.php">About Us</a></li>
                                <li><a href="<?= SITE_ROOT?>products">Products</a></li>
                                <li><a href="<?= SITE_ROOT?>photo-gallery.php">Photo Gallery</a></li>
                            </ul>
                        </div>
                        <div class="col">
                            <ul class="widget-list">
                                <li><a href="<?= SITE_ROOT?>testimonial.php">Testimonials</a></li>
                                <li><a href="<?= SITE_ROOT?>contact-us.php">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-2 learts-mb-40">
                    <ul class="widget-list">
                        <li> <i class="fab fa-twitter"></i> <a href="https://www.twitter.com/">Twitter</a></li>
                        <li> <i class="fab fa-facebook-f"></i> <a href="https://www.facebook.com/">Facebook</a></li>
                        <li> <i class="fab fa-instagram"></i> <a href="https://www.instagram.com/">Instagram</a></li>
                        <li> <i class="fab fa-youtube"></i> <a href="https://www.youtube.com/">Youtube</a></li>
                    </ul>
                </div>

            </div>
        </div>
    </div>

    <div class="footer2-copyright section">
        <div class="container">
            <p class="copyright text-center">&copy; 2022 CS Diagnostics Indiq. All Rights Reserved | Powered by <a href="https://www.prfbl.com" target="_blank">PRFBL</a></p>
        </div>
    </div>
    <!-- footer end -->


    <!-- enquiry form -->
    <a href="#exampleModal" title="" style="position: fixed; bottom: 450px; color: #fff; z-index: 11111; display: inline-block; padding: 15px 35px; background: #2dbaf8; font-size: 26px; transform: rotate(270deg); right:-61px;" data-bs-toggle="modal" data-bs-target="#exampleModal">Enquire Now</a>

    <!-- Enquiry Form -->
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Enquire Now</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="exampleFormControlInput1" class="form-label">Full Name</label>
              <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Enter Full Name">
            </div>
            <div class="mb-3">
              <label for="exampleFormControlInput1" class="form-label">Email</label>
              <input type="email" class="form-control" id="exampleFormControlInput1" placeholder="Enter Email">
            </div>
            <div class="mb-3">
              <label for="exampleFormControlInput1" class="form-label">Mobile</label>
              <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="9910XXXXXX">
            </div>
            <div class="mb-3">
              <label for="exampleFormControlInput1" class="form-label">Subject</label>
              <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="Enter Subject">
            </div>
            <div class="mb-3">Message</label>
              <textarea class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-success">Submit</button>
            
          </div>
        </div>
      </div>
    </div>

    <!-- JS
============================================ -->

    <!-- Vendors JS -->
    <script src="<?php echo SITE_ROOT?>assets/js/vendor/modernizr-3.6.0.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/vendor/jquery-3.4.1.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/vendor/jquery-migrate-3.1.0.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/vendor/bootstrap.bundle.min.js"></script>

    <!-- Plugins JS -->
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/select2.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/jquery.nice-select.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/swiper.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/slick.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/mo.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/jquery.ajaxchimp.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/jquery.countdown.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/imagesloaded.pkgd.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/isotope.pkgd.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/jquery.matchHeight-min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/ion.rangeSlider.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/photoswipe.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/photoswipe-ui-default.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/jquery.zoom.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/ResizeSensor.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/jquery.sticky-sidebar.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/product360.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/jquery.magnific-popup.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/jquery.scrollUp.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/scrollax.min.js"></script>
    <script src="<?php echo SITE_ROOT?>assets/js/plugins/instafeed.min.js"></script>

    <!-- Use the minified version files listed below for better performance and remove the files listed above -->
    <!-- <script src="assets/js/vendor/vendor.min.js"></script>
<script src="assets/js/plugins/plugins.min.js"></script> -->

    <!-- Main Activation JS -->
    <script src="<?php echo SITE_ROOT?>assets/js/main.js"></script>

</body>

</html>
