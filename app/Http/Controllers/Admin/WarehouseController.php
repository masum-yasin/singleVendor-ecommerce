<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use DB;
use DataTables;
class WarehouseController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
       $warehouse = Warehouse::latest()->get();
        return view('admin.category.warehouse.index', compact('warehouse'));
    }

    //store method
    public function store(Request $request)
    {
        $validated = $request->validate([
           'warehouse_name' => 'required|unique:warehouses',
        ]);

        $data=array();
        $data['warehouse_name']=$request->warehouse_name;
        $data['warehouse_address']=$request->warehouse_address;
        $data['warehouse_phone']=$request->warehouse_phone;
        DB::table('warehouses')->insert($data);
        $notification=array('messege' => 'Warehouse Added!', 'alert-type' => 'success');
        return redirect()->back()->with($notification);
    }

    //delete warehouse
public function destroy($id)
{
    try {
        Warehouse::findOrFail($id)->delete();
        $notification = array(
            'messege' => 'Warehouse deleted successfully!', 
            'alert-type' => 'success'
        );
    } catch (\Exception $e) {
        $notification = array(
            'messege' => 'Error deleting warehouse: ' . $e->getMessage(), 
            'alert-type' => 'error'
        );
    }
    
    return redirect()->back()->with($notification);
}

    public function edit($id)
    {
        $warehouse=DB::table('warehouses')->where('id',$id)->first();
        return view('admin.category.warehouse.edit',compact('warehouse'));
    }

    public function update(Request $request)
    {
        $data=array();
        $data['warehouse_name']=$request->warehouse_name;
        $data['warehouse_address']=$request->warehouse_address;
        $data['warehouse_phone']=$request->warehouse_phone;
        DB::table('warehouses')->where('id',$request->id)->update($data);
        $notification=array('messege' => 'Warehouse Updated!', 'alert-type' => 'success');
        return redirect()->route('warehouse.index')->with($notification);
    }
}
