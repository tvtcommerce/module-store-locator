<?php

declare(strict_types=1);

namespace TVTCommerce\StoreLocator\Model;

/**
 * Pure, Magento-independent geographic-coordinate validation — deliberately has no framework
 * dependency so it can be unit-tested directly (see tests/Unit/Model/CoordinateValidatorTest.php),
 * same convention as sibling modules' plain-PHP helpers (e.g. TVTCommerce_TopBar's
 * Model\Targeting\UrlPatternMatcher, TVTCommerce_AdminAuditLog's Model\ParamSanitizer).
 *
 * Used by Controller\Adminhtml\Store\Save.php to reject a store with an out-of-range or
 * non-numeric latitude/longitude before it is ever persisted — a bad coordinate would silently
 * place a marker in the wrong place (or fail to render at all) on the storefront map.
 */
class CoordinateValidator
{
    private const LATITUDE_MIN = -90.0;
    private const LATITUDE_MAX = 90.0;
    private const LONGITUDE_MIN = -180.0;
    private const LONGITUDE_MAX = 180.0;

    public function isValidLatitude(float $latitude): bool
    {
        return $latitude >= self::LATITUDE_MIN && $latitude <= self::LATITUDE_MAX;
    }

    public function isValidLongitude(float $longitude): bool
    {
        return $longitude >= self::LONGITUDE_MIN && $longitude <= self::LONGITUDE_MAX;
    }

    /**
     * @throws \InvalidArgumentException If $value is non-blank but not numeric, or out of range.
     */
    public function assertValidLatitude(string $value): float
    {
        return $this->assertValidCoordinate(
            $value,
            fn (float $coordinate): bool => $this->isValidLatitude($coordinate),
            'Latitude must be a number between -90 and 90.'
        );
    }

    /**
     * @throws \InvalidArgumentException If $value is non-blank but not numeric, or out of range.
     */
    public function assertValidLongitude(string $value): float
    {
        return $this->assertValidCoordinate(
            $value,
            fn (float $coordinate): bool => $this->isValidLongitude($coordinate),
            'Longitude must be a number between -180 and 180.'
        );
    }

    /**
     * @param callable(float): bool $isInRange
     * @throws \InvalidArgumentException
     */
    private function assertValidCoordinate(string $value, callable $isInRange, string $errorMessage): float
    {
        $trimmed = trim($value);

        if ($trimmed === '' || !is_numeric($trimmed)) {
            throw new \InvalidArgumentException($errorMessage);
        }

        $coordinate = (float) $trimmed;

        if (!$isInRange($coordinate)) {
            throw new \InvalidArgumentException($errorMessage);
        }

        return $coordinate;
    }
}
