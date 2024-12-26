<?php

namespace App\Services;

use App\Traits\QueryTrait;
use Illuminate\Http\Request;
use App\Models\IssueMaterialKv;
use App\Models\Inventory;
use App\Models\Design;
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
            $coa=8;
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
            // First general detail for purchase goes in the purchases table
            $itemData->avg_cost-=round($prov_val * $quantity, 2);//plus amount into total amount
            $itemData->total_qty-=$quantity; //plus quantity into total quantity
            $itemData->save();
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
                            'total_cost' => round($prov_val * $quantity, 2),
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
            $design_receive = DesignReceive::create($data);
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
                $design_cost=$totals[$index]*$qty[$index];
                $final_cost=$material_cost+$design_cost;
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
                $issued_material->amount-=$material_cost;
                $issued_material->save();
                //decrease inventory qty
                $inventory_design = Inventory::where('design_id',$designs[$index]);
                $inventory_design->avg_cost+=$final_cost;
                $inventory_design->total_qty+=$qty[$index];
                $inventory_design->save();

                
                // Purchase detail for deep detail of purchase
            
                DesigenReceiveDetail::create($pd);
    
               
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
                  
                    if ($inventory) {
                        $inventory->total_qty += $qty[$index];
                        $inventory->avg_cost += $totals[$index];
                        $inventory->save();
                        // Now track inventory
                        InventoryTrack::create([
                            'inv_id' => $item,
                            'in' => $qty[$index],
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
    
            // Create transactions and ledger entries
            $transaction = Transaction::create([
                'account_id' => $coa,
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
                'account_id' => 2,
                'contact_id' => $supplier,
                'transaction_id' => $tid,
                'debit' => $grandTotal,
                'credit' => 0,
                'tdate' => $cdate,
            ]);
    
            $stransaction = Transaction::create([
                'account_id' => 2,
                'contact_id' => $supplier,
                'debit' => $grandTotal,
                'credit' => 0,
                'narration' => "purchase",
                'transaction_type' => "purchase",
                'entry_id' => $lastInsertedId,
                'tdate' => $cdate,
            ]);
    
            $stid = $stransaction->id;
            GeneralLedger::create([
                'account_id' => 5,
                'transaction_id' => $stid,
                'debit' => $grandTotal,
                'credit' => 0,
                'tdate' => $cdate,
            ]);
    
            ContactLedger::create([
                'contact_id' => $supplier,
                'payment_vid' => $stid,
                'received_vid' => 0,
                'credit' => $grandTotal,
                'debit' => 0,
                'narration' => "Material Purchase",
                'status' => 1,
            ]);
            //expnse effect for contacts
            $etransaction = Transaction::create([
                'account_id' => 2,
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
                'account_id' => 5,
                'transaction_id' => $etid,
                'credit' => $tcharges,
                'debit' => 0,
                'tdate' => $cdate,
            ]);
    
            ContactLedger::create([
                'contact_id' => $supplier,
                'payment_vid' => $etid,
                'received_vid' => 0,
                'credit' => $tcharges,
                'narration' => "Transport Charges",
                'debit' => 0,
                'narration' => "",
                'status' => 1,
            ]);


            //expnse effect for Expense Account
            $etransaction = Transaction::create([
                'account_id' => $coa,
                'contact_id' => $supplier,
                'debit' => $tcharges,
                'credit' => 0,
                'narration' => "Transport expense",
                'transaction_type' => "expense",
                'entry_id' => $lastInsertedId,
                'tdate' => $cdate,
            ]);
    
            $e_tid = $etransaction->id;
            GeneralLedger::create([
                'account_id' => 5,
                'transaction_id' => $e_tid,
                'debit' => $tcharges,
                'credit' => 0,
                'tdate' => $cdate,
            ]);
    
            ExpenseLedger::create([
                'coa' => 7,
                'payment_vid' => $lastInsertedId,
                'received_vid' => 0,
                'debit' => $tcharges,
                'credit' => 0,
                'narration' => "Transport Charges",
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

}