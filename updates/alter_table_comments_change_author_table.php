<?php namespace RatMD\BlogHub\Updates;

use Schema;
use October\Rain\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;
use System\Classes\PluginManager;

/**
 * AlterTableCommentsChangeAuthorTable Migration
 */
class AlterTableCommentsChangeAuthorTable extends Migration
{

    /**
     * Allow comments without an author table.
     * @return void
     */
    public function up()
    {
        if (!PluginManager::instance()->hasPlugin('RainLab.Blog')) {
            return;
        }

        Schema::table('ratmd_bloghub_comments', function (Blueprint $table) {
            $table->string('author_table', 255)->nullable()->change();
        });
    }

    /**
     * Leave the nullable author table column unchanged on rollback.
     * @return void
     */
    public function down()
    {
        // ...
    }

}
