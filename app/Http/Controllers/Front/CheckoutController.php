<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Cart;
use DB;
use Session;
use Mail;
use App\Mail\InvoiceMail;
use Illuminate\Support\Facades\Log;
use ShurjopayPlugin\Shurjopay;
use ShurjopayPlugin\PaymentRequest;

class CheckoutController extends Controller
{
     public $sp_instance;
    /* Shurjopay injected in a constructor */
    public function __construct(Shurjopay $sp)
    {
        $this->sp_instance = $sp;
    }

    //__checkout page
    public function Checkout()
    {
        if (!Auth::check()) {     
             $notification=array('messege' => 'Login Your Account!', 'alert-type' => 'error');
             return redirect()->back()->with($notification);  
        }
        $content=Cart::content();
        return view('frontend.cart.checkout',compact('content'));

    }

    //__apply coupn__
    public function ApplyCoupon(Request $request)
    {

        $check=DB::table('coupons')->where('coupon_code',$request->coupon)->first();
        if ($check) {
            //__coupon exist
            if (date('Y-m-d', strtotime(date('Y-m-d'))) <= date('Y-m-d', strtotime($check->valid_date))) {
                 session::put('coupon',[
                    'name'=>$check->coupon_code,
                    'discount'=>$check->coupon_amount,
                    'after_discount'=>Cart::subtotal()-$check->coupon_amount
                 ]);
                 $notification=array('messege' => 'Coupon Applied!', 'alert-type' => 'success');
                 return redirect()->back()->with($notification);
            }else{
               $notification=array('messege' => 'Expired Coupon Code!', 'alert-type' => 'error');
               return redirect()->back()->with($notification);
            }
        }else{
             $notification=array('messege' => 'Invalid Coupon Code! Try again.', 'alert-type' => 'error');
             return redirect()->back()->with($notification);
        }

    }

    //__remove coupon__
    public function RemoveCoupon()
    {
         Session::forget('coupon');
         $notification=array('messege' => 'Coupon removed!', 'alert-type' => 'success');
         return redirect()->back()->with($notification);
    }



    
    // public function OrderPlace(Request $request)
    // {

    //     if ($request->payment_type=="Hand Cash") {
     
    //         $order=array();
    //         $order['user_id']=Auth::id();
    //         $order['c_name']=$request->c_name;
    //         $order['c_phone']=$request->c_phone;
    //         $order['c_country']=$request->c_country;
    //         $order['c_address']=$request->c_address;
    //         $order['c_email']=$request->c_email;
    //         $order['c_zipcode']=$request->c_zipcode;
    //         $order['c_extra_phone']=$request->c_extra_phone;
    //         $order['c_city']=$request->c_city;

    //         if(Session::has('coupon')){
    //             $order['subtotal']=Cart::subtotal();
    //             $order['coupon_code']=Session::get('coupon')['name'];
    //             $order['coupon_discount']=Session::get('coupon')['discount'];
    //             $order['after_dicount']=Session::get('coupon')['after_discount'];
    //         }else{
    //             $order['subtotal']=Cart::subtotal();
                
    //         }
    //         $order['total']=Cart::total();
    //         $order['payment_type']=$request->payment_type;
    //         $order['tax']=0;
    //         $order['shipping_charge']=0;
    //         $order['order_id']=rand(10000,900000);
    //         $order['status']=0;
    //         $order['date']=date('d-m-Y');
    //         $order['month']=date('F');
    //         $order['year']=date('Y');
    //         $order['created_at'] = now(); // Add current timestamp
	// 	    $order['updated_at'] = now(); // Add current timestamp

            
    //         $order_id=DB::table('orders')->insertGetId($order);


    //         Mail::to($request->c_email)->send(new InvoiceMail($order));

    //         //order details
    //         $content=Cart::content();

    //         $details=array();
    //         foreach($content as $row){
    //             $details['order_id']=$order_id;
    //             $details['product_id']=$row->id;
    //             $details['product_name']=$row->name;
    //             $details['color']=$row->options->color;
    //             $details['size']=$row->options->size;
    //             $details['quantity']=$row->qty;
    //             $details['single_price']=$row->price;
    //             $details['subtotal_price']=$row->price*$row->qty;
    //             DB::table('order_details')->insert($details);
    //         }

    //         Cart::destroy();
    //         if (Session::has('coupon')) {
    //               Session::forget('coupon');
    //         }
    //         $notification=array('messege' => 'Successfullt Order Placed!', 'alert-type' => 'success');
    //         return redirect()->to('/')->with($notification);

