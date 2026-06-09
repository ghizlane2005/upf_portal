<?php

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
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('etudiant')->after('password');
            $table->string('phone')->nullable()->after('role');
            $table->string('avatar')->nullable()->after('phone');
            $table->string('locale')->default('fr')->after('avatar');
            $table->string('matricule')->nullable()->unique()->after('locale');
            $table->boolean('is_active')->default(true)->after('matricule');
            $table->text('bio')->nullable()->after('is_active');
        });

        Schema::create('filieres', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->text('description')->nullable();
            $table->string('niveau');
            $table->timestamps();
        });

        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('filiere_id')->constrained('filieres')->cascadeOnDelete();
            $table->string('name');
            $table->string('code');
            $table->unsignedTinyInteger('credits');
            $table->unsignedTinyInteger('semester');
            $table->timestamps();

            $table->unique(['filiere_id', 'code']);
        });

        Schema::create('groupes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->string('name');
            $table->unsignedSmallInteger('capacity');
            $table->timestamps();
        });

        Schema::create('groupe_user', function (Blueprint $table) {
            $table->foreignId('groupe_id')->constrained('groupes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->primary(['groupe_id', 'user_id']);
        });

        Schema::create('module_professeur', function (Blueprint $table) {
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->primary(['module_id', 'user_id']);
        });

        Schema::create('salles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->unsignedSmallInteger('capacity');
            $table->string('type');
            $table->text('equipment')->nullable();
            $table->timestamps();
        });

        Schema::create('emploi_du_temps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->foreignId('groupe_id')->nullable()->constrained('groupes')->nullOnDelete();
            $table->foreignId('salle_id')->constrained('salles')->restrictOnDelete();
            $table->foreignId('professeur_id')->constrained('users')->restrictOnDelete();
            $table->unsignedTinyInteger('day_of_week');
            $table->time('start_time');
            $table->time('end_time');
            $table->enum('type', ['cours', 'td', 'tp']);
            $table->string('annee_scolaire');
            $table->timestamps();
        });

        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->decimal('cc1', 5, 2)->nullable();
            $table->decimal('cc2', 5, 2)->nullable();
            $table->decimal('examen', 5, 2)->nullable();
            $table->decimal('moyenne', 5, 2)->nullable()->storedAs(
                'CASE WHEN cc1 IS NOT NULL AND cc2 IS NOT NULL AND examen IS NOT NULL THEN ROUND((cc1 + cc2 + examen) / 3, 2) ELSE NULL END'
            );
            $table->string('session');
            $table->string('annee_scolaire');
            $table->timestamps();

            $table->unique(['user_id', 'module_id', 'session']);
        });

        Schema::create('absences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->date('date');
            $table->string('status')->default('en_attente');
            $table->text('motif')->nullable();
            $table->timestamps();
        });

        Schema::create('absence_justificatifs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('absence_id')->constrained('absences')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('original_name');
            $table->string('mime');
            $table->string('status')->default('pending');
            $table->timestamps();
        });

        Schema::create('classroom_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('content');
            $table->boolean('is_pinned')->default(false);
            $table->timestamps();
        });

        Schema::create('classroom_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_post_id')->constrained('classroom_posts')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->text('content');
            $table->timestamps();
        });

        Schema::create('classroom_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('classroom_post_id')->constrained('classroom_posts')->cascadeOnDelete();
            $table->string('name');
            $table->string('file_path');
            $table->string('mime');
            $table->unsignedBigInteger('size');
            $table->timestamps();
        });

        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('salle_id')->constrained('salles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->string('status')->default('pending');
            $table->text('purpose')->nullable();
            $table->timestamps();
        });

        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('type');
            $table->string('subject');
            $table->text('description');
            $table->string('status')->default('pending');
            $table->text('admin_notes')->nullable();
            $table->string('file_path')->nullable();
            $table->timestamps();
        });

        Schema::create('cahier_textes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('module_id')->constrained('modules')->cascadeOnDelete();
            $table->foreignId('professeur_id')->constrained('users')->restrictOnDelete();
            $table->date('date');
            $table->text('contenu');
            $table->text('devoirs')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action');
            $table->string('auditable_type')->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->string('ip');
            $table->text('user_agent')->nullable();
            $table->json('properties')->nullable();
            $table->timestamps();

            $table->index(['auditable_type', 'auditable_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('cahier_textes');
        Schema::dropIfExists('demandes');
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('classroom_attachments');
        Schema::dropIfExists('classroom_comments');
        Schema::dropIfExists('classroom_posts');
        Schema::dropIfExists('absence_justificatifs');
        Schema::dropIfExists('absences');
        Schema::dropIfExists('notes');
        Schema::dropIfExists('emploi_du_temps');
        Schema::dropIfExists('salles');
        Schema::dropIfExists('module_professeur');
        Schema::dropIfExists('groupe_user');
        Schema::dropIfExists('groupes');
        Schema::dropIfExists('modules');
        Schema::dropIfExists('filieres');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'phone',
                'avatar',
                'locale',
                'matricule',
                'is_active',
                'bio',
            ]);
        });
    }
};
