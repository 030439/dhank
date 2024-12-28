<?php

namespace App\Http\Controllers;
use App\Services\Purchaseservice;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    protected $purchaseservice;
    public function __construct(Purchaseservice $purchaseservice)
    {
        $this->purchaseservice = $purchaseservice;
       
    }
    //inventory index 
    public function index()
    {
        return view('purchase.index');
    }
    public function listing(){
        return $this->purchaseservice->listing();
    }
    public function create()
    {
        $suppliers=$this->purchaseservice->getSuppliers();
        return view('sale.create',compact("suppliers")); // Corrected syntax
    }
}