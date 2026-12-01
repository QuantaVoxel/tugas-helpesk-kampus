<?php

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('title', 255);
            $table->text('description');
            $table->foreignId('category_id')->index()->constrained('categories')->restrictOnDelete();
            $table->string('status', 20)->default(TicketStatus::Baru->value)->index();
            $table->string('priority', 20)->default(TicketPriority::Sedang->value)->index();
            $table->string('reporter_name', 120);
            $table->string('reporter_email', 150)->nullable();
            $table->string('location', 150)->nullable();
            $table->string('assignee_name', 120)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('due_at')->nullable()->index();
            $table->timestamp('resolved_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
