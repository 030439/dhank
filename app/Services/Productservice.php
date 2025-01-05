<?php

namespace App\Services;

use App\Traits\QueryTrait;
use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\FinishProduct;
use App\Models\finishProductFormula;
use App\Models\FinishProductMaterials;
use App\Models\InventoryTrack;
use App\Models\Transaction;
use App\Models\GeneralLedger;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Exception;
class Productservice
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
            $filters['inventories.opening_qty'] = '%' . $searchValue . '%'; // This will be like 'name' => '%searchValue%'
            $filters['inventories.name'] = '%' . $searchValue . '%';
            $filters['inventories.avg_cost'] = '%' . $searchValue . '%';
            $filters['inventories.opening_cost'] = '%' . $searchValue . '%';
            $filters['units.name'] = '%' . $searchValue . '%';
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

    public function formulaStore(){

        $validate = Validator::make($this->request->all(), [
            'name' => 'required|unique:inventories,name',
            'opening_qty' => 'required',
            'opening_cost' => 'required',
            'products.*' => 'required|integer|exists:inventories,id',
            'qty.*' => 'required|integer|min:1',
            'edate' => 'required'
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
            $products = $this->request->input('products');
            $quantities = $this->request->input('qty');
            foreach ($products as $index => $productId) {
                $records=[];
                $records['name']=$this->request->input('name');
                $records['inv_id']=$products[$index];
                $records['inv_qty']=$quantities[$index];
                $records['edate']=$this->request->input('edate');
                FinishProduct::create($records);
            }
            $opening_cost=$this->request->input('opening_qty')*$this->request->input('opening_cost');
            $data['name']=$this->request->input('name');
            $data['opening_qty']=$this->request->input('opening_qty');
            $data['edate']=$this->request->input('edate');
            $data['total_qty']=$this->request->input('opening_qty');
            $data['avg_cost']=$this->request->input('opening_cost');
            $data['type']='finish';
            $data['opening_cost']=$opening_cost;

            $inventory=Inventory::create($data);
            $lastInsertedId = $inventory->id;
            $track=['inv_id'=>$lastInsertedId,'in'=>$this->request->input('opening_qty'),'out'=>0,'total_cost'=>$opening_cost,'narrtion'=>'opening','entry_id'=>$lastInsertedId];
            InventoryTrack::create($track);
            $transaction = Transaction::create([
                'account_id'  => 5,
                'debit'        => $opening_cost,
                'credit'       =>0,
                'narration'    =>"inventory opening account",
                'transaction_type'=>"opening",
                'entry_id'=>$lastInsertedId,
                'tdate'=>$this->request->input('edate')
            ]);
            $tid=$transaction->id;
            $leger=[
                'account_id'=>5,
                'transaction_id'=>$tid,
                'debit'        => $opening_cost,
                'credit'       =>0,
                'tdate'=>$this->request->input('edate')
            ];
             GeneralLedger::create($leger);
            
            logAction('Inverntory Created ', $lastInsertedId);
            DB::commit();
            // Success response
            return response()->json([
                'message' => 'Inventory  created successfully!',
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
    
    public function store(){

        $validate = Validator::make($this->request->all(), [
            'name' => 'required|unique:finish_product_formulas,name',
            'products*' => 'required|integer|exists:inventories,id',
            'qty.*' => 'required|integer',
            'opening_qty' => 'required',
            'opening_cost' => 'required',
            'edate' => 'required'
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
            // $formula['name']=$this->request->input('name');
            // $fid=finishProductFormula::create($foruma);

             $products = $this->request->input('products');
             $quantities = $this->request->input('qty');
            // $edate=date("Y-m-d");
            // foreach ($products as $index => $productId) {
            //     $records=[];
            //     $records['fpid']=$fid;
            //     $records['inv_id']=$productId[$index];
            //     $records['inv_qty']=$quantities[$index];
            //     $records['edate']=$edate;
            //     FinishProductMaterials::create($records);
            // }
            $opening_cost=$this->request->input('opening_qty')*$this->request->input('opening_cost');
            $data['name']=$this->request->input('name');
            $data['opening_qty']=$this->request->input('opening_qty');
            $data['edate']=$this->request->input('edate');
            $data['total_qty']=$this->request->input('opening_qty');
            $data['avg_cost']=$this->request->input('opening_cost');
            $data['type']='finish';
            $data['unit_id']=1;
            $data['opening_cost']=$opening_cost;

            $invEntry=Inventory::create($data);
            $lastInsertedId=$invEntry->id;
            foreach ($products as $index => $productId) {
                $records=[];
                $records['fpid']=$lastInsertedId;
                $records['inv_id']=$productId;
                $records['inv_qty']=$quantities[$index];
                $records['edate']=$this->request->input('edate');
                FinishProductMaterials::create($records);
            }
            $track=['inv_id'=>$lastInsertedId,'in'=>$this->request->input('opening_qty'),'out'=>0,'total_cost'=>$opening_cost,'narrtion'=>'opening','entry_id'=>$lastInsertedId];
            InventoryTrack::create($track);
            
            $transaction = Transaction::create([
                'account_id'  =>22, //finish good inventory
                'debit'        => $opening_cost,
                'credit'       =>0,
                'narration'    =>"inventory opening account",
                'transaction_type'=>"opening",
                'entry_id'=>$lastInsertedId,
                'tdate'=>$this->request->input('edate')
            ]);
            $tid=$transaction->id;
            $leger=[
                'account_id'=>22,
                'transaction_id'=>$tid,
                'debit'        => $opening_cost,
                'credit'       =>0,
                'tdate'=>$this->request->input('edate')
            ];
             GeneralLedger::create($leger);
            
            logAction('Finish Inverntory Created ', $lastInsertedId);
            DB::commit();
            // Success response
            return response()->json([
                'message' => 'Finish Inventory  created successfully!',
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

}