<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PurchaseController extends Controller
{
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
}
