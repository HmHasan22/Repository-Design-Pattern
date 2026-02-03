<?php

namespace App\Services;

use App\Repositories\UserRepositoryInterface;

class UserService
{
    public function __construct(
        private UserRepositoryInterface $userRepo
    ) {}

    public function getAllUsers()
    {
        return $this->userRepo->all();
    }
}
