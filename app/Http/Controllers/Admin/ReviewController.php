<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function review(){
        $reviews = Review::with(['user', 'product'])->latest()->get();
        return view('admin.review.review-list', compact('reviews'));
    }

   public function delete($id)
{
    $contact = Review::findOrFail($id);
    $contact->delete();

$notification=array('messege' => 'Review Delete successfully', 'alert-type' => 'success');
return redirect()->back()->with($notification);
  
}


  public function toggleStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:reviews,id'
        ]);

        try {
            // Find the review
            $review = Review::findOrFail($request->id);
            
            // Toggle the status (0->1, 1->0)
            $newStatus = $review->status == 1 ? 0 : 1;
            
            // Update the status
            $review->status = $newStatus;
            $review->save();

            return response()->json([
                'success' => true,
                'message' => 'Review status updated successfully',
                'new_status' => $newStatus
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage()
            ]);
        }
    }
}
