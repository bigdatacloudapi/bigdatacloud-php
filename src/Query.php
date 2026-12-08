<?php

declare(strict_types=1);

namespace BigDataCloud;

/**
 * Query parameters that the caller actually set. Null means "omit", so the server can apply its default.
 *
 * @internal
 */
final class Query
{
    /** @var array<string, string|int|float|bool> */
    private array $params = [];

    public function requiredString(string $name, string $value): self
    {
        if (trim($value) === '') {
            throw BigDataCloudException::configuration("$name must not be empty.");
        }
        $this->params[$name] = $value;

        return $this;
    }

    public function optionalString(string $name, ?string $value): self
    {
        if ($value === null) {
            return $this;
        }
        if (trim($value) === '') {
            throw BigDataCloudException::configuration("$name must not be empty.");
        }
        $this->params[$name] = $value;

        return $this;
    }

    public function optionalInt(string $name, ?int $value, ?int $min = null, ?int $max = null): self
    {
        if ($value === null) {
            return $this;
        }
        $this->checkInt($name, $value, $min, $max);
        $this->params[$name] = $value;

        return $this;
    }

    public function defaultInt(string $name, int $value, ?int $min = null, ?int $max = null): self
    {
        $this->checkInt($name, $value, $min, $max);
        $this->params[$name] = $value;

        return $this;
    }

    public function optionalBool(string $name, ?bool $value): self
    {
        if ($value === null) {
            return $this;
        }
        $this->params[$name] = $value;

        return $this;
    }

    public function coordinates(float $latitude, float $longitude): self
    {
        if ($latitude < -90 || $latitude > 90) {
            throw BigDataCloudException::configuration('latitude must be between -90 and 90.');
        }
        if ($longitude < -180 || $longitude > 180) {
            throw BigDataCloudException::configuration('longitude must be between -180 and 180.');
        }
        $this->params['latitude'] = $latitude;
        $this->params['longitude'] = $longitude;

        return $this;
    }

    /**
     * @return array<string, string|int|float|bool>
     */
    public function all(): array
    {
        return $this->params;
    }

    private function checkInt(string $name, int $value, ?int $min, ?int $max): void
    {
        if ($min !== null && $value < $min) {
            throw BigDataCloudException::configuration("$name must be at least $min.");
        }
        if ($max !== null && $value > $max) {
            throw BigDataCloudException::configuration("$name must be at most $max.");
        }
    }
}
