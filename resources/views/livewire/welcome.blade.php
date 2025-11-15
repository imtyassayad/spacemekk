<?php
use function livewire\volt\{state, layout, mount};
layout('components.layouts.site');

state(['sliders']);

mount(function(){
   
});

?>

<div class="page-content">

    <div class="slider-section">                                 
        <!-- SLIDER START -->
        <div class="slider-section">                                 
            <!-- SLIDER START -->
            <div id="welcome_wrapper" class="rev_slider_wrapper fullscreen-container" data-alias="goodnews-header" data-source="gallery" style="background:#eeeeee;padding:0px;">
                <div id="welcome" class="rev_slider fullscreenbanner" style="display:none;" data-version="5.4.3.1">
                    <ul>	
                        <!-- SLIDE 1 -->
                        <li data-index="rs-901" 
                        data-transition="slidevertical" 
                        data-slotamount="default" 
                        data-hideafterloop="0" 
                        data-hideslideonmobile="off"  
                        data-easein="default" 
                        data-easeout="default" 
                        data-masterspeed="default"  
                        data-thumb="{{asset('assets/images/main-slider/slider1/slide1.jpg')}}"  
                        data-rotate="0"  
                        
                        data-fsmasterspeed="300" 
                        data-fsslotamount="7" 
                        data-saveperformance="off"  
                        data-title="Click" 
                        data-param1="" 
                        data-description="">
                            <!-- MAIN IMAGE -->
                            <img src="{{asset('assets/images/main-slider/slider1/slide1.jpg')}}"  alt=""  data-lazyload="{{asset('assets/images/main-slider/slider1/slide1.jpg')}}" data-bgposition="center center" 
                            data-bgfit="cover" data-bgparallax="4" class="rev-slidebg" data-no-retina>

                            <!-- LAYER NR. 0 [ for overlay ] -->
                            <div class="tp-caption tp-shape tp-shapewrapper " 
                                id="slide-901-layer-0" 
                                data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
                                data-y="['middle','middle','middle','middle']" data-voffset="['0','0','0','0']" 
                                data-width="full"
                                data-height="full"
                                data-whitespace="nowrap"
                                data-type="shape" 
                                data-basealign="slide" 
                                data-responsive_offset="off" 
                                data-responsive="off"
                                data-frames='[
                                {"from":"opacity:0;","speed":1000,"to":"o:1;","delay":0,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"opacity:0;","ease":"Power4.easeOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                                
                                style="z-index: 1;background-color:rgba(0, 0, 0, 0.3);border-color:rgba(0, 0, 0, 0);border-width:0px;"> 
                            </div>
    
                                <!-- LAYER NR. 2 [Number] -->
                            <div class="tp-caption tp-resizeme" 	
                                id="slide-901-layer-2"						
                                data-x="['left','left','left','left']" data-hoffset="['30','30','30','40']" 
                                data-y="['top','top','top','top']" data-voffset="['300','180','180','180']" 
                                data-fontsize="['300','200','200','80']"
                                data-lineheight="['66','66','48','38']"                             
                                data-width="['800','800','800','800']"
                                data-height="['none','none','none','none']"
                                data-whitespace="['normal','normal','normal','normal']"
                                
                                data-type="text" 
                                data-responsive_offset="on"
                                data-frames='[ 
                                {"from":"y:100px(R);opacity:0;","speed":2000,"to":"o:1;","delay":1000,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                                
                                style="z-index: 13; 
                                white-space: normal; 
                                font-weight: 900;
                                color:rgba(0,0,0,0);">
                                <span class="slider-text-outline" style="font-family: 'Oswald', sans-serif; text-transform:uppercase;">01</span>
                            </div>                             
                            
                            <!-- LAYER NR. 3 [ Small title ] -->
                            <div class="tp-caption   tp-resizeme" 
                                id="slide-901-layer-3" 
                                data-x="['left','left','left','left']" data-hoffset="['40','40','40','40']" 
                                data-y="['top','top','top','top']" data-voffset="['540','340','340','270']"  
                                data-fontsize="['24','24','24','24']"
                                data-lineheight="['34','34','34','34']"
                                data-width="['700','700','96%','96%']"
                                data-height="['none','none','none','none']"
                                data-whitespace="['normal','normal','normal','normal']"
                            
                                data-type="text" 
                                data-responsive_offset="on" 
                                data-frames='[
                                {"from":"y:100px(R);opacity:0;","speed":2000,"to":"o:1;","delay":1500,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                            
                                style="z-index: 13; 
                                white-space: normal; 
                                font-weight: 400;
                                color:#fff;
                                border-width:0px;">
                                <div style="font-family: 'Oswald', sans-serif;text-transform:uppercase;">
                                    <span class="text-white" style="letter-spacing:20px;">We Make Sure</span><br>
                                </div>
                            
                            </div>
                            
                            <!-- LAYER NR. 4 [ large title ] -->
                            <div class="tp-caption   tp-resizeme" 
                                id="slide-901-layer-4" 
                                data-x="['left','left','left','left']" data-hoffset="['40','40','40','40']" 
                                data-y="['top','top','top','top']" data-voffset="['580','390','390','330']"  
                                data-fontsize="['72','72','38','28']"
                                data-lineheight="['82','82','48','38']"
                                data-width="['700','700','96%','96%']"
                                data-height="['none','none','none','none']"
                                data-whitespace="['normal','normal','normal','normal']"
                            
                                data-type="text" 
                                data-responsive_offset="on" 
                                data-frames='[
                                {"from":"y:100px(R);opacity:0;","speed":2000,"to":"o:1;","delay":2000,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                            
                                style="z-index: 13; 
                                white-space: normal; 
                                font-weight: 400;
                                color:#fff;
                                border-width:0px;">
                                <div style="font-family: 'Oswald', sans-serif;">
                                    <span class="text-white">Classic & Modern</span><br>
                                </div>
                            
                            </div>
                            
                            <!-- LAYER NR. 5 [ More About button ] -->
                            <div class="tp-caption tp-resizeme" 	
                                id="slide-901-layer-5"						
                                data-x="['left','left','left','left']" data-hoffset="['40','40','40','40']" 
        
                                data-y="['top','top','top','top']" data-voffset="['700','490','490','400']"  
                                data-lineheight="['none','none','none','none']"
                                data-width="['300','300','300','300']"
                                data-height="['none','none','none','none']"
                                data-whitespace="['normal','normal','normal','normal']"
                                
                                data-type="text" 
                                data-responsive_offset="on"
                                data-frames='[ 
                                {"from":"y:100px(R);opacity:0;","speed":2000,"to":"o:1;","delay":2500,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                                
                                style="z-index:13; text-transform:uppercase;">
                                    <a href="javascript:;" class="rev-slider-custom-btn" style="font-family: 'Oswald', sans-serif;">More About</a>
                            </div>
                            
                            <!-- LAYER NR. 5-line [ More About button Line ] -->
                            <div class="tp-caption tp-resizeme bg-green" 	
                                id="slide-901-layer-5-line"						
                                data-x="['left','left','left','left']" data-hoffset="['40','40','40','40']" 
        
                                data-y="['top','top','top','top']" data-voffset="['710','500','500','410']"  
                                data-lineheight="['none','none','none','none']"
                                data-whitespace="['normal','normal','normal','normal']"
                                
                                data-type="text" 
                                data-responsive_offset="on"
                                data-frames='[ 
                                {"from":"y:100px(R);opacity:0;","speed":2000,"to":"o:1;","delay":2500,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[1,1,1,1]"
                                data-paddingright="[30,30,30,30]"
                                data-paddingbottom="[1,1,1,1]"
                                data-paddingleft="[30,30,30,30]"
                                
                                style="z-index:13;">
                            </div>                            
                            
                            <!-- LAYER NR. 6 [ Right block ] -->
                            <div class="tp-caption rev-btn  tp-resizeme bg-secondry" 
                                id="901-layer-6" 
                                data-x="['left','right','right','right']" data-hoffset="['1060','0','0','0']" 
                                data-y="['middle','middle','middle','middle']" data-voffset="['0','0','0','0']" 
                                data-width="full"
                                data-height="full"
                                data-whitespace="nowrap"                     
                                data-type="text" 
                                data-visibility="['on','off','off','off']"
                                data-responsive_offset="off" 
            
                                data-frames='[{"from":"y:[-0%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":0,"to":"o:1;","delay":0,"ease":"Power3.easeInOut"},
                                {"delay":"wait","speed":0,"to":"y:[-0%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power1.easeIn"}]'
                                
                                data-textAlign="['right','right','right','right']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"            
                                style="z-index: 0; width:6000px;height:100vh; background-image:url({{asset('assets/images/main-slider/slider1/right-bg.png')}}); display:block; background-position:left center;background-repeat:no-repeat">
                            </div>

                            <!-- LAYER NR. 7 [ Right part middle image ] -->
                            <div class="tp-caption   tp-resizeme" 
                                id="slide-901-layer-7" 
                                data-x="['right','right','right','right']" data-hoffset="['100','80','40','40']" 
                                data-y="['top','top','top','top']" data-voffset="['140','140','140','270']"  
                                data-width="['400','400','96%','96%']"
                                data-height="['none','auto','none','none']"
                                data-visibility="['on','on','off','off']"
                            
                                data-type="image" 
                                data-responsive_offset="on" 
                                data-frames='[{"from":"x:200px(R);opacity:0;","speed":2000,"to":"o:1;","delay":2000,"ease":"Power4.easeOut"},{"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}]'
                                
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                            
                                style="z-index: 13; 
                                white-space: normal; 
                                border-width:0px;">
                                <img src="{{asset('assets/images/main-slider/slider1/img-1.jpg')}}" alt="">
                            </div>                                       
                                                                                            
                        </li>
                        
                        <!-- SLIDE 2 -->
                        <li data-index="rs-902" 
                            data-transition="slidevertical" 
                            data-slotamount="default" 
                            data-hideafterloop="0" 
                            data-hideslideonmobile="off"  
                            data-easein="default" 
                            data-easeout="default" 
                            data-masterspeed="default"  
                            data-thumb="{{asset('assets/images/main-slider/slider1/slide1.jpg')}}"  
                            data-rotate="0"  
                            data-fsmasterspeed="300" 
                            data-fsslotamount="7" 
                            data-saveperformance="off"  
                            data-title="Click" 
                            data-param1="" 
                            data-description="">
                            <!-- MAIN IMAGE -->
                            <img src="{{asset('assets/images/main-slider/slider1/slide2.jpg')}}"  alt=""  data-lazyload="{{asset('assets/images/main-slider/slider1/slide2.jpg')}}" data-bgposition="center center" 
                            data-bgfit="cover" data-bgparallax="4" class="rev-slidebg" data-no-retina>

                            <!-- LAYER NR. 0 [ for overlay ] -->
                            <div class="tp-caption tp-shape tp-shapewrapper " 
                                id="slide-902-layer-0" 
                                data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
                                data-y="['middle','middle','middle','middle']" data-voffset="['0','0','0','0']" 
                                data-width="full"
                                data-height="full"
                                data-whitespace="nowrap"
                                data-type="shape" 
                                data-basealign="slide" 
                                data-responsive_offset="off" 
                                data-responsive="off"
                                data-frames='[
                                {"from":"opacity:0;","speed":1000,"to":"o:1;","delay":0,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"opacity:0;","ease":"Power4.easeOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                                
                                style="z-index: 1;background-color:rgba(0, 0, 0, 0.3);border-color:rgba(0, 0, 0, 0);border-width:0px;"> 
                            </div>
    
                                <!-- LAYER NR. 2 [Number] -->
                            <div class="tp-caption tp-resizeme" 	
                                id="slide-902-layer-2"						
                                data-x="['left','left','left','left']" data-hoffset="['30','30','30','40']" 
                                data-y="['top','top','top','top']" data-voffset="['300','180','180','180']" 
                                data-fontsize="['300','200','200','80']"
                                data-lineheight="['66','66','48','38']"                             
                                data-width="['800','800','800','800']"
                                data-height="['none','none','none','none']"
                                data-whitespace="['normal','normal','normal','normal']"
                                
                                data-type="text" 
                                data-responsive_offset="on"
                                data-frames='[ 
                                {"from":"y:100px(R);opacity:0;","speed":2000,"to":"o:1;","delay":1000,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                                
                                style="z-index: 13; 
                                white-space: normal; 
                                font-weight: 900;
                                color:rgba(0,0,0,0);">
                                <span class="slider-text-outline" style="font-family: 'Oswald', sans-serif; text-transform:uppercase;">02</span>
                            </div>                             
                            
                            <!-- LAYER NR. 3 [ Small title ] -->
                            <div class="tp-caption   tp-resizeme" 
                                id="slide-902-layer-3" 
                                data-x="['left','left','left','left']" data-hoffset="['40','40','40','40']" 
                                data-y="['top','top','top','top']" data-voffset="['540','340','340','270']"  
                                data-fontsize="['24','24','24','24']"
                                data-lineheight="['34','34','34','34']"
                                data-width="['700','700','96%','96%']"
                                data-height="['none','none','none','none']"
                                data-whitespace="['normal','normal','normal','normal']"
                            
                                data-type="text" 
                                data-responsive_offset="on" 
                                data-frames='[
                                {"from":"y:100px(R);opacity:0;","speed":2000,"to":"o:1;","delay":1500,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                            
                                style="z-index: 13; 
                                white-space: normal; 
                                font-weight: 400;
                                color:#fff;
                                border-width:0px;">
                                <div style="font-family: 'Oswald', sans-serif;text-transform:uppercase;">
                                    <span class="text-white" style="letter-spacing:20px;">We Make Sure</span><br>
                                </div>
                            
                            </div>
                            
                            <!-- LAYER NR. 4 [ large title ] -->
                            <div class="tp-caption   tp-resizeme" 
                                id="slide-902-layer-4" 
                                data-x="['left','left','left','left']" data-hoffset="['40','40','40','40']" 
                                data-y="['top','top','top','top']" data-voffset="['580','390','390','330']"  
                                data-fontsize="['72','72','38','28']"
                                data-lineheight="['82','82','48','38']"
                                data-width="['700','700','96%','96%']"
                                data-height="['none','none','none','none']"
                                data-whitespace="['normal','normal','normal','normal']"
                            
                                data-type="text" 
                                data-responsive_offset="on" 
                                data-frames='[
                                {"from":"y:100px(R);opacity:0;","speed":2000,"to":"o:1;","delay":2000,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                            
                                style="z-index: 13; 
                                white-space: normal; 
                                font-weight: 400;
                                color:#fff;
                                border-width:0px;">
                                <div style="font-family: 'Oswald', sans-serif;">
                                    <span class="text-white">Classic & Modern</span><br>
                                </div>
                            
                            </div>
                            
                            <!-- LAYER NR. 5 [ More About button ] -->
                            <div class="tp-caption tp-resizeme" 	
                                id="slide-902-layer-5"						
                                data-x="['left','left','left','left']" data-hoffset="['40','40','40','40']" 
        
                                data-y="['top','top','top','top']" data-voffset="['700','490','490','400']"  
                                data-lineheight="['none','none','none','none']"
                                data-width="['300','300','300','300']"
                                data-height="['none','none','none','none']"
                                data-whitespace="['normal','normal','normal','normal']"
                                
                                data-type="text" 
                                data-responsive_offset="on"
                                data-frames='[ 
                                {"from":"y:100px(R);opacity:0;","speed":2000,"to":"o:1;","delay":2500,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                                
                                style="z-index:13; text-transform:uppercase;">
                                    <a href="javascript:;" class="rev-slider-custom-btn" style="font-family: 'Oswald', sans-serif;">More About</a>
                            </div>
                            
                            <!-- LAYER NR. 5-line [ More About button Line ] -->
                            <div class="tp-caption tp-resizeme bg-green" 	
                                id="slide-902-layer-5-line"						
                                data-x="['left','left','left','left']" data-hoffset="['40','40','40','40']" 
        
                                data-y="['top','top','top','top']" data-voffset="['710','500','500','410']"  
                                data-lineheight="['none','none','none','none']"
                                data-whitespace="['normal','normal','normal','normal']"
                                
                                data-type="text" 
                                data-responsive_offset="on"
                                data-frames='[ 
                                {"from":"y:100px(R);opacity:0;","speed":2000,"to":"o:1;","delay":2500,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[1,1,1,1]"
                                data-paddingright="[30,30,30,30]"
                                data-paddingbottom="[1,1,1,1]"
                                data-paddingleft="[30,30,30,30]"
                                
                                style="z-index:13;">
                            </div>                            
                            
                            <!-- LAYER NR. 6 [ Right block ] -->
                            <div class="tp-caption rev-btn  tp-resizeme bg-secondry" 
                                id="902-layer-6" 
                                data-x="['left','right','right','right']" data-hoffset="['1060','0','0','0']" 
                                data-y="['middle','middle','middle','middle']" data-voffset="['0','0','0','0']" 
                                data-width="full"
                                data-height="full"
                                data-whitespace="nowrap"                     
                                data-type="text" 
                                data-visibility="['on','off','off','off']"
                                data-responsive_offset="off" 
            
                                data-frames='[{"from":"y:[-0%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":0,"to":"o:1;","delay":0,"ease":"Power3.easeInOut"},
                                {"delay":"wait","speed":0,"to":"y:[-0%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power1.easeIn"}]'
                                
                                data-textAlign="['right','right','right','right']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"            
                                style="z-index: 0; width:6000px;height:100vh; background-image:url({{asset('assets/images/main-slider/slider1/right-bg.png')}}); display:block; background-position:left center;background-repeat:no-repeat">
                            </div>

                            <!-- LAYER NR. 7 [ Right part middle image ] -->
                            <div class="tp-caption   tp-resizeme" 
                                id="slide-902-layer-7" 
                                data-x="['right','right','right','right']" data-hoffset="['100','80','40','40']" 
                                data-y="['top','top','top','top']" data-voffset="['140','140','140','270']"  
                                data-width="['400','400','96%','96%']"
                                data-height="['none','auto','none','none']"
                                data-visibility="['on','on','off','off']"
                            
                                data-type="image" 
                                data-responsive_offset="on" 
                                data-frames='[{"from":"x:200px(R);opacity:0;","speed":2000,"to":"o:1;","delay":2000,"ease":"Power4.easeOut"},{"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}]'
                                
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                            
                                style="z-index: 13; 
                                white-space: normal; 
                                border-width:0px;">
                                <img src="{{asset('assets/images/main-slider/slider1/img-2.jpg')}}" alt="">
                            </div>                                       
                                                                                            
                        </li>
                        
                        <!-- SLIDE 3 -->
                        <li data-index="rs-903" 
                            data-transition="slidevertical" 
                            data-slotamount="default" 
                            data-hideafterloop="0" 
                            data-hideslideonmobile="off"  
                            data-easein="default" 
                            data-easeout="default" 
                            data-masterspeed="default"  
                            data-thumb="{{asset('assets/images/main-slider/slider1/slide1.jpg')}}"  
                            data-rotate="0"  
                            data-fsmasterspeed="300" 
                            data-fsslotamount="7" 
                            data-saveperformance="off"  
                            data-title="Click" 
                            data-param1="" 
                            data-description="">
                            <!-- MAIN IMAGE -->
                            <img src="{{asset('assets/images/main-slider/slider1/slide3.jpg')}}"  alt=""  data-lazyload="{{asset('assets/images/main-slider/slider1/slide3.jpg')}}" data-bgposition="center center" 
                            data-bgfit="cover" data-bgparallax="4" class="rev-slidebg" data-no-retina>

                            <!-- LAYER NR. 0 [ for overlay ] -->
                            <div class="tp-caption tp-shape tp-shapewrapper " 
                                id="slide-903-layer-0" 
                                data-x="['center','center','center','center']" data-hoffset="['0','0','0','0']" 
                                data-y="['middle','middle','middle','middle']" data-voffset="['0','0','0','0']" 
                                data-width="full"
                                data-height="full"
                                data-whitespace="nowrap"
                                data-type="shape" 
                                data-basealign="slide" 
                                data-responsive_offset="off" 
                                data-responsive="off"
                                data-frames='[
                                {"from":"opacity:0;","speed":1000,"to":"o:1;","delay":0,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"opacity:0;","ease":"Power4.easeOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                                
                                style="z-index: 1;background-color:rgba(0, 0, 0, 0.3);border-color:rgba(0, 0, 0, 0);border-width:0px;"> 
                            </div>
    
                                <!-- LAYER NR. 2 [Number] -->
                            <div class="tp-caption tp-resizeme" 	
                                id="slide-903-layer-2"						
                                data-x="['left','left','left','left']" data-hoffset="['30','30','30','40']" 
                                data-y="['top','top','top','top']" data-voffset="['300','180','180','180']" 
                                data-fontsize="['300','200','200','80']"
                                data-lineheight="['66','66','48','38']"                             
                                data-width="['800','800','800','800']"
                                data-height="['none','none','none','none']"
                                data-whitespace="['normal','normal','normal','normal']"
                                
                                data-type="text" 
                                data-responsive_offset="on"
                                data-frames='[ 
                                {"from":"y:100px(R);opacity:0;","speed":2000,"to":"o:1;","delay":1000,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                                
                                style="z-index: 13; 
                                white-space: normal; 
                                font-weight: 900;
                                color:rgba(0,0,0,0);">
                                <span class="slider-text-outline" style="font-family: 'Oswald', sans-serif; text-transform:uppercase;">03</span>
                            </div>                             
                            
                            <!-- LAYER NR. 3 [ Small title ] -->
                            <div class="tp-caption   tp-resizeme" 
                                id="slide-903-layer-3" 
                                data-x="['left','left','left','left']" data-hoffset="['40','40','40','40']" 
                                data-y="['top','top','top','top']" data-voffset="['540','340','340','270']"  
                                data-fontsize="['24','24','24','24']"
                                data-lineheight="['34','34','34','34']"
                                data-width="['700','700','96%','96%']"
                                data-height="['none','none','none','none']"
                                data-whitespace="['normal','normal','normal','normal']"
                            
                                data-type="text" 
                                data-responsive_offset="on" 
                                data-frames='[
                                {"from":"y:100px(R);opacity:0;","speed":2000,"to":"o:1;","delay":1500,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                            
                                style="z-index: 13; 
                                white-space: normal; 
                                font-weight: 400;
                                color:#fff;
                                border-width:0px;">
                                <div style="font-family: 'Oswald', sans-serif;text-transform:uppercase;">
                                    <span class="text-white" style="letter-spacing:20px;">We Make Sure</span><br>
                                </div>
                            
                            </div>
                            
                            <!-- LAYER NR. 4 [ large title ] -->
                            <div class="tp-caption   tp-resizeme" 
                                id="slide-903-layer-4" 
                                data-x="['left','left','left','left']" data-hoffset="['40','40','40','40']" 
                                data-y="['top','top','top','top']" data-voffset="['580','390','390','330']"  
                                data-fontsize="['72','72','38','28']"
                                data-lineheight="['82','82','48','38']"
                                data-width="['700','700','96%','96%']"
                                data-height="['none','none','none','none']"
                                data-whitespace="['normal','normal','normal','normal']"
                            
                                data-type="text" 
                                data-responsive_offset="on" 
                                data-frames='[
                                {"from":"y:100px(R);opacity:0;","speed":2000,"to":"o:1;","delay":2000,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                            
                                style="z-index: 13; 
                                white-space: normal; 
                                font-weight: 400;
                                color:#fff;
                                border-width:0px;">
                                <div style="font-family: 'Oswald', sans-serif;">
                                    <span class="text-white">Classic & Modern</span><br>
                                </div>
                            
                            </div>
                            
                            <!-- LAYER NR. 5 [ More About button ] -->
                            <div class="tp-caption tp-resizeme" 	
                                id="slide-903-layer-5"						
                                data-x="['left','left','left','left']" data-hoffset="['40','40','40','40']" 
        
                                data-y="['top','top','top','top']" data-voffset="['700','490','490','400']"  
                                data-lineheight="['none','none','none','none']"
                                data-width="['300','300','300','300']"
                                data-height="['none','none','none','none']"
                                data-whitespace="['normal','normal','normal','normal']"
                                
                                data-type="text" 
                                data-responsive_offset="on"
                                data-frames='[ 
                                {"from":"y:100px(R);opacity:0;","speed":2000,"to":"o:1;","delay":2500,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                                
                                style="z-index:13; text-transform:uppercase;">
                                    <a href="javascript:;" class="rev-slider-custom-btn" style="font-family: 'Oswald', sans-serif;">More About</a>
                            </div>
                            
                            <!-- LAYER NR. 5-line [ More About button Line ] -->
                            <div class="tp-caption tp-resizeme bg-green" 	
                                id="slide-903-layer-5-line"						
                                data-x="['left','left','left','left']" data-hoffset="['40','40','40','40']" 
        
                                data-y="['top','top','top','top']" data-voffset="['710','500','500','410']"  
                                data-lineheight="['none','none','none','none']"
                                data-whitespace="['normal','normal','normal','normal']"
                                
                                data-type="text" 
                                data-responsive_offset="on"
                                data-frames='[ 
                                {"from":"y:100px(R);opacity:0;","speed":2000,"to":"o:1;","delay":2500,"ease":"Power4.easeOut"},
                                {"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}
                                ]'
                                data-textAlign="['left','left','left','left']"
                                data-paddingtop="[1,1,1,1]"
                                data-paddingright="[30,30,30,30]"
                                data-paddingbottom="[1,1,1,1]"
                                data-paddingleft="[30,30,30,30]"
                                
                                style="z-index:13;">
                            </div>                            
                            
                            <!-- LAYER NR. 6 [ Right block ] -->
                            <div class="tp-caption rev-btn  tp-resizeme bg-secondry" 
                                id="903-layer-6" 
                                data-x="['left','right','right','right']" data-hoffset="['1060','0','0','0']" 
                                data-y="['middle','middle','middle','middle']" data-voffset="['0','0','0','0']" 
                                data-width="full"
                                data-height="full"
                                data-whitespace="nowrap"                     
                                data-type="text" 
                                data-visibility="['on','off','off','off']"
                                data-responsive_offset="off" 
            
                                data-frames='[{"from":"y:[-0%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;","mask":"x:0px;y:0px;s:inherit;e:inherit;","speed":0,"to":"o:1;","delay":0,"ease":"Power3.easeInOut"},
                                {"delay":"wait","speed":0,"to":"y:[-0%];","mask":"x:inherit;y:inherit;s:inherit;e:inherit;","ease":"Power1.easeIn"}]'
                                
                                data-textAlign="['right','right','right','right']"
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"            
                                style="z-index: 0; width:6000px;height:100vh; background-image:url({{asset('assets/images/main-slider/slider1/right-bg.png')}}); display:block; background-position:left center;background-repeat:no-repeat">
                            </div>

                            <!-- LAYER NR. 7 [ Right part middle image ] -->
                            <div class="tp-caption   tp-resizeme" 
                                id="slide-903-layer-7" 
                                data-x="['right','right','right','right']" data-hoffset="['100','80','40','40']" 
                                data-y="['top','top','top','top']" data-voffset="['140','140','140','270']"  
                                data-width="['400','400','96%','96%']"
                                data-height="['none','auto','none','none']"
                                data-visibility="['on','on','off','off']"
                            
                                data-type="image" 
                                data-responsive_offset="on" 
                                data-frames='[{"from":"x:200px(R);opacity:0;","speed":2000,"to":"o:1;","delay":2000,"ease":"Power4.easeOut"},{"delay":"wait","speed":1000,"to":"y:-50px;opacity:0;","ease":"Power2.easeInOut"}]'
                                
                                data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]"
                                data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]"
                            
                                style="z-index: 13; 
                                white-space: normal; 
                                border-width:0px;">
                                <img src="{{asset('assets/images/main-slider/slider1/img-3.jpg')}}" alt="">
                            </div>                                       
                                                                                            
                        </li>                                                             
                        
                                                    
                    </ul>
                    <div class="tp-bannertimer tp-bottom" style="visibility: hidden !important;"></div>	
                </div>
            </div>
            <!-- SLIDER END -->
            
            <!--SLIDER-SOCIAL-RIGHT START-->
                <div class="slider-social-right">
                    <ul>
                        <li><a href="#"><span><i class="fa fa-facebook"></i></span>facebook</a></li>
                        <li><a href="#"><span><i class="fa fa-twitter"></i></span>Twitter</a></li>
                        <li><a href="#"><span><i class="fa fa-instagram"></i></span>Instagram</a></li>
                    </ul>
                </div>
            <!--SLIDER-SOCIAL-RIGHT END-->
        </div>                
        <!-- SLIDER END -->
        
        <!--SLIDER-SOCIAL-RIGHT START-->
            <div class="slider-social-right">
                <ul>
                    <li><a href="#"><span><i class="fa fa-facebook"></i></span>facebook</a></li>
                    <li><a href="#"><span><i class="fa fa-twitter"></i></span>Twitter</a></li>
                    <li><a href="#"><span><i class="fa fa-instagram"></i></span>Instagram</a></li>
                </ul>
            </div>
        <!--SLIDER-SOCIAL-RIGHT END-->
    </div>
                            
    <!-- WELCOME SECTION START -->
    <div class="section-full p-t80 p-b80 bg-gray overflow-hide">
        <div class="container">
            <div class="section-content">

                <div class="row">
            
                    <div class="col-lg-6 col-md-12">
                        <div class="arc-home-about-left">
                            <div class="arc-home-left-content  bg-gray">
                                <h3 class="m-t0 wt-tilte-light">Design, followed by Form & Function.</h3>
                                <h2 class="m-t0 wt-title">Exploring the Quality Ways through Design.</h2>
                                <p>We are uncompetitor in architectural solutions Friendly neighbour there that power.Keep away Architecture who try to Ambitions people do that really </p>
                                <a href="javascript:;" class="site-button-link">Read More</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6 col-md-12">
                        <div class="arc-home-about-right portfolio-wrap">
                            <div class="row">
                                <div class="col-md-6 col-sm-6 masonry-item">
                                    <div class="arc-about-year text-uppercase text-right m-b20">
                                        <div class="arc-about-year-pic">
                                            <img src="{{asset('assets/images/about/s-1.jpg')}}" alt="">
                                        </div>
                                        <div class="arc-about-year-info">
                                            <span class="title-small">working <br>experience</span>
                                            <h2 class="wt-title m-tb0">Year</h2>
                                            <span class="text-outline">12</span>
                                        </div>    
                                    </div>
                                </div>
                    
                                <div class="col-md-6 col-sm-6 masonry-item">
                                    <div class="wt-media m-b20  img-reflection">
                                        <img src="{{asset('assets/images/about/l-2.jpg')}}" alt="">
                                    </div>
                                </div>
        
                                <div class="col-md-6 col-sm-6 masonry-item">
                                    <div class="wt-media m-b20  img-reflection">
                                        <img src="{{asset('assets/images/about/l-1.jpg')}}" alt="">
                                    </div>
                                </div>
                
                                <div class="col-md-6 col-sm-6 masonry-item">
                                    <div class="wt-media m-b20  img-reflection">
                                        <img src="{{asset('assets/images/about/s-3.jpg')}}" alt="">
                                    </div>
                                </div>
                                                                                                                            
                            </div>		
                        </div>
                    </div>                                 
                </div>

            </div>
        </div>
    </div>   
    <!-- WELCOME  SECTION END -->  
    
    <!-- OUR PROJECTS SECTION START -->
    <div class="section-full  p-t80 p-b80 bg-secondry">
            <div class="container">
                <div class="section-head clearfix">
                    <div class="wt-tilte-main bdr-r-3 bdr-primary bdr-solid text-white">
                        <small class="wt-small-title">All Projects</small>
                        <h2 class="m-b5">Our Latest Projects</h2>
                    </div>
                    <div class="title-right-detail text-white">
                        <p>We are uncompetitor in architectural solutions Friendly neighbour there that power. Keep away Architecture who try to Ambitions people do that really great.</p>
                    </div>
                </div>
            </div> 
                
            <div class="section-content">
                
                <div class="container-fluid">	
                    <div class="projects-slider-two">
                        <div class="owl-carousel projects-carousel-two owl-btn-vertical-center">
                            <!-- COLUMNS 1 -->
                            <div class="item">
                                <div class="projects-two-info text-white">
                                    <h4 class="wt-tilte m-t0" data-title="01"><a href="javascript:;" class="text-white">Architecture design</a></h4>
                                    <p>We are uncompetitor in architectural solutions Friendly neighbour there that power. Keep away Architecture.</p>
                                    <div class="wt-media img-reflection">
                                        <img src="{{asset('assets/images/gallery/pic1.jpg')}}" alt="">
                                    </div>
                                </div>
                            </div>
                            <!-- COLUMNS 2 -->
                            
                            <div class="item">
                                <div class="projects-two-info text-white">
                                    <h4 class="wt-tilte m-t0" data-title="02"><a href="javascript:;" class="text-white">Interior design</a></h4>
                                    <p>We are uncompetitor in architectural solutions Friendly neighbour there that power. Keep away Architecture.</p>
                                    <div class="wt-media img-reflection">
                                        <img src="{{asset('assets/images/gallery/pic2.jpg')}}" alt="">
                                    </div>
                                </div>
                            </div>                                
                            
                            <!-- COLUMNS 3 -->
                            <div class="item">
                                <div class="projects-two-info text-white">
                                    <h4 class="wt-tilte m-t0" data-title="03"><a href="javascript:;" class="text-white">Landscap design</a></h4>
                                    <p>We are uncompetitor in architectural solutions Friendly neighbour there that power. Keep away Architecture.</p>
                                    <div class="wt-media img-reflection">
                                        <img src="{{asset('assets/images/gallery/pic3.jpg')}}" alt="">
                                    </div>
                                </div>
                            </div>                                
                            
                            <!-- COLUMNS 4 -->
                            <div class="item">
                                <div class="projects-two-info text-white">
                                    <h4 class="wt-tilte m-t0" data-title="04"><a href="javascript:;" class="text-white">Floor design</a></h4>
                                    <p>We are uncompetitor in architectural solutions Friendly neighbour there that power. Keep away Architecture.</p>
                                    <div class="wt-media img-reflection">
                                        <img src="{{asset('assets/images/gallery/pic4.jpg')}}" alt="">
                                    </div>
                                </div>
                            </div>                                
                            
                            <!-- COLUMNS 5 -->
                            <div class="item">
                                <div class="projects-two-info text-white">
                                    <h4 class="wt-tilte m-t0" data-title="05"><a href="javascript:;" class="text-white">Roof top design</a></h4>
                                    <p>We are uncompetitor in architectural solutions Friendly neighbour there that power. Keep away Architecture.</p>
                                    <div class="wt-media img-reflection">
                                        <img src="{{asset('assets/images/gallery/pic5.jpg')}}" alt="">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- COLUMNS 6 -->
                            <div class="item">
                                <div class="projects-two-info text-white">
                                    <h4 class="wt-tilte m-t0" data-title="06"><a href="javascript:;" class="text-white">Decorations</a></h4>
                                    <p>We are uncompetitor in architectural solutions Friendly neighbour there that power. Keep away Architecture.</p>
                                    <div class="wt-media img-reflection">
                                        <img src="{{asset('assets/images/gallery/pic6.jpg')}}" alt="">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- COLUMNS 7 -->
                            <div class="item">
                                <div class="projects-two-info text-white">
                                    <h4 class="wt-tilte m-t0" data-title="07"><a href="javascript:;" class="text-white">Architecture design</a></h4>
                                    <p>We are uncompetitor in architectural solutions Friendly neighbour there that power. Keep away Architecture.</p>
                                    <div class="wt-media img-reflection">
                                        <img src="{{asset('assets/images/gallery/pic7.jpg')}}" alt="">
                                    </div>
                                </div>
                            </div>                                                                                                
                                                                                                                                                            
                            </div>                        
                    </div>
                </div>
            </div>

    </div>   
    <!-- OUR PROJECTS SECTION END -->              
    
    <!-- OUR SERVICES START -->
    <div class="section-full p-t80 p-b50 bg-gray">
        <div class="container">
            <div class="section-head clearfix">
                <div class="wt-tilte-main bdr-r-3 bdr-primary bdr-solid">
                    <small class="wt-small-title">Work service</small>
                    <h2 class="m-b5">Our great provided</h2>
                </div>
                <div class="title-right-detail">
                    <p>We are uncompetitor in architectural solutions Friendly neighbour there that power. Keep away Architecture who try to Ambitions people do that really great.</p>
                </div>
            </div>                
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="wt-icon-box-wraper m-b30 p-lr30 p-tb25 data-title-large  v-icon-effect block-bg-hover bg-white">
                        <div class="icon-content m-b30">
                            <h4 class="wt-tilte-large m-t0" data-title="A">Architecture design</h4>
                            <p>Lorem Ipsum is simply dummy text of the printing and type.</p>
                            <a href="javascript:;" class="site-button-link">Read More</a>
                        </div>
                        <div class="icon-xl inline-icon">
                            <span class="icon-cell"><i class="flaticon-mansion v-icon"></i></span>
                        </div>                                
                    </div>                                       
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="wt-icon-box-wraper m-b30 p-lr30 p-tb25 data-title-large  v-icon-effect block-bg-hover bg-white">
                        <div class="icon-content m-b30">
                            <h4 class="wt-tilte-large m-t0" data-title="S">smart Interior design</h4>
                            <p>Lorem Ipsum is simply dummy text of the printing and type.</p>
                            <a href="javascript:;" class="site-button-link">Read More</a>
                        </div>
                        <div class="icon-xl inline-icon">
                            <span class="icon-cell"><i class="flaticon-stair v-icon"></i></span>
                        </div>                                
                    </div>                                     
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="wt-icon-box-wraper m-b30 p-lr30 p-tb25 data-title-large  v-icon-effect block-bg-hover bg-white">
                        <div class="icon-content m-b30">
                            <h4 class="wt-tilte-large m-t0" data-title="R">Residential design</h4>
                            <p>Lorem Ipsum is simply dummy text of the printing and type.</p>
                            <a href="javascript:;" class="site-button-link">Read More</a>
                        </div>
                        <div class="icon-xl inline-icon">
                            <span class="icon-cell"><i class="flaticon-apartment v-icon"></i></span>
                        </div>                                
                    </div>                                      
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="wt-icon-box-wraper m-b30 p-lr30 p-tb25 data-title-large  v-icon-effect block-bg-hover bg-white">
                        <div class="icon-content m-b30">
                            <h4 class="wt-tilte-large m-t0" data-title="L">landscape design</h4>
                            <p>Lorem Ipsum is simply dummy text of the printing and type.</p>
                            <a href="javascript:;" class="site-button-link">Read More</a>
                        </div>
                        <div class="icon-xl inline-icon">
                            <span class="icon-cell"><i class="flaticon-photo v-icon"></i></span>
                        </div>                                
                    </div>                                    
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="wt-icon-box-wraper m-b30 p-lr30 p-tb25 data-title-large  v-icon-effect block-bg-hover bg-white">
                        <div class="icon-content m-b30">
                            <h4 class="wt-tilte-large m-t0" data-title="P">Plans and Projects</h4>
                            <p>Lorem Ipsum is simply dummy text of the printing and type.</p>
                            <a href="javascript:;" class="site-button-link">Read More</a>
                        </div>
                        <div class="icon-xl inline-icon">
                            <span class="icon-cell"><i class="flaticon-sketch v-icon"></i></span>
                        </div>                                
                    </div>                                    
                </div>
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="wt-icon-box-wraper m-b30 p-lr30 p-tb25 data-title-large  v-icon-effect block-bg-hover bg-white">
                        <div class="icon-content m-b30">
                            <h4 class="wt-tilte-large m-t0" data-title="K">Kitchen design </h4>
                            <p>Lorem Ipsum is simply dummy text of the printing and type.</p>
                            <a href="javascript:;" class="site-button-link">Read More</a>
                        </div>
                        <div class="icon-xl inline-icon">
                            <span class="icon-cell"><i class="flaticon-kitchen v-icon"></i></span>
                        </div>                                
                    </div>                                   
                </div>                                                                                                                        
            </div>
        </div>
    </div>   
    <!-- OUR SERVICES END -->
    
    <!-- OUR BLOG START -->
    <div class="section-full p-t80 p-b50 bg-white">
        <div class="container">
            <div class="section-head clearfix">
                <div class="wt-tilte-main bdr-r-3 bdr-primary bdr-solid">
                    <small class="wt-small-title">Blog Section</small>
                    <h2 class="m-b5">Our Latest Blog</h2>
                </div>
                <div class="title-right-detail">
                    <p>We are uncompetitor in architectural solutions Friendly neighbour there that power. Keep away Architecture who try to Ambitions people do that really great.</p>
                </div>
            </div>                
            <div class="row equal-wraper">
                <div class="col-xl-6 col-lg-6 col-md-12">
                    <div class="latest-blog-3-pattern">
                        <div class="blog-post latest-blog-3 overlay-wraper post-overlay  large-date bg-cover bg-no-repeat bg-top-center" style="background-image:url({{asset('assets/images/blog/large-blog.jpg')}});">
                            <div class="overlay-main opacity-05 bg-black"></div>
                                <div class="wt-post-info p-a30 text-white">
                                    <div class="post-overlay-position">
                                        <div class="post-content-outer bdr-l-8 bdr-solid bdr-primary p-a15">
                                            <div class="wt-post-meta ">
                                                <ul>
                                                    <li class="post-date"><strong>26</strong><span>Aug 2018</span></li>
                                                    <li class="post-author"><i class="fa fa-user-o"></i>By <a href="javascript:;">Admin</a> </li>
                                                    <li class="post-comment"><i class="fa fa-comments-o"></i> <a href="javascript:;">2 comment</a> </li>
                                                </ul>
                                            </div>                                    
                                            <div class="wt-post-title ">
                                                <h3 class="post-title"><a href="javascript:;" class="text-white text-capitalize">Hampden-Sydney College in Virginia, looked
                                                    up one of the more obscure latin words </a>
                                                </h3>
                                            </div>
                                            <div class="wt-post-readmore ">
                                                <a href="javascript:;" class="site-button-link white">Read More</a>
                                            </div>
                                        </div>  
                                        <div class="blog-social-icon">
                                            <ul class="social-tooltips-outer">
                                                <li><a href="javascript:void(0);" class="fa fa-google"><span class="social-tooltips">Google</span></a></li>
                                                <li><a href="javascript:void(0);" class="fa fa-rss"><span class="social-tooltips">Rss</span></a></li>                            
                                                <li><a href="javascript:void(0);" class="fa fa-facebook"><span class="social-tooltips">Facebook</span></a></li>
                                                <li><a href="javascript:void(0);" class="fa fa-twitter"><span class="social-tooltips">Twitter</span></a></li>
                                                <li><a href="javascript:void(0);" class="fa fa-linkedin"><span class="social-tooltips">Linkedin</span></a></li>
                                            </ul>
                                        </div>                                      
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>                            
                <div class="col-xl-6 col-lg-6 col-md-12">
                    <div class="row latest-blog-2-outer m-t30">
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="blog-post latest-blog-2 mid-size-date bdr-1 bdr-solid bdr-gray  p-a20">
                                <div class="wt-post-info">
                                    <div class="wt-post-meta ">
                                        <ul>
                                            <li class="post-date"><strong>25 </strong> <span>Aug 2019</span> </li>
                                            <li class="post-author"><i class="fa fa-user-o"></i><a href="javascript:void(0);">By <span>Admin</span></a> </li>
                                            <li class="post-comment"><i class="fa fa-comments-o"></i> <a href="javascript:void(0);">5 Comment</a> </li>
                                        </ul>
                                    </div>
                                    <div class="wt-post-title ">
                                        <h4 class="post-title"><a href="javascript:void(0);"> Never mess with a Man</a></h4>
                                    </div> 
                                    <div class="wt-post-text ">
                                        <p>There are many variations of passages of Lorem Ipsum available.</p>
                                    </div>                                                                               
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="blog-post latest-blog-2 mid-size-date bdr-1 bdr-solid bdr-gray p-a20">
                                <div class="wt-post-info">
                                    <div class="wt-post-meta ">
                                        <ul>
                                            <li class="post-date"><strong>30 </strong> <span>Aug 2019</span> </li>
                                            <li class="post-author"><i class="fa fa-user-o"></i><a href="javascript:void(0);">By <span>Admin</span></a> </li>
                                            <li class="post-comment"><i class="fa fa-comments-o"></i> <a href="javascript:void(0);">5 Comment</a> </li>
                                        </ul>
                                    </div>
                                    <div class="wt-post-title ">
                                        <h4 class="post-title"><a href="javascript:void(0);"> Never mess with a Man</a></h4>
                                    </div>
                                    <div class="wt-post-text ">
                                        <p>There are many variations of passages of Lorem Ipsum available.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="blog-post latest-blog-2 mid-size-date bdr-1 bdr-solid bdr-gray p-a20">
                                <div class="wt-post-info">
                                    <div class="wt-post-meta ">
                                        <ul>
                                            <li class="post-date"><strong>05 </strong> <span>Sep 2019</span> </li>
                                            <li class="post-author"><i class="fa fa-user-o"></i><a href="javascript:void(0);">By <span>Admin</span></a> </li>
                                            <li class="post-comment"><i class="fa fa-comments-o"></i> <a href="javascript:void(0);">5 Comment</a> </li>
                                        </ul>
                                    </div>
                                    <div class="wt-post-title ">
                                        <h4 class="post-title"><a href="javascript:void(0);"> Never mess with a Man</a></h4>
                                    </div> 
                                    <div class="wt-post-text ">
                                        <p>There are many variations of passages of Lorem Ipsum available.</p>
                                    </div>                                                                               
                                    
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6">
                            <div class="blog-post latest-blog-2 mid-size-date bdr-1 bdr-solid bdr-gray  p-a20">
                                <div class="wt-post-info">
                                    <div class="wt-post-meta ">
                                        <ul>
                                            <li class="post-date"><strong>22 </strong> <span>Aug 2019</span> </li>
                                            <li class="post-author"><i class="fa fa-user-o"></i><a href="javascript:void(0);">By <span>Admin</span></a> </li>
                                            <li class="post-comment"><i class="fa fa-comments-o"></i> <a href="javascript:void(0);">5 Comment</a> </li>
                                        </ul>
                                    </div>
                                    <div class="wt-post-title ">
                                        <h4 class="post-title"><a href="javascript:void(0);"> Never mess with a Man</a></h4>
                                    </div>
                                    <div class="wt-post-text ">
                                        <p>There are many variations of passages of Lorem Ipsum available.</p>
                                    </div>                                                                                
                                    
                                </div>
                            </div>
                        </div>                                                                                                
                    </div>
                </div>
            </div>                                 
        </div>
    </div>   
    <!-- OUR BLOG END -->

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

    <!-- OUR TEAM START -->
    <div class="section-full p-t80 p-b50 bg-white our-team-two">
        <div class="container">
        
            <div class="section-head clearfix">
                <div class="wt-tilte-main bdr-r-3 bdr-primary bdr-solid">
                    <small class="wt-small-title">Our Experts</small>
                    <h2 class="m-b5">Our Best Team</h2>
                </div>
                <div class="title-right-detail">
                    <p>We are uncompetitor in architectural solutions Friendly neighbour there that power. Keep away Architecture who try to Ambitions people do that really great.</p>
                </div>
            </div>                
            
            <div class="section-content">
                <div class="row justify-content-center">
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="wt-team-arc2">
                            
                            <div class="wt-media">
                                <img src="{{asset('assets/images/our-team1/pic1.jpg')}}" alt="">
                                <div class="team-social-center">
                                    <ul class="team-social-icon">
                                        <li><a href="javascript:void(0);" class="fa fa-google"></a></li>
                                        <li><a href="javascript:void(0);" class="fa fa-rss"></a></li>
                                        <li><a href="javascript:void(0);" class="fa fa-facebook"></a></li>
                                        <li><a href="javascript:void(0);" class="fa fa-twitter"></a></li>
                                        <li><a href="javascript:void(0);" class="fa fa-linkedin"></a></li>                                                
                                    </ul>
                                </div>                                                
                            </div>                                   

                            <div class="wt-info bg-white p-a30">
                                <div class="team-detail  text-center">
                                    <h4 class="m-t0">Taminm Alows</h4>
                                    <p>Architect</p>
                                </div>
                            </div>
                    
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="wt-team-arc2">
                            
                            <div class="wt-media">
                                <img src="{{asset('assets/images/our-team1/pic2.jpg')}}" alt="">
                                <div class="team-social-center">
                                    <ul class="team-social-icon">
                                        <li><a href="javascript:void(0);" class="fa fa-google"></a></li>
                                        <li><a href="javascript:void(0);" class="fa fa-rss"></a></li>
                                        <li><a href="javascript:void(0);" class="fa fa-facebook"></a></li>
                                        <li><a href="javascript:void(0);" class="fa fa-twitter"></a></li>
                                        <li><a href="javascript:void(0);" class="fa fa-linkedin"></a></li> 
                                    </ul>
                                </div>
                            </div>                                   

                            <div class="wt-info bg-white p-a30">
                                <div class="team-detail  text-center">
                                    <h4 class="m-t0">Michael Evens</h4>
                                    <p>Architect</p>
                                </div>
                            </div>
                    
                        </div>
                    </div>
                    
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="wt-team-arc2">
                            
                            <div class="wt-media">
                                <img src="{{asset('assets/images/our-team1/pic3.jpg')}}" alt="">
                                <div class="team-social-center">
                                    <ul class="team-social-icon">
                                        <li><a href="javascript:void(0);" class="fa fa-google"></a></li>
                                        <li><a href="javascript:void(0);" class="fa fa-rss"></a></li>
                                        <li><a href="javascript:void(0);" class="fa fa-facebook"></a></li>
                                        <li><a href="javascript:void(0);" class="fa fa-twitter"></a></li>
                                        <li><a href="javascript:void(0);" class="fa fa-linkedin"></a></li> 
                                    </ul>
                                </div>
                            </div>                                   

                            <div class="wt-info bg-white p-a30">
                                <div class="team-detail  text-center">
                                    <h4 class="m-t0">Pamela Smith</h4>
                                    <p>Architect</p>
                                </div>
                            </div>
                    
                        </div>
                    </div>                                                        
                    
                </div>
            </div>                     
                
                        
        </div>
    </div>   
    <!-- OUR TEAM END -->  
                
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
