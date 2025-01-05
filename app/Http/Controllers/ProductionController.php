<?php

namespace App\Http\Controllers;
use App\Services\ProductionService;
use App\Models\Contact;
use App\Models\Inventory;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    protected $productionService;

    public function __construct(ProductionService $productionService)
    {
        $this->productionService = $productionService;
       
    }
    public function index()
    {
        return view('production.index');
    }
    public function create()
    {
        return view('production.add');
    }
    public function opening()
    {
        $products= Inventory::where('type','finish')->get();
        
        $vendors =  Contact::whereIn('type', [29, 30, 31])->get();
        return view('production.opening',compact('vendors','products'));
    }

    public function productionStore(){
        return $this->productionService->openingStore();
    }
    public function ledger($id)
    {
        return view('production.product-ledger',compact('id'));
    }
    public function listing(){
        return $this->productionService->listing();
    }
    
    public function productLedger($id){
        return $this->productionService->productLedger($id);
    }

    public function getFormData(){
        return $this->productionService->getFormData();
    }
    //calculate product qty 
    public function calculateQty(){
        return $this->productionService->calculateQty();
    }

    public function store(){
        return $this->productionService->storeProduction();
    }

    public function getProductByKariger($id){
        return $this->productionService->getProductByKariger($id);
    }

    public function getLabourChargesByProduct($id){
        return $this->productionService->getLabourChargesByProduct($id);
    }

    public function receive(){
        return $this->productionService->receive();
    }
}
