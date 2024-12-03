<?php

namespace App\Http\Controllers;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    //
    protected $inventoryservice;
    public function __construct(InventoryService $inventoryservice)
    {
        $this->inventoryservice = $inventoryservice;
       
    }

    public function index()
    {
        return view('inventory.index');
    }
}
