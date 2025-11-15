<?php

use function Livewire\Volt\{state, layout, mount};
use App\Models\Company;

layout('components.layouts.app');

state(['company','contact', 'email', 'address', 'map']);

mount(function(){
    $this->company = Company::find(1);
    $this->contact=$this->company->contact;
    $this->email=$this->company->email;
    $this->address=$this->company->address;
    $this->map=$this->company->map;

    // dd($this->company->email);
});

$submit = function(){
   
//     dd($this->email);
    Company::where('id',1)->update([
                'email'=> $this->email,
                'contact' =>  $this->contact,
                'address' => $this->address,
                'map' => $this->map
            ]); 
    $this->dispatch('success');
};

?>

  <div class="page-content">
        <div class="container-fluid">  
       <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                                    <h4 class="mb-sm-0">Company</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Company</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-xxl-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h4 class="card-title mb-0">Company Details</h4>
                                    </div><!-- end card header -->

                                    <div class="card-body">
                                    
                                        <form wire:submit='submit'>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="firstNameinput" class="form-label">Email</label>
                                                        <input type="text" wire:model='email' value="{{ $this->company->email}}" class="form-control" placeholder="Enter your Email" id="firstNameinput">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label for="lastNameinput" class="form-label">Contact</label>
                                                        <input type="text" wire:model='contact' value="{{ $this->company->contact}}" class="form-control" placeholder="Enter your Contact" id="lastNameinput">
                                                    </div>
                                                </div>
                                                <!--end col-->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">Address</label>
                                                        <input type="text"  wire:model='address' value="{{ $this->company->address}}" class="form-control" placeholder="Enter company Adress" id="compnayNameinput">
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label for="compnayNameinput" class="form-label">Map link</label>
                                                        <input type="text"  wire:model='map' value="{{ $this->company->map}}" class="form-control" placeholder="Enter company Map link" id="compnayNameinput">
                                                    </div>
                                                </div>
                                                 <div class="col-md-12">
                                                    <div class="mb-3">
                                                       <button type="submit" class="btn btn-primary" >submit</button>
                                                    </div>
                                                </div>
                                                <!--end col-->
                                               
                                            </div>
                                            <!--end row-->
                                        </form>

                                    </div>
                                   
                                </div>
                            </div> <!-- end col --> 
                        </div> 
        </div>
        <!-- container-fluid -->
    </div>
