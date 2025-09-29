<?php

namespace App\Http\Controllers\Dashboard;

use Auth;
use File;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Faq;

class FaqController extends Controller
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

    $data['faq_info']    = new Faq();
    $data['faq_list']    = Faq::orderBy('id', 'DESC')->paginate(10);

    return view('dashboard/faq/index', $data);
  }
  
  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {

    $data['faq_info']    = new Faq();

    return view('dashboard/faq/create', $data);
  }
  
  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    $request->validate([
      'question_id'         => 'required|max:100',
      'answer_id'           => 'required',
    ]);
    
    $content                = new Faq;
    $content->question_id   = $request->question_id;
    $content->question_en   = $request->question_en;
    $content->answer_id     = $request->answer_id;
    $content->answer_en     = $request->answer_en;
    $content->status        = $request->status;
    
    $content->save();

    return redirect('admin/faq/')->with('status', 'FAQ has been added');
  }


  /**
   * Show the form for editing the specified resource.
   *
   * @param  \App\Models\Faq  $faq
   * @return \Illuminate\Http\Response
   */
  public function edit(Faq $faq)
  { 
    $data['faq_info']        = Faq::find($faq['id']);

    return view('dashboard/faq/update', $data);
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \App\Models\Faq  $faq
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, Faq $faq)
  {

    $request->validate([
      'question_id'         => 'required|max:100',
      'answer_id'           => 'required',
    ]);
    
    $content                = Faq::find($faq['id']);
    $content->question_id   = $request->question_id;
    $content->question_en   = $request->question_en;
    $content->answer_id     = $request->answer_id;
    $content->answer_en     = $request->answer_en;
    $content->status        = $request->status;
    
    $content->save();

    return redirect('admin/faq/')->with('status', 'FAQ has been updated');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  \App\Models\Faq  $faq
   * @return \Illuminate\Http\Response
   */
  public function destroy(Faq $faq)
  {
      $faqDelete     = Faq::find($faq['id']);
  
      // hapus data
      $faqDelete->delete();
      return redirect('admin/faq')->with('status', 'FAQ has been deleted');
  }
}
