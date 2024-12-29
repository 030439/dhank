<?php

namespace App\Http\Controllers;
use App\Services\SaleService;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    protected $saleservice;
    public function __construct(SaleService $saleservice)
    {
        $this->saleservice = $saleservice;
       
    }
    //inventory index 
    public function index()
    {
        return view('purchase.index');
    }
    public function listing(){
        return $this->saleservice->listing();
    }
    public function create()
    {
        $suppliers=$this->saleservice->getContacts();
        return view('sale.create',compact("suppliers")); // Corrected syntax
    }

    public function store(){
        return $this->saleservice->store();
    }
}