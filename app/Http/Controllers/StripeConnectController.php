<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\VideoTapeRepository as VideoRepo;
use App\Http\Requests;
use App\Helpers\Helper;
use App\User;
use Auth;
use DB;
use Validator;
use View;
use Setting;
use Exception;
use Log;
use App\Viewer;
use App\LiveVideoPayment;
use App\StoreSessions;
use App\WaitList;
use App\Occupation;
use App\State;
use App\City;
use App\Country;
use Carbon\Carbon;
use DateTime;
use App\Traits\CategoriesTrait;
use App\Traits\SessionTrait;

class StripeConnectController extends Controller {
  protected $Paypal;
  use CategoriesTrait;
  use SessionTrait;

  public function __construct(Request $request)
  {
    $this->apiKey = Setting::get('tokbox_key');
    $this->apiSecret = Setting::get('tokbox_secret');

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

  // Redirect to account create page
  // Check if account already created
  // Check if KYC updated
  public function account_page( Request $request )
  {
    $header_categories = $this->getHeaderCategories();

    $countries = Country::get()->toArray();

    $account = '';

    if( Auth::user()->is_stripe_connected && Auth::user()->stripeAccountId != '' ) {
      
      try {

        // Get the key from settings table
        $stripe_secret_key = Setting::get('stripe_secret_key');

        //set api key
        \Stripe\Stripe::setApiKey( $stripe_secret_key );

        // Retrieve account details
        $account = \Stripe\Account::retrieve( Auth::user()->stripeAccountId );
        // echo "<pre>";print_r( $account );die;

        $error_msg = '';

      } catch(\Stripe\Exception\CardException $e) {

        // Since it's a decline, \Stripe\Exception\CardException will be caught
        $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
        return back()->with('flash_error', $error_msg );
      } catch (\Stripe\Exception\RateLimitException $e) {

        // Too many requests made to the API too quickly
        $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
        return back()->with('flash_error', $error_msg );
      } catch (\Stripe\Exception\InvalidRequestException $e) {

        // Invalid parameters were supplied to Stripe's API
        $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
        return back()->with('flash_error', $error_msg );
      } catch (\Stripe\Exception\AuthenticationException $e) {

        // Authentication with Stripe's API failed
        // (maybe you changed API keys recently)
        $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
        return back()->with('flash_error', $error_msg );
      } catch (\Stripe\Exception\ApiConnectionException $e) {

        // Network communication with Stripe failed
        $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
        return back()->with('flash_error', $error_msg );
      } catch (\Stripe\Exception\ApiErrorException $e) {

        // Display a very generic error to the user, and maybe send
        // yourself an email
        $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
        return back()->with('flash_error', $error_msg );
      } catch (Exception $e) {
        // Something else happened, completely unrelated to Stripe
        $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
        return back()->with('flash_error', $error_msg );
      }
    }

    return view('frontend.stripe.account')
    ->with('countries' , $countries)
    ->with('account' , $account)
    ->with( 'header_categories', $header_categories );
  }

  // Create Stripe Account
  public function account_create( Request $request )
  {
    
    $stripeAccountId = '';
    $currentUserEmail = Auth::user()->email;

    $country = Country::find( Auth::user()->country );

    $country_code = $country->sortname;

    try {

      // Get the key from settings table
      $stripe_secret_key = Setting::get('stripe_secret_key');

      //set api key
      \Stripe\Stripe::setApiKey( $stripe_secret_key );

      // Check if account is already created
      if( Auth::user()->is_stripe_connected == 1 && Auth::user()->stripeAccountId != '' ) {

        // Retrieve account details
        $account = \Stripe\Account::retrieve( Auth::user()->stripeAccountId );
        // echo "<pre>";print_r( $account );die;

        $account_links = \Stripe\AccountLink::create([
          'account' => $account->id,
          'refresh_url' => route( 'user.stripe.connect.refresh_url' ),
          'return_url' => route( 'user.stripe.connect.return_url' ),
          'type' => 'account_onboarding',
          'collect' => 'eventually_due',
        ]);

        // echo "<pre>";print_r( $account_links );die;

        return response()->json([
          'error' => false,
          'message' => 'Connected account already created, Proceed for next steps..',
          'data' => $account_links,
          'redirect_url' => $account_links['url']
        ]);
      }
      
      $result = \Stripe\Account::create(
        array
        (
          "type" => "custom",
          "country" => $country_code,
          "email" => $currentUserEmail,
          'capabilities' => [
            'card_payments' => [
              'requested' => true,
            ],
            'transfers' => [
              'requested' => true,
            ],
          ],
          "business_type" => "individual",
          'tos_acceptance' => [ 'date' => time(), 'ip' => $_SERVER['REMOTE_ADDR'] 
          ]
        )
      );

      // echo "<pre>";print_r( $result );die;

      $stripeAccountId = $result->id;

      // Save the account id to user
      $User = User::find( Auth::id() );
      $User->is_stripe_connected = 1;
      $User->stripeAccountId = $stripeAccountId;
      $User->save();

      // Generate account onboarding link
      $account_links = \Stripe\AccountLink::create([
        'account' => $stripeAccountId,
        'refresh_url' => route( 'user.stripe.connect.refresh_url' ),
        'return_url' => route( 'user.stripe.connect.return_url' ),
        'type' => 'account_onboarding',
        'collect' => 'eventually_due',
      ]);

      return response()->json([
        'error' => false,
        'message' => 'Connected account created, Proceed for next steps..',
        'data' => $result,
        'redirect_url' => $account_links['url']
      ]);
    } catch (\Stripe\StripeInvalidRequestError $e) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\ApiErrorException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\InvalidRequestException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\AuthenticationException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\ApiConnectionException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( Exception $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getMessage()
      ]);
      exit;
    }
  }

  // delete Stripe Account
  public function account_delete( Request $request )
  {

    try {

      // Get the key from settings table
      $stripe_secret_key = Setting::get('stripe_secret_key');

      $stripe = new \Stripe\StripeClient( $stripe_secret_key );

      $result = $stripe->accounts->delete(
        $request->acc_id
      );

      // Update user
      $user = User::find( Auth::id() );
      $user->is_stripe_connected = 0;
      $user->stripeAccountId = NULL;
      $user->save();

      return response()->json([
        'error' => false,
        'message' => "Connect account deleted successfully"
      ]);
      exit;
      // echo "<pre>";print_r( $result );die;
    } catch (\Stripe\StripeInvalidRequestError $e) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\ApiErrorException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\InvalidRequestException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\AuthenticationException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\ApiConnectionException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( Exception $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getMessage()
      ]);
      exit;
    }
  }

  // Stripe onboarding refresh url
  public function refresh_url()
  {
    try {

      // Get the key from settings table
      $stripe_secret_key = Setting::get('stripe_secret_key');

      //set api key
      \Stripe\Stripe::setApiKey( $stripe_secret_key );

      // Retrieve account details
      $stripeAccountId = Auth::user()->stripeAccountId;

      // Generate account onboarding link
      $account_links = \Stripe\AccountLink::create([
        'account' => $stripeAccountId,
        'refresh_url' => route( 'user.stripe.connect.refresh_url' ),
        'return_url' => route( 'user.stripe.connect.return_url' ),
        'type' => 'account_onboarding',
        'collect' => 'eventually_due',
      ]);

      return redirect( $account_links['url'] );

    } catch (\Stripe\StripeInvalidRequestError $e) {

      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
    } catch ( \Stripe\Exception\ApiErrorException $e ) {

      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
    } catch ( \Stripe\Exception\InvalidRequestException $e ) {

      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
    } catch ( \Stripe\Exception\AuthenticationException $e ) {

      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
    } catch ( \Stripe\Exception\ApiConnectionException $e ) {

      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
    } catch ( Exception $e ) {

      return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $e->getMmessage() );
    }
  }

  // Stripe onboarding redirect url
  public function return_url()
  {
    try {

      // Get the key from settings table
      $stripe_secret_key = Setting::get('stripe_secret_key');

      //set api key
      \Stripe\Stripe::setApiKey( $stripe_secret_key );

      // Retrieve account details
      $account = \Stripe\Account::retrieve( Auth::user()->stripeAccountId );
      // echo "<pre>";print_r( $account );die;

      if( $account['payouts_enabled'] == '' ) {
        return redirect( route( 'user.stripe.connect.external_account' ) );
      } else {
        return redirect( route( 'user.stripe.connect.page' ) );
      }

    } catch (\Stripe\StripeInvalidRequestError $e) {

      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
    } catch ( \Stripe\Exception\ApiErrorException $e ) {

      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
    } catch ( \Stripe\Exception\InvalidRequestException $e ) {

      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
    } catch ( \Stripe\Exception\AuthenticationException $e ) {

      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
    } catch ( \Stripe\Exception\ApiConnectionException $e ) {

      $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
      return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
    } catch ( Exception $e ) {

      return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $e->getMmessage() );
    }
  }

  // Go to external Account create page
  public function externalAccount()
  {
    $header_categories = $this->getHeaderCategories();

    $countries = Country::get()->toArray();

    $account = '';

    if( Auth::user()->is_stripe_connected && Auth::user()->stripeAccountId != '' ) {

      try {

        // Get the key from settings table
        $stripe_secret_key = Setting::get('stripe_secret_key');

        //set api key
        \Stripe\Stripe::setApiKey( $stripe_secret_key );

        // Retrieve account details
        $account = \Stripe\Account::retrieve( Auth::user()->stripeAccountId );
        // echo "<pre>";print_r( $account );die;

        if( count( $account['requirements']['currently_due'] ) > 1 ) {
          $error_msg = 'You have not completed KYC to proceed next steps, or your country does not support account link !';
          return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
        }

        if( $account['payouts_enabled'] ) {
          $error_msg = 'You have already added bank account!';
          return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
        }

      } catch (\Stripe\StripeInvalidRequestError $e) {

        $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
        return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
      } catch ( \Stripe\Exception\ApiErrorException $e ) {

        $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
        return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
      } catch ( \Stripe\Exception\InvalidRequestException $e ) {

        $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
        return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
      } catch ( \Stripe\Exception\AuthenticationException $e ) {

        $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
        return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
      } catch ( \Stripe\Exception\ApiConnectionException $e ) {

        $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
        return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $error_msg );
      } catch ( Exception $e ) {

        return redirect( route( 'user.stripe.connect.page' ) )->with( 'flash_error' , $e->getMmessage() );
      }
    }

    return view('frontend.stripe.external_account')
    ->with('countries' , $countries)
    ->with('account' , $account)
    ->with( 'header_categories', $header_categories );
  }

  // Create bank account
  public function externalAccountCreate( Request $request )
  {
    try {

      // Get the key from settings table
      $stripe_secret_key = Setting::get('stripe_secret_key');

      //set api key
      $stripe = new \Stripe\StripeClient( $stripe_secret_key );

      $result = $stripe->accounts->createExternalAccount(
        Auth::user()->stripeAccountId,
        [
          'external_account' => $request->banktoken,
        ]
      );

      return response()->json([
        'error' => false,
        'message' => "External account created successfully"
      ]);

      exit;
    } catch (\Stripe\StripeInvalidRequestError $e) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\ApiErrorException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\InvalidRequestException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\AuthenticationException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\ApiConnectionException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( Exception $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getMessage()
      ]);
      exit;
    }
  }

  // Update KYC or AccountLink
  public function updateKYC()
  {
    try {

      // Get the key from settings table
      $stripe_secret_key = Setting::get('stripe_secret_key');

      //set api key
      \Stripe\Stripe::setApiKey( $stripe_secret_key );

      // Check if account is already created
      if( Auth::user()->is_stripe_connected == 1 && Auth::user()->stripeAccountId != '' ) {

        // Retrieve account details
        $account = \Stripe\Account::retrieve( Auth::user()->stripeAccountId );
        // echo "<pre>";print_r( $account );die;

        $account_links = \Stripe\AccountLink::create([
          'account' => $account->id,
          'refresh_url' => route( 'user.stripe.connect.refresh_url' ),
          'return_url' => route( 'user.stripe.connect.return_url' ),
          'type' => 'account_onboarding',
          'collect' => 'eventually_due',
        ]);

        // echo "<pre>";print_r( $account_links );die;

        return response()->json([
          'error' => false,
          'message' => 'Connected account already created, Proceed for next steps..',
          'data' => $account_links,
          'redirect_url' => $account_links['url']
        ]);
      } else {
        return response()->json([
          'error' => true,
          'message' => 'You do not have stripe connect account!'
        ]);
      }

    } catch (\Stripe\StripeInvalidRequestError $e) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\ApiErrorException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\InvalidRequestException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\AuthenticationException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( \Stripe\Exception\ApiConnectionException $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getError()->message
      ]);
      exit;
    } catch ( Exception $e ) {

      return response()->json([
        'error' => true,
        'message' => $e->getMessage()
      ]);
      exit;
    }
  }
}