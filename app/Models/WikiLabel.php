<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WikiLabel extends Model
{
    protected $fillable = ['wiki_id', 'label_name', 'label_active'];

    public function wiki()
    {
        return $this->belongsTo(Wiki::class);
    }
}
