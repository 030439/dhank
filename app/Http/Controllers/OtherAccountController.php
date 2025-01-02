<?php

namespace App\Http\Controllers;
use App\Models\ChartsOfAccount;
use App\Services\ChartsOfAccountService;
use App\Services\OtheraccountService;
use Illuminate\Http\Request;

class OtherAccountController extends Controller
{
    protected $chartsofaccountservice;
    protected $otheraccountService;
    
    public function __construct(ChartsOfAccountService $chartsofaccountservice,OtheraccountService $otheraccountService)
    {
        $this->chartsofaccountservice = $chartsofaccountservice;
        $this->otheraccountService = $otheraccountService;
    }
    public function index(){
        return view('other.index');
    }
    public function listing(){
        $result = $this->otheraccountService->getAll();
        return ($result);
    }
    public function create(){
        $types = $this->chartsofaccountservice->getAccounTypes();
        return view('other.create', compact('types'));
    }
    public function parentAccount(){
        $result = $this->chartsofaccountservice->parentAccount();
        return ($result);
    }
    public function store(){
        $result = $this->otheraccountService->store();
        return ($result);
    }
    public function addtype(){
        $types = ['asset'=>'asset','liability'=>'liability','equity'=>'equity','revenue'=>'revenue','expense'=>'expense'];
        return view('contacts.add-type', compact('types'));
    }
    public function type(){
        return view('contacts.type');
    }
    public function parentAccountType(){
        $result = $this->chartsofaccountservice->parentAccountType();
        return ($result);
    }
    public function TypeStore(){
        $result = $this->chartsofaccountservice->TypeStore();
        return ($result);
    }
    public function getKarachiVendors(){
        $result = $this->chartsofaccountservice->getKarachiVendors();
        return ($result);
    }
}
