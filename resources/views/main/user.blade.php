<x-header_footer>
   <h1 class="flex justify-center text-xl text-bold my-2">{{'User Page'}}</h1>  

   @if($errors->any())
          <div class="">
              
              <ul class="flex flex-col bg-white text-md rounded-lg p-1 m-1">
                  @foreach($errors->all() as $error)
                  <li>{{$error}}</li>
                  @endforeach
              </ul>
              </div>
            @endif

   <x-cardcom class="flex justify-center">

    <aside class=" flex justify-center bg-gray-200 w-[50%] my-3">
      

        <form action="{{route('register')}}" method="POST" enctype="multipart/form-data" class="flex flex-col">
          @csrf 
  
        <hr>
        
        <div class="flex flex-col items-center w-full">
          

            <label for="">Name</label>
          <input type="string" name="name" placeholder="Name"  class="border rounded-lg p-1" value="{{old('name')}}">
  
          @error('name')
              <p class="text-yellow-500 text-bold text-md my-1">{{$message}}</p>
          @enderror

          <label for="">Gmail</label>
          <input type="email" name="email" placeholder="Gmail"  class="border rounded-lg p-1" value="{{old('email')}}">
  
          @error('email')
              <p class="text-yellow-500 text-bold text-md my-1">{{$message}}</p>
          @enderror
  
          
          <label for="">Password</label>
          <input type="Password" name="password" required placeholder="Pasword" required class="border rounded-lg p-1">
          <label for="">Repeat Password</label>
          <input type="Password" name="password_confirmation" placeholder="Confirm Password" required class="border rounded-lg p-1"> 

         <button type="submit" style="padding:5px;margin-bottom:5px;background-color:red;color:white;font-weight:bolder; width:50%"> 
          Proceed</button>
        </div>
        </form>
    </aside>
    </x-cardcom>
   

</x-header_footer>