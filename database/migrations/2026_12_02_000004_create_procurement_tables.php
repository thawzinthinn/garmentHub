<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rfqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->string('rfq_number', 50);
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('rfq_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->dateTime('request_date');
            $table->date('required_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['business_id', 'rfq_number'], 'rfqs_business_number_unique');
            $table->index(
                ['business_id', 'rfq_status_id', 'request_date'],
                'rfqs_business_status_date_index'
            );
        });

        Schema::create('rfq_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rfq_id')
                ->constrained('rfqs')
                ->cascadeOnDelete();
            $table->foreignId('material_catalog_id')
                ->constrained('material_catalog')
                ->restrictOnDelete();
            $table->decimal('requested_quantity', 15, 3);
            $table->foreignId('measurement_unit_id')
                ->constrained('measurement_units')
                ->restrictOnDelete();
            $table->text('specifications')->nullable();
            $table->timestamps();

            $table->unique(['rfq_id', 'material_catalog_id'], 'rfq_items_rfq_catalog_unique');
        });

        Schema::create('rfq_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rfq_id')
                ->constrained('rfqs')
                ->cascadeOnDelete();
            $table->foreignId('supplier_profile_id')
                ->constrained('supplier_profiles')
                ->restrictOnDelete();
            $table->foreignId('response_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->dateTime('sent_at')->nullable();
            $table->dateTime('responded_at')->nullable();
            $table->timestamps();

            $table->unique(['rfq_id', 'supplier_profile_id'], 'rfq_recipients_rfq_supplier_unique');
        });

        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rfq_recipient_id')
                ->unique()
                ->constrained('rfq_recipients')
                ->cascadeOnDelete();
            $table->string('quotation_number', 50)->unique();
            $table->foreignId('quotation_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->date('valid_until')->nullable();
            $table->text('notes')->nullable();
            $table->dateTime('submitted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('quotation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quotation_id')
                ->constrained('quotations')
                ->cascadeOnDelete();
            $table->foreignId('rfq_item_id')
                ->constrained('rfq_items')
                ->restrictOnDelete();
            $table->decimal('unit_price', 15, 2);
            $table->decimal('offered_quantity', 15, 3);
            $table->foreignId('measurement_unit_id')
                ->constrained('measurement_units')
                ->restrictOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(
                ['quotation_id', 'rfq_item_id'],
                'quotation_items_quotation_rfq_item_unique'
            );
        });

        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')
                ->constrained('businesses')
                ->restrictOnDelete();
            $table->foreignId('supplier_profile_id')
                ->constrained('supplier_profiles')
                ->restrictOnDelete();
            $table->foreignId('quotation_id')
                ->constrained('quotations')
                ->restrictOnDelete();
            $table->string('po_number', 50);
            $table->foreignId('order_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->date('order_date');
            $table->date('expected_delivery_date')->nullable();
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();
            $table->timestamps();

            $table->unique(['business_id', 'po_number'], 'purchase_orders_business_number_unique');
            $table->index(
                ['business_id', 'order_status_id', 'order_date'],
                'purchase_orders_business_status_date_index'
            );
        });

        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')
                ->constrained('purchase_orders')
                ->cascadeOnDelete();
            $table->foreignId('raw_material_id')
                ->constrained('raw_materials')
                ->restrictOnDelete();
            $table->foreignId('quotation_item_id')
                ->constrained('quotation_items')
                ->restrictOnDelete();
            $table->decimal('ordered_quantity', 15, 3);
            $table->foreignId('measurement_unit_id')
                ->constrained('measurement_units')
                ->restrictOnDelete();
            $table->decimal('unit_price', 15, 2);
            $table->decimal('line_total', 15, 2);
            $table->timestamps();

            $table->unique(
                ['purchase_order_id', 'quotation_item_id'],
                'po_items_order_quotation_item_unique'
            );
            $table->index(
                ['purchase_order_id', 'raw_material_id'],
                'po_items_order_material_index'
            );
        });

        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')
                ->constrained('purchase_orders')
                ->cascadeOnDelete();
            $table->string('shipment_number', 50);
            $table->foreignId('shipment_status_id')
                ->constrained('master_data_items')
                ->restrictOnDelete();
            $table->foreignId('destination_warehouse_id')
                ->constrained('warehouses')
                ->restrictOnDelete();
            $table->string('destination_address_snapshot', 500)->nullable();
            $table->string('carrier_name', 150)->nullable();
            $table->string('tracking_number', 100)->nullable();
            $table->dateTime('dispatched_at')->nullable();
            $table->dateTime('delivered_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(
                ['purchase_order_id', 'shipment_number'],
                'shipments_order_number_unique'
            );
            $table->index('tracking_number');
        });

        Schema::create('shipment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')
                ->constrained('shipments')
                ->cascadeOnDelete();
            $table->foreignId('po_item_id')
                ->constrained('purchase_order_items')
                ->restrictOnDelete();
            $table->decimal('shipped_quantity', 15, 3);
            $table->foreignId('measurement_unit_id')
                ->constrained('measurement_units')
                ->restrictOnDelete();
            $table->timestamps();

            $table->unique(['shipment_id', 'po_item_id'], 'shipment_items_shipment_po_item_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_items');
        Schema::dropIfExists('shipments');
        Schema::dropIfExists('purchase_order_items');
        Schema::dropIfExists('purchase_orders');
        Schema::dropIfExists('quotation_items');
        Schema::dropIfExists('quotations');
        Schema::dropIfExists('rfq_recipients');
        Schema::dropIfExists('rfq_items');
        Schema::dropIfExists('rfqs');
    }
};
