<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Repositories\VideoTapeRepository as VideoRepo;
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
use App\PayPerView;
use App\Card;
use App\Subscription;
use App\Channel;
use App\VideoTape;
use App\VideoTapeImage;
use App\Repositories\CommonRepository as CommonRepo;
use App\ChannelSubscription;
use App\UserPayment;
use App\Category;
use App\VideoTapeTag;
use App\Tag;
use App\LiveVideo;
use App\Viewer;
use App\LiveVideoPayment;
use App\UserSubscription;
use App\UserSubscriptionPayment;
use App\StoreSessions;
use App\Occupation;
use App\State;
use App\City;
use App\Country;
use App\WaitList;
use Carbon\Carbon;
use DateTime;
use OpenTok\OpenTok;
use OpenTok\MediaMode;
use OpenTok\ArchiveMode;
use OpenTok\Role;
use OpenTok\Broadcast;
use OpenTok\Archive;
use OpenTok\Session;
use OpenTok\OutputMode;
use OpenTok\Layout;
use OpenTok\Exception\BroadcastDomainException;

class BroadcastController extends Controller {
  protected $UserAPI;
  protected $Paypal;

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

  // Developed By: Jaypal Raj
  // Store new live video data to database and initiate tokbox session and store session data
  public function initiateGroupSession( Request $request )
  {
    $publisher_id = \Auth::user()->id;

    $model = LiveVideo::where( 'user_id', $request->id )->where( 'status', 0 )->update( ['status'=>DEFAULT_TRUE] );
    $model = LiveVideo::where( 'user_id', $request->id )->where( 'status', DEFAULT_FALSE )->first();

    $storeSessions = StoreSessions::where( 'user_id', $publisher_id )
    ->where( 'session_status', 1 )
    ->update( ['session_status' => 0] );

    if( !$model ) {
      $model = new LiveVideo;
      $model->title = $request->title;
      $model->unique_id = $model->title;
      $model->channel_id = $request->channel_id;
      $model->user_id = $publisher_id;
      $model->virtual_id = md5(time());
      $model->type = $request->type ?$request->type : TYPE_PUBLIC;
      $model->payment_status = $request->payment_status;
      $model->browser_name = $request->browser ? $request->browser : '';
      $model->description = ($request->has('description')) ? $request->description : null;
      $model->amount = 0;
      if( $request->payment_status ) {
        $model->amount = ( $request->amount > 0 ) ? $request->amount : 1;
      }      
      $model->is_streaming = DEFAULT_TRUE;
      $model->snapshot = asset('images/live_stream.jpg');

      $start_time = date( "H:i:s" );
      $model->start_time = $start_time;
      $model->end_time = date( "H:i:s", strtotime( '+'.$request->liveMinutes.' minutes', strtotime( $start_time ) ) );
      $model->no_of_minutes = $request->liveMinutes;
      $model->status = DEFAULT_FALSE;
      $model->live_for_in_minute = $request->liveMinutes;
      $model->max_minutes_per_user = $request->liveMinutes;
      $val=($request->liveMinutes/$request->talkPerUser);
      $model->total_user_join = 3000;
      $model->created_at = date("Y-m-d H:i:s");
      $model->updated_at = date("Y-m-d H:i:s");
      $model->is_one_to_many = 1;
      $model->save();
    }

    //connect to TokBox
    $opentok = new OpenTok( $this->apiKey, $this->apiSecret );

    //create session
    $sessionOptions = array
    (
      'archiveMode' => ArchiveMode::MANUAL,
      'mediaMode' => MediaMode::ROUTED
    );

    $session = $opentok->createSession($sessionOptions);

    //Store this session_id in the database for later use
    $session_id = $session->getSessionId();

    //Generate a Token from just a session_id
    $token = $opentok->generateToken( $session_id, array( 'role' => Role::PUBLISHER, 'expireTime' => time()+( 7 * 24 * 60 * 60 ) ) );

    //store data in database
    $sessionStore = new StoreSessions();
    $sessionStore->live_video_id = $model->id;
    $sessionStore->user_id =$request->user_id;
    $sessionStore->session = $session_id;
    $sessionStore->session_status = 1;
    $sessionStore->save();

    $data['id'] = $model->unique_id;
    $data['c_id'] = $model->channel_id;
    $data['token'] = $token;
    $data['session_id'] = $session_id;

    return redirect( route( 'user.start_group_session', $data ) )->with( 'flash_success', tr('video_going_to_broadcast') );
  }

