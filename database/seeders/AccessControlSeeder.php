<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AccessControlSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            ['key' => 'users.manage', 'title' => 'مدیریت کاربران و دسترسی‌ها', 'group' => 'مدیریت'],
            ['key' => 'projects.view', 'title' => 'مشاهده پروژه‌ها', 'group' => 'پروژه‌ها'],
            ['key' => 'projects.manage', 'title' => 'مدیریت پروژه‌ها', 'group' => 'پروژه‌ها'],
            ['key' => 'employees.view', 'title' => 'مشاهده پرسنل', 'group' => 'پرسنل'],
            ['key' => 'employees.manage', 'title' => 'مدیریت پرسنل', 'group' => 'پرسنل'],
            ['key' => 'worklogs.view', 'title' => 'مشاهده کارکرد', 'group' => 'کارکرد'],
            ['key' => 'worklogs.manage', 'title' => 'مدیریت کارکرد', 'group' => 'کارکرد'],
            ['key' => 'salaries.view', 'title' => 'مشاهده حقوق', 'group' => 'حقوق'],
            ['key' => 'salaries.manage', 'title' => 'مدیریت حقوق و پرداخت‌ها', 'group' => 'حقوق'],
            ['key' => 'warehouse.view', 'title' => 'مشاهده انبار', 'group' => 'انبار'],
            ['key' => 'warehouse.manage', 'title' => 'مدیریت انبار', 'group' => 'انبار'],
            ['key' => 'financial.view', 'title' => 'مشاهده مالی', 'group' => 'مالی'],
            ['key' => 'financial.manage', 'title' => 'مدیریت مالی', 'group' => 'مالی'],
            ['key' => 'reports.view', 'title' => 'مشاهده گزارش‌ها', 'group' => 'گزارش‌ها'],
        ];

        foreach ($permissions as $permission) {
            Permission::updateOrCreate(['key' => $permission['key']], $permission);
        }

        $allPermissions = Permission::pluck('id');
        $roles = [
            'admin' => ['title' => 'مدیر سیستم', 'description' => 'دسترسی کامل به همه بخش‌ها', 'permissions' => $allPermissions],
            'hr_manager' => ['title' => 'مدیر منابع انسانی', 'description' => 'مدیریت پرسنل و کارکرد', 'permissions' => Permission::whereIn('key', ['employees.view', 'employees.manage', 'worklogs.view', 'worklogs.manage'])->pluck('id')],
            'payroll_viewer' => ['title' => 'مشاهده‌گر حقوق', 'description' => 'مشاهده حقوق کارمندهای مجاز', 'permissions' => Permission::whereIn('key', ['salaries.view'])->pluck('id')],
            'worklog_manager' => ['title' => 'مدیر کارکرد', 'description' => 'ثبت و مدیریت کارکرد کارمندهای مجاز', 'permissions' => Permission::whereIn('key', ['worklogs.view', 'worklogs.manage'])->pluck('id')],
            'warehouse_manager' => ['title' => 'مدیر انبار', 'description' => 'مدیریت انبار', 'permissions' => Permission::whereIn('key', ['warehouse.view', 'warehouse.manage'])->pluck('id')],
            'accountant' => ['title' => 'حسابدار', 'description' => 'مدیریت مالی و مشاهده حقوق', 'permissions' => Permission::whereIn('key', ['financial.view', 'financial.manage', 'salaries.view'])->pluck('id')],
            'report_viewer' => ['title' => 'مشاهده‌گر گزارش‌ها', 'description' => 'مشاهده گزارش‌های مدیریتی', 'permissions' => Permission::whereIn('key', ['reports.view'])->pluck('id')],
        ];

        foreach ($roles as $name => $data) {
            $role = Role::updateOrCreate(
                ['name' => $name],
                ['title' => $data['title'], 'description' => $data['description'], 'is_system' => $name === 'admin']
            );
            $role->permissions()->sync($data['permissions']);
        }

        $firstUser = User::orderBy('id')->first();
        if ($firstUser && !$firstUser->roles()->exists()) {
            $firstUser->roles()->sync([Role::where('name', 'admin')->value('id')]);
        }
    }
}
