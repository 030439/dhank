<?php

namespace App\Services;

use App\Traits\QueryTrait;
use Illuminate\Http\Request;
use App\Models\ChartsOfAccount;
use App\Models\ContactType;
use App\Models\Contact;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Exception;
class ChartsOfAccountService
{
    //
    use QueryTrait;

    protected $table;
    protected $request;

    public function __construct(Request $request)
    {
        $this->table = 'chart_of_accounts'; // Define the table name for users
        $this->request = $request; // Inject Request
    }

    public function getAll()
    {
        $perPage = $this->request->input('length', 10);
        $page = $this->request->input('page', 1);
        $start = $this->request->input('start', 0);
        $length = $this->request->input('length', 10);
        $joins = $this->request->input('joins', []);
        $orderColumn = $this->request->input('orderColumn', 'account_id');
        $orderDirection = $this->request->input('orderDirection', 'asc');
        $groupBy = $this->request->input('groupBy', []);
        $having = $this->request->input('having', []);
        $paginate = $this->request->input('paginate', true);
        $draw=$this->request->get('draw');
        $searchValue = $this->request->get('search')['value']; // This is the value you want to search for
        
        // Initialize an array for the conditions
        $filters = [];

        if (!empty($searchValue)) {
            // Using an associative array instead of a nested array
            $filters['account_code'] = '%' . $searchValue . '%'; // This will be like 'name' => '%searchValue%'
            $filters['account_name'] = '%' . $searchValue . '%';
            $filters['account_type'] = '%' . $searchValue . '%';
            $filters['opening_balance_type'] = '%' . $searchValue . '%';
        }

        // Fetch the records using QueryTrait's fetchRecords method
        $result = $this->fetchRecords(
            $this->table,
            $columns = ['*'],
            $conditions = [],
            $filters,
            $joins,
            $orderColumn,
            $orderDirection,
            $groupBy ,
            $having ,
            $perPage ,
           $page = ($start / $length) + 1 ,
            $paginate = true
        );

        $data = $result['data'];
        foreach ($data as &$row) {
            // Example logic for the 'ref' key
            if (empty($row->parent_account_id)) {
                $row->parent_account_id = '-';
            }
             else {
                $ref=ChartsOfAccount::where('account_id', $row->parent_account_id)->pluck('account_name')->first();
                $row->parent_account_id= $ref; // Apply default value if no conditions match
            }
        }

        // Return only the data if pagination is enabled, or full response if not paginated
        return[
            'data' => $data,
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'draw' => $draw,
        ];
    }

    //parent accounts names
    public function parentAccount(){
        $id=$this->request->input('id');
        $parentAccounts = ChartsOfAccount::whereNull('parent_account_id')->where('account_type','=',$id)->get();

        $accounts=$parentAccounts->map(function ($parentAccount) {
            return [
                'value' => $parentAccount->account_id, // assuming 'id' is a unique identifier
                'label' => $parentAccount->account_name // assuming 'name' holds the display name
            ];
        });
        return response()->json([
            'success' => true,
            'acccounts' => $accounts
        ]);
    }

   
    public function parentAccountType(){
        $id=$this->request->input('id');
        $parentAccounts = ChartsOfAccount::where('account_type','=',$id)->get();

        $accounts=$parentAccounts->map(function ($parentAccount) {
            return [
                'value' => $parentAccount->account_id, // assuming 'id' is a unique identifier
                'label' => $parentAccount->account_name // assuming 'name' holds the display name
            ];
        });
        return response()->json([
            'success' => true,
            'acccounts' => $accounts
        ]);
    }

    public function getKarachiVendors(){
        $parentAccounts = Contact::where('type','=',2)->get();
        $accounts=$parentAccounts->map(function ($parentAccount) {
         
            return [
                'value' => $parentAccount->id, // assuming 'id' is a unique identifier
                'label' => $parentAccount->name // assuming 'name' holds the display name
            ];
        });
        return response()->json([
            'success' => true,
            'acccounts' => $accounts
        ]);
    }

