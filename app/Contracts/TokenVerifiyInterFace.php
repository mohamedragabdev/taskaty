<?php
namespace App\Contracts;


Interface TokenVerifiyInterface{

    public function verifiy(string $token): int;
}