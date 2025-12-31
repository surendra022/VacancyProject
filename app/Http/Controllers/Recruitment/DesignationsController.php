<?php

namespace App\Http\Controllers\Recruitment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Recruitment\Designations;
use App\Traits\ApiFilterTrait;

class DesignationsController extends Controller
{
    use ApiFilterTrait;
    // Validation rules for store
    protected function rules(): array
    {
        return [
            'department_id'    => 'nullable|integer',
            'designation_name' => 'required|string',
            'apply_age_limit'  => 'required|integer',
            'status' =>'nullable|string',
        ];
    }

    // List all records
    public function index(Request $request)
    {
        //  Use query builder
        $query = Designations::query();
    
        // searchable fields
        $searchableFields = [
        'department_id',
        'designation_name',
        'apply_age_limit'
        ];
    
        // relations (if any)
        $with = []; // add relations if needed
    
        // apply filters (search, date, status, sort)
        $this->applyFilters($query, $request, $searchableFields);
    
        // paginate + eager load
        $result = $this->getPaginatedResponse($query, $request, $with);
    
        return response()->json([
            'status' => true,
            'message' => 'Designation list',
         
            'data' => $result
        ], 200);
    }

    public function show($id)
    {
        $class = Designations::where('Designation_id', $id)->first();

        if (! $class) {
            return response()->json([
                'status'  => false,
                'message' => 'ID not found'
            ], 404);
        }
    } 

    // Store new record

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->rules());

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation error',
                'errors'  => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        $job = Designations::create($data);

        return response()->json([
            'status'  => true,
            'message' => 'Designation created successfully',
            'data'    => $job
        ], 201);
    }

    // Validation rules for update (same as store here)
    protected function updatedRules(): array
    {
        return $this->rules();
    }

    // Update existing record
    public function update(Request $request, $id)
    {
        $job = Designations::find($id);
        if (! $job) {
            return response()->json([
                'status'  => false,
                'message' => 'Designation not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), $this->updatedRules());

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation error',
                'errors'  => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();
        $job->update($data);

        return response()->json([
            'status'  => true,
            'message' => 'Designation updated successfully',
            'data'    => $job
        ], 200);
    }

    // Delete record
    public function delete($id)
    {
        $job = Designations::find($id);

        if (! $job) {
            return response()->json([
                'status'  => false,
                'message' => 'Designation not found'
            ], 404);
        }

        $job->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Designation deleted successfully'
        ], 200);
    }
}
