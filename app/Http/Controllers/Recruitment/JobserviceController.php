<?php

namespace App\Http\Controllers\Recruitment;

use App\Models\Recruitment\Jobservice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Traits\ApiFilterTrait;

class JobserviceController extends Controller
{
    use ApiFilterTrait;
    protected function rules(): array
    {
        return [
            'service_name' => 'required|string',
            'status' =>'nullable|string',
        ];
    }

    public function index(Request $request)
    {
        $services = Jobservice::query(); 
        $searchableFields = [
        
        'service_name',
    ];

    $with = []; // add relations if needed

    // apply filters (search, date, status, sort)
    $this->applyFilters($services, $request, $searchableFields);

    // paginate + eager load
        $result = $this->getPaginatedResponse($services, $request, $with);

        return response()->json([
            'status' => true,
            'count'  => $services->count(),
            'data'   => $result
        ], 200);
    }

    public function show($id)
    {
        $service = Jobservice::find($id);

        if (!$service) {
            return response()->json([
                'status' => false,
                'message' => 'Service not found',
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => $service
        ], 200);
    }

    public function store (Request $request)
    {
        $validate = Validator::make ($request->all(), $this->rules());
        if ($validate-> fails()) {
            return response()->json([
            'status' => true,
            'message' => 'validation error',
            'errors' => $validate->errors()
            ],404);
        }
        $data = $validate->validated();
        $service = Jobservice:: create($data);
        return response ()->json([
        'status' => 'true',
        'message'=> 'job service create successfully',
        'data' => $service
        ], 200);
    
    }

    protected function UpdatedRules(): array
    {
        return[
        'service_name' => 'required|string'
        ];
    }
    public function update(Request $request, $id){

        //find the record 
        $service = Jobservice:: Find($id);
        if (!$service){
            return response()->json([
            'status' => false,
            'message'=> 'Jobservice not found '
            
            ], 404);
           
        }
        //validate
        $validate= validator:: make($request->all(), $this->UpdatedRules());
        if (!$service){
            return response()->json([
            'status' => false,
            'message' => 'validation error',
            'error' => validator-> errors
            ],404);


        }


        // Get validated data
        $data = $validator->validated();

        // Update record
        $job->update($data);

        return response()->json([
        'status'=> true,
        'message'=> 'update successfully',
        'data' => $job
        ],200);



    }
    public function delete($id){  

        // Find record
        $job = Jobservice::find($id);

        if (!$job) {
            return response()->json([
                'status' => false,
                'message' => 'Jobservices not found'
            ], 404);
        }

        // Delete record
        $job->delete();

        return response()->json([
            'status' => true,
            'message' => 'jobservices deleted successfully'
        ], 200);
    }

}
