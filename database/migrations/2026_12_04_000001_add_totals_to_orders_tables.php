<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->decimal('total', 12, 2)->default(0)->after('date');
        });

        Schema::table('sales_orders', function (Blueprint $table) {
            $table->decimal('total', 12, 2)->default(0)->after('date');
        });

        DB::statement('update purchase_orders set total = coalesce((select sum(quantity * unit_price) from purchase_items where purchase_items.purchase_order_id = purchase_orders.id), 0)');
        DB::statement('update sales_orders set total = coalesce((select sum(quantity * price) from sales_items where sales_items.sales_order_id = sales_orders.id), 0)');
    }

    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn('total');
        });

        Schema::table('sales_orders', function (Blueprint $table) {
            $table->dropColumn('total');
        });
    }
};
