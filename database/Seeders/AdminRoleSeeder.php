<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Everest\Models\AdminRole;

class AdminRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $roles = [
            [
                'name' => 'Administrator',
                'description' => 'Has all permissions without exception',
                'color' => '#ef4444', // Red
                'permissions' => [
                    'overview.read',
                    'settings.read', 'settings.update',
                    'activity.read',
                    'api.read', 'api.create', 'api.delete',
                    'auth.read', 'auth.create', 'auth.update', 'auth.delete',
                    'tickets.read', 'tickets.create', 'tickets.update', 'tickets.delete', 'tickets.message',
                    'ai.read', 'ai.update',
                    'webhooks.read', 'webhooks.update',
                    'alerts.read', 'alerts.update',
                    'theme.read', 'theme.update',
                    'links.read', 'links.create', 'links.update', 'links.delete',
                    'databases.read', 'databases.create', 'databases.update', 'databases.delete',
                    'nodes.read', 'nodes.create', 'nodes.update', 'nodes.delete',
                    'servers.read', 'servers.create', 'servers.update', 'servers.delete',
                    'server-presets.read', 'server-presets.create', 'server-presets.update', 'server-presets.delete',
                    'users.read', 'users.create', 'users.update', 'users.delete',
                    'roles.read', 'roles.create', 'roles.update', 'roles.delete',
                    'nests.read', 'nests.create', 'nests.update', 'nests.delete',
                    'eggs.read', 'eggs.create', 'eggs.update', 'eggs.delete', 'eggs.import', 'eggs.export',
                    'mounts.read', 'mounts.create', 'mounts.update', 'mounts.delete',
                ],
                'sort_id' => 1,
            ],
            [
                'name' => 'System Administrator',
                'description' => 'Responsible for infrastructure, servers, and databases',
                'color' => '#3b82f6', // Blue
                'permissions' => [
                    'overview.read', 'activity.read',
                    'nodes.read', 'nodes.create', 'nodes.update', 'nodes.delete',
                    'nests.read', 'nests.create', 'nests.update', 'nests.delete',
                    'eggs.read', 'eggs.create', 'eggs.update', 'eggs.delete', 'eggs.import', 'eggs.export',
                    'databases.read', 'databases.create', 'databases.update', 'databases.delete',
                    'mounts.read', 'mounts.create', 'mounts.update', 'mounts.delete',
                    'servers.read', 'servers.create', 'servers.update', 'servers.delete',
                ],
                'sort_id' => 2,
            ],
            [
                'name' => 'Support Manager',
                'description' => 'Manage support team, tickets, and users',
                'color' => '#10b981', // Emerald
                'permissions' => [
                    'overview.read', 'activity.read',
                    'tickets.read', 'tickets.create', 'tickets.update', 'tickets.delete', 'tickets.message',
                    'users.read', 'users.create', 'users.update',
                    'servers.read', 'servers.update',
                ],
                'sort_id' => 3,
            ],
            [
                'name' => 'Support Agent',
                'description' => 'Reply to tickets and help clients',
                'color' => '#34d399', // Light Emerald
                'permissions' => [
                    'overview.read',
                    'tickets.read', 'tickets.update', 'tickets.message',
                    'users.read',
                    'servers.read',
                ],
                'sort_id' => 4,
            ],
            [
                'name' => 'Junior Support',
                'description' => 'Limited permissions for replying to tickets',
                'color' => '#a7f3d0', // Pale Emerald
                'permissions' => [
                    'overview.read',
                    'tickets.read', 'tickets.message',
                ],
                'sort_id' => 5,
            ],
            [
                'name' => 'Community & UI Manager',
                'description' => 'Manage alerts, theme, and links',
                'color' => '#f59e0b', // Amber
                'permissions' => [
                    'overview.read',
                    'theme.read', 'theme.update',
                    'alerts.read', 'alerts.update',
                    'links.read', 'links.create', 'links.update', 'links.delete',
                    'webhooks.read', 'webhooks.update',
                ],
                'sort_id' => 6,
            ],
            [
                'name' => 'API & Developer',
                'description' => 'Manage API, AI integrations, and Webhooks',
                'color' => '#8b5cf6', // Violet
                'permissions' => [
                    'overview.read',
                    'api.read', 'api.create', 'api.delete',
                    'ai.read', 'ai.update',
                    'webhooks.read', 'webhooks.update',
                    'eggs.read',
                ],
                'sort_id' => 7,
            ],
            [
                'name' => 'Server Moderator',
                'description' => 'Monitor servers and user activity, and suspend violators',
                'color' => '#6366f1', // Indigo
                'permissions' => [
                    'overview.read', 'activity.read',
                    'users.read',
                    'servers.read', 'servers.update',
                ],
                'sort_id' => 8,
            ],
            [
                'name' => 'Security Auditor',
                'description' => 'Read-only access to all sections for auditing and reviewing',
                'color' => '#64748b', // Slate
                'permissions' => [
                    'overview.read', 'settings.read', 'activity.read', 'api.read', 'auth.read',
                    'tickets.read', 'ai.read', 'webhooks.read', 'alerts.read', 'theme.read',
                    'links.read', 'databases.read', 'nodes.read', 'servers.read', 'server-presets.read',
                    'users.read', 'roles.read', 'nests.read', 'eggs.read', 'mounts.read',
                ],
                'sort_id' => 9,
            ],
            [
                'name' => 'Auth & Security Manager',
                'description' => 'Manage login methods, authentication, and security settings',
                'color' => '#ec4899', // Pink
                'permissions' => [
                    'overview.read', 'activity.read',
                    'auth.read', 'auth.create', 'auth.update', 'auth.delete',
                    'users.read', 'users.update',
                    'settings.read',
                ],
                'sort_id' => 10,
            ],
        ];

        foreach ($roles as $role) {
            AdminRole::updateOrCreate(
                ['name' => $role['name']],
                [
                    'description' => $role['description'],
                    'color' => $role['color'],
                    'permissions' => $role['permissions'],
                    'sort_id' => $role['sort_id'],
                ]
            );
        }
    }
}
