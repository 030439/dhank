<?php

namespace App\Services;

use App\Traits\QueryTrait;
use Illuminate\Http\Request;
use App\Models\Inventory;
use App\Models\OtherLedger;
use App\Models\ContactLedger;
use App\Models\FinishProduct;
use App\Models\finishProductFormula;
use App\Models\FinishProductMaterials;
use App\Models\InventoryTrack;
use App\Models\Transaction;
use App\Models\Production;
use App\Models\ProductionTrack;
use App\Models\ProductionMaterialDetail;
use App\Models\Contact;
use App\Models\GeneralLedger;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Exception;
class ProductionService
{
    //
    use QueryTrait;

    protected $table;
    protected $request;

    public function __construct(Request $request)
    {
        $this->table = 'production'; // Define the table name for users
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
            'production.id as id',
            'production.labour_charges',
            'production.qty as qty',
            'production.receive as receive_qty',
            'production.edate as edate',
            'production.ref as ref',
            'contacts.name as karigar',
            'inventories.name as product',
        ];
        $joins = [
            [
                'table' => 'inventories',
                'first' => 'production.finish_product',
                'operator' => '=',
                'second' => 'inventories.id',
                'type'=>'leftJoin'
            ],

            [
                'table' => 'contacts',
                'first' => 'production.karigar',
                'operator' => '=',
                'second' => 'contacts.id',
                'type'=>'leftJoin'
            ],
        ];
        // Initialize an array for the conditions
        $filters = [];

        if (!empty($searchValue)) {
            // Using an associative array instead of a nested array
            $filters['production.qty'] = '%' . $searchValue . '%'; // This will be like 'name' => '%searchValue%'
            $filters['inventories.name'] = '%' . $searchValue . '%';
            $filters['production.receive'] = '%' . $searchValue . '%';
            $filters['contacts.name'] = '%' . $searchValue . '%';
            $filters['production.edate'] = '%' . $searchValue . '%';
        }
        $conditions=[];//= ['inventories.type', '=', "finish"];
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

        $data = $result['data'];
        foreach ($data as &$row) {
            // Example logic for the 'ref' key
            if ($row->ref == '0') {
                $row->ref = 'Self Production';
            }
             else {
                $ref=Contact::where('id', $row->ref)->pluck('name')->first();
                $row->ref= $ref; // Apply default value if no conditions match
            }
        }

