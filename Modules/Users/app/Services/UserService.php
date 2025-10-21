<?php

namespace Modules\Users\Services;

use Modules\Users\Repositories\UserRepository;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getAllUsers(array $filters = [])
    {
        return $this->userRepository->getAllUsers($filters);
    }

    public function getUserById($id)
    {
        $user = $this->userRepository->findUser($id);

        return $user;
    }

    public function createUser(array $data)
    {
        $data['password'] = bcrypt($data['password']);
        return $this->userRepository->createUser($data);
    }

    public function updateUser($id, array $data)
    {
        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }
        $user = $this->userRepository->findUser($id);

        $this->userRepository->updateUser($id, $data);

        return $user;
    }

    public function deleteUser($id, $force = false)
    {
        $this->userRepository->findUser($id);

        return $this->userRepository->destroyUser($id, $force);
    }

    public function restoreUser($id)
    {
        $this->userRepository->restoreUser($id);
        return $this->userRepository->findUser($id);
    }

    public function getTrashed($filters = [])
    {
        return $this->userRepository->getTrashed($filters);
    }
}
