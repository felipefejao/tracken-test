<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Link extends Model
{
    use HasFactory;

    protected $table = 'links';
    protected $fillable = [
        'url_full',
        'url_short',
        'active',
    ];

    public function acesso(): HasMany
    {
        return $this->hasMany(Acesso::class);
    }
}
