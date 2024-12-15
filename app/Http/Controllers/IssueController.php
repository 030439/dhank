<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IssueController extends Controller
{
   public function material(){
    return view('karahi.issue-material');
   }
}
