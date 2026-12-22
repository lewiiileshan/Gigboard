<?php
namespace App\Models;

use App\Core\Database;

/** Public skills and work details for freelancer accounts. */
class FreelancerProfile
{
    public static function find(int $userId): ?array
    {
        return Database::one(
            'SELECT u.id, u.name, u.phone, u.email, u.created_at,
                    p.bio, p.skills, p.hourly_rate, p.portfolio_url
             FROM users u
             LEFT JOIN freelancer_profiles p ON p.user_id = u.id
             WHERE u.id = ? AND u.role = ?',
            [$userId, 'freelancer']
        );
    }

    public static function forEdit(int $userId): ?array
    {
        return Database::one('SELECT * FROM freelancer_profiles WHERE user_id = ?', [$userId]);
    }

    public static function save(int $userId, array $profile): void
    {
        $existing = Database::one('SELECT user_id FROM freelancer_profiles WHERE user_id = ?', [$userId]);
        if ($existing) {
            Database::run(
                'UPDATE freelancer_profiles SET bio = ?, skills = ?, hourly_rate = ?, portfolio_url = ? WHERE user_id = ?',
                [$profile['bio'], $profile['skills'], $profile['hourly_rate'], $profile['portfolio_url'], $userId]
            );
            return;
        }

        Database::run(
            'INSERT INTO freelancer_profiles (user_id, bio, skills, hourly_rate, portfolio_url) VALUES (?, ?, ?, ?, ?)',
            [$userId, $profile['bio'], $profile['skills'], $profile['hourly_rate'], $profile['portfolio_url']]
        );
    }
}
