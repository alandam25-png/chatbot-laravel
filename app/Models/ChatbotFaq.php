<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatbotFaq extends Model
{
    protected $fillable = ['category', 'keywords', 'answer'];

    protected $casts = ['keywords' => 'array'];
}
