<?php
namespace App\Http\Controllers\Vacancy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Education;
use App\Traits\ApiFilterTrait; 



class EducationController extends Controller
{
    
    use ApiFilterTrait; 



//Rules for validation
    public function rules(): array
    {
        return [
            
            'board_name'                => 'required|string',
            'education_level'           => 'required|string',
            'education_faculty'         => 'required|string',
            'education_gpa'             => 'required|string',
            'education_grade'           => 'required|string',
            'education_major'           => 'required|string',
            'education_description'     => 'nullable|string',
            'education_type'            => 'required|string',
            'education_pass_date_ad'    => 'required|string',
            'education_pass_date_bs'    => 'required|string',
            'education_transcript'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'education_character'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'education_equivalent'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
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
    
        $query = Education::where('user_id', $user->user_id ?? $user->id);
    
        // fields allowed for search
        $searchableFields = [
            'board_name',
            'education_level',
            'education_faculty',
            'education_gpa',
            'education_grade',
            'education_major',
            'education_description',
            'education_type',
            'education_pass_date_ad',
            'education_pass_date_bs',
            'education_transcript',
            'education_character',
            'education_equivalent'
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
        $user = auth()->user();
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
        }

        $rec = Education::where('educations_id', $id)
            ->where('user_id', $user->user_id ?? $user->id)
            ->first();

        if (!$rec) {
            return response()->json(['status' => false, 'message' => 'Not found'], 404);
        }

        return response()->json(['status' => true, 'data' => $rec], 200);
    }

    
    public function store(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
        }

        $validator = Validator::make($request->all(), $this->rules());
        if ($validator->fails()) {
            return response()->json(['status' => false, 'message' => 'validation error', 'errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['user_id'] = $user->user_id ?? $user->id;

        foreach (['education_transcript', 'education_character', 'education_equivalent'] as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $name = ($user->user_id ?? $user->id) . '_' . $field . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                $data[$field] = $file->storeAs('council_docs', $name, 'public');
            }
        }

        $education = Education::create($data);
        return response()->json(['status' => true, 'message' => 'Created', 'data' => $education], 201);
    }






 public function UpdateRules(): array
    {
        return [
            
            'board_name'                => 'required|string',
            'education_level'           => 'required|string',
            'education_faculty'         => 'required|string',
            'education_gpa'             => 'required|string',
            'education_grade'           => 'required|string',
            'education_major'           => 'required|string',
            'education_description'     => 'nullable|string',
            'education_type'            => 'required|string',
            'education_pass_date_ad'    => 'required|string',
            'education_pass_date_bs'    => 'required|string',
            'education_transcript'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'education_character'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'education_equivalent'      => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ];
    }



public function update(Request $request, $id)
{
    $user = auth()->user();
    if (!$user) {
        return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
    }

    $education = Education::where('educations_id', $id)
        ->where('user_id', $user->user_id ?? $user->id)
        ->first();

    if (!$education) {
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


    // Handle file uploads safely
    foreach (['education_transcript','education_character','education_equivalent'] as $field) {
        if ($request->hasFile($field)) {
            if ($education->$field && Storage::disk('public')->exists($education->$field)) {
                Storage::disk('public')->delete($education->$field);
            }
            $file = $request->file($field);
            $name = ($user->user_id ?? $user->id).'_'.$field.'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
            $data[$field] = $file->storeAs('education_docs', $name, 'public');
        }
    }
    

    $education->update($data);

    return response()->json([
        'status' => true,
        'message' => 'Updated',
        'data' => $education->fresh()
    ], 200);
}


    
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        if (!$user) return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);

        $education = Education::where('educations_id', $id)->where('user_id', $user->user_id ?? $user->id)->first();
        if (!$education) return response()->json(['status' => false, 'message' => 'Not found'], 404);

        foreach (['education_transcript','education_character','education_equivalent'] as $f) {
            if ($education->$f) Storage::disk('public')->delete($education->$f);
        }

        $education->delete();
        return response()->json(['status' => true, 'message' => 'Deleted'], 200);
    }
}
