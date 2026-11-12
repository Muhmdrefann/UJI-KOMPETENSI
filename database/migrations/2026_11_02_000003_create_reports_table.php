<?php

use App\Enums\ReporterUrgency;
use App\Enums\ReportStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->nullable()->unique();
            $table->foreignId('reporter_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('category_id')->constrained('facility_categories')->restrictOnDelete();
            $table->string('location');
            $table->string('title');
            $table->text('description');
            $table->string('reporter_urgency')->default(ReporterUrgency::Medium->value);
            $table->string('priority')->nullable();
            $table->string('status')->default(ReportStatus::New->value)->index();
            $table->boolean('is_anonymous')->default(false);
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('due_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['reporter_id', 'created_at']);
            $table->index(['category_id', 'location', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
