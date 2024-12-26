<?php

namespace App\Http\Controllers;
use App\Services\Productservice;
use Illuminate\Http\Request;

class ProductionController extends Controller
{
    protected $productservice;

    public function __construct(Productservice $productservice)
    {
        $this->productservice = $productservice;
       
    }
    public function index()
    {
        return view('production.index');
    }
    public function create()
    {
        return view('production.add');
    }
    public function listing(){
        return $this->productservice->listing();
    }
}
