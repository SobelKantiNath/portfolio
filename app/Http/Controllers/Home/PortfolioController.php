<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Portfolio;
use Illuminate\Support\Carbon;
use Intervention\Image\Facades\Image;

class PortfolioController extends Controller
{
    public function AllPortfolio()
    {
        $portfolio = Portfolio::latest()->get();
        return view('admin.portfolio.portfolio_all', compact('portfolio'));
    } // End method

    public function AddPortfolio()
    {
        $portfolio = Portfolio::latest()->get();
        return view('admin.portfolio.portfolio_add', compact('portfolio'));
    } // End method


    public function StorePortfolio(Request $request)
    {
        $request->validate([    //For validation all data must be required
            'portfolio_name' => 'required',
            'portfolio_title' => 'required',
            'portfolio_description' => 'required',
            'portfolio_image' => 'required',
        ], [
            'portfolio_name.required' => 'Portfolio Name is Required',
            'portfolio_title.required' => 'Portfolio Title is Required',
        ]);

         $image = $request->file('portfolio_image');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension(); //2222225.jpg

           Image::make($image)->resize(1020, 519)->save(public_path('upload/portfolio_images/' . $name_gen));

            $save_url = 'upload/portfolio_images/'.$name_gen;

            Portfolio::insert([
                'portfolio_name' => $request->portfolio_name,
                'portfolio_title' => $request->portfolio_title,
                'portfolio_description' => $request->portfolio_description,
                'portfolio_image' => $save_url,
                'created_at' => Carbon::now(),
            ]);

            $notification = array(
            'message' => 'Portfolio Inserted Successfully.',
            'alert-type' => 'success'
        );

        return redirect()->route('all.portfolio')->with($notification);

    } // End method

    public function EditPortfolio($id)
    {
        $portfolio = Portfolio::findOrFail($id);
        return view('admin.portfolio.portfolio_edit', compact('portfolio'));
    } // End method

    public function UpdatePortfolio(Request $request)
    {
        $portfolio_id = $request->id;

        if($request->file('portfolio_image')){
            $image = $request->file('portfolio_image');
            $name_gen = hexdec(uniqid()).'.'.$image->getClientOriginalExtension();

           Image::make($image)->resize(1020, 519)->save(public_path('upload/portfolio_images/' . $name_gen));

            $save_url = 'upload/portfolio_images/'.$name_gen;

            Portfolio::findOrFail($portfolio_id)->update([
                'portfolio_name' => $request->portfolio_name,
                'portfolio_title' => $request->portfolio_title,
                'portfolio_description' => $request->portfolio_description,
                'portfolio_image' => $save_url,
            ]);

            $notification = array(
            'message' => 'Portfolio Updated with Image Successfully.',
            'alert-type' => 'success'
        );

        return redirect()->route('all.portfolio')->with($notification);
        } else{
            Portfolio::findOrFail($portfolio_id)->update([
                'portfolio_name' => $request->portfolio_name,
                'portfolio_title' => $request->portfolio_title,
                'portfolio_description' => $request->portfolio_description,

            ]);

            $notification = array(
            'message' => 'Portfolio Updated without Image Successfully.',
            'alert-type' => 'success'
        );

        return redirect()->route('all.portfolio')->with($notification);
        } //End Else

    } // End method

    public function DeletePortfolio($id)
    {
        $portfolio_id = Portfolio::findOrFail($id);
        $img = $portfolio_id->portfolio_image;
        unlink($img);

        Portfolio::findOrFail($id)->delete();

        $notification = array(
            'message' => 'Portfolio Data Deleted Successfully.',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);

    } // End method


    public function PortfolioDetails($id)
    {
        $portfolio = Portfolio::findOrFail($id);
        return view('frontend.portfolio_details', compact('portfolio'));
    } // End method

    public function HomePortfolio()
    {
        $portfolio = Portfolio::latest()->get();
        return view('frontend.portfolio', compact('portfolio'));
    } // End method
}