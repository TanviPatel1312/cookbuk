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
use Carbon\Carbon;
use DateTime;
use Mail;
use App\Traits\CategoriesTrait;

class ForgotPasswordController extends Controller {
  protected $Paypal;
  use CategoriesTrait;

  public function __construct(UserApiController $API, Request $request)
  {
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

  public function forgot_password(Request $request)
  {
    $email = $request->email;

    $user = User::where( 'email' , $email )->first();
    // echo "<pre>";print_r($user);die;

    if( empty( $user ) ) {

      $response_array = array
      (
        'error' => true,
        'message'=> 'The selected email is invalid!'
      );

      return response()->json( $response_array );

    } else {
      if( $user->login_by == 'manual' ) {
        $new_password = Helper::generate_password();
        $user->password = \Hash::make($new_password);

        $email_data = array();
        $to_name = ucwords( $user->name );
        $to_email = $user->email;
        $email_data['user_name']  = $user->name;
        $email_data['password'] = $new_password;
        $page = "emails.forgot-password";

        // $email_send = Helper::send_email( $page, $subject, $user->email, $email_data );
        // echo "<pre>";print_r($email_data);die;

        Mail::send( $page , $email_data, function($message) use ( $to_name, $to_email )
        {
          $subject = tr('user_forgot_email_title');
          $message->to( $to_email, $to_name )->subject( $subject );
          $message->from( envfile('MAIL_USERNAME'), 'Forgot Password' );
        });

        $response_array = array(
          'error' => false,
          'message' => Helper::get_message(106)
        );
        
        $user->save();

        return response()->json( $response_array );

      } else {

        $response_array = array
        (
          'error' => true,
          'error_messages' => tr('only_manual_can_access')
        );

        return response()->json( $response_array );
      }
    }

    $response = response()->json($response_array, 200);

    if( $response->success ) {
      return back()->with('flash_success', $response->message);
    } else {
      return back()->with('flash_error', $response->error_messages);
    }
  }

}