@php
	$seo=DB::table('seotools')->first();
@endphp
<!DOCTYPE html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Creative Design">
    @yield('meta')
		<title>{{ $gs->title }}</title>
    <link rel="shortcut icon" href="{{asset('assets/images/'.$gs->favicon)}}" type="image/x-icon">

    <!-- Css Link Start    -->
    <!-- <link rel="stylesheet" href="assets/css/all.min.css"> -->
    <link rel="stylesheet" href="{{asset('assets/frontend/assets/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/assets/css/line-awesome.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/assets/css/stellarnav.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/assets/css/jquery-ui.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/assets/css/gallery5.html')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/assets/css/magnific-popup.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/assets/css/owl.carousel.min.css')}}">
     <link rel="stylesheet" href="{{asset('assets/frontend/assets/css/responsive.css')}}">
     <link rel="stylesheet" href="{{asset('assets/frontend/assets/css/slick.css')}}">
     <link rel="stylesheet" href="{{asset('assets/frontend/assets/css/all.css')}}">
    <link rel="stylesheet" href="{{asset('assets/frontend/style.css')}}">

    
    	 {!!$gs->adsense_code!!}
		  {!!$gs->search_console!!}
	{!! $seo->google_analytics !!}
    
    

<style> 

.menu-section {
	background: {{$gs->theme_color}};
	-webkit-box-shadow: 0 0 6px rgba(0,0,0,0.3);
	box-shadow: 0 2px 3px rgba(0,0,0,0.3);
	margin-bottom: 15px;
	position: relative;
}

.scroll3-left {
	position: absolute;
	width: auto;
	padding: 9px 20px 9px 10px;
	font-size: 17px;
	background-color: {{$gs->theme_color}};
	color: #fff;
	font-weight: 400;
	line-height: 24px;
	    z-index: 99;
}

#recentPopular-tab .nav-link.active {
	color: #fff;
	background: {{$gs->theme_color}};
	border-top: 3px solid {{$gs->footer_color}};
}

.creativeDesign_cat02 a {
	color: #fff;
	font-weight: 400;
	font-size: 18px;
	text-decoration: none;
	position: relative;
	display: inline-block;
	background: {{$gs->theme_color}};
	padding: 10px 10px;
}

.creativeDesign_cat02 > a::after {
	left: 100%;
	height: 0;
	width: 7px;
	position: absolute;
	top: 0;
	content: "";
	pointer-events: none;
	margin-left: 0;
	margin-top: 0;
	border-top: 44px solid {{$gs->theme_color}};
	border-right: 8px solid transparent;
}

.sitebar-catWrpp {
	box-shadow: 0 0 10px #efefef;
	padding: 5px;
	border: 4px solid {{$gs->theme_color}};
	margin-bottom: 13px;
	border-radius: 5px;
	background: #f6fafd;
}

.sectionNews-active .owl-dots button {
    margin: 0 2px;
    padding: 3px !important;
    transition: .8s all;
    background: {{$gs->theme_color}} !important;
    outline: inherit;
}

.live_title {
	text-align: left;
	position: relative;
	padding-left: 13px;
	background: {{$gs->theme_color}};
	margin-bottom: 3px;
	border-left: 5px solid {{$gs->footer_color}};
}

.creativeDesign_cat03 {
	background: #0335670f;
	padding: 10px 6px 12px;
	border-left: 4px solid {{$gs->footer_color}};
	margin-bottom: 10px;
	line-height: 22px;
}

.creativeDesign_facebook {
	background: #0335670f;
	padding: 10px 6px;
	font-size: 20px;
	color: #000;
	border-left: 4px solid {{$gs->footer_color}};
	margin-bottom: 10px;
	
}

.creativeDesign_cat01 {
	border-top: 2px solid {{$gs->theme_color}};
	border-bottom: 2px solid #ddd;
	padding: 9px 6px 11px;
	margin-bottom: 10px;
	line-height: 15px;
}

.section-four {
	background: {{$gs->copyright_color}};
	margin: 0 0 30px;
}

.footer-area {
	background: {{$gs->copyright_color}};
	padding: 40px 0 20px;
	margin-top: 40px;
}

.stellarnav.dark .active {
	background: {{$gs->footer_color}};
}
.stellarnav.dark li a:hover {
	background: {{$gs->footer_color}};
	color: #fff;
}

.stellarnav.dark ul ul {
	background: {{$gs->theme_color}};
}
.footer-title {
	color: #fff;
	font-size: 20px;
	padding-bottom: 11px;
	position: relative;
	border-bottom: 1px solid {{$gs->footer_color}};
	margin-bottom: 22px;
}

