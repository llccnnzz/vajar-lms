<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Teacher;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create-admin {name} {email} {username} {password} {--json}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new admin user from superadmin';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        DB::beginTransaction();
        try {
            // Validate email uniqueness
            if (User::where('email', $this->argument('email'))->exists()) {
                return $this->outputError('Email already exists');
            }

            // Validate username uniqueness
            if (User::where('username', $this->argument('username'))->exists()) {
                return $this->outputError('Username already exists');
            }

            // Get position_id (default to 1, or you can make it dynamic)
            $positionId = DB::table('positions')->first()->id ?? 1;

            // Create teacher record FIRST (polymorphic relation)
            $teacher = Teacher::create([
                'position_id' => $positionId,
                'identity_number' => $this->argument('username'),
                'name' => $this->argument('name'),
                'gender' => 'other', // Default, can be updated by user later
                'phone_number' => '-', // Default empty
                'email' => $this->argument('email'),
                'address' => '-', // Default empty
                'year_of_entry' => date('Y'), // Current year
                'picture' => 'default.png',
                'status' => 1, // Active
            ]);

            // Create user with polymorphic relation
            $user = User::create([
                'userable_type' => Teacher::class,
                'userable_id' => $teacher->id,
                'name' => $this->argument('name'),
                'email' => $this->argument('email'),
                'username' => $this->argument('username'),
                'password' => Hash::make($this->argument('password')),
                'is_active' => true,
            ]);

            // Assign Administrator role
            $adminRole = Role::where('name', 'Administrator')->first();
            if ($adminRole) {
                $user->assignRole($adminRole);
            } else {
                DB::rollBack();
                return $this->outputError('Administrator role not found in database');
            }

            DB::commit();

            return $this->outputSuccess($user);

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->outputError($e->getMessage());
        }
    }

    /**
     * Output success response
     *
     * @param User $user
     * @return int
     */
    private function outputSuccess($user)
    {
        $data = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'username' => $user->username,
        ];

        if ($this->option('json')) {
            echo json_encode($data);
        } else {
            $this->info('Admin user created successfully!');
            $this->table(['ID', 'Name', 'Email', 'Username'], [
                [$user->id, $user->name, $user->email, $user->username]
            ]);
        }

        return 0;
    }

    /**
     * Output error response
     *
     * @param string $message
     * @return int
     */
    private function outputError($message)
    {
        if ($this->option('json')) {
            echo json_encode(['error' => $message]);
        } else {
            $this->error($message);
        }

        return 1;
    }
}
