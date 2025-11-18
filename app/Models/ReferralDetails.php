<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReferralDetails extends Model
{
    protected $table = 'referral_details';
    protected $fillable = [
        'referrer_id',
        'referred_id',
        'reward_status',
    ];

        public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    public function referred()
    {
        return $this->belongsTo(User::class, 'referred_id');
    }
}
