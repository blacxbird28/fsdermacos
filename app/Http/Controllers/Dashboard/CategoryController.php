<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      $data['category_info']    = new Category();
      $data['category_list']    = Category::orderBy('id', 'DESC')->paginate(10);
  
      return view('dashboard/category/index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
      $data['category_info']    = new Category();

      return view('dashboard/category/create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
      $request->validate([
        'name'         => 'required|max:100',
        'slug'         => 'max:50',
        'description'  => 'max:100'
      ]);
      
      $content                = new Category;
      $content->name          = $request->name;
      $content->slug          = $request->slug;
      $content->description   = $request->description;
      
      $content->save();

      return redirect('admin/category/')->with('status', 'Category has been added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function edit(Category $category)
    {
        $data['category_info'] = Category::find($category['id']);

        return view('dashboard.category.update', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Category $category)
    {
        // dd($request);

        $category                = Category::find($category['id']);
        $category->name          = $request->name;
        $category->slug          = $request->slug;
        $category->description   = $request->description;

        $category->save();

        return redirect('admin/category/')->with('status', 'Category has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\Http\Response
     */
    public function destroy(Category $category)
    {

      $categoryDelete     = Category::find($category['id']);
  
      // hapus data
      $categoryDelete->delete();
      return redirect('admin/category')->with('status', 'Category has been deleted!');
    }
}
