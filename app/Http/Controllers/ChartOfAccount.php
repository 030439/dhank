<?php

namespace App\Http\Controllers;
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
    public function coaList(){
        $result = $this->chartsofaccountservice->getAll();
        return ($result);
    }
}