  public function startGroupSession( Request $request )
  {
    $model = LiveVideo::where( 'unique_id', $request->id )->where( 'status', '!=', DEFAULT_TRUE )->first();

    if( !$model ) {
      return back();
    }

    if( $model ) {
      if( Auth::check() ) {

        $userModel = User::find( Auth::user()->id );

        if( $model->user_id != $userModel->id ) {

          // Load Viewers model
          $viewer = Viewer::where( 'video_id', $model->id )->where( 'user_id', Auth::user()->id )->first();

          $new_user = 0;

          if(!$viewer) {
            $new_user = 1;
            $viewer = new Viewer;
            $viewer->video_id = $model->id;
            $viewer->user_id = Auth::user()->id;
          }
          $viewer->count = ($viewer->count) ? $viewer->count + 1 : 1;
          $viewer->save();

          if ($new_user) {
            if ($model) {
              Log::info("test");
              $model->viewer_cnt += 1;
              $model->save();
            }
          }
        }
      }

      //connect to TokBox
      $opentok = new OpenTok( $this->apiKey, $this->apiSecret );

      // session from database
      $session_id = StoreSessions::where( 'live_video_id', $model->id )->orderBy( 'id', 'desc' )->first()->session;

      //Generate a Token from just a session_id
      $token = $opentok->generateToken( $session_id, array( 'expireTime' => time()+( 7 * 24 * 60 * 60 ) ) );

      $data['id']=$model->unique_id;
      $data['c_id']=$model->channel_id;
      $data['token']=$token;
      $data['session_id']=$session_id;
      $data['wait_list_id']= $request->w_id;
      $data['user_name'] = $userModel->name;
      $data['user_email'] = $userModel->email;
      // echo "<pre>";print_r($data);die;

      return view( 'user.streaming.live-video-publisher', $data )->with('flash_success', tr('video_going_to_broadcast') );
    }
  }

  // Developed By: Jaypal Raj
  // Accept payment from subscribers joining for new broadcast and start opetok session of publisher
  public function groupSessionPayment(Request $request)
  {
    if( !Auth::check() ) {
      return redirect(route('user.login.form'));
    } else {

      $live_video_id = $request->video_id;
      $minutes = $request->minutes;
      $user = Auth::user();
      // echo "<pre>";print_r( $user->toArray() );die;

      //Get total live user count
      $getLiveCount = LiveVideo::where( 'id', $live_video_id )->first()->total_user_join;

      // Check if current user already in live queue
      $checkForUser = WaitList::where( 'live_video_id', $live_video_id )->where( 'live_video_viewer_id', $user->id )->count();

      if( $checkForUser == 1 ) {
        return back()->with('flash_error', "Video streaming already watched . . .");
        exit;
      }

      $coupon_code = '';
      $is_coupon_applied = COUPON_NOT_APPLIED;

      if( $user->card_id ) {

        $user_card = Card::find( Auth::user()->card_id );

        if( $user_card && $user_card->is_default ) {

          $video = LiveVideo::find( $live_video_id );

          if( $video && !$video->status && $video->is_streaming ) {

            // Get total amount to pay for session
            $total = $video->amount;

            // Get the key from settings table
            $stripe_secret_key = Setting::get('stripe_secret_key');

            $customer_id = $user_card->customer_id;

            //set api key
            \Stripe\Stripe::setApiKey($stripe_secret_key);

            try {
              $user_charge =  \Stripe\Charge::create(array(
                "amount" => $total * 100,
                "currency" => "usd",
                "customer" => $customer_id,
              ));

              $payment_id = $user_charge->id;
              $amount = $user_charge->amount/100;
              $paid_status = $user_charge->paid;

              if( $paid_status ) {
                $user_payment = new LiveVideoPayment;
                $user_payment->payment_id  = $payment_id;
                $user_payment->user_id = $video->user_id;
                $user_payment->live_video_viewer_id = Auth::user()->id;
                $user_payment->live_video_id = $video->id;
                $user_payment->status = PAID_STATUS;
                $user_payment->payment_mode = CARD;
                $user_payment->currency = Setting::get('currency');
                $user_payment->is_coupon_applied = $is_coupon_applied;
                $user_payment->amount = $amount;
                $user_payment->minutes = $minutes;

                // Commission Spilit
                $admin_commission = Setting::get('admin_commission')/100;
                $admin_amount = $amount * $admin_commission;
                // 0.2

                $user_amount = $amount - $admin_amount;
                // 2 -0.2=

                $user_payment->admin_amount = $admin_amount;
                $user_payment->user_amount = $user_amount;
                $user_payment->save();

                // Commission Spilit Completed
                if( $user = User::find( $user_payment->user_id ) ) {
                  $user->total_admin_amount = $user->total_admin_amount + $admin_amount;
                  $user->total_user_amount = $user->total_user_amount + $user_amount;
                  $user->remaining_amount = $user->remaining_amount + $user_amount;
                  $user->total_amount = $user->total_amount + $total;
                  $user->save();
                  add_to_redeem($user->id, $user_amount);
                }

                // configure live streaming queue
                $previous_user = 0;
                $start_time = date( "Y-m-d H:i:s" );
                $que_status = 0;

                //check cout of waitlist
                $checkQueueExists = WaitList::where( 'live_video_id', $video->id )->orderBy('id', 'desc')->get()->toArray();

                if( count( $checkQueueExists ) > 0 ) {
                  $previous_user = $checkQueueExists[0]['id'];
                  $newtimestamp = strtotime( $checkQueueExists[0]['start_time'].' + '.$checkQueueExists[0]['will_video_minute'].' minute +5 seconds');
                  $start_time = date( "Y-m-d H:i:s", $newtimestamp );
                  $que_status = 0;
                }

                //for store waiting userlist
                $waitList = new WaitList();
                $waitList->live_video_id = $video->id;
                $waitList->user_id = $video->user_id;
                $waitList->live_video_viewer_id = Auth::user()->id;
                $waitList->payment_id = $payment_id;
                $waitList->will_video_minute = $user_payment->minutes;
                $waitList->start_time = $start_time;
                $waitList->previous_user = $previous_user;
                $waitList->save();
                //status default is 0 so means not striming

                //waiting id store in session for security
                session(['waiting_list_id' => $waitList->id]);

                //check cout of waitlist
                $findWaitAll = WaitList::where( 'live_video_id', $video->id )
                ->count();

                //Start broadcasting for subscriber
                $data = array
                (
                  'id' => $video->unique_id,
                  'c_id' => $video->channel_id,
                  'w_id' => $waitList->id
                );

                return redirect( route( 'user.join_group_session', $data ) );
              } else {
                return back()->with('flash_error', Helper::get_error_message(903));
              }
            } catch (\Stripe\StripeInvalidRequestError $e) {
              Log::info(print_r($e,true));
              return back()->with('flash_error', Helper::get_error_message(903));
            }
          } else {
            return back()->with('flash_error', tr('no_live_video_found'));
          }
        } else {
          return back()->with('flash_error', tr('no_default_card_available'));
        }
      } else {
        return back()->with('flash_error', tr('no_default_card_available'));
      }
    }
  }

