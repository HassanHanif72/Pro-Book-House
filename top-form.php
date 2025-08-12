<?php
$servicePages = ['ebook-editing', 'ebook-marketing', 'ebook-publishing', 'ebook-writing', 'ebook-cover', 'children-book'];
$genrePages = ['autobiography', 'business', 'fiction', 'mystery-book', 'non-fiction', 'novel-writing', 'self-help'];

$otherPage = ['index', 'about-us', 'contact-us', 'terms', 'privacy-policy'];

$isServicePage = in_array($page, $servicePages);
$isGenrePage = in_array($page, $genrePages);
$isOtherPage = in_array($page, $otherPage);

?>

<section class="top-form" id="top-form">
    <img src="assets/images/top-left-img.png" alt="">
    <img src="assets/images/top-right-img.png" alt="">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-8 col-lg-8 col-md-8">
                <div class="section-title">
                    <?php if ($isServicePage || $isGenrePage): ?>
                    <h2>Employ the Best Publishing Company</h2>
                    <p>Fill out the form below. Tell us what you need. Our expert team will contact you and guide you
                        every step of the way, and help you shape something remarkable.</p>
                    <?php endif; ?>
                        <?php if ($isOtherPage): ?>
                        <h2>Employ the Best Publishing Company</h2>
                        <p>Fill out the form below. Tell us what you need. Our expert team will contact you and guide you
                        every step of the way, and help you shape something remarkable.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-10 col-md-10">
                <form method="POST" action="signup" class="needs-validation" novalidate>
                    <input type="hidden" name="page_type" value="<?= $isServicePage ? 'service' : ($isGenrePage ? 'genre' : 'home') ?>">
                    <div class="row">
                        <?php if ($isServicePage || $isGenrePage): ?>
                        <div class="col-xl-4 col-lg-4 col-md-4 mb-3">
                            <label for="name">Name*</label>
                            <input type="text" class="form-control" id="name" name="name" pattern="[A-Za-z ]+"
                                placeholder="Enter Name" required>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 mb-3">
                            <label for="email">Email*</label>
                            <input type="email" class="form-control" id="email" name="email"
                                pattern="[^\s@]+@[a-zA-Z]+[^0-9@]+\.[cC][oO][mM]$" placeholder="Enter Email" required>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-4 mb-3">
                            <label for="phone">Contact No.*</label>
                            <input type="number" class="form-control" id="phone" name="phone"
                                onkeypress="if(this.value.length==12) return false;" placeholder="Enter Contact No."
                                required>
                        </div>
                        <?php endif; ?>
                        <?php if ($isOtherPage): ?>
                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                            <label for="name">Name*</label>
                            <input type="text" class="form-control" id="name" name="name" pattern="[A-Za-z ]+"
                                placeholder="Enter Name" required>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                            <label for="email">Email*</label>
                            <input type="email" class="form-control" id="email" name="email"
                                pattern="[^\s@]+@[a-zA-Z]+[^0-9@]+\.[cC][oO][mM]$" placeholder="Enter Email" required>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                            <label for="phone">Contact No.*</label>
                            <input type="number" class="form-control" id="phone" name="phone"
                                onkeypress="if(this.value.length==12) return false;" placeholder="Enter Contact No."
                                required>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                            <label for="service">Services</label>
                            <select class="form-control" id="service" name="service">
                                <option selected="" disabled="" value="">Select a Service</option>
                                <option value="eBook Writing">eBook Writing</option>
                                <option value="eBook Editing">eBook Editing</option>
                                <option value="eBook Marketing">eBook Marketing</option>
                                <option value="eBook Publishing">eBook Publishing</option>
                                <option value="eBook Cover">eBook Cover</option>
                                <option value="Children Book">Children Book</option>
                            </select>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                            <label for="service">Genre</label>
                            <select class="form-control" id="service" name="genre">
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
                        <div class="col-xl-6 col-lg-6 col-md-6 mb-3">
                            <label for="message">Requirements*</label>
                            <textarea class="form-control" id="message" name="message"
                                onkeypress="if(this.value.length==250) return false;"
                                placeholder="Share Your Requirements" required></textarea>
                        </div>
                        <?php endif; ?>
                        <div class="col-xl-12 col-lg-12 col-md-12">
                            <div class="text-center">
                                <button type="submit" class="btn btn-theme">Submit</button>
                            </div> 
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>