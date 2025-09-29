<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
      $data['tag_info']    = new Tag();
      $data['tag_list']    = Tag::orderBy('id', 'DESC')->paginate(10);
  
      return view('dashboard/tag/index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
      $data['tag_info']    = new Tag();

      return view('dashboard/tag/create', $data);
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
        'name'         => 'required|max:100'
      ]);
      
      $content                = new Tag;
      $content->name          = $request->name;
      
      $content->save();

      return redirect('admin/tag/')->with('status', 'Tag has been added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Tag  $tag
     * @return \Illuminate\Http\Response
     */
    public function show(Tag $tag)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Tag  $tag
     * @return \Illuminate\Http\Response
     */
    public function edit(Tag $tag)
    {
        $data['tag_info'] = Tag::find($tag['id']);

        return view('dashboard.tag.update', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tag  $tag
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Tag $tag)
    {
        // dd($request);

        $tag                = Tag::find($tag['id']);
        $tag->name          = $request->name;

        $tag->save();

        return redirect('admin/tag/')->with('status', 'Tag has been updated!');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Tag  $tag
     * @return \Illuminate\Http\Response
     */
    public function destroy(Tag $tag)
    {

      $tagDelete     = Tag::find($tag['id']);
  
      // hapus data
      $tagDelete->delete();
      return redirect('admin/tag')->with('status', 'Tag has been deleted!');
    }
}
