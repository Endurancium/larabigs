<x-header_footer>
    <h1 class="flex justify-start text-xl text-bold my-2">{{'Login Into Your Account'}}</h1>  
    
    <x-cardcom class="flex justify-center">
        

     <aside class=" flex justify-center bg-gray-200 w-[50%] my-3">
        @if($errors->any())
                <div class="bg-yellow text-lg">
                    
                    <ul class="flex flex-col bg-white text-md rounded-lg p-1 m-1">
                        @foreach($errors->all() as $error)
                        <li>{{$error}}</li>
                        @endforeach
                    </ul>
                    </div>
                    @endif

         <form action="{{route('logging')}}" method="POST" enctype="multipart/form-data" class="flex flex-col">
           @csrf 

         <div class="flex flex-col items-center w-full">
           
              
           <label for="">Gmail</label>
           <input type="email" name="email" placeholder="your email"  class="border rounded-lg p-1" value="{{old('email')}}">
   
           @error('email')
               <p class="text-yellow-500 text-bold text-md my-1">{{$message}}</p>
           @enderror
   
            <label for="">Password</label>
           <input type="password" name="password" required placeholder="Password" class="border rounded-lg p-1 m-1">

           @error('password')
           <p class="text-yellow-500 text-bold text-md my-1">{{$message}}</p>
       @enderror
 
          <button type="submit" style="padding:5px;margin-bottom:5px;background-color:red;color:white;font-weight:bolder; width:70%"> 
           Proceed</button>
         </div>
         </form>
     </aside>
     </x-cardcom>
    
 
 </x-header_footer>