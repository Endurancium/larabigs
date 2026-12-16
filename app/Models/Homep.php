<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Homep extends Model
{
    //
    use HasFactory;
 protected $table ='lars';

  protected $fillable=['User_id','Name', 'Gmail', 'Country','Phone','Comment','Profile'];

  public function scopeFilter($query, array $filter){

    $term = (string) ($filter['search'] ?? '');
    if($term !== ''){
        $query->where('Country', 'like','%'.$term.'%')
        ->orwhere('Gmail', 'like','%'.$term.'%')
        ->orwhere('Comment', 'like','%'.$term.'%');
    }
  }
}
