<?php

namespace App\Http\Controllers\Frontend;

use Auth;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Faq;

class ContactController extends Controller
{
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
      // $this->middleware('auth');
  }

  /**
   * Show the application dashboard.
   *
   * @return \Illuminate\Contracts\Support\Renderable
   */
  public function index()
  {

    $data['faq_list']    = Faq::orderBy('id', 'ASC')->get();

    // dd($data['faq_list']);

    return view('frontend/contact/index', $data);
  }
}
