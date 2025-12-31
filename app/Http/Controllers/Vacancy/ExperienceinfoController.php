<?php

namespace App\Http\Controllers\vacancy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Experience;
use App\Traits\ApiFilterTrait;

class ExperienceinfoController extends Controller
{

    use ApiFilterTrait;

    protected function rules(): array
    {
        return [
        
        'experience_type' => 'required|string',
        'experience_organization_name' => 'required|string',
        'experience_organization_address' => 'required|string',
        'experience_post' => 'required|string',
        'experience_service' => 'required|string',
        'exprience_group' => 'required|string',
        'experience_sub_group' => 'required|string',
        'experience_class' => 'required|string',
        'experience_remarks' => 'required|string',
        'experience_employment_status' => 'required|string',
        'experience_employment_type' => 'required|string',
        'experience_employment_duration_start_ad' => 'required|string',
        'experience_employment_duration_start_bs' => 'required|string',
        'experience_employment_duration_end_ad' => 'required|string',
        'experience_employment_duration_end_bs' => 'required|string',
        'experience_certificate' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120'
        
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
    
        $query = Experience::where('user_id', $user->user_id ?? $user->id);
    
        // fields allowed for search
        $searchableFields = [
        'experience_type',
        'experience_organization_name',
        'experience_organization_address',
        'experience_post',
        'experience_service',
        'exprience_group',
        'experience_sub_group',
        'experience_class',
        'experience_remarks',
        'experience_employment_status',
        'experience_employment_type',
        'experience_employment_duration_start_ad',
        'experience_employment_duration_start_bs',
        'experience_employment_duration_end_ad',
        'experience_employment_duration_end_bs',
        'experience_certificate'
            
            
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
        $rec = Experience::find($id);
        if (!$rec) return response()->json(['status' => false, 'message' => 'Not found'], 404);
        return response()->json(['status' => true, 'data' => $rec], 200);
    }
    
    
    public function store(Request $request)
    {
        $user = $request->user();
        if (!$user) return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
        
        $validator = Validator::make($request->all(), $this->rules());
        if ($validator->fails()) return response()->json(['status' => false, 'message' => 'validation error', 'errors' => $validator->errors()], 422);

        $data = $validator->validated();
        $data['user_id'] = $user->user_id ?? $user->id;

        foreach (['experience_certificate'] as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $name = $data['user_id'].'_'.$field.'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
                $data[$field] = $file->storeAs('ExperienceInfo_docs', $name, 'public');
            }
        }

        $experience = Experience::create($data);
        return response()->json(['status' => true, 'message' => 'Created', 'data' => $experience], 201);
    }

    protected function getAllByUpdateRules(): array
    {
        return [
        
        'experience_type' => 'required|string',
        'experience_organization_name' => 'required|string',
        'experience_organization_address' => 'required|string',
        'experience_post' => 'required|string',
        'experience_service' => 'required|string',
        'exprience_group' => 'required|string',
        'experience_sub_group' => 'required|string',
        'experience_class' => 'required|string',
        'experience_remarks' => 'required|string',
        'experience_employment_status' => 'required|string',
        'experience_employment_type' => 'required|string',
        'experience_employment_duration_start_ad' => 'required|string',
        'experience_employment_duration_start_bs' => 'required|string',
        'experience_employment_duration_end_ad' => 'required|string',
        'experience_employment_duration_end_bs' => 'required|string',
        'experience_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
        
        ];
    }

    
    public function update(Request $request, $id)
    {
        $user = $request->user();
        if (!$user) return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);

        $experience = Experience::where('experience_id', $id)->where('user_id', $user->user_id ?? $user->id)->first();
        if (!$experience) return response()->json(['status' => false, 'message' => 'Not found'], 404);
    
        $validator = Validator::make($request->all(), $this->getAllByUpdateRules());
        if ($validator->fails()) return response()->json(['status' => false, 'message' => 'validation error', 'errors' => $validator->errors()], 422);

        $data = $validator->validated();
    
        foreach (['experience_certificate'] as $field) {
            if ($request->hasFile($field)) {
                if ($experience->$field) Storage::disk('public')->delete($experience->$field);
                $file = $request->file($field);
                $name = ($user->user_id ?? $user->id).'_'.$field.'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
                $data[$field] = $file->storeAs('ExperienceInfo_docs', $name, 'public');
            }
        }

        $experience->update($data);
        return response()->json(['status' => true, 'message' => 'Updated', 'data' => $experience->fresh()], 200);
    }

    
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        if (!$user) return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);

        $experience = Experience::where('experience_id', $id)->where('user_id', $user->user_id ?? $user->id)->first();
        if (!$experience) return response()->json(['status' => false, 'message' => 'Not found'], 404);

        foreach (['experience_certificate'] as $f) {
            if ($experience->$f) Storage::disk('public')->delete($experience->$f);
        }

        $experience->delete();
        return response()->json(['status' => true, 'message' => 'Deleted'], 200);
    }

}