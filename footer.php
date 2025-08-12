<!-- footer -->
<footer class="footer">
    <div class="container">
        <div class="row justify-content-between align-items-center mb-5">
            <div class="col-xl-3 col-lg-3 col-md-3">
                <div class="footer-left">
                    <a href="https://probookhouse.com/"><img src="assets/images/footer-logo.png"></a>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 col-md-6">
                <div class="footer-content">
                    <p>We’re a team, experts in everything related to writing and publishing who believe your words
                        deserve more than a template. Whether it’s your life or your brand, we help shape it into
                        something worth remembering. </p>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-3">
                <div class="social-media">
                    <a href="https://www.facebook.com/profile.php?id=61579131249370" target="_blank">
                        <i class="fa fa-facebook" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.linkedin.com/company/108610783/admin/dashboard/" target="_blank">
                        <i class="fa fa-linkedin" aria-hidden="true"></i>
                    </a>
                    <!-- <a href="#" target="_blank">
                        <i class="fa fa-instagram" aria-hidden="true"></i>
                    </a> -->
                </div>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-xl-3 col-lg-3 col-md-3">
                <div class="footer-links">
                    <h5>Quick Links</h5>
                    <ul>
                        <li><a href="https://probookhouse.com/">Home</a></li>
                        <li><a href="about-us">About Us</a></li>
                        <li><a href="contact-us">Contact Us</a> </li>
                    </ul>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-3">
                <div class="footer-links">
                    <h5>Services</h5>
                    <ul>
                        <li><a href="ebook-writing">eBook Writing</a></li>
                        <li><a href="ebook-editing">eBook Editing</a></li>
                        <li><a href="ebook-marketing">eBook Marketing</a></li>
                        <li><a href="ebook-publishing">eBook Publishing</a></li>
                        <li><a href="ebook-cover">eBook Cover</a></li>
                        <li><a href="children-book">Children Book</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-3">
                <div class="footer-links">
                    <h5>Genre</h5>
                    <ul>
                        <li><a href="autobiography">Autobiography</a> </li>
                        <li><a href="business">Business</a></li>
                        <li><a href="fiction">Fiction</a></li>
                        <li><a href="mystery-book">Mystery Book</a></li>
                        <li><a href="non-fiction">Non-Fiction</a></li>
                        <li><a href="novel-writing">Novel Writing</a></li>
                        <li><a href="self-help">Self Help</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-xl-3 col-lg-3 col-md-3">
                <div class="footer-links">
                    <h5>Contact Us</h5>
                    <ul>
                        <li><img src="assets/images/footer-phone.png"><a href="tel:+14484506044">+1 (448) 450-6044</a></li>
                        <li><img src="assets/images/footer-mail.png"><a href="mailto:info@probookhouse.com">info@probookhouse.com</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <hr>
        <div class="row align-items-center">
            <div class="col-xl-6 col-lg-6 col-md-6">
                <div class="footer-bootom">
                    <p>Copyright © 2024 - 2025 . Pro Book House . All rights reserved.</p>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 col-md-6">
                <div class="other-pages">
                    <a href="terms">Terms & Conditions</a>
                    <a href="privacy-policy">Privacy Policy</a>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- end -->

<!-- Website JS -->
<script src="assets/js/jquery.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.10.2/umd/popper.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script>
<!-- Slick Carousel JS-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<!-- Custom JS -->
<script src="assets/js/main.js"></script>


<!-- Offcanvas Side Bar -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar" aria-labelledby="offcanvasNavbarLabel">
    <div class="offcanvas-header">
        <a href="https://probookhouse.com/"><img src="assets/images/logo.png" alt="logo"></a>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="navbar-nav justify-content-end flex-grow-1 pe-3">
            <li class="nav-item">
                <a class="nav-link <?php if ($page == 'index') { echo 'active'; } ?>" href="https://probookhouse.com/">Home</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php if ($page == 'about-us') { echo 'active'; } ?>" href="about-us">About Us</a>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link <?php if (
                            $page == 'ebook-writing' ||
                            $page == 'ebook-editing' ||
                            $page == 'ebook-marketing' ||
                            $page == 'ebook-publishing' ||
                            $page == 'ebook-cover' ||
                            $page == 'children-book'                            
                            ) 
                            { echo 'active'; } ?>" href="#" data-bs-toggle="dropdown">
                    Services <i class="fa fa-angle-down"></i>
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li class="<?php if ($page == 'ebook-writing') { echo 'active'; } ?>"><a class="dropdown-item"
                            href="ebook-writing">eBook Writing</a></li>
                    <li class="<?php if ($page == 'ebook-editing') { echo 'active'; } ?>"><a class="dropdown-item"
                            href="ebook-editing">eBook Editing</a></li>
                    <li class="<?php if ($page == 'ebook-marketing') { echo 'active'; } ?>"><a class="dropdown-item"
                            href="ebook-marketing">eBook Marketing</a></li>
                    <li class="<?php if ($page == 'ebook-publishing') { echo 'active'; } ?>"><a class="dropdown-item"
                            href="ebook-publishing">eBook Publishing</a></li>
                    <li class="<?php if ($page == 'ebook-cover') { echo 'active'; } ?>"><a class="dropdown-item"
                            href="ebook-cover">eBook Cover</a></li>
                    <li class="<?php if ($page == 'children-book') { echo 'active'; } ?>"><a class="dropdown-item"
                            href="children-book">Children Book</a></li>
                </ul>
            </li>
            <li class="nav-item dropdown">
                <a class="nav-link <?php if (
                            $page == 'autobiography' ||
                            $page == 'business' ||
                            $page == 'fiction' ||
                            $page == 'mystery-book' ||
                            $page == 'non-fiction' ||
                            $page == 'novel-writing' ||
                            $page == 'self-help'                      
                            ) 
                            { echo 'active'; } ?>" href="#" data-bs-toggle="dropdown">
                    Genre <i class="fa fa-angle-down"></i>
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li class="<?php if ($page == 'autobiography') { echo 'active'; } ?>"><a class="dropdown-item"
                            href="autobiography">Autobiography</a> </li>
                    <li class="<?php if ($page == 'business') { echo 'active'; } ?>"><a class="dropdown-item"
                            href="business">Business</a></li>
                    <li class="<?php if ($page == 'fiction') { echo 'active'; } ?>"><a class="dropdown-item"
                            href="fiction">Fiction</a></li>
                    <li class="<?php if ($page == 'mystery-book') { echo 'active'; } ?>"><a class="dropdown-item"
                            href="mystery-book">Mystery Book</a></li>
                    <li class="<?php if ($page == 'non-fiction') { echo 'active'; } ?>"><a class="dropdown-item"
                            href="non-fiction">Non-Fiction</a></li>
                    <li class="<?php if ($page == 'novel-writing') { echo 'active'; } ?>"><a class="dropdown-item"
                            href="novel-writing">Novel Writing</a></li>
                    <li class="<?php if ($page == 'self-help') { echo 'active'; } ?>"><a class="dropdown-item"
                            href="self-help">Self Help</a></li>
                </ul>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php if ($page == 'contact-us') { echo 'active'; } ?>" href="contact-us">
                    Contact us
                </a>
            </li>
        </ul>
        <div class="mt-3">
            <a href="#" class="btn btn-theme" data-bs-target="#exampleModalToggle" data-bs-toggle="modal"
                data-bs-dismiss="modal">Get Started</a>
        </div>
    </div>
</div>
<!-- end -->