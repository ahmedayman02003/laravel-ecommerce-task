<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up(): void
{
    Schema::create('customers', function (Blueprint $table) {
        $table->id();
        $table->string('customerName');  // اسم العميل [cite: 12]
        $table->string('customerEmail'); // إيميل العميل [cite: 13]
        $table->integer('customerPhone'); // رقم الهاتف [cite: 14]
        $table->string('customerCity');  // المدينة [cite: 15]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
