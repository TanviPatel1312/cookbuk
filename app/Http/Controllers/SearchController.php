<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Repositories\VideoTapeRepository as VideoRepo;
use App\Http\Requests;
use App\Helpers\Helper;
use App\Settings;
use App\User;
use App\LiveVideo;
use Auth;
use DB;
use Validator;
use View;
use Setting;
use Exception;
use Log;
use App\Occupation;
use App\Country;
use Carbon\Carbon;
use DateTime;
use App\Traits\CategoriesTrait;
use App\Traits\SessionTrait;
use Session;

class SearchController extends Controller {
  protected $UserAPI;
  protected $Paypal;
  use CategoriesTrait;
  use SessionTrait;

  public function __construct(UserApiController $API, Request $request)
  {
    $this->apiKey = Setting::get('tokbox_key');
    $this->apiSecret = Setting::get('tokbox_secret');    
    $this->UserAPI = $API;
  }

  public function search( Request $request )
  {
    $header_categories = $this->getHeaderCategories();

    $sort_by = 'name';
    $sort_type = 'ASC';
    $filter_type = $request->filter_type;
    $search_term = $request->search_term;
    $filter_ethnicity_input = $request->filter_ethnicity_input;
    $filter_location_input = $request->filter_location_input;
    $filter_cooking_type_input = $request->filter_cooking_type_input;

    $category_id = !empty( $filter_ethnicity_input ) ? $filter_ethnicity_input : 0;

    $temp = array();

    // Get all users from database
    if( $filter_type == 'custom' ) {
      $allusers = User::select('*')
      ->where([
        [ 'id', '!=', Auth::id() ],
        [ 'status', 1 ],
        [ 'is_active', 'Yes' ]
      ])
      ->whereRaw("name  like '%".$search_term."%' ")
      ->orderBy( $sort_by, $sort_type )
      ->get();
    } else if( $filter_type == 'location' ) {
      $allusers = User::select('*')
      ->where([
        [ 'id', '!=', Auth::id() ],
        [ 'status', 1 ],
        [ 'country', $filter_location_input ],
        [ 'is_active', 'Yes' ]
      ])
      ->orderBy( $sort_by, $sort_type )
      ->get();
    } else if( $filter_type == 'cooking_type' ) {
      
      // Subscriber's timezone
      $user_timezone = Auth::user()->timezone;

      $condition = [
        [ 'user_id', '!=', Auth::id() ],
        [ 'type', $filter_cooking_type_input ],
        [ 'is_one_to_many', 1 ],
        [ 'is_invite_only', 0 ]
      ];

      $session_list = $this->getSessionList( $condition, $user_timezone );

      if( count( $session_list ) > 0 ) {
        return view('frontend.cooking_search_result')
        ->with( 'cooking_type', $filter_cooking_type_input )
        ->with( 'session_list', $session_list );
      } else {
        Session::flash('err_message', 'No matching result found!');
        return redirect( route( 'user.dashboard' ) );           
      }

    }
     else {
      $allusers = User::select('*')
      ->where([
        [ 'id', '!=', Auth::id() ],
        [ 'status', 1 ],
        [ 'city', $filter_ethnicity_input ],
        [ 'is_active', 'Yes' ]
      ])
      ->orderBy( $sort_by, $sort_type )
      ->get();
    }

    $users = array();

    if( $allusers->count() > 0 ) {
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

      // echo "<pre>";print_r($users);die;
      return view('frontend.user.filter.index')
      ->with( 'all_users', $users )
      ->with( 'category_id', $category_id )
      ->with( 'categoryData', $categoryData )
      ->with( 'user_ids', $user_ids )
      ->with( 'header_categories', $header_categories );
    } else {
      Session::flash('err_message', 'No matching result found!');
      return redirect( route( 'user.dashboard' ) );
    }
  }
}