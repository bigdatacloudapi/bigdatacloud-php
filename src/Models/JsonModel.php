<?php

declare(strict_types=1);

namespace BigDataCloud\Models;

/**
 * Shared JSON decoding. Missing booleans and numbers stay null, and keys this
 * model does not know are kept on {@see $extra} so a new API field is never dropped.
 */
abstract class JsonModel
{
    /**
     * @param array<string, mixed> $data
     * @param list<string> $keys
     * @return array{0: array<string, mixed>, 1: array<string, mixed>}
     */
    final protected static function split(array $data, array $keys): array
    {
        $known = [];
        $extra = $data;
        foreach ($keys as $key) {
            if (array_key_exists($key, $extra)) {
                $known[$key] = $extra[$key];
                unset($extra[$key]);
            } else {
                $known[$key] = null;
            }
        }

        return [$known, $extra];
    }

    final protected static function asString(mixed $value): ?string
    {
        return is_string($value) ? $value : null;
    }

    final protected static function asInt(mixed $value): ?int
    {
        if (is_int($value)) {
            return $value;
        }
        if (is_float($value) && is_finite($value) && floor($value) === $value) {
            return (int) $value;
        }

        return null;
    }

    final protected static function asFloat(mixed $value): ?float
    {
        if (is_int($value) || is_float($value)) {
            return is_finite((float) $value) ? (float) $value : null;
        }

        return null;
    }

    final protected static function asBool(mixed $value): ?bool
    {
        return is_bool($value) ? $value : null;
    }

    /**
     * A JSON object. An empty object and an empty PHP array are indistinguishable
     * after json_decode, so an empty array is treated as an empty object.
     *
     * @return array<string, mixed>|null
     */
    final protected static function objectArray(mixed $value): ?array
    {
        if (!is_array($value)) {
            return null;
        }
        if ($value === [] || !array_is_list($value)) {
            return $value;
        }

        return null;
    }

    /**
     * @return list<mixed>|null
     */
    final protected static function listArray(mixed $value): ?array
    {
        if (!is_array($value) || !array_is_list($value)) {
            return null;
        }

        return $value;
    }

    /**
     * @template T
     * @param callable(array<string, mixed>): T $decode
     * @return T|null
     */
    final protected static function decodeObject(mixed $value, callable $decode): mixed
    {
        $object = self::objectArray($value);
        if ($object === null) {
            return null;
        }

        return $decode($object);
    }

    /**
     * @template T
     * @param callable(array<string, mixed>): T $decode
     * @return list<T>|null
     */
    final protected static function decodeList(mixed $value, callable $decode): ?array
    {
        $items = self::listArray($value);
        if ($items === null) {
            return null;
        }

        $decoded = [];
        foreach ($items as $item) {
            $object = self::objectArray($item);
            if ($object === null) {
                continue;
            }
            $decoded[] = $decode($object);
        }

        return $decoded;
    }

    /**
     * @param array<string, mixed> $data
     */
    abstract public static function fromArray(array $data): static;

    /**
     * @param array<string, mixed>|null $data
     */
    public static function fromNullable(?array $data): ?static
    {
        return $data === null ? null : static::fromArray($data);
    }

    /**
     * The JSON object this model was decoded from, including keys that have no property yet.
     *
     * @return array<string, mixed>
     */
    public function getRaw(): array
    {
        return $this->raw;
    }
}
