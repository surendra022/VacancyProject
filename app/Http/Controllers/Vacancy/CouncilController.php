<?php

namespace App\Http\Controllers\Vacancy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Council;
use App\Models\Experience;
use App\Traits\ApiFilterTrait;

class CouncilController extends Controller
{
use ApiFilterTrait;


    protected function rules(): array
    {
        return [
       
        'council_institute' => 'required|string',
        'council_type' => 'required|string',
        'council_darta' => 'required|string',
        'council_issue_ad' => 'required|string',
        'council_issue_bs' => 'required|string',
        'council_renew_ad' => 'required|string',
        'council_renew_bs' => 'required|string',
        'council_validity_ad' => 'required|string',
        'council_validity_bs' => 'required|string',
        'document_front' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        'document_back' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120'
        
        ];
    }

    public function index(Request $request)
    {
        // auth
        $user = auth()->user();
        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'Unauthenticated'
            ], 401);
        }
    
        $query = Council::where('user_id', $user->user_id ?? $user->id);
    
        // fields allowed for search
        $searchableFields = [
        'council_institute',
        'council_type',
        'council_darta',
        'council_issue_ad',
        'council_issue_bs',
        'council_renew_ad',
        'council_renew_bs',
        'council_validity_ad',
        'council_validity_bs',
        'document_front',
        'document_back'
        ];
    
        // relations to load
        $with = ['user'];
    
        // apply base filters: search, date range, status, sorting
        $this->applyFilters($query, $request, $searchableFields);
    
        
        // paginate + with()
        $result = $this->getPaginatedResponse($query, $request, $with);
 
        return response()->json([
            'status'  => true,
            'message' => 'Education list',
            'data' => $result,
        ]);
    }

    
    public function show($id)
    {
        $rec = Council::find($id);
        if (!$rec) return response()->json(['status' => false, 'message' => 'Not found'], 404);
        return response()->json(['status' => true, 'data' => $rec], 200);
    }

    
    public function store(Request $request)
    {
        $user = auth()->user();
        if (!$user) return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);

        $validator = Validator::make($request->all(), $this->rules());
        if ($validator->fails()) return response()->json(['status' => false, 'message' => 'validation error', 'errors' => $validator->errors()], 422);

        $data = $validator->validated();
        $data['user_id'] = $user->user_id ?? $user->id;

        foreach (['document_front','document_back'] as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $name = ($user->user_id ?? $user->id).'_'.$field.'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
                $data[$field] = $file->storeAs('council_docs', $name, 'public');
            }
        }

        $council = Council::create($data);
        return response()->json(['status' => true, 'message' => 'Created', 'data' => $council], 201);
    }





    protected function updateRules(): array
    {
        return [
            'council_institute'    => 'required|string',
            'council_type'         => 'required|string',
            'council_darta'        => 'required|string',
            'council_issue_ad'     => 'required|string',
            'council_issue_bs'     => 'required|string',
            'council_renew_ad'     => 'required|string',
            'council_renew_bs'     => 'required|string',
            'council_validity_ad'  => 'required|string',
            'council_validity_bs'  => 'required|string',
    
            'document_front' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'document_back'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
        ];
    }
    
    public function update(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
        }
     
    
        $council = Council::where('council_id', $id)
                        ->where('user_id', $user->user_id ?? $user->id)
                            ->first();
    
        if (!$council) {
            return response()->json(['status' => false, 'message' => 'Not found'], 404);
        }
    
        $validator = Validator::make($request->all(), $this->updateRules());
      
        if ($validator->fails()) {
            return response()->json([
                'status' => false, 
                'message' => 'validation error', 
                'errors' => $validator->errors()
            ], 422);
        }
    
        $data = $validator->validated();
    
        // Handle file uploads - only update if new file is provided
        foreach (['document_front', 'document_back'] as $field) {
            if ($request->hasFile($field)) {
                // Delete old file if exists
                if ($council->$field && Storage::disk('public')->exists($council->$field)) {
                    Storage::disk('public')->delete($council->$field);
                }
                
                $file = $request->file($field);
                $name = ($user->user_id ?? $user->id) . '_' . $field . '_' . 
                        Str::random(8) . '.' . $file->getClientOriginalExtension();
                
                // Use consistent directory name (same as store method)
                $data[$field] = $file->storeAs('council_docs', $name, 'public');
            } else {
                // If no new file, keep the existing one
                unset($data[$field]);
            }
        }
    
        $council->update($data);
        
        return response()->json([
            'status' => true, 
            'message' => 'Updated', 
            'data' => $council->fresh()
        ], 200);
    }


    
    public function destroy(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user) return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);

        $council = Council::where('council_id', $id)->where('user_id', $user->user_id ?? $user->id)->first();
        if (!$council) return response()->json(['status' => false, 'message' => 'Not found'], 404);

        foreach (['document_front','document_back'] as $f) {
            if ($council->$f) Storage::disk('public')->delete($council->$f);
        }

        $council->delete();
        return response()->json(['status' => true, 'message' => 'Deleted'], 200);
    }






   

}
