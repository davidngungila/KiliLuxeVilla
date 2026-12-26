<?php

namespace App\Models\Concerns;

/**
 * Encrypts the model's route key so ids in URLs are never sequential or guessable.
 * Use on every admin/MIS-bound model.
 */
trait EncryptsRouteKey
{
    /**
     * Return the encrypted route key used when generating URLs.
     */
    public function getRouteKey(): string
    {
        return encrypt_id($this->getKey());
    }

    /**
     * Resolve a route binding from an encrypted token.
     */
    public function resolveRouteBinding($value, $field = null)
    {
        $id = decrypt_id((string) $value);

        if ($id === null) {
            return null;
        }

        return $this->where($this->getKeyName(), $id)->first();
    }
}
