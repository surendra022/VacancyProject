<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Districts;
use App\Models\Municipalities;

class LookAllDetailsController extends Controller
{

    public function getAllDistricts()
    {
        
        $recs = Districts::select('district_name', 'district_name_np' , 'district_id')->get();

        
        if ($recs->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No districts found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $recs
        ], 200);
    }
    public function getDistrictsByProvince($province_id)
    {
        $recs = Districts::where('province_id', $province_id)->get();

        if ($recs->isEmpty()) {
            return response()->json(['status' => false, 'message' => 'No districts found for this province'], 404);
        }

        return response()->json(['status' => true, 'data' => $recs], 200);
    }



    public function getMunicipalitiesByDistrict($district_id)
    {
        $recs = Municipalities::where('district_id', $district_id)->get();

        if ($recs->isEmpty()) {
            return response()->json(['status' => false, 'message' => 'No districts found for this province'], 404);
        }

        return response()->json(['status' => true, 'data' => $recs], 200);
    }

    
public function getProvince()
{
    $province = [
        [
            "province_id" => 1,
            "province_name" => "Koshi Province",
            "province_name_np" => "कोशी प्रदेश",
            "status" => 1
        ],
        [
            "province_id" => 2,
            "province_name" => "Madhesh Province",
            "province_name_np" => "मधेश प्रदेश",
            "status" => 1
        ],
        [
            "province_id" => 3,
            "province_name" => "Bagmati Province",
            "province_name_np" => "बाग्मती प्रदेश",
            "status" => 1
        ],
        [
            "province_id" => 4,
            "province_name" => "Gandaki Province",
            "province_name_np" => "गण्डकी प्रदेश",
            "status" => 1
        ],
        [
            "province_id" => 5,
            "province_name" => "Lumbini Province",
            "province_name_np" => "लुम्बिनी प्रदेश",
            "status" => 1
        ],
        [
            "province_id" => 6,
            "province_name" => "Karnali Province",
            "province_name_np" => "कर्णाली प्रदेश",
            "status" => 1
        ],
        [
            "province_id" => 7,
            "province_name" => "Sudurpashchim Province",
            "province_name_np" => "सुदूरपश्चिम प्रदेश",
            "status" => 1
        ]
    ];

    return response()->json([
        'status' => true,
        'data' => $province
    ], 200);
}

public function getAllOptions()
{
    $data = [
        'caste' => [
            'ब्राह्मण', 'छेत्री', 'नेवार', 'शेर्पा', 'ठकुरी',
            'राई', 'थारू', 'मगर', 'राउटे', 'यादव', 'दलित', 'अन्य'
        ],

        'religion' => [
            'हिन्दु', 'बौद्ध', 'मुस्लिम', 'ईसाई', 'जैन', 'सिख', 'अन्य'
        ],

        'employment' => [
        'Government', 'Non-Government',
        'Faculty of Management', 'Faculty of Science',
        'Engineering', 'Science', 'Others'
        ],

        'education_type'=> [
        'Government',' Non-government'],

        'tongue' => [
            'मैथिली', 'भोजपुरी', 'नेवारी', 'तामाङ', 'अन्य'
        ],

        'education_level' => [
            'Primary Education', 'Secondary Education',
            'Higher Secondary Education', 'Higher Education'
        ],

        'occupation' => [
            'Service holder', 'Business', 'Labor', 'Agriculture', 'Other'
        ],

        'mother_occupation' => [
            'Service holder', 'Business', 'Labor',
            'Agriculture', 'House Wife', 'Other'
        ],

        'board_name' => [
            'Agriculture and Forestry University,Chitwan',
            'Far-western University,Kanchanpur',
            'Kathmandu University,Dhulikhel',
            'Mid Western University,Birendranagar',
            'Nepal Open University,Lalitpur',
            'Pokhara University,Pokhara',
            'Purbanchal University,Biratnagar',
            'Tribhuvan University,Kirtipur',
            'HSEB/NEB',
            'Government of Nepal',
            'CTEVT',
            'Other'
        ],

        'education_level_type' => [
            'SLC/SEE', '+2/PCL', 'Diploma', 'Bachelors',
            'Masters', 'MPhil', 'PhD', 'others'
        ],

        'education_faculty' => [
            'Faculty of Law', 'Agriculture',
            'Faculty of Humanities and Social Sciences',
            'Education', 'Faculty of Management',
            'Faculty of Science', 'Engineering',
            'Science', 'Others'
        ],

            

        'council_type' => ['Permanent', 'Temporary'],

        'experience_remark' => ['New Appointment', 'Promotion', 'Transfer'],

        'marital_status' => ['Single', 'Married'],

        'regions' => ['Hills', 'Mountains', 'Terai'],

        'educated_status' => ['Literate', 'Illiterate'],
        'educated' => ['Educated', 'Uneducated'],
        'employment_type' => ['Permanent', 'Temporary' ,'Contract']
        ];

    

    return response()->json([
        'status' => true,
        'data' => $data,
    ], 200);
}


}
