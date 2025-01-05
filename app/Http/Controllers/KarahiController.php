<?php

namespace App\Http\Controllers;
use App\Models\Contact;
use App\Services\IssueService;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class KarahiController extends Controller
{

    protected $IssueService;
    protected $InventoryService;
    public function __construct(IssueService $IssueService,InventoryService $InventoryService)
    {
        $this->IssueService = $IssueService;
        $this->InventoryService = $InventoryService;
       
    }

    public function index()
    {
        return view('karahi.index');
    }
    public function designReceive()
    {
        return view('karahi.design-receive');
    }

}
