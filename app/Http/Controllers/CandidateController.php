<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Traits\ApiFilterTrait;
use App\Models\Cierpusers;
use App\Models\Candidate_verification_forwarding;

class CandidateController extends Controller
{
    use ApiFilterTrait;
    
    protected function rules(): array
    {
        return [
            
            'job_type_id' =>'required|string',  
            'job_id'         => 'required|integer',
            'designation_id' => 'required|integer',
        ];
    }

    
    public function index(Request $request)
    {
        $user = auth()->user();
    
        if (! $user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }
        
    
        
        $query = Candidate::with('job') 
            ->with('designation')
            ->with('staff'); 
    
        
        $searchableFields = [
            'job_type_id',
            'job_id',
            'designation_id',
        ];
    
        
        $with = ['staff'];
    
        
        $this->applyFilters($query, $request, $searchableFields);
    
        
        $result = $this->getPaginatedResponse($query, $request, $with);
    
        return response()->json([
            'status'  => true,
            'message' => 'Candidates fetched successfully',
            'count'   => is_object($result) && method_exists($result, 'total')
                            ? $result->total()
                            : count($result),
            'data'    => $result
        ], 200);
    }


    public function store(Request $request)
    {
        $user = auth()->user();
        if (! $user) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated'
            ], 401);
        }
    
        $validator = Validator::make($request->all(), $this->rules());
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }
    
        $data = $validator->validated();
        $data['application_status'] =4;  
        $data['company_id'] = 2;
        $data['staff_id']   = $user->user_id;
    
        $candidate = Candidate::create($data);
    
        return response()->json([
            'status'  => true,
            'message' => 'Created successfully',
            'data'    => $candidate
        ], 201);
    }
    

    
    public function myApplication()
{
    $user = auth()->user();
    if (! $user) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthenticated'
        ], 401);
    }

    $staffId = $user->user_id;
    

    $candidates = Candidate::where('staff_id', $user->user_id)
        ->with(['staff', 'job', 'designation']) 
        ->orderBy('created_at', 'desc')
        ->get();

    return response()->json([
        'status'  => true,
        'message' => 'My applications fetched successfully',
        'data'    => $candidates
    ], 200);
}

public function candidateGetById(Request $request) 
{
    
    

    $candidate = Candidate::with(['staff','educations','trainings','councils','experiences'])->where('candidate_id', $request->id)->first();
    



    /* $userinformations = array();

    $userinformations['personalInfo'] = Cierpusers::where('user_id', $candidate->staff_id)->first();
    $userinformations['educationsinfo'] = Cierpusers::where('user_id', $candidate->staff_id)->first();
    


    $candidate->user_infomation = $userinformations;
    */


    if (! $candidate) {
        return response()->json([
            'status'  => false,
            'message' => 'Candidate not found',
        ], 404);
    }

    return response()->json([
        'status'  => true,
        'message' => 'Successfully fetched',
        'data'    => $candidate,
    ], 200);
}



}
    