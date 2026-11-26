<style>
    /* Mixin */
@mixin flexBox() {
  display: -ms-flexbox;
  display: -webkit-box;
  display: -webkit-flex;
  display: flex;
}

@mixin align-items($align) {
  -webkit-align-items: $align;
  align-items: $align;
}

@mixin justify-content($justify) {
  -webkit-justify-content: $justify;
  justify-content: $justify;
  -ms-flex-pack: $justify;
}

@mixin box-sizing($border-box) {
  -webkit-box-sizing: $border-box;
  -moz-box-sizing: $border-box;
  box-sizing: $border-box;
}

@mixin transform($transforms) {
  -moz-transform: $transforms;
  -o-transform: $transforms;
  -ms-transform: $transforms;
  -webkit-transform: $transforms;
  transform: $transforms;
}

@mixin translate ($x, $y) {
  @include transform(translate($x, $y));
}

@mixin transition($transition...) {
  -moz-transition:    $transition;
  -o-transition:      $transition;
  -webkit-transition: $transition;
  transition:         $transition;
}

/* reset */
* {
  padding: 0;
  margin: 0;
}

nav {
  background-color: #91cfa1;
  height: 50px;
  padding: 0 16px;
  @include flexBox();
  @include align-items(center);

  .m-menu__checkbox {
    display: none;
  }
  
  label.m-menu__toggle {
    cursor: pointer;
  }
  
  .m-menu {
    position: absolute;
    top: 0;
    left: 0;
    max-width: 450px;
    width: calc(100vw - 30px);
    height: 100%;
    @include transform(translate3d(-450px, 0, 0));
    @include transition(transform 0.35s);
    z-index: 1;
    overflow: hidden;
    background-color: #fff;
    
    &__overlay {
      background-color: hsla(0,0%,40.4%,.5);
      position: absolute;
      top: 0;
      width: 100%;
      bottom: 0;
      z-index: 1;
      display: none;
    }
    
    &__header {
      padding: 0 16px;
      height: 50px;
      @include flexBox();
      @include justify-content(space-around);
      @include align-items(center);
      border-bottom: 1px solid #e8e8e8;

      span {
        font-size: 1.2rem;
        font-weight: bold;
        text-align: center;
        width: 100%;
      }
    }
    
    .m-menu {
	    @include transform(translate3d(480px, 0, 0));
    }
    
    ul {
      height: 100%;
      overflow-y: auto;

      li {
      
        a, label {
          display: block;
          text-align: left;
          padding: 0 15px;
          line-height: 47px;
          text-decoration: none;
          color: #333;
          cursor: pointer;
          font-size: 1rem;
          border-bottom: 1px solid #e8e8e8;
          position: relative;
        }

        label {
          &.a-label__chevron::after {
            content: '';
            position: absolute;
            display: inline-block;
            height: 10px;
            width: 10px;
            border-color: #333;
            border-style: solid;
            border-width: 1px 1px 0 0;
            @include transform(rotate(45deg));
            top: 50%;
            margin-top: -5px;
            right: 16px;
          }
        }

        .-invisible {
          border-bottom: 0;
        }

      }
    }
  }
  
  .m-menu .m-menu label.m-menu__toggle {
    @include flexBox();
    border-bottom: 0;
    padding: 0;
    @include box-sizing(content-box);
  }

  /* fade in checked menu */
  .m-menu__checkbox:checked {
    ~ .m-menu__overlay {
      display: block;
    }
    ~ .m-menu {
      @include transform(translate3d(0, 0, 0));
    }
  }
}

.wrapper {
  width: 480px;
  height: 667px;
  margin: 0 auto;
  overflow: hidden;
  background-color: #fff;
  position: relative;
}

</style>


<!-- The overlay -->
            <div id="myNav" class="overlay">
            
              <!-- Button to close the overlay navigation -->
              <a href="javascript:void(0)" class="closebtn" onClick="closeNav()">&times;</a>
            
              <!-- Overlay content -->
              <!--old menu-->
              <!--<div class="overlay-content">-->
              <!--  <a class="nav-link active" aria-current="page" href="<?= SITE_ROOT?>">Home</a>-->
              <!--  <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>about-us.php">About Us</a>-->
              <!--  <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>training-and-skill-development">Training and Skill Development</a>-->
              <!--  <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>collaborate-with-us">Collaborate With Us</a>-->
              <!--  <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>career.php">Careers &amp; Opportunities</a>-->
              <!--  <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>alumni-connect">Alumni Connect</a>-->
              <!--  <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>knowledge-repository">Knowledge Repository</a>-->
              <!--  <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>testimonials.php">Testimonials</a>-->
              <!--  <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>faqs.php">FAQs</a>-->
              <!--  <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>contact-us.php">Contact Us</a>-->
              
              <!--old menu-->
              
              <!--new menu-->
              <div class="overlay-content">
                  
                <a class="nav-link active" aria-current="page" href="<?= SITE_ROOT?>">Home</a>
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>about-us.php">About Us</a>
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>training-and-skill-development">Training and Skill Development</a>
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>collaborate-with-us">Collaborate With Us</a>
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>career.php">Careers &amp; Opportunities</a>
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>alumni-connect">Alumni Connect</a>
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>knowledge-repository">Knowledge Repository</a>
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>testimonials.php">Testimonials</a>
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>faqs.php">FAQs</a>
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>contact-us.php">Contact Us</a>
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
            <li><a href="login.php">Login / Signup</a></li>
            <li><a href="!#" style="padding-right: 0;">Virtual Tour</a></li>
          </ul>

          <a class="navbar-brand" href="<?= SITE_ROOT?>"><img src="<?= SITE_ROOT?>assets/images/logo.svg" alt="IMMAST" id="main-logo" class="main-header-logo" style="display: none;"></a>
          <!--<button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" onclick="openNav()"></span>
          </button>-->
          
          <span style="font-size:30px;cursor:pointer; color:#fff;" onClick="openNav()">&#9776;</span>
          
          

          <div class="navbar-collapse collapse animated bounceInRight" id="navbarsExample01" style="">
            <ul class="navbar-nav me-auto mb-2">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="<?= SITE_ROOT?>">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>about-us.php">About Us</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="#">Training and Skill Development</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="#">Collaborate with us</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="<?= SITE_ROOT?>career.php">Careers &amp; Opportunities</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="#">Alumni Connect</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" aria-current="page" href="#">Knowledge Repository</a>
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