<?php

namespace App\Http\Controllers;
use App\Services\ProductionService;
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
    public function listing(){
        return $this->productionService->listing();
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
