<?php

namespace App\Http\Controllers;
use App\Models\Contact;
use Illuminate\Http\Request;

class IssueController extends Controller
{
   public function material(){
   $parentAccounts = Contact::where('type','=',2)->get();
    return view('karahi.issue-material',compact('vendors'));
   }
}
