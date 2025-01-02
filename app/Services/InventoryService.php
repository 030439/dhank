<?php

namespace App\Services;

use App\Traits\QueryTrait;
use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\Machine;
use App\Models\Unit;
use App\Models\InventoryTrack;
use App\Models\Transaction;
use App\Models\GeneralLedger;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Exception;
class InventoryService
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
            'inventories.converted_qty',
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
        $conditions[] = ['inventories.type', '=', "inventory"];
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
    public function store(){

        $validate = Validator::make($this->request->all(), [
            'name' => 'required|unique:inventories,name',
            'opening_qty' => 'required',
            'opening_cost' => 'required',
            'unit_id' => 'required',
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
        $unit=Unit::find($this->request->input('unit_id'));
        $conversion=$unit->conversion;
        
        $opening_cost=$this->request->input('opening_cost')*$this->request->input('opening_qty');
        $data=$this->request->all();
        $data['converted_qty']=$this->request->input('opening_qty')*$conversion;
        $data['total_qty']=$this->request->input('opening_qty');
        $data['avg_cost']=$opening_cost;
        $data['type']='inventory';
        $data['opening_cost']=$opening_cost;
        DB::beginTransaction();
    
        try {
           $inventory=Inventory::create($data);
            $lastInsertedId = $inventory->id;
            $track=['inv_id'=>$lastInsertedId,
                    'in'=>$this->request->input('opening_qty'),
                    'out'=>0,
                    'total_cost'=>$opening_cost,
                    'narrtion'=>'opening',
                    'entry_id'=>$lastInsertedId
                ];
            InventoryTrack::create($track);
            $transaction = Transaction::create([
                'account_id'  => 20,
                'debit'        => $opening_cost,
                'credit'       =>0,
                'narration'    =>"inventory opening account",
                'transaction_type'=>"opening",
                'entry_id'=>$lastInsertedId,
                'tdate'=>$this->request->input('edate')
            ]);
            $tid=$transaction->id;
            $leger=[
                'account_id'=>20,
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

    public function getInventoryProductsType(){
        $parentAccounts = Inventory::select('type')->distinct()->get();
        $accounts=$parentAccounts->map(function ($parentAccount) {
            return [
                'value' => $parentAccount->type, // assuming 'id' is a unique identifier
                'label' => $parentAccount->type // assuming 'name' holds the display name
            ];
        });
        return response()->json([
            'success' => true,
            'types' => $accounts
        ]);
    }
    public function getMachines(){
        $parentAccounts = Machine::all();
        $accounts=$parentAccounts->map(function ($parentAccount) {
            return [
                'value' => $parentAccount->id, // assuming 'id' is a unique identifier
                'label' => $parentAccount->head_code.'('.$parentAccount->size.')' // assuming 'name' holds the display name
            ];
        });
        return response()->json([
            'success' => true,
            'types' => $accounts
        ]);
    }
    public function getInventoryProductsByType(){
        $type=$this->request->input('type');
        $parentAccounts = Inventory::select('id','name')->where('type',$type)->get();
        $accounts=$parentAccounts->map(function ($parentAccount) {
            return [
                'value' => $parentAccount->id, // assuming 'id' is a unique identifier
                'label' => $parentAccount->name // assuming 'name' holds the display name
            ];
        });
        return response()->json([
            'success' => true,
            'types' => $accounts
        ]);
    }

    public function getInventoryProductsByTypeForSale(){
        $type=$this->request->input('type');
        if($type=="inventory"){
            $parentAccounts = Inventory::select('id','name')->where('type','!=','finish')->get();
        }elseif($type=="finish"){
            $parentAccounts = Inventory::select('id','name')->where('type',$type)->get();
        }
        $accounts=$parentAccounts->map(function ($parentAccount) {
            return [
                'value' => $parentAccount->id, // assuming 'id' is a unique identifier
                'label' => $parentAccount->name // assuming 'name' holds the display name
            ];
        });
        return response()->json([
            'success' => true,
            'types' => $accounts
        ]);
    }

    public function getInventoryItemQty(){
        $id=$this->request->input('item');
        $qty = Inventory::select('total_qty')->where('id',$id)->first();
        
        return response()->json([
            'success' => true,
            'types' => $qty
        ]);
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
    public function getAllInventory(){
        return  Inventory::select('id','name')->get();
    }
}
