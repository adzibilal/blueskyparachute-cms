<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define resources
        $resources = [
            'company_setting',
            'service_category',
            'service',
            'team_member',
            'gallery_category',
            'gallery_image',
            'testimonial',
            'booking',
            'post_category',
            'post',
            'faq_category',
            'faq',
            'user',
            'role',
        ];

        // Define actions
        $actions = ['view', 'view_any', 'create', 'update', 'delete', 'delete_any', 'force_delete', 'force_delete_any', 'restore', 'restore_any', 'replicate'];

        // Create permissions for each resource
        foreach ($resources as $resource) {
            foreach ($actions as $action) {
                Permission::create(['name' => "{$action}_{$resource}"]);
            }
        }

        // Create additional special permissions
        Permission::create(['name' => 'view_shield::role']);
        Permission::create(['name' => 'view_any_shield::role']);
        Permission::create(['name' => 'create_shield::role']);
        Permission::create(['name' => 'update_shield::role']);
        Permission::create(['name' => 'delete_shield::role']);
        Permission::create(['name' => 'delete_any_shield::role']);

        // Create roles and assign permissions

        // Super Admin - Full access
        $superAdmin = Role::create(['name' => 'super_admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Admin - Manage all content except system settings and roles
        $admin = Role::create(['name' => 'admin']);
        $adminPermissions = Permission::where(function ($query) {
            $query->where('name', 'not like', '%_role')
                  ->where('name', 'not like', '%company_setting%')
                  ->where('name', 'not like', '%shield::role%');
        })->pluck('name');
        $admin->givePermissionTo($adminPermissions);

        // Editor - Create and edit content (cannot delete)
        $editor = Role::create(['name' => 'editor']);
        $editorResources = ['service', 'team_member', 'gallery_image', 'testimonial', 'post', 'faq'];
        $editorActions = ['view', 'view_any', 'create', 'update'];
        
        foreach ($editorResources as $resource) {
            foreach ($editorActions as $action) {
                $editor->givePermissionTo("{$action}_{$resource}");
            }
        }
        
        // Also give view access to categories
        $editor->givePermissionTo([
            'view_service_category',
            'view_any_service_category',
            'view_post_category',
            'view_any_post_category',
            'view_gallery_category',
            'view_any_gallery_category',
            'view_faq_category',
            'view_any_faq_category',
        ]);

        // Viewer - Read-only access
        $viewer = Role::create(['name' => 'viewer']);
        $viewerPermissions = Permission::where('name', 'like', 'view%')->pluck('name');
        $viewer->givePermissionTo($viewerPermissions);

        $this->command->info('Roles and permissions created successfully!');
    }
}
