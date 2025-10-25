<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    private $category;
    private $post;

    public function __construct (Category $category ,Post $post)
    {
        $this->category = $category;
        $this->post = $post;
    }

    public function index()
    {

        $all_categories = $this->category->all();
        $all_posts = $this->post->all();
         $uncategorised_count = 0; //this is holding all the post with no categories
         foreach($all_posts as $post)
         {
            if($post->categoryPost()->count() == 0)
            {
                $uncategorised_count++;
            }
         }
        return view('admin.categories.index')
                ->with('all_categories', $all_categories)
                ->with('uncategorised_count', $uncategorised_count);
                }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
        ]);

        $new_category = new Category();
        $new_category->name = $request->name;
        $new_category->save();

        return redirect()->back();
    }

    public function update(Request $request,$id)
    {
        $request->validate([
            'name' => 'required|string|max:50',
        ]);

        $category = $this->category->findOrFail($id);
        $category->name = $request->name;
        $category->save();

        return redirect()->back();
    }

    public function delete($id)
    {
        $category = $this->category->findOrFail($id);
        $category->delete();

        return redirect()->back();


    }


}
