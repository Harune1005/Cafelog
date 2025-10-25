<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Follow extends Model
{
    use HasFactory;

    // followsテーブルには created_at, updated_at が不要なら
    public $timestamps = false;

    // フォローする側のユーザー
    public function follower()
    {
        return $this->belongsTo(User::class, 'follower_id');
    }

    // フォローされる側のユーザー
    public function following()
    {
        return $this->belongsTo(User::class, 'following_id');
    }
}
