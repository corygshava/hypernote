<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class views extends Model
{
    protected $fillable = [
		'user_id',
		'post_id',
	];

	public function mypost() : BelongsTo {
		return $this->belongsTo(Posts::class,'post_id', 'id');
	}
	public function myuser() : BelongsTo {
		return $this->belongsTo(User::class,'user_id', 'id');
	}
}
