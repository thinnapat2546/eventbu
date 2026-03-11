<?php
namespace App\Core;

class Permission {
    public static function matrix(): array {
        return [
            'admin' => [
                'users.view','users.create','users.edit','users.reset_password','users.toggle',
                'equipment.view','equipment.create','equipment.edit','equipment.delete','equipment.restore',
                'audit.view','reports.export','barcode.print','settings.view','settings.edit','notifications.send'
            ],
            'staff' => [
                'equipment.view','equipment.edit','audit.view','reports.export','barcode.print'
            ],
            'store' => [
                'equipment.view','equipment.edit','barcode.print','reports.export'
            ],
            'advisor' => [
                'reports.export'
            ],
            'borrower' => [],
        ];
    }

    public static function can(string $ability): bool {
        $role = Auth::role();
        if (!$role) return false;
        $abilities = self::matrix()[$role] ?? [];
        return in_array($ability, $abilities, true);
    }

    public static function require(string $ability): void {
        if (!self::can($ability)) {
            http_response_code(403);
            die('403 Forbidden');
        }
    }
}
