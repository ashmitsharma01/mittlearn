<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserAdditionalDetail;
use App\Models\UserRole;

class CoreController extends Controller
{
    public function addUserByRole($userData, $roleData, $id)
    {
        // Create or update the user
        $user = User::updateOrCreate(
            ['id' => $id],
            $userData
        );

        // Add role to user_role table
        UserRole::updateOrCreate(
            ['user_id' => $user->id],
            ['role_slug' => $roleData['role_slug']]
        );

        // Additional user details (specific to the role)
        UserAdditionalDetail::updateOrCreate(
            ['user_id' => $user->id],
            $roleData
        );
    }

}
