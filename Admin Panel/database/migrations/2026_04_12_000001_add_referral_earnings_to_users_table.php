<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddReferralEarningsToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Total wallet earnings from referrals (capped, used for per-referral cap tracking)
            $table->decimal('total_ref_earning', 24, 3)->default(0)->after('ref_by');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('total_ref_earning');
        });
    }
}
