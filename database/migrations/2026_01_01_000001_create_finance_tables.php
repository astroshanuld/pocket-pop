<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('transactions', function(Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('occurred_on'); $table->string('merchant',160);
            $table->enum('type',['expense','income','transfer','refund']);
            $table->char('currency',3); $table->text('notes')->nullable(); $table->timestamps();
            $table->index(['user_id','occurred_on','type']);
        });
        Schema::create('transaction_items', function(Blueprint $table) {
            $table->id(); $table->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $table->string('description',200); $table->string('category',60);
            $table->decimal('amount',15,2); $table->timestamps();
        });
        Schema::create('recurring_bills', function(Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name',160); $table->char('currency',3);
            $table->decimal('default_amount',15,2); $table->unsignedTinyInteger('due_day');
            $table->date('starts_on'); $table->date('ends_on')->nullable(); $table->boolean('active')->default(true);
            $table->timestamps();
        });
        Schema::create('bill_occurrences', function(Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('recurring_bill_id')->nullable()->constrained()->nullOnDelete();
            $table->date('month'); $table->date('due_on'); $table->string('name',160);
            $table->char('currency',3); $table->decimal('amount',15,2);
            $table->enum('status',['unpaid','paid','skipped'])->default('unpaid'); $table->date('paid_on')->nullable();
            $table->timestamps(); $table->unique(['recurring_bill_id','month']); $table->index(['user_id','month']);
        });
        Schema::create('monthly_plans', function(Blueprint $table) {
            $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('month'); $table->decimal('idr_per_myr',15,4)->default(4000);
            $table->decimal('budget_myr',15,2)->nullable(); $table->decimal('planned_income_myr',15,2)->nullable();
            $table->timestamps(); $table->unique(['user_id','month']);
        });
        Schema::create('reimbursements', function(Blueprint $table) {
            $table->id(); $table->foreignId('transaction_item_id')->unique()->constrained()->cascadeOnDelete();
            $table->decimal('expected_amount',15,2); $table->decimal('received_amount',15,2)->default(0);
            $table->enum('status',['pending','received','rejected'])->default('pending');
            $table->date('received_on')->nullable(); $table->text('notes')->nullable(); $table->timestamps();
        });
    }
    public function down(): void {
        foreach(['reimbursements','monthly_plans','bill_occurrences','recurring_bills','transaction_items','transactions'] as $table) Schema::dropIfExists($table);
    }
};
