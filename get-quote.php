<section class="get-quote">
    <div class="container">
        <div class="get-quote-bg">
            <div class="row justify-content-center align-items-center">
                <div class="col-xl-6 col-lg-6 col-md-6">
                    <div class="left-col">
                        <h3>Contact Us Today</h3>
                        <p>Have a story or an idea that won’t leave you alone? Let’s turn it into something real.</p>
                        <div class="info-innner">
                            <img src="assets/images/phone-icon.png" alt="">
                            <span><a href="tel:+14484506044">+1 (448) 450-6044</a></span>
                        </div>
                        <div class="info-innner">
                            <img src="assets/images/email-icon.png" alt="">
                            <span><a href="mailto:info@probookhouse.com">info@probookhouse.com</a></span>
                        </div>
                        <!--<div class="info-innner">-->
                        <!--    <img src="assets/images/map-icon.png" alt="">-->
                        <!--    <span>7901 4th St N # 21187 St. Petersburg, FL 33702</span>-->
                        <!--</div>-->
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-6">
                    <div class="right-col">
                        <form method="POST" action="signup" class="needs-validation" novalidate>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Your Name*</label>
                                        <input type="text" class="form-control" name="name" pattern="[A-Za-z ]+"
                                            placeholder="Enter your name" required="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Your Email*</label>
                                        <input type="email" class="form-control" name="email"
                                            pattern="[^\s@]+@[a-zA-Z]+[^0-9@]+\.[cC][oO][mM]$"
                                            placeholder="Enter email here" required="">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Contact No*</label>
                                        <input type="number" class="form-control" name="phone"
                                            onkeypress="if(this.value.length==12) return false;"
                                            placeholder="Enter Contact No" required="">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Message</label>
                                        <textarea class="form-control"
                                            onkeypress="if(this.value.length==250) return false;" name="message"
                                            rows="3" cols="50" placeholder="Enter Your Message"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12 text-end">
                                    <button type="submit" class="btn btn-theme mt-4">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>