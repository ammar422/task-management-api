<?php

namespace Modules\Users\Repositories;

use Modules\Users\Models\User;

class  UserRepository

{
    public function getAllUsers($filters = [])
    {
        $users = User::query();

        if (!empty($filters['role'])) {
            $users->where('role', $filters['role']);
        }

        if (!empty($filters['search'])) {
            $users->where('name', 'like', "%{$filters['search']}%");
        }

        return $users->paginate(request('per_page') ?? 10);
    }

    public function findUser($id)
    {
        return User::findOrFail($id);
    }


    public function createUser($data)
    {
        return User::create($data);
    }

    public function updateUser($id, $data)
    {
        return User::where('id', $id)->update($data);
    }

    public function destroyUser($id, $force = false)
    {
        return $force ? User::where('id', $id)->forceDelete() : User::where('id', $id)->delete();
    }

    public function restoreUser($id)
    {
        return User::withTrashed()->where('id', $id)->restore();
    }

    public function getTrashed($filters = [])
    {
        $trashed  = User::query();
        $trashed->onlyTrashed();
        if (!empty($filters['role'])) {
            $trashed->where('role', $filters['role']);
        }
        if (!empty($filters['serach'])) {
            $trashed->where('name', 'like', "%{$filters['search']}%");
        }
        return $trashed->paginate(request('per_page') ?? 10);
    }
}
