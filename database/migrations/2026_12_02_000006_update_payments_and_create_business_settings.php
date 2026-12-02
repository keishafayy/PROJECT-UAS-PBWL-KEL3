<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('bukti_bayar')->nullable()->change();
            $table->string('status', 30)->default('belum_bayar')->change();
            $table->string('metode')->default('Transfer (simulasi)')->after('bukti_bayar');
            $table->text('catatan_penolakan')->nullable()->after('catatan_admin');
            $table->foreignId('verified_by')->nullable()->after('catatan_penolakan')->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable()->after('verified_by');
        });

        DB::table('payments')->where('status', 'menunggu')->update(['status' => 'menunggu_verifikasi']);
        DB::table('payments')->where('status', 'valid')->update(['status' => 'lunas']);

        Schema::create('business_settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_usaha');
            $table->string('tagline')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_hp', 50)->nullable();
            $table->string('email')->nullable();
            $table->string('rekening_bank_1')->nullable();
            $table->string('rekening_bank_2')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('business_settings');

        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('verified_by');
            $table->dropColumn(['metode', 'catatan_penolakan', 'verified_at']);
        });
    }
};
