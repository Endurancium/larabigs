<?php

namespace App\Http\Controllers;

use App\Models\Homep;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


class HomepController extends Controller
{
    // For entire Items
    public function homepage(Request $request){
        // dd();
        return view('main.homepage', [
            'header'=>"Listed headers",
            'Items'=> Homep::latest()->scopeFilter(request(['search']))->paginate(6)
        ]);

    }
    //For single Item
    public function show(Homep $n){
        $this->authorizeOwnership($n);

        return view('main.single',[
            'header'=>" A Listed header",
              'Items'=> $n]);
    }

    //Show create form
    public function create(){
        return view('main.create');
    }

    //To store data
    public function store(Request $request){
        
        $formfields = $request->validate(
            [
                'Name'=>'required|string',
                'Gmail'=>'required|email|unique:lars,Gmail',
                'Country'=>'required|string',
                'Phone'=>'required|string',
                'Comment'=>'required|string',
                'profile' =>'nullable|image|mimes:jpg,jpeg,png',
            ]
            );
              
            $formfields = $request->only(['Name','Gmail','Country','Phone','Comment']);
            $formfields['User_id'] = $request->user()->id;
            
            if($request->hasFile('profile')) {
             $formfields['Profile'] = $request->file('profile')->store('profiles','public');
            }
            //  dd($formfields);
           Homep::create($formfields);
            // session::flash('status','Booking order accepted');
            
            return redirect(route('main.homepage'))->with('status','Booking order accepted');
            

// 
           
        }

       public function edit(Homep $Items_array) {
        $this->authorizeOwnership($Items_array);
        
        return view('main.edit',['Items'=> $Items_array]);
       } 

    public function update(Homep $sn, Request $request) {
        $this->authorizeOwnership($sn);
    
        $formfields = $request->validate(
            [
                'Name'=>'sometimes|string',
                'Gmail'=>['nullable', 'email', Rule::unique('lars', 'Gmail')->ignore($sn->id)],
                'Country'=>'nullable|string',
                'Phone'=>'nullable|string',
                'Comment'=>'nullable|string',
                'profile' =>'nullable|image|mimes:jpg,jpeg,png',
            ]
            );
            //  $formfields= $request->only(['Name','Gmail','Country','Phone','Comment','User_id']);
            
            if($request->hasFile('profile')) {
             $formfields['Profile'] = $request->file('profile')->store('profiles','public');
            }
           
           $sn->update($formfields);
            // session::flash('status','Booking order accepted');
            
            return redirect(route('main.homepage'))->with('status','Booking order Updated');
    }

    
    public function destroy(Homep $sn){
        // dd($sn);
        $this->authorizeOwnership($sn);
        $sn->delete();
        return redirect(route('main.homepage'))->with('status','Booking order deleted');
    }
       
    private function authorizeOwnership(Homep $item): void
    {
        abort_unless((string) $item->User_id === (string) auth()->id(), 403);
    }
}
