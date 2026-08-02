<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $guarded = ['id','created_at', 'updated_at'];
    protected $fillable = ['name', 'start', 'end'];

    public function categoryQuestions()
    {
        return $this->hasMany(Question::class);
    }

     // Define the relationship to questions
     public function questions()
     {
         return $this->hasMany(Question::class, 'category_id');
     }

     public function submittedByUsers()
    {
        return $this->belongsToMany(User::class, 'category_user');
    }
 


}
