<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;

class UserApiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('role:admin');
    }

    // Show all users
   public function index(UserRequest $request)
{
    $users = User::paginate(20);

    return self::success(
        UserResource::collection($users),
        'Users retrieved successfully'
    );
}

    // Show details for a single user
    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return self::error('User not found', 404);
        }

        return self::success(
            new UserResource($user),
            'User retrieved successfully'
        );
    }

    // Delete a specific user
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return self::error('User not found', 404);
        }

        if ($user->hasRole('admin')) {
            return self::error('Cannot delete admin account', 403);
        }

        $user->delete();

        return self::success(null, 'User deleted successfully');
    }
}
