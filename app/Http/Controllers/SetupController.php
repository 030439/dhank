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
        $expenses=$this->setupservice->expenses();
        return view('setup.expense',compact('expenses'));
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
    public function getDesigns(){
        $designs=$this->setupservice->machinesAndDesigns();
        return view('setup.designs',compact('designs'));
    }

    public function getmachines(){
        $designs=$this->setupservice->machinesAndDesigns();
        return view('setup.machines',compact('designs'));
    }

    //design store with image
    public function designStore(){
        return $this->setupservice->designStore();
    }
    //machine store
    public function machineStore(){
        return $this->setupservice->machineStore();
    }

    public function getUnitByItem($id){
        return $this->setupservice->getUnitByItem($id);
    }

}