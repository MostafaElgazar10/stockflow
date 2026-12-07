<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cart items: the customer's selected color and size
        Schema::table('cart_items', function (Blueprint $table) {

            if (!Schema::hasColumn('cart_items', 'color_id')) {
                $table->foreignId('color_id')->nullable()->after('product_id')
                      ->constrained()->nullOnDelete();
            }

            if (!Schema::hasColumn('cart_items', 'size_id')) {
                $table->foreignId('size_id')->nullable()->after('color_id')
                      ->constrained()->nullOnDelete();
            }
        });

        // Order items: text copies saved at order time
        Schema::table('order_items', function (Blueprint $table) {

            if (!Schema::hasColumn('order_items', 'color_name')) {
                $table->string('color_name')->nullable()->after('product_name');
            }

            if (!Schema::hasColumn('order_items', 'size_name')) {
                $table->string('size_name')->nullable()->after('color_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cart_items', function (Blueprint $table) {

            if (Schema::hasColumn('cart_items', 'color_id')) {
                $table->dropConstrainedForeignId('color_id');
            }

            if (Schema::hasColumn('cart_items', 'size_id')) {
                $table->dropConstrainedForeignId('size_id');
            }
        });

        Schema::table('order_items', function (Blueprint $table) {

            if (Schema::hasColumn('order_items', 'color_name')) {
                $table->dropColumn('color_name');
            }

            if (Schema::hasColumn('order_items', 'size_name')) {
                $table->dropColumn('size_name');
            }
        });
    }
};