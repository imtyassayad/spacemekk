<?php

use function Livewire\Volt\{state, layout};
layout('components.layouts.site');

?>


<div class="page-content">


                            
    <!-- INNER PAGE BANNER -->
    <div class="wt-bnr-inr overlay-wraper bg-parallax bg-top-center"  data-stellar-background-ratio="0.5"  style="background-image:url({{ asset('assets/images/banner/1.jpg') }});">
        <div class="overlay-main bg-black opacity-07"></div>
        <div class="container">
            <div class="wt-bnr-inr-entry">
                <div class="banner-title-outer">
                    <div class="banner-title-name">
                        <h2 class="text-white">Testimonals</h2>
                    </div>
                </div>
                <!-- BREADCRUMB ROW -->                            
                
                    <div>
                        <ul class="wt-breadcrumb breadcrumb-style-2">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Testimonals</li>
                        </ul>
                    </div>
                
                <!-- BREADCRUMB ROW END -->                        
            </div>
        </div>
    </div>
    <!-- INNER PAGE BANNER END -->  
    
 

    <!-- TESTIMONIAL START -->
    <div class="section-full p-tb80 testimonial-slider-outer bg-white bg-cover bg-left-center" style="background-image:url({{asset('assets/images/background/bg-1.jpg')}})">
        <div class="container">
        
            <div class="section-head clearfix">
                <div class="wt-tilte-main bdr-r-3 bdr-primary bdr-solid">
                    <small class="wt-small-title">Best Clients</small>
                    <h2 class="m-b5">Our Client says</h2>
                </div>
                <div class="title-right-detail">
                    <p>We are uncompetitor in architectural solutions Friendly neighbour there that power. Keep away Architecture who try to Ambitions people do that really great.</p>
                </div>
            </div>                     
            
            <div class="testimonial-slider">
                <div id="sync1" class="owl-carousel owl-theme">
                    <div class="item">
                        <div class="testimonial-slider-content clearfix">
                            <div class="testimonial-1 clearfix">
                                <div class="testimonial-text">

                                    <div class="testimonial-paragraph">
                                        <div class="quote-left"></div>
                                        <p>“Today we can tell you, thanks to your passion, hard work creativity, and expertise, you delivered us the most beautiful house great looks. today we can tell you, design is concerened with how things work, how they are controled, and the nature of the interaction between people and technology. </p>
                                    </div>
                                    <div class="testimonial-detail ">
                                        <h4 class="testimonial-name m-b5">Poul Anderson</h4>
                                    </div>
                                    <div class="testimonial-detail ">
                                        <span class="testimonial-position">Architect</span>
                                    </div>
                                </div>
                                <div class="testimonial-pic-block"> 
                                    <div class="testimonial-pic">
                                        <img src="{{asset('assets/images/testimonials/pic1.jpg')}}" alt="">
                                    </div>
                                </div>
                            </div>                                    
                        </div>
                    </div>
                    
                    <div class="item">
                        <div class="testimonial-slider-content clearfix">
                            <div class="testimonial-1 clearfix">
                                <div class="testimonial-text">

                                    <div class="testimonial-paragraph">
                                        <div class="quote-left"></div>
                                        <p>“Today we can tell you, thanks to your passion, hard work creativity, and expertise, you delivered us the most beautiful house great looks. today we can tell you, design is concerened with how things work, how they are controled, and the nature of the interaction between people and technology. </p>
                                    </div>
                                    <div class="testimonial-detail ">
                                        <h4 class="testimonial-name m-b5">Poul Anderson</h4>
                                    </div>
                                    <div class="testimonial-detail ">
                                        <span class="testimonial-position">Architect</span>
                                    </div>
                                </div>
                                <div class="testimonial-pic-block"> 
                                    <div class="testimonial-pic">
                                        <img src="{{asset('assets/images/testimonials/pic2.jpg')}}" alt="">
                                    </div>
                                </div>
                            </div>                                    
                        </div>
                    </div>
                    
                    <div class="item">
                        <div class="testimonial-slider-content clearfix">
                            <div class="testimonial-1 clearfix">
                                <div class="testimonial-text">

                                    <div class="testimonial-paragraph">
                                        <div class="quote-left"></div>
                                        <p>“Today we can tell you, thanks to your passion, hard work creativity, and expertise, you delivered us the most beautiful house great looks. today we can tell you, design is concerened with how things work, how they are controled, and the nature of the interaction between people and technology. </p>
                                    </div>
                                    <div class="testimonial-detail ">
                                        <h4 class="testimonial-name m-b5">Poul Anderson</h4>
                                    </div>
                                    <div class="testimonial-detail ">
                                        <span class="testimonial-position">Architect</span>
                                    </div>
                                </div>
                                <div class="testimonial-pic-block"> 
                                    <div class="testimonial-pic">
                                        <img src="{{asset('assets/images/testimonials/pic3.jpg')}}" alt="">
                                    </div>
                                </div>
                            </div>                                    
                        </div>
                    </div>
                    
                    <div class="item">
                        <div class="testimonial-slider-content clearfix">
                            <div class="testimonial-1 clearfix">
                                <div class="testimonial-text">

                                    <div class="testimonial-paragraph">
                                        <div class="quote-left"></div>
                                        <p>“Today we can tell you, thanks to your passion, hard work creativity, and expertise, you delivered us the most beautiful house great looks. today we can tell you, design is concerened with how things work, how they are controled, and the nature of the interaction between people and technology. </p>
                                    </div>
                                    <div class="testimonial-detail ">
                                        <h4 class="testimonial-name m-b5">Poul Anderson</h4>
                                    </div>
                                    <div class="testimonial-detail ">
                                        <span class="testimonial-position">Architect</span>
                                    </div>
                                </div>
                                <div class="testimonial-pic-block"> 
                                    <div class="testimonial-pic">
                                        <img src="{{asset('assets/images/testimonials/pic4.jpg')}}" alt="">
                                    </div>
                                </div>
                            </div>                                    
                        </div>
                    </div>
                    
                    <div class="item">
                        <div class="testimonial-slider-content clearfix">
                            <div class="testimonial-1 clearfix">
                                <div class="testimonial-text">

                                    <div class="testimonial-paragraph">
                                        <div class="quote-left"></div>
                                        <p>“Today we can tell you, thanks to your passion, hard work creativity, and expertise, you delivered us the most beautiful house great looks. today we can tell you, design is concerened with how things work, how they are controled, and the nature of the interaction between people and technology. </p>
                                    </div>
                                    <div class="testimonial-detail ">
                                        <h4 class="testimonial-name m-b5">Poul Anderson</h4>
                                    </div>
                                    <div class="testimonial-detail ">
                                        <span class="testimonial-position">Architect</span>
                                    </div>
                                </div>
                                <div class="testimonial-pic-block"> 
                                    <div class="testimonial-pic">
                                        <img src="{{asset('assets/images/testimonials/pic5.jpg')}}" alt="">
                                    </div>
                                </div>
                            </div>                                    
                        </div>
                    </div>                            
                    
                </div>
                
                <div id="sync2" class="owl-carousel owl-theme testimonial-1-thumb">
                    <div class="item">
                        <div class="wt-media">
                            <img src="{{asset('assets/images/testimonials/small/1.jpg')}}" alt="">
                        </div>
                    </div>
                    <div class="item">
                        <div class="wt-media">
                            <img src="{{asset('assets/images/testimonials/small/2.jpg')}}" alt="">
                        </div>
                    </div>
                    <div class="item">
                        <div class="wt-media">
                            <img src="{{asset('assets/images/testimonials/small/3.jpg')}}" alt="">
                        </div>
                    </div>
                    <div class="item">
                        <div class="wt-media">
                            <img src="{{asset('assets/images/testimonials/small/4.jpg')}}" alt="">
                        </div>
                    </div>
                    <div class="item">
                        <div class="wt-media">
                            <img src="{{asset('assets/images/testimonials/small/5.jpg')}}" alt="">
                        </div>
                    </div>                            
                </div>
            </div>  
                
                        
        </div>
    </div>   
    <!-- TESTIMONIAL END -->                                      

    
                
        <!-- OUR PARTNER START -->
    <div class="section-full p-t80 p-b50 bg-white">
        <div class="container">
            
            <div class="section-content client-logo ">
                <div class="row justify-content-center">
                    <div class="col-6 col-sm-4 col-md-3">
                        <a href="#" class="wt-img-effect client-logo-media shadow">
                            <img src="{{asset('assets/images/client-logo/w1.png')}}" alt=""> 
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3">
                        <a href="#" class="wt-img-effect client-logo-media shadow">
                            <img src="{{asset('assets/images/client-logo/w2.png')}}" alt=""> 
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3">
                        <a href="#" class="wt-img-effect client-logo-media shadow">
                            <img src="{{asset('assets/images/client-logo/w3.png')}}" alt=""> 
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3">
                        <a href="#" class="wt-img-effect client-logo-media shadow">
                            <img src="{{asset('assets/images/client-logo/w4.png')}}" alt=""> 
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3">
                        <a href="#" class="wt-img-effect client-logo-media shadow">
                            <img src="{{asset('assets/images/client-logo/w5.png')}}" alt=""> 
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3">
                        <a href="#" class="wt-img-effect client-logo-media shadow">
                            <img src="{{asset('assets/images/client-logo/w6.png')}}" alt=""> 
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3">
                        <a href="#" class="wt-img-effect client-logo-media shadow">
                            <img src="{{asset('assets/images/client-logo/w1.png')}}" alt=""> 
                        </a>
                    </div>
                    <div class="col-6 col-sm-4 col-md-3">
                        <a href="#" class="wt-img-effect client-logo-media shadow">
                            <img src="{{asset('assets/images/client-logo/w2.png')}}" alt=""> 
                        </a>
                    </div>
                    
                </div>
            </div>               
                
                        
        </div>
    </div>   
    <!-- OUR PARTNER END -->                     
                                
</div>

