<?php

namespace App\Http\Controllers;
use App\Services\AccountService;
use Illuminate\Http\Request;

class ChartOfAccount extends Controller
{
    protected $accountservice;
    
    public function __construct(AccountService $accountservice)
    {
        $this->accountservice = $accountservice;
    }
    public function index(){
        return view('chartofaccounts.index');
    }
    public function fetchAccounts(){
        $result = $this->accountservice->fetchAccounts();
        return ($result);
    }
}
