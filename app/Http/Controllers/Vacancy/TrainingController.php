<?php

namespace App\Http\Controllers\vacancy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Training;
use App\Models\Education;
use App\Traits\ApiFilterTrait;

class TrainingController extends Controller
{
    use ApiFilterTrait;
    protected function rules(): array
    {
        return [
        
        'training_institute'  => 'required|string|max:255',
        'training_name'       => 'required|string|max:255',
        'training_gpa'        => 'required|numeric',
        'training_grade'      => 'required|string|max:50',
        'training_from_ad'    => 'required|date',        
        'training_from_bs'    => 'required|string',      
        'training_to_ad'      => 'required|date',
        'training_to_bs'      => 'required|string', 
        'trainig_document'=>  'required|file|mimes:pdf,jpg,jpeg,png|max:5120'
    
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
    
        $query = Training::where('user_id', $user->user_id ?? $user->id);
    
        // fields allowed for search
        $searchableFields = [
        'training_institute',
        'training_name',
        'training_gpa',
        'training_grade',
        'training_from_ad',
        'training_from_bs',
        'training_to_ad',
        'training_to_bs',
        'trainig_document'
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
        $rec = Training::find($id);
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

        foreach (['trainig_document'] as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $name = $data['user_id'].'_'.$field.'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
                $data[$field] = $file->storeAs('trainingInfo_docs', $name, 'public');
            }
        }

        $training = Training::create($data);
        return response()->json(['status' => true, 'message' => 'Created', 'data' => $training], 201);
    }
    protected function getAllByUpdateRules(): array
    {
        return [
       
        'training_institute'  => 'required|string|max:255',
        'training_name'       => 'required|string|max:255',
        'training_gpa'        => 'required|numeric',
        'training_grade'      => 'required|string|max:50',
        'training_from_ad'    => 'required|date',        
        'training_from_bs'    => 'required|string',      
        'training_to_ad'      => 'required|date',
        'training_to_bs'      => 'required|string', 
        'trainig_document'=>  'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120'
    
        ];
    }

    
    public function update(Request $request, $id)
    {
        $user = $request->user();
        if (!$user) return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);

        $training = Training::where('training_id', $id)->where('user_id', $user->user_id ?? $user->id)->first();
        if (!$training) return response()->json(['status' => false, 'message' => 'Not found'], 404);

        $validator = Validator::make($request->all(), $this->getAllByUpdateRules());
        if ($validator->fails()) return response()->json(['status' => false, 'message' => 'validation error', 'errors' => $validator->errors()], 422);

        $data = $validator->validated();

        foreach (['training_document'] as $field) {
            if ($request->hasFile($field)) {
                if ($training->$field) Storage::disk('public')->delete($training->$field);
                $file = $request->file($field);
                $name = ($user->user_id ?? $user->id).'_'.$field.'_'.Str::random(8).'.'.$file->getClientOriginalExtension();
                $data[$field] = $file->storeAs('trainingInfo_docs', $name, 'public');
            }
        }

        $training->update($data);
        return response()->json(['status' => true, 'message' => 'Updated', 'data' => $training->fresh()], 200);
    }

    
    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        if (!$user) return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);

        $training = Training::where('training_id', $id)->where('user_id', $user->user_id ?? $user->id)->first();
        if (!$training) return response()->json(['status' => false, 'message' => 'Not found'], 404);

        foreach (['training_document'] as $f) {
            if ($training->$f) Storage::disk('public')->delete($training->$f);
        }

        $training->delete();
        return response()->json(['status' => true, 'message' => 'Deleted'], 200);
    }
}