    //       //__aamarpay payment gateway  
    //     }elseif($request->payment_type=="Aamarpay"){
    //         $aamarpay=DB::table('payment_gateway_bd')->first();
    //         if($aamarpay->store_id==NULL){
    //              $notification=array('messege' => 'Please setting your payment gateway', 'alert-type' => 'error');
    //              return redirect()->back()->with($notification);
    //         }else{
    //             if($aamarpay->status==1){
    //                 $url = 'https://secure.aamarpay.com/request.php'; // live url https://secure.aamarpay.com/request.php
    //             }else{
    //                 $url = 'https://sandbox.aamarpay.com/request.php';
    //             }

    //          $fields = array(
    //             'store_id' => $aamarpay->store_id, //store id will be aamarpay,  contact integration@aamarpay.com for test/live id
    //             'amount' => Cart::total(), //transaction amount
    //             'payment_type' => 'VISA', //no need to change
    //             'currency' => 'BDT',  //currenct will be USD/BDT
    //             'tran_id' => rand(1111111,9999999), //transaction id must be unique from your end
    //             'cus_name' => $request->c_name,  //customer name
    //             'cus_email' => $request->c_email, //customer email address
    //             'cus_add1' => $request->c_address,  //customer address
    //             'cus_add2' => 'Mohakhali DOHS', //customer address
    //             'cus_city' => $request->c_city,  //customer city
    //             'cus_state' => 'Dhaka',  //state
    //             'cus_postcode' => $request->c_zipcode, //postcode or zipcode
    //             'cus_country' => $request->c_country,  //country
    //             'cus_phone' => $request->c_phone, //customer phone number
    //             'cus_fax' => $request->c_extra_phone,  //fax
    //             'ship_name' => 'ship name', //ship name
    //             'ship_add1' => 'House B-121, Road 21',  //ship address
    //             'ship_add2' => 'Mohakhali',
    //             'ship_city' => 'Dhaka', 
    //             'ship_state' => 'Dhaka',
    //             'ship_postcode' => '1212', 
    //             'ship_country' => 'Bangladesh',
    //             'desc' => 'payment description', 
    //             'success_url' => route('success'), //your success route
    //             'fail_url' => route('fail'), //your fail route
    //             'cancel_url' => route('cancel'), //your cancel url
    //             'opt_a' => $request->c_country,  //subtotal
    //             'opt_b' => $request->c_city, //payment_type
    //             'opt_c' => $request->c_phone,  //customer phone
    //             'opt_d' => $request->c_address,
    //             'signature_key' => $aamarpay->signature_key); //signature key will provided aamarpay, contact integration@aamarpay.com for test/live signature key

    //             $fields_string = http_build_query($fields);
         
    //             $ch = curl_init();
    //             curl_setopt($ch, CURLOPT_VERBOSE, true);
    //             curl_setopt($ch, CURLOPT_URL, $url);  
          
    //             curl_setopt($ch, CURLOPT_POSTFIELDS, $fields_string);
    //             curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    //             curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    //             $url_forward = str_replace('"', '', stripslashes(curl_exec($ch)));  
    //             curl_close($ch); 

    //             $this->redirect_to_merchant($url_forward);
    //         }
             
            
    //     }

   
    // }



