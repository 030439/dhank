<?php

namespace App\Services;

use App\Traits\QueryTrait;
use App\Traits\HandlesTransactions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Exception;
class InventoryService
{
    //
    use QueryTrait,HandlesTransactions;

    protected $table;
    protected $request;

    public function __construct(Request $request)
    {
        $this->table = 'contacts'; // Define the table name for users
        $this->request = $request; // Inject Request
    }

    public function getAll()
    {
        // Use request parameters with fallback defaults
        $perPage = $this->request->input('length', 10);
        $page = $this->request->input('page', 1);
        $joins = $this->request->input('joins', []);
        $orderColumn = $this->request->input('orderColumn', 'id');
        $orderDirection = $this->request->input('orderDirection', 'asc');
        $groupBy = $this->request->input('groupBy', []);
        $having = $this->request->input('having', []);
        $paginate = $this->request->input('paginate', true);
        $draw=$this->request->get('draw');
        $searchValue = $this->request->get('search')['value']; // This is the value you want to search for
        
        $columns = [
            'contacts.id',
            'contacts.name',
            'contacts.phone',
            'contacts.cnic',
            'contacts.address',
            'contacts.opening_balance',
            'contacts.opening_balance_type',
            'contact_type.name  as type',
        ];
        $joins = [
            [
                'table' => 'contact_type',
                'first' => 'contacts.type',
                'operator' => '=',
                'second' => 'contact_type.id',
                'type'=>'leftJoin'
            ],
        ];
        // Initialize an array for the conditions
        $filters = [];

        if (!empty($searchValue)) {
            // Using an associative array instead of a nested array
            $filters['company_name'] = '%' . $searchValue . '%'; // This will be like 'name' => '%searchValue%'
            $filters['name'] = '%' . $searchValue . '%';
            $filters['phone'] = '%' . $searchValue . '%';
            $filters['cnic'] = '%' . $searchValue . '%';
            $filters['opening_balance_type'] = '%' . $searchValue . '%';
            $filters['type'] = '%' . $searchValue . '%';
        }

        // Fetch the records using QueryTrait's fetchRecords method
        $result = $this->fetchRecords(
            $this->table,
            $columns,
            $conditions = [],
            $filters,
            $joins,
            $orderColumn,
            $orderDirection,
            $groupBy ,
            $having ,
            $perPage ,
            $page ,
            $paginate = true
        );

        // Return only the data if pagination is enabled, or full response if not paginated
        return[
            'data' => $result['data'],
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'draw' => $draw,
        ];
    }
    public function store(){
        $validate = Validator::make($this->request->all(), [
            'type' => 'required|numeric',
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required',
            'cnic' => 'nullable',
            'opening_balance' => 'required|numeric',
            'opening_balance_type' => 'required',
        ]);

        if ($validate->fails()) {
            // Format the error messages as a single string with line breaks
            $errorMessages = implode("\n", $validate->errors()->all());
        
            return response()->json([
                'success' => false,
                'message' => "\n" . $errorMessages
            ], 422); // Unprocessable Entity
        }
        dd($this->request->all());
    }
}