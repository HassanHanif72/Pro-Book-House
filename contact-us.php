<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact Us</title>
    <?php include 'links.php'?>
    <style>
    .top-banner .center-col>a {
        display: none;
    }
    </style>
</head>

<body>
    <!-- header -->
    <?php include 'header.php'?>
    <!-- End header -->

    <!-- section banner -->
    <section class="top-banner">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-md-12">
                    <div class="left-col">
                        <h1>Affordable eBook Services</h1>
                        <p>If you need any assistance regarding writing, editing, publishing, and marketing, XYZ is the
                            best choice for you among the top publishing companies. We are known for delivering
                            exceptional quality when it comes to helping authors, no matter where they are in their
                            author journey.</p>
                        <div class="d-lg-none d-block mt-4">
                            <?php include 'btn-sec.php'?>
                        </div>
                        <div class="d-lg-none d-flex justify-content-center align-items-center gap-4 mt-3">
                            <?php include 'brand-review.php'?>
                        </div>
                        <div class="rating-sec">
                            <img src="assets/images/rating-img.png" alt="">
                            <div>
                                <p class="text-white">Trusted by 200K+ Readers worldwide</p>
                                <p><span>Excellent</span> <i class="fa fa-star"></i> <i class="fa fa-star"></i> <i
                                        class="fa fa-star"></i> <i class="fa fa-star"> </i> <i class="fa fa-star"> </i>
                                    <span>4.8/5</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-12">
                    <div class="center-col">
                        <img src="assets/images/contact-img.png" class="img-fluid" alt="">
                        <a href="#top-form"><img src="assets/images/arrow-down.png" alt="" class="animate-up"></a>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-4 col-md-4">
                    <div class="right-col">
                        <h2>Best Services in USA</h2>
                        <div class="d-lg-block d-none">
                            <?php include 'btn-sec.php'?>
                        </div>
                        <div class="d-lg-flex d-none align-items-center gap-4 mt-3">
                            <?php include 'brand-review.php'?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End section -->

    <!-- Get Quote Model -->
    <?php  include 'get-quote.php'?>
    <!-- end -->

    <!-- footer -->
    <?php include 'footer.php'?>
    <!-- end -->


</body>

</html>