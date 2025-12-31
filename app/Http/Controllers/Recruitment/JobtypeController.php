<?php
namespace App\Http\Controllers\Recruitment;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Recruitment\Jobtype;
use App\Traits\ApiFilterTrait;
class JobtypeController extends Controller
            {
                use ApiFilterTrait;
            protected function rules(): array 
            {
                return [
                'job_type' => 'required|string', 
                'isinternal' => 'nullable|integer',
                'isfemale' => 'nullable|integer',
                'isprimary' => 'nullable|integer',
                'ispromotion' =>'nullable|integer',
                'status' =>'nullable|string',
                ]; 
            }


                public function index(Request $request)
                {
                    $rows = Jobtype::query(); 
                    $searchableFields = [
                    'job_type',
                    'isinternal',
                    'isfemale',
                    'isprimary',
                    'ispromotion' 
                ];
            
                $with = []; // add relations if needed
            
                // apply filters (search, date, status, sort)
                $this->applyFilters($rows, $request, $searchableFields);
            
                // paginate + eager load
                    $result = $this->getPaginatedResponse($rows, $request, $with);

                    return response()->json([
                        'status' => true,
                        'count'  => $rows->count(), // optional
                        'data'   => $result
                    ], 200);
                }

                public function show($id){
                
                    $rect = Jobtype::find($id);
                    if (!$rect) {
                        return response()->json([
                            'status' => false,
                            'message' => 'Jobtype not found'
                        ], 404);
                    }

                    return response()->json([
                        'status' => true,
                        'data' => $rect
                    ], 200);
                
                
            }
            public function store (Request $request){

            $validator= Validator:: make($request->all(), $this->rules());

            if ($validator->fails()) {
                return response()->json(
                    ['status' => false, 
                    'message' => 'validation error',
                    'errors' => $validator->errors()
                    ], 422);


            }
            $data = $validator->validated();

            $job = Jobtype::create($data);
            
            return response()->json([
            'status'=> true,
            'message' => 'Jobtype created successfully',
            'data' => $job
            ], 200);

            }

            protected function UpdatedRules(): array
            {
                return [
                'job_type' => 'required|string', 
                'isinternal' => 'required|integer',
                'isfemale' => 'nullable|integer',
                'isprimary' => 'required|integer',
                'ispromotion' => 'required|integer'
                
                ];
            }

            public function update (Request $request, $id ){

                //Find the record
                $job = Jobtype:: find($id);
                if(!$job) {
                    return response ()-> json ([
                    'ststus' => false,
                    'message' => 'Jobtype not found'
                    ], 404  );
                }

                // Validate
                $validator = validator:: make ($request->all(), $this->UpdatedRules());

                if ($validator-> fails()){
                    return response ()->json([
                    'status' => false,
                    'message'=> 'validation error',
                    'error' => $validator->error()
                    ], 422);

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
            $job = Jobtype::find($id);

            if (!$job) {
                return response()->json([
                    'status' => false,
                    'message' => 'Jobtype not found'
                ], 404);
            }

            // Delete record
            $job->delete();

            return response()->json([
                'status' => true,
                'message' => 'jobtype deleted successfully'
            ], 200);

            }
            }


