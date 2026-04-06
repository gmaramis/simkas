<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Spatie\Permission\Models\Permission;

abstract class TestCase extends BaseTestCase
{
    protected function ensurePermissionsExistForWeb(array $permissionNames): void
    {
        collect($permissionNames)->each(function (string $name): void {
            Permission::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        });
    }
}
