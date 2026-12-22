<?php
namespace App\Models;

use App\Core\Database;

/** Payment status and references are records only; this model never moves funds. */
class Payment
{
    private const SELECT = 'SELECT p.id, p.gig_id, p.amount, p.status, p.reference, p.updated_at,
                                   g.title, g.client_id, c.name AS client_name,
                                   a.freelancer_id, f.name AS freelancer_name
                            FROM payments p
                            JOIN gigs g ON g.id = p.gig_id
                            JOIN users c ON c.id = g.client_id
                            JOIN applications a ON a.gig_id = g.id AND a.status = \'accepted\'
                            JOIN users f ON f.id = a.freelancer_id';

    public static function forUser(int $userId): array
    {
        return Database::all(
            self::SELECT . ' WHERE g.client_id = ? OR a.freelancer_id = ? ORDER BY p.updated_at DESC, p.id DESC',
            [$userId, $userId]
        );
    }

    public static function find(int $id): ?array
    {
        return Database::one(self::SELECT . ' WHERE p.id = ?', [$id]);
    }

    public static function transition(int $id, string $from, string $to, ?string $reference = null): bool
    {
        return Database::run(
            'UPDATE payments SET status = ?, reference = COALESCE(?, reference), updated_at = CURRENT_TIMESTAMP
             WHERE id = ? AND status = ?',
            [$to, $reference, $id, $from]
        )->rowCount() === 1;
    }
}
