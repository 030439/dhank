<?php

namespace App\Services;

use App\Traits\QueryTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\Inventory;
use App\Models\InventoryTrack;
use App\Models\Transaction;
use App\Models\GeneralLedger;
use Illuminate\Http\JsonResponse;
use Exception;
class SetupService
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
            'contacts.cnic',
            'contacts.address',
            'contacts.opening_balance',
            'contacts.opening_balance_type',
            'contact_type.name  as type',
        ];
        $joins = [
            [
                'table' => 'contact_type',
                'first' => 'contacts.type',
                'operator' => '=',
                'second' => 'contact_type.id',
                'type'=>'leftJoin'
            ],
        ];
        // Initialize an array for the conditions
        $filters = [];

        if (!empty($searchValue)) {
            // Using an associative array instead of a nested array
            $filters['company_name'] = '%' . $searchValue . '%'; // This will be like 'name' => '%searchValue%'
            $filters['name'] = '%' . $searchValue . '%';
            $filters['phone'] = '%' . $searchValue . '%';
            $filters['cnic'] = '%' . $searchValue . '%';
            $filters['opening_balance_type'] = '%' . $searchValue . '%';
            $filters['type'] = '%' . $searchValue . '%';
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
    //get units and expense categories
    public function unitsAndExpCat(){
        $units = DB::table('units')->select('id', 'name','conversion')->get();

        $all_units=$units->map(function ($unit) {
            return [
                'id' => $unit->id, // assuming 'id' is a unique identifier
                'name' => $unit->name, // assuming 'name' holds the display name
                'conversion' => $unit->conversion
            ];
        });
        $expense_category = DB::table('expense_categories')->select('id', 'name')->get();

        $expenseCat=$expense_category->map(function ($exp_cat) {
            return [
                'id' => $exp_cat->id, // assuming 'id' is a unique identifier
                'name' => $exp_cat->name // assuming 'name' holds the display name
            ];
        });
        return [
            'expenseCat' => $expenseCat,
            'units' => $all_units
        ];
    }

    public function getunits(){
        return DB::table('units')->select('id', 'name','conversion')->get();
    }
    public function expenses(){
        return DB::table('expense_categories')->select('id', 'name')->get();
    }

    //store expense category
    public function expCatStore(){
        $validate = Validator::make($this->request->all(), [
            'name' => 'required',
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
    
    
            $lastInsertedId  = DB::table('expense_categories')->insert([
                'name' => $this->request->input('name'),
                'created_at' => now(), // Ensure timestamps are included
                'updated_at' => now(),
            ]);
            logAction('Expense Category  Created ', $lastInsertedId);
            DB::commit();
            // Success response
            return response()->json([
                'message' => 'Expense category created successfully!',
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
    public function unitStore(){
        $validate = Validator::make($this->request->all(), [
            'name' => 'required',
            'conversion' => 'required',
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
    
    
            $lastInsertedId  = DB::table('units')->insert([
                'name' => $this->request->input('name'),
                'conversion' => $this->request->input('conversion'),
                'created_at' => now(), // Ensure timestamps are included
                'updated_at' => now(),
            ]);
            logAction('Unit  Created ', $lastInsertedId);
            DB::commit();
            // Success response
            return response()->json([
                'message' => 'Unit category created successfully!',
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

      //design store with image 
    public function designStore()
    {
        $validate = Validator::make($this->request->all(), [
            'name' => 'required',
            'opening_qty' => 'required',
            'designpro' => 'required|integer|exists:inventories,id',
            'opening_cost' => 'required',
            'edate' => 'required',
            'code' => 'required',
        ]);

        if ($validate->fails()) {
            // Format the error messages as a single string with line breaks
            $errorMessages = implode("\n", $validate->errors()->all());

            return response()->json([
                'success' => false,
                'message' => "\n" . $errorMessages,
            ], 422); // Unprocessable Entity
        }

        DB::beginTransaction();

        try {
            // Insert the unit record and get its ID
            $designsertedId = DB::table('designs')->insertGetId([
                'name' => $this->request->input('name'),
                'code' => $this->request->input('code'),
                'pid' => $this->request->input('designpro'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Handle the image upload and store it manually
            $image = $this->request->file('image');
            if($image){
                $fileName = $image->getClientOriginalName();
                 $filePath = $image->storeAs('images', $fileName, 'public');
                DB::table('media')->insert([
                    'name' => $fileName,
                    'file_name' => $fileName,
                    'disk' => 'public',
                    'mime_type' => $image->getMimeType(),
                    'size' => $image->getSize(),
                    'collection_name' => 'images',
                    'model_id' => $designsertedId, // ID of the unit
                    'model_type' => 'designs',       // Reference to the units table
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            
            

            // Insert media information directly into the media table
            
            $opening_cost=$this->request->input('opening_qty')*$this->request->input('opening_cost');
            $data['name']=$this->request->input('name');
            $data['opening_qty']=$this->request->input('opening_qty');
            $data['edate']=$this->request->input('edate');
            $data['total_qty']=$this->request->input('opening_qty');
            $data['avg_cost']=$this->request->input('opening_cost')*$this->request->input('opening_qty');;
            $data['unit_id']=1;
            $data['type']='design';
            $data['converted_qty']=$this->request->input('opening_qty');;
            $data['design_id']=$designsertedId;
            $data['opening_cost']=$opening_cost;

            $inventory=Inventory::create($data);
            $lastInsertedId = $inventory->id;
            $track=[
                'inv_id'=>$lastInsertedId,
                'in'=>$this->request->input('opening_qty'),
                'out'=>0,
                'total_cost'=>$opening_cost,
                'narrtion'=>'opening',
                'entry_id'=>$lastInsertedId];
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
            

            logAction('design Created', $lastInsertedId);

            DB::commit();

            return response()->json([
                'message' => 'design category created successfully!',
                'success' => true,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating account: ' . $e->getMessage());

            return response()->json([
                'message' => $e->getMessage(),
                'success' => false,
            ]);
        }
    }
    //machine store 
    public function machineStore(){
        $validate = Validator::make($this->request->all(), [
            'areaCode' => 'required',
            'headCode' => 'required',
            'size' => 'required',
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
            $lastInsertedId  = DB::table('machines')->insert([
                'area_code' => $this->request->input('areaCode'),
                'head_code' => $this->request->input('headCode'),
                'size' => $this->request->input('size'),
                'created_at' => now(), // Ensure timestamps are included
                'updated_at' => now(),
            ]);
            logAction('machines  Created ', $lastInsertedId);
            DB::commit();
            // Success response
            return response()->json([
                'message' => 'machines created successfully!',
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

    
    //machines and design data fetch
    public function machinesAndDesigns(){
        $units = DB::table('designs')
        ->join('inventories', 'designs.pid', '=', 'inventories.id')
        ->select('designs.id', 'designs.name', 'designs.code','inventories.name as product')
        ->get();

        $all_units = $units->map(function ($unit) {
            // Fetch the related image from the media table
            $image = DB::table('media')
                ->where('model_id', $unit->id)
                ->where('model_type', 'designs')
                ->value('file_name');

            return [
                'id' => $unit->id,
                'name' => $unit->name,
                'product' => $unit->product,
                'code' => $unit->code,
                'img' => $image ? asset('storage/images/' . $image) : null,
            ];
        });
        $expense_category = DB::table('machines')->select('id', 'area_code','head_code','size')->get();

        $expenseCat=$expense_category->map(function ($exp_cat) {
            return [
                'id' => $exp_cat->id, // assuming 'id' is a unique identifier
                'area' => $exp_cat->area_code, // assuming 'name' holds the display name
                'head_code'=>$exp_cat->head_code,
                'size'=>$exp_cat->size
            ];
        });
        return [
            'machines' => $expenseCat,
            'designes' => $all_units
        ];
    }

   

  
    public function getUnitByItem($itemId)
    {
        // $itemId = $this->request->input('item'); // Assuming 'item_id' is sent in the request
    
        $unit = DB::table('units')
            ->join('inventories', 'inventories.unit_id', '=', 'units.id')
            ->where('inventories.id', $itemId) // Match the item ID
            ->select('units.name', 'units.id','units.conversion') // Correct table reference
            ->first();
    
        if ($unit) {
            return response()->json(['unit' => $unit->name,'conversion'=>$unit->conversion]); // Return the unit name in JSON format
        }
    
        return response()->json(['error' => 'Unit not found'], 404); // Return error if no unit is found
    }
    


    
   
   

}
