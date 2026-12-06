<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->enum('role', ['staff', 'customer'])->default('customer')->after('password');
            $t->string('phone')->nullable();
            $t->text('address')->nullable();
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id(); $t->string('name')->unique(); $t->string('description')->nullable(); $t->timestamps();
        });
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->string('name'); $t->text('description')->nullable();
            $t->unsignedInteger('price'); $t->unsignedInteger('stock')->default(0);
            $t->string('image')->nullable(); $t->boolean('is_best_seller')->default(false);
            $t->timestamps();
        });
        Schema::create('cafe_tables', function (Blueprint $t) {
            $t->id(); $t->string('number')->unique(); $t->string('token', 40)->unique(); $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id(); $t->string('code')->unique();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // null = tamu
            $t->string('customer_name'); $t->string('customer_phone');
            $t->enum('order_type', ['dine_in', 'takeaway'])->default('dine_in');
            $t->foreignId('table_id')->nullable()->constrained('cafe_tables')->nullOnDelete();
            $t->unsignedInteger('total')->default(0);
            $t->enum('payment_method', ['cash', 'transfer', 'qris']);
            $t->enum('status', ['pending', 'processing', 'ready', 'completed', 'cancelled'])->default('pending');
            $t->text('note')->nullable(); $t->timestamps();
        });
        Schema::create('order_details', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('product_name');
            $t->unsignedInteger('qty'); $t->unsignedInteger('price'); $t->unsignedInteger('subtotal');
            $t->timestamps();
        });
        Schema::create('cart_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('qty')->default(1);
            $t->unique(['user_id', 'product_id']); $t->timestamps();
        });
        Schema::create('cafe_profiles', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->text('description')->nullable(); $t->text('address')->nullable();
            $t->string('opening_hours')->nullable(); $t->string('phone')->nullable();
            $t->string('email')->nullable(); $t->string('instagram')->nullable(); $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['cafe_profiles', 'cart_items', 'order_details', 'orders', 'cafe_tables', 'products', 'categories'] as $t) Schema::dropIfExists($t);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'phone', 'address']));
    }
};
