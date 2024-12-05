<?php

namespace App\Http\Controllers;
use App\Services\Designservice;
use Illuminate\Http\Request;

class DesignController extends Controller
{
    protected $designservice;

    public function __construct(Designservice $designservice)
    {
        $this->designservice = $designservice;
       
    }
    public function index()
    {
        return view('designs.index');
    }
    public function listing(){
        return $this->designservice->listing();
    }
    public function create()
    {
        $inventory = $this->designservice->fetchAllInventory();
        return view('designs.create', compact('inventory')); // Corrected syntax
    }
    public function getInventoryProducts(){
        return $this->designservice->fetchAllInventories();
    }
    public function store(){
        return $this->designservice->store();
    }
}
