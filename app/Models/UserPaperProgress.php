<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserPaperProgress extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'current_paper_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function paper()
    {
        return $this->belongsTo(Category::class, 'current_paper_id');
    }
}
