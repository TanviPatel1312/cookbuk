<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Http\Requests;
use App\Helpers\Helper;
use App\Settings;
use App\User;
use App\Admin;
use Auth;
use DB;
use Validator;
use View;
use Setting;
use Exception;
use App\ChatMessage;
use Log;
use App\Category;
use App\StoreSessions;
use App\Occupation;
use App\LiveVideo;
use Carbon\Carbon;
use DateTime;
use App\Traits\CategoriesTrait;
use App\Traits\SessionTrait;

class CategoryController extends Controller {
  protected $UserAPI;
  protected $Paypal;
  use CategoriesTrait;
  use SessionTrait;

  public function __construct(UserApiController $API, Request $request)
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

  /**
    * Show the user homepage.
    * @created_by Jaypal Raj
  */
  public function index( $category_id, Request $request )
  {
    $user_ids = $request['user_ids'];

    $header_categories = $this->getHeaderCategories();

    // Get all users from database
    if( $category_id == 0 ) {
      if( $user_ids == '' ) {
        $allusers = User::select('*')
        ->where([
          [ 'id', '!=', Auth::id() ],
          [ 'status', 1 ],
          [ 'is_active', 'Yes' ]
        ])
        ->orderBy('name','ASC')->get();
      } else {

        $online_users = explode( ",", $user_ids );

        $allusers = User::select('*')
        ->where([
          [ 'id', '!=', Auth::id() ],
          [ 'status', 1 ],
          [ 'is_active', 'Yes' ]
        ])
        ->whereIn( 'id', $online_users )
        ->orderBy('name','ASC')->get();
      }
    } else {

      $allusers = User::select('*')
      ->where([
        [ 'id', '!=', Auth::id() ],
        [ 'status', 1 ],
        [ 'occupation', $category_id ],
        [ 'is_active', 'Yes' ]
      ])
      ->orderBy('name','ASC')->get();
    }

    $users = array();

    foreach( $allusers as  $user ) {

      // Set default variables
      $user_picture = asset('uploads/placeholder.png');
      $view_more_url = url( 'user-card' ).'/'.$user->unique_id;
      $live_url = '';
      $islive = 0;
      $perminute = $user->perminute <= 0 ? '1.00' : number_format( $user->perminute, 2 );

      if( $user->picture ) {
        $user_picture = $user->picture;
      }

      // Check if user is live
      $is_live = LiveVideo::where([
        [ 'is_streaming', DEFAULT_TRUE ],
        [ 'status', 0 ],
        [ 'user_id', $user->id ],
        [ 'session_date', date("Y-m-d") ]
      ])->first();

      if( $is_live ) {

        $session_end_time = $is_live->session_date. ' ' .$is_live->end_time; // Session end time
        
        $current_time = date( "Y-m-d H:i:s" ); // Current time

        // If session time is not over then get user listing
        if( $current_time < $session_end_time ) {

          $live_url = route( 'user.payment_url', array( 'id' => $is_live->id, 'user_id' => $is_live->user_id ) );
          $islive = 1;

        } else {
          $model = LiveVideo::where( "id", $is_live->id )->update([
            'status' => DEFAULT_TRUE,
            'is_streaming' => 0
          ]);

          $live_url = '';
          $islive = 0;
        }
      }

      $users[] = array
      (
        'id' => $user->id,
        'name' => strtoupper( $user->name ),
        'picture' => $user_picture,
        'perminute' => $perminute,
        'islive' => $islive,
        'url' => $view_more_url,
        'live_url' => $live_url,
        'is_admin_verified' => $user->is_admin_verified
      );
    }

    $user_ids = implode(",", array_column($users, 'id') );

    // get category name
    $categoryData = Occupation::find($category_id);
    
    return view('frontend.user.filter.index')
    ->with( 'all_users', $users )
    ->with( 'categoryData', $categoryData )
    ->with( 'user_ids', $user_ids )
    ->with( 'header_categories', $header_categories );
  }

