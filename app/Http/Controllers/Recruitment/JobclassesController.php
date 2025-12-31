<?php

namespace App\Http\Controllers\Recruitment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Recruitment\Jobclasses;
use App\Traits\ApiFilterTrait;

class JobclassesController extends Controller
{
    use ApiFilterTrait;
    protected function rules(): array
    {
        return [
            'class_name'    => 'required|string',
            'min_apply_age' => 'nullable|integer',
            'max_apply_age' => 'nullable|integer',
            'status' =>'nullable|string',
        ];
    }

    public function index(Request $request)
    {
        $classes = Jobclasses::query();
        
        $searchableFields = [
        'class_name',
        'min_apply_age',
        'max_apply_age'

    ];

    $with = []; // add relations if needed

    // apply filters (search, date, status, sort)
    $this->applyFilters($classes, $request, $searchableFields);

    // paginate + eager load
        $result = $this->getPaginatedResponse($classes, $request, $with);

        return response()->json([
            'status' => true,
            'count'  => $classes->count(),
            'data'   => $result
        ], 200);
    }

    public function show($id)
    {
        $class = Jobclasses::where('job_class_id', $id)->first();

        if (! $class) {
            return response()->json([
                'status'  => false,
                'message' => 'ID not found'
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Show successfully',
            'data'    => $class
        ], 200);
    }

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

        $data  = $validator->validated();
        $class = Jobclasses::create($data); // returns created model (with id)

        return response()->json([
            'status'  => true,
            'message' => 'Created successfully',
            'data'    => $class
        ], 201);
    }

    // Use consistent name for update rules
    protected function updateRules(): array
    {
        return $this->rules();
    }

    public function update(Request $request, $id)
    {
        $class = Jobclasses::where('job_class_id', $id)->first();

        if (! $class) {
            return response()->json([
                'status'  => false,
                'message' => 'ID not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), $this->updateRules());

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation error',
                'errors'  => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        // update the found instance
        $class->update($data);

        return response()->json([
            'status'  => true,
            'message' => 'Updated successfully',
            'data'    => $class
        ], 200);
    }

    public function delete($id)
    {
        $class = Jobclasses::where('job_class_id', $id)->first();

        if (! $class) {
            return response()->json([
                'status'  => false,
                'message' => 'ID not found'
            ], 404);
        }

        $class->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Deleted successfully'
        ], 200);
    }
}
