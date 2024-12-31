<?php

namespace App\Http\Controllers;
use App\Models\ChartsOfAccount;
use App\Services\ChartsOfAccountService;
use Illuminate\Http\Request;

class ChartOfAccount extends Controller
{
    protected $chartsofaccountservice;
    
    public function __construct(ChartsOfAccountService $chartsofaccountservice)
    {
        $this->chartsofaccountservice = $chartsofaccountservice;
    }
    public function index(){
        return view('chartofaccounts.index');
    }
    public function listing(){
        $result = $this->chartsofaccountservice->getAll();
        return ($result);
    }
    public function create(){
        $types = ['asset'=>'asset','liability'=>'liability','equity'=>'equity','revenue'=>'revenue','expense'=>'expense'];
        return view('chartofaccounts.create', compact('types'));
    }
    public function parentAccount(){
        $result = $this->chartsofaccountservice->parentAccount();
        return ($result);
    }
    public function store(){
        $result = $this->chartsofaccountservice->store();
        return ($result);
    }
    public function getSubAccounts(){
        $result = $this->chartsofaccountservice->getSubAccounts();
        return ($result);
    }
}
