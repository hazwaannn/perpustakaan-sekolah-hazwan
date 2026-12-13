<?php

use App\Support\CeritaBuku;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->text('cerita')->nullable()->after('sampul');
        });

        // Isi data lama tanpa menghapus catatan peminjaman yang sudah ada.
        foreach (CeritaBuku::DAFTAR as $kodeBuku => $cerita) {
            DB::table('buku')
                ->where('kode_buku', $kodeBuku)
                ->whereNull('cerita')
                ->update(['cerita' => $cerita]);
        }
    }

    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn('cerita');
        });
    }
};
