<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Staging got these through migrations that were never committed, so the
     * production database never had them even though the code uses them.
     * Definitions match staging. Every step is guarded, so it only adds what
     * is missing and never changes or deletes existing data.
     */
    public function up(): void
    {
        $this->addColumn('vouchers', 'is_public', fn (Blueprint $t) => $t->boolean('is_public')->default(true), 'is_active');
        $this->addColumn('vouchers', 'market_id', fn (Blueprint $t) => $t->foreignId('market_id')->nullable()->constrained('markets')->nullOnDelete());
        $this->addColumn('customers', 'id_skipped', fn (Blueprint $t) => $t->boolean('id_skipped')->default(false));
        $this->addColumn('customer_devices', 'fcm_token', fn (Blueprint $t) => $t->text('fcm_token')->nullable(), 'platform');
        $this->addColumn('orders', 'invoice_pdf_path', fn (Blueprint $t) => $t->string('invoice_pdf_path')->nullable(), 'invoice_series_number');
        $this->addColumn('cart_items', 'is_addon', fn (Blueprint $t) => $t->boolean('is_addon')->default(false), 'cart_recipe_bundle_id');
        $this->addColumn('order_items', 'is_addon', fn (Blueprint $t) => $t->boolean('is_addon')->default(false), 'order_recipe_bundle_id');

        if (! Schema::hasTable('item_images')) {
            Schema::create('item_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
                $table->string('image_path');
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();

                $table->index(['item_id', 'sort_order']);
            });
        }

        if (! Schema::hasTable('recipe_addons')) {
            Schema::create('recipe_addons', function (Blueprint $table) {
                $table->id();
                $table->foreignId('recipe_id')->constrained('recipes')->cascadeOnDelete();
                $table->foreignId('item_id')->constrained('items');
                $table->decimal('quantity', 10, 3);
                $table->foreignId('unit_id')->constrained('units');
                $table->string('note')->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }
    }

    // Nothing to undo: these may predate this migration on staging.
    public function down(): void {}

    private function addColumn(string $table, string $column, callable $define, ?string $after = null): void
    {
        if (Schema::hasColumn($table, $column)) {
            return;
        }

        Schema::table($table, function (Blueprint $t) use ($table, $define, $after) {
            $col = $define($t);
            if ($after && Schema::hasColumn($table, $after)) {
                $col->after($after);
            }
        });
    }
};
