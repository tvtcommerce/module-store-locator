<?php
declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Tests\Unit\Model;

use PHPUnit\Framework\TestCase;
use TVTCommerce\StoreLocator\Model\CoordinateValidator;

final class CoordinateValidatorTest extends TestCase
{
    private CoordinateValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new CoordinateValidator();
    }

    // ── isValidLatitude / isValidLongitude ──

    public function testValidLatitudeBoundariesAreAccepted(): void
    {
        self::assertTrue($this->validator->isValidLatitude(-90.0));
        self::assertTrue($this->validator->isValidLatitude(90.0));
        self::assertTrue($this->validator->isValidLatitude(0.0));
        self::assertTrue($this->validator->isValidLatitude(40.7484405));
    }

    public function testOutOfRangeLatitudeIsRejected(): void
    {
        self::assertFalse($this->validator->isValidLatitude(-90.0001));
        self::assertFalse($this->validator->isValidLatitude(90.0001));
        self::assertFalse($this->validator->isValidLatitude(180.0));
    }

    public function testValidLongitudeBoundariesAreAccepted(): void
    {
        self::assertTrue($this->validator->isValidLongitude(-180.0));
        self::assertTrue($this->validator->isValidLongitude(180.0));
        self::assertTrue($this->validator->isValidLongitude(0.0));
        self::assertTrue($this->validator->isValidLongitude(-73.9856644));
    }

    public function testOutOfRangeLongitudeIsRejected(): void
    {
        self::assertFalse($this->validator->isValidLongitude(-180.0001));
        self::assertFalse($this->validator->isValidLongitude(180.0001));
        self::assertFalse($this->validator->isValidLongitude(360.0));
    }

    // ── assertValidLatitude ──

    public function testAssertValidLatitudeReturnsFloatForValidValue(): void
    {
        self::assertSame(40.7484405, $this->validator->assertValidLatitude('40.7484405'));
    }

    public function testAssertValidLatitudeAcceptsNegativeValue(): void
    {
        self::assertSame(-33.8688, $this->validator->assertValidLatitude('-33.8688'));
    }

    public function testAssertValidLatitudeTrimsWhitespace(): void
    {
        self::assertSame(10.0, $this->validator->assertValidLatitude('  10  '));
    }

    public function testAssertValidLatitudeThrowsOnEmptyString(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->validator->assertValidLatitude('');
    }

    public function testAssertValidLatitudeThrowsOnNonNumericValue(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->validator->assertValidLatitude('not-a-number');
    }

    public function testAssertValidLatitudeThrowsWhenOutOfRange(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->validator->assertValidLatitude('91');
    }

    public function testAssertValidLatitudeThrowsWhenBelowMinimum(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->validator->assertValidLatitude('-91');
    }

    // ── assertValidLongitude ──

    public function testAssertValidLongitudeReturnsFloatForValidValue(): void
    {
        self::assertSame(-73.9856644, $this->validator->assertValidLongitude('-73.9856644'));
    }

    public function testAssertValidLongitudeThrowsOnEmptyString(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->validator->assertValidLongitude('');
    }

    public function testAssertValidLongitudeThrowsOnNonNumericValue(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->validator->assertValidLongitude('abc');
    }

    public function testAssertValidLongitudeThrowsWhenOutOfRange(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->validator->assertValidLongitude('181');
    }

    public function testAssertValidLongitudeThrowsWhenBelowMinimum(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->validator->assertValidLongitude('-181');
    }
}
