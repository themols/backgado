<?php
use App\Config\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration {
    public function up()
    {
        if (!$this->schema->hasTable('users')) {
            $this->schema->create('users', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name');
                $table->string('email', 191)->unique();
                $table->string('password');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        $this->schema->dropIfExists('users');
    }
};
