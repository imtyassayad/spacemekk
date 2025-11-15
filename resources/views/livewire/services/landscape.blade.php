<?php
use function Livewire\Volt\{state, layout, mount};

layout('components.layouts.site');
state(['path']);

mount(function(){
    $path = request()->path();
    $segments = explode('/', trim($path, '/'));   // ['services-interior']
    $lastSegment = end($segments);                // "services-interior"
    $lastWord = explode('-', $lastSegment);       // ['services', 'interior']
    $this->path = ucfirst(end($lastWord));

})



?>

<div class="page-content ">
    <!-- INNER PAGE BANNER -->
    <div class="wt-bnr-inr overlay-wraper bg-parallax bg-top-center"  data-stellar-background-ratio="0.5"  style="background-image:url({{ asset('assets/images/banner/3.jpg') }});">
        <div class="overlay-main bg-black opacity-07"></div>
        <div class="container">
            <div class="wt-bnr-inr-entry">
                <div class="banner-title-outer">
                    <div class="banner-title-name">
                        <h2 class="text-white">{{ $this->path.' Services' }}</h2>
                    </div>
                </div>
                <!-- BREADCRUMB ROW -->                            
                
                    <div>
                        <ul class="wt-breadcrumb breadcrumb-style-2">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li>Servies</li>
                            <li>{{ $this->path }}</li>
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
            <div class="row">
                <div class="col-lg-8 col-md-12 col-sm-12">
                    <!-- BLOG START -->
                    <div class="blog-post date-style-1 blog-detail text-black">
                            <div class="wt-post-media wt-img-effect zoom-slow">
                                <a href="javascript:void(0);"><img src="{{asset('assets/images/blog/default/thum2.jpg')}}" alt=""></a>
                            </div>
                            <div class="wt-post-info p-a30 bg-white">
                                <div class="wt-post-meta ">
                                    
                                </div>                                        
                                <div class="wt-post-title ">
                                    <h3 class="post-title"><a href="javascript:void(0);" class=" m-t0">Architecture is not based on concrete and steel.</a></h3>
                                </div>
                                <div class="wt-post-text">
                                    <p>A wonderful serenity has taken possession of my entire soul, like these sweet mornings of spring which I enjoy with my whole heart. I am alone, and feel the charm of existence in this spot, which was created for the bliss of souls like mine. I am so happy, my dear friend, so absorbed in the exquisite sense of me. Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p> 
                                </div>                                    
                            </div>
                        </div> 
                    
                    <!-- BLOG END -->
                </div>
                
                    <!-- SIDE BAR START -->
                    <div class="col-lg-4 col-md-12 col-sm-12 rightSidebar">
                    
                        <aside  class="side-bar">
                            
                            <!-- SEARCH -->
                            <div class="widget p-a30 bg-white">
                                <h4 class="widget-title">Make An Appointment</h4>
                                <div class="search-bx">
                                    <form >
                                        <div class=" d-flex flex-column align-items-center flex-gap-2 mb-2" >
                                            <input name="news-letter" type="text" class="form-control mb-2" placeholder="Enter your name"/>
                                            <input name="news-letter" type="text" class="form-control mb-2" placeholder="Enter your email"/>
                                            <input name="news-letter" type="text" class="form-control mb-2" placeholder="Enter your contact"/>
                                            <textarea class="form-control"  cols="30" rows="10"  placeholder="Enter your message"></textarea> 
                                        </div>
                                        <button class="btn btn-secondary " type="submit">Submit</button>
                                    </form>
                                </div>
                            </div>
                                    
                            <!-- OUR GALLERY  -->
                            <div class="widget widget_gallery mfp-gallery p-a30 bg-white">
                                <h4 class="widget-title">Our Gallery</h4>
                                <div class="row no-gutters justify-content-center">
                                    <div class="col-6 col-sm-4 ">
                                        <div class="wt-post-thum m-1">
                                            <a href="images/gallery/pic1.jpg')}}" class="mfp-link" ><img src="{{asset('assets/images/gallery/thumb/pic1.jpg')}}" alt=""></a>
                                        </div>
                                    </div>
                                    
                                    <div class="col-6 col-sm-4 ">
                                        <div class="wt-post-thum m-1">
                                            <a href="images/gallery/pic2.jpg')}}" class="mfp-link"><img src="{{asset('assets/images/gallery/thumb/pic2.jpg')}}" alt=""></a>
                                        </div>
                                    </div>
                                    
                                    <div class="col-6 col-sm-4 ">
                                        <div class="wt-post-thum  m-1">
                                            <a href="images/gallery/pic3.jpg')}}" class="mfp-link"><img src="{{asset('assets/images/gallery/thumb/pic3.jpg')}}" alt=""></a>
                                        </div>
                                    </div>
                                    
                                    <div class="col-6 col-sm-4 ">
                                        <div class="wt-post-thum m-1">
                                            <a href="images/gallery/pic4.jpg')}}" class="mfp-link"><img src="{{asset('assets/images/gallery/thumb/pic4.jpg')}}" alt=""></a>
                                        </div>
                                    </div>
                                    
                                    <div class="col-6 col-sm-4 ">
                                        <div class="wt-post-thum m-1">
                                            <a href="images/gallery/pic5.jpg')}}" class="mfp-link"><img src="{{asset('assets/images/gallery/thumb/pic5.jpg')}}" alt=""></a>
                                        </div>
                                    </div>
                                    
                                    <div class="col-6 col-sm-4 ">
                                        <div class="wt-post-thum m-1">
                                            <a href="images/gallery/pic6.jpg')}}" class="mfp-link"><img src="{{asset('assets/images/gallery/thumb/pic6.jpg')}}" alt=""></a>
                                        </div>
                                    </div>
                                    
                                    <div class="col-6 col-sm-4 ">
                                        <div class="wt-post-thum m-1">
                                            <a href="images/gallery/pic7.jpg')}}" class="mfp-link" ><img src="{{asset('assets/images/gallery/thumb/pic7.jpg')}}" alt=""></a>
                                        </div>
                                    </div>
                                    
                                    <div class="col-6 col-sm-4 ">
                                        <div class="wt-post-thum m-1">
                                            <a href="images/gallery/pic8.jpg')}}" class="mfp-link"><img src="{{asset('assets/images/gallery/thumb/pic8.jpg')}}" alt=""></a>
                                        </div>
                                    </div>
                                    
                                    <div class="col-6 col-sm-4 ">
                                        <div class="wt-post-thum  m-1">
                                            <a href="images/gallery/pic7.jpg')}}" class="mfp-link"><img src="{{asset('assets/images/gallery/thumb/pic9.jpg')}}" alt=""></a>
                                        </div>
                                    </div>

                                    
                                </div>
                            </div>  
                        </aside>

                    </div>
                    <!-- SIDE BAR END -->                       
            </div>
                                

                
        </div>
    </div>
    <!-- SECTION CONTENT END -->

</div>
