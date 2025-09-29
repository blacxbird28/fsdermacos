<?php

namespace App\Http\Controllers\Frontend;

use Auth;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Post;

class ArticleController extends Controller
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

    $data['posts_recent_big'] = Post::skip(0)->take(1)->orderBy('id', 'DESC')->get();
    $data['posts_recent']     = Post::where('status',1)->skip(1)->take(4)->orderBy('id', 'DESC')->get();
    $data['posts_latest']     = Post::where('status',1)->skip(4)->take(6)->orderBy('id', 'DESC')->paginate(6);

    return view('frontend/article/index', $data);
  }
  
    
  public function detail($slug)
  {        

      $data['locale']                 = App::currentLocale();
  
      // dd($data['banner']);
      $data['content_detail']         = Post::where('slug', 'like', '%' . $slug . '%')->first();
      $data['other_news']             = Post::where('slug', '!=', $slug)->where('status',1)->skip(0)->take(3)->orderBy('publish_date', 'DESC')->get();

      // $data['shareButtons'] = \Share::page(
      //     env('APP_URL').'/read/'.$data['content_detail']['slug'],            
      //     $data['content_detail']['title_'.$data['locale']], 
      //     [
      //         'title' => $data['content_detail']['title_'.$data['locale']],
      //         'rel' => 'nofollow noopener noreferrer',
      //     ]
      // )

      // ->facebook()
      // ->twitter()
      // ->linkedin()
      // ->telegram()
      // ->whatsapp();

      return view('frontend/article/detail', $data);
  }
  

  public function search(Request $request)
  {
    $data['keyword']  = $request->keyword;

    $query = Post::select('*')
            ->where(function ($query) use ($data) {
              $query->where('title_id', 'like', '%' . $data['keyword'] . '%');
              $query->orWhere('title_en', 'like', '%' . $data['keyword'] . '%');
            })->orderBy('publish_date', 'DESC');

    $data['search_post']        = $query->paginate(9)->withQueryString();

    return view('frontend.article.search', $data);
  }
}
