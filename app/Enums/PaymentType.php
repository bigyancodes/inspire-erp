<?php

namespace App\Enums;

enum PaymentType: string
{
    case ServiceCharge = 'service_charge';
    case Advance = 'advance';
    case Medical = 'medical';
    case VisaFee = 'visa_fee';
    case Orientation = 'orientation';
    case Ticket = 'ticket';
    case Other = 'other';

    /**
     * Get the human-readable payment type label.
     */
    public function label(): string
    {
        return match ($this) {
            self::ServiceCharge => 'Service Charge',
            self::Advance => 'Advance Deposit',
            self::Medical => 'Medical Fee',
            self::VisaFee => 'Visa Processing Fee',
            self::Orientation => 'Orientation & Training',
            self::Ticket => 'Air Ticket Contribution',
            self::Other => 'Other Payment',
        };
    }

    /**
     * Determine whether this payment type counts as core placement revenue.
     */
    public function isCorePlacementFee(): bool
    {
        return match ($this) {
            self::ServiceCharge, self::Advance => true,
            default => false,
        };
    }

    /**
     * Get all payment types as value => label pairs.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    /**
     * Get all backed string values.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $case): string => $case->value, self::cases());
    }
}