  /**
    * Sort/Filter users by price.
    * @created_by Jaypal Raj
  */
  public function sortByPrice( Request $request )
  {
    $sort_by = $request['sort_by'];
    $sort_type = $request['sort_type'] == 'low_to_high' ? 'ASC' : 'DESC';
    $category_id = $request['category_id'];
    $price_range = $request['price_range'];
    $min_price = 1;
    $max_price = User::select('perminute')->orderBy('perminute', 'desc')->first()->perminute;
    $user_ids = !empty( $request['user_ids'] ) ? $request['user_ids'] : '';
    $selected_users = $user_ids != '' ? explode( ",", $user_ids ) : array();
    // echo "<pre>";print_r($user_ids);die;

    $temp = array();
    if( !empty( $price_range ) )
    {
      foreach( $price_range as $key => $value ) {
        $split_range = explode( "-", $value );
        $temp[$key]['min'] = $split_range[0];
        $temp[$key]['max'] = $split_range[1];
      }
      // echo "<pre>";print_r($temp);die;

      $min_price = $temp[0]['min'];
      // $max_price = $temp[ max(array_keys($temp)) ]['max'] != '+' ? $temp[ max(array_keys($temp)) ]['max'] : $temp[ max(array_keys($temp)) ]['min'] ;
      $max_price = $temp[ max(array_keys($temp)) ]['max'];
    }

    // Get all users from database
    if( $category_id == 0 ) {
      if( $max_price == '+' ) {
        $allusers = User::select('*')
        ->where([
          [ 'id', '!=', Auth::id() ],
          [ 'status', 1 ],
          [ 'perminute', '>=', $min_price ],
          [ 'is_active', 'Yes' ]
        ])
        ->whereIn( 'id', $selected_users )
        ->orderBy( $sort_by, $sort_type )->get();
      } else {
        $allusers = User::select('*')
        ->where([
          [ 'id', '!=', Auth::id() ],
          [ 'status', 1 ],
          [ 'perminute', '>=', $min_price ],
          [ 'perminute', '<=', $max_price ],
          [ 'is_active', 'Yes' ]
        ])
        ->whereIn( 'id', $selected_users )
        ->orderBy( $sort_by, $sort_type )->get();
      }

    } else {

      if( $max_price == '+' ) {
        $allusers = User::select('*')
        ->where([
          [ 'id', '!=', Auth::id() ],
          [ 'status', 1 ],
          [ 'occupation', $category_id ],
          [ 'perminute', '>=', $min_price ],
          [ 'is_active', 'Yes' ]
        ])
        ->whereIn( 'id', $selected_users )
        ->orderBy( $sort_by, $sort_type )
        ->get();
      } else {
        $allusers = User::select('*')
        ->where([
          [ 'id', '!=', Auth::id() ],
          [ 'status', 1 ],
          [ 'occupation', $category_id ],
          [ 'perminute', '>=', $min_price ],
          [ 'perminute', '<=', $max_price ],
          [ 'is_active', 'Yes' ]
        ])
        ->whereIn( 'id', $selected_users )
        ->orderBy( $sort_by, $sort_type )
        ->get();
      }
    }

    $users = array();

    foreach( $allusers as  $user ) {

      // Set default variables
      $user_picture = asset('uploads/placeholder.png');
      $view_more_url = url( 'user-card' ).'/'.$user->unique_id;
      $live_url = '';
      $islive = 0;
      $perminute = $user->perminute <= 0 ? '1.00' : number_format( $user->perminute, 2 );

      if( $user->picture ) {
        $user_picture = $user->picture;
      }

      // Check if user is live
      $is_live = LiveVideo::where([
        [ 'is_streaming', DEFAULT_TRUE ],
        [ 'status', 0 ],
        [ 'user_id', $user->id ],
        [ 'session_date', date("Y-m-d") ]
      ])->first();

      if( $is_live ) {

        $session_end_time = $is_live->session_date. ' ' .$is_live->end_time; // Session end time
        
        $current_time = date( "Y-m-d H:i:s" ); // Current time

        // If session time is not over then get user listing
        if( $current_time < $session_end_time ) {

          $live_url = route( 'user.payment_url', array( 'id' => $is_live->id, 'user_id' => $is_live->user_id ) );
          $islive = 1;

        } else {
          $model = LiveVideo::where( "id", $is_live->id )->update([
            'status' => DEFAULT_TRUE,
            'is_streaming' => 0
          ]);

          $live_url = '';
          $islive = 0;
        }
      }

      $users[] = array
      (
        'id' => $user->id,
        'name' => strtoupper( $user->name ),
        'picture' => $user_picture,
        'perminute' => $perminute,
        'islive' => $islive,
        'url' => $view_more_url,
        'live_url' => $live_url,
        'is_admin_verified' => $user->is_admin_verified
      );
    }

    // echo "<pre>";print_r($users);die;
    return response()->json([
      'error' => false,
      'all_users' => $users
    ]);
  }

