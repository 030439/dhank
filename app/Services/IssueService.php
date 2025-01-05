<?php

namespace App\Services;

use App\Traits\QueryTrait;
use Illuminate\Http\Request;
use App\Models\IssueMaterialKv;
use App\Models\Inventory;
use App\Models\Design;
use App\Models\Unit;
use App\Models\OtherLedger;
use App\Models\IssueMaterrialToKv;
use App\Models\InventoryTrack;
use App\Models\PurchaseDetail;
use App\Models\DesigenReceiveDetail;
use App\Models\DesignReceive;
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


    public function receivekvListingdesign()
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
     $results = DB::table('design_receive')
     ->select(
         'design_receive.kv',
         'contacts.name as vendor',
         'contacts.id as vid',
         'designs.id as pid',
         'designs.name as items', // Combine item names into a single string
         DB::raw('SUM(desigen_revceive_detail.design_qty) as received') // Calculate received quantity
     )
     ->leftJoin('desigen_revceive_detail', 'design_receive.id', '=', 'desigen_revceive_detail.ds_id')
     ->leftJoin('designs', 'desigen_revceive_detail.design', '=', 'designs.id')
     ->leftJoin('contacts', 'design_receive.kv', '=', 'contacts.id')
     ->groupBy('design_receive.kv', 'contacts.name', 'contacts.id', 'designs.name', 'designs.id') // Group by necessary fields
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
            DB::raw("
                CASE 
                    WHEN issue_material_kv_track.inout = 0 THEN issue_material_kv_track.quantity
                    ELSE 0
                END as issue
            "),
            DB::raw("
                CASE 
                    WHEN issue_material_kv_track.inout = 1 THEN issue_material_kv_track.quantity
                    ELSE 0
                END as received
            "),
            'issue_material_kv_track.inout',
            'issue_material_kv_track.idate'
        )
        ->leftJoin('contacts', 'issue_material_kv_track.kv', '=', 'contacts.id')
        ->leftJoin('inventories', 'issue_material_kv_track.item', '=', 'inventories.id')
        ->where('issue_material_kv_track.kv', $vid)
        ->where('issue_material_kv_track.item', $pro);
    
        if (!empty($searchValue)) {
                    $results->where(function ($query) use ($searchValue) {
                        $query->where('issue_material_kv_track.idate', 'LIKE', "%{$searchValue}%")
                            ->orWhere('issue_material_kv_track.quantity', 'LIKE', "%{$searchValue}%");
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

    public function receivekvDetailListing($pro,$vid)
    {

        // Use request parameters with fallback defaults
        $perPage = $this->request->input('length', 10);
        $start = $this->request->input('start', 0);
        $length = $this->request->input('length', 10);
        $page = ($start / $length) + 1;
        $orderColumn = $this->request->input('orderColumn', 'design_receive.id');
        $orderDirection = $this->request->input('orderDirection', 'asc');
        $draw = $this->request->get('draw');
        $searchValue = $this->request->input('search')['value'] ?? null;

        $results = DB::table('design_receive')
        ->select(
            'design_receive.kv',
            'desigen_revceive_detail.idate as idate',
            'desigen_revceive_detail.design_amount as amount',
        
            'desigen_revceive_detail.design_qty as qty', // Combine item names into a single string
        )
        ->leftJoin('desigen_revceive_detail', 'design_receive.id', '=', 'desigen_revceive_detail.ds_id')
        ->where('desigen_revceive_detail.design',$pro)
        ->groupBy('design_receive.kv', 'desigen_revceive_detail.design_amount','desigen_revceive_detail.design_qty','desigen_revceive_detail.idate'); // Group by necessary fields
           
        if (!empty($searchValue)) {
                $results->where(function ($query) use ($searchValue) {
                    $query->where('issue_material_kv_track.idate', 'LIKE', "%{$searchValue}%")
                        ->orWhere('issue_material_kv_track.quantity', 'LIKE', "%{$searchValue}%");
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
    function productValue($item){
        $is_issued=Inventory::where('id',$item)->first();
        //get average cost as per item cost
        return $is_issued->avg_cost/$is_issued->total_qty;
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

        $itemData=Inventory::where('id',$item)->first();

        $prov_val= $itemData->avg_cost/$itemData->total_qty;


        // $prov_val=$this->productValue($item);
    
        try {
            $data = [
                'kv' => $kv,
                'item' => $item,
                'idate' => $idate,
                'quantity' => $quantity,
                'amount' => round($prov_val * $quantity, 2),
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $coa=20; //raw inventory account 
            //get product value
            
            //check if item is already issued to kv
                $is_issued=IssueMaterrialToKv::where('kv',$kv)->where('item',$item)->first();
            
                if(!empty($is_issued)){
                    $is_issued->amount+=round($prov_val * $quantity, 2);//plus amount into total amount
                    $is_issued->quantity+=$quantity; //plus quantity into total quantity
                    $is_issued->save();
                }else{
                    $issue= ['kv' => $kv,
                    'item' => $item,
                    'amount' => round($prov_val * $quantity, 2),
                    'quantity' => $quantity,
                    'idate' => $idate,
                    'created_at' => now(),
                    'updated_at' => now()];
                 
                    IssueMaterrialToKv::create(
                        $issue
                    );
                }

            $unit=Unit::find($itemData->unit_id);
            $conversion=$unit->conversion;
            // First general detail for purchase goes in the purchases table
            $itemData->avg_cost-=round($prov_val * $quantity, 2);//plus amount into total amount
            $itemData->total_qty-=$quantity; //plus quantity into total quantity
            $itemData->converted_qty-=$conversion*$quantity;
            $itemData->save();

            $last_issue_ = IssueMaterialKv::create($data); 
             $last_issue_id=$last_issue_->id;           
                    $inventory = Inventory::find($item);

                    if ($inventory) {
                        $cost=$prov_val;//$inventory->total_qty/$inventory->avg_cost;

                        $amount=$quantity*$cost;
                        // Now track inventory minus qunatity in original qty
                        InventoryTrack::create([
                            'inv_id' => $item,
                            'in' => 0,
                            'out' => $quantity,
                            'total_cost' => round($prov_val * $quantity, 2),
                            'narrtion' => 'issue material',
                            'entry_id' => $last_issue_id,
                        ]);
                        
                    } else {
                        throw new Exception("Inventory record not found.");
                    }
           
            // Create transactions and ledger entries
            $winp=21; //work in progress
            //work in progress account debit 
            $transaction = Transaction::create([
                'account_id' => $winp,
                'contact_id' => $kv,
                'debit' => $amount,
                'credit' => 0,
                'narration' => "issue",
                'transaction_type' => "issue",
                'entry_id' => $last_issue_id,
                'tdate' => $idate,
            ]);
            // $tid = $transaction->id;
            GeneralLedger::create([
                'account_id' => $winp,
                'contact_id' => $kv,
                'transaction_id' => $transaction->id,
                'debit' => $amount,
                'credit' => 0,
                'tdate' => $idate,
            ]);
            OtherLedger::create([
                'other_id' => 1, //Wip Desigen
                'payment_vid' => "",
                'received_vid' => "",
                'debit' => 0,
                'credit' => $amount,
                'narration' => "Issue Material",
                'status' => 1,
            ]);
             
             //Raw inventory accounts  credit
            $stransaction = Transaction::create([
                'account_id' => 20,
                'contact_id' => $kv,
                'debit' => 0,
                'credit' => $amount,
                'narration' => "issue material",
                'transaction_type' => "issue",
                'entry_id' => $last_issue_id,
                'tdate' => $idate,
            ]);
        
            // $stid = $stransaction->id;
            GeneralLedger::create([
                'account_id' => 20,
                'transaction_id' => $stransaction->id,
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



    public function issueOpening(){
    
        $validate = Validator::make($this->request->all(), [
            'kv' => 'required|integer|exists:contacts,id',
            'idate' => 'required',
            'item.*' => 'required|integer|exists:inventories,id',
            'quantity' => 'required|integer|min:1',
            'cost' => 'required|integer|min:1',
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
        $cost = $this->request->input('cost');

        // $itemData=Inventory::where('id',$item)->first();

        // $prov_val= $itemData->avg_cost/$itemData->total_qty;


        // $prov_val=$this->productValue($item);
    
        try {
            $data = [
                'kv' => $kv,
                'item' => $item,
                'idate' => $idate,
                'quantity' => $quantity,
                'amount' => round($cost * $quantity, 2),
                'created_at' => now(),
                'updated_at' => now(),
            ];
            $coa=20; //raw inventory account 
            //get product value
            
            //check if item is already issued to kv
                $is_issued=IssueMaterrialToKv::where('kv',$kv)->where('item',$item)->first();
            
                if(!empty($is_issued)){
                    $is_issued->amount+=round($cost * $quantity, 2);//plus amount into total amount
                    $is_issued->quantity+=$quantity; //plus quantity into total quantity
                    $is_issued->save();
                }else{
                    $issue= ['kv' => $kv,
                    'item' => $item,
                    'amount' => round($cost * $quantity, 2),
                    'quantity' => $quantity,
                    'idate' => $idate,
                    'created_at' => now(),
                    'updated_at' => now()];
                 
                    IssueMaterrialToKv::create(
                        $issue
                    );
                }

            // $unit=Unit::find($itemData->unit_id);
            // $conversion=$unit->conversion;
            // // First general detail for purchase goes in the purchases table
            // $itemData->avg_cost-=round($prov_val * $quantity, 2);//plus amount into total amount
            // $itemData->total_qty-=$quantity; //plus quantity into total quantity
            // $itemData->converted_qty-=$conversion*$quantity;
            // $itemData->save();

            $last_issue_ = IssueMaterialKv::create($data); 
             $last_issue_id=$last_issue_->id;           
                    // $inventory = Inventory::find($item);

                    // if ($inventory) {
                    //     $cost=$prov_val;//$inventory->total_qty/$inventory->avg_cost;

                         $amount=$quantity*$cost;
                    //     // Now track inventory minus qunatity in original qty
                    //     InventoryTrack::create([
                    //         'inv_id' => $item,
                    //         'in' => 0,
                    //         'out' => $quantity,
                    //         'total_cost' => round($prov_val * $quantity, 2),
                    //         'narrtion' => 'issue material',
                    //         'entry_id' => $last_issue_id,
                    //     ]);
                        
                    // } else {
                    //     throw new Exception("Inventory record not found.");
                    // }
           
            // Create transactions and ledger entries
            $winp=21; //work in progress
            //work in progress account debit 
            $transaction = Transaction::create([
                'account_id' => $winp,
                'contact_id' => $kv,
                'debit' => $amount,
                'credit' => 0,
                'narration' => "Opening",
                'transaction_type' => "issue Opening",
                'entry_id' => $last_issue_id,
                'tdate' => $idate,
            ]);
            // $tid = $transaction->id;
            GeneralLedger::create([
                'account_id' => $winp,
                'contact_id' => $kv,
                'transaction_id' => $transaction->id,
                'debit' => $amount,
                'credit' => 0,
                'tdate' => $idate,
            ]);

            OtherLedger::create([
                'other_id' => 1, //Wip Design
                'payment_vid' => "",
                'received_vid' => "",
                'debit' => 0,
                'credit' => $amount,
                'narration' => "Issue material Opening",
                'status' => 1,
            ]);
             
             //Raw inventory accounts  credit
            // $stransaction = Transaction::create([
            //     'account_id' => 20,
            //     'contact_id' => $kv,
            //     'debit' => 0,
            //     'credit' => $amount,
            //     'narration' => "issue material Opening",
            //     'transaction_type' => "issue Opening",
            //     'entry_id' => $last_issue_id,
            //     'tdate' => $idate,
            // ]);
        
            // $stid = $stransaction->id;
            // GeneralLedger::create([
            //     'account_id' => 20,
            //     'transaction_id' => $stransaction->id,
            //     'debit' => 0,
            //     'credit' => $amount,
            //     'tdate' => $idate,
            // ]);

            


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



    public function getMachineSize($machine){
        $machine = DB::table('machines')->select('size')->where('id',$machine)->first();
        return $machine->size;
    }
    
    public function receiveStore(){
        
        $validate = Validator::make($this->request->all(), [
            'vendor' => 'required|integer|exists:contacts,id',
            'invoice' => 'required',
            'cdate' => 'required',
            'designs.*' => 'required|integer|exists:designs,id',
            'machines.*' => 'required|integer|exists:machines,id',
            'sheets.*' => 'required|integer|min:1',
            'price.*' => 'required|integer',
            'qty.*' => 'required',
            'total.*' => 'required',
            'is_materail_included.*' => 'required',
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
        $vendor = $this->request->input('vendor');
        $invoice = $this->request->input('invoice');
        $cdate = $this->request->input('cdate');

        $designs = $this->request->input('designs');
        $machines = $this->request->input('machines');
        $sheets = $this->request->input('sheets');
        $price = $this->request->input('price');
        $qty = $this->request->input('qty');
        $totals = $this->request->input('total');
        $is_materail_included = $this->request->input('is_materail_included');

        $grandTotal = 0;
    
        // Total price calculation
        foreach($totals as $total){
            $grandTotal += $total; // Accumulate total
        }
    
        try {
            $data = [
                'kv' => $vendor,
                'amount' => $grandTotal,
                'idate' => $cdate,
                'invoice' => $invoice,
                'created_at' => now(),
                'updated_at' => now(),
            ];
         
            // First general detail for purchase goes in the purchases table
          
            $design_receive= DesignReceive::create($data);
            // dd($design_receive);
            $lastInsertedId = $design_receive->id;
             
    
            foreach($totals as $index => $item){
                $machine_size=$this->getMachineSize($machines[$index]);
                

                $design_=Design::where('id',$designs[$index])->first();

                $get_item=$design_->pid;   

               

                $issued_material = IssueMaterrialToKv::where('kv',$vendor)->where('item',$get_item)->first();
               
                $total_issued_qty=$issued_material->quantity;
                $total_issued_amount=$issued_material->amount;

                $getPerPieceCost=$total_issued_amount/$total_issued_qty;

                $use_material=$sheets[$index]*$machine_size;
                
                $material_cost=($sheets[$index]*$machine_size)*($getPerPieceCost);

                $design_cost=$totals[$index];

                $final_cost=$material_cost+$design_cost;
                // dd($material_cost,$design_cost,$final_cost);

                $issueTrack = [
                    'kv' => $vendor,
                    'item' => $get_item,
                    'idate' => $cdate,
                    'quantity' => $use_material,
                    'amount' => $material_cost,
                    'inout'=>1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                
                IssueMaterialKv::create($issueTrack);
                
                
                 $pd = [
                    'ds_id'=>$lastInsertedId,
                    'machine'=>$machines[$index],
                    'design'=>$designs[$index],
                    'sheet'=>$sheets[$index],
                    'idate'=>$cdate,
                    'invoice'=>$invoice,
                    'design_amount'=>$totals[$index],
                    'design_qty'=>$qty[$index],
                    'total_design_cost'=>$design_cost,
                    'material_cost'=>$material_cost,
                    'used_material'=>$use_material,
                    'final_cost'=>$final_cost,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                //deduct issued material cost and qty from isseed vendor 
                $issued_material->quantity-=$use_material;
                // $issued_material->inout=1;
                $issued_material->amount-=$material_cost;
                $issued_material->save();

                
                //add inventory qty
                $inventory_design = Inventory::where('design_id',$designs[$index])->first();
               
                $unit=Unit::find($inventory_design->unit_id);
                $conversion=$unit->conversion;

                $inventory_design->converted_qty+=$qty[$index];
                $inventory_design->avg_cost+=$final_cost;
                $inventory_design->total_qty+=$qty[$index];


                $if_added=$inventory_design->save();

                $design_receive_id=DesigenReceiveDetail::create($pd);
                
                $inv_track=InventoryTrack::create([
                    'inv_id' => $inventory_design->id,
                    'in' => $qty[$index],
                    'out' => 0,
                    'total_cost' =>$final_cost,
                    'narrtion' => 'design received',
                    'entry_id' => $design_receive_id->id,
                ]);
                //inv id
                $inv_track_id=$inv_track->id;


            }
         
    
            // Create transactions and ledger entries


             //work in progress account credit and kv account credit
            $cransaction = Transaction::create([
                'account_id' => 21,
                'contact_id' => $vendor,
                'debit' => 0,
                'credit' => $material_cost,
                'narration' => "design  receive",
                'transaction_type' => "design-received",
                'entry_id' => $inv_track_id,
                'tdate' => $cdate,
            ]);
    
            // $cid = $cransaction->id;
            GeneralLedger::create([
                'account_id' => 21,
                'contact_id' => $vendor,
                'transaction_id' => $cransaction->id,
                'debit' => 0,
                'credit' => $material_cost,
                'tdate' => $cdate,
            ]); 
            // other account
            OtherLedger::create([
                'other_id' =>1, //Wip Design 
                'payment_vid' => "",
                'received_vid' => "",
                'debit' => $material_cost,
                'credit' => 0,
                'narration' => "Issue Material",
                'status' => 1,
            ]);

    
            //Raw Inventory account credit and kv account debit
            $rtransaction = Transaction::create([
                'account_id' =>20,
                'contact_id' => $vendor,
                'debit' => $final_cost,
                'credit' => 0,
                'narration' => "design receive",
                'transaction_type' => "design-receive",
                'entry_id' => $inv_track_id,
                'tdate' => $cdate,
            ]);
    
            // $dtid = $dtransaction->id;
            GeneralLedger::create([
                'account_id' => 20,
                'transaction_id' => $rtransaction->id,
                'debit' => $final_cost,
                'credit' => 0,
                'tdate' => $cdate,
            ]);


             //Design cost in Ebroidary  account credit and kv account debit
             $dstransaction = Transaction::create([
                'account_id' =>28,
                'contact_id' => $vendor,
                'debit' => 0,
                'credit' =>$design_cost,
                'narration' => "design receive",
                'transaction_type' => "design-receive",
                'entry_id' => $inv_track_id,
                'tdate' => $cdate,
            ]);
    
            // $dtid = $dtransaction->id;
            GeneralLedger::create([
                'account_id' => 28,
                'transaction_id' => $dstransaction->id,
                'debit' => 0,
                'credit' => $design_cost,
                'tdate' => $cdate,
            ]);


            ContactLedger::create([
                'contact_id' => $vendor,
                'payment_vid' => "",
                'received_vid' => "",
                'credit' => $design_cost,
                'debit' => 0,
                'narration' => "Design receive ",
                'status' => 1,
            ]);

    
        

            logAction('Design receive Store Created ', $lastInsertedId);
            DB::commit();
    
            // Success response
            return response()->json([
                'message' => 'Design receive Store created successfully!',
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