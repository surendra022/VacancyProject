<?php
namespace App\Http\Controllers\Recruitment;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Recruitment\Jobgroups;
use App\Traits\ApiFilterTrait;

class JobgroupsController extends Controller
{
    use ApiFilterTrait;
    //  Validation rules for CREATE
    protected function rules(): array 
    {
        return [
            'group_name' => 'required|string',
            'status' =>'nullable|string',
        ];
    }

    //  Get all job groups
    public function index(Request $request)
    {
        // Fetch all job groups from database
        $query = Jobgroups::query();

        $searchableFields = [
        'group_name',
        'job_group_id'
       
    ];
    $with = []; // add relations if needed

    // apply filters (search, date, status, sort)
    $this->applyFilters($query, $request, $searchableFields);
    //dd($query->toSql(), $query->getBindings());


    // paginate + eager load
    $result = $this->getPaginatedResponse($query, $request, $with);


        return response()->json([
            'status' => true,
            'message' => 'successfully',
            'data'   => $result          
        ], 200);
    }

    // Get one job group by ID
    public function show($id)
    {
        // Fetch single record by custom PK job_group_id
        $groups = Jobgroups::where('job_group_id', $id)->first();

        // If not found, return error
        if (!$groups) {
            return response()->json([
                'status'  => false,
                'message' => 'JobGroup not found'
            ], 404);
        }

        // Return data if found
        return response()->json([
            'status'  => true,
            'data'    => $groups
        ], 200);
    }

    //  Create new job group
    public function store(Request $request)
    {
        // Validate request data
        $validated = Validator::make($request->all(), $this->rules());

        // If validation fails return errors
        if ($validated->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation error',
                'errors'  => $validated->errors()
            ], 422);
        }

        // Get validated data only
        $data = $validated->validated();

        // Insert into database
        $groups = Jobgroups::create($data);

        return response()->json([
            'status'  => true,
            'message' => 'Created successfully',
            'data'    => $groups
        ], 200);
    }

    //  Validation rules for UPDATE
    protected function updatedRules(): array
    {
        return [
            'group_name' => 'required|string',
            'status' =>'nullable|string',
        ];
    }

    //  Update job group
    public function update(Request $request, $id)
    {
        // Fetch record
        $groups = Jobgroups::where('job_group_id', $id)->first();

        // If ID not found return error
        if (!$groups) {
            return response()->json([
                'status'  => false,
                'message' => 'Data not found',
            ], 404);
        }

        // Validate update data
        $validate = Validator::make($request->all(), $this->updatedRules());

        // Return validation error if fails
        if ($validate->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validation error',
                'errors'  => $validate->errors()
            ], 422);
        }

        // Get validated data
        $data = $validate->validated();

        // Update record
        $groups->update($data);

        return response()->json([
            'status'  => true,
            'message' => 'Updated successfully',
            'data'    => $groups
        ], 200);
    }

    //  Delete job group
    public function delete($id)
    {
        // Fetch record by job_group_id
        $groups = Jobgroups::where('job_group_id', $id)->first();

        // If not found return error
        if (!$groups) {
            return response()->json([
                'status' => false,
                'message'=> 'ID not found'
            ], 404);
        }

        // Delete record
        $groups->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Deleted successfully',
            'data' => $groups 
        ], 200);
    }
}
