<?php

use function Livewire\Volt\{state, layout};

layout('components.layouts.site')
?>

   <div class="page-content">
            <!-- INNER PAGE BANNER -->
            <div class="wt-bnr-inr overlay-wraper bg-parallax bg-top-center"  data-stellar-background-ratio="0.5"  style="background-image:url({{ asset('assets/images/banner/2.jpg') }});">
            	<div class="overlay-main bg-black opacity-07"></div>
                <div class="container">
                    <div class="wt-bnr-inr-entry">
                    	<div class="banner-title-outer">
                        	<div class="banner-title-name">
                        		<h2 class="text-white">Our Projects</h2>
                            </div>
                        </div>
                        <!-- BREADCRUMB ROW -->                            
                        
                            <div>
                                <ul class="wt-breadcrumb breadcrumb-style-2">
                                    <li><a href="{{ route('home') }}">Home</a></li>
                                    <li>Our Projects</li>
                                </ul>
                            </div>
                        
                        <!-- BREADCRUMB ROW END -->                        
                    </div>
                </div>
            </div>
            <!-- INNER PAGE BANNER END -->
            
			<!-- SECTION CONTENT START -->
            <div class="section-full p-t80 p-b50 bg-gray">
            	<div class="container">
                    <!-- PAGINATION START -->
                    <div class="filter-wrap p-b30">
                        <ul class="masonry-filter link-style  text-uppercase">
                                <li class="active"><a data-filter="*" href="#">All</a></li>
                                <li><a data-filter=".cat-1" href="#">House</a></li>
                                <li><a data-filter=".cat-2" href="#">Building</a></li>
                                <li><a data-filter=".cat-3" href="#">Office</a></li>
                                <li><a data-filter=".cat-4" href="#">Garden</a></li>
                                <li><a data-filter=".cat-5" href="#">Interior</a></li>
                        </ul>
                    </div>
                    <!-- PAGINATION END -->
                    
                    <!-- GALLERY CONTENT START -->
                     <div class="portfolio-wrap mfp-gallery work-grid row clearfix">
                        <!-- COLUMNS 1 -->
                        <div class="masonry-item cat-1 col-lg-4 col-md-6 col-sm-12 m-b30">
                        
							<div class="project-img-effect-1">
                                <img src="{{asset('assets/images/gallery/pic1.jpg')}}" alt="" />
                                <div class="wt-info">
                                    <h4 class="wt-tilte text-white  m-b10 m-t0">House</h4>
                                    <p>Which is worse, that everyone has his price, or that the price is always so low.</p>
                                </div>
                                <i></i>
                                <a href="#"></a>
                            </div>                              
                            
                                                                                             
                        </div>
                        <!-- COLUMNS 2 -->
                        <div class="masonry-item cat-2 col-lg-4 col-md-6 col-sm-12 m-b30">
							<div class="project-img-effect-1">
                                <img src="{{asset('assets/images/gallery/pic2.jpg')}}" alt="" />
                                <div class="wt-info">
                                    <h4 class="wt-tilte text-white  m-b10 m-t0">Building</h4>
                                    <p>Which is worse, that everyone has his price, or that the price is always so low.</p>
                                </div>
                                <i></i>
                                <a href="javascript:;"></a>
                            </div>     
                        </div>
                        <!-- COLUMNS 3 -->
                        <div class="masonry-item cat-3 col-lg-4 col-md-6 col-sm-12 m-b30">
							<div class="project-img-effect-1">
                                <img src="{{asset('assets/images/gallery/pic3.jpg')}}" alt="" />
                                <div class="wt-info">
                                    <h4 class="wt-tilte text-white  m-b10 m-t0">Office</h4>
                                    <p>Which is worse, that everyone has his price, or that the price is always so low.</p>
                                </div>
                                <i></i>
                                <a href="#"></a>
                            </div>       
                        </div>
                        <!-- COLUMNS 4 -->
                        <div class="masonry-item cat-4 col-lg-4 col-md-6 col-sm-12 m-b30">
							<div class="project-img-effect-1">
                                <img src="{{asset('assets/images/gallery/pic4.jpg')}}" alt="" />
                                <div class="wt-info">
                                    <h4 class="wt-tilte text-white  m-b10 m-t0">Garden</h4>
                                    <p>Which is worse, that everyone has his price, or that the price is always so low.</p>
                                </div>
                                <i></i>
                                <a href="javascript:;"></a>
                            </div>     
                        </div>
                        <!-- COLUMNS 5 -->
                        <div class="masonry-item cat-5 col-lg-4 col-md-6 col-sm-12 m-b30">
							<div class="project-img-effect-1">
                                <img src="{{asset('assets/images/gallery/pic5.jpg')}}" alt="" />
                                <div class="wt-info">
                                    <h4 class="wt-tilte text-white  m-b10 m-t0">Interior</h4>
                                    <p>Which is worse, that everyone has his price, or that the price is always so low.</p>
                                </div>
                                <i></i>
                                <a href="javascript:;"></a>
                            </div>    
                        </div>
                        <!-- COLUMNS 6 -->
                        <div class="masonry-item cat-4 col-lg-4 col-md-6 col-sm-12 m-b30">
							<div class="project-img-effect-1">
                                <img src="{{asset('assets/images/gallery/pic6.jpg')}}" alt="" />
                                <div class="wt-info">
                                    <h4 class="wt-tilte text-white  m-b10 m-t0">Home</h4>
                                    <p>Which is worse, that everyone has his price, or that the price is always so low.</p>
                                </div>
                                <i></i>
                                <a href="javascript:;"></a>
                            </div>      
                        </div>
                        <!-- COLUMNS 7 -->
                        <div class="masonry-item cat-3 col-lg-4 col-md-6 col-sm-12 m-b30">
							<div class="project-img-effect-1">
                                <img src="{{asset('assets/images/gallery/pic7.jpg')}}" alt="" />
                                <div class="wt-info">
                                    <h4 class="wt-tilte text-white  m-b10 m-t0">Building</h4>
                                    <p>Which is worse, that everyone has his price, or that the price is always so low.</p>
                                </div>
                                <i></i>
                                <a href="javascript:;"></a>
                            </div>    
                        </div>
                        <!-- COLUMNS 5 -->
                        <div class="masonry-item cat-2 col-lg-4 col-md-6 col-sm-12 m-b30">
							<div class="project-img-effect-1">
                                <img src="{{asset('assets/images/gallery/pic8.jpg')}}" alt="" />
                                <div class="wt-info">
                                    <h4 class="wt-tilte text-white  m-b10 m-t0">Bathroom</h4>
                                    <p>Which is worse, that everyone has his price, or that the price is always so low.</p>
                                </div>
                                <i></i>
                                <a href="javascript:;"></a>
                            </div>     
                        </div>
                        <!-- COLUMNS 6 -->
                        <div class="masonry-item cat-1 col-lg-4 col-md-6 col-sm-12 m-b30">
							<div class="project-img-effect-1">
                                <img src="{{asset('assets/images/gallery/pic9.jpg')}}" alt="" />
                                <div class="wt-info">
                                    <h4 class="wt-tilte text-white  m-b10 m-t0">Appartment</h4>
                                    <p>Which is worse, that everyone has his price, or that the price is always so low.</p>
                                </div>
                                <i></i>
                                <a href="javascript:;"></a>
                            </div>   
                        </div>                                   
                     </div>
                    <!-- GALLERY CONTENT END -->                    
            	</div>

            
            </div>
            <!-- SECTION CONTENT END  -->

        </div>
