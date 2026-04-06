<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model {
    protected $guarded = [];

    // Hada houwa l-stair lli k-i-khlli l-ajwiba i-banou mli k-n-3iyto 3la Question
    public function answers() {
        return $this->hasMany(Answer::class);
    }

    public function quiz() {
        return $this->belongsTo(Quiz::class);
    }
}