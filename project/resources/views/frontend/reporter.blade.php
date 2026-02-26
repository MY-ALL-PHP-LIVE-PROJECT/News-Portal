@extends('layouts.front')
@section('contents')
    	
		<div class="all-section" style="overflow: hidden;"><!-- All Section-->
                        <section class="team-section">
                            <div class="container">
                                <div class="row">
            @php
            $horizontal1=DB::table('users')->limit(100000)->get();
            @endphp

                               
							   @foreach($horizontal1 as $row)
							   <div class="themesBazar-4 themesBazar-m2">
                                        <div class="team-wrpp">
                                            <div class="team-image">
                                                <img src="{{asset('assets/images/admin/'.$row->photo)}}" alt="{{$row->name}}">
                                            </div>
                                            <h1 class="team-name">
                                                <a href=""> {{$row->name}}  </a>
                                            </h1>
                                            <h6 class="team-deg">
                                               {{$row->designation}}
                                            </h6>
                                        </div>
                                        
                                    </div>
									@endforeach	
									
									
									
									
									
                                    
                        <div style="text-align: center; display: ruby; margin:20px">  </div>
                                    
            
            
            
                                </div>
                                
                            
                            </div>
                        </section>
                      
                      
                
                  
                     
                    </div><!-- All Section Close -->
		
		
@endsection