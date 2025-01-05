<?php

namespace App\Http\Controllers;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $purchaseservice;
    public function __construct(ReportService $purchaseservice)
    {
        $this->purchaseservice = $purchaseservice;
       
    }
    //inventory index 
    public function index()
    {
        return view('reports.index');
    }
    public function chartOfAccounts(){
        return $this->purchaseservice->chartOfAccounts();
    }
    public function accountDetail($id)
    {
        $account=$this->purchaseservice->getAccountNameById($id);
        return view('reports.account-detail',compact("account"));
    }
    public function accountListingDetail($id){
        return $this->purchaseservice->accountListingDetail($id);
    }

    // public function create()
    // {
    //     $suppliers=$this->purchaseservice->getSuppliers();
    //     return view('purchase.create',compact("suppliers")); // Corrected syntax
    // }
    // public function store(){
    //     return $this->purchaseservice->store();
    // }
    // public function detail($id){
    //     return view('purchase.detail',['id'=>$id]);
    // }
    // public function detailListing(){
    //     return $this->purchaseservice->detailListing();
    // }
}
