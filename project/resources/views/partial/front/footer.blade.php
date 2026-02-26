                   <!--=======================
                        creativeDesign_Footer_section_Start
                    ==========================-->    

                            
            <footer class="footer-area">
                <div class="container">
                    <div class="footerMenu-content">
                        

                          
                        <div class="footerMenu-wrpp">
                            <ul>
							
							 @foreach ($categories as $category)
                                                                <li><a href="{{ route('frontend.category',$category->slug)}}" > {{$category->title}} </a></li>
																@endforeach 
																
                                                                 <li><a href="{{ URL::to('/reporter') }}" > প্রতিনিধির তালিকা </a></li>
																 <li><a href="{{ URL::to('/photo') }}" > ফটোগ্যালারী </a></li>
                                  

                            </ul>                    
                                         
                    </div>

                      

                         
                    <div class="editorial_content">
                        <div class="row">
                            <div class="col-lg-4 col-md-4">
                                                                <h3 class="footer-title">
                                সম্পাদকীয় :
                                </h3>
                                                                <div class="footer-contentLeft">
                                    <p align="left">সম্পাদক ও প্রকাশক : {{ $gs->prokashok }}</p><p align="left">নির্বাহী সম্পাদক : {{ $gs->sompadok }}<br></p><p align="left">বার্তা সম্পাদক : {{ $gs->barta_sompadok }}</p><p align="left"><br></p>
                                </div>
                            </div>
    
                            <div class="col-lg-4 col-md-4">
                                                                <h3 class="footer-title">
                                অফিস :
                                </h3>
                                                                <div class="footer-contentRight">
                                    <p align="left">অফিস : {{ $gs->adress }}</p><p align="left">ইমেইল : {{ $gs->email }}</p><p align="left">মোবাইল : {{ $gs->phone }}<br></p>
                                </div>
                            </div>
    
                            <div class="col-lg-4 col-md-4">                        
                            
                                                                <h3 class="footer-title">
                                    ফুটার মেনু
                                </h3>
                                                                <div class="footer-menu2">
                                    <ul>
									
									
									
                                    @if (!auth()->user())																				
                                    <li><a href="{{ route('front.LogReg') }}" >লগইন</a></li>     
                                     @endif
									@if (auth()->user())
									     @php
											 $data = auth()->user();
										 @endphp									 
                                       <li><a href="{{ route('user.dashboard') }}" >সাংবাদিক প্যানেল</a></li>
                                     @endif	
							     @php
                                    $footer_menus = \App\Models\Page::where('placement','footer')->where('status',1)->get();
                                @endphp
								                                                       @foreach ($footer_menus as $menu)
                                                                                        <li><a href="{{ route('dynamic.page',$menu->slug)}}" >{{ $menu->title }}</a></li>
                                                                                        @endforeach
                                                 
                                                                
                                </ul>                
                                
                            </div>
    
    
    
    
                        </div>
                        <div class="copy_right_section">
                            <div class="row">
                                <div class="col-lg-6 col-md-6">
                                    <div class="copy-right">
                                         {!! $gs->copyright_text !!}
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6">
                                    <div class="design-developed">
                                   সকল কারিগরী সহযোগিতায়  <a href="https://www.creativedesign.com.bd/" target="_blank" title="Elitedesign.com.bd"> ক্রিয়েটিভ ডিজাইন </a>
                                </div>
                                </div>
                            </div>
                        </div>
                        <a href="#" class="scrollToTop"><i class="las la-long-arrow-alt-up"></i></a>
    
                        </div>
                    </div>  
            </footer>     
                                        
    
            
             <div class="footer-scrool">
                <div class="footer-scrool-1">
                    <span> নোটিশ </span>
                </div>
                 

                 

                

                <div class="footer-scrool-2">
                     

                    <marquee direction = "left" scrollamount="5px" onmouseover="this.stop()" onmouseout="this.start()"> 


                        <a href="#">
                    <i class="lar la-dot-circle"></i> {{ $gs->notice_text }}</a>
        
                    </marquee>
                </div>


            </div>