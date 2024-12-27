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

    
    public function storeProduction(){
        $validate = Validator::make($this->request->all(), [
            'vendor' => 'required|exists:contacts,id',
            'product' => 'required|integer|exists:inventories,id',
            'customer' => 'required',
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
            $data = [
                'karigar'=>$vendor,
                'finish_product'=>$product,
                'qty'=>$qty,
                'ref'=>$customer,
                'receive'=>0,
                'edate'=>$edate,
            ];
            $production=Production::create($data);
            
            $lastInsertedId = $production->id;

            foreach ($products as $index => $productId) {
                $records=[];
                $records['production_id']=$lastInsertedId;
                $records['inv_id']=$productId;
                $records['req_qty']=$req_qty[$index];
                $records['iss_qty']=$issue_qty[$index];
                $records['rem_qty']=$req_qty[$index]-$issue_qty[$index];

                ProductionMaterialDetail::create($records);

                

                $item = Inventory::where('id',$productId)->first();
                $name = [
                    'name' => $item->name,
                    'total_qty' => $item->total_qty,
                    'avg_cost' => $item->avg_cost,
                    'unit'=>$item->unit_id
                ];
                $unit_conversion = DB::table('units')->select('id', 'conversion')->where('id',$name['unit'])->first();
                $deduct_qty=$issue_qty[$index]/$unit_conversion;
                $item->total_qty -= $deduct_qty;
                $item->save();
            }

            $track=[
                'production_id'=>$lastInsertedId,
                'finish_product '=>$product,
                'issued_qty'=>$qty,
                'received_qty'=>0,
                'edate'=>$edate
            ];
            ProductionTrack::create($track);
            

            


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
            
            logAction('Production Created ', $lastInsertedId);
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
            $name = [
                'name' => $product->name,
                'total_qty' => $product->total_qty,
                'avg_cost' => $product->avg_cost,
                'unit'=>$product->unit_id
            ];
            $unit_conversion = DB::table('units')->select('id', 'conversion')->where('id',$name['unit'])->first();
            $req=$productId->inv_qty*$qty;

            $available=$name['total_qty']*$unit_conversion->conversion;
            if($req<=$available){
                $issue=$req;
            }else{
                $issue=$available;
            }

            $per_cost= (($name['avg_cost']/$name['total_qty'])/$unit_conversion->conversion)*$issue;
          
            $perunitCost=$per_cost/$req;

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

            $html.="<td><input class='runtimeCheckValue' style='width:100px' id='".$index."' title='".$perunitCost."' type='text' name='issue[]' value='".$issue."'></td>";
            $html.="</td>";

           

            $html.="<td><input class='total'  style='width:100px' readonly type='text' name='issue_cost[]' value='".number_format($per_cost,2)."'></td>";
            $html.="</td>";

            $html.="</tr>";
            
        //    print_r($name);

            // $product = Inventory::find($productId);
            // $total_qty+=$quantities[$index];
            // $total_cost+=$quantities[$index]*$product->avg_cost;
            $totalCost+=$per_cost;
        }

        $html.='<tr>
        <th class="rounded-start-bottom">Total Cost Price</th>
        <th id="grand-total">'.number_format($totalCost,2).'</th>
        <th></th>
        <th>Per Piece Cost </th>
         <th id="per-piece">'.number_format($totalCost/$qty,2).'</th>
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


        $vendors =  Contact::where('type',3)->get();
        
        $vendors_=$vendors->map(function ($vendor) {
            return [
                'value' => $vendor->id, // assuming 'id' is a unique identifier
                'label' => $vendor->name // assuming 'name' holds the display name
            ];
        });
        $customers =  Contact::where('type',3)->get();
        
        $customers_=$customers->map(function ($customer) {
            return [
                'value' => $customer->id, // assuming 'id' is a unique identifier
                'label' => $customer->name // assuming 'name' holds the display name
            ];
        });

        return response()->json([
            'success' => true,
            'products' => $products_,
            'vendors' => $vendors_,
            'customers' => $customers_,
        ]);
    }



}