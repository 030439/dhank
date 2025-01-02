<?php

namespace App\Http\Controllers;
use App\Models\ChartsOfAccount;
use App\Services\ChartsOfAccountService;
use App\Services\ContactService;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    protected $chartsofaccountservice;
    protected $contactservice;
    
    public function __construct(ChartsOfAccountService $chartsofaccountservice,ContactService $contactservice)
    {
        $this->chartsofaccountservice = $chartsofaccountservice;
        $this->contactservice = $contactservice;
    }
    public function index(){
        return view('contacts.index');
    }
    public function listing(){
        $result = $this->contactservice->getAll();
        return ($result);
    }
    public function emblisting(){
        $result = $this->contactservice->emblisting();
        return ($result);
    }
    public function create(){
        $types = $this->chartsofaccountservice->ContactTypes();
        return view('contacts.create', compact('types'));
    }
    public function parentAccount(){
        $result = $this->chartsofaccountservice->parentAccount();
        return ($result);
    }
    public function store(){
        $result = $this->contactservice->store();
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
