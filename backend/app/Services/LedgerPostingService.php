<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LedgerPostingService
{
    /**
     * Post one balanced, single-currency journal entry to an open period.
     * Operational payment/refund records remain the source transaction.
     */
    public function post(array $entry, array $lines): array
    {
        if ($lines === []) {
            throw new InvalidArgumentException('A journal entry requires at least two lines.');
        }

        $debits = 0;
        $credits = 0;
        foreach ($lines as $line) {
            $debit = (int) ($line['debit_minor'] ?? 0);
            $credit = (int) ($line['credit_minor'] ?? 0);
            if (($debit > 0 && $credit > 0) || ($debit === 0 && $credit === 0)) {
                throw new InvalidArgumentException('Each journal line must contain either a debit or a credit.');
            }
            $debits += $debit;
            $credits += $credit;
        }
        if ($debits !== $credits) {
            throw new InvalidArgumentException('Journal entry is not balanced.');
        }

        return DB::transaction(function () use ($entry, $lines, $debits): array {
            $period = DB::table('accounting_periods')
                ->where('id', $entry['accounting_period_id'])
                ->lockForUpdate()
                ->first();
            if (!$period || $period->status !== 'open') {
                throw new InvalidArgumentException('Accounting period is not open.');
            }

            $currency = strtoupper((string) $entry['currency']);
            if (!preg_match('/^[A-Z]{3}$/', $currency)) {
                throw new InvalidArgumentException('Currency must be an ISO 4217 code.');
            }
            $id = (string) str()->uuid();
            DB::table('journal_entries')->insert([
                'id' => $id,
                'accounting_book_id' => $entry['accounting_book_id'],
                'accounting_period_id' => $entry['accounting_period_id'],
                'entry_number' => $entry['entry_number'],
                'entry_date' => $entry['entry_date'],
                'currency' => $currency,
                'source_type' => $entry['source_type'] ?? null,
                'source_id' => $entry['source_id'] ?? null,
                'description' => $entry['description'],
                'status' => 'posted',
                'posted_by' => $entry['posted_by'] ?? null,
                'posted_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            foreach ($lines as $number => $line) {
                DB::table('journal_lines')->insert([
                    'id' => (string) str()->uuid(),
                    'journal_entry_id' => $id,
                    'chart_account_id' => $line['chart_account_id'],
                    'line_number' => $number + 1,
                    'debit_minor' => (int) ($line['debit_minor'] ?? 0),
                    'credit_minor' => (int) ($line['credit_minor'] ?? 0),
                    'description' => $line['description'] ?? null,
                    'hotel_id' => $line['hotel_id'] ?? null,
                    'department_id' => $line['department_id'] ?? null,
                    'cost_center_id' => $line['cost_center_id'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            return ['journal_entry_id' => $id, 'debit_minor' => $debits, 'credit_minor' => $debits, 'status' => 'posted'];
        });
    }
}
