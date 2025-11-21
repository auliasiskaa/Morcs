<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateNotificationsTable extends Migration
{
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->morphs('notifiable'); // Ini akan membuat kolom notifiable_id dan notifiable_type
            $table->string('type'); // Tipe notifikasi
            $table->string('data'); // Data notifikasi dalam format JSON
            $table->timestamp('read_at')->nullable(); // Waktu dibaca
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('notifications');
    }
}