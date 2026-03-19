<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchHistory extends Model
{
    // SearchHistory.php
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
