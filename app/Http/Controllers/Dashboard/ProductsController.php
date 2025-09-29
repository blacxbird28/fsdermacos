<?php

namespace App\Http\Controllers\Dashboard;

use Auth;
use File;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Products;

class ProductsController extends Controller
{
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
    // $this->middleware('auth');
    $this->category = array('Skincare', 'Cleaner', 'Whitening', 'Bodycare', 'Anti Aging', 'Sunscreen', 'Acne', 'Body', 'Peeling', 'Hair', 'Moisturizer');
  }

  /**
   * Show the application dashboard.
   *
   * @return \Illuminate\Contracts\Support\Renderable
   */
  public function index()
  {

    $data['products_info']    = new Products();
    $data['category']         = $this->category;
    $data['selectedCategory'] = 'Skincare';
    $data['products_list']    = Products::orderBy('id', 'DESC')->paginate(10);

    return view('dashboard/products/index', $data);
  }

  
  public function search(Request $request)
  {
    $data['keyword']  = $request->keyword;
    $data['cat_q']    = $request->category;

    $query = Products::select('*')
            ->where(function ($query) use ($data) {
              $query->where('title', 'like', '%' . $data['keyword'] . '%');
            });

    if ($data['cat_q']) {
      $query->where('category', 'like', '%' . $data['cat_q'] . '%');
    }

    $data['category']         = $this->category;
    $data['products_list']    = $query->orderBy('id', 'DESC')->paginate(10)->withQueryString();

    return view('dashboard/products/index', $data);
  }
  
  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {

    $data['products_info']    = new Products();
    $data['category']         = $this->category;

    return view('dashboard/products/create', $data);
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
      'title'           => 'required|max:100',
      'description_id'  => 'required',
      'photo'           => 'nullable|mimes:jpg,jpeg,png|max:1024'
    ]);

    // menyimpan data file yang diupload ke variabel $file
    $file       = $request->file('photo');
    $nama_file  = '';

    if($file !== null) {
      $nama_file = time()."_products_".$file->getClientOriginalName();
      // isi dengan nama folder tempat kemana file diupload
      $tujuan_upload = 'content_file_upload/products/';
      $file->move($tujuan_upload,$nama_file);
    }
    
    $content                  = new Products;
    $content->category        = $request->category;
    $content->title           = $request->title;
    $content->description_id  = $request->description_id;
    $content->description_en  = $request->description_en;
    $content->status          = $request->status;
    $content->is_highlight    = $request->is_highlight;
    $content->photo           = $nama_file;
    
    $content->save();

    return redirect('admin/products/')->with('status', 'Products has been added');
  }

  /**
   * show
   *
   * @param  mixed $post
   * @return void
   */
  public function show(Products $product)
  {
      //return response
      return response()->json([
          'success' => true,
          'message' => 'Detail Data Products',
          'data'    => $product  
      ]); 
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  \App\Models\Products  $product
   * @return \Illuminate\Http\Response
   */
  public function edit(Products $product)
  { 
    $data['products_info']      = Products::find($product['id']);

    $data['category']           = $this->category;
    $data['selectedCategory']   = $data['products_info']['category'];
    $data['selectedHightlight'] = $data['products_info']['is_hightlight'];
    $data['selectedStatus']     = $data['products_info']['status'];

    // dd($data['selectedCategory']);

    return view('dashboard/products/update', $data);
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \App\Models\Products  $product
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, Products $product)
  {

    $request->validate([
      'title'           => 'required|max:100',
      'description_id'  => 'required',
      'photo'           => 'nullable|mimes:jpg,jpeg,png|max:1024'
    ]);

    // menyimpan data file yang diupload ke variabel $file
    $file       = $request->file('photo');
    $nama_file  = '';
    $oldImages  = $product['photo'];
    
    if($file !== null) {
      File::delete('content_file_upload/products/'.$oldImages);
      
      $nama_file      = time()."_products_".$file->getClientOriginalName();
      
      // isi dengan nama folder tempat kemana file diupload
      $tujuan_upload  = 'content_file_upload/products/';
      // dd($nama_file);
      $file->move($tujuan_upload,$nama_file);
    } else {
      $nama_file = $oldImages;
    }
    
    $content                  = Products::find($product['id']);
    $content->category        = $request->category;
    $content->title           = $request->title;
    $content->description_id  = $request->description_id;
    $content->description_en  = $request->description_en;
    $content->status          = $request->status;
    $content->is_highlight    = $request->is_highlight;
    $content->photo           = $nama_file;
    
    $content->save();

    return redirect('admin/products/')->with('status', 'Products has been updated');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  \App\Models\Products $product
   * @return \Illuminate\Http\Response
   */
  public function destroy(Products $product)
  {
    // hapus file
    $gambar     = Products::find($product['id']);
    
    if($gambar['photo'] !== null) {
      File::delete('content_file_upload/products/'.$gambar['photo']);
    }

    // hapus data
    $gambar->delete();

    return redirect('admin/products/')->with('status', 'Products has been deleted');
  }
}
