<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
	public $newcols = [
		'profile_image',			// link to the image
		'profile_processed',		// if the image is local or not
		'last_login_at',			// last login date
		'followers_count',			// kinda obvious
		'notes_count',				// also obvious
		'edited_at',
	];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
		$cols = $this->newcols;

        Schema::table('users', function (Blueprint $table) use ($cols){
            $table->string($cols[0])->nullable();
            $table->boolean($cols[1])->default(false);
            $table->dateTime($cols[2])->nullable();
            $table->integer($cols[3])->default(0);
            $table->integer($cols[4])->default(0);
            $table->dateTime($cols[5])->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            foreach ($this->newcols as $key) {
				$table->dropColumn($key);
			}
        });
    }
};
