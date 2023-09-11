<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddColumnsToUserVideosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('user_videos', function (Blueprint $table) {
            $table->string('dish')->after('video_path');
            $table->text('diet')->after('dish');
            $table->text('meal')->after('diet');
            $table->text('cuisine')->after('meal');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {        
        Schema::table('user_videos', function (Blueprint $table) {
            $table->dropColumn(['dish','diet','meal','cuisine']);
        });
    }
}
