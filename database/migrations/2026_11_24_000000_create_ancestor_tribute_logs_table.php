<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAncestorTributeLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('ancestor_tribute_logs')) {
            Schema::create('ancestor_tribute_logs', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('ancestor_id', 64)->index();
                $table->string('recitation_type', 32)->index();
                $table->unsignedSmallInteger('quantity')->default(1);
                $table->string('idempotency_key', 64)->unique();
                $table->string('ip_hash', 64)->nullable()->index();
                $table->string('user_agent', 255)->nullable();
                $table->timestamps();

                $table->index(['ancestor_id', 'recitation_type']);
                $table->index('created_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ancestor_tribute_logs');
    }
}
