<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function redirect(Request $request){
        // dd($request->name);
        $item= $request->name;
        $product = '';
        $image= '';
        $text='';

        if($item == 'rings'){
            $text='Adorn yourself in luxury with this stunning creation.';
            $image= '../images/img7.jpg';
            $product= 'Rings';
        }
        if($item == 'earings'){
            $text= 'Design your dream piece today';
            $image= '../images/jewellery3.jpg';
            $product= 'Earings';
        }
        if($item == 'pandents'){
            $text= 'Design your dream piece today';
            $image= '../images/jewellery3.jpg';
            $product= 'Pandents';
        }
        if($item == 'pandent-set'){
            $text= 'Design your dream piece today';
            $image= '../images/jewellery3.jpg';
            $product= 'Pandent Sets';
        }
        if($item == 'bracelet'){
            $text= 'Design your dream piece today';
            $image= '../images/jewellery3.jpg';
            $product= 'Bracellets';
        }
        return view('shop-detail', compact('product','image'));
    }

    public function shopListing(){
        return view('shop-listing');
    }

    // public function upload(Request $request)
    // {
    //     $request->validate([
    //         'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    //     ]);

    //     if ($request->hasFile('image')) {
    //         $file = $request->file('image');

    //         $fileName = time() . '.' . $file->getClientOriginalExtension();

    //         $file->storeAs('public/images', $fileName);

    //         // Save the file path if needed (e.g., in the database)
    //         // You can save the path in a database or use it as necessary
    //         // $path = $file->storeAs('public/images', $fileName);

    //         return back()->with('success', 'Image uploaded successfully.');
    //     }

    //     return back()->withErrors('No image selected.');
    // }
}
