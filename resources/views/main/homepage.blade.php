
{{-- @extends('Superview.header_footer')

@section('page_body') --}}

<x-header_footer >

  <x-flashmessage />

@include('Superview._search')

@include('Superview._hero');
    
{{-- Testing the models  from homep1.php --}}

{{-- @if ($header==false)
<p>Awaiting input</p>
    
@else


@foreach($Items as $Item)

<h3>{{$Item['sn']."."}}

    <a href="{{ route('link',['n'=>$Item['sn']]) }}">.</a> 
    {{$Item['desig']}}

    </h3> 
  

<p>{{$Item['desc']}}</p>
@endforeach    
  
@endif--}}

{{-- Testing the models  from homep.php--}}



 

    <h1 class="text-2xl mx-2 mb-1">BooKings</h1>     
   
  
    <div class="card lg:grid lg:grid-cols-2 gap-4 space-y-4 md:space-y-0 mx-4">
      
       @foreach($Items as $Item) 

       <x-home-com :Item=$Item/>
       
       
       @endforeach 
    <div class="mt-5 p-5">
      {{ $Items->links() }}
    </div>   


    </div>
        <hr class='horizontal black-700 p-4'>
        <hr class="horizontal dark p-1">
    <div class=" flex row m-1 p-1">
      <div class="col-lg-3">
        Lorem ipsum dolor sit amet, consectetur adipisicing elit. Velit, eligendi, quod amet vel non nisi veniam a provident facere odit similique ullam repudiandae. Voluptas beatae expedita animi similique saepe minus!
      </div>
      <div class="col-lg-3">
        Lorem, ipsum dolor sit amet consectetur adipisicing elit. Eos accusamus minima similique eligendi, asperiores eaque fugiat magnam praesentium voluptatem a repellat porro dolores incidunt recusandae quod voluptas nesciunt explicabo. Corrupti!
      </div>
     <div class="col-lg-3">
        Lorem ipsum dolor sit amet consectetur adipisicing elit. Sunt modi libero harum perspiciatis itaque ab nostrum molestiae ipsam velit ipsa, blanditiis ipsum magni recusandae aperiam fugit exercitationem temporibus at numquam.
      </div>

    </div>
  
   
    
        
        <hr class="horizontal dark p-1">
        

      

    {{-- <a href="{{ route('link',['n'=>$Item['id']]) }}">
      
      <h3>{{"Mr ".$Item['Name']." is from ".$Item['Country']." with clearance level of ".$Item['User_id']}}
    </a> 
     </h3> 
        <p>{{$Item['Comment']}}</p> --}}


      
      

   
  


{{-- The opration only executes when the logical condition is false --}}
{{-- @unless (count($Items)>0)

<p><em>{{$header}}</em> loading </p>

@else
<p>There are {{count($Items)}}<strong> items</strong> available</p>

@endunless --}}

    </x-header_footer >
{{-- @endsection --}}

