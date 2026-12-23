<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class MesaPartesRoleSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $deskPermissionNames = [
            'ViewAny:VirtualDeskRequest',
            'View:VirtualDeskRequest',
            'Update:VirtualDeskRequest',
        ];
        $availablePermissionNames = [
            'DeleteAny:VirtualDeskRequest',
            'ViewAny:Announcement',
            'View:Announcement',
            'Create:Announcement',
            'Update:Announcement',
            'Delete:Announcement',
            'DeleteAny:Announcement',
            'Restore:Announcement',
            'ForceDelete:Announcement',
            'ViewAny:ContentPage',
            'View:ContentPage',
            'Create:ContentPage',
            'Update:ContentPage',
            'Delete:ContentPage',
            'DeleteAny:ContentPage',
            'Restore:ContentPage',
            'ForceDelete:ContentPage',
            'ViewAny:StudentAchievement',
            'View:StudentAchievement',
            'Create:StudentAchievement',
            'Update:StudentAchievement',
            'Delete:StudentAchievement',
            'DeleteAny:StudentAchievement',
            'Restore:StudentAchievement',
            'ForceDelete:StudentAchievement',
        ];

        collect([...$deskPermissionNames, ...$availablePermissionNames])
            ->each(fn (string $name) => Permission::findOrCreate($name, 'web'));

        $deskPermissions = collect($deskPermissionNames)
            ->map(fn (string $name): Permission => Permission::findOrCreate($name, 'web'));

        Role::findOrCreate('mesa_partes', 'web')->syncPermissions($deskPermissions);

        $superAdminRole = Role::findOrCreate('super_admin', 'web');
        User::query()
            ->where('email', 'soporte@jesal.edu.pe')
            ->first()
            ?->assignRole($superAdminRole);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
