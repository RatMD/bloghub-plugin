<?php declare(strict_types=1);

namespace RatMD\BlogHub\Classes;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

/** 
 * Match the installed Blog table, including installations upgraded from 1.x. 
 */
final class PostKey
{
    /**
     * Add a post ID column matching the installed RainLab.Blog key type.
     * @param Blueprint $table
     * @return void
     * @throws \RuntimeException If the post key type cannot be determined.
     */
    public static function add(Blueprint $table): void
    {
        $db = DB::connection();
        $name = $db->getTablePrefix().'rainlab_blog_posts';
        $type = match ($db->getDriverName()) {
            'mysql', 'mariadb' => $db->selectOne(
                "SELECT DATA_TYPE AS kind FROM information_schema.columns
                 WHERE table_schema = DATABASE() AND table_name = ? AND column_name = 'id'", [$name]
            )?->kind,
            'pgsql' => $db->selectOne(
                "SELECT data_type AS kind FROM information_schema.columns
                 WHERE table_schema = current_schema() AND table_name = ? AND column_name = 'id'", [$name]
            )?->kind,
            default => 'integer', // SQLite uses the same integer affinity for both sizes.
        };
        if ($type === 'bigint') {
            $table->unsignedBigInteger('post_id');
        } elseif (in_array($type, ['int', 'integer'], true)) {
            $table->unsignedInteger('post_id');
        } else {
            throw new \RuntimeException('Cannot determine the RainLab.Blog post key type.');
        }
    }
}
