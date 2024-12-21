<?php

namespace App\Services;

use App\Traits\QueryTrait;
use Illuminate\Http\Request;
use App\Models\IssueMaterialKv;
use App\Models\Inventory;
use App\Models\InventoryTrack;
use App\Models\PurchaseDetail;
use App\Models\ExpenseLedger;
use App\Models\ContactLedger;
use App\Models\Transaction;
use App\Models\Contact;
use App\Models\GeneralLedger;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Exception;
class IssueService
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

    public function listing()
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
            'purchases.id as id',
            'purchases.edate',
            'purchases.tcharges',
            'purchases.gtotal',
            'contacts.name as supplier',
        ];
        $joins = [
            [
                'table' => 'contacts',
                'first' => 'purchases.supplier_id',
                'operator' => '=',
                'second' => 'contacts.id',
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
        $conditions=[];
        // Fetch the records using QueryTrait's fetchRecords method
        $result = $this->fetchRecords(
            "purchases",
            $columns,
            $conditions,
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

    public function issueStore(){
        $validate = Validator::make($this->request->all(), [
            'kv' => 'required|integer|exists:contacts,id',
            'idate' => 'required',
            'item.*' => 'required|integer|exists:inventories,id',
            'quantity' => 'required|integer|min:1',
        ]);
    
        if ($validate->fails()) {
            // Format the error messages as a single string with line breaks
            $errorMessages = implode("\n", $validate->errors()->all());
    
            return response()->json([
                'success' => false,
                'message' => "\n" . $errorMessages
            ], 422); 
        }
    
        DB::beginTransaction();
        $kv = $this->request->input('kv');
        $item = $this->request->input('item');
        $idate = $this->request->input('idate');
        $quantity = $this->request->input('quantity');
    
        try {
            $data = [
                'kv' => $kv,
                'item' => $item,
                'idate' => $idate,
                'quantity' => $quantity,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $coa=8;
            // First general detail for purchase goes in the purchases table
            $issuemkv = IssueMaterialKv::create($data); 
            $last_issue_id=$issuemkv->id;           
                    $inventory = Inventory::find($item);

                    if ($inventory) {
                        $cost=$inventory->total_qty/$inventory->avg_cost;
                        $amount=$quantity*$cost;
                        // Now track inventory
                        InventoryTrack::create([
                            'inv_id' => $item,
                            'in' => 0,
                            'out' => $quantity,
                            'total_cost' => $amount,
                            'narrtion' => 'issue material',
                            'entry_id' => $last_issue_id,
                        ]);
                    } else {
                        throw new Exception("Inventory record not found.");
                    }
           
           
            
    
            // Create transactions and ledger entries
            //work in progress account debit and kv account credit
            $transaction = Transaction::create([
                'account_id' => $coa,
                'contact_id' => $kv,
                'debit' => $amount,
                'credit' => 0,
                'narration' => "issue",
                'transaction_type' => "issue",
                'entry_id' => $last_issue_id,
                'tdate' => $idate,
            ]);
            $tid = $transaction->id;
            GeneralLedger::create([
                'account_id' => $coa,
                'contact_id' => $kv,
                'transaction_id' => $tid,
                'debit' => $amount,
                'credit' => 0,
                'tdate' => $idate,
            ]);
    
             //work in progress account credit and kv account debit
            $stransaction = Transaction::create([
                'account_id' => 4,
                'contact_id' => $kv,
                'debit' => 0,
                'credit' => $amount,
                'narration' => "issue material",
                'transaction_type' => "issue",
                'entry_id' => $last_issue_id,
                'tdate' => $idate,
            ]);
        
            $stid = $stransaction->id;
            GeneralLedger::create([
                'account_id' => 4,
                'transaction_id' => $stid,
                'debit' => 0,
                'credit' => $amount,
                'tdate' => $idate,
            ]);

            logAction('Issue material Created ', $last_issue_id);
            DB::commit();
    
            // Success response
            return response()->json([
                'message' => 'issue material  created successfully!',
                'success' => true
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating purchase: ' . $e->getMessage());
            return response()->json([
                'message' => $e->getMessage(),
                'success' => false
            ]);
        }
    }
    
  

}