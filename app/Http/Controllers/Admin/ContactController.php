<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{



    public function index(){
        $contact  = Contact::latest()->get();
        return view('admin.contact.contact-list', compact('contact'));
    }



    public function store(Request $request)
    {
        // Validation (email format + unique if you want)
        $validated = $request->validate([
            'name'    => 'nullable|string|max:255',
            'email'   => 'required|email|max:255',           // add |unique:contacts,email if needed
            'phone'   => 'nullable|string|max:50',
            'message' => 'required|string',
        ]);

       

        // Option B: Query Builder insert (alternative)

        DB::table('contacts')->insert([
            'name'       => $validated['name'] ?? null,
            'email'      => $validated['email'],
            'phone'      => $validated['phone'] ?? null,
            'message'    => $validated['message'],
            'status'     => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
   
	$notification=array('messege' => 'Message Send Successfully', 'alert-type' => 'success');
    	return redirect()->back()->with($notification);

}


public function delete($id)
{
    $contact = Contact::findOrFail($id);
    $contact->delete();

$notification=array('messege' => 'Message Delete successfully', 'alert-type' => 'success');
return redirect()->back()->with($notification);
  
}

}