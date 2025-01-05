<?php

namespace App\Services;

use App\Traits\QueryTrait;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\Unit;
use App\Models\OtherLedger;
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
class Purchaseservice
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
    public function detailListing()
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
            'purchase_detail.id as id',
            'purchase_detail.unitprice as unitprice',
            'purchase_detail.total as total',
            'purchase_detail.quantity as quantity',
            'purchase_detail.conversted_qty as conversted_qty',
            'inventories.name as name',
            'units.name as unit',
            'units.conversion as conversion',
        ];
        $joins = [
            [
                'table' => 'inventories',
                'first' => 'purchase_detail.item',
                'operator' => '=',
                'second' => 'inventories.id',
                'type'=>'leftJoin'
            ],
            [
                'table' => 'units',
                'first' => 'inventories.unit_id',
                'operator' => '=',
                'second' => 'units.id',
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
       $conditions[] = ['purchase_detail.pid', '=', $id];
        // Fetch the records using QueryTrait's fetchRecords method
        $result = $this->fetchRecords(
            "purchase_detail",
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

    public function store(){
        $validate = Validator::make($this->request->all(), [
            'supplier' => 'required|unique:inventories,name',
            'tcharges' => 'required',
            'cdate' => 'required',
            'products.*' => 'required|integer|exists:inventories,id',
            'price.*' => 'required|integer|min:1',
            'qty.*' => 'required|integer',
            'total.*' => 'required',
            'invType.*' => 'required',
            'conversion.*'=>'required|integer'
        ]);
    
        if ($validate->fails()) {
            // Format the error messages as a single string with line breaks
            $errorMessages = implode("\n", $validate->errors()->all());
    
            return response()->json([
                'success' => false,
                'message' => "\n" . $errorMessages
            ], 422); // Unprocessable Entity
        }
    
        // dd("ruko");
        DB::beginTransaction();
        $products = $this->request->input('products');
        $price = $this->request->input('price');
        $qty = $this->request->input('qty');
        $totals = $this->request->input('total');
        $supplier = $this->request->input('supplier');
        $cdate = $this->request->input('cdate');
        $tcharges = $this->request->input('tcharges');
        $invType = $this->request->input('invType');
        $conversions = $this->request->input('conversion');
        $grandTotal = 0;
    
        // Total price calculation
        foreach($totals as $total){
            $grandTotal += $total; // Accumulate total
        }
    
        try {
            $data = [
                'supplier_id' => $supplier,
                'tcharges' => $tcharges,
                'edate' => $cdate,
                'gtotal' => $grandTotal,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            // First general detail for purchase goes in the purchases table
            $lastEntry = Purchase::create($data);
            $lastInsertedId=$lastEntry->id;
            // $lastInsertedId = $inventory->id;
    
            foreach($products as $index => $item){

                // $unit = DB::table('units')
                // ->join('inventories', 'inventories.unit_id', '=', 'units.id')
                // ->where('inventories.id', $item) // Match the item ID
                // ->select('units.conversion', 'units.id') // Correct table reference
                // ->first();
                // $conversion=$unit->conversion;
                $conversion=$conversions[$index];


                $pd = [
                    'pid' => $lastInsertedId,
                    'invType' => $invType,
                    'item' => $item,
                    'unitprice' => $price[$index],
                    'quantity' => $qty[$index],
                    'conversted_qty' => $qty[$index]*$conversion,
                    'total' => $totals[$index],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                // Purchase detail for deep detail of purchase
           
                PurchaseDetail::create($pd);
    
               
                if($invType=="inventory"){
                    $coa=4;
                }elseif($invType=="finish"){
                    $coa=5;
                }
                elseif($invType=="design"){
                    $coa=6;
                }
                else{
                    $coa="";
                }
    
                if($coa>0) {
                    $inventory = Inventory::find($item);

                    // $unit=Unit::find($inventory->unit_id);
                    // $conversion=$unit->conversion;

                    $conversion=$conversions[$index];

                    if ($inventory) {
                        $inventory->converted_qty+=$qty[$index]*$conversion;
                        $inventory->total_qty += $qty[$index];
                        $inventory->avg_cost += $totals[$index];

                        $inventory->save();
                        // Now track inventory
                        InventoryTrack::create([
                            'inv_id' => $item,
                            'in' => $qty[$index]*$conversion,
                            'out' => 0,
                            'total_cost' => $totals[$index],
                            'narrtion' => 'purchase',
                            'entry_id' => $lastInsertedId,
                        ]);
                    } else {
                        throw new Exception("Inventory record not found.");
                    }
                }else{
                    throw new Exception("Inventory record not found.");
                }
            }
    
            // Create Inventory transactions and ledger entries
            $transaction = Transaction::create([
                'account_id' => 20, //raw inventory account
                'contact_id' => $supplier,
                'debit' => $grandTotal,
                'credit' => 0,
                'narration' => "purchase",
                'transaction_type' => "purchase",
                'entry_id' => $lastInsertedId,
                'tdate' => $cdate,
            ]);
    
            $tid = $transaction->id;
            GeneralLedger::create([
                'account_id' => 20,
                'contact_id' => $supplier,
                'transaction_id' => $tid,
                'debit' => $grandTotal,
                'credit' => 0,
                'tdate' => $cdate,
            ]);

         //supplier transaction effects
            $contact = DB::table('contacts')
            ->join('chart_of_accounts', 'contacts.type', '=', 'chart_of_accounts.account_id')
            ->where('contacts.id', $supplier) // Match the item ID
            ->select('chart_of_accounts.account_id') // Correct table reference
            ->first();

            $account=$contact->account_id;

            $stransaction = Transaction::create([
                'account_id' => $account,
                'contact_id' => $supplier,
                'credit' => $grandTotal,
                'debit' => 0,
                'narration' => "purchase",
                'transaction_type' => "purchase",
                'entry_id' => $lastInsertedId,
                'tdate' => $cdate,
            ]);
            GeneralLedger::create([
                'account_id' => $account,
                'transaction_id' => $stransaction->id,
                'credit' => $grandTotal,
                'debit' => 0,
                'tdate' => $cdate,
            ]);
    
            ContactLedger::create([
                'contact_id' => $supplier,
                'payment_vid' => "",
                'received_vid' => "",
                'credit' => $grandTotal,
                'debit' => 0,
                'narration' => "Material Purchase",
                'status' => 1,
            ]);


            //expnse effect for contacts credit
            $etransaction = Transaction::create([
                'account_id' => $account,
                'contact_id' => $supplier,
                'credit' => $tcharges,
                'debit' => 0,
                'narration' => "Transport expense",
                'transaction_type' => "expense",
                'entry_id' => $lastInsertedId,
                'tdate' => $cdate,
            ]);
    
            $etid = $etransaction->id;
            GeneralLedger::create([
                'account_id' => $account,
                'transaction_id' => $etid,
                'credit' => $tcharges,
                'debit' => 0,
                'tdate' => $cdate,
            ]);
    
            ContactLedger::create([
                'contact_id' => $supplier,
                'payment_vid' => "",
                'received_vid' => "",
                'credit' => $tcharges,
                'narration' => "Transport Charges",
                'debit' => 0,
                'narration' => "",
                'status' => 1,
            ]);


            //expnse effect for Expense Account debit
            $etransaction = Transaction::create([
                'account_id' => 44, //transport expenditure
                'contact_id' => $supplier,
                'debit' => $tcharges,
                'credit' => 0,
                'narration' => "Transport expense",
                'transaction_type' => "expense",
                'entry_id' => $lastInsertedId,
                'tdate' => $cdate,
            ]);
            GeneralLedger::create([
                'account_id' =>44,
                'transaction_id' => $etransaction->id,
                'debit' => $tcharges,
                'credit' => 0,
                'tdate' => $cdate,
            ]);
    
            ExpenseLedger::create([
                'coa' =>44,
                'payment_vid' => $lastInsertedId,
                'received_vid' => 0,
                'debit' => $tcharges,
                'credit' => 0,
                'narration' => "Transport Charges",
                'status' => 1,
            ]);


            OtherLedger::create([
                'other_id' => 8,  //transport expense  in account
                'payment_vid' => "",
                'received_vid' => "",
                'debit' => $tcharges,
                'credit' => 0,
                'narration' => "Sell  Created",
                'status' => 1,
            ]);


            logAction('Purchase Created ', $lastInsertedId);
            DB::commit();
    
            // Success response
            return response()->json([
                'message' => 'Purchase created successfully!',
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
    
    public function fetchAllInventory()
    {
        return \DB::select('SELECT id, name FROM inventories');
    }

    public function fetchAllInventories(){
        $parentAccounts = Inventory::select('id','name')->get();

        $accounts=$parentAccounts->map(function ($parentAccount) {
            return [
                'value' => $parentAccount->id, // assuming 'id' is a unique identifier
                'label' => $parentAccount->name // assuming 'name' holds the display name
            ];
        });
        return response()->json([
            'success' => true,
            'products' => $accounts
        ]);
    }
    public function getSuppliers(){
        return Contact::select('id', 'name')->where('type', 32)->get();
    }

}