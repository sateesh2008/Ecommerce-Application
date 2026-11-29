<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(Request $request): JsonResponse|View
    {
        $user = $request->user();

        abort_unless($user instanceof User, 401);

        if ($request->expectsJson()) {
            return response()->json([
                'data' => [
                    'message' => 'Admin dashboard',
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                    ],
                ],
            ]);
        }

        return view('admin.dashboard', compact('user'));
    }
}
