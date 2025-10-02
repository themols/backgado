<?php
use App\Config\Migration;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration {
    public function up()
    {
        if (!$this->schema->hasTable('roles')) {
            $this->schema->create('roles', function (Blueprint $table) {
                $table->increments('id');
                $table->string('name')->unique();
                $table->string('description')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        $this->schema->dropIfExists('roles');
    }
};
