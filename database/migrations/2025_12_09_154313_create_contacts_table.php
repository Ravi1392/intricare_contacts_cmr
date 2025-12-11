<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContactsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id(); // id int(11) auto increment
            $table->string('name', 255);
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('profile_file', 255)->nullable();
            $table->string('additional_file', 255)->nullable();

            $table->boolean('is_merged')->default(false);
            $table->unsignedBigInteger('merged_to_contact_id')->nullable();
            $table->foreign('merged_to_contact_id')->references('id')->on('contacts')->onDelete('set null');

            $table->timestamps();
            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contacts');
    }
}
