<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Homep extends Model
{
    //
    use HasFactory;
 protected $table ='lars';

  protected $fillable=['User_id','Name', 'Gmail', 'Country','Phone','Comment','profile'];

  public function scopeFilter($query, array $filter){

    if($filter['search'] ?? false){
        $query->where('Country', 'like','%'. request('search').'%')
        ->orwhere('Gmail', 'like','%'. request('search').'%')
        ->orwhere('Comment', 'like','%'. request('search').'%');
    }
  }
}
