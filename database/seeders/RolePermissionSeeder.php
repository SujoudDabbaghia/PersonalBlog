<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // User Permissions     
            'create post',
            'update post',
            'delete post',
            'create comment',
            'update comment',
            'delete comment',

            // Admin Permissions 
            'manage users',
            'manage posts',      
            'manage comments',
            'manage categories',   
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(
                ['name' => $perm, 'guard_name' => 'web']
            );
        }
        
        // Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        $adminRole->givePermissionTo(Permission::all()); 
        
        $userRole->givePermissionTo([
            'create post',
            'update post',
            'delete post',
            'create comment',
            'update comment',
            'delete comment',
        ]);
    }
}
