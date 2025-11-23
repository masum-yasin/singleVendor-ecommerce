<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;
use DB;

use DataTables;
use Illuminate\Support\Str;
use Image;
use File;

class BrandController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
public function index()
{
    $brands = Brand::latest()->get();
    return view('admin.category.brand.index', compact('brands'));
}
    //store method
    public function store(Request $request)
    {
    	$validated = $request->validate([
           'brand_name' => 'required|unique:brands|max:55',
        ]);

    	$slug=Str::slug($request->brand_name, '-');

    	$data=array();
    	$data['brand_name']=$request->brand_name;
    	$data['brand_slug']=Str::slug($request->brand_name, '-');
        $data['front_page']=$request->front_page;
		$data['created_at'] = now(); // Add current timestamp
		$data['updated_at'] = now(); // Add current timestamp
    	 //working with image
    	  $photo=$request->brand_logo;
    	  $photoname=uniqid().'.'.$photo->getClientOriginalExtension();
    	  // $photo->move('public/files/brand/',$photoname);  //without image intervention
    	  Image::make($photo)->resize(240,120)->save('files/brand/'.$photoname);  //image intervention

    	$data['brand_logo']='files/brand/'.$photoname;   // public/files/brand/plus-point.jpg
    	DB::table('brands')->insert($data);
    	$notification=array('messege' => 'Brand Inserted!', 'alert-type' => 'success');
    	return redirect()->back()->with($notification);
    }

    public function destroy($id)
    {
    	$data=DB::table('brands')->where('id',$id)->first();
    	$image=$data->brand_logo;

    	if (File::exists($image)) {
    		 unlink($image);
    	}
    	DB::table('brands')->where('id',$id)->delete();
    	$notification=array('messege' => 'Brand Deleted!', 'alert-type' => 'success');
    	return redirect()->back()->with($notification);

    }

    public function edit($id)
    {
    	$data=DB::table('brands')->where('id',$id)->first();
    	return view('admin.category.brand.edit',compact('data'));
    }

    public function update(Request $request)
    {
    	$slug=Str::slug($request->brand_name, '-');
    	$data=array();
    	$data['brand_name']=$request->brand_name;
    	$data['brand_slug']=Str::slug($request->brand_name, '-');
        $data['front_page']=$request->front_page;
		$data['created_at'] = now(); // Add current timestamp
		$data['updated_at'] = now(); // Add current timestamp
    	if ($request->brand_logo) {
    		  if (File::exists($request->old_logo)) {
    		         unlink($request->old_logo);
    	        }
    		  $photo=$request->brand_logo;
    	      $photoname=uniqid().'.'.$photo->getClientOriginalExtension();
    	      Image::make($photo)->resize(240,120)->save('files/brand/'.$photoname);
    	      $data['brand_logo']='files/brand/'.$photoname;
    	      DB::table('brands')->where('id',$request->id)->update($data);
    	      $notification=array('messege' => 'Brand Update!', 'alert-type' => 'success');
    	      return redirect()->back()->with($notification);
    	}else{
		  $data['brand_logo']=$request->old_logo;
	      DB::table('brands')->where('id',$request->id)->update($data);
	      $notification=array('messege' => 'Brand Update!', 'alert-type' => 'success');
	      return redirect()->back()->with($notification);
    	}
    }


}
