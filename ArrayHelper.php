<?php

declare(strict_types=1);

namespace MediaExpert;

use InvalidArgumentException;

final class ArrayHelper
{
    public const UNIQUE_TYPE_UNIQUE = 'unique';
    public const UNIQUE_TYPE_FLIP   = 'flip';
    public const UNIQUE_TYPE_MANUAL = 'manual';


    // Zadanie 1
    public static function rotateArray(array $A, int $k): array
    {
        $arrayLengthLimits = [1, 1000];
        $arrayElementLimits = [-10000, 10000];

        // === Walidacja ===
        self::validateArray($A, $arrayLengthLimits[0], $arrayLengthLimits[1]);
        self::validateArrayElements($A, $arrayElementLimits[0], $arrayElementLimits[1]);

        if ($k < 0) {
            throw new InvalidArgumentException("Parametr k musi być liczbą naturalną (0, 1, 2, ...).");
        }
        // === Koniec walidacji ===

        // Zwracamy, jeśli nie trzeba rotować
        if ($k === 0) {
            return $A;
        }
        // Jeśli liczba rotacji większa niż elementów redukujemy dla wydajności.
        $realMovement = $k % count($A);

        // Część końcowa tablicy od przesunięcia
        $tail = array_slice($A, $realMovement);
        // Część początkowa do momentu przesunięcia
        $head = array_slice($A, 0, $realMovement);
        // Połączenie elementów przesunięcia
        return array_merge($tail, $head);
    }

    // Zadanie 2
    public static function uniqueArrayElements(array $A, string $uniqueType = self::UNIQUE_TYPE_FLIP ): int
    {
        $arrayLengthLimits = [1, 100000];
        $arrayElementLimits = [-10000, 100000];
        // === Walidacja ===
        self::validateArray($A, $arrayLengthLimits[0], $arrayLengthLimits[1]);
        self::validateArrayElements($A, $arrayElementLimits[0], $arrayElementLimits[1]);
        // === Koniec walidacji ===

        // Mamy 3 typy sprawdzenia unikalności ze względu na wydajność
        // W poniższym case posortowane według wydajności od najmniej wydajnego
        switch ($uniqueType) {
            case self::UNIQUE_TYPE_UNIQUE:
                return count(array_unique($A));
            case self::UNIQUE_TYPE_FLIP:
                return count(array_flip($A));
            case self::UNIQUE_TYPE_MANUAL:
                $reduced = [];
                foreach ($A as $val) {
                    $reduced[$val] = true;
                }
                return count($reduced);

            default:
                throw new InvalidArgumentException("Nieznany typ unikalności: {$uniqueType}");
        }
    }


    // Zadanie 3
    public static function isPermutation($A): bool
    {
        $arrayLengthLimits = [1, 10000];
        $arrayElementLimits = [1, 100000];
        // === Walidacja ===
        self::validateArray($A, $arrayLengthLimits[0], $arrayLengthLimits[1]);
        self::validateArrayElements($A, $arrayElementLimits[0], $arrayElementLimits[1]);
        // === Koniec walidacji ===

        $n = count($A);
        //Sprawdzamy ilość unikalnych elementów tablicy
        $uniqueCount = self::uniqueArrayElements($A, self::UNIQUE_TYPE_MANUAL);

        if ($uniqueCount !== $n) {
            return false;
        }

       if(max($A) !== $n) {
           return false;
       }
       return true;

    }
    private static function validateArray(array $A, int $lowerLimit, int $upperLimit): void
    {
        $n = count($A);
        if ($n === 0)
        {
            throw new InvalidArgumentException("Tablica nie powinna być pusta.");
        }

        if ($n != count($A, COUNT_RECURSIVE))
        {
            throw new InvalidArgumentException("Tablica powinna być jednowymiarowa.");
        }

        if ($n < $lowerLimit || $n > $upperLimit) {
            throw new InvalidArgumentException("Rozmiar tablicy musi być w przedziale [$lowerLimit, $upperLimit].");
        }

    }
    private static function validateArrayElements(array $A, int $lowerLimit, int $upperLimit): void
    {
        foreach ($A as $num) {
            if (!is_int($num) || $num < $lowerLimit || $num > $upperLimit) {
                throw new InvalidArgumentException("Każdy element tablicy musi być liczbą całkowitą z przedziału [$lowerLimit, $upperLimit].");
            }
        }
    }

}
