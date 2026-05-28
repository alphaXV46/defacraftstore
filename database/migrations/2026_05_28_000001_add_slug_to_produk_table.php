<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->string('slug')->nullable()->after('nama');
        });

        // Populate slugs for existing products
        $produks = DB::table('produk')->get();
        foreach ($produks as $p) {
            $slug = Str::slug($p->nama);
            $originalSlug = $slug;
            $count = 1;
            while (DB::table('produk')->where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }
            DB::table('produk')->where('id', $p->id)->update(['slug' => $slug]);
        }

        Schema::table('produk', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
