<?php declare(strict_types=1);

namespace RatMD\BlogHub\Updates;

use Schema;
use Illuminate\Database\Schema\Blueprint;
use October\Rain\Database\Updates\Migration;
use System\Classes\PluginManager;

/**
 * CreateVisitorsTable Migration
 */
class CreateVisitorsTable extends Migration
{

    /**
     * Create the table for visitor records.
     * @return void
     */
    public function up()
    {
        if (!PluginManager::instance()->hasPlugin('RainLab.Blog')) {
            return;
        }

        Schema::create('ratmd_bloghub_visitors', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->increments('id');
            $table->string('user', 64);
            $table->text('posts')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Drop the visitor table.
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ratmd_bloghub_visitors');
    }

}
