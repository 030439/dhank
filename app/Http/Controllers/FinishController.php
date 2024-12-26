<?php

namespace App\Http\Controllers;
use App\Services\Productservice;
use Illuminate\Http\Request;

class FinishController extends Controller
{
    protected $productservice;

    public function __construct(Productservice $productservice)
    {
        $this->productservice = $productservice;
       
    }
    public function index()
    {
        return view('products.index');
    }
    public function listing(){
        return $this->productservice->listing();
    }
    public function create()
    {
        $inventory = $this->productservice->fetchAllInventory();
        return view('products.create', compact('inventory')); // Corrected syntax
    }
    public function formula()
    {
        $inventory = $this->productservice->fetchAllInventory();
        return view('products.formula', compact('inventory')); // Corrected syntax
    }
    public function getInventoryProducts(){
        return $this->productservice->fetchAllInventories();
    }
    public function formulaStore(){
        return $this->productservice->formulaStore();
    }
    
    
    
}
