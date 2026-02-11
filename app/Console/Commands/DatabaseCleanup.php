<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Admin;

class DatabaseCleanup extends Command
{
    protected $signature = 'security:cleanup-database {--force : Force cleanup without confirmation}';
    protected $description = 'Clean up suspicious database entries and reset compromised data';

    public function handle()
    {
        if (!$this->option('force')) {
            if (!$this->confirm('This will clean up suspicious database entries. Continue?')) {
                return 0;
            }
        }
        
        $this->info('🧹 Starting Database Cleanup...');
        
        // 1. Remove suspicious admin accounts
        $this->cleanupSuspiciousAdmins();
        
        // 2. Reset suspicious user balances
        $this->resetSuspiciousBalances();
        
        // 3. Remove suspicious transactions
        $this->cleanupSuspiciousTransactions();
        
        // 4. Reset user passwords (security measure)
        $this->resetUserPasswords();
        
        // 5. Clean up logs
        $this->cleanupLogs();
        
        $this->info('✅ Database cleanup completed!');
        
        return 0;
    }
    
    private function cleanupSuspiciousAdmins()
    {
        $this->info('🔍 Cleaning suspicious admin accounts...');
        
        // Remove recently created admins (last 24 hours)
        $recentAdmins = Admin::where('created_at', '>', now()->subDay())->get();
        
        foreach ($recentAdmins as $admin) {
            if ($this->confirm("Remove recent admin: {$admin->username}?")) {
                $admin->delete();
                $this->info("✅ Removed admin: {$admin->username}");
                Log::info("Removed suspicious admin: {$admin->username}");
            }
        }
        
        // Remove admins with suspicious usernames
        $suspiciousNames = ['admin', 'root', 'test', 'demo', 'hacker', 'backdoor'];
        $suspiciousAdmins = Admin::whereIn('username', $suspiciousNames)->get();
        
        foreach ($suspiciousAdmins as $admin) {
            if ($this->confirm("Remove suspicious admin: {$admin->username}?")) {
                $admin->delete();
                $this->info("✅ Removed suspicious admin: {$admin->username}");
            }
        }
    }
    
    private function resetSuspiciousBalances()
    {
        $this->info('💰 Resetting suspicious balances...');
        
        // Reset extremely high balances
        $highBalanceUsers = User::where('balance', '>', 100000)->get();
        
        foreach ($highBalanceUsers as $user) {
            $oldBalance = $user->balance;
            $user->balance = 0;
            $user->save();
            
            $this->warn("⚠️  Reset balance for {$user->username}: {$oldBalance} → 0");
            Log::warning("Reset suspicious balance for user {$user->username}: {$oldBalance}");
        }
    }
    
    private function cleanupSuspiciousTransactions()
    {
        $this->info('💸 Cleaning suspicious transactions...');
        
        // Remove transactions with suspicious remarks
        $suspiciousRemarks = ['hack', 'test', 'backdoor', 'admin_bonus', 'free_money'];
        
        $deletedCount = DB::table('transactions')
            ->where(function($query) use ($suspiciousRemarks) {
                foreach ($suspiciousRemarks as $remark) {
                    $query->orWhere('remark', 'like', "%{$remark}%");
                }
            })
            ->delete();
            
        $this->info("✅ Removed {$deletedCount} suspicious transactions");
        
        // Remove extremely large transactions
        $largeTransactions = DB::table('transactions')->where('amount', '>', 50000)->delete();
        $this->info("✅ Removed {$largeTransactions} large transactions");
    }
    
    private function resetUserPasswords()
    {
        if ($this->confirm('Reset all user passwords for security? (Recommended after breach)')) {
            $this->info('🔐 Resetting user passwords...');
            
            // Generate a temporary password
            $tempPassword = 'TempPass' . rand(1000, 9999);
            $hashedPassword = bcrypt($tempPassword);
            
            $updatedCount = User::query()->update(['password' => $hashedPassword]);
            
            $this->info("✅ Reset {$updatedCount} user passwords");
            $this->warn("⚠️  Temporary password: {$tempPassword}");
            $this->warn("⚠️  Users will need to reset their passwords!");
            
            Log::critical("All user passwords reset due to security breach. Temp password: {$tempPassword}");
        }
    }
    
    private function cleanupLogs()
    {
        $this->info('📝 Cleaning up old logs...');
        
        // Clean old log files
        $logPath = storage_path('logs');
        $files = glob($logPath . '/*.log');
        
        foreach ($files as $file) {
            if (filemtime($file) < strtotime('-30 days')) {
                unlink($file);
                $this->info("✅ Removed old log: " . basename($file));
            }
        }
        
        // Clean database logs
        DB::table('notification_logs')->where('created_at', '<', now()->subDays(30))->delete();
        DB::table('user_logins')->where('created_at', '<', now()->subDays(30))->delete();
        
        $this->info('✅ Cleaned up old logs');
    }
}