  public function joinGroupSession(Request $request)
  {
    $model = LiveVideo::where( 'unique_id', $request->id )
    ->where('status', '!=', DEFAULT_TRUE)
    ->first();

    if( !$model ) {
      return back();
    }

    //get sessioin id for security
    $value = session('waiting_list_id');

    if( $value != $request->w_id ) {
      abort(404, 'Unauthorized action.');
    }

    $waitList = WaitList::where( 'live_video_id', $model->id )
    ->where( 'live_video_viewer_id', Auth::user()->id )
    ->first();

    if( empty( $waitList ) ) {
      return redirect( route( 'user.dashboard' ) )->with( 'flash_error', tr('no_live_video_found') );
    }

    if( $waitList ) {
      if( $waitList->is_compleat == 1 ) {
        return redirect(route('user.dashboard'))->with('flash_error', tr('no_live_video_found'));
      }
    }

    if( $model ) {

      if( Auth::check() ) {
        $userModel = User::find(Auth::user()->id);

        if( $model->user_id != $userModel->id ) {

          // Load Viewers model
          $viewer = Viewer::where('video_id', $model->id)->where('user_id',Auth::user()->id)->first();

          $new_user = 0;

          if( !$viewer ) {
            $new_user = 1;
            $viewer = new Viewer;
            $viewer->video_id = $model->id;
            $viewer->user_id = Auth::user()->id;
          }
          $viewer->count = ($viewer->count) ? $viewer->count + 1 : 1;
          $viewer->save();

          if ($new_user) {
            if ($model) {
              $model->viewer_cnt += 1;
              $model->save();
            }
          }
        }
      }

      //connect to TokBox
      $opentok = new OpenTok($this->apiKey,$this->apiSecret);

      // session from database
      $session_id = StoreSessions::where( 'live_video_id', $model->id )->orderBy('id','desc')->first()->session;

      //Generate a Token from just a session_id
      $token = $opentok->generateToken( $session_id, array( 'expireTime' => time()+(7 * 24 * 60 * 60) ) );

      $data['id'] = $model->unique_id;
      $data['c_id'] = $model->channel_id;
      $data['token'] = $token;
      $data['session_id'] = $session_id;
      $data['wait_list_id'] = $request->w_id;
      $data['max_minutes_per_user'] = $model->max_minutes_per_user;
      $data['user_name'] = $userModel->name;
      $data['user_email'] = $userModel->email;

      return view( 'user.streaming.live-video-subscriber', $data )->with( 'flash_success', tr('video_going_to_broadcast') );
    }
  }
}