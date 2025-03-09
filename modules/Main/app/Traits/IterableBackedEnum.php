<?php

namespace App\Traits;

use Illuminate\Support\Collection;
use InvalidArgumentException;
use Illuminate\Support\Facades\DB;

trait IterableBackedEnum
{
    /**
     * @return array
     */
    public static function names(): array
    {
        return array_column(static::cases(), 'name');
    }

    /**
     * @return array
     */
    public static function values(): array
    {
        return array_column(static::cases(), 'value');
    }

    /**
     * @return array
     */
    public static function toAssocArray(): array
    {
        return array_combine(static::names(), static::values());
    }

    /**
     * @return Collection
     */
    public static function toAssocCollection(): Collection
    {
        return collect(static::toAssocArray());
    }

    /**
     * @return Collection
     */
    public static function toCasesCollection(): Collection
    {
        return collect(static::cases());
    }


    /**
     * @return Collection
     */
    public static function toNamesCollection(): Collection
    {
        return collect(static::names());
    }

    /**
     * @return Collection
     */
    public static function toValuesCollection(): Collection
    {
        return collect(static::values());
    }

    /**
     * @return string
     */
    public static function toDBValues(): string
    {
        return static::toValuesCollection()->map(fn($value) => self::quote($value))->implode(',');
    }


    /**
     * @return string
     */
    public static function toDBExcept(array $cases): string
    {
        $casesCollection = collect($cases);
        $originalCasesCollection = static::toCasesCollection();

        return $originalCasesCollection->when(
            $casesCollection->every(fn($case) => $case instanceof static),
            fn($originalCasesCollection) => $originalCasesCollection->reject(fn($originalCase) => $casesCollection->containsStrict($originalCase)),
            fn() => throw new InvalidArgumentException('All cases must be instances of the enum.')
        )
            ->map(fn($case) => self::quote($case->value))
            ->implode(',');
    }



    /**
     * @return string
     */
    public static function toDBOnly(array $cases): string
    {
        $casesCollection = collect($cases);
        $originalCasesCollection = static::toCasesCollection();

        return $originalCasesCollection->when(
            $casesCollection->every(fn($case) => $case instanceof static),
            fn($originalCasesCollection) => $originalCasesCollection->filter(fn($originalCase) => $casesCollection->containsStrict($originalCase)),
            fn() => throw new InvalidArgumentException('All cases must be instances of the enum.')
        )
            ->map(fn($case) => self::quote($case->value))
            ->implode(',');
    }


    /**
     * @return string
     */
    private static function quote(string|int $value): string
    {
        return DB::getPdo()->quote((string) $value);
    }

    /**
     * @return array
     */
    public function only(): array
    {
        return [$this->name => $this->value];
    }


    /**
     * @return string
     */
    public function toDBValue(): string
    {
        return self::quote($this->toString());
    }

    /**
     * @return string
     */
    public function toString(): string
    {
        return (string) $this->value;
    }
}
