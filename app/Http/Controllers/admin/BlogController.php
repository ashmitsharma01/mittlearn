<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use DB;

class BlogController extends Controller
{
    public $data = [];
    public function blog_create()
    {
        return view(view: 'blog.create');
    }
    public function blog_store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
        ]);
        
        
       $data = new Blog;
        $data->title = $request->title;
        $data->meta_title = $request->meta_title;
        $data->meta_tag = $request->meta_tag;
        $data->meta_description = $request->meta_description;
        $data->description = $request->description;
       $data->save();
       return redirect("/admin/blog/index");
    }
    
    public function blog_show(Request $request)
    {

        $data = DB::table('blog')->get();
        return view('blog.index', ['data' => $data]);
    }
    
    public function blog_edit($id)
    {
        $this->data['user'] = Blog::find($id);
        return view('blog.edit', $this->data);
    }
    
    public function blog_update($id, Request $request)
    {

        $request->validate([
            'title' => 'required|string',
        ]);

        $data = Blog::where('id',$id)->first();
        $data->title = $request->title;
        $data->meta_title = $request->meta_title;
        $data->meta_tag = $request->meta_tag;
        $data->meta_description = $request->meta_description;
        $data->description = $request->description;
       $data->save();
       return redirect("/admin/blog/index");
    }

    public function blog_delete($id){
        $data = Blog::where('id',$id)->first();
        $data->delete();
        return redirect('/admin/blog/index');
    }
}
