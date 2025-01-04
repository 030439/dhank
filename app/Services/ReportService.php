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
class ReportService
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

}