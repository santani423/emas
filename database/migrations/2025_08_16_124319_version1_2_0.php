<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        // Tambah kolom days di packages
        Schema::table('packages', static function (Blueprint $table) {
            $table->integer('days')->default(1)->after('staff_charge');
        });

        // Buat table subscription_bill_payments
        Schema::create('subscription_bill_payments', static function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_bill_id')->constrained('subscription_bills')->cascadeOnDelete();
            $table->date('date');
            $table->float('amount');
            $table->enum('payment_type', ['Cash', 'Cheque']);
            $table->string('cheque_number')->nullable();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->timestamps();
        });

        // Tambah kolom subscription_id di addon_subscriptions
        Schema::table('addon_subscriptions', static function (Blueprint $table) {
            $table->foreignId('subscription_id')->nullable()->after('id')->constrained('subscriptions')->cascadeOnDelete();
        });

        // Tambah kolom due_charges_amount di fees
        Schema::table('fees', static function (Blueprint $table) {
            $table->float('due_charges_amount')->after('due_charges');
        });

        // Update fees_installments
        Schema::table('fees_installments', static function (Blueprint $table) {
            $table->enum('due_charges_type', ['fixed', 'percentage'])->default('percentage')->after('due_date');
            $table->integer('due_charges')->comment('')->change();
        });

        // Buat galleries
        Schema::create('galleries', static function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('description')->nullable();
            $table->string('thumbnail')->nullable();
            $table->foreignId('session_year_id')->constrained('session_years')->cascadeOnDelete();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->timestamps();
        });

        // Buat notifications
        Schema::create('notifications', static function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('message')->nullable();
            $table->string('image')->nullable();
            $table->enum('send_to',['All users','Students','Guardian','Specific users','Over Due Fees']);
            $table->foreignId('session_year_id')->constrained('session_years')->cascadeOnDelete();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->timestamps();
        });

        // Buat feature_sections
        Schema::create('feature_sections', static function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('heading')->nullable();
            $table->integer('rank')->default(0);
            $table->timestamps();
        });

        // Buat feature_section_lists
        Schema::create('feature_section_lists', static function (Blueprint $table) {
            $table->id();
            $table->foreignId('feature_section_id')->constrained('feature_sections')->cascadeOnDelete();
            $table->string('feature')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        // Update tipe kolom
        Schema::table('subscription_bills', static function (Blueprint $table) {
            $table->double('amount',64,4)->change();
        });

        Schema::table('addon_subscriptions', static function (Blueprint $table) {
            $table->double('price',64,4)->change();
        });

        Schema::table('expenses', static function (Blueprint $table) {
            $table->double('amount',64,2)->change();
        });

        Schema::table('fees_class_types', static function (Blueprint $table) {
            $table->double('amount',64,2)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::table('packages', static function (Blueprint $table) {
            $table->dropColumn('days');
        });

        Schema::dropIfExists('subscription_bill_payments');

        Schema::table('addon_subscriptions', static function (Blueprint $table) {
            $table->dropForeign(['subscription_id']);
            $table->dropColumn('subscription_id');
        });

        Schema::dropIfExists('galleries');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('feature_sections');
        Schema::dropIfExists('feature_section_lists');

        Schema::table('fees', static function (Blueprint $table) {
            $table->dropColumn('due_charges_amount');
        });

        Schema::table('fees_installments', static function (Blueprint $table) {
            $table->dropColumn('due_charges_type');
            $table->integer('due_charges')->comment('in percentage (%)')->change();
        });
    }
};
