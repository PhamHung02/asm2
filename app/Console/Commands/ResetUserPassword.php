<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ResetUserPassword extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:reset-password {email} {password?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset password for a user by email';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $password = $this->argument('password') ?? '123456';

        // Tìm user theo email
        $user = User::where('email', $email)->first();

        if (!$user) {
            $this->error("Không tìm thấy tài khoản với email: {$email}");
            $this->info('Bạn có muốn tạo tài khoản mới không? (y/n)');
            
            if ($this->confirm('Tạo tài khoản mới?')) {
                $name = $this->ask('Nhập tên người dùng:');
                $role = $this->choice('Chọn vai trò:', ['user', 'admin'], 'user');
                
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make($password),
                    'role' => $role,
                ]);
                
                $this->info("Đã tạo tài khoản mới thành công!");
            } else {
                return 1;
            }
        } else {
            // Cập nhật mật khẩu
            $user->update([
                'password' => Hash::make($password)
            ]);
            
            $this->info("Đã đặt lại mật khẩu thành công!");
        }

        $this->info("Email: {$email}");
        $this->info("Mật khẩu mới: {$password}");
        $this->info("Vai trò: {$user->role}");

        return 0;
    }
} 