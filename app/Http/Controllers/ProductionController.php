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
        $inventory = $this->productionService->getFinishProdcuts();
        $vendors = $this->productionService->getKarigar();
        $customers = $this->productionService->getCustomers();
        return view('production.add', compact('inventory','vendors','customers'));
    }
    public function listing(){
        return $this->productionService->listing();
    }
}