  public function sortSessionByPrice( Request $request )
  {
    // Subscriber's timezone
    $user_timezone = Auth::user()->timezone;
    $sort_by = $request['sort_by'];
    $sort_type = $request['sort_type'] == 'low_to_high' ? SORT_ASC : SORT_DESC;
    $cooking_type = $request['cooking_type'];
    $category_id = '';
    $price_range = $request['price_range'];
    $min_price = 1;
    $max_price = LiveVideo::select('amount')->orderBy('amount', 'desc')->first()->amount;
    $user_ids = '';
    $selected_users = $user_ids != '' ? explode( ",", $user_ids ) : array();

    $temp = array();

    if( !empty( $price_range ) )
    {
      foreach( $price_range as $key => $value ) {
        $split_range = explode( "-", $value );
        $temp[$key]['min'] = $split_range[0];
        $temp[$key]['max'] = $split_range[1];
      }
      $min_price = $temp[0]['min'];
      $max_price = $temp[ max(array_keys($temp)) ]['max'];
    }

    // Get all users from database
    if( $max_price == '+' ) {
      $condition = [
        [ 'user_id', '!=', Auth::id() ],
        [ 'type', $cooking_type ],
        [ 'is_one_to_many', 1 ],
        [ 'is_invite_only', 0 ],
        [ 'amount', '>=', $min_price ]
      ];
      $session_list = $this->getSessionList( $condition, $user_timezone );
    } else {
      $condition = [
        [ 'user_id', '!=', Auth::id() ],
        [ 'type', $cooking_type ],
        [ 'is_one_to_many', 1 ],
        [ 'is_invite_only', 0 ],
        [ 'amount', '>=', $min_price ],
        [ 'amount', '<=', $max_price ],
      ];
      $session_list = $this->getSessionList( $condition, $user_timezone );
    }

    if( count( $session_list ) > 0 ) {

      $price = array();
      foreach( $session_list as $key => $row )
      {
        $price[$key] = $row['amount'];
      }

      array_multisort( $price, $sort_type, $session_list );

      return response()->json([
        'error' => false,
        'cooking_type' => $cooking_type,
        'session_list' => $session_list
      ]);

    } else {
      return response()->json([
        'error' => true,
        'cooking_type' => $cooking_type,
        'session_list' => array(),
        'message' => "No data found!"
      ]);
    }
  }

  /**
    * Clear all filters.
    * @created_by Jaypal Raj
  */
  public function clearFilters( Request $request )
  {
    $category_id = $request['category_id'];
    $user_ids = !empty( $request['user_ids'] ) ? $request['user_ids'] : '';
    $selected_users = $user_ids != '' ? explode( ",", $user_ids ) : array();

    // Get all users from database
    if( $category_id == 0 ) {

      $allusers = User::select('*')
      ->where([
        [ 'id', '!=', Auth::id() ],
        [ 'status', 1 ],
        [ 'is_active', 'Yes' ]
      ])
      ->whereIn( 'id', $selected_users )
      ->orderBy( 'name', 'ASC' )->get();

    } else {

      $allusers = User::select('*')
      ->where([
        [ 'id', '!=', Auth::id() ],
        [ 'status', 1 ],
        [ 'occupation', $category_id ],
        [ 'is_active', 'Yes' ]
      ])
      ->whereIn( 'id', $selected_users )
      ->orderBy( 'name', 'ASC' )
      ->get();
    }

    $users = array();

    foreach( $allusers as  $user ) {

      // Set default variables
      $user_picture = asset('uploads/placeholder.png');
      $view_more_url = url( 'user-card' ).'/'.$user->unique_id;
      $live_url = '';
      $islive = 0;
      $perminute = $user->perminute <= 0 ? '1.00' : number_format( $user->perminute, 2 );

      if( $user->picture ) {
        $user_picture = $user->picture;
      }

      // Check if user is live
      $is_live = LiveVideo::where([
        [ 'is_streaming', DEFAULT_TRUE ],
        [ 'status', 0 ],
        [ 'user_id', $user->id ],
        [ 'session_date', date("Y-m-d") ]
      ])->first();

      if( $is_live ) {

        $session_end_time = $is_live->session_date. ' ' .$is_live->end_time; // Session end time
        
        $current_time = date( "Y-m-d H:i:s" ); // Current time

        // If session time is not over then get user listing
        if( $current_time < $session_end_time ) {

          $live_url = route( 'user.payment_url', array( 'id' => $is_live->id, 'user_id' => $is_live->user_id ) );
          $islive = 1;

        } else {
          $model = LiveVideo::where( "id", $is_live->id )->update([
            'status' => DEFAULT_TRUE,
            'is_streaming' => 0
          ]);

          $live_url = '';
          $islive = 0;
        }
      }

      $users[] = array
      (
        'id' => $user->id,
        'name' => strtoupper( $user->name ),
        'picture' => $user_picture,
        'perminute' => $perminute,
        'islive' => $islive,
        'url' => $view_more_url,
        'live_url' => $live_url,
        'is_admin_verified' => $user->is_admin_verified
      );
    }

    $user_ids = count( $users ) > 0 ? implode( ",", array_column( $users , "id" ) ) : '';

    return response()->json([
      'error' => false,
      'user_ids' => $user_ids,
      'all_users' => $users      
    ]);
  }
}