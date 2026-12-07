<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public $newcols = [
		'views_count',
		'edited_at',
	];
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->integer($this->newcols[0],false,true)->default(0);
            $table->dateTime($this->newcols[1])->nullable()->default(Carbon::now());
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            foreach ($this->newcols as $key) {
				$table->dropColumn($key);
			}
        });
    }
};
