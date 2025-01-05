<?php

namespace App\Services;

use App\Traits\QueryTrait;
use Illuminate\Http\Request;
use App\Models\ChartsOfAccount;
use App\Models\Unit;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Exception;
class ReportService
{
    //
    use QueryTrait;

    protected $table;
    protected $request;

    public function __construct(Request $request)
    {
        $this->table = 'inventories'; // Define the table name for users
        $this->request = $request; // Inject Request
    }

    public function accountListingDetail($id)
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
            'general_ledgers.account_id as id',
            'chart_of_accounts.account_name as name',
            'contacts.name as account',
            'contacts.code as code',
            'chart_of_accounts.account_id as account_id',
            'transactions.transaction_type',
            'transactions.tdate as edate',
            'general_ledgers.credit', // Calculate available quantity
            'general_ledgers.debit', // Calculate available quantity
        ];

        $joins = [
            [
                'table' => 'transactions',
                'first' => 'general_ledgers.transaction_id',
                'operator' => '=',
                'second' => 'transactions.id',
                'type'=>'leftJoin'
            ],

            [
                'table' => 'contacts',
                'first' => 'transactions.contact_id',
                'operator' => '=',
                'second' => 'contacts.id',
                'type'=>'leftJoin'
            ],

            
            [
                'table' => 'chart_of_accounts',
                'first' => 'general_ledgers.account_id',
                'operator' => '=',
                'second' => 'chart_of_accounts.account_id',
                'type'=>'leftJoin'
            ],
        ];
        // Initialize an array for the conditions
        $filters = [];

        if (!empty($searchValue)) {
            // Using an associative array instead of a nested array
            $filters['supplier'] = '%' . $searchValue . '%'; // This will be like 'name' => '%searchValue%'
            $filters['gtotal'] = '%' . $searchValue . '%';
            $filters['tcharges'] = '%' . $searchValue . '%';
            $filters['edate'] = '%' . $searchValue . '%';
        }
        $conditions[] = ['general_ledgers.account_id', '=', $id];
        // Fetch the records using QueryTrait's fetchRecords method
        $result = $this->fetchRecords(
            "general_ledgers",
            $columns,
            $conditions,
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


    public function chartOfAccounts()
    {

        // Use request parameters with fallback defaults
        $perPage = $this->request->input('length', 10);
        $start = $this->request->input('start', 0);
        $length = $this->request->input('length', 10);
        $page = ($start / $length) + 1;
        $orderColumn = $this->request->input('orderColumn', 'chart_of_accounts.account_id');
        $orderDirection = $this->request->input('orderDirection', 'asc');
        $draw = $this->request->get('draw');
        $searchValue = $this->request->input('search')['value'] ?? null;

        $results = DB::table('general_ledgers')
        ->select(
            'general_ledgers.account_id as id',
            'chart_of_accounts.account_name as account',
            'chart_of_accounts.account_type as type',
            'chart_of_accounts.account_code as code',
            'chart_of_accounts.account_id as account_id',
            DB::raw('SUM(general_ledgers.credit) as credit'), // Calculate available quantity
            DB::raw('SUM(general_ledgers.debit) as debit'), // Calculate available quantity
        )

        ->leftJoin('transactions', 'transactions.id', '=', 'general_ledgers.transaction_id')
        ->leftJoin('chart_of_accounts', 'chart_of_accounts.account_id', '=', 'general_ledgers.account_id')

        ->groupBy('chart_of_accounts.account_type','chart_of_accounts.account_id','general_ledgers.account_id','chart_of_accounts.account_name','chart_of_accounts.account_code'); // Group by necessary fields
           
        if (!empty($searchValue)) {
                $results->where(function ($query) use ($searchValue) {
                    $query->where('chart_of_accounts.account_name', 'LIKE', "%{$searchValue}%")
                        ->orWhere('chart_of_accounts.account_code', 'LIKE', "%{$searchValue}%");
                });
            }

            // Apply sorting
            $results->orderBy($orderColumn, $orderDirection);

            $result = $results
                ->offset($start)
                ->limit($length)
                ->get();

                $data = $result;
                $totalRecords=count($result);
                $filteredRecords=count($result);
         // Return the result (formatted for DataTables)
         return response()->json([
             'draw' => $draw,
             'recordsTotal' => $totalRecords,
             'recordsFiltered' => $filteredRecords,
             'data' => $data
         ]);
         //
    }

    public function chartOfAccounts_()
    {
        $id=$this->request->input('pid');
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
            'general_ledgers.id as id',
            'general_ledgers.debit as debit',
            'general_ledgers.credit as credit',
            'transactions.tdate as edate',
            'chart_of_accounts.account_name as account',
            'chart_of_accounts.account_code as code',
        ];
        $joins = [
            [
                'table' => 'transactions',
                'first' => 'general_ledgers.transaction_id',
                'operator' => '=',
                'second' => 'transactions.id',
                'type'=>'leftJoin'
            ],
            [
                'table' => 'chart_of_accounts',
                'first' => 'general_ledgers.account_id',
                'operator' => '=',
                'second' => 'chart_of_accounts.account_id',
                'type'=>'leftJoin'
            ],
        ];
        // Initialize an array for the conditions
        $filters = [];

        if (!empty($searchValue)) {
            // Using an associative array instead of a nested array
            $filters['inventories.name'] = '%' . $searchValue . '%'; // This will be like 'name' => '%searchValue%'
            $filters['purchase_detail.unitprice'] = '%' . $searchValue . '%';
            $filters['purchase_detail.quantity'] = '%' . $searchValue . '%';
            $filters['units.name'] = '%' . $searchValue . '%';
            $filters['purchase_detail.total'] = '%' . $searchValue . '%';
        }
       $conditions=[];
        // Fetch the records using QueryTrait's fetchRecords method
        $result = $this->fetchRecords(
            "general_ledgers",
            $columns,
            $conditions,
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

    public function getAccountNameById($id){
        $arr=ChartsOfAccount::where('account_id','=',$id)->first();
        return ['account'=>$arr->account_name,'id'=>$id];
        }

}