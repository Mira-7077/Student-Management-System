<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Student extends Model
{
  use HasFactory , SoftDeletes;
    
    public $timestamps =true;
    protected $fillable = [
         
        'user_id',
        'student_name',
        'student_course',
        'phone',
        'dob',
        'gender',
        'semester',
        'roll_no',
        'address',
        'photo',
        'created_at',
        'updated_at'

    ];

    protected $casts = [
        'dob'=> 'date',
        'created_at'=>'datetime',
        'updated_at'=> 'datetime',  
      ]; 
      public function user() : BelongsTo
      {
        return $this->belongsTo(User::class,'user_id','id');
      }
}
