<?php

use function Livewire\Volt\{state, layout, mount};
use App\Models\Hero_slide;

layout('components.layouts.app');

state(['sliders', 'slider']);

mount(function(){
    $this->sliders = Hero_slide::all();
   

})

?>

<div class="page-content">
    <div class="container-fluid"> 
        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Homepage</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active">Slider</li>
                        </ol>
                    </div>

                </div>
            </div>
        </div>
        <!-- end page title --> 

        <div class="row">
            <div class="col-12">
                <div class="justify-content-between d-flex align-items-center mt-3 mb-4">
                    <h5 class="mb-0 text-decoration-underline">Managea All Sliders</h5>
                    <button class="btn btn-primary">Add New</button>
                </div>
                <div class="row">
                    <div class="col-xxl-4 col-lg-6">
                        <div class="card card-overlay">
                            <img class="card-img img-fluid" src="{{asset('backend/assets/images/small/img-12.jpg')}}"
                                alt="Card image">
                            <div class="card-img-overlay p-0 d-flex flex-column">
                                <div class="card-header bg-transparent">
                                    <h4 class="card-title text-white mb-0">Design your apps in your own way
                                    </h4>
                                </div>
                                <div class="card-body">
                                    <p class="card-text text-white mb-2">Each design is a new, unique piece
                                        of art birthed into this world, and while you have the opportunity
                                        to be creative and make your unpleasant for the reader. </p>
                                    <p class="card-text">
                                        <small class="text-white">Last updated 3 mins ago</small>
                                    </p>
                                </div>
                                <div class="card-footer bg-transparent text-center">
                                    <a href="javascript:void(0);" class="link-light text-lg" > 
                                        <i class=" ri-delete-bin-5-fill align-middle ms-1 lh-1"></i>
                                    </a>
                                    <a href="javascript:void(0);" class="link-light"> 
                                        <i class=" ri-edit-box-fill align-middle ms-1 lh-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div><!-- end col -->  
                </div><!-- end row -->
               
            </div><!-- end col -->
        </div><!-- end row -->  
    </div>
    <!-- container-fluid -->
</div>