        // Return only the data if pagination is enabled, or full response if not paginated
        return[
            'data' => $result['data'],
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'draw' => $draw,
        ];
    }

    public function productLedger($id)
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
            'production_tracks.id as id',
            'production_tracks.issued_qty as issue',
            'production_tracks.received_qty as received',
            'production_tracks.edate as edate',
        ];
        // $joins = [
        //     [
        //         'table' => 'inventories',
        //         'first' => 'production.finish_product',
        //         'operator' => '=',
        //         'second' => 'inventories.id',
        //         'type'=>'leftJoin'
        //     ],

        //     [
        //         'table' => 'contacts',
        //         'first' => 'production.karigar',
        //         'operator' => '=',
        //         'second' => 'contacts.id',
        //         'type'=>'leftJoin'
        //     ],
        // ];
        $joins=[];
        // Initialize an array for the conditions
        $filters = [];

        if (!empty($searchValue)) {
            // Using an associative array instead of a nested array
            $filters['production_tracks.issued_qty'] = '%' . $searchValue . '%'; // This will be like 'name' => '%searchValue%'
            $filters['production_tracks.issued_qty'] = '%' . $searchValue . '%';
            $filters['production_tracks.edate'] = '%' . $searchValue . '%';
        }
        $conditions[] = ['production_tracks.production_id', '=', $id];
        // Fetch the records using QueryTrait's fetchRecords method
        $result = $this->fetchRecords(
            "production_tracks",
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

    
    public function storeProduction(){
        $validate = Validator::make($this->request->all(), [
            'vendor' => 'required|exists:contacts,id',
            'product' => 'required|integer|exists:inventories,id',
            // 'customer' => 'required',
            'opening_qty' => 'required',
            'opening_cost' => 'required',
            'edate' => 'required',
            'products*' => 'required|integer|exists:inventories,id',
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
            $vendor = $this->request->input('vendor');
            $customer = $this->request->input('customer');
            $product = $this->request->input('product');
            $qty = $this->request->input('opening_qty');
            $cost = $this->request->input('opening_cost');
            $edate = $this->request->input('edate');
            $products = $this->request->input('products');
            $issue_qty = $this->request->input('issue');
            $req_qty = $this->request->input('req');
            $issue_cost = $this->request->input('issue_cost');
            $total=0;
            foreach($products as $index=> $pro){
                $cleanedCost = floatval(str_replace(',', '', $issue_cost[$index]));
                $total += $cleanedCost;
            }

            $chck_if_product_issued=Production::where('finish_product',$product)->where('karigar',$vendor)->first();
           
            if($chck_if_product_issued){
                // $rec_amount=($chck_if_product_issued->amount/$chck_if_product_issued->qty)* $chck_if_product_issued->receive;
                $chck_if_product_issued->qty += $qty;
                $chck_if_product_issued->labour_charges = $cost;
                $chck_if_product_issued->amount += $total;
                // $chck_if_product_issued->amount += $rec_amount;
                $chck_if_product_issued->save();
                $lastInsertedId=$chck_if_product_issued->id;

            }else{

                $data = [
                    'karigar'=>$vendor,
                    'finish_product'=>$product,
                    'qty'=>$qty,
                    'labour_charges'=>$cost,
                    'amount'=>$total,
                    'ref'=>$customer,
                    'receive'=>0,
                    'rec_amount'=>0,
                    'edate'=>$edate,
                ];
                $production_=Production::create($data);
                $lastInsertedId =$production_->id;
            }
            // $lastInsertedId = $production->id;

            foreach ($products as $index => $productId) {
                $records = [
                    'production_id' => $lastInsertedId, // Should be an integer
                    'inv_id' => $productId,
                    'req_qty' => $req_qty[$index],
                    'iss_qty' => $issue_qty[$index],
                    'rem_qty' => $req_qty[$index] - $issue_qty[$index],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                
                $production_issue_id = ProductionMaterialDetail::create($records);
                

                

                $item = Inventory::where('id',$productId)->first();
                $name = [
                    'name' => $item->name,
                    'total_qty' => $item->total_qty,
                    'avg_cost' => $item->avg_cost,
                    'unit'=>$item->unit_id
                ];
                $unit_conversion = DB::table('units')->select('id', 'conversion')->where('id',$name['unit'])->first();
               
                $deduct_qty=$issue_qty[$index]/$unit_conversion->conversion;
           

                $item->total_qty -= $deduct_qty;
                $item->converted_qty -= $deduct_qty;
                $item->avg_cost -= $issue_cost[$index];
                $item->save();
               
                $track=[
                    'inv_id'=>(int)$productId,
                    'out'=>(float)$issue_qty[$index],
                    'in'=>0,
                    'total_cost'=>(float)$issue_cost[$index],
                    'narrtion'=>'production issue',
                    'entry_id'=>$lastInsertedId
                ];
                 $inv_track=InventoryTrack::create($track);
               
            }




            

            //credit entery for production issue

            $transaction = Transaction::create([
                'account_id'  => 20,  //Raw inv account
                'contact_id' => $vendor,
                'debit'        => 0,
                'credit'       =>$total,
                'narration'    =>"production issue",
                'transaction_type'=>"issue",
                'entry_id'=>$lastInsertedId,
                'tdate'=>$edate]);

                $leger=[
                    'account_id'=>20,
                    'transaction_id'=>$transaction->id,
                    'credit'        => $total,
                    'debit'       =>0,
                    'tdate'=>$edate
                ];
                GeneralLedger::create($leger);



                //debit entery for production issue in work in progress  account
                $dtransaction = Transaction::create([
                    'account_id'  => 21,
                    'contact_id' => $vendor,
                    'debit'        => $total,
                    'credit'       =>0,
                    'narration'    =>"production issue",
                    'transaction_type'=>"issue",
                    'entry_id'=>$lastInsertedId,
                    'tdate'=>$edate]);

                    $leger=[
                        'account_id'=>21,  // work in progress  account
                        'transaction_id'=>$dtransaction->id,
                        'credit'        => 0,
                        'debit'       =>$total,
                        'tdate'=>$edate
                    ];
                    GeneralLedger::create($leger);
                   
                    OtherLedger::create([
                        'other_id' => 2,  //WIP Production account in other account
                        'payment_vid' => "",
                        'received_vid' => "",
                        'debit' => 0,
                        'credit' => $total,
                        'narration' => "Prodiction Issue",
                        'status' => 1,
                    ]);

                

            $production_track=[
                'production_id'=>$lastInsertedId,
                'finish_product'=>$product,
                'issued_qty'=>$qty,
                'final_cost'=>$total+$cost,
                'material_cost'=>$total,
                'received_qty'=>0,
                'edate'=>$edate,
                'labour_charges'=>$cost
            ];
            
            ProductionTrack::create($production_track);
            
          
            logAction('Production issue Created ', $lastInsertedId);
            DB::commit();
            // Success response
            return response()->json([
                'message' => 'Production issue  created successfully!',
                'success' => true
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating Production: ' . $e->getMessage());
            return response()->json([
                'message' =>  $e->getMessage(),
                'success' => false
            ]);
        }
        

    }

    public function openingStore(){
    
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
        try {
        $vendor = $this->request->input('kv');
        $product = $this->request->input('item');
        $edate = $this->request->input('idate');
        $qty = $this->request->input('quantity');
        $cost=$this->request->input('cost');

        $chck_if_product_issued=Production::where('finish_product',$product)->where('karigar',$vendor)->first();
           $total=$cost*$qty;
        if($chck_if_product_issued){
            // $rec_amount=($chck_if_product_issued->amount/$chck_if_product_issued->qty)* $chck_if_product_issued->receive;
            $chck_if_product_issued->qty += $qty;
            $chck_if_product_issued->labour_charges += 0;
            $chck_if_product_issued->amount += $total;
            // $chck_if_product_issued->amount += $rec_amount;
            $chck_if_product_issued->save();
            $lastInsertedId=$chck_if_product_issued->id;

        }else{

            $data = [
                'karigar'=>$vendor,
                'finish_product'=>$product,
                'qty'=>$qty,
                'labour_charges'=>0,
                'amount'=>$total,
                'ref'=>0,
                'receive'=>0,
                'rec_amount'=>0,
                'edate'=>$edate,
            ];
            $production_=Production::create($data);
            $lastInsertedId =$production_->id;
        }
        // $lastInsertedId = $production->id;

        // foreach ($products as $index => $productId) {
        //     $records = [
        //         'production_id' => $lastInsertedId, // Should be an integer
        //         'inv_id' => $productId,
        //         'req_qty' => $req_qty[$index],
        //         'iss_qty' => $issue_qty[$index],
        //         'rem_qty' => $req_qty[$index] - $issue_qty[$index],
        //         'created_at' => now(),
        //         'updated_at' => now(),
        //     ];
            
        //     $production_issue_id = ProductionMaterialDetail::create($records);
            

            

        //     $item = Inventory::where('id',$productId)->first();
        //     $name = [
        //         'name' => $item->name,
        //         'total_qty' => $item->total_qty,
        //         'avg_cost' => $item->avg_cost,
        //         'unit'=>$item->unit_id
        //     ];
        //     $unit_conversion = DB::table('units')->select('id', 'conversion')->where('id',$name['unit'])->first();
           
        //     $deduct_qty=$issue_qty[$index]/$unit_conversion->conversion;
       

        //     $item->total_qty -= $deduct_qty;
        //     $item->converted_qty -= $deduct_qty;
        //     $item->avg_cost -= $issue_cost[$index];
        //     $item->save();
           
        //     $track=[
        //         'inv_id'=>(int)$productId,
        //         'out'=>(float)$issue_qty[$index],
        //         'in'=>0,
        //         'total_cost'=>(float)$issue_cost[$index],
        //         'narrtion'=>'production issue',
        //         'entry_id'=>$lastInsertedId
        //     ];
        //      $inv_track=InventoryTrack::create($track);
           
        // }




        

        //credit entery for production issue

        $transaction = Transaction::create([
            'account_id'  => 20,  //Raw inv account
            'contact_id' => $vendor,
            'debit'        => 0,
            'credit'       =>$total,
            'narration'    =>"production opening",
            'transaction_type'=>"opening",
            'entry_id'=>$lastInsertedId,
            'tdate'=>$edate]);

            $leger=[
                'account_id'=>20,
                'transaction_id'=>$transaction->id,
                'credit'        => $total,
                'debit'       =>0,
                'tdate'=>$edate
            ];
            GeneralLedger::create($leger);



            //debit entery for production issue in work in progress  account
            $dtransaction = Transaction::create([
                'account_id'  => 21,
                'contact_id' => $vendor,
                'debit'        => $total,
                'credit'       =>0,
                'narration'    =>"production opening",
                'transaction_type'=>"opening",
                'entry_id'=>$lastInsertedId,
                'tdate'=>$edate]);

                $leger=[
                    'account_id'=>21,  // work in progress  account
                    'transaction_id'=>$dtransaction->id,
                    'credit'        => 0,
                    'debit'       =>$total,
                    'tdate'=>$edate
                ];
                GeneralLedger::create($leger);

                
               
                OtherLedger::create([
                    'other_id' => 2,  //WIP Production account in other account
                    'payment_vid' => "",
                    'received_vid' => "",
                    'debit' => 0,
                    'credit' => $total,
                    'narration' => "production  opening",
                    'status' => 1,
                ]);

            

        $production_track=[
            'production_id'=>$lastInsertedId,
            'finish_product'=>$product,
            'issued_qty'=>$qty,
            'final_cost'=>$total,
            'material_cost'=>$total,
            'received_qty'=>0,
            'edate'=>$edate,
            'labour_charges'=>0
        ];
        
        ProductionTrack::create($production_track);
        
      

        logAction('Production  opening Created ', $lastInsertedId);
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
    public function receive(){
        $validate = Validator::make($this->request->all(), [
            'vendor' => 'required|exists:contacts,id',
            'product' => 'required|integer|exists:inventories,id',
            'qty' => 'required',
            'charges' => 'required',
            'narration' => 'required',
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
            $vendor = $this->request->input('vendor');
            $product = $this->request->input('product');
            $qty = $this->request->input('qty');
            $charges = $this->request->input('charges');
            $cdate = $this->request->input('edate');
            $narration = $this->request->input('narration');

            $labourCharges=0;

            $labourCharges += $charges*$qty;

            $chck_if_product_issued=Production::where('finish_product',$product)->where('karigar',$vendor)->first();
           
        
                $per_peice=$chck_if_product_issued->amount/$chck_if_product_issued->qty;
                $lastInsertedId=$chck_if_product_issued->id;
                $receive_amount=$per_peice*$qty;
                $chck_if_product_issued->receive+= $qty;
                $chck_if_product_issued->labour_charges = $charges;
                $chck_if_product_issued->rec_amount += $receive_amount;

                $chck_if_product_issued->save();
               

                $final_cost=$receive_amount+$charges;
     
                

                $item = Inventory::where('id',$product)->first();

                $name = [
                    'name' => $item->name,
                    'total_qty' => $item->total_qty,
                    'avg_cost' => $item->avg_cost,
                    'unit'=>$item->unit_id
                ];

                $item->total_qty += $qty;
                $item->avg_cost += $final_cost;
                $item->save();
               
                $track=[
                    'inv_id'=>(int)$product,
                    'out'=>0,
                    'in'=>(float)$qty,
                    'total_cost'=>(float)$final_cost,
                    'narrtion'=>'production receive',
                    'entry_id'=>$lastInsertedId
                ];
                 $inv_track=InventoryTrack::create($track);
               
            
            



            $wransaction = Transaction::create([
            'account_id'  => 21, //work in progress
            'debit'        => 0,
            'credit'       =>$receive_amount,
            'narration'    =>"production receive",
            'transaction_type'=>"issue",
            'entry_id'=>$lastInsertedId,
            'tdate'=>$cdate]);
            
            $wleger=[
            'account_id'=>21,
            'transaction_id'=>$wransaction->id,
            'credit'        => $receive_amount,
            'debit'       =>0,
            'tdate'=>$cdate
            ];
            GeneralLedger::create($wleger);


            //credit entery for production receive

            $fransaction = Transaction::create([
                'account_id'  => 22, //finish Goods account
                'debit'        => 0,
                'credit'       =>$final_cost,
                'narration'    =>"production receive",
                'transaction_type'=>"issue",
                'entry_id'=>$lastInsertedId,
                'tdate'=>$cdate]);


                $fleger=[
                    'account_id'=>22,
                    'transaction_id'=>$fransaction->id,
                    'credit'        => $final_cost,
                    'debit'       =>0,
                    'tdate'=>$cdate
                ];
                GeneralLedger::create($fleger);
                //contact 


                $vodnorType=contact::find($vendor);
                $vaccount=$vodnorType->type; //vendor account

                // $ktransaction = Transaction::create([
                //     'account_id'  => $vaccount, //contact karigar
                //     'debit'        => 0,
                //     'credit'       =>$final_cost,
                //     'narration'    =>"production receive",
                //     'transaction_type'=>"issue",
                //     'entry_id'=>$lastInsertedId,
                //     'tdate'=>$cdate
                // ]);
    
                // $kleger=[
                //     'account_id'=>$vaccount,
                //     'transaction_id'=>$ktransaction->id,
                //     'credit'        => $final_cost,
                //     'debit'       =>0,
                //     'tdate'=>$cdate
                // ];
                // GeneralLedger::create($kleger);
                    //contact karigar ledger

                    ContactLedger::create([
                        'contact_id' => $vendor,
                        'payment_vid' => "",
                        'received_vid' => "",
                        'credit' => $labourCharges,
                        'debit' => 0,
                        'narration' => "Production Received",
                        'status' => 1,
                    ]);

                    $cktransaction = Transaction::create([

                        'account_id' => $vaccount,
                        'contact_id' => $vendor,
                        'debit' => 0,
                        'credit' => $labourCharges,
                        'narration' => "Production receive ",
                        'transaction_type' => "receive",
                        'entry_id' => $lastInsertedId,
                        'tdate' => $cdate,
                    ]);
            
                    $ck_tid = $cktransaction->id;

                    GeneralLedger::create([
                        'account_id' => $vaccount,
                        'transaction_id' => $ck_tid,
                        'debit' => 0,
                        'credit' => $labourCharges,
                        'tdate' => $cdate,
                    ]);


                    OtherLedger::create([
                        'other_id' => 2,  //WIP Production account in other account
                        'payment_vid' => "",
                        'received_vid' => "",
                        'debit' =>$receive_amount,
                        'credit' => 0,
                        'narration' => "Prodiction receive",
                        'status' => 1,
                    ]);



            $production_track=[
                'production_id'=>$lastInsertedId,
                'finish_product'=>$product,
                'issued_qty'=>0,
                'received_qty'=>$qty,
                'final_cost'=>$final_cost,
                'material_cost'=>$receive_amount,
                'edate'=>$cdate,
                'labour_charges'=>$labourCharges
            ];
            
            ProductionTrack::create($production_track);
            
          
            logAction('Production received ', $lastInsertedId);
            DB::commit();
            // Success response
            return response()->json([
                'message' => 'Production  received successfully!',
                'success' => true
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error creating Production  received: ' . $e->getMessage());
            return response()->json([
                'message' =>  $e->getMessage(),
                'success' => false
            ]);
        }
        

    }

    public function calculateQty(){
        $validate = Validator::make($this->request->all(), [
            'product' => 'required|integer|exists:inventories,id',
            'opening_qty' => 'required',
        ]);

        if ($validate->fails()) {
            // Format the error messages as a single string with line breaks
            $errorMessages = implode("\n", $validate->errors()->all());
        
            return response()->json([
                'success' => false,
                'message' => "\n" . $errorMessages
            ], 422); // Unprocessable Entity
        }
        $product = $this->request->input('product');
        $qty = $this->request->input('opening_qty');

        $products=FinishProductMaterials::where('fpid',$product)->get();
        $total_qty=0;
        $total_cost=0;
        $html="";
        $totalCost=0;
        foreach ($products as $index => $productId) {
            
            $product = Inventory::where('id', $productId->inv_id)->first();

            // $unit=Unit::find($itemData->unit_id);
            // $conversion=$unit->conversion;
            
            $name = [
                'name' => $product->name,
                'total_qty' => $product->converted_qty,
                
                'total_qty_'=>$product->total_qty,
                
                'avg_cost' => $product->avg_cost,
                'unit'=>$product->unit_id
            ];
            $unit_conversion = DB::table('units')->select('id', 'conversion')->where('id',$name['unit'])->first();
            $req=$productId->inv_qty*$qty;

            $available=$name['total_qty_']*$unit_conversion->conversion;
            
            
            if($req<=$available){
                $issue=$req;
            }else{
                $issue=$available;
            }
            if((int)$name['total_qty']==0){
                $per_cost=0;
            }
            else{
                $per_cost= (($name['avg_cost']/$name['total_qty']));
            }
          
            $perunitCost=$per_cost*$issue;
            
            
            // dd($perunitCost,$per_cost,$issue);
            // $per

            $html.="<tr>";
            $html.="<td>";
            $html.="<input type='hidden' name='products[]' value='".$productId->inv_id."'>";
            $html.=$name['name'];
            $html.="</td>";

            $html.="<td>";
            $html.="<input type='hidden' name='req[]' value='".$req."'>";
            $html.=$req;
            $html.="</td>";

            $html.="<td>";
            $html.=$available;
            $html.="</td>";

            $html.="<td><input class='runtimeCheckValue' style='width:100px' id='".$index."' title='".$per_cost."' type='text' name='issue[]' value='".$issue."'></td>";
            $html.="</td>";

           

            $html.="<td><input class='total'  style='width:100px' readonly type='text' name='issue_cost[]' value='".round($perunitCost,2)."'></td>";
            $html.="</td>";

            $html.="</tr>";
            $totalCost+=$perunitCost;
        }

        $html.='<tr>
        <th class="rounded-start-bottom">Total Cost Price</th>
        <th id="grand-total">'.round($totalCost,2).'</th>
        <th></th>
        <th>Per Piece Cost </th>
         <th id="per-piece">'.round($totalCost/$qty,2).'</th>
        </tr>';
        $html.='<tr><td></td><td></td><td></td><td></td><td><button class="btn btn-primary" id="final-submit">Submit</button></td></tr>';

        return response()->json([
            'success' => true,
            'html_' => $html,
           
        ]);
    }

     public function getFormData(){

        $products = Inventory::where('type','finish')->get();

        $products_=$products->map(function ($product) {
            return [
                'value' => $product->id, // assuming 'id' is a unique identifier
                'label' => $product->name// assuming 'name' holds the display name
            ];
        });


        $vendors =  Contact::whereIn('type', [29, 30, 31])->get();
        
        $vendors_=$vendors->map(function ($vendor) {
            return [
                'value' => $vendor->id, // assuming 'id' is a unique identifier
                'label' => $vendor->name // assuming 'name' holds the display name
            ];
        });
        $customers = Contact::whereIn('type', [24, 25, 26])->get();

        $customers_ = collect([
            ['value' => 0, 'label' => "Self Production"]
        ]);

        $mapped_customers = $customers->map(function ($customer) {
            return [
                'value' => $customer->id, // assuming 'id' is a unique identifier
                'label' => $customer->name // assuming 'name' holds the display name
            ];
        });

        // Merge the default option with the mapped customers
        $customers_ = $customers_->merge($mapped_customers);

                

        return response()->json([
            'success' => true,
            'products' => $products_,
            'vendors' => $vendors_,
            'customers' => $customers_,
        ]);
    }

    public function getProductByKariger($id){
        $results = Production::join('inventories', 'inventories.id', '=', 'production.finish_product')
            ->select('production.qty', 'production.receive','inventories.name','production.finish_product')
            ->where('production.karigar',$id)
            ->get();
        // if(!$results){
        //     $product_=$results->map(function ($result) {
        //         $rem=$result->qty-$result->receive;
        //         $product=$result->name. " ( " . $rem." )";
        //         return [
        //             'value' => $result->finish_product, // assuming 'id' is a unique identifier
        //             'label' => $product// assuming 'name' holds the display name
        //         ];
        //     });

            
        // }else{
        //     $nots=Inventory::where('inventories.type','finish')->get();

        //     $product_=$nots->map(function ($not) {
        //         $product=$not->name;
        //         return [
        //             'value' => $result->id, // assuming 'id' is a unique identifier
        //             'label' => $product// assuming 'name' holds the display name
        //         ];
        //     });
        // }


        $product_=$results->map(function ($result) {
            $rem=$result->qty-$result->receive;
            $product=$result->name. " ( " . $rem." )";
            return [
                'value' => $result->finish_product, // assuming 'id' is a unique identifier
                'label' => $product// assuming 'name' holds the display name
            ];
        });
        
        return response()->json([
            'success' => true,
            'products' => $product_
        ]);
    }

    public function getLabourChargesByProduct($id){
        $results = Production::Where('finish_product',$id)->pluck('labour_charges')->first();
       
        return response()->json([
            'success' => true,
            'charges'=>$results,
        ]);
    }

}