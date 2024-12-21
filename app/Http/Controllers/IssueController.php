<?php

namespace App\Http\Controllers;
use App\Models\Contact;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class IssueController extends Controller
{
   protected $inventoryservice;
   public function __construct(InventoryService $inventoryservice)
   {
       $this->inventoryservice = $inventoryservice;
      
   }

   public function material(){
      $products= $this->inventoryservice->getAllInventory();
      $vendors = Contact::where('type','=',2)->get();
    return view('karahi.issue-material',compact('vendors','products'));
   }

   public function issueStore(){
      $products= $this->inventoryservice->getAllInventory();
      $vendors = Contact::where('type','=',2)->get();
    return view('karahi.issue-material',compact('vendors','products'));
   }
}
