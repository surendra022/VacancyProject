<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\Cierpusers;

class AdminsController extends Controller
{
    /**
     * Validation rules
     */
    protected function rules($id = null): array
    {
        $model = new Cierpusers();
        $table = $model->getTable();
        $pk    = $model->getKeyName(); // user_id

        return [
            'first_name'     => 'required|string|max:100',
            'middle_name'    => 'nullable|string|max:100',
            'last_name'      => 'required|string|max:100',
            'first_name_np'  => 'required|string|max:100',
            'middle_name_np' => 'nullable|string|max:100',
            'last_name_np'   => 'required|string|max:100',
            'gender' => 'nullable', 

        
            'user_type'      => 'required|string',

            'email' => [
                'required',
                'email',
                Rule::unique($table, 'email')->ignore($id, $pk),
            ],

            'username' => [
                'required',
                'string',
                Rule::unique($table, 'username')->ignore($id, $pk),
            ],

            // Password optional on update
            'password' => $id
                ? 'nullable|string|min:8'
                : 'required|string|min:8',
        ];
    }

    /**
     * GET: List all admins
     */
    public function index()
    {
        return response()->json([
            'status'  => true,
            'message' => 'Admins fetched successfully',
            'data'    => Cierpusers::latest()->get(),
        ], 200);
    }

    /**
     * GET: Show single admin
     */
    public function show($id)
    {
        $admin = Cierpusers::find($id);

        if (! $admin) {
            return response()->json([
                'status'  => false,
                'message' => 'Admin not found',
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Admin found successfully',
            'data'    => $admin,
        ], 200);
    }

    /**
     * POST: Create admin
     */
    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            $this->rules()
        );

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        $data['password']  = Hash::make($data['password']);
        $data['is_active'] = 1;

        $admin = Cierpusers::create($data);

        return response()->json([
            'status'  => true,
            'message' => 'Admin created successfully',
            'data'    => $admin,
        ], 201);
    }

    /**
     * PUT/PATCH: Update admin
     */
    public function update(Request $request, $id)
    {
        $admin = Cierpusers::find($id);

        if (! $admin) {
            return response()->json([
                'status'  => false,
                'message' => 'Admin not found',
            ], 404);
        }

        $validator = Validator::make(
            $request->all(),
            $this->rules($id)
        );

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation failed',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // Hash password only if provided
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $admin->update($data);

        return response()->json([
            'status'  => true,
            'message' => 'Admin updated successfully',
            'data'    => $admin,
        ], 200);
    }

    /**
     * DELETE: Remove admin
     */
    public function destroy($id)
    {
        $admin = Cierpusers::find($id);

        if (! $admin) {
            return response()->json([
                'status'  => false,
                'message' => 'Admin not found',
            ], 404);
        }

        $admin->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Admin deleted successfully',
        ], 200);
    }
}
