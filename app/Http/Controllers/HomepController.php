<?php

namespace App\Http\Controllers;

use App\Models\Homep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;



class HomepController extends Controller
{
    // For entire Items
    public function homepage(Request $request){
        // dd();
        return view('main.homepage', [
            'header'=>"Listed headers",
            'Items'=> Homep::latest()->filter(request(['search']))->paginate(6)
        ]);

    }
    //For single Item
    public function show(Homep $n){

        return view('main.single',[
            'header'=>" A Listed header",
              'Items'=> $n]);
    }


    //For Team
    public function Team(){

        return view('main.team'
              );
    }
     

    //Show create form
    public function create(){
        return view('main.create');
    }

    //To store data
    public function store(Request $request){
        
        $formfields = $request->validate(
            [
                'User_id'=>'required',
                'Name'=>'required|string|unique:lars,Name',
                'Gmail'=>'required|email|unique:lars,Gmail',
                'Country'=>'required|string|unique:lars,Country',
                'Phone'=>'required|integer|unique:lars,Phone',
                'Comment'=>'required|string|unique:lars,Comment',
                'profile' =>'nullable|image|mimes:jpg,jpeg,png',
            ]
            );
              
            $formfields= $request->only(['Name','Gmail','Country','Phone','Comment','User_id']);
            
            if($request->hasFile('profile')) {
             $formfields['profile'] = $request->file('profile')->store('profiles','public');  
            }
            //  dd($formfields);
           Homep::create($formfields);
            // session::flash('status','Booking order accepted');
            
            return redirect(route('main.homepage'))->with('status','Booking order accepted');
            

// 
           
        }

       public function edit(Homep $Items_array) {
        
        return view('main.edit',['Items'=> $Items_array]);
       } 

    public function update(Homep $sn, Request $request) {
    
        $formfields = $request->validate(
            [
                
                'Name'=>'sometimes|string|unique:lars,Name',
                'Gmail'=>'nullable|email|unique:lars,Gmail' ,
                'Country'=>'nullable|string|unique:lars,Country' ,
                'Phone'=>'nullable|integer|unique:lars,Phone' ,
                'Comment'=>'nullable|string|unique:lars,Comment' ,
                'profile' =>'nullable|image|mimes:jpg,jpeg,png',
            ]
            );
            //  $formfields= $request->only(['Name','Gmail','Country','Phone','Comment','User_id']);
            
            if($request->hasFile('profile')) {
             $formfields['profile'] = $request->file('profile')->store('profiles','public');  
            }
           
           $sn->update($formfields);
            // session::flash('status','Booking order accepted');
            
            return redirect(route('main.homepage'))->with('status','Booking order Updated');
    }

    
    public function destroy(Homep $sn){
        // dd($sn);
        $sn->delete();
        return redirect(route('main.homepage'))->with('status','Booking order deleted');
    }
       
}
