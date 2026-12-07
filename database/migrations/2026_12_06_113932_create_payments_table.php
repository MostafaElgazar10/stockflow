
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete();

            $table->string('provider')->default('paymob');

            $table->string('payment_method');

            $table->decimal('amount', 10, 2);

            $table->string('currency', 3)->default('EGP');

            $table->string('status')->default('pending');

            $table->string('provider_order_id')->nullable()->index();

            $table->string('provider_transaction_id')->nullable()->index();

            $table->string('integration_id')->nullable();

            $table->timestamp('paid_at')->nullable();

            $table->timestamp('failed_at')->nullable();

            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
