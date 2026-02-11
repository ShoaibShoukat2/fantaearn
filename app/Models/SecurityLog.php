<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SecurityLog extends Model
{
    protected $fillable = [
        'user_id',
        'admin_id',
        'action',
        'description',
        'ip_address',
        'user_agent',
        'risk_level',
        'additional_data'
    ];

    protected $casts = [
        'additional_data' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Log a security event
     */
    public static function logEvent($action, $description, $riskLevel = 'low', $additionalData = [])
    {
        $log = new self();
        $log->action = $action;
        $log->description = $description;
        $log->ip_address = request()->ip();
        $log->user_agent = request()->userAgent();
        $log->risk_level = $riskLevel;
        $log->additional_data = $additionalData;

        // Set user_id if user is authenticated
        if (auth()->check()) {
            $log->user_id = auth()->id();
        }

        // Set admin_id if admin is authenticated
        if (auth()->guard('admin')->check()) {
            $log->admin_id = auth()->guard('admin')->id();
        }

        $log->save();
        return $log;
    }

    /**
     * Get high-risk events
     */
    public static function getHighRiskEvents($days = 7)
    {
        return self::whereIn('risk_level', ['high', 'critical'])
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get events for a specific user
     */
    public static function getUserEvents($userId, $days = 30)
    {
        return self::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at', 'desc')
            ->get();
    }
}
