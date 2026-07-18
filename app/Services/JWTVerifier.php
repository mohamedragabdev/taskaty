<?php

namespace App\Servises;

use App\Contracts\TokenVerifiyInterface;
use Override;

class JWTVerifier implements TokenVerifiyInterface
{
    /**
     * * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    #[Override]
    public function verifiy(string $token): int
    {
        return  1;
    }
}
