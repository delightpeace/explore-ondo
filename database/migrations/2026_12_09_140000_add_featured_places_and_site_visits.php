<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('places', function (Blueprint $table): void {
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedSmallInteger('featured_order')->default(0);
        });

        DB::table('places')->orderBy('id')->limit(6)->pluck('id')->each(
            function (int $placeId, int $index): void {
                DB::table('places')->where('id', $placeId)->update([
                    'is_featured' => true,
                    'featured_order' => $index + 1,
                ]);
            }
        );

        Schema::create('site_visits', function (Blueprint $table): void {
            $table->id();
            $table->char('visitor_key', 64)->index();
            $table->string('path', 255);
            $table->foreignId('place_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamp('created_at')->useCurrent()->index();
            $table->index(['place_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_visits');

        Schema::table('places', function (Blueprint $table): void {
            $table->dropIndex(['is_featured']);
            $table->dropColumn(['is_featured', 'featured_order']);
        });
    }
};
