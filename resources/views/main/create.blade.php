
<x-header_footer>
<x-cardcom  class=" mx-10  pt-12 bg-gray-500">
<div class="contain">
   
 
    <div class="Userly"> 
  
     <aside class="signup">
      <form action="/main/homepage" method="POST" enctype="multipart/form-data" class="flex flex-col">
        @csrf
        
        <div class="text-lg">
       <img src="{{asset('images/alexander-shatov-niUkImZcSP8-unsplash.jpg')}}" class="rounded-full" alt="Img" height="70px">
        <h3 class="">REGISTRATION FORM</h3>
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
        <label for="">User_id</label>
        <input type="text" name="User_id" placeholder=" id" class="w-full border rounded-lg p-1" value="{{old('User_id')}}" >

        @error('User_id')
            <p class="text-yellow-500 text-bold text-md my-1">{{$message}}</p>
        @enderror

        <label for="">Name</label>
        <input type="text" name="Name" placeholder="Name" class="border rounded-lg p-1" value="{{old('Name')}}">

        @error('Name')
            <p class="text-yellow-500 text-bold text-md my-1">{{$message}}</p>
        @enderror
        <label for="">Gmail</label>
        <input type="email" name="Gmail" placeholder="Gmail"  class="border rounded-lg p-1" value="{{old('Gmail')}}">

        @error('Gmail')
            <p class="text-yellow-500 text-bold text-md my-1">{{$message}}</p>
        @enderror

        <label for="">Phone Number</label>
        <input type="number" name="Phone" placeholder="Phone"  class="border rounded-lg p-1" value="{{old('Phone')}}">

        @error('Phone')
            <p class="text-yellow-500 text-bold text-md my-1"> {{$message}}</p>
        @enderror

        <label for=""> Country</label>
        <input  type="text" name="Country" placeholder="Address" class="border rounded-lg p-1" value="{{old('Country')}}">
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
        <input type="text" name="Comment" placeholder="Occupation" class="border rounded-lg p-1" value="{{old('Comment')}}">
        @error('Comment')
            <p class="text-yellow-500 text-bold text-md my-1">{{$message}}</p>
        @enderror

        {{-- <label for="">Marital status</label>
        <input type="text" name="mstatus" placeholder="Marital Status" class="border rounded-lg p-1">
  
        <div class="select">
        <label>Select Designation</label>
          <select name="Desig">
               <option value="Admin">Admin</option>
               <option value="User">User</option>
           </select>
        </div>
  
         <label >Sub-unit:</label>
         <span class="d-flex" id="sub">
                                       <label>Sound(Audio)</label>
                                       <input id="1" type="Radio" name="subu">
                                       <label>  Utility</label>
                                       <input id="2" type="radio" name="subu">
                                       <label>  Telecast</label>
                                       <input id="3" type="radio" name="subu">
           </span>
        
         
  
        
        
         <label style="display:inline">Passport Id:</label>
        <input type="file" name="passport" style="border:none;display:inline">
  
        
        <input type="date" name="dob" placeholder="Date of birth(year is optional)"  class="border rounded-lg p-1">
         <label ><strong> Date of birth(year is optional)</strong></label>
       
  
           <!-- <label >Occupation:</label> -->
            
  
            <!-- <label >Marital Status:</label>-->
           
  
        <input type="password" name="FirstPassword" required placeholder="Password" required class="border rounded-lg p-1">
        <input type="password" name="SecondPassword" placeholder="Confirm Password" required class="border rounded-lg p-1"> --}}
       <button type="submit" style="padding:5px;margin-bottom:5px;background-color:red;color:white;font-weight:bolder; width:50%"> 
        Proceed</button>
      </div>
      </form>
  </aside>
     
      </div>
    
  
      </div>

    </x-cardcom>

</x-header_footer>