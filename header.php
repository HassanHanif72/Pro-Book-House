<?php
$page = basename($_SERVER['PHP_SELF'], '.php');

$servicePages = ['ebook-editing', 'ebook-marketing', 'ebook-publishing', 'ebook-writing', 'ebook-cover', 'children-book'];
$genrePages = ['autobiography', 'business', 'fiction', 'mystery-book', 'non-fiction', 'novel-writing', 'self-help'];

$otherPage = ['index', 'about-us', 'contact-us', 'terms', 'privacy-policy'];

$isServicePage = in_array($page, $servicePages);
$isGenrePage = in_array($page, $genrePages);
$isOtherPage = in_array($page, $otherPage);

?>

<header class="header">
    <nav class="navbar navbar-expand-xl navbar-dark stroke bg-transparent">
        <div class="container">
            <a class="navbar-brand" href="https://probookhouse.com/">
                <img src="assets/images/logo.png" />
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
                aria-controls="offcanvasNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse justify-content-start" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link <?php if ($page == 'index') { echo 'active'; } ?>"
                            href="https://probookhouse.com/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php if ($page == 'about-us') { echo 'active'; } ?>" href="about-us">About
                            Us</a>
                    </li>
                    <li class="nav-item dropdown navdesktop">
                        <a class="nav-link <?php if (
                            $page == 'ebook-writing' ||
                            $page == 'ebook-editing' ||
                            $page == 'ebook-marketing' ||
                            $page == 'ebook-publishing' ||
                            $page == 'ebook-cover' ||
                            $page == 'children-book'                            
                            ) 
                            { echo 'active'; } ?>" href="#">
                            Services <i class="fa fa-angle-down"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-navdesktop" aria-labelledby="navbarDropdown">
                            <li class="<?php if ($page == 'ebook-writing') { echo 'active'; } ?>"><a
                                    class="dropdown-item" href="ebook-writing">eBook Writing</a></li>
                            <li class="<?php if ($page == 'ebook-editing') { echo 'active'; } ?>"><a
                                    class="dropdown-item" href="ebook-editing">eBook Editing</a></li>
                            <li class="<?php if ($page == 'ebook-marketing') { echo 'active'; } ?>"><a
                                    class="dropdown-item" href="ebook-marketing">eBook Marketing</a></li>
                            <li class="<?php if ($page == 'ebook-publishing') { echo 'active'; } ?>"><a
                                    class="dropdown-item" href="ebook-publishing">eBook Publishing</a></li>
                            <li class="<?php if ($page == 'ebook-cover') { echo 'active'; } ?>"><a class="dropdown-item"
                                    href="ebook-cover">eBook Cover</a></li>
                            <li class="<?php if ($page == 'children-book') { echo 'active'; } ?>"><a
                                    class="dropdown-item" href="children-book">Children Book</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown navdesktop">
                        <a class="nav-link <?php if (
                            $page == 'autobiography' ||
                            $page == 'business' ||
                            $page == 'fiction' ||
                            $page == 'mystery-book' ||
                            $page == 'non-fiction' ||
                            $page == 'novel-writing' ||
                            $page == 'self-help'                      
                            ) 
                            { echo 'active'; } ?>" href="#">
                            Genre <i class="fa fa-angle-down"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-navdesktop" aria-labelledby="navbarDropdown">
                            <li class="<?php if ($page == 'autobiography') { echo 'active'; } ?>"><a
                                    class="dropdown-item" href="autobiography">Autobiography</a> </li>
                            <li class="<?php if ($page == 'business') { echo 'active'; } ?>"><a class="dropdown-item"
                                    href="business">Business</a></li>
                            <li class="<?php if ($page == 'fiction') { echo 'active'; } ?>"><a class="dropdown-item"
                                    href="fiction">Fiction</a></li>
                            <li class="<?php if ($page == 'mystery-book') { echo 'active'; } ?>"><a
                                    class="dropdown-item" href="mystery-book">Mystery Book</a></li>
                            <li class="<?php if ($page == 'non-fiction') { echo 'active'; } ?>"><a class="dropdown-item"
                                    href="non-fiction">Non-Fiction</a></li>
                            <li class="<?php if ($page == 'novel-writing') { echo 'active'; } ?>"><a
                                    class="dropdown-item" href="novel-writing">Novel Writing</a></li>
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
            </div>
            <div class="my-2 my-lg-0 d-xl-block d-none">
                <a href="#" data-bs-target="#exampleModalToggle" data-bs-toggle="modal" data-bs-dismiss="modal"
                    class="btn btn-theme">Get a Quote</a>
            </div>
        </div>
    </nav>
