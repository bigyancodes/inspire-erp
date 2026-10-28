<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cash = 'cash';
    case BankTransfer = 'bank_transfer';
    case Cheque = 'cheque';
    case DigitalWallet = 'digital_wallet';
    case Pos = 'pos';

    /**
     * Get the human-readable payment method label.
     */
    public function label(): string
    {
        return match ($this) {
            self::Cash => 'Cash',
            self::BankTransfer => 'Bank Transfer',
            self::Cheque => 'Cheque',
            self::DigitalWallet => 'Digital Wallet (eSewa/Khalti)',
            self::Pos => 'POS / Card Terminal',
        };
    }

    /**
     * Determine whether this payment method typically requires a reference number.
     */
    public function requiresReference(): bool
    {
        return $this !== self::Cash;
    }

    /**
     * Get all payment methods as value => label pairs.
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