    public function OrderPlace(Request $request)
    {
           
         if ($request->payment_type=="Hand Cash") {
     
            $order=array();
            $order['user_id']=Auth::id();
            $order['c_name']=$request->c_name;
            $order['c_phone']=$request->c_phone;
            $order['c_country']=$request->c_country;
            $order['c_address']=$request->c_address;
            $order['c_email']=$request->c_email;
            $order['c_zipcode']=$request->c_zipcode;
            $order['c_extra_phone']=$request->c_extra_phone;
            $order['c_city']=$request->c_city;

            if(Session::has('coupon')){
                $order['subtotal']=Cart::subtotal();
                $order['coupon_code']=Session::get('coupon')['name'];
                $order['coupon_discount']=Session::get('coupon')['discount'];
                $order['after_dicount']=Session::get('coupon')['after_discount'];
            }else{
                $order['subtotal']=Cart::subtotal();
                
            }
            $order['total']=Cart::total();
            $order['payment_type']=$request->payment_type;
            $order['tax']=0;
            $order['shipping_charge']=0;
            $order['order_id']=rand(10000,900000);
            $order['status']=0;
            $order['date']=date('d-m-Y');
            $order['month']=date('F');
            $order['year']=date('Y');
            $order['created_at'] = now(); // Add current timestamp
		    $order['updated_at'] = now(); // Add current timestamp

            
            $order_id=DB::table('orders')->insertGetId($order);


            Mail::to($request->c_email)->send(new InvoiceMail($order));

            //order details
            $content=Cart::content();

            $details=array();
            foreach($content as $row){
                $details['order_id']=$order_id;
                $details['product_id']=$row->id;
                $details['product_name']=$row->name;
                $details['color']=$row->options->color;
                $details['size']=$row->options->size;
                $details['quantity']=$row->qty;
                $details['single_price']=$row->price;
                $details['subtotal_price']=$row->price*$row->qty;
                DB::table('order_details')->insert($details);
            }

            Cart::destroy();
            if (Session::has('coupon')) {
                  Session::forget('coupon');
            }
            $notification=array('messege' => 'Successfullt Order Placed!', 'alert-type' => 'success');
            return redirect()->to('/')->with($notification);

          //__aamarpay payment gateway  
        } elseif ($request->payment_type == "ShurjoPay") {
                
            try {
               

                // Authenticate first
                $token = $this->sp_instance->authenticate();
            
                if (!$token) {
                    throw new \Exception('Authentication failed with ShurjoPay');
                }
                

        

                $payment_request = new PaymentRequest();
                
                // Set payment details
                $payment_request->currency = 'BDT';
                $payment_request->amount = (float) str_replace(',', '', Cart::total());
                $payment_request->discountAmount = '0';
                $payment_request->discPercent = '0';
                $payment_request->customerName = $request->c_name;
                $payment_request->customerPhone = $request->c_phone;
                $payment_request->customerEmail = $request->c_email;
                $payment_request->customerAddress = $request->c_address;
                $payment_request->customerCity = $request->c_city;
                $payment_request->customerState = $request->c_city;
                $payment_request->customerPostcode = $request->c_zipcode;
                $payment_request->customerCountry = $request->c_country;
                $payment_request->shippingAddress = $request->c_address;
                $payment_request->shippingCity = $request->c_city;
                $payment_request->shippingCountry = $request->c_country;
                $payment_request->receivedPersonName = $request->c_name;
                $payment_request->shippingPhoneNumber = $request->c_phone;

             
                Log::info('Payment request prepared', [
                    'amount' => $payment_request->amount,
                    'customer' => $payment_request->customerName,
                    'email' => $payment_request->customerEmail
                ]);

                // Store order temporarily in session
                Session::put('pending_order', [
                    'order_data' => $request->all(),
                    'cart_total' => Cart::total(),
                    'coupon' => Session::get('coupon')
                ]);

                Log::info('Redirecting to ShurjoPay payment gateway');
                return $this->sp_instance->makePayment($payment_request);

            } catch (\Exception $e) {
                Log::error('ShurjoPay Error: ' . $e->getMessage());
                Log::error('Stack trace: ' . $e->getTraceAsString());
                
                $notification = [
                    'messege' => 'Payment gateway error: ' . $e->getMessage(),
                    'alert-type' => 'error'
                ];
                return redirect()->back()->with($notification);
            }
        }
    }



   
    





    //__paymentgateway extra method
    public function success(Request $request){

            $order=array();
            $order['user_id']=Auth::id();
            $order['c_name']=$request->cus_name;
            $order['c_phone']=$request->opt_c;
            $order['c_country']=$request->opt_a;
            $order['c_address']=$request->opt_d;
            $order['c_email']=$request->cus_email;
            $order['c_city']=$request->opt_b;
            if(Session::has('coupon')){
                $order['subtotal']=Cart::subtotal();
                $order['coupon_code']=Session::get('coupon')['name'];
                $order['coupon_discount']=Session::get('coupon')['discount'];
                $order['after_dicount']=Session::get('coupon')['after_discount'];
            }else{
                $order['subtotal']=Cart::subtotal();
                
            }
            $order['total']=Cart::total();
            $order['payment_type']='Aamarpay';
            $order['tax']=0;
            $order['shipping_charge']=0;
            $order['order_id']=rand(10000,900000);
            $order['status']=1;
            $order['date']=date('d-m-Y');
            $order['month']=date('F');
            $order['year']=date('Y');

            $order_id=DB::table('orders')->insertGetId($order);


            Mail::to(Auth::user()->email)->send(new InvoiceMail($order));

            //order details
            $content=Cart::content();

            $details=array();
            foreach($content as $row){
                $details['order_id']=$order_id;
                $details['product_id']=$row->id;
                $details['product_name']=$row->name;
                $details['color']=$row->options->color;
                $details['size']=$row->options->size;
                $details['quantity']=$row->qty;
                $details['single_price']=$row->price;
                $details['subtotal_price']=$row->price*$row->qty;
                DB::table('order_details')->insert($details);
            }

            Cart::destroy();
            if (Session::has('coupon')) {
                  Session::forget('coupon');
            }
            $notification=array('messege' => 'Successfullt Order Placed!', 'alert-type' => 'success');
            return redirect()->route('home')->with($notification);


    }

    public function fail(Request $request){
        return $request;
    }


}
