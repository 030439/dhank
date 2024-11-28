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
        $parentAccounts = ChartsOfAccount::whereNull('parent_account_id')->get();
        return view('chartofaccounts.create', compact('parentAccounts','types'));
    }
    public function parentAccount(){
        $result = $this->chartsofaccountservice->parentAccount();
        return ($result);
    }
}
