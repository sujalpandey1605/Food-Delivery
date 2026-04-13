<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReferralEarningsTable extends Migration
{
    public function up()
    {
        Schema::create('referral_earnings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('referrer_user_id');   // who referred
            $table->unsignedBigInteger('referred_user_id');   // who was referred
            $table->unsignedBigInteger('order_id');            // which order triggered earning
            $table->decimal('order_amount', 24, 3)->default(0);
            $table->decimal('commission_percent', 8, 2)->default(10); // % used at time of earning
            $table->decimal('earned_amount', 24, 3)->default(0);      // actual credited amount
            $table->decimal('cap_amount', 24, 3)->default(1000);       // cap used at time of earning
            $table->string('status', 50)->default('credited');        // credited / capped (hit cap)
            $table->timestamps();

            $table->foreign('referrer_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('referred_user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');

            $table->index('referrer_user_id');
            $table->index('referred_user_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('referral_earnings');
    }
}
