<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wiki extends Model
{
    protected $fillable = ['wiki_name'];

public function wikiLabels() {
    return $this->hasMany(WikiLabel::class);
}
}
