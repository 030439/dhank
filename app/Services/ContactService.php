<?php

namespace App\Services;

use App\Traits\QueryTrait;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\ChartsOfAccount;
use App\Models\ContactLedger;
use App\Models\Transaction;
use App\Models\GeneralLedger;
use App\Models\ContactType;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Exception;
class ContactService
{
    //
    use QueryTrait;

    protected $table;
    protected $request;

    public function __construct(Request $request)
    {
        $this->table = 'contacts'; // Define the table name for users
        $this->request = $request; // Inject Request
    }

    public function getAll()
    {
        $perPage = $this->request->input('length', 10);
        $page = $this->request->input('page', 1);
        $start = $this->request->input('start', 0);
        $length = $this->request->input('length', 10);
        $joins = $this->request->input('joins', []);
        $orderColumn = $this->request->input('contacts', 'code');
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
            'contacts.code',
            'contacts.address',
            'contacts.opening_balance',
            'contacts.opening_balance_type',
            'chart_of_accounts.account_name  as type',
        ];
        $joins = [
            [
                'table' => 'chart_of_accounts',
                'first' => 'contacts.type',
                'operator' => '=',
                'second' => 'chart_of_accounts.account_id',
                'type'=>'leftJoin'
            ],
        ];
        // Initialize an array for the conditions
        $filters = [];

        if (!empty($searchValue)) {
            // Using an associative array instead of a nested array
            $filters['contacts.name'] = '%' . $searchValue . '%'; // This will be like 'name' => '%searchValue%'
            $filters['contacts.address'] = '%' . $searchValue . '%';
            $filters['contacts.phone'] = '%' . $searchValue . '%';
            $filters['contacts.cnic'] = '%' . $searchValue . '%';
            $filters['contacts.opening_balance_type'] = '%' . $searchValue . '%';
            $filters['contact_type.name'] = '%' . $searchValue . '%';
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
           $page = ($start / $length) + 1 ,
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

    public function emblisting()
    {
        $perPage = $this->request->input('length', 10);
        $page = $this->request->input('page', 1);
        $start = $this->request->input('start', 0);
        $length = $this->request->input('length', 10);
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
            'contacts.code',
            'contacts.address',
            'contacts.opening_balance',
            'contacts.opening_balance_type',
            'chart_of_accounts.account_name  as type',
        ];
        $joins = [
            [
                'table' => 'chart_of_accounts',
                'first' => 'contacts.type',
                'operator' => '=',
                'second' => 'chart_of_accounts.account_id',
                'type'=>'leftJoin'
            ],
        ];
        // Initialize an array for the conditions
        $filters = [];

        if (!empty($searchValue)) {
            // Using an associative array instead of a nested array
            $filters['contacts.name'] = '%' . $searchValue . '%'; // This will be like 'name' => '%searchValue%'
            $filters['contacts.address'] = '%' . $searchValue . '%';
            $filters['contacts.phone'] = '%' . $searchValue . '%';
            $filters['contacts.cnic'] = '%' . $searchValue . '%';
            $filters['contacts.opening_balance_type'] = '%' . $searchValue . '%';
            $filters['contact_type.name'] = '%' . $searchValue . '%';
        }

        $conditions[] = ['contacts.type', '=', 289];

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
           $page = ($start / $length) + 1 ,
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

    public function store()
    {   
        $validate = Validator::make($this->request->all(), [
            'sub' => 'required',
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
        $validator = $validate->validated();
        $opening_balance_type=$validator['opening_balance_type'];
        $opening_balance=$validator['opening_balance'];
        DB::beginTransaction();
        $startingCodes = ['asset' => '01', 'liability' => '02', 'equity' => '03', 'revenue' => '04', 'expense' => '05'];
        try {
            $customDate=date('d-m-Y');
            $edate = date('Y-m-d', strtotime($customDate));
            $prefix = $startingCodes[$validator['sub']] ?? null;

            $parentCode =$validator['sub'];

            $account_ID =ChartsOfAccount::where('account_code','=', $validator['sub'])->first()->account_id;

            $latestCode = Contact::where('type', $account_ID?? null)
                ->where('code', 'like', $parentCode ? "$parentCode-%" : "$prefix-%")
                ->orderBy('code', 'desc')
                ->value('code');
            $newNumber = $latestCode
                ? (int)substr($latestCode, strrpos($latestCode, '-') + 1) + 1
                : 1;
                
            $newCode = $parentCode  ? "$parentCode-" . str_pad($newNumber, 2, '0', STR_PAD_LEFT)
                                    : "$prefix-" . str_pad($newNumber, 2, '0', STR_PAD_LEFT);

            $account =ChartsOfAccount::where('account_code','=', $validator['sub'])->first()->account_id;
                //    dd($this->request);  
         
            $contact_ = DB::table('chart_of_accounts')
            ->where('chart_of_accounts.account_code', $this->request->input('sub')) // Match the item ID
            ->select('chart_of_accounts.account_id') // Correct table reference
            ->first();

            $type_=$contact_->account_id;

            

            $newAccount=Contact::create([
                'type' => $type_,
                'code'=>$newCode,
                'name' =>  $this->request->input('name'),
                'phone' =>  $this->request->input('phone'),
                'address' =>  $this->request->input('address'),
                'cnic' =>  $this->request->input('cnic'),
                'opening_balance' =>  $this->request->input('opening_balance'),
                'opening_balance_type' => $this->request->input('opening_balance_type'),
                'created_at' => now(),  // Add the current timestamp
                'updated_at' => now(),
            ]);
             $lastInsertedId = $newAccount->id;
            logAction('Contact Created ', $lastInsertedId);

            if($opening_balance_type=="Debit"){
                $credit=0;
                $debit=$opening_balance;
            }else{
                $debit=0;
                $credit=$opening_balance;
            }
            
            $stransaction = Transaction::create([
                'account_id' => $account,
                'contact_id' => $lastInsertedId,
                'debit' => $debit,
                'credit' => $credit,
                'narration' => "contact opening",
                'transaction_type' => "opening",
                'entry_id' => $lastInsertedId,
                'tdate' => $edate,
            ]);

            GeneralLedger::create([
                'account_id' => $account,
                'transaction_id' => $stransaction->id,
                'debit' => $debit,
                'credit' => $credit, 
                'tdate' => $edate,
            ]);

            ContactLedger::create([
                'contact_id' => $lastInsertedId,
                'payment_vid' => "",
                'received_vid' => "",
                'debit' => $debit,
                'credit' => $credit,
                'narration' => "contact opening",
                'status' => 1,
            ]);

            DB::commit();
            
        
            // Success response
            return response()->json([
                'message' => 'Contact Created created successfully!',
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

   

}