</header>

<!-- popup -->
<div class="modal fade" id="exampleModalToggle" aria-hidden="true" aria-labelledby="exampleModalToggleLabel"
    tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-md model-sec">
        <div class="modal-content">
            <div class="modal-body">
                <div class="row align-items-center">
                    <div class="col-xl-12 col-lg-12 col-md-12">
                        <div class="model-discount">
                            <div class="d-block text-center align-items-center">
                                <div class="animate-div"><span>Get a Customised Quote – Save 50% Today!</span></div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <hr>
                            <form method="POST" action="signup" class="needs-validation" novalidate>
                                <input type="hidden" name="page_type" value="<?= $isServicePage ? 'service' : ($isGenrePage ? 'genre' : 'home') ?>">

                                <div class="row">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Name*</label>
                                            <input type="text" class="form-control model-input" placeholder="Enter Name"
                                                pattern="[A-Za-z ]+" name="name" required>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Email*</label>
                                            <input type="email" class="form-control model-input"
                                                placeholder="Enter Email" name="email"
                                                pattern="[^\s@]+@[a-zA-Z]+[^0-9@]+\.[cC][oO][mM]$" required>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Contact No.*</label>
                                            <input type="number" class="form-control model-input"
                                                placeholder="Enter Contact No." name="phone"
                                                onkeypress="if(this.value.length==12) return false;" required>
                                        </div>
                                    </div>
                                    <?php if ($isServicePage): ?>
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Services*</label>
                                            <select class="form-control form-select model-input" id="mySelect"
                                                name="service" required>
                                                <option selected="" disabled="" value="">Select a Service</option>
                                                <option value="eBook Writing">eBook Writing</option>
                                                <option value="eBook Editing">eBook Editing</option>
                                                <option value="eBook Marketing">eBook Marketing</option>
                                                <option value="eBook Publishing">eBook Publishing</option>
                                                <option value="eBook Cover">eBook Cover</option>
                                                <option value="Children Book">Children Book</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Message</label>
                                            <textarea class="form-control model-input"
                                                onkeypress="if(this.value.length==250) return false;" name="message"
                                                rows="3" cols="50" placeholder="Enter Message" required></textarea>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    <?php if ($isGenrePage): ?>
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Genre*</label>
                                            <select class="form-control form-select model-input" id="mySelect"
                                                name="genre" required>
                                                <option selected="" disabled="" value="">Select a Genre</option>
                                                <option value="Autobiography">Autobiography</option>
                                                <option value="Business">Business</option>
                                                <option value="Fiction">Fiction</option>
                                                <option value="Mystery Book">Mystery Book</option>
                                                <option value="Non-Fiction">Non-Fiction</option>
                                                <option value="Novel Writing">Novel Writing</option>
                                                <option value="Self Help">Self Help</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Message</label>
                                            <textarea class="form-control model-input"
                                                onkeypress="if(this.value.length==250) return false;" name="message"
                                                rows="3" cols="50" placeholder="Enter Message" required></textarea>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    <!--home page-->
                                    <?php if ($isOtherPage): ?>
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Services</label>
                                            <select class="form-control form-select model-input" name="service">
                                                <option selected="" disabled="" value="">Select a Service</option>
                                                <option value="eBook Writing">eBook Writing</option>
                                                <option value="eBook Editing">eBook Editing</option>
                                                <option value="eBook Marketing">eBook Marketing</option>
                                                <option value="eBook Publishing">eBook Publishing</option>
                                                <option value="eBook Cover">eBook Cover</option>
                                                <option value="Children Book">Children Book</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Genre</label>
                                            <select class="form-control form-select model-input" name="genre">
                                                <option selected="" disabled="" value="">Select a Genre</option>
                                                <option value="Autobiography">Autobiography</option>
                                                <option value="Business">Business</option>
                                                <option value="Fiction">Fiction</option>
                                                <option value="Mystery Book">Mystery Book</option>
                                                <option value="Non-Fiction">Non-Fiction</option>
                                                <option value="Novel Writing">Novel Writing</option>
                                                <option value="Self Help">Self Help</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div class="mb-3">
                                            <label for="exampleInputEmail1" class="form-label">Requirements*</label>
                                            <textarea class="form-control model-input"
                                                onkeypress="if(this.value.length==250) return false;" name="message"
                                                rows="3" cols="50" placeholder="Provide Your Requirements" required></textarea>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                    <!--end-->
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <button type="submit" class="btn btn btn-theme w-100">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end -->