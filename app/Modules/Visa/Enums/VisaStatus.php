<?php

namespace App\Modules\Visa\Enums;

enum VisaStatus: string
{
    case INQUIRY = 'inquiry';
    case DOCUMENTS_COLLECTING = 'documents_collecting';
    case DOCUMENTS_VERIFIED = 'documents_verified';
    case APPOINTMENT_BOOKED = 'appointment_booked';
    case SUBMITTED = 'submitted';
    case BIOMETRIC_DONE = 'biometric_done';
    case UNDER_PROCESS = 'under_process';
    case ADDITIONAL_DOCS_REQUESTED = 'additional_docs_requested';
    case APPROVED = 'approved';
    case REJECTED = 'rejected';
    case PASSPORT_RETURNED = 'passport_returned';
    case DELIVERED = 'delivered';
    case CLOSED = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::INQUIRY => 'Inquiry',
            self::DOCUMENTS_COLLECTING => 'Documents Collecting',
            self::DOCUMENTS_VERIFIED => 'Documents Verified',
            self::APPOINTMENT_BOOKED => 'Appointment Booked',
            self::SUBMITTED => 'Submitted to Embassy/VFS',
            self::BIOMETRIC_DONE => 'Biometric Done',
            self::UNDER_PROCESS => 'Under Process',
            self::ADDITIONAL_DOCS_REQUESTED => 'Additional Docs Requested',
            self::APPROVED => 'Approved',
            self::REJECTED => 'Rejected',
            self::PASSPORT_RETURNED => 'Passport Returned',
            self::DELIVERED => 'Delivered',
            self::CLOSED => 'Closed',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::INQUIRY => 'gray',
            self::DOCUMENTS_COLLECTING, self::ADDITIONAL_DOCS_REQUESTED => 'warning',
            self::DOCUMENTS_VERIFIED, self::APPOINTMENT_BOOKED, self::SUBMITTED, self::BIOMETRIC_DONE, self::UNDER_PROCESS => 'info',
            self::APPROVED, self::DELIVERED, self::CLOSED => 'success',
            self::REJECTED => 'danger',
            self::PASSPORT_RETURNED => 'primary',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $out = [];
        foreach (self::cases() as $case) {
            $out[$case->value] = $case->label();
        }

        return $out;
    }
}