    public function store()
    {   
        $validate = Validator::make($this->request->all(), [
            'account_name' => 'required',
            'account_type' => 'required|in:asset,liability,equity,revenue,expense',
            'parent_account_id' => 'nullable',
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
        $validator = $validate->validated();
      
        $startingCodes = ['asset' => '01', 'liability' => '02', 'equity' => '03', 'revenue' => '04', 'expense' => '05'];

        DB::beginTransaction();
    
        try {
            $prefix = $startingCodes[$validator['account_type']];
            $parentCode = optional(ChartsOfAccount::find($validator['parent_account_id']))->account_code;
    
            $latestCode = ChartsOfAccount::where('parent_account_id', $validator['parent_account_id'] ?? null)
                ->where('account_code', 'like', $parentCode ? "$parentCode-%" : "$prefix-%")
                ->orderBy('account_code', 'desc')
                ->value('account_code');
    
            $newNumber = $latestCode
                ? (int)substr($latestCode, strrpos($latestCode, '-') + 1) + 1
                : 1;
    
            $newCode = $parentCode  ? "$parentCode-" . str_pad($newNumber, 2, '0', STR_PAD_LEFT)
                                    : "$prefix-" . str_pad($newNumber, 2, '0', STR_PAD_LEFT);
    
            $lastInsertedId=ChartsOfAccount::create([
                'account_name' => $validator['account_name'],
                'account_code' => $newCode,
                'account_type' => $validator['account_type'],
                'parent_account_id' => $validator['parent_account_id'],
                'opening_balance_type' => $validator['opening_balance_type'],
                'opening_balance' => $validator['opening_balance'],
            ]);
            // $lastInsertedId = $newAccount->id;
            logAction('Chart of acccount Created ', $lastInsertedId);
            DB::commit();
            
        
            // Success response
            return response()->json([
                'message' => 'Chart of Account Created created successfully!',
                'success' => true
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating account: ' . $e->getMessage());
            return response()->json([
                'message' =>  $e->getMessage(),
                'success' => false
            ]);
        }
    }

    public function TypeStore(){
        $validate = Validator::make($this->request->all(), [
            'name' => 'required',
            'chart_of_account_id' => 'required|numeric',
        ]);

        if ($validate->fails()) {
            // Format the error messages as a single string with line breaks
            $errorMessages = implode("\n", $validate->errors()->all());
        
            return response()->json([
                'success' => false,
                'message' => "\n" . $errorMessages
            ], 422); // Unprocessable Entity
        }

        DB::beginTransaction();
    
        try {
    
    
            $lastInsertedId=ContactType::create([
                'name' => $this->request->input('name'),
                'chart_of_account_id' => $this->request->input('chart_of_account_id'),
            ]);
            // $lastInsertedId = $newAccount->id;
            logAction('Contact Type  Created ', $lastInsertedId);
            DB::commit();
            // Success response
            return response()->json([
                'message' => 'Contact created successfully!',
                'success' => true
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating account: ' . $e->getMessage());
            return response()->json([
                'message' =>  $e->getMessage(),
                'success' => false
            ]);
        }




    }
    public function ContactTypes(){
        return ContactType::select('id', 'name')->get()->map(function ($contactType) {
            return [
                'id' => $contactType->id,
                'name' => $contactType->name,
            ];
        });
    }

    public function getAccounTypes(){
        return ChartsOfAccount::select('account_id', 'account_name')->get()->map(function ($contactType) {
            return [
                'id' => $contactType->account_id,
                'name' => $contactType->account_name,
            ];
        });
    }

    public function getSubAccounts(){
        $id=$this->request->input('id');
        $parentAccounts= ChartsOfAccount::select('account_code', 'account_name')->where('parent_account_id',$id)->get();
        $accounts=$parentAccounts->map(function ($parentAccount) {
            return [
                'value' => $parentAccount->account_code, // assuming 'id' is a unique identifier
                'label' => $parentAccount->account_name // assuming 'name' holds the display name
            ];
        });
        return response()->json([
            'success' => true,
            'accounts' => $accounts
        ]);
        
    }

   

}
