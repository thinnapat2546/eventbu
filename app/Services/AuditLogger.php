<?php
namespace App\Services;

use App\Core\Auth;
use PDO;

class AuditLogger {
    public function __construct(private PDO $pdo) {}

    public function log(string $action, string $entityType, ?int $entityId = null, array $meta = []): void {
        $stmt = $this->pdo->prepare(
            'INSERT INTO audit_logs (user_id, user_name, action, entity_type, entity_id, meta_json, created_at)
             VALUES (:user_id, :user_name, :action, :entity_type, :entity_id, :meta_json, :created_at)'
        );
        $stmt->execute([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()['name'] ?? 'system',
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'meta_json' => json_encode($meta, JSON_UNESCAPED_UNICODE),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
