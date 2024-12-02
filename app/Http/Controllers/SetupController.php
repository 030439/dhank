<?php

namespace App\Http\Controllers;
use App\Services\SetupService;
use Illuminate\Http\Request;

class SetupController extends Controller
{
    protected $setupservice;
    
    public function __construct(SetupService $setupservice)
    {
        $this->setupservice = $setupservice;
    }
    public function units(){
        $units_expCat=$this->setupservice->unitsAndExpCat();
        return view('setup.units',compact('units_expCat'));
    }
    //expense cateogy insertion
    public function expCatStore(){
        return $this->setupservice->expCatStore();
    }
    //unit with converion insertion
    public function unitStore(){
        return $this->setupservice->unitStore();
    }

}