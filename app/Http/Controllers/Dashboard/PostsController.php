<?php

namespace App\Http\Controllers\Dashboard;

use Auth;
use File;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Tag;
use App\Models\Category;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      $data['posts']        = Post::orderBy('id', 'DESC')->paginate(10);

      return view('dashboard.posts.index', $data);
    }

    public function search(Request $request)
    {
      $data['keyword']  = $request->keyword;

      $query = Post::select('*')
              ->where(function ($query) use ($data) {
                $query->where('title_id', 'like', '%' . $data['keyword'] . '%');
                $query->orWhere('title_en', 'like', '%' . $data['keyword'] . '%');
              });

      $data['posts']        = $query->paginate(10)->withQueryString();

      return view('dashboard.posts.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['posts_info']       = new Post();
        $data['tag']              = Tag::all();
        $data['category']         = Category::all();
        $data['selectedTag']      = json_encode([]);
        $data['selectedCategory'] = 1;

        return view('dashboard.posts.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
      // $request->validate([
      //   'title_id' => 'required',
      //   'content_id' => 'required',
      //   'images'=>'nullable|mimes:jpg,jpeg,png|max:1024'
      // ]);

      // $tags = [];
      // if (!empty($request->tag)) {
      //   foreach ($request->tag as $tag) {
      //     array_push($tags, $tag);
      //   }
        
      // }
      // dd($tags);
      
      // menyimpan data file yang diupload ke variabel $file
      $file = $request->file('images');
      
      $nama_file = '';
      if($file !== null) {
        $nama_file = time()."_posts_".$file->getClientOriginalName();
        // isi dengan nama folder tempat kemana file diupload
        $tujuan_upload = 'content_file_upload/posts';
        $file->move($tujuan_upload,$nama_file);
      }
      
      $content                = new Post;
      $content->title_id      = $request->title_id;
      $content->title_en      = $request->title_en;
      // $content->slug          = strtolower(str_replace(" ","-",$request->title_id));
      $content->slug          = $request->slug;
      $content->id_category   = $request->id_category;
      $content->tag           = json_encode($request->tag);
      $content->keyword       = $request->keyword;
      $content->short_desc_id = $request->short_desc_id;
      $content->short_desc_en = $request->short_desc_en;
      $content->desc_id       = $request->desc_id;
      $content->desc_en       = $request->desc_en;
      $content->content_id    = $request->content_id;
      $content->content_en    = $request->content_en;
      $content->images        = $nama_file;
      $content->alt_images    = $request->alt_images;
      $content->status        = $request->status;
      $content->publish_date  = $request->publish_date;
      
      $content->save();

      return redirect('admin/posts/')->with('status', 'Posts has been added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Post  $Post
     * @return \Illuminate\Http\Response
     */
    public function show(Post $Post)
    {
        //

        return ('im show');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Post  $Post
     * @return \Illuminate\Http\Response
     */
    public function edit(Post $post)
    {

      $data['tag']              = Tag::all();
      $data['category']         = Category::all();
      $data['posts_info']       = Post::find($post['id']);
      $data['selectedTag']      = $data['posts_info']['tag'];
      $data['selectedCategory'] = $data['posts_info']['id_category'];

      // dd($data['selectedTag']);

      return view('dashboard.posts.update', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Post  $Post
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Post $post)
    {
      $request->validate([
        'title_id' => 'required',
        'content_id' => 'required',
        'images'=>'nullable|mimes:jpg,jpeg,png|max:1024'
      ]);

      // menyimpan data file yang diupload ke variabel $file
      $file       = $request->file('images');
      $nama_file  = '';
      $oldImages  = $post['images'];

      if($file !== null) {
        File::delete('content_file_upload/posts/'.$oldImages);
        
        $nama_file = time()."_posts_".$file->getClientOriginalName();
        
        // isi dengan nama folder tempat kemana file diupload
        $tujuan_upload = 'content_file_upload/posts';
        // dd($nama_file);
        $file->move($tujuan_upload,$nama_file);
      } else {
        $nama_file = $oldImages;
      }
      
      $post                 = Post::find($post['id']);
      $post->title_id       = $request->title_id;
      $post->title_en       = $request->title_en;
      // $post->slug           = strtolower(str_replace(" ","-",$request->title_id));
      $post->slug           = $request->slug ? $request->slug : strtolower(str_replace(" ","-",$request->title_id));
      $post->id_category    = $request->id_category;
      $post->tag            = json_encode($request->tag);
      $post->keyword        = $request->keyword;
      $post->short_desc_id  = $request->short_desc_id;
      $post->short_desc_en  = $request->short_desc_en;
      $post->desc_id        = $request->desc_id;
      $post->desc_en        = $request->desc_en;
      $post->content_id     = $request->content_id;
      $post->content_en     = $request->content_en;
      $post->images         = $nama_file;
      $post->alt_images     = $request->alt_images;
      $post->status         = $request->status;
      $post->publish_date   = $request->publish_date;
      
      $post->save();

      return redirect('admin/posts/')->with('status', 'Posts has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Post  $Post
     * @return \Illuminate\Http\Response
     */
    public function destroy(Post $post)
    {
      // hapus file
      $gambar     = Post::find($post['id']);
      
      if($gambar['images'] !== null) {
        File::delete('content_file_upload/posts/'.$gambar['images']);
      }
  
      // hapus data
      $gambar->delete();

      return redirect('admin/posts/')->with('status', 'Posts has been deleted!');
    }
}
