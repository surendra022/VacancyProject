<?php

namespace App\Http\Controllers\Recruitment;

use App\Models\Recruitment\AddJobs;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Traits\ApiFilterTrait;

class AddJobsController extends Controller
{
    use ApiFilterTrait;
    // Validation rules
    protected function rules(): array
    {
        return [

            'job_title' => 'required|string',
            'designation_id'=> 'required|integer',
            'job_type'=> 'required|string',
            'job_vacancy'=> 'required|string',
            'gender'=> 'nullable|string',
            'minimum_experience'=> 'nullable|string',
            'group_id'=> 'required',
            'sub_group'=> 'required',
            'service_id'=> 'required',
            'amount'=> 'required|string',
            'class_level'=> 'nullable', 
            'last_date_payment'=> 'required|date',
            'last_date_payment_bs'=> 'required|string',
            'date_of_closing'=> 'required|date',
            'date_of_closing_bs'=> 'required|string',
            'short_description'=> 'nullable|string',
            'long_description'=> 'nullable|string',
            'status'=> 'required|integer',
            'training'=> 'nullable|boolean',
            'min_age'=> 'nullable|integer',
            'max_age'=> 'nullable|integer'
        ];
    }

    // List all jobs
    public function index(Request $request)
    {
        $jobs = AddJobs::query();

        $jobs->with('designation');
        
        

        

        $searchableFields = [
        'company_id',
        'job_title',
        'designation_id',
        'job_type',
        'job_vacancy',
        'gender',
        'minimum_experience',
        'group_id',
        'sub_group',
        'service_id',
        'amount',
        'class_level',
        'last_date_payment',
        'last_date_payment_bs',
        'date_of_closing',
        'date_of_closing_bs',
        'short_description',
        'long_description',
        'status',
        'training',
        'min_age'
        


    ];

    $with = []; // add relations if needed

    // apply filters (search, date, status, sort)
    $this->applyFilters($jobs,$request, $searchableFields);

    // paginate + eager load
        $result = $this->getPaginatedResponse($jobs, $request, $with);
        return response()->json([
            'status' => true,
            'message' => 'Jobs fetched successfully',
            'count' => $jobs->count(),
            'data' => $result
        ], 200);
    }

    // Show single job
    public function show($id)
    {
        $job = AddJobs::with('designation')->find($id);
        if (!$job) {
            return response()->json([
                'status' => false,
                'message' => 'Job not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Job found successfully',
            'data' => $job
        ], 200);
    }

    // Store new job
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), $this->rules());



        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message'=> 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
        $data = $validator->validated();
        $data['company_id'] =2;
        $data['min_age'] =2;
        $job = AddJobs::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Job created successfully',
            'data' => $job
        ], 200);
    }

    // Update rules
    protected function updatedRules(): array
    {
        return $this->rules();
    }

    // Update job
    public function update(Request $request, $id)
    {
        $job = AddJobs::find($id);

        if (!$job) {
            return response()->json([
                'status' => false,
                'message' => 'Job not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), $this->updatedRules());

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $job->update($validator->validated());

        return response()->json([
            'status' => true,
            'message' => 'Job updated successfully',
            'data' => $job
        ], 200);
    }

    // Delete job
    public function delete($id)
    {
        $job = AddJobs::find($id);

        if (!$job) {
            return response()->json([
                'status' => false,
                'message'=> 'Job not found'
            ], 404);
        }

        $job->delete();

        return response()->json([
            'status' => true,
            'message' => 'Job deleted successfully',
            'data' => $job
        ], 200);
    }
}
