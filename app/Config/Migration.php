<?php
namespace App\Config;

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;

abstract class Migration
{
    protected $schema;

    public function __construct()
    {
        $this->schema = Capsule::schema();
    }

    abstract public function up();
    abstract public function down();
}
