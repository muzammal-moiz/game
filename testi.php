<?php
require_once ("header.php");
?>

<!-- breadcrumbs area start -->
<div class="breadcrumbs_aree breadcrumbs_bg mb-140" data-bgimg="assets/img/bg/breadcrumbs-bg.webp">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumbs_text text-center">
                    <h1>Testimonails</h1>
                    <ul class="d-flex justify-content-center">
                        <li><a href="index.php">Home </a></li>
                        <li> <span>//</span></li>
                        <li>Testimonails</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumbs area end -->
<!-- testimonial section start -->
<section class="testimonial_section wow fadeInUp" data-bgimg="assets/img/others/testimonial-bg-fullwidth.webp" data-wow-delay="0.1s" data-wow-duration="1.1s">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section_title mb-60">
                    <h2>What people’s say <br>
                        ABOUT <span>game studio.</span></h2>
                    </div>
                    <div class="testimonial_inner slick__activation slick_navigation" data-slick='{
                        "slidesToShow": 1,
                        "slidesToScroll": 1,
                        "arrows": true,
                        "dots": false,
                        "autoplay": false,
                        "speed": 300,
                        "infinite": true ,  
                        "responsive":[  
                        {"breakpoint":576, "settings": { "slidesToShow": 1 } }  
                        ]                                                     
                    }' data-bgimg="assets/img/bg/testimonial-bg.webp">
                    <div class="testimonial_list d-flex align-items-center">
                        <div class="testimonial_thumb">
                            <img width="270" height="319" src="assets/img/others/testimonial-thumb.webp" alt="">
                        </div>
                        <div class="testimonial_content">
                            <div class="testimonial_desc">
                                <p>It is a long established fact that a reader will be distracted the
                                    readable content of page when looking at it layout the point using
                                    lorem Ipsum is that it has a more-or-less normal distribution lette
                                    as opposed to using making it look like readable english,
                                many desktop publishing packages and web page now editors.</p>
                            </div>
                            <div class="testimonial_author">
                                <h3>Randolph Frazier</h3>
                                <span>Top Rated Gamer</span>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial_list d-flex align-items-center">
                        <div class="testimonial_thumb">
                            <img width="270" height="319" src="assets/img/others/testimonial-thumb.webp" alt="">
                        </div>
                        <div class="testimonial_content">
                            <div class="testimonial_desc">
                                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Natus quos consectetur amet blanditiis, facilis esse illo unde saepe facere dolore porro asperiores ducimus, inventore voluptate doloribus odio fugit magnam voluptatum perferendis? Sit quisquam labore adipisci doloremque! Aperiam voluptate modi quasi are nobis.</p>
                            </div>
                            <div class="testimonial_author">
                                <h3>Roar Spring</h3>
                                <span>Top Rated Gamer</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- testimonial section end -->
<?php
require_once ("footer.php");
?>