.footer-menu2 ul > li > a {
	display: inline-block;
	border: 1px solid {{$gs->footer_color}};
	padding: 6px 15px;
	transition: .8s all;
}
#recentPopular-tab .nav-link {
	display: block;
	color: #000D39;
	padding: 10px 10px;
	text-decoration: none;
	transition: color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out;
	text-align: center;
	background: #ddd;
	border-top: 3px solid {{$gs->theme_color}};
	font-size: 17px;
	margin: 0;
}

.creativeDesign_cat03 > span > a {
	background: transparent;
	font-size: 18px;
	padding: 4px 7px;
	color: {{$gs->theme_color}};
}

.creativeDesign_cat02 > span > a {
	background:transparent;
	font-size: 18px;
	padding: 4px 7px;
	color: {{$gs->theme_color}};
}
.more_news a {
	display: inline-block;
	color: {{$gs->theme_color}};
	font-size: 15px;
	padding: 6px 20px;
	border-radius: 50px;
	font-weight: 500;
	transition: .5s all;
	margin-top: 2px;
	text-decoration: none;
}

.creativeDesign_cat01 > span > a {
	background: #F5F5F5;
	font-size: 18px;
	padding: 4px 7px;
	color: {{$gs->theme_color}};
}

</style> 











</head>



<body>
           
<script src="https://bangla.plus/scripts/bangladatetoday.min.js"></script>
<script>dateToday('date-today', 'bangla');</script>
           
<script>
                        setInterval(displayTime, 1000);

function displayTime() {

    const timeNow = new Date();

    let hoursOfDay = timeNow.getHours();
    let minutes = timeNow.getMinutes();
    let seconds = timeNow.getSeconds();
    let weekDay = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"]
    let today = weekDay[timeNow.getDay()];
    let months = timeNow.toLocaleString("default", {
        month: "long"
    });
    let year = timeNow.getFullYear();
    let period = "AM";

    if (hoursOfDay > 12) {
        hoursOfDay-= 12;
        period = "PM";
    }

    if (hoursOfDay === 0) {
        hoursOfDay = 12;
        period = "AM";
    }

    hoursOfDay = hoursOfDay < 10 ? "0" + hoursOfDay : hoursOfDay;
    minutes = minutes < 10 ? "0" + minutes : minutes;
    seconds = seconds < 10 ? "0" + seconds : seconds;

    let time = hoursOfDay + ":" + minutes + ":" + seconds + " " + period;

   document.getElementById('Clock').innerHTML = time ;
    
    var chars = {'1':'১','2':'২','3':'৩','4':'৪','5':'৫','6':'৬','7':'৭','8':'৮','9':'৯','0':'০','A':'এ','P':'পি','M':'এম'};
    let str = document.getElementById("Clock").innerHTML; 
    let res = str.replace(/[1234567890AMP]/g, m => chars[m]);
    document.getElementById("Clock").innerHTML = res;

}
displayTime();

                        </script>
                     

   

    


    <!-- Header Part-->
    @include('partial.front.header')
    <!-- Header Part End-->
   

    



  
     <!--Content of each page-->
    @yield('contents')
	<!--Content of each page end-->
                                           


                        
                            

                       
                        
                        
        
        
                
       
	<!-- Footer Area Start -->
	@include('partial.front.footer')
	<!-- Footer Area End -->














  

                                           


                        
                            

                       
                        
                        
        
        
                
       
 
             
            
          
    

<div id="fb-root"></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/en_US/sdk.js#xfbml=1&version=v21.0&appId=1716117305495236"></script>
        <script src="{{asset('assets/frontend/assets/js/jquery-3.6.0.min.js')}}"></script>
        <script src="{{asset('assets/frontend/assets/js/bootstrap.min.js')}}"></script>
        <script src="{{asset('assets/frontend/assets/js/bootstrap.bundle.min.js')}}"></script>
        <script src="{{asset('assets/frontend/assets/js/stellarnav.min.js')}}"></script>
        <script src="{{asset('assets/frontend/assets/js/owl.carousel.min.js')}}"></script>
        <script src="{{asset('assets/frontend/assets/js/jquery.magnific-popup.min.js')}}"></script>
        <script src="{{asset('assets/frontend/assets/js/jquery-ui.js')}}"></script>
        <script src="{{asset('assets/frontend/assets/js/lazyload.min.js')}}"></script>
        <script src="{{asset('assets/frontend/assets/js/slick.min.js')}}"></script>
        <script src="{{asset('assets/frontend/assets/js/main.js')}}"></script>
    </body>
</html>
