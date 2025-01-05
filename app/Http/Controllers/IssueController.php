<?php

namespace App\Http\Controllers;
use App\Models\Contact;
use App\Models\Design;
use App\Models\Machine;
use App\Services\IssueService;
use App\Services\InventoryService;
use Illuminate\Http\Request;

class IssueController extends Controller
{
   protected $IssueService;
   protected $InventoryService;
   public function __construct(IssueService $IssueService,InventoryService $InventoryService)
   {
       $this->IssueService = $IssueService;
       $this->InventoryService = $InventoryService;
      
   }

   public function material(){
      $products= $this->InventoryService->getAllInventory();
      $vendors = Contact::where('type','=','28')->get();
    return view('karahi.issue-material',compact('vendors','products'));
   }



   
   public function opening()
   {
      $products= $this->InventoryService->getAllInventory();
      $vendors = Contact::where('type','=','28')->get();
       return view('karahi.opening',compact('vendors','products'));
   }


   public function issueOpening(){
      return $this->IssueService->issueOpening();
  }


   public function issueStore(){
      return $this->IssueService->issueStore();
   }
   //issued material listing
   public function issuekvListing(){
      return $this->IssueService->issuekvListing();
   }

   public function receivekvListingdesign(){
      return $this->IssueService->receivekvListingdesign();
   }
   
   public function materialDetail($pid,$vid){
      return view('karahi.issue-material-detail',compact('pid','vid'));
   }
   public function receiveDetail($pid,$vid){
      return view('karahi.receive-material-detail',compact('pid','vid'));
   }
   public function issuekvDetailListing($pro,$vid){
      return $this->IssueService->issuekvDetailListing($pro,$vid);
   }

   public function receivekvDetailListing ($pro,$vid){
      return $this->IssueService->receivekvDetailListing ($pro,$vid);
   }
   public function receive(){
      $suppliers = Contact::where('type','=',28)->get(); //get all embroidry contacts
      $designes = Design::all();
      $machines = Machine::all();
      return view('karahi.issue-material-receive',compact('suppliers','designes','machines'));
   }
   public function receiveStore(){
      return $this->IssueService->receiveStore();
   }
}
