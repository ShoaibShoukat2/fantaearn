<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Withdrawal extends Model
{
    protected $casts = [];

    // Safe accessor that won't break on errors
    public function getWithdrawInformationAttribute($value)
    {
        // Return null for empty values
        if (empty($value) || $value === null || $value === '') {
            return null;
        }

        // If already an object/array, return as is
        if (is_object($value) || is_array($value)) {
            return $value;
        }

        // If not a string, return null
        if (!is_string($value)) {
            return null;
        }

        // Try to decrypt and decode
        try {
            $decrypted = decrypt($value);
            $decoded = json_decode($decrypted);
            return $decoded;
        } catch (\Throwable $e) {
            // Silently fail and try direct decode
        }

        // Try direct JSON decode
        try {
            $decoded = json_decode($value);
            return $decoded;
        } catch (\Throwable $e) {
            // Silently fail
        }

        // Return null if everything fails
        return null;
    }

    // Safe mutator
    public function setWithdrawInformationAttribute($value)
    {
        if ($value === null) {
            $this->attributes['withdraw_information'] = null;
            return;
        }

        if (is_array($value) || is_object($value)) {
            $this->attributes['withdraw_information'] = json_encode($value);
        } else {
            $this->attributes['withdraw_information'] = $value;
        }
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function method()
    {
        return $this->belongsTo(WithdrawMethod::class, 'method_id');
    }

    public function statusBadge(): Attribute
    {
        return new Attribute(
            get:fn () => $this->badgeData(),
        );
    }

    public function badgeData(){
        $html = '';
        if($this->status == 2){
            $html = '<span class="badge badge--warning">'.trans('Pending').'</span>';
        }elseif($this->status == 1){
            $html = '<span><span class="badge badge--success">'.trans('Approved').'</span><br>'.diffForHumans($this->updated_at).'</span>';
        }elseif($this->status == 3){
            $html = '<span><span class="badge badge--danger">'.trans('Rejected').'</span><br>'.diffForHumans($this->updated_at).'</span>';
        }
        return $html;
    }

    public function scopePending($query)
    {
        return $query->where('status', 2);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 1);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 3);
    }
}
