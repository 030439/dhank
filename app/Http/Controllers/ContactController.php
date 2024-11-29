<?php

namespace App\Http\Controllers;
use App\Models\ChartsOfAccount;
use App\Services\ChartsOfAccountService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    protected $chartsofaccountservice;
    
    public function __construct(ChartsOfAccountService $chartsofaccountservice)
    {
        $this->chartsofaccountservice = $chartsofaccountservice;
    }
    public function index(){
        return view('contacts.index');
    }
    public function listing(){
        $result = $this->chartsofaccountservice->getAll();
        return ($result);
    }
    public function create(){
        return view('contacts.create');
    }
    public function parentAccount(){
        $result = $this->chartsofaccountservice->parentAccount();
        return ($result);
    }
    public function store(){
        $result = $this->chartsofaccountservice->store();
        return ($result);
    }
}
