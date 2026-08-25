<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Repositories\VideoTapeRepository as VideoRepo;
use App\Http\Requests;
use App\Helpers\Helper;
use App\Settings;
use App\User;
use Auth;
use DB;
use Validator;
use View;
use Setting;
use Exception;
use Log;
use App\Card;
use App\UserPayment;
use App\Category;
use Carbon\Carbon;
use DateTime;
use App\Traits\CategoriesTrait;

class CardController extends Controller {
  protected $UserAPI;
  protected $Paypal;
  use CategoriesTrait;

  public function __construct( UserApiController $API, Request $request )
  {
    $this->apiKey = Setting::get('tokbox_key');
    $this->apiSecret = Setting::get('tokbox_secret');
    
    $this->UserAPI = $API;

    $this->middleware(['auth'], ['except' => [
      'master_login',
      'index',
      'single_video',
      'contact',
      'trending', 
      'channels', 
      'add_history', 
      'page_view', 
      'channel_list', 
      'watch_count', 
      'partialVideos', 
      'payment_mgmt_videos', 
      'forgot_password' ,
      'channel_videos',
      'categories_view',
      'categories_videos',
      'categories_channels',
      'custom_live_videos',
      'single_custom_live_video',
      'tags_videos',
      'all_categories',
      'category_videos',
      'sub_category_videos',
      'android_web_page',
      'live_videos',
      'broadcasting'

    ]]);

    $this->middleware(['verifyUser'], ['except' => [
      'forgot_password'
    ]]);

  }

  public function index( Request $request )
  {
    $header_categories = $this->getHeaderCategories();

    $cards = Card::where( 'user_id', Auth::user()->id )->get();
    $video_id = $request->v_id ? $request->v_id : '';
    $subscription_id = $request->s_id ? $request->s_id : '';

    return view('frontend.user.card.index')
    ->with( 'cards', $cards )
    ->with( 'video_id', $video_id )
    ->with( 'subscription_id', $subscription_id )
    ->with( 'header_categories', $header_categories );
  }

  public function payment_card_add(Request $request)
  {
    $last_four = substr($request->number, -4);

    $stripe_secret_key = \Setting::get('stripe_secret_key');

    $response = json_decode('{}');

    if( $stripe_secret_key ) {
      \Stripe\Stripe::setApiKey($stripe_secret_key);
    } else {
      $response->success = false;
      $response->message = tr('adding_cards_not_enabled_application');
      return back()->with('flash_errors', $response);
    }

    try {
      // Get the key from settings table
      $customer = \Stripe\Customer::create([
        "card" => $request->stripeToken,
        "email" => \Auth::user()->email,
        "name" => \Auth::user()->name,
      ]);

      if( $customer ) {
        $customer_id = $customer->id;
        $cards = new Card;
        $cards->user_id = \Auth::user()->id;
        $cards->customer_id = $customer_id;
        $cards->last_four = $last_four;
        // $cards->card_token = $customer->sources->data ? $customer->sources->data[0]->id : "";
        $cards->card_token = $customer->default_source;

        // Check is any default is available
        $check_card = Card::where('user_id', \Auth::user()->id)->first();
        $cards->cvv = $request->cvv;
        $cards->card_name = $request->card_name;
        $cards->month = $request->month;
        $cards->year = $request->year;

        if( $check_card )
          $cards->is_default = 0;
        else
          $cards->is_default = 1;

        $cards->save();

        $user = User::find(\Auth::user()->id);

        if( $user && $cards->is_default ) {
          $user->payment_mode = 'card';
          $user->card_id = $cards->id;
          $user->save();
        }

        $response_array = array('success' => true);
        $response_code = 200;
      } else {
        $response->message('Could not create client ID');
      }
    } catch( \Stripe\Exception\CardException $e ) {

      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return back()->with( 'flash_error' , $error_msg );

    } catch (\Stripe\Exception\RateLimitException $e) {
      
      // Too many requests made to the API too quickly
      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return back()->with( 'flash_error' , $error_msg );

    } catch ( \Stripe\Exception\InvalidRequestException $e ) {
      
      // Invalid parameters were supplied to Stripe's API
      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return back()->with( 'flash_error' , $error_msg );

    } catch ( \Stripe\Exception\AuthenticationException $e ) {

      // Authentication with Stripe's API failed
      // (maybe you changed API keys recently)
      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return back()->with( 'flash_error' , $error_msg );

    } catch ( \Stripe\Exception\ApiConnectionException $e ) {

      // Network communication with Stripe failed
      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return back()->with( 'flash_error' , $error_msg );

    } catch ( \Stripe\Exception\ApiErrorException $e ) {

      // Display a very generic error to the user, and maybe send
      // yourself an email
      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return back()->with( 'flash_error' , $error_msg );
      
    } catch ( Exception $e ) {
      // Something else happened, completely unrelated to Stripe
      return back()->with( 'flash_error' , $e->getMessage() );
    }

    if( $request->video_id ) {
      return redirect(route('user.subscription.ppv_invoice', $request->video_id))->with('flash_success', tr('successfully_created'));
    } else if( $request->subscription_id ) {
      return redirect(route('user.subscription.invoice', ['s_id'=>$request->subscription_id]))->with('flash_success', tr('successfully_created'));
    }
    return back()->with('flash_success', tr('successfully_created'));
  }

  public function set_card_default( $card_id )
  {
    $user = User::find( Auth::id() );
    // echo "<pre>";print_r( $user->toArray() );die;

    $old_default = Card::where( 'user_id' , $user->id )->where( 'is_default', DEFAULT_TRUE )->update( array('is_default' => DEFAULT_FALSE ) );

    $card = Card::where( 'id' , $card_id )->update( array( 'is_default' => DEFAULT_TRUE ) );

    if( $card ) {

      if( $user ) {
        $user->card_id = $card_id;
        $user->save();
      }

      // Get all cards to render card box design
      $cards = Card::where( 'user_id' , $user->id )->get()->toArray();

      $response_array = array
      (
        'error' => false,
        'data' => $cards,
        'message' => tr('card_default_success')
      );

      return response()->json($response_array , 200);

    } else {
      $response_array = array
      (
        'error' => true,
        'data' => array(),
        'message' => tr('something_error')
      );
      return response()->json($response_array);
    }
  }

  public function payment_card_delete($card_id)
  {
    $user_id = Auth::id();

    $user = User::find($user_id);

    if( $user->card_id == $card_id ) {

      $response_array = array
      (
        'error' => true,
        'data' => array(),
        'message'=> tr('card_default_error')
      );

      return response()->json($response_array);

    } else {
      Card::where( 'id', $card_id )->delete();

      // Get all cards to render card box design
      $cards = Card::where( 'user_id' , $user_id )->get()->toArray();

      $response_array = array
      (
        'error' => false,
        'message' => tr('card_deleted'),
        'data' => $cards 
      );
      return response()->json($response_array , 200);

    }
  }

  public function payment_update_default(Request $request)
  {
    $this->validate($request, [
      'payment_mode' => 'required',
    ]);

    $request->request->add([ 
      'id' => \Auth::user()->id,
      'token' => \Auth::user()->token,
    ]);        

    $response = $this->UserAPI->payment_mode_update($request)->getData();

    if($response->success) {
      $message = tr('card_default_success');
      $type = "flash_success";
    } else {
      $message = tr('unkown_error');
      $type = "flash_error";
    }

    return back()->with($type, $message);
  }

}