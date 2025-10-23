<?php

declare(strict_types=1);
require_once __DIR__ . '/../vendor/autoload.php';

use MediaExpert\ArrayHelper;
use PHPUnit\Framework\TestCase;

final class ArrayHelperTest extends TestCase
{
    // ======== rotateArray ========
    public function testRotateArrayNoRotation(): void
    {
        $array = [1, 2, 3];
        $this->assertSame([1, 2, 3], ArrayHelper::rotateArray($array, 0));
    }

    public function testRotateArrayBasicRotation(): void
    {
        $array = [1, 2, 3, 4, 5];
        $this->assertSame([3, 4, 5, 1, 2], ArrayHelper::rotateArray($array, 2));
    }

    public function testRotateArrayRotationMoreThanLength(): void
    {
        $array = [1, 2, 3];
        $this->assertSame([2, 3, 1], ArrayHelper::rotateArray($array, 4));
    }

    public function testRotateArrayNegativeKThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ArrayHelper::rotateArray([1, 2, 3], -1);
    }

    public function testRotateArrayEmptyArrayThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ArrayHelper::rotateArray([], 1);
    }

    // ======== uniqueArrayElements ========
    public function testUniqueArrayElementsDefault(): void
    {
        $array = [1, 2, 2, 3];
        $this->assertSame(3, ArrayHelper::uniqueArrayElements($array));
    }

    public function testUniqueArrayElementsUniqueTypeUnique(): void
    {
        $array = [1, 1, 2, 3];
        $this->assertSame(3, ArrayHelper::uniqueArrayElements($array, ArrayHelper::UNIQUE_TYPE_UNIQUE));
    }

    public function testUniqueArrayElementsTypeFlip(): void
    {
        $array = [1, 2, 2, 4];
        $this->assertSame(3, ArrayHelper::uniqueArrayElements($array, ArrayHelper::UNIQUE_TYPE_FLIP));
    }

    public function testUniqueArrayElementsTypeManual(): void
    {
        $array = [5, 5, 6, 7];
        $this->assertSame(3, ArrayHelper::uniqueArrayElements($array, ArrayHelper::UNIQUE_TYPE_MANUAL));
    }

    public function testUniqueArrayElementsInvalidTypeThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ArrayHelper::uniqueArrayElements([1, 2, 3], 'unknown_type');
    }

    // ======== isPermutation ========
    public function testIsPermutationTrue(): void
    {
        $array = [1, 2, 3, 4];
        $this->assertTrue(ArrayHelper::isPermutation($array));
    }

    public function testIsPermutationFalseDuplicates(): void
    {
        $array = [1, 2, 2, 4];
        $this->assertFalse(ArrayHelper::isPermutation($array));
    }

    public function testIsPermutationFalseMissingElement(): void
    {
        $array = [1, 3, 4];
        $this->assertFalse(ArrayHelper::isPermutation($array));
    }

    public function testIsPermutationSingleElement(): void
    {
        $array = [1];
        $this->assertTrue(ArrayHelper::isPermutation($array));
    }

    public function testIsPermutationEmptyArrayThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ArrayHelper::isPermutation([]);
    }

    public function testIsPermutationWithInvalidElementThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        ArrayHelper::isPermutation([1, 'a', 3]);
    }
}
