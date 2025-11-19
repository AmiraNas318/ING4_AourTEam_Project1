<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'medical_staff_id',
        'visit_date',
        'symptoms',
        'vital_signs',
        'physical_exam_notes',
        'covid_classification',
        'treatment_plan',
        'hospitalization_status',
        'next_follow_up',
        'notes',
    ];

    protected $casts = [
        'patient_id' => 'integer',
        'medical_staff_id' => 'integer',
        'visit_date' => 'datetime',
        'symptoms' => 'array',
        'vital_signs' => 'array',
        'physical_exam_notes' => 'string',
        'covid_classification' => 'string',
        'treatment_plan' => 'string',
        'hospitalization_status' => 'string',
        'next_follow_up' => 'date',
        'notes' => 'string',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function medicalStaff()
    {
        return $this->belongsTo(MedicalStaff::class, 'medical_staff_id');
    }

    public function diagnosticResults()
    {
        return $this->hasMany(DiagnosticResult::class);
    }
}
