<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cierpusers;

class RegisteredUsersController extends Controller
{
    public function showAll(Request $request)
    {
        $perPage = $request->get('per_page', 10);

        $users = Cierpusers::where('user_type', 'applicant')
            ->paginate($perPage);

        return response()->json([
            'status'  => true,
            'message' => 'Users found successfully',
            'data'    => $users
        ], 200);
    }
} 

