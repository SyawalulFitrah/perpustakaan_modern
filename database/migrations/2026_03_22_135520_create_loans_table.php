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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
        // Menghubungkan ke tabel books dan members
        $table->foreignId('book_id')->constrained('books')->onDelete('cascade');
        $table->foreignId('member_id')->constrained('members')->onDelete('cascade');

        $table->date('loan_date');      // Tanggal Pinjam
        $table->date('return_date');    // Tenggat Kembali (Deadline)
        $table->date('actual_return_date')->nullable(); // Tanggal pas dibalikin beneran

        $table->enum('status', ['dipinjam', 'kembali'])->default('dipinjam');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
