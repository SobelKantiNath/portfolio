<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Redis;
use Intervention\Image\Facades\Image;

class BlogController extends Controller
{

    public function AllBlogs()
    {
        $blogs = Blog::with('category')->latest()->paginate(10); // Example with pagination
        return view('admin.blogs.blogs_all', compact('blogs'));
    }


    // public function AllBlogs()
    // {
    //     $blogs = Blog::latest()->get();
    //     return view('admin.blogs.blogs_all', compact('blogs'));
    // } //End Method

    public function AddBlogs()
    {
        $categories = BlogCategory::orderBy('blog_category','ASC')->get();
        // $blogs = Blog::latest()->get();
        return view('admin.blogs.blogs_add', compact('categories'));
    } // End method

    public function StoreBlogs(Request $request)
    {
        // $request->validate([    //For validation all data must be required
        //     'blog_category' => 'required',
        //     'blog_title' => 'required',
        //     'blog_tags' => 'required',
        //     'blog_description' => 'required',
        //     'blog_image' => 'required',
        // ], [
        //     'blog_category.required' => 'Please Select Blog Category',
        //     'blog_title.required' => 'Blog Title is Required',
        //     'blog_tags.required' => 'Blog Tags is Required',
        //     'blog_description.required' => 'Blog Description is Required',
        // ]);

            $image = $request->file('blog_image');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension(); //2222225.jpg

           Image::make($image)->resize(430, 327)->save(public_path('upload/blog_images/' . $name_gen));

            $save_url = 'upload/blog_images/'.$name_gen;

            Blog::insert([
                'blog_category_id' => $request->blog_category_id,
                'blog_title' => $request->blog_title,
                'blog_tags' => $request->blog_tags,
                'blog_description' => $request->blog_description,
                'blog_image' => $save_url,
                'created_at' => Carbon::now(),
            ]);

            $notification = array(
            'message' => 'Blogs Data Inserted Successfully.',
            'alert-type' => 'success'
        );

        return redirect()->route('all.blogs')->with($notification);

    } // End method


    public function EditBlogs($id)
    {
        $blogs = Blog::findOrFail($id);
        $categories = BlogCategory::orderBy('blog_category','ASC')->get();
        return view('admin.blogs.blogs_edit', compact('blogs', 'categories'));
    } // End method

    public function UpdateBlogs(Request $request){

        $blogs_id = $request->id;

        if($request->file('blog_image')){
            $image = $request->file('blog_image');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();

           Image::make($image)->resize(430, 327)->save(public_path('upload/blog_images/' . $name_gen));


            $save_url = 'upload/blog_images/'.$name_gen;

            Blog::findOrFail($blogs_id)->update([
                'blog_category_id' => $request->blog_category_id,
                'blog_title' => $request->blog_title,
                'blog_tags' => $request->blog_tags,
                'blog_description' => $request->blog_description,
                'blog_image' => $save_url,
            ]);

            $notification = array(
            'message' => 'Blogs Data Updated with Image Successfully.',
            'alert-type' => 'success'
        );

        return redirect()->route('all.blogs')->with($notification);
        } else{
            Blog::findOrFail($blogs_id)->update([
                'blog_category_id' => $request->blog_category_id,
                'blog_title' => $request->blog_title,
                'blog_tags' => $request->blog_tags,
                'blog_description' => $request->blog_description,

            ]);

            $notification = array(
            'message' => 'Blogs Data Updated without Image Successfully.',
            'alert-type' => 'success'
        );

        return redirect()->route('all.blogs')->with($notification);
        } //End Else
    } // End method

    public function DeleteBlogs($id)
    {
        $blogs_id = Blog::findOrFail($id);
        $img = $blogs_id->blog_image;
        unlink($img);

        Blog::findOrFail($id)->delete();

        $notification = array(
            'message' => 'Blogs Data Deleted Successfully.',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    } // End method

    public function BlogDetails($id)
    {
        $allblogs = Blog::latest()->limit(5)->get();
        $blogs = Blog::findOrFail($id);
        $categories = BlogCategory::orderBy('blog_category','ASC')->get();
        return view('frontend.blog_details', compact('blogs','allblogs','categories'));
    } // End method

    public function CategoryBlog($id){
        $blogpost = Blog::where('blog_category_id',$id)->orderBy('id','DESC')->get();
        $allblogs = Blog::latest()->limit(5)->get();
        $categories = BlogCategory::orderBy('blog_category','ASC')->get();
        $categoryname = BlogCategory::findOrFail($id);
        return view('frontend.cat_blog_details', compact('blogpost','allblogs','categories','categoryname'));

    } // End method

    public function HomeBlog(){
        $allblogs = Blog::latest()->get();
        $categories = BlogCategory::orderBy('blog_category','ASC')->get();
        return view('frontend.blog', compact('allblogs','categories'));
    } // End method
}
