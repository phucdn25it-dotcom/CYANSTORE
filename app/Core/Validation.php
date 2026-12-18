<?php

function requireCondition(bool $condition, string $message, int $status = 422): void
{
    if (!$condition) {
        throw new DomainException($message, $status);
    }
}

function field(array $data, string $key): string
{
    return is_string($data[$key] ?? null) ? trim($data[$key]) : '';
}

function integerField(array $data, string $key, int $min, int $max): int
{
    $value = $data[$key] ?? null;
    requireCondition(is_int($value) && $value >= $min && $value <= $max, 'Giá trị số không hợp lệ.');
    return $value;
}

