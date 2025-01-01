<?php

namespace App\Http\Controllers;
use App\Services\SetupService;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Http\Request;

class SetupController extends Controller
{
    protected $setupservice;
    
    public function __construct(SetupService $setupservice)
    {
        $this->setupservice = $setupservice;
    }
    public function units(){
        $units_expCat=$this->setupservice->getunits();
        return view('setup.units',compact('units_expCat'));
    }
    public function expense(){
        $units_expCat=$this->setupservice->getunits();
        return view('setup.expense',compact('units_expCat'));
    }
    public function getunits(){
        return $this->setupservice->getunits();
    }
    //expense cateogy insertion
    public function expCatStore(){
        return $this->setupservice->expCatStore();
    }
    //unit with converion insertion
    public function unitStore(){
        return $this->setupservice->unitStore();
    }
    //machines and designs setup
    public function machinesAndDesigns(){
        $designs=$this->setupservice->machinesAndDesigns();
        return view('setup.machinesAndDesigns',compact('designs'));
    }
    //design store with image
    public function designStore(){
        return $this->setupservice->designStore();
    }
    //machine store
    public function machineStore(){
        return $this->setupservice->machineStore();
    }

}