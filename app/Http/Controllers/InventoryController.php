<?php

namespace App\Http\Controllers;
use App\Services\InventoryService;
use App\Services\SetupService;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    //
    protected $inventoryservice;
    public function __construct(InventoryService $inventoryservice)
    {
        $this->inventoryservice = $inventoryservice;
       
    }
    //inventory index 
    public function index()
    {
        return view('inventory.index');
    }
    public function listing(){
        return $this->inventoryservice->listing();
    }
    
    //inventory create form
    public function create(Request $req)
    {
        $setupservice = new SetupService($req);
        $units = $setupservice->getunits();
        return view('inventory.create', compact('units')); // Corrected syntax
    }
    //inventory store
    public function store(){
        return $this->inventoryservice->store();
    }
    public function getInventoryProductsType(){
        return $this->inventoryservice->getInventoryProductsType();
    }
    public function getInventoryProductsByType(){
        return $this->inventoryservice->getInventoryProductsByType();
    }
    public function getInventoryProductsByTypeForSale(){
        return $this->inventoryservice->getInventoryProductsByTypeForSale();
    }
    public function getInventoryItemQty(){
        return $this->inventoryservice->getInventoryItemQty();
    }
    public function getMachines(){
        return $this->inventoryservice->getMachines();
    }
    
}
