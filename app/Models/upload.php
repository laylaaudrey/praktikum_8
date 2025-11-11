<?php
namespace App\Models;
use illuminate\Database\Eloquent\Model;

class upload extends Model
{
    protected $fillable = ['filename', 'filepath', 'user_id'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
