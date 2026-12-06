<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('points')->default(0)->after('role');
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->integer('reward_points_earned')->default(0)->after('grand_total');
            $table->integer('points_redeemed')->default(0)->after('reward_points_earned');
            $table->decimal('points_discount', 12, 2)->default(0)->after('points_redeemed');
            $table->string('redeemed_reward_name')->nullable()->after('points_discount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['reward_points_earned', 'points_redeemed', 'points_discount', 'redeemed_reward_name']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('points');
        });
    }
};
