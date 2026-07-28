<?php

namespace App\Services;

class RegistrationRoleService
{
    /**
     * Map roles to their assignment types and required fields
     */
    public const ROLE_ASSIGNMENT_MAP = [
        // Facility-based roles
        'Supervisor' => ['assignment_type' => 'facility', 'requires_facility' => true],
        'Medical Practitioner' => ['assignment_type' => 'facility', 'requires_facility' => true],
        'Occupational Health Officer' => ['assignment_type' => 'facility', 'requires_facility' => true],
        
        // Province-level roles
        'Provincial Administrator' => ['assignment_type' => 'province', 'requires_province' => true], // PMD & DMO handled differently
        
        // District-level roles
        'DMO' => ['assignment_type' => 'district', 'requires_district' => true],
        'Labour Inspector' => ['assignment_type' => 'district', 'requires_district' => true],
        
        // National-level roles
        'Human Resources Officer' => ['assignment_type' => 'national', 'requires_national' => true],
        'NSSA Officer' => ['assignment_type' => 'national', 'requires_national' => true],
        'Social Welfare Officer' => ['assignment_type' => 'national', 'requires_national' => true],
        'Hospital Administrator' => ['assignment_type' => 'facility', 'requires_facility' => true],
    ];

    /**
     * Get assignment type and requirements for a designation
     */
    public function getAssignmentRequirements(string $designationName): array
    {
        $designationLower = strtolower($designationName);

        // Check for PMD (Province-level)
        if (strpos($designationLower, 'pmd') !== false || strpos($designationLower, 'provincial medical director') !== false) {
            return ['assignment_type' => 'province', 'requires_province' => true, 'requires_district' => false];
        }

        // Check for DMO (District-level)
        if (strpos($designationLower, 'dmo') !== false || strpos($designationLower, 'district medical officer') !== false) {
            return ['assignment_type' => 'district', 'requires_district' => true, 'requires_province' => false];
        }

        // Check for Labour Inspector
        if (strpos($designationLower, 'labour inspector') !== false || strpos($designationLower, 'labor inspector') !== false) {
            return ['assignment_type' => 'district', 'requires_district' => true, 'requires_province' => false];
        }

        // Check for NSSA Officer
        if (strpos($designationLower, 'nssa') !== false || strpos($designationLower, 'claimed officer') !== false) {
            return ['assignment_type' => 'national', 'requires_national' => true];
        }

        // Check for Social Welfare Officer
        if (strpos($designationLower, 'social welfare') !== false) {
            return ['assignment_type' => 'national', 'requires_national' => true];
        }

        // Check for HR Officer
        if (strpos($designationLower, 'hr officer') !== false || strpos($designationLower, 'human resources') !== false) {
            return ['assignment_type' => 'national', 'requires_national' => true];
        }

        // Check for facility-based roles (default)
        if (strpos($designationLower, 'supervisor') !== false || 
            strpos($designationLower, 'matron') !== false || 
            strpos($designationLower, 'sister') !== false ||
            strpos($designationLower, 'medical doctor') !== false || 
            strpos($designationLower, 'doctor') !== false ||
            strpos($designationLower, 'occupational health') !== false ||
            strpos($designationLower, 'oh officer') !== false) {
            return ['assignment_type' => 'facility', 'requires_facility' => true];
        }

        // Default to facility
        return ['assignment_type' => 'facility', 'requires_facility' => true];
    }

    /**
     * Get validation rules based on designation
     */
    public function getValidationRules(string $designationName): array
    {
        $requirements = $this->getAssignmentRequirements($designationName);

        $rules = [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:8'],
            'organization' => ['required', 'string'],
            'ec_number' => ['required', 'string', 'max:50', 'unique:users'],
            'designation_id' => ['required', 'exists:designations,id'],
        ];

        // Add conditional validation based on assignment type
        if ($requirements['assignment_type'] === 'facility') {
            $rules['facility_id'] = ['required', 'exists:facilities,id'];
            $rules['facility_type_id'] = ['required', 'exists:facility_types,id'];
            $rules['department_id'] = ['nullable', 'exists:departments,id'];
        } elseif ($requirements['assignment_type'] === 'province') {
            $rules['province_id'] = ['required', 'exists:provinces,id'];
        } elseif ($requirements['assignment_type'] === 'district') {
            $rules['district_id'] = ['required', 'exists:districts,id'];
        }
        // National level requires no geographic assignment

        return $rules;
    }

    /**
     * Determine if role is facility-based
     */
    public function isFacilityBased(string $designationName): bool
    {
        return $this->getAssignmentRequirements($designationName)['assignment_type'] === 'facility';
    }

    /**
     * Determine if role is province-based
     */
    public function isProvinceBased(string $designationName): bool
    {
        return $this->getAssignmentRequirements($designationName)['assignment_type'] === 'province';
    }

    /**
     * Determine if role is district-based
     */
    public function isDistrictBased(string $designationName): bool
    {
        return $this->getAssignmentRequirements($designationName)['assignment_type'] === 'district';
    }

    /**
     * Determine if role is national-level
     */
    public function isNationalLevel(string $designationName): bool
    {
        return $this->getAssignmentRequirements($designationName)['assignment_type'] === 'national';
    }
}
