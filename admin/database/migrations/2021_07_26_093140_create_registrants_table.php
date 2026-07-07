<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRegistrantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('registrants', function (Blueprint $table) {
            $table->id();

            // Registrant data
            $table->integer('academic_year_id')->nullable();
            $table->integer('level_id')->nullable();
            $table->string('registrant_id')->unique()->nullable(); // UUID
            $table->string('nis')->unique()->nullable(); // UUID
            $table->enum('registration_path', ['indent', 'reguler'])->nullable();
            $table->enum('data_validation', ['valid', 'invalid', 'fixed'])->nullable();
            $table->text('data_validation_note')->nullable();
            $table->enum('indent_test', ['success', 'failed'])->nullable();
            $table->enum('regular_test', ['success', 'failed'])->nullable();
            $table->boolean('test_announcement')->nullable();
            $table->enum('approval_status', ['wait', 'reserve', 'approve', 'reject'])->default('wait')->nullable();
            $table->boolean('registered_by_admin')->default(0)->nullable();

            // Account data
            $table->string('email')->unique()->nullable();
            $table->boolean('is_blocked')->default(0)->nullable();
            $table->timestamp('blocked_at')->nullable();
            $table->string('password')->nullable();
            $table->boolean('enabled_2fa')->default('1');
            $table->rememberToken();

            // Personal data
            $table->string('fullname')->nullable();
            $table->string('shortname')->nullable();
            $table->enum('religion', ['islam', 'kristen', 'katolik', 'hindu', 'buddha', 'konghucu'])
                  ->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->string('place_of_birth')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('nationality', ['wna', 'wni'])->nullable();
            $table->enum('live_with', ['parent', 'guardian'])->nullable();
            $table->integer('sibling_order')->nullable();
            $table->integer('number_of_sibling')->nullable();
            $table->enum('parent_status', ['father&mother', 'fatherless', 'motherless', 'orphan'])->nullable();
            $table->enum('child_status', ['biological_child', 'step_child', 'adopted_child'])->nullable();
            $table->bigInteger('phone')->nullable();
            $table->integer('province_id')->nullable();
            $table->integer('regency_id')->nullable();
            $table->integer('district_id')->nullable();
            $table->string('village')->nullable();
            $table->string('sub_village')->nullable();
            $table->string('rt')->nullable();
            $table->string('rw')->nullable();
            $table->string('street')->nullable();
            $table->string('nisn')->nullable();
            $table->string('nik')->nullable();
            $table->string('kip')->nullable();
            $table->string('ksp')->nullable();
            $table->string('certificate_number')->nullable();
            $table->string('school_name')->nullable();
            $table->bigInteger('school_phone')->nullable();
            $table->integer('school_province_id')->nullable();
            $table->integer('school_regency_id')->nullable();
            $table->integer('school_district_id')->nullable();
            $table->string('school_address_detail')->nullable();
            $table->integer('school_postal_code')->nullable();

            // Identity data
            $table->integer('weight')->nullable();
            $table->integer('height')->nullable();
            $table->enum('blood_type', ['a', 'ab', 'b', 'o'])->nullable();
            $table->enum('visual_condition', ['normal', 'abnormal'])->nullable();
            $table->enum('hearing_condition', ['normal', 'abnormal'])->nullable();
            $table->enum('immunization_given', ['complete', 'incomplete', 'not_at_all'])->nullable();
            $table->enum('reading', ['jilid', 'quran'])->nullable();
            $table->string('jilid_chapter')->nullable();
            $table->text('quran_memorizing')->nullable();
            $table->text('learning_achievment')->nullable();
            $table->text('gift')->nullable();

            // Family data
            $table->string('father_fullname')->nullable();
            $table->enum('father_religion', ['islam', 'kristen', 'katolik', 'hindu', 'buddha', 'konghucu'])
                  ->nullable();
            $table->string('father_nationality')->nullable();
            $table->enum('father_last_education', ['tidak sekolah','sd', 'smp', 'sma', 'diploma', 's1', 's2', 's3'])
                  ->nullable();
            $table->bigInteger('father_phone')->nullable();
            $table->bigInteger('father_whatsapp')->nullable();
            $table->string('father_job')->nullable();
            $table->string('mother_fullname')->nullable();
            $table->enum('mother_religion', ['islam', 'kristen', 'katolik', 'hindu', 'buddha', 'konghucu'])
                  ->nullable();
            $table->string('mother_nationality')->nullable();
            $table->enum('mother_last_education', ['tidak sekolah','sd', 'smp', 'sma', 'diploma', 's1', 's2', 's3'])
                  ->nullable();
            $table->bigInteger('mother_phone')->nullable();
            $table->bigInteger('mother_whatsapp')->nullable();
            $table->string('mother_job')->nullable();
            $table->integer('family_province_id')->nullable();
            $table->integer('family_regency_id')->nullable();
            $table->integer('family_district_id')->nullable();
            $table->string('family_village')->nullable();
            $table->string('family_sub_village')->nullable();
            $table->string('family_rt')->nullable();
            $table->string('family_rw')->nullable();
            $table->string('family_street')->nullable();

            // Guardian data
            $table->string('guardian_fullname')->nullable();
            $table->enum('guardian_religion', ['islam', 'kristen', 'katolik', 'hindu', 'buddha', 'konghucu'])
                  ->nullable();
            $table->string('guardian_nationality')->nullable();
            $table->enum('guardian_last_education', ['tidak sekolah','sd', 'smp', 'sma', 'diploma', 's1', 's2', 's3'])
                  ->nullable();
            $table->bigInteger('guardian_phone')->nullable();
            $table->bigInteger('guardian_whatsapp')->nullable();
            $table->string('guardian_job')->nullable();
            $table->integer('guardian_province_id')->nullable();
            $table->integer('guardian_regency_id')->nullable();
            $table->integer('guardian_district_id')->nullable();
            $table->string('guardian_village')->nullable();
            $table->string('guardian_sub_village')->nullable();
            $table->string('guardian_rt')->nullable();
            $table->string('guardian_rw')->nullable();
            $table->string('guardian_street')->nullable();

            // Attachment data
            $table->string('attach_certificate')->nullable();
            $table->string('attach_photo')->nullable();
            $table->string('attach_family_card')->nullable();
            $table->string('attach_ksp')->nullable();
            $table->string('attach_kip')->nullable();
            $table->string('attach_report_card')->nullable();
            $table->string('attach_birth_certificate')->nullable();

            $table->string('email_verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('registrants');
    }
}
