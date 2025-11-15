<?php

use function Livewire\Volt\{state, layout,mount};
use App\Models\Company;

layout('components.layouts.site');
state(['company']);

mount(function(){
    $this->company = Company::find(1);

    // dd($this->company->contact);
})

 ?>

    <div class="page-content">
        
            <!-- INNER PAGE BANNER -->
            <div class="wt-bnr-inr overlay-wraper bg-parallax bg-top-center"  data-stellar-background-ratio="0.5"  style="background-image:url({{ asset('assets/images/banner/4.jpg') }});">
            	<div class="overlay-main bg-black opacity-07"></div>
                <div class="container">
                    <div class="wt-bnr-inr-entry">
                    	<div class="banner-title-outer">
                        	<div class="banner-title-name">
                        		<h2 class="text-white">Contact Us</h2>
                            </div>
                        </div>
                        <!-- BREADCRUMB ROW -->                            
                        
                            <div>
                                <ul class="wt-breadcrumb breadcrumb-style-2">
                                    <li><a href="{{ route('home') }}">Home</a></li>
                                    <li>Contact Us</li>
                                </ul>
                            </div>
                        
                        <!-- BREADCRUMB ROW END -->                        
                    </div>
                </div>
            </div>
            <!-- INNER PAGE BANNER END -->
             
            <!-- SECTION CONTENTG START -->
            <div class="section-full p-t80">
                <!-- LOCATION BLOCK-->
                <div class="container">
                
                    <!-- GOOGLE MAP & CONTACT FORM -->
                    <div class="section-content">

                        <div class="contact-form p-a30 bg-gray"> 
                            <form class="cons-contact-form" >
                                <div class="contact-one">
                                
                                    <!-- TITLE START -->
                                    <div class="section-head text-left">
                                        <h3 class="m-b5">Get In Touch</h3>
                                    </div>
                                    <!-- TITLE END -->  
                                    <div class="row"> 
                                        <div class="col-md-6">                               
                                            <div class="form-group">
                                                <input name="username" type="text" required class="form-control" placeholder="Name">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <input name="email" type="text" class="form-control" required placeholder="Email">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <textarea name="message" rows="4" class="form-control " required placeholder="Message"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="text-right">
                                                <button  name="submit" type="submit" value="Submit" class="site-button radius-no text-uppercase font-weight-600" type="button">Submit</button>
                                            </div>
                                        </div>
                                    </div>
    
                                </div>
                            </form>
                        </div>
                        
                        <div class="contact-info text-center m-t80 m-b50">
 
                            <div class="row justify-content-center">
                                <div class="col-lg-4 col-md-4">                              
                                    <div class="wt-icon-box-wraper center m-b30">
                                    	<div class="icon-md m-b20"><i class="sl-icon-phone"></i></div>
                                        <div class="icon-content">
                                            <h5 class="m-t0 font-weight-500">Phone number</h5>
                                            <p>{{ $this->company->contact }}</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4"> 
                                    <div class="wt-icon-box-wraper center m-b30">
                                        <div class="icon-md m-b20"><i class="sl-icon-envolope"></i></div>
                                        <div class="icon-content">
                                            <h5 class="m-t0 font-weight-500">Email address</h5>
                                            <p>{{ $this->company->email }}</p>
                                            
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-4"> 
                                    <div class="wt-icon-box-wraper center m-b30">
                                        <div class="icon-md m-b20"><i class="sl-icon-map"></i></div>
                                        <div class="icon-content">
                                            <h5 class="m-t0 font-weight-500">Address info</h5>
                                            <p>{{ $this->company->address }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>                          
                        
                    </div>
               
                </div>
                
                 
           </div>
                <div class="gmap-outline">
                    {{-- <div id="gmap_canvas2" data-lat="18.524482"  data-lng="73.877723" class="google-map">  --}}
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <iframe src="{{ $this->company->map }}" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div> 
                </div>             
            <!-- SECTION CONTENT END -->
            
        </div>
