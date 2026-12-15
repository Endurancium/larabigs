<x-header_footer>

<div class="p-5 mx-10 bg-gray-300">
<h1 class=" text-lg text-bold flex justify-center">Edit Page</h1>



 <aside class="signup">

    <form action="{{route('update',['sn'=>$Items['id']])}}" method="POST" enctype="multipart/form-data" class="flex flex-col">
      @csrf
      @method('PUT')
      
      <div class="text-lg">
     
      <h3 class="">Edit Form Page</h3>
  </div>
  @if($errors->any())
  <div class="">
      
      <ul class="flex flex-col bg-white text-md rounded-lg p-1 m-1">
          @foreach($errors->all() as $error)
          <li>{{$error}}</li>
          @endforeach
      </ul>
      </div>
     @endif

    <hr>
   
        
    
    <div class="flex flex-col items-center w-full">

      <label for="">Name</label>
      <input type="text" name="Name" placeholder="Name" class="border rounded-lg p-1" value="{{$Items->Name}}">

      @error('Name')
          <p class="text-yellow-500 text-bold text-md my-1">{{$message}}</p>
      @enderror
      
      <label for="">Gmail</label>
      <input type="email" name="Gmail" placeholder="Gmail"  class="border rounded-lg p-1" value="{{$Items['Gmail']}}">

      @error('Gmail')
          <p class="text-yellow-500 text-bold text-md my-1">{{$message}}</p>
      @enderror

      <label for="">Phone Number</label>
      <input type="number" name="Phone" placeholder="Phone"  class="border rounded-lg p-1" value="{{$Items->Phone}}">

      @error('Phone')
          <p class="text-yellow-500 text-bold text-md my-1"> {{$message}}</p>
      @enderror

      <label for=""> Country</label>
      <input  type="text" name="Country" placeholder="Address" class="border rounded-lg p-1" value="{{$Items->Country}}">
      @error('Country')
          <p class="text-yellow-500 text-bold text-md my-1">{{$message}}</p>
      @enderror

      <label style="display:inline">Passport Id:</label>
      <input type="file" name="profile" style="border:none;">
      @error('profile')
          <p class="text-yellow-500 text-bold text-md my-1">{{$message}}</p>
      @enderror
      @error('passport')
          <p class="text-yellow-500 text-bold text-md my-1">{{$message}}</p>
      @enderror

      <label for="">Comment</label>
      <textarea name="Comment" placeholder="Occupation" class="border rounded-lg p-1">{{ $Items->Comment }}</textarea>
      @error('Comment')
          <p class="text-yellow-500 text-bold text-md my-1">{{$message}}</p>
      @enderror

         
     <button type="submit" style="padding:5px;margin-bottom:5px;background-color:red;color:white;font-weight:bolder; width:50%"> 
      Proceed</button>
    </div>
    </form>
</aside>

</div>
</x-header_footer>