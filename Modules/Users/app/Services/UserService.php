<?php

namespace Modules\Users\Services;

use Illuminate\Support\Facades\Auth;
use Modules\Audit\Services\AuditService;
use Modules\Users\Repositories\UserRepository;

class UserService
{

    public function __construct(private UserRepository $userRepository, private AuditService $auditService) {}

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
        $user = $this->userRepository->createUser($data);
        $this->auditService->log(Auth::id(), 'create', 'User',  $user->id,   $user->toArray());

        return $user;
    }

    public function updateUser($id, array $data)
    {
        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }
        $user = $this->userRepository->findUser($id);
        $old_user = $user->toArray();

        $updatedUser =  $this->userRepository->updateUser($id, $data);
        $this->auditService->log(
            Auth::id(),
            'updated',
            'User',
            $user->id,
            [
                'old' => $old_user,
                'new' => $updatedUser->toArray()
            ]
        );

        return $user;
    }

    public function deleteUser($id, $force = false)
    {
        $user = $this->userRepository->findUser($id);
        $this->auditService->log(
            Auth::id(),
            'deleted',
            'User',
            $user->id,
            $user->toArray()
        );

        return $this->userRepository->destroyUser($id, $force);
    }

    public function restoreUser($id)
    {
        $this->userRepository->restoreUser($id);
        $user = $this->userRepository->findUser($id);
        $this->auditService->log(
            Auth::id(),
            'restored',
            'User',
            $user->id,
            $user->toArray()
        );

        return $this->userRepository->findUser($id);
    }

    public function getTrashed($filters = [])
    {
        return $this->userRepository->getTrashed($filters);
    }
}
