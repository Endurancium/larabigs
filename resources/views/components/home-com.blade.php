
    <!-- Life is available only in the present moment. - Thich Nhat Hanh -->

    @props(['Item'])

 <x-cardcom >
           
        
    <form action="" method="post" class="col-md-4 col-lg-3">

 <div class="border-white flex flex-row justify-around items-center p-2 my-1 bg-gray-100 border-radius-lg">


   <div >
    <img src="{{$Item->profile ? asset('storage/' .$Item->profile) : asset('images/logo.jpeg')}}" alt="Profile" class="border rounded-lg" srcset="">
    </div>

   <div class="">
     <h4 class="mb-3 text-lg"><u>{{$Item['Name']}}</u></h4>
    <ul>
     <li class="mb-2 text-s">Home Address: {{$Item["Country"]}}</li>
     <li class="mb-2 text-s">Email Address: {{$Item["Gmail"]}}</li>
     <li class="mb-2 text-s">Phone Number: {{$Item["Phone"]}}</li>
     <input type="hidden" name="r" value="<?php echo $Item["User_id"]?>">

   </ul>
     
   </div>
    
 </div>
   </form>
 <aside>
 <a href="{{ route('link',['n'=>$Item['id']]) }}">
   <input type="button" class="px-4 py-2 rounded bg-green-600 text-white 
    hover:bg-blue-700 
    focus:outline-none focus:ring-2 focus:ring-green-400 
    active:bg-green-800" value="Visit">

   </a> 

   
  <form action="{{route('delete',['sn'=>$Item->id])}}" method="POST" >
    @csrf
    @method('DELETE')
   <button type="submit" class="m-0 px-4 py-2 rounded border border-gray-300 text-blue-700 hover:bg-blue-300" >Delete</button>
   </form>  
</aside>

{{-- <a href="{{ route('link',['n'=>$Item['id']]) }}">

<h3>{{"Mr ".$Item['Name']." is from ".$Item['Country']." with clearance level of ".$Item['User_id']}}
</a> 
</h3> 
<h6 class="mb-3 text-sm">{{$Item["Name"]}}</h6>
<p>{{$Item['Comment']}}</p>  --}}


 </x-cardcom>
