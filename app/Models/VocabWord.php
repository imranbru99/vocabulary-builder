<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VocabWord extends Model
{
    protected $table = 'vocab_words';

    protected $fillable = ['word', 'gloss', 'example', 'said_aloud'];

    protected $casts = ['said_aloud' => 'boolean'];
}
