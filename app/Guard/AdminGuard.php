<?php

namespace App\Guard;

use App\Contracts\TokenVerifiyInterface;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Http\Request;

class AdminGuard implements Guard
{
    protected Request $request;
    protected UserProvider $provider;
    protected TokenVerifiyInterface $tokenVerifier;    
    /**
     * Create a new class instance.
     */
    public function __construct( Request $request , UserProvider $provider, TokenVerifiyInterface $tokenVerifier)
    {
        $this->request = $request;
        $this->provider = $provider;
        $this->tokenVerifier = $tokenVerifier;
        
    }
    protected ?Authenticatable $user = null;

    public function user(){
        if($this->user !== null){
            return $this->user;
        }
        $token = $this->request->bearerToken();

        if($token == null){
            return null;
        }
        $userId = $this->tokenVerifier->verifiy($token);
        if($userId == null){
            return null;
        }
        $this->user = $this->provider->retrieveById($userId);
        return $this->user;

    }
}
