<?php
function money(int|float $value): string
{
    return 'Rp ' . number_format((float) $value, 0, ',', '.');
}
function overdue_days(string $dueDate, ?string $returnDate = null): int
{
    $end = new DateTimeImmutable($returnDate ?: date('Y-m-d'));
    return max(0, (int) $end->diff(new DateTimeImmutable($dueDate))->format('%r%a') * -1);
}
