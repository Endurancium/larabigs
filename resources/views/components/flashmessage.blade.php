@if(session()->has('status'))


    <div x-data="{show:true}" x-init="setTimeout(()=> show = false,5000)" x-show="show" class="top-2 mx-15 bg-green-300 rounded-b-lg text-md w-30 flex justify-center">
    
    
    
      <p>{{session('status')}}</p>
    

    </div>
@endif