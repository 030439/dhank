<?php

namespace App\Services;

use App\Traits\QueryTrait;
use Illuminate\Http\Request;
use App\Models\Sale;
use App\Models\OtherLedger;
use App\Models\Inventory;
use App\Models\InventoryTrack;
use App\Models\SaleDetail;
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
class SaleService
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
            'sales.id as id',
            'sales.edate',
            'sales.tcharges',
            'sales.saleType as type',
            'sales.gtotal',
            'contacts.name as customer',
        ];
        $joins = [
            [
                'table' => 'contacts',
                'first' => 'sales.customer_id',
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
            "sales",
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
            'sale_detail.id as id',
            'sale_detail.unitprice as unitprice',
            'sale_detail.total as total',
            'sale_detail.quantity as quantity',
            'inventories.name as name',
            'units.name as unit',
        ];
        $joins = [
            [
                'table' => 'inventories',
                'first' => 'sale_detail.item',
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
            $filters['sale_detail.unitprice'] = '%' . $searchValue . '%';
            $filters['sale_detail.quantity'] = '%' . $searchValue . '%';
            $filters['units.name'] = '%' . $searchValue . '%';
            $filters['sale_detail.total'] = '%' . $searchValue . '%';
        }
       $conditions[] = ['sale_detail.pid', '=', $id];
        // Fetch the records using QueryTrait's fetchRecords method
        $result = $this->fetchRecords(
            "sale_detail",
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
            'supplier' => 'required|integer|exists:contacts,id',
            'tcharges' => 'required',
            'saleType' => 'required',
            'cdate' => 'required',
            'products.*' => 'required|integer|exists:inventories,id',
            'price.*' => 'required|min:1',
            'qty.*' => 'required|integer',
            'total.*' => 'required',
            'invType.*' => 'required',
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
        $products = $this->request->input('products');
        $price = $this->request->input('price');
        $qty = $this->request->input('qty');
        $saleType = $this->request->input('saleType');
        $totals = $this->request->input('total');
        $supplier = $this->request->input('supplier');
        $cdate = $this->request->input('cdate');
        $tcharges = $this->request->input('tcharges');
        $invType = $this->request->input('invType');

        //conversion rate and currency

        $currency = $this->request->input('currency');
        $crate = $this->request->input('crate');
        $ctotal = $this->request->input('ctotal');
        // $crate=$crates[0];
        // dd($create);

        $grandTotal = 0;
    
        // Total price calculation
        foreach($totals as $total){
            $grandTotal += $total; // Accumulate total
        }
    
        try {
            $data = [
                'customer_id' => $supplier,
                'tcharges' => $tcharges,
                'edate' => $cdate,
                'saleType'=>$saleType,
                'gtotal' => $grandTotal,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            $sale = Sale::create($data);
             $lastInsertedId = $sale->id;
             $totalProductionCost=0;
            foreach($products as $index => $item){    

                // if($saleType=="inventory"){
                //     $coa=4;
                // }elseif($invType=="finish"){
                //     $coa=5;
                // }
                // elseif($invType=="design"){
                //     $coa=6;
                // }
                // else{
                //     $coa="";
                // }

                    $inventory = Inventory::find($item);

                    if($inventory->total_qty<$qty[$index]){
                        return response()->json([
                            'success' => false,
                            'message' =>"Required Sale Stock For " .$inventory->name ." is Not Available"
                        ], 422);
                    }

                    $per_Item=$inventory->avg_cost/$inventory->total_qty;

                    $production_cost=$per_Item*$qty[$index];
                    $totalProductionCost+=$production_cost;

                    $pd = [
                        'sid' => $lastInsertedId,
                        'invType' => $invType,
                        'item' => $item,
                        'currency'=>$currency,
                        'crate'=>$crate,//currency rate
                        'ctotal'=>$ctotal[$index],//conversion total
                        'production_cost'=>$production_cost,
                        'unitprice' => $price[$index],
                        'quantity' => $qty[$index],
                        'total' => $totals[$index],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                    // Sale detail for deep detail of Sale
                
                    SaleDetail::create($pd);

                  
                    if ($inventory) {
                        $inventory->total_qty -= $qty[$index];

                        $inventory->avg_cost -= $production_cost;
                        $inventory->save();
                        // Now track inventory
                        InventoryTrack::create([
                            'inv_id' => $item,
                            'in' =>0,
                            'out' =>  $qty[$index],
                            'total_cost' => $production_cost,
                            'narrtion' => 'sale',
                            'entry_id' => $lastInsertedId,
                        ]);
                        
                    } else {
                        throw new Exception("Inventory record not found.");
                    }
            }

    
            // Create transactions and ledger entries
           
            $grandTotal+=$tcharges;
            $ctransaction = Transaction::create([
                'account_id' => 38, //sales acccount
                'contact_id' => $supplier,
                'debit' => 0,
                'credit' => $grandTotal,
                'narration' => "sale",
                'transaction_type' => "sale",
                'entry_id' => $lastInsertedId,
                'tdate' => $cdate,
            ]);
            GeneralLedger::create([
                'account_id' => 38,
                // 'contact_id' => $supplier,
                'transaction_id' => $ctransaction->id,
                'debit' => 0,
                'credit' => $grandTotal,
                'tdate' => $cdate,
            ]);

            // $ref=Contact::where('id', $supplier)->pluck('type')->first();
            // $row->ref= $type; // Apply default value if no conditions match
    
            $rtransaction = Transaction::create([
                'account_id' => 23, //receiveable account
                'contact_id' => $supplier,
                'debit' => $grandTotal,
                'credit' => 0,
                'narration' => "sale",
                'transaction_type' => "sale",
                'entry_id' => $lastInsertedId,
                'tdate' => $cdate,
            ]);
    
            $rtid = $rtransaction->id;
            GeneralLedger::create([
                'account_id' => 23,
                'transaction_id' => $rtid,
                'debit' => $grandTotal,
                'credit' => 0,
                'tdate' => $cdate,
            ]);

            ContactLedger::create([
                'contact_id' => $supplier,
                'payment_vid' => "",
                'received_vid' => "",
                'credit' => 0,
                'debit' => $grandTotal,
                'narration' => "Sell",
                'status' => 1,
            ]);
            //expnse effect for contacts
            $ftransaction = Transaction::create([
                'account_id' => 22,  //finish good inventory account 
                'contact_id' => $supplier,
                'credit' => $totalProductionCost,
                'debit' => 0,
                'narration' => "finish goood expense",
                'transaction_type' => "expense",
                'entry_id' => $lastInsertedId,
                'tdate' => $cdate,
            ]);
                GeneralLedger::create([
                'account_id' => 23,
                'transaction_id' => $ftransaction->id,
                'credit' => $totalProductionCost,
                'debit' => 0,
                'tdate' => $cdate,
            ]);



            $costOFGoodT = Transaction::create([
                'account_id' => 45,  //cost of good account
                'contact_id' => $supplier,
                'credit' => 0,
                'debit' => $totalProductionCost,
                'narration' => "finish goood expense",
                'transaction_type' => "expense",
                'entry_id' => $lastInsertedId,
                'tdate' => $cdate,
            ]);
                GeneralLedger::create([
                'account_id' => 45,
                'transaction_id' => $costOFGoodT->id,
                'credit' => 0,
                'debit' => $totalProductionCost,
                'tdate' => $cdate,
            ]);


             //check sale type 
             if($saleType=="local"){
                // $sale_type_account=3;

                $sale_type_account='04-01-01';
            }elseif($saleType=="vp"){
                $sale_type_account='04-01-01';
                // $sale_type_account=4;
            }elseif($saleType=="export"){
                $sale_type_account='04-01-01';
                // $sale_type_account=5;
            }

            OtherLedger::create([
                'other_id' =>7, //otheraccount finish goods //WIP Production account in other account
                'payment_vid' => "",
                'received_vid' => "",
                'debit' => $totalProductionCost,
                'credit' => 0,
                'narration' => "Sell",
                'status' => 1,
            ]);


            OtherLedger::create([
                'other_id' =>3, //otheraccount finish goods //WIP Production account in other account
                'payment_vid' => "",
                'received_vid' => "",
                'debit' => 0,
                'credit' => $grandTotal,
                'narration' => "Sell",
                'status' => 1,
            ]);

            // // transport charges effect 
            // $transport = Transaction::create([
            //     'account_id' => 44,  //Transport and expenditure account 
            //     'contact_id' => $supplier,
            //     'credit' => 0,
            //     'debit' => $tcharges,
            //     'narration' => "finish goood expense",
            //     'transaction_type' => "expense",
            //     'entry_id' => $lastInsertedId,
            //     'tdate' => $cdate,
            // ]);

            // GeneralLedger::create([
            //     'account_id' => 44,
            //     'transaction_id' => $transport->id,
            //     'credit' => 0,
            //     'debit' => $tcharges,
            //     'tdate' => $cdate,
            // ]);

            // //tranport charges credit effect
            // $transport = Transaction::create([
            //     'account_id' => 38,  //Transport and expenditure account 
            //     'contact_id' => $supplier,
            //    'credit' => $tcharges,
            //     'debit' => 0,
            //     'narration' => "finish goood expense",
            //     'transaction_type' => "expense",
            //     'entry_id' => $lastInsertedId,
            //     'tdate' => $cdate,
            // ]);

            // GeneralLedger::create([
            //     'account_id' => 38,
            //     'transaction_id' => $transport->id,
            //     'credit' => $tcharges,
            //     'debit' => 0,
            //     'tdate' => $cdate,
            // ]);


            // OtherLedger::create([
            //     'other_id' => 9,
            //     'payment_vid' => "",
            //     'received_vid' => "",
            //     'debit' => 0,
            //     'credit' => $tcharges,
            //     'narration' => "Sell  Created",
            //     'status' => 1,
            // ]);



            logAction('sale Created ', $lastInsertedId);
            DB::commit();
    
            // Success response
            return response()->json([
                'message' => 'sale created successfully!',
                'success' => true
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating sale: ' . $e->getMessage());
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
    public function getContacts(){
        return Contact::select('id', 'name')->get();
    }

}