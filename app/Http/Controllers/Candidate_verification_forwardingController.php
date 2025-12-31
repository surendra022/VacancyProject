<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Candidate_verification_forwarding;
use Illuminate\Support\Facades\Validator;
use App\Models\Candidate;
class Candidate_verification_forwardingController extends Controller
{
    protected function rules(): array
        {
            return [
            'candidate_id' => 'required|integer',
            'comment'      => 'nullable|string' ,
            'approved_by' => 'required|integer', 
            
        ];
    }

    public function showAllCandidateVerificationForwarding(Request $request){
    $forward = Candidate_verification_forwarding::all(); 
        if (!$forward){
            return response()->json([
            'status'=> false,
            'message'=> 'not show'
            ],404); 
        }
        return response()->json([
        'status'=> true,
        'message' => 'show successfuly',
        'data'=> $forward
        ],200);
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
                'message' => 'validation error',
                'errors' => $validator->errors()
            ], 422);
        }
    
        $data = $validator->validated();
    
        $candidate = Candidate::find($data['candidate_id']);
        if (!$candidate) {
            return response()->json([
                'status' => false,
                'message' => 'Candidate not found'
            ], 404);
        }

        
        $data['feedback'] = $candidate->response_data; 
        $data['status'] = 4;
        $data['verified_by'] = $user->user_id;
        
    
        
        $verification = Candidate_verification_forwarding::create($data);
    
        return response()->json([
            'status' => true,
            'message' => 'Created successfully',
            'data' => $verification
        ], 201);
    }
    
        

} 
