<?php

use App\Models\User;
use Livewire\Volt\Volt;
use Laravel\Fortify\Features;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

Volt::route('/', 'welcome')->name('home');
Volt::route('/about-us', 'aboutus')->name('about');
Volt::route('/projects', 'projects')->name('project');
Volt::route('/testimonials', 'testimonial')->name('testimonial');

Volt::route('/services-interior', 'services.interior')->name('services.interior');
Volt::route('/services-architectural', 'services.architectural')->name('services.architectural');
Volt::route('/services-landscape', 'services.landscape')->name('services.landscape');

Volt::route('/contact-us', 'contactus')->name('contact');



Route::get('/create', function(){
    User::create([
        'name'=>"Admin",
        'email' => 'admin@spacemekk.com',
        'password' => Hash::make('password'),
    ]);
    return redirect()->route('dashboard');
});


Route::middleware(['auth'])->group(function () {

    Route::prefix('admin')->name('admin.')->group(function(){
        Volt::route('/', 'backend.dashboard')->name('dashboard');
        Volt::route('/slider', 'backend.sliders')->name('slider');
        Volt::route('/contact', 'backend.company')->name('contact');
    });

   
});
