<?php

use App\Http\Controllers\WEatherController;
use App\Http\Controllers\PokemonController;
use App\Http\Controllers\GitHubController;
use App\Models\Homep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomepController;

Route::get('/welcome', function () {
    return view('welcome');
});


// Route::get('/hello', function(){
//     return response('<h1>Hello world</h1>',200)
//     ->header('Content-Type','text/plai')
//     ->header('foo','bar');
// });


Route::get('/Post/{id}', function($id){
    // dd($id);
    return response('Post '.$id);
})->where('id','[0-9]+');


// Route::get('/search', function(Request $request){
//  return($request->name.' in '.$request->state);
// })->where('request','[a-z]+');


//Homep Homepage
Route::get('/', [HomepController::class,'homepage'])->name('main.homepage');



//Single list
// Route::get('/single/{n}', function ($id) {
//     $Items=Homep::find($id);

//     if($Items){
//         return view('single',[
//         'header'=>" A Listed header",
//           'Items'=> $Items]);
//         }
//     else{
//         abort('404');
//     }    
    
// })->name('link');
          // or
Route::get('/single/{n}', [HomepController::class,'show'])->name('link')->middleware('auth');




Route::middleware('auth')->group(function(){

//To show create
Route::get('/main/create', [HomepController::class,'create']);

// To  show edit page
Route::get('/main/{Items_array}/edit', [HomepController::class,'edit'])->name('editing');

//To show project page
Route::get('/main/project',[PokemonController::class, 'project'])->name('pokemon');

    Route::middleware('throttle:10,1')->group(function(){
        //Weather update API
        Route::get('/main/team',[WEatherController::class, 'sky'])->name('team');

        //To access github API
        Route::get('/github',[GitHubController::class,'github'])->name('github');
    });
});

// To show  User Registration Form
Route::get('/main/user',[UserController::class, 'register'])->name('user.form')->middleware('guest');




             //CRUD

//To save created
Route::post('/main/homepage', [HomepController::class,'store'])->middleware('auth');

//To update edit page
Route::put('/main/{sn}/update',[HomepController::class, 'update'])->name('update')->middleware('auth');

//  To Delete
Route::delete('/main/{sn}/destroy',[HomepController::class, 'destroy'])->name('delete')->middleware('auth');

// Store User Registration
Route::post('/main/register',[UserController::class,'store'])->name('register')->middleware('throttle:10,1');

// To show Login Form
Route::get('/main/login',[UserController::class, 'loginform'])->name('login')->middleware('guest');

//Login
Route::post('/login',[UserController::class,'login'])->name('logging')->middleware('throttle:5,1');

// Logout
Route::post('/logout',[UserController::class,'logout'])->name('logout');






//Error message for invalid routes
Route::fallback(function(){
    return response('<h1>Route Invalid. Check again</h1>', 404);
}); 



// Route Conventions

// Listing
// Route::get('/teams', 'TeamController@index');

// Create
// Route::get('/teams/create', 'TeamController@create');

// Store
// Route::post('/teams/store', 'TeamController@store');

// Show
// Route::get('/teams/{id}', 'TeamController@show');

// Edit
// Route::get('/teams/{id}/edit', 'TeamController@edit');

// Update
// Route::put('/teams/{id}/update', 'TeamController@update');

// Delete
// Route::delete('/teams/{id}/delete', 'TeamController@delete');