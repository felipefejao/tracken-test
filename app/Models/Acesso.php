<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acesso extends Model
{
    protected $fillable = ['link_id', 'user_agent', 'ip'];

    public function link()
    {
        return $this->belongsTo(Link::class);
    }
}
