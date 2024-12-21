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

    public function issuekvListing()
    {
     // Use request parameters with fallback defaults
     $perPage = $this->request->input('length', 10);
     $start = $this->request->input('start', 0);
     $length = $this->request->input('length', 10);
     $page = ($start / $length) + 1;
     $orderColumn = $this->request->input('orderColumn', 'plots.id');
     $orderDirection = $this->request->input('orderDirection', 'asc');
     $draw = $this->request->get('draw');
     $searchValue = $this->request->input('search')['value'] ?? null;
     $results = DB::table('issue_material_kv_track')
     ->select(
         'issue_material_kv_track.kv',
         'contacts.name as vendor',
         'contacts.id as vid',
         'inventories.id as pid',
          'inventories.name as items', // Combine item names into a single string
         DB::raw('SUM(CASE WHEN issue_material_kv_track.inout = 0 THEN issue_material_kv_track.quantity ELSE 0 END) - SUM(CASE WHEN issue_material_kv_track.inout = 1 THEN issue_material_kv_track.quantity ELSE 0 END) as available') // Calculate available quantity
     )
     ->leftJoin('contacts', 'issue_material_kv_track.kv', '=', 'contacts.id')
     ->leftJoin('inventories', 'issue_material_kv_track.item', '=', 'inventories.id')
     ->groupBy('issue_material_kv_track.kv', 'contacts.name','inventories.name','contacts.id','inventories.id') // Group by kv and vendor
     ->get();
 
 
     
     // Step 4: Get the total records count
     $totalRecords = count($results);
     
     
         $data = $results;
         $totalRecords=count($results);
         $filteredRecords=count($results);
         // Return the result (formatted for DataTables)
         return response()->json([
             'draw' => $draw,
             'recordsTotal' => $totalRecords,
             'recordsFiltered' => $filteredRecords,
             'data' => $data
         ]);
    }

    public function issuekvDetailListing($pro,$vid)
    {

     // Use request parameters with fallback defaults
     $perPage = $this->request->input('length', 10);
     $start = $this->request->input('start', 0);
     $length = $this->request->input('length', 10);
     $page = ($start / $length) + 1;
     $orderColumn = $this->request->input('orderColumn', 'issue_material_kv_track.id');
     $orderDirection = $this->request->input('orderDirection', 'asc');
     $draw = $this->request->get('draw');
     $searchValue = $this->request->input('search')['value'] ?? null;

    $results = DB::table('issue_material_kv_track')
    ->select(
        'issue_material_kv_track.kv',
        'issue_material_kv_track.id as id',
        'contacts.name as vendor',
        'inventories.name as product',
        'issue_material_kv_track.quantity',
        'issue_material_kv_track.inout',
        'issue_material_kv_track.idate'
    )
    ->leftJoin('contacts', 'issue_material_kv_track.kv', '=', 'contacts.id')
    ->leftJoin('inventories', 'issue_material_kv_track.item', '=', 'inventories.id')
    ->where('issue_material_kv_track.kv',$vid)
    ->where('issue_material_kv_track.item',$pro);

    if (!empty($searchValue)) {
        $results->where(function ($query) use ($searchValue) {
            $query->where('issue_material_kv_track.idate', 'LIKE', "%{$searchValue}%")
                  ->orWhere('issue_material_kv_track.quantity', 'LIKE', "%{$searchValue}%");
        });
    }
    
    // Apply sorting
    $results->orderBy($orderColumn, $orderDirection);
    
    // Apply pagination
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