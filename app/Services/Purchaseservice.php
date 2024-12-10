<?php

namespace App\Services;

use App\Traits\QueryTrait;
use Illuminate\Http\Request;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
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
            'inventories.id as id',
            'inventories.name',
            'inventories.opening_qty',
            'inventories.total_qty',
            'inventories.opening_cost',
            'inventories.avg_cost',
            'units.name  as unit',
        ];
        $joins = [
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
            $filters['opening_qty'] = '%' . $searchValue . '%'; // This will be like 'name' => '%searchValue%'
            $filters['name'] = '%' . $searchValue . '%';
            $filters['avg_cost'] = '%' . $searchValue . '%';
            $filters['opening_cost'] = '%' . $searchValue . '%';
            $filters['unit'] = '%' . $searchValue . '%';
        }
        $conditions[] = ['inventories.type', '=', "finish"];
        // Fetch the records using QueryTrait's fetchRecords method
        $result = $this->fetchRecords(
            $this->table,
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
        $products=$this->request->input('products');
        $price=$this->request->input('price');
        $qty=$this->request->input('qty');
        $totals=$this->request->input('total');
        $supplier=$this->request->input('supplier');
        $cdate=$this->request->input('cdate');
        $tcharges=$this->request->input('tcharges');
        $invType=$this->request->input('invType');
        $gtotal=0;
        //total price 
        foreach($totals as $total){
            $gtotal=$total_+$total;
        }
    
        try {
            $data['supplier_id']=$supplier;
            $data['tcharges']=$tcharges;
            $data['edate']=$cdate;
            $data['gtotal']=$gtotal;
            $data['created_at']=now();
            $data['updated_at']=now();
            //first general detail for purchase go in the purchases table
            $inventory=Purchase::create($data);
            $lastInsertedId = $inventory->id;
            foreach($products as $index=> $item){
                $pd['pid']=$lastInsertedId;
                $pd['invType']=$invType[$index];
                $pd['item']=$item;
                $pd['unitprice']=$price[$index];
                $pd['quantity']=$qty[$index];
                $pd['total']=$totals[$index];
                $pd['created_at']=now();
                $pd['updated_at']=now();
                //purchase detail for deep detail of purchase
                PurchaseDetail::create($pd);
                $coa = $invType[$index] == 'inventory' ? 4 : 
                ($invType[$index] == 'finish' ? 5 : 
                ($invType[$index] == 'design' ? 6 : null));
                if($coa){
                    //fetch by id and update inventories table 
                    $inventory = Inventory::find($item); // Find the existing inventory by its ID
                        if ($inventory) {
                            $inventory->total_qty += $qty[$index]; // Add the new value to the existing one
                            $inventory->avg_cost += $price[$index]; // Add the new value to the existing one
                            $inventory->save(); // Save the updated record
                            $track=['inv_id'=>$item,'in'=>$qty[$index],'out'=>0,'total_cost'=>$price[$index],'narrtion'=>'purchase','entry_id'=>$lastInsertedId];
                            //now track inventory 
                            InventoryTrack::create($track);
                        } else {
                            // Handle the case where the inventory record is not found
                            throw new Exception("Inventory record not found.");
                        }
                }
            }

            $transaction = Transaction::create([
                'account_id'  => $coa,
                'contact_id'  => $supplier,
                'debit'        => $gtotal,
                'credit'       =>0,
                'narration'    =>"purchase",
                'transaction_type'=>"purchase",
                'entry_id'=>$lastInsertedId,
                'tdate'=>$cdate
            ]);
            $tid=$transaction->id;
            $leger=[
                'account_id'=>2,
                'contact_id'  => $supplier,
                'transaction_id'=>$tid,
                'debit'        => $gtotal,
                'credit'       =>0,
                'tdate'=>$this->request->input('edate')
            ];
            GeneralLedger::create($leger);

            $stransaction = Transaction::create([
                'account_id'  => 2,
                'contact_id'  => $supplier,
                'debit'        => $gtotal,
                'credit'       =>0,
                'narration'    =>"purchase",
                'transaction_type'=>"purchase",
                'entry_id'=>$lastInsertedId,
                'tdate'=>$cdate
            ]);
            $stid=$stransaction->id;
            $sleger=[
                'account_id'=>5,
                'transaction_id'=>$stid,
                'debit'        => $opening_cost,
                'credit'       =>0,
                'tdate'=>$this->request->input('edate')
            ];
            GeneralLedger::create($sleger);
            $contactLedger=[
                'contact_id'=>$supplier,
                'payment_vid'=>$stid,
                'received_vid'=>0,
                'credit'       =>$gtotal,
                'debit'       =>0,
                'narration'       =>"",
                'status'       =>1,
            ];
            ContactLedger::create($contactLedger);
            logAction('Purchase Created ', $lastInsertedId);
            DB::commit();
            // Success response
            return response()->json([
                'message' => 'Purchase  created successfully!',
                'success' => true
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating inventory: ' . $e->getMessage());
            return response()->json([
                'message' =>  $e->getMessage(),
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
        return Contact::select('id', 'name')->where('type', 2)->get();
    }

}