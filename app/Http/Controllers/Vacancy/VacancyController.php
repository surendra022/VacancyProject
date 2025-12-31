<?php

namespace App\Http\Controllers\Vacancy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Cierpusers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class VacancyController extends Controller
{
    public function index()
    {
        return response()->json(['status' => true, 'data' => Cierpusers::all()], 200);
    }



    public function getPersonalInfo(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'Unauthenticated'], 401);
        }

        $record = Cierpusers::where('user_id', $user->user_id)->first();
        if (!$record) {
            return response()->json(['status' => false, 'message' => 'No personal info found'], 404);
        }

        return response()->json(['status' => true, 'data' => $record], 200);
    }

    public function getContactInfo(Request $request)
    {
        return $this->getPersonalInfo($request); 
    }

    public function getOthersInfo(Request $request)
    {
        return $this->getPersonalInfo($request); 
    }

    public function getDocumentInfo(Request $request)
    {
        return $this->getPersonalInfo($request); 
    }

  
    
    public function personalInfo(Request $request)
    {
        $user_id = auth()->user()->user_id;
        $rules = [
            'first_name'              => 'required|string',
            'middle_name'             => 'nullable|string',
            'last_name'               => 'required|string',
            'first_name_np'           => 'required|string',
            'middle_name_np'          => 'nullable|string',
            'last_name_np'            => 'required|string',
            'father_first_name'       => 'required|string',
            'father_middle_name'      => 'nullable|string',
            'father_last_name'        => 'required|string',
            'mother_first_name'       => 'required|string',
            'mother_middle_name'      => 'nullable|string',
            'mother_last_name'        => 'required|string',
            'grandfather_first_name'  => 'required|string',
            'grandfather_middle_name' => 'nullable|string',
            'grandfather_last_name'   => 'required|string',
            'spouse_first_name'       => 'nullable|string',
            'spouse_middle_name'      => 'nullable|string',
            'spouse_last_name'        => 'nullable|string',
            'gender'                  => 'required|string',
            'dob_bs'                  => 'required|string',
            'dob_ad'                  => 'required|date',
            'national_id'             => 'required|string',
            'citizenship_id'          => 'required|string',
            'citizenship_district'    => 'required|string',
            'citizenship_bs'          => 'required|string',
            'citizenship_ad'          => 'required|date',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors() 
            ], 422);
        }

        $data = $validator->validated();

        
        Cierpusers::where('user_id', $user_id)->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Personal info updated successfully.',
            'data' => $data
        ], 200);
    }
    //contact info



    public function contactInfo(Request $request)
    {
        $user_id = auth()->user()->user_id;
        $rules = [
        'address_1'        => 'required|string|max:255',
        'address_2'        => 'nullable|string|max:255',
        'city'             => 'required|string|max:255',
        'state'            => 'required|string|max:255',
        'city_id'          => 'nullable|integer',
        'state_id'         => 'nullable|integer',
        'municipality'     => 'required|string|max:255',
        'zipcode'          => 'nullable|numeric',
        'country'          => 'nullable|string|max:255',
    
        'state_t'          => 'nullable|string|max:255',
        'city_t'           => 'nullable|string|max:255',
        'state_id_t'       => 'nullable|integer',
        'city_id_t'        => 'nullable|integer',
        'contact_number'   => 'required|string|max:14',
        'municipality_t'   => 'nullable|string|max:255',
        'address_1_t'      => 'nullable|string|max:255',
        'address_2_t'      => 'nullable|string|max:255',
        'ward_no'          => 'nullable|numeric',
        'home_no'          => 'nullable|string|max:255',
        'ward_no_t'        => 'nullable|numeric',
        'home_no_t'        => 'nullable|string|max:255',
        'phone_no'         => 'required|string|max:20',  

        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors() 
            ], 422);
        }

        $data = $validator->validated();

        
        Cierpusers::where('user_id', $user_id)->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Personal info updated successfully.',
            'data' => $data
        ], 200);
    }
    public function othersInfo(Request $request)
    {
        $user_id = auth()->user()->user_id;

        $rules = [
    'user_caste'                  => 'required|string|max:255',
    'user_religion'               => 'required|string|max:255',
    'user_marital'                => 'required|string|max:255',
    'user_employment'             => 'required|string|max:255',
    'user_tongue'                 => 'required|string|max:255',
    'user_phycial'                => 'required|string|max:255',
    
    'user_father_qualification'   => 'nullable|string|max:255',
    'user_father_qualification_id'=> 'nullable|string|max:255',
    'user_mother_qualification'   => 'nullable|string|max:255',
    'user_mother_qualification_id'=> 'nullable|string|max:255',
    
    'user_father_lavel'           => 'nullable|string|max:255',
    'user_father_occupation'      => 'nullable|string|max:255',
    'user_mother_lavel'           => 'nullable|string|max:255',
    'user_mother_occupation'      => 'nullable|string|max:255',
    
    'user_geoarea'                => 'required|string|max:255',

        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors() 
            ], 422);
        }

        $data = $validator->validated();

        
        Cierpusers::where('user_id', $user_id)->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Personal info updated successfully.',
            'data' => $data
        ], 200);
    }
    public function documentInfo(Request $request)
    {
        $user_id = auth()->user()->user_id;

        $rules = [
        'profile_photo' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        'signature_img' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        'citizen_back_img' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        'equivalence_image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        'handicaft_image' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        'others_image' => 'required|image|mimes:jpg,jpeg,png|max:5120',
        

        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            
            return response()->json([
                'status' => false,
                'message' => 'validation error',
                'errors' => $validator->errors() 
            ], 422);
        }


        $data = $validator->validated();


$fileFields = [
    'profile_photo',
    'signature_img',
    'citizen_back_img',
    'equivalence_image',
    'handicaft_image',
    'others_image',
];

foreach ($fileFields as $field) {
    if ($request->hasFile($field)) {
        $file = $request->file($field);
        
        $filename = $user_id . '_' . $field . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        
        $path = $file->storeAs('user_docs', $filename, 'public'); // storage/app/public/user_docs/...
        $data[$field] = $path; 
    }
}


Cierpusers::where('user_id', $user_id)->update($data);

$responseData = $data;
foreach ($fileFields as $field) {
    if (!empty($responseData[$field])) {
        $responseData[$field . '_url'] = Storage::disk('public')->url($responseData[$field]);
    }
}

return response()->json([
    'status' => true,
    'message' => 'Personal info updated successfully.',
    'data' => $responseData
], 200);
    }


    
}

