<?php

namespace App\Http\Controllers\Publisher;

use App\Http\Controllers\Controller;
use App\Timezone;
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
use App\LiveVideo;
use App\Viewer;
use App\LiveVideoPayment;
use OpenTok\OpenTok;
use OpenTok\MediaMode;
use OpenTok\ArchiveMode;
use OpenTok\Role;
use OpenTok\Archive;
use OpenTok\Session;
use OpenTok\OutputMode;
use App\StoreSessions;
use App\WaitList;
use Carbon\Carbon;
use DateTime;
use App\Traits\CategoriesTrait;
use App\Traits\SessionTrait;
use App\SessionWishlist;
use App\Occupation;
use App\Country;
use App\UserBlocked;
use App\IngredientCategories;
use App\IngredientSubCategories;
use App\LiveVideosIngredients;

class BroadcastController extends Controller {
    protected $Paypal;
    use CategoriesTrait;
    use SessionTrait;

    public function __construct(Request $request)
    {
        $this->apiKey = Setting::get('tokbox_key');
        $this->apiSecret = Setting::get('tokbox_secret');

        // Globally define the Timezone
        define( 'TIMEZONE', 'UTC' );

        // Set Timezone
        date_default_timezone_set( TIMEZONE );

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

    public function broadcast( Request $request )
    {
        // Check if user is alredy live and redirect him to live session
        $isHostLive = LiveVideo::where([
            [ 'user_id', Auth::id() ],
            [ 'is_one_to_many', 0 ]
        ])
            ->orderBy( 'id', 'DESC' )
            ->first();

        if( !empty( $isHostLive ) ) {

            $session_end_time = $isHostLive->session_date. ' ' .$isHostLive->end_time;

            $current_time = date( "Y-m-d H:i:s" );

            if( $current_time < $session_end_time ) {
                // Get session id
                $sessionData = StoreSessions::where([
                    [ 'live_video_id', $isHostLive->id ],
                    [ 'is_one_to_many', 0 ]
                ])->first();

                $livedata['id'] = $isHostLive->unique_id;
                $livedata['c_id'] = $isHostLive->channel_id;
                $livedata['token'] = $isHostLive->token;
                $livedata['session_id'] = $sessionData->session;

                \Session::flash('err_message', 'You already have live session going on!');
                return redirect( route( 'user.live_video.start_broadcasting_new', $livedata ) );
            } else {
                $model = LiveVideo::where([
                    [ 'user_id', Auth::id() ],
                    [ 'is_one_to_many', 0 ]
                ])->update([
                    'status' => DEFAULT_TRUE,
                    'is_streaming' => 0
                ]);
            }
        }

        // Check if user has verified stripe connect account
        if( Auth::user()->is_stripe_connected == 0 ) {
            \Session::flash('err_message', 'You must create a stripe connect account in order to receive payments from subscribers');
            return redirect( route( 'user.stripe.connect.page' ) );
        }

        if( Auth::user()->is_stripe_connected == 1 && Auth::user()->stripeAccountId != '' ) {
            try {
                // Get the key from settings table
                $stripe_secret_key = Setting::get('stripe_secret_key');

                //set api key
                \Stripe\Stripe::setApiKey( $stripe_secret_key );

                // Retrieve account details
                $account = \Stripe\Account::retrieve( Auth::user()->stripeAccountId );

                if( count( $account['requirements']['currently_due'] ) > 0 ) {
                    \Session::flash('err_message', 'You must complete KYC to use stripe connect account!');
                    return redirect( route( 'user.stripe.connect.page' ) );
                }

                $error_msg = '';
            } catch(\Stripe\Exception\CardException $e) {

                // Since it's a decline, \Stripe\Exception\CardException will be caught
                $error_msg = 'Message: ' . $e->getError()->message;
                \Session::flash('err_message', $error_msg );
                return back();
            } catch (\Stripe\Exception\RateLimitException $e) {

                // Too many requests made to the API too quickly
                $error_msg = 'Message: ' . $e->getError()->message;
                \Session::flash('err_message', $error_msg );
                return back();
            } catch (\Stripe\Exception\InvalidRequestException $e) {

                // Invalid parameters were supplied to Stripe's API
                $error_msg = 'Message: ' . $e->getError()->message;
                \Session::flash('err_message', $error_msg );
                return back();
            } catch (\Stripe\Exception\AuthenticationException $e) {

                // Authentication with Stripe's API failed
                // (maybe you changed API keys recently)
                $error_msg = 'Message: ' . $e->getError()->message;
                \Session::flash('err_message', $error_msg );
                return back();
            } catch (\Stripe\Exception\ApiConnectionException $e) {

                // Network communication with Stripe failed
                $error_msg = 'Message: ' . $e->getError()->message;
                \Session::flash('err_message', $error_msg );
                return back();
            } catch (\Stripe\Exception\ApiErrorException $e) {

                // Display a very generic error to the user, and maybe send
                // yourself an email
                $error_msg = 'Message: ' . $e->getError()->message;
                \Session::flash('err_message', $error_msg );
                return back();
            } catch (Exception $e) {
                // Something else happened, completely unrelated to Stripe
                $error_msg = 'Message: ' . $e->getError()->message;
                \Session::flash('err_message', $error_msg );
                return back();
            }
        }

        $this->request = $request;

        $liveMinutes = (int)$request['liveMinutes'];
        $talkPerUser = (int)$request['talkPerUser'];

        if( $talkPerUser > $liveMinutes ) {
            \Session::flash('err_message', 'Minuter per user can not exceed live minutes!');
            return back();
        }

        $request->request->add([
            'id' => \Auth::user()->id,
        ]);

        $validator = Validator::make( $request->all(), array
            (
                'title' => 'required',
                'amount' => 'numeric|min:0|not_in:0',
                'payment_status'=>'required',
                'liveMinutes' => 'required|numeric|min:0|not_in:0',
                'talkPerUser' => 'required|numeric|min:0|not_in:0',
                'description'=>'required',
                'user_id'=>'required|exists:users,id'
            )
        );

        if( $validator->fails() ) {
            $error_messages = implode(',', $validator->messages()->all());
            $response_array = ['success' => false , 'error_messages' => $error_messages , 'error_code' => 001];
        }

        $model = LiveVideo::where([
            [ 'user_id', $request->id ],
            [ 'status', DEFAULT_FALSE ],
            [ 'is_one_to_many', 0 ]
        ])->first();

        // Is chat only or video session
        $is_chat_only = 0;

        if( isset( $request->is_chat_only ) || !empty( $request->is_chat_only ) ) {
            $is_chat_only = 1;
        }

        if( !$model ) {
            $model = $this->addLiveData( $is_chat_only );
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
        $token = $opentok->generateToken( $session_id, array( 'data' => 'host_name:'.Auth::user()->name, 'expireTime' => time()+( $liveMinutes * 60) ) );

        // Save token to database
        $model->token = $token;
        $model->save();

        $data['id'] = $model->unique_id;
        $data['c_id'] = $model->channel_id;
        $data['token'] = $token;
        $data['session_id'] = $session_id;

        //store data in database
        $sessionStore = new StoreSessions();
        $sessionStore->live_video_id = $model->id;
        $sessionStore->user_id =$request->user_id;
        $sessionStore->session = $session_id;
        $sessionStore->session_status = 1;
        $sessionStore->save();

        return redirect( route( 'user.live_video.start_broadcasting_new', $data ) )->with( 'flash_success', tr('video_going_to_broadcast') );
    }

    //add live stream data
    public function addLiveData( $is_chat_only )
    {
        $model = new LiveVideo;

        $model->title = $this->request->title;
        $model->unique_id =   $model->title;
        $model->channel_id = $this->request->channel_id;
        $model->user_id = $this->request->user_id;
        $model->virtual_id = md5(time());
        $model->type = $this->request->type ? $this->request->type : TYPE_PUBLIC;
        $model->payment_status = $this->request->payment_status;
        $model->browser_name = $this->request->browser ? $this->request->browser : '';
        $model->description = ( $this->request->has('description') ) ? $this->request->description : null;
        $model->amount = 0;
        if( $this->request->payment_status ) {
            $model->amount = ( $this->request->amount > 0 ) ? $this->request->amount : 1;
        }
        $model->is_streaming = DEFAULT_TRUE;
        $model->snapshot = asset('images/live_stream.jpg');

        $start_time = date( "H:i:s" );
        $model->start_time = $start_time;
        $model->session_date = date( "Y-m-d" );
        $model->end_time = date( "H:i:s", strtotime( '+'.$this->request->liveMinutes.' minutes', strtotime( $start_time ) ) );
        $model->no_of_minutes = $this->request->liveMinutes;
        $model->status = DEFAULT_FALSE;
        $model->live_for_in_minute = $this->request->liveMinutes;
        $model->max_minutes_per_user = $this->request->talkPerUser;
        $val = ( $this->request->liveMinutes/$this->request->talkPerUser );
        $model->total_user_join = round($val);
        $model->created_at = date("Y-m-d H:i:s");
        $model->updated_at = date("Y-m-d H:i:s");
        $model->is_one_to_many = 0;
        $model->is_chat_only = $is_chat_only;
        $model->save();

        return $model;
    }

    // Publisher going live
    public function broadcasting(Request $request)
    {
        $model = LiveVideo::where([
            [ 'unique_id', $request->id ],
            [ 'is_one_to_many', 0 ]
        ])->first();

        if( !$model ) {
            return back();
        }

        if( $model ) {
            if( Auth::check() ) {
                $userModel = User::find( Auth::user()->id );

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

                    $viewer->count = ( $viewer->count ) ? $viewer->count + 1 : 1;
                    $viewer->save();

                    if( $new_user ) {
                        if( $model ) {
                            $model->viewer_cnt += 1;
                            $model->save();
                        }
                    }
                }
            }

            //connect to TokBox
            $opentok = new OpenTok( $this->apiKey, $this->apiSecret );

            // session from database
            $session_id = $request->session_id;

            //Get token created above
            $token = $request->token;

            // Get Name of Host
            $host = User::where( "id", $model->user_id )->first();

            // Get session end time and convert it to client's timezone
            $session_end_time = $model->session_date." ".$model->end_time;
            $user_session_end_time = $this->convertDateToUserTimezone( $session_end_time, Auth::user()->timezone );

            $data['id'] = $model->unique_id;
            $data['c_id'] = $model->channel_id;
            $data['token'] = $token;
            $data['session_id'] = $session_id;
            $data['wait_list_id'] = $request->w_id;
            $data['publisher_minutes'] = $model->live_for_in_minute;
            $data['session_end_time'] = $user_session_end_time;
            $data['host_name'] = ucwords( $host->name );
            $data['tokbox_key'] = $this->apiKey;
            $data['session_title'] = ucwords( $model->title );
            $data['user_unique_id'] = $host->unique_id;
            $data['user_name'] = ucwords( $host->name );
            $data['user_img'] = $host->picture != '' ? $host->picture : asset('placeholder.png');

            if( $model->is_chat_only == 0 ) {
                return view('user.videos.live-video-publisher',$data)->with('flash_success', tr('video_going_to_broadcast'));
            } else {
                return view('frontend.chat.chat_publisher',$data)->with('flash_success', tr('video_going_to_broadcast'));
            }
        }
    }

    // Disconnect publisher session
    public function publisherSessionOver( Request $request )
    {
        $model = LiveVideo::where([
            [ 'unique_id', $request->unique_id ],
            [ 'is_one_to_many', 0 ]
        ])->first();

        $model->status = 1;
        $model->is_streaming = 0;
        $model->save();

        // Disconnect session
        $storeSessions = StoreSessions::where([
            [ 'user_id', $model->user_id ],
            [ 'session_status', 1 ],
            [ 'is_one_to_many', 0 ]
        ])->update( [ 'session_status' => 0 ]);

        return response()->json([
            'error' => false,
            'message' => "Publisher has been disconnected!"
        ]);
    }

    // Get publisher amount setup data and open go live popup modal
    public function publisherSetupData()
    {
        $user = User::select('id','perminute','max_minpersession')->where( 'id', Auth::id() )->get()->toArray();

        if( count( $user ) == 1 ) {
            return response()->json([
                'error' => false,
                'data' => $user[0]
            ]);
        } else {
            return response()->json([
                'error' => true,
                'data' => array(),
                'message' => 'User not found!'
            ]);
        }
    }

    // Get attendee list of waiting for chat session
    public function getAttendeeWaitingChatSession( $unique_id )
    {
        $session = LiveVideo::select("id")->where([
            [ "unique_id", $unique_id ],
            [ "is_chat_only", 1 ],
            [ "is_one_to_many", 0 ],
        ])->first();

        $attendees = WaitList::where([
            [ "live_video_id", $session->id ],
            [ "que_status", 0 ],
            [ "is_compleat", 0 ],
            [ "ad_complete", 0 ],
            [ "is_one_to_many", 0 ]
        ])->get()
            ->map( function($item) {

                // Get subscriber details
                $subscriber = User::find(  $item->live_video_viewer_id );
                $item->subscriber_id = $subscriber->id;
                $item->subscriber_unique_id = $subscriber->unique_id;
                $item->subscriber_name = ucwords( $subscriber->name );
                $item->subscriber_picture = $subscriber->picture != '' ? $subscriber->picture : asset("placeholder.png");
                $item->subscriber_email = $subscriber->email;
                $item->is_admin_verified = $subscriber->is_admin_verified;

                // Check if host has blocked this user
                $item->user_blocked = UserBlocked::where([
                    [ 'user_id', Auth::id() ],
                    [ 'blocked_user_id', $subscriber->id ]
                ])->get()->count();

                return $item;
            })
            ->toArray();

        return response()->json([
            'error' => false,
            'data' => $attendees
        ]);
    }

    // Get attendee currently live for chat session
    public function getLiveAttendeeById( Request $request )
    {
        $wait_id = $request->wait_id;

        $attendee = WaitList::where("id", $wait_id )
            ->get()
            ->map( function($item) {

                // Get subscriber details
                $subscriber = User::find(  $item->live_video_viewer_id );
                $item->subscriber_id = $subscriber->id;
                $item->subscriber_unique_id = $subscriber->unique_id;
                $item->subscriber_name = ucwords( $subscriber->name );
                $item->subscriber_picture = $subscriber->picture != '' ? $subscriber->picture : asset("placeholder.png");
                $item->subscriber_email = $subscriber->email;
                $item->is_admin_verified = $subscriber->is_admin_verified;

                $subscriber_sess_end = date( "m/d/Y H:i:s", strtotime( "+".$item->will_video_minute." minutes",  strtotime( $item->start_time ) ) );

                $item->subscriber_sess_end = $this->convertDateToUserTimezone( $subscriber_sess_end, Auth::user()->timezone );

                // Check if host has blocked this user
                $item->user_blocked = UserBlocked::where([
                    [ 'user_id', Auth::id() ],
                    [ 'blocked_user_id', $subscriber->id ]
                ])->get()->count();

                return $item;
            })
            ->toArray();

        return response()->json([
            'error' => false,
            'data' => $attendee[0]
        ]);
    }

    /*********************cook session*********************/

    // Open cook session calendar page
    public function createGroupSession()
    {
        $header_categories = $this->getHeaderCategories();

        // Get all cook session data if exists
        $grp_session = LiveVideo::where([
            [ 'user_id', Auth::id() ],
            [ 'is_one_to_many', 1 ]
        ])
            ->orderBy( 'session_date', 'ASC' )
            ->get()->toArray();
        $timezones = Timezone::orderBy( 'id', 'ASC' )->get()->toArray();
        $user_timezone=getIpTimezone();
        $temp = array();

        if( count( $grp_session ) > 0 ) {
            $all_dates = array_unique( array_column( $grp_session, 'session_date' ) );

            $cnt = 0;
            foreach( $all_dates as $key => $value ) {

                // Get count of records for given date
                $get_count = $this->search( $grp_session, 'session_date', $value );

                $temp[$cnt] = array
                (
                    "id" => $cnt,
                    "title" => "+".count( $get_count ),
                    "start" => $value,
                    "url" => route('user.group_session.publisher.list')
                );

                $cnt++;
            }
        }

        return view('frontend.session.publisher.create_session')
            ->with( 'session_array', $temp )
            ->with( 'header_categories', $header_categories )
            ->with( 'timezones', $timezones )
            ->with( 'userTimezone', $user_timezone );
    }

    // Save cook session
    public function saveGroupSession( Request $request )
    {
        // echo "<pre>";print_r( $request->all() );die;
        // Check if user has verified stripe connect account
        if( Auth::user()->is_stripe_connected == 0 ) {
            return response()->json([
                'error' => true,
                'stripe_connect_url' => route( 'user.stripe.connect.page' ),
                'message' => "You must create a stripe connect account in order to receive payments from subscribers"
            ]);
            // return redirect(  );
        }

        try {
            // Get the key from settings table
            $stripe_secret_key = Setting::get('stripe_secret_key');

            //set api key
            \Stripe\Stripe::setApiKey( $stripe_secret_key );

            // Retrieve account details
            $account = \Stripe\Account::retrieve( Auth::user()->stripeAccountId );

            if( count( $account['requirements']['currently_due'] ) > 0 ) {
                return response()->json([
                    'error' => true,
                    'message' => ucfirst( $user->name )." must update KYC for stripe connect account in order to receive payments from subscribers"
                ]);
                exit;
            }

            $error_msg = '';

        } catch(\Stripe\Exception\CardException $e) {

            $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
            return response()->json([
                'error' => true,
                'message' => $error_msg
            ]);
            exit;

        } catch (\Stripe\Exception\RateLimitException $e) {

            $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
            return response()->json([
                'error' => true,
                'message' => $error_msg
            ]);
            exit;

        } catch (\Stripe\Exception\InvalidRequestException $e) {

            $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
            return response()->json([
                'error' => true,
                'message' => $error_msg
            ]);
            exit;

        } catch (\Stripe\Exception\AuthenticationException $e) {

            $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
            return response()->json([
                'error' => true,
                'message' => $error_msg
            ]);
            exit;

        } catch (\Stripe\Exception\ApiConnectionException $e) {

            $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
            return response()->json([
                'error' => true,
                'message' => $error_msg
            ]);
            exit;

        } catch (\Stripe\Exception\ApiErrorException $e) {

            $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
            return response()->json([
                'error' => true,
                'message' => $error_msg
            ]);
            exit;

        } catch (Exception $e) {
            // Something else happened, completely unrelated to Stripe
            $error_msg = 'Message: ' . $e->getMessage();
            return response()->json([
                'error' => true,
                'message' => $error_msg
            ]);
            exit;
        }

        try {

            $ingredients = isset( $request['ingredients'] ) ? $request['ingredients'] : array();

            if( count( $ingredients ) == 0 ) {
                return response()->json([
                    'error' => true,
                    'message' => "You must select ingredients to create cook session!"
                ]);
                exit;
            }

            date_default_timezone_set( $request->select_timezone );

            $start_time = date( "H:i:s", strtotime( $request->start_time ) );
            $end_time = date( "H:i:s", strtotime( $request->end_time ) );

            // check if session date if future or not
            $session_start_time = date( "Y-m-d H:i:s", strtotime( $request->session_date." ".$start_time ) );
            $current_time = date( "Y-m-d H:i:s" );

            if( $session_start_time < $current_time ) {
                return response()->json([
                    'error' => true,
                    'message' => "You can not add session for past time!"
                ]);
            }

            // Check if duplicate
            $checkDuplicate = LiveVideo::where([
                [ 'title', $request->title ],
                [ 'user_id', $request->publisher_id ],
                [ 'session_type', $request->session_type ],
                [ 'amount', $request->amount ],
                [ 'start_time', $start_time ],
                [ 'end_time', $end_time ],
                [ 'session_date', $request->session_date ],
                [ 'is_one_to_many', 1 ]
            ])->get()->toArray();

            if( count( $checkDuplicate ) == 1 ) {
                return response()->json([
                    'error' => true,
                    'message' => "Record with same data already exists!"
                ]);
            }

            DB::beginTransaction();

            $model = new LiveVideo;

            $unique_id = $this->getRandomUniqueID(20);

            $model->type = $request->type;
            $model->title = $request->title;
            $model->unique_id = $unique_id;
            $model->channel_id = $request->channel_id;
            $model->user_id = $request->publisher_id;
            $model->virtual_id = md5(time());
            $model->type = $request->type ? $request->type : TYPE_PUBLIC;
            $model->payment_status = $request->payment_status;
            $model->browser_name = $request->browser ? $request->browser : '';
            $model->description = ( $request->has('description') ) ? $request->description : '';
            $model->session_type = $request->session_type;
            $model->amount = $request->amount;
            $model->is_streaming = DEFAULT_FALSE;
            $model->session_date = $request->session_date;
            $model->start_time = $start_time;
            $model->end_time = $end_time;
            $model->timezone = $request->select_timezone;
            // get total live minutes
            $total_minutes = $this->getTimeDiffInMinutes( $start_time, $end_time );

            if( $total_minutes <= 0 ) {
                return response()->json([
                    'error' => true,
                    'message' => "End time cannot be same or less than the start time"
                ]);
            }

            $model->no_of_minutes = $total_minutes;
            $model->status = DEFAULT_FALSE;
            $model->live_for_in_minute = $total_minutes;
            $model->max_minutes_per_user = $total_minutes;
            $model->total_user_join = $request->total_user_join;
            $model->created_at = date("Y-m-d H:i:s");
            $model->updated_at = date("Y-m-d H:i:s");
            $model->is_one_to_many = 1;
            $model->adult_session = $request->adult_session;
            
            if( isset( $request['is_invite_only'] ) || !empty( $request['is_invite_only'] ) ) {
                $model->is_invite_only = $request['is_invite_only'];
            }

            if( $request->hasFile('video_url') )
            {
                $file = $request->file('video_url');
                $fileName = 'trail-vid-'.time().'.'.$file->getClientOriginalExtension();

                // Set event trailer base path
                $trailor_base_path = "/uploads/events/trailor/";

                // Event trailer full path
                $trailor_full_path = public_path().$trailor_base_path;

                $file->move( $trailor_full_path, $fileName );

                $trailor_original_path =  Helper::web_url().$trailor_base_path.$fileName;

                $model->video_url = $trailor_original_path;
            }

            if( $request->hasFile('snapshot') ) {
                $file = $request->file('snapshot');
                $fileName = 'snapshot-'.time().'.'.$file->getClientOriginalExtension();

                // Set snapshot base path
                $snapshot_base_path = "/uploads/events/images/";

                // Snapshot full path
                $snapshot_full_path = public_path().$snapshot_base_path;

                $file->move( $snapshot_full_path, $fileName );

                $snapshot_original_path =  Helper::web_url().$snapshot_base_path.$fileName;

                $model->snapshot = $snapshot_original_path;
            }

            $model->cooking_time = $request['cooking_time'];
            $model->supplies = $request['supplies'];

            $moreIngredients = array_filter( $request->addmore );
            // echo "<pre>";print_r( $moreIngredients );die;
            if( count( $moreIngredients ) > 0 ) {
                $model->ingredients = implode( "," , $moreIngredients );
            }

            if( $model->save() ) {

                $cook_sess_id = $model->id;

                foreach ($request['ingredients'] as $key => $value) {
                    $save_ing = new LiveVideosIngredients();
                    $save_ing->live_video_id = $cook_sess_id;
                    $save_ing->ingredient_id = $value;
                    $save_ing->save();
                }

                DB::commit();

                $getData = LiveVideo::find( $model->id )->toArray();

                return response()->json([
                    'error' => false,
                    'data' => $getData,
                    'message' => "Cook session created successfully"
                ]);
            } else {
                return response()->json([
                    'error' => true,
                    'message' => "Something went wrong, Please try again!"
                ]);
            }

        } catch( \Exception $e ) {

            DB::rollBack();

            $timestamp = Carbon::now()->timestamp;
            \Log::emergency("Error Code: ".$timestamp. " File:" . $e->getFile() . " Line:" . $e->getLine() . " Message:" . $e->getMessage());

            return response()->json([
                'error'   => true,
                'message' => 'Something went wrong, Error Code:'.$timestamp,
            ]);
        }
    }

    // redirect to Cook session waiting page publisher
    public function waitingGSPublisher( $unique_id )
    {
        $header_categories = $this->getHeaderCategories();
        $user_timezone=getIpTimezone();
        // Get all Cook session data if exists
        $grp_session = LiveVideo::select('id','unique_id','session_date','start_time','end_time','timezone')->where( 'unique_id', $unique_id )->get()->toArray();

        /*$session_start_time = date("m/d/Y", strtotime( $grp_session[0]['session_date'] ) )." ".$grp_session[0]['start_time'];
        $session_end_time = date("m/d/Y", strtotime( $grp_session[0]['session_date'] ) )." ".$grp_session[0]['end_time'];*/
        $old_session_start_time = date("m/d/Y", strtotime( $grp_session[0]['session_date'] ) )." ".$grp_session[0]['start_time'];
        $session_timezone=$grp_session[0]['timezone'];
        $session_start_time = date( "Y-m-d H:i:s", strtotime( $grp_session[0]['session_date']." ".$grp_session[0]['start_time'] ) );
        $session_end_time = date( "Y-m-d H:i:s", strtotime( $grp_session[0]['session_date']." ".$grp_session[0]['end_time'] ) );
        $new_session_start_time=Carbon::createFromFormat('Y-m-d H:i:s', $session_start_time, $session_timezone)
            ->setTimezone($user_timezone)->format('m/d/Y H:i:s');
        $new_session_end_time=Carbon::createFromFormat('Y-m-d H:i:s', $session_end_time, $session_timezone)
            ->setTimezone($user_timezone)->format('m/d/Y H:i:s');
        return view('frontend.session.publisher.full_screen_countdown_publisher')
            ->with( 'session_start_time', $new_session_start_time )
            ->with( 'session_end_time', $new_session_end_time )
            ->with( 'session_timezone', $session_timezone )
            ->with( 'user_timezone', $user_timezone )
            ->with( 'grp_session', $grp_session[0] )
            ->with( 'header_categories', $header_categories );
    }

    // List Cook session
    public function listGroupSession( Request $request )
    {
        //$user_timezone = Auth::user()->timezone;
        $user_timezone=getIpTimezone();
        //dd($user_timezone);

        //dd($user_timezone);
        $timezones = Timezone::orderBy( 'id', 'ASC' )->get()->toArray();
        try {
            $header_categories = $this->getHeaderCategories();

            $condition = array
            (
                'user_id' => Auth::id(),
                'is_one_to_many' => 1
            );

            // Get all Cook session data if exists
            $session_list = $this->getSessionList( $condition, $user_timezone );
            return view( 'frontend.session/publisher.session_list' )
                ->with( 'session_list', $session_list )
                ->with( 'user_timezone', $user_timezone )
                ->with( 'timezones', $timezones )
                ->with( 'header_categories', $header_categories );

        } catch( \Exception $e ) {

            DB::rollBack();

            $timestamp = Carbon::now()->timestamp;
            \Log::emergency("Error Code: ".$timestamp. " File:" . $e->getFile() . " Line:" . $e->getLine() . " Message:" . $e->getMessage());

            return response()->json([
                'error'   => true,
                'message' => 'Something went wrong, Error Code:'.$timestamp,
            ]);
        }
    }

    // fetch video details and render Edit popup modal
    public function editGroupSession( $id )
    {
        $session = LiveVideo::find( $id );
        $start_time = date( "h:i A", strtotime( $session->start_time ) );
        $end_time = date( "h:i A", strtotime( $session->end_time ) );

        if( !empty( $session ) ) {
            return response()->json([
                'error' => false,
                'data' => $session->toArray(),
                'start_time' => $start_time,
                'end_time' => $end_time
            ]);
        } else {
            return response()->json([
                'error' => true,
                'data' => Array(),
                'message' => 'Session data does not exists!'
            ]);
        }
    }

    // Update Cook session
    public function updateGroupSession( Request $request )
    {
        // Check if user has verified stripe connect account
        if( Auth::user()->is_stripe_connected == 0 ) {
            return response()->json([
                'error' => true,
                'stripe_connect_url' => route( 'user.stripe.connect.page' ),
                'message' => "You must create a stripe connect account in order to receive payments from subscribers"
            ]);
        }

        try {
            // Get the key from settings table
            $stripe_secret_key = Setting::get('stripe_secret_key');

            //set api key
            \Stripe\Stripe::setApiKey( $stripe_secret_key );

            // Retrieve account details
            $account = \Stripe\Account::retrieve( Auth::user()->stripeAccountId );

            if( count( $account['requirements']['currently_due'] ) > 0 ) {
                return response()->json([
                    'error' => true,
                    'message' => ucfirst( $user->name )." must update KYC for stripe connect account in order to receive payments from subscribers"
                ]);
                exit;
            }

            $error_msg = '';

        } catch(\Stripe\Exception\CardException $e) {

            $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
            return response()->json([
                'error' => true,
                'message' => $error_msg
            ]);
            exit;

        } catch (\Stripe\Exception\RateLimitException $e) {

            $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
            return response()->json([
                'error' => true,
                'message' => $error_msg
            ]);
            exit;

        } catch (\Stripe\Exception\InvalidRequestException $e) {

            $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
            return response()->json([
                'error' => true,
                'message' => $error_msg
            ]);
            exit;

        } catch (\Stripe\Exception\AuthenticationException $e) {

            $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
            return response()->json([
                'error' => true,
                'message' => $error_msg
            ]);
            exit;

        } catch (\Stripe\Exception\ApiConnectionException $e) {

            $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
            return response()->json([
                'error' => true,
                'message' => $error_msg
            ]);
            exit;

        } catch (\Stripe\Exception\ApiErrorException $e) {

            $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
            return response()->json([
                'error' => true,
                'message' => $error_msg
            ]);
            exit;

        } catch (Exception $e) {
            // Something else happened, completely unrelated to Stripe
            $error_msg = 'Message: ' . $e->getMessage();
            return response()->json([
                'error' => true,
                'message' => $error_msg
            ]);
            exit;
        }

        try {

            $start_time = date( "H:i:s", strtotime( $request->start_time ) );
            $end_time = date( "H:i:s", strtotime( $request->end_time ) );

            // Check if duplicate
            $checkDuplicate = LiveVideo::where([
                [ 'id', '!=', $request->id ],
                [ 'title', $request->title ],
                [ 'user_id', $request->publisher_id ],
                [ 'session_type', $request->session_type1 ],
                [ 'amount', $request->amount ],
                [ 'start_time', $start_time ],
                [ 'end_time', $end_time ],
                [ 'session_date', $request->session_date ],
                [ 'is_one_to_many', 1 ]
            ])->get()->toArray();

            if( count( $checkDuplicate ) == 1 ) {
                return response()->json([
                    'error' => true,
                    'message' => "Record with same data already exists!"
                ]);
            }

            DB::beginTransaction();

            $model = LiveVideo::find( $request->id );

            $model->title = $request->title;
            $model->description = ( $request->has('description') ) ? $request->description : '';
            $model->session_type = $request->session_type1;
            $model->amount = $request->amount;
            $model->session_date = $request->session_date;
            $model->start_time = $start_time;
            $model->end_time = $end_time;
            $model->timezone = $request->select_timezone;
            // get total live minutes
            $total_minutes = $this->getTimeDiffInMinutes( $start_time, $end_time );

            if( $total_minutes <= 0 ) {
                return response()->json([
                    'error' => true,
                    'message' => "End time cannot be same or less than the start time"
                ]);
            }

            $model->no_of_minutes = $total_minutes;
            $model->live_for_in_minute = $total_minutes;
            $model->max_minutes_per_user = $total_minutes;
            $model->total_user_join = $request->total_user_join;
            $model->updated_at = date("Y-m-d H:i:s");
            $model->adult_session = $request->adult_session;
            // Set ad base path
            $trailor_base_path = "/uploads/events/trailor/";

            if( $request->hasFile('video_url') ) {

                // delete old trailor video if exists
                if( !empty( $model->video_url ) ) {
                    Helper::delete_picture( $model->video_url, $trailor_base_path );
                }

                $file = $request->file('video_url');
                $fileName = 'trail-vid-'.time().'.'.$file->getClientOriginalExtension();

                // Set event trailer base path
                $trailor_base_path = "/uploads/events/trailor/";

                // Event trailer full path
                $trailor_full_path = public_path().$trailor_base_path;

                $file->move( $trailor_full_path, $fileName );

                $trailor_original_path =  Helper::web_url().$trailor_base_path.$fileName;

                $model->video_url = $trailor_original_path;
            }

            if( isset( $request['is_invite_only'] ) || !empty( $request['is_invite_only'] ) ) {
                $model->is_invite_only = 1;
            } else {
                $model->is_invite_only = 0;
            }

            if( $request['cooking_time'] != '' ) {
                $model->cooking_time = $request['cooking_time'];
            }

            if( $request['cooking_type'] != '' ) {
                $model->type = $request['cooking_type'];
            }

            if( $request['supplies'] != '' ) {
                $model->supplies = $request['supplies'];
            }

            // Set snapshot base path
            $snapshot_base_path = "/uploads/events/images/";

            if( $request->hasFile('snapshot_edit') ) {
                // delete old snapshot if exists
                if( !empty( $model->snapshot ) ) {
                    Helper::delete_picture( $model->snapshot, $snapshot_base_path );
                }

                $file = $request->file('snapshot_edit');
                $fileName = 'snapshot-'.time().'.'.$file->getClientOriginalExtension();

                // Snapshot full path
                $snapshot_full_path = public_path().$snapshot_base_path;

                $file->move( $snapshot_full_path, $fileName );

                $snapshot_original_path =  Helper::web_url().$snapshot_base_path.$fileName;

                $model->snapshot = $snapshot_original_path;
            }

            if( $model->save() ) {
                DB::commit();

                $condition = array
                (
                    'user_id' => Auth::id(),
                    'is_one_to_many' => 1
                );

                // Get all Cook session data if exists
                $session_list = $this->getSessionList( $condition, $request->timezone );

                return response()->json([
                    'error' => false,
                    'data' => $session_list,
                    'message' => 'Session updated successfully'
                ]);
            } else {
                return response()->json([
                    'error' => true,
                    'message' => "Something went wrong, Please try again!"
                ]);
            }

        } catch( \Exception $e ) {

            DB::rollBack();

            $timestamp = Carbon::now()->timestamp;
            \Log::emergency("Error Code: ".$timestamp. " File:" . $e->getFile() . " Line:" . $e->getLine() . " Message:" . $e->getMessage());

            return response()->json([
                'error'   => true,
                'message' => 'Something went wrong, Error Code:'.$timestamp,
            ]);
        }
    }

    // Delete Cook session
    public function deleteGroupSession( $id, Request $request )
    {
        $timezone = $request->timezone;

        $session = LiveVideo::find( $id );

        if( !empty( $session ) ) {

            if( $session->delete() ) {

                $condition = array
                (
                    'user_id' => Auth::id(),
                    'is_one_to_many' => 1
                );

                // Get all Cook session data if exists
                $session_list = $this->getSessionList( $condition, $timezone );

                return response()->json([
                    'error' => false,
                    'data' => $session_list,
                    'message' => 'Session deleted successfully'
                ]);
            } else {
                return response()->json([
                    'error' => true,
                    'data' => Array(),
                    'message' => 'Something went wrong!'
                ]);
            }

        } else {
            return response()->json([
                'error' => true,
                'data' => Array(),
                'message' => 'Session data does not exists!'
            ]);
        }
    }

    // Create session and tokbox token to start session
    public function initiateGroupSession( Request $request )
    {
        $model = LiveVideo::where([
            [ 'unique_id', $request->unique_id ],
            [ 'is_one_to_many', 1 ]
        ])->first();

        if( !$model ) {
            return response()->json([
                'error' => true,
                'message' => 'Session does not exists!'
            ]);
            exit;
        }

        if( $model ) {

            // Check if session is ended
            if( $model->status == 1 ) {
                return response()->json([
                    'error' => true,
                    'message' => 'Session ended!'
                ]);
                exit;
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
            $token = $opentok->generateToken( $session_id, array( 'data' => 'role:main_host,wait_id:0', 'role' => Role::MODERATOR, 'expireTime' => time()+( $model->no_of_minutes * 60 ) ) );

            // check streaming status to live
            $model->is_streaming = 1;
            $model->token = $token;
            $model->save();

            // Check if session already exists
            $checkSession = StoreSessions::where( "live_video_id", $model->id )->first();

            if( !$checkSession ) {
                //store data in database
                $sessionStore = new StoreSessions();
                $sessionStore->live_video_id = $model->id;
                $sessionStore->user_id = $model->user_id;
                $sessionStore->session = $session_id;
                $sessionStore->session_status = 1;
                $sessionStore->is_one_to_many = 1;
                $sessionStore->save();
            } else {
                $sessionStore = StoreSessions::find( $checkSession->id );
                $sessionStore->session = $session_id;
                $sessionStore->save();
            }

            $data = array
            (
                'unique_id' => $model->unique_id,
                'token' => $token,
                'session_id' => $session_id,
                'tokbox_key' => $this->apiKey
            );

            $data = json_encode( $data );

            return Response()->json([
                'error' => false,
                'data' => $data
            ]);
        }
    }

    // Redirect to chat room page once session is initiatetd
    public function startGroupSession( Request $request )
    {
        $data['token'] = $request->token;
        $data['unique_id'] = $request->unique_id;
        $data['session_id'] = $request->session_id;
        $data['tokbox_key'] = $request->tokbox_key;
        $data['session_end_time'] = $request->session_end_time;
        $model = LiveVideo::where( 'unique_id', $request->unique_id )->first();

        // Get user name
        $user = User::where( 'id', $model->user_id )->first();

        $data['user_unique_id'] = $user->unique_id;
        $data['user_name'] = $user->name;
        $data['user_img'] = $user->picture;
        $data['session_title'] = strtoupper( $model->title );

        if( $model->is_chat_only == 1 ) {
            return view( 'frontend.chat.session.chat_room_publisher', $data );
        } else {
            return view( 'frontend.session.publisher.chat_room', $data );
        }
    }

    // Get all subscribers
    public function getSubscribers( $unique_id )
    {
        $model = LiveVideo::where([
            [ 'unique_id', $unique_id ],
            [ 'is_one_to_many', 1 ],
        ])->first();

        $getSubscribers = WaitList::where([
            [ 'is_one_to_many', 1 ],
            [ 'live_video_id', $model->id ],
            [ 'que_status', 0 ],
            [ 'is_compleat', 0 ],
            [ 'ad_complete', 1 ]
        ])
            ->whereNotNull('connectionId')
            ->get()
            ->map( function( $item ) {

                // Get name of subscriber
                $subscriber = User::find(  $item->live_video_viewer_id );
                $item->subscriber_id = $subscriber->id;
                $item->subscriber_unique_id = $subscriber->unique_id;
                $item->subscriber_name = $subscriber->name;
                $item->subscriber_picture = $subscriber->picture;
                $item->subscriber_email = $subscriber->email;

                return $item;
            })
            ->toArray();

        return $getSubscribers;
    }

    // End Cook session
    public function endGSPublisher( $unique_id )
    {
        $model = LiveVideo::where([
            [ 'unique_id', $unique_id ],
            [ 'is_one_to_many', 1 ],
        ])->first();

        $getSubscribers = WaitList::where([
            [ 'is_one_to_many', 1 ],
            [ 'live_video_id', $model->id ],
            [ 'que_status', 0 ],
            [ 'is_compleat', 0 ],
            [ 'ad_complete', 1 ]
        ])
            ->get()
            ->map( function( $item ) {

                // Get name of subscriber
                $subscriber = User::find(  $item->live_video_viewer_id );
                $item->subscriber_id = $subscriber->id;
                $item->subscriber_unique_id = $subscriber->unique_id;
                $item->subscriber_name = $subscriber->name;
                $item->subscriber_email = $subscriber->email;

                return $item;
            })
            ->toArray();

        return $getSubscribers;
    }

    // Main host disconnect session
    public function leaveGSPublisher( Request $request )
    {
        $model = LiveVideo::where([
            [ 'unique_id', $request->unique_id ],
            [ 'is_one_to_many', 1 ],
        ])->first();

        if( empty( $model ) ) {
            return response()->json([
                'error' => true,
                'message' => "Session does not exists!"
            ]);
            exit;
        }

        $model->status = 1;
        $model->is_streaming = 0;
        $model->save();

        // Disconnect session
        $storeSessions = StoreSessions::where([
            [ 'user_id', $model->user_id ],
            [ 'live_video_id', $model->id ],
            [ 'session_status', 1 ],
            [ 'is_one_to_many', 1 ]
        ])->update( [ 'session_status' => 0 ]);

        // Get all subscribers and end their session
        $getSubscribers = WaitList::select('id')->where([
            [ 'is_one_to_many', 1 ],
            [ 'live_video_id', $model->id ],
        ])
            ->get();

        // Check if there are subscribers
        // End their session and redirect them to session over page
        if( $getSubscribers->count() > 0 ) {
            foreach ($getSubscribers as $key => $value) {
                //for update status
                $waitList =  WaitList::find( $value['id'] );

                $waitList->is_compleat = 1;
                $waitList->ad_complete = 1;
                $waitList->que_status = 0;
                $waitList->connectionId = '';
                $waitList->video_status = 0;
                $waitList->save();
            }
        }

        return response()->json([
            'error' => false,
            'message' => "Publisher has been disconnected!"
        ]);

        return $getSubscribers;
    }

    // Redirect to user wishlisted page
    public function userWishlisted( $unique_id )
    {
        $header_categories = $this->getHeaderCategories();

        return view('frontend.session.publisher.user_wishlisted')
            ->with( 'unique_id', $unique_id )
            ->with( 'header_categories', $header_categories );
    }

    // Get user who wishlisted host's session
    public function getuserWishlisted( Request $request )
    {
        $unique_id = $request->unique_id;

        $draw = $request->input("draw");
        $start = $request->input("start");
        $length = $request->input("length");

        // Check if session exists
        $session = LiveVideo::where( 'unique_id', $unique_id )->first();

        $data = array();

        // Get paid for minutes data
        $wishlisted_users = SessionWishlist::where( 'session_id', $session->id )
            ->orderBy( 'user_id', 'DESC' )
            ->get()
            ->map( function($item) {

                // Get user's data
                $user = User::select( 'id', 'name', 'email', 'picture', 'occupation', 'country', 'is_admin_verified' )
                    ->where( 'id', $item->user_id )
                    ->get()
                    ->map( function( $user ) {

                        $user->occupation_name = '';

                        // Get user category
                        $category = Occupation::select('name')->where( 'id', $user->occupation )->first();

                        if( !empty( $category ) ) {
                            $user->occupation_name = '<small class="badge badge-primary">'.$category->name.'</small>';
                        }

                        $user->country_name = '';

                        // Get user country
                        $country = Country::select('name')->where( 'id', $user->country )->first();

                        if( !empty( $country ) ) {
                            $user->country_name = '<small class="badge badge-success">'.$country->name.'</small>';
                        }

                        return $user;
                    })
                    ->first();

                $item->user = $user->toArray();

                return $item;
            })
            ->toArray();

        foreach( $wishlisted_users as $key => $value) {

            $profile_path = $value['user']['picture'] != '' ? $value['user']['picture'] : asset('placeholder.png');
            $profile = '<img src="'.$profile_path.'" alt="" class="img-fluid">';

            $username = strtoupper( $value['user']['name'] );

            if( $value['user']['is_admin_verified'] ) {
                $username .= ' <img src="'.asset("uploads/verified-user.png").'" class="blue-tick">';
            }

            $data[] = array(
                $profile,
                $username,
                $value['user']['email'],
                $value['user']['occupation_name'],
                $value['user']['country_name']
            );
        }

        $output = array(
            "draw" => $draw,
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data
        );

        echo json_encode($output);
        exit();
    }

    // Open invite modal for given session
    public function openInviteModal( $unique_id )
    {
        $session = LiveVideo::where([
            [ 'unique_id', $unique_id ],
            [ 'is_one_to_many', 1 ]
        ])->first();

        if( !empty( $session ) ) {

            $invitation_url = url('groupsession/subscriber/invite/'.$session->unique_id);

            return response()->json([
                'error' => false,
                'data' => $session->toArray(),
                'invitation_url' => $invitation_url
            ]);
            exit;
        } else {
            return response()->json([
                'error' => true,
                'message' => 'Session not found!'
            ]);
            exit;
        }
    }

    // Redirect to add ingredient page
    public function ingredients( Request $request )
    {
        try {

            $session_data = $request->all();

            // Get ingredient category data
            $categories = IngredientCategories::where([
                [ 'status', 1 ],
                [ 'is_deleted', 0 ],
            ])
                ->orderBy( 'title', 'ASC' )
                ->get()
                ->map( function( $item ) {

                    $item->title = ucwords( $item->title );

                    // Get ingredients
                    $item->ingredients = array();
                    $ingredients = IngredientSubCategories::where( "category_id", $item->id )
                        ->orderBy( 'title', 'ASC')
                        ->get()->toArray();

                    if( count( $ingredients ) > 0 ) {
                        $item->ingredients = $ingredients;
                    }

                    return $item;
                })
                ->toArray();

            return view('frontend.session.publisher.ingredients')
                ->with( 'session_data', $session_data )
                ->with( 'categories', $categories );

        } catch( \Exception $e ) {
            $error_msg = 'Message: ' . $e->getMessage();
            \Session::flash( 'err_message', $error_msg );
            return redirect( route( 'user.dashboard' ) );
        }
    }

    // Get session's ingredients
    public function getIngredients( $unique_id )
    {
        $LiveVideo = LiveVideo::where( "unique_id", $unique_id )->first();

        $ingredients = LiveVideosIngredients::select("ingredient_id")->where( "live_video_id", $LiveVideo->id )->get()->toArray();

        // All ingredient ids
        $ing_ids = array_column( $ingredients, 'ingredient_id' );

        $ingr_list_arr = $this->get_session_ingredients( $ing_ids );
        // echo "<pre>";print_r( $ingr_list_arr );die;

        $extraIngredients = $LiveVideo->ingredients != '' ? explode( ",", $LiveVideo->ingredients ) : array();

        if( count( $ingr_list_arr ) > 0 ) {
            return response()->json([
                'error' => false,
                'data' => $ingr_list_arr,
                'extra' => $extraIngredients,
                'unique_id' => $unique_id
            ]);
            exit;
        } else {
            return response()->json([
                'error' => true,
                'message' => "Ingredients not found!",
                'unique_id' => $unique_id
            ]);
            exit;
        }
    }

    // Go to edit ingredients page
    public function editIngredients( $unique_id )
    {
        // Get ingredient category data
        $categories = IngredientCategories::where([
            [ 'status', 1 ],
            [ 'is_deleted', 0 ],
        ])
            ->orderBy( 'title', 'ASC' )
            ->get()
            ->map( function( $item ) use ( $unique_id ) {

                // Get live video id
                $LiveVideo = LiveVideo::select("id")->where( "unique_id", $unique_id )->first();
                $live_video_id = $LiveVideo->id;

                // Update categoy title
                $item->title = ucwords( $item->title );

                // Get ingredients of category
                $item->ingredients = array();
                $ingredients = IngredientSubCategories::where( "category_id", $item->id )
                    ->orderBy( 'title', 'ASC')
                    ->get()
                    ->map( function( $ingredient ) use ( $live_video_id ) {

                        $ingredient->is_selected = 0;

                        // Check if ingredient is selected in cook session
                        $is_selected = LiveVideosIngredients::where([
                            [ "live_video_id", $live_video_id ],
                            [ "ingredient_id", $ingredient->id ]
                        ])->first();

                        if( !empty( $is_selected ) ) {
                            $ingredient->is_selected = 1;
                        }

                        return $ingredient;
                    })
                    ->toArray();

                if( count( $ingredients ) > 0 ) {
                    $item->ingredients = $ingredients;
                }

                // Check total ingredient selected in category
                $total_selected_per_category = DB::table('live_videos_ingredients as lvi')
                    ->join('ingredients_subcategories as is', 'is.id', '=', 'lvi.ingredient_id')
                    ->select('lvi.id','is.title','is.category_id')
                    ->where( 'is.category_id', $item->id )
                    ->where( 'lvi.live_video_id', $live_video_id )
                    ->get();
                $item->selected_ingredient_cnt = count( $total_selected_per_category );

                return $item;
            })
            ->toArray();

        // Get total number of selected ingredients for cook session
        $live_video = LiveVideo::where( "unique_id", $unique_id )->first();
        $total_selected_ingr = LiveVideosIngredients::where( "live_video_id", $live_video->id )->get()->count();

        if( $live_video->user_id != Auth::id() ) {
            \Session::flash('err_message', 'You do not have authority to access this page!');
            return redirect( route( 'user.dashboard' ) );
        }

        // Check if extra ingredients is added
        $extraIngredients = $live_video->ingredients != '' ? explode( ",", $live_video->ingredients ) : array();
        // echo "<pre>";print_r( $extraIngredients );die;

        return view( 'frontend.session.publisher.edit_ingredients' )
            ->with( "categories", $categories )
            ->with( "extraIngredients", $extraIngredients )
            ->with( "total_selected_ingr", $total_selected_ingr )
            ->with( "unique_id", $unique_id );
    }

    private function get_session_ingredients( $ing_ids )
    {
        $ingr_list_arr = array();

        // Get ingredients category wise
        $get_all_ingredients = DB::table( 'ingredients_subcategories as i' )
            ->join('ingredient_categories as c', 'c.id', '=', 'i.category_id')
            ->select( 'i.id', 'i.title', 'i.category_id' )
            ->orderBy( 'c.title', 'ASC' )
            ->orderBy( 'i.title', 'ASC' )
            ->whereIn( 'i.id', $ing_ids )
            ->get();

        $get_all_ingredients = json_decode( json_encode( $get_all_ingredients ), true );

        // Get all unique categories from above result
        $all_categories = array_unique( array_column( $get_all_ingredients, 'category_id') );

        $cntt = 0;
        foreach( $all_categories as $k => $v ) {
            $ingr_list_arr[$cntt]['category'] = IngredientCategories::where( "id", $v )->first()->toArray();
            $ingr_list_arr[$cntt]['cat_total_ingredients'] = IngredientSubCategories::where([
                [ "category_id", $v ],
                [ "status", 1 ],
                [ "is_deleted", 0 ]
            ])->get()->count();
            $ingr_list_arr[$cntt]['ingredients'] = $this->search( $get_all_ingredients, 'category_id', $v );
            $cntt++;
        }

        return $ingr_list_arr;
    }

    // Update session ingredients
    public function updateIngredient( Request $request )
    {
        try {
            DB::beginTransaction();

            $unique_id = $request['unique_id'];
            $LiveVideo = LiveVideo::where( "unique_id", $unique_id )->first();

            $cook_sess_id = $LiveVideo->id;

            // remove all data
            $delete_old = LiveVideosIngredients::where( "live_video_id", $cook_sess_id )->delete();

            // save new updated ingredients
            foreach( $request['ingredients'] as $key => $value ) {
                $save_ing = new LiveVideosIngredients();
                $save_ing->live_video_id = $cook_sess_id;
                $save_ing->ingredient_id = $value;
                $save_ing->save();
            }

            // Save extra ingredients
            $moreIngredients = array_filter( $request->addmore );
            // echo "<pre>";print_r( $moreIngredients );die;
            if( count( $moreIngredients ) > 0 ) {
                $LiveVideo->ingredients = implode( "," , $moreIngredients );
            } else {
                $LiveVideo->ingredients = '';
            }

            $LiveVideo->save();

            DB::commit();

            return response()->json([
                'error' => false,
                'message' => "Ingredients updated successfully."
            ]);

        } catch( \Exception $e ) {

            DB::rollBack();

            $timestamp = Carbon::now()->timestamp;
            \Log::emergency("Error Code: ".$timestamp. " File:" . $e->getFile() . " Line:" . $e->getLine() . " Message:" . $e->getMessage());

            return response()->json([
                'error'   => true,
                'message' => 'Something went wrong, Error Code:'.$timestamp,
            ]);
        }
    }

    /*********************Cook session*********************/

    // Get difference between two time period in minutes
    private function getTimeDiffInMinutes( $time1, $time2 )
    {
        $to_time = strtotime($time2);
        $from_time = strtotime($time1);
        $minutes = ($to_time - $from_time) / 60;
        return ($minutes < 0 ? 0 : abs($minutes));
    }

    // Get difference between two time period in H:i:s
    private function getTimeDiffInHIS( $time1, $time2 )
    {
        $interval = $time1->diff($time2);
        $result = $interval->format('%H:%I:%S');
        return $result;
    }

    // search existing array with perticular key => value pair
    private function search( $array, $key, $value )
    {
        $results = array();

        if (is_array($array)) {
            if (isset($array[$key]) && $array[$key] == $value) {
                $results[] = $array;
            }

            foreach ($array as $subarray) {
                $results = array_merge($results, $this->search($subarray, $key, $value));
            }
        }

        return $results;
    }

    // Generate unique id for Cook session video
    private function getRandomUniqueID($length)
    {
        $unique_id = Helper::generateRandomString($length);

        // check if unique exists in database
        $checkUniqueID = LiveVideo::where( 'unique_id', $unique_id )->get()->count();

        if( $checkUniqueID == 1 ) {
            return $this->getRandomUniqueID($length);
        } else {
            return $unique_id;
        }
    }

    // Convert date to user's timezon
    private function convertDateToUserTimezone( $user_date, $user_timezone )
    {
        // Set time
        $time = new DateTime( $user_date );

        // echo $time->format( 'Y-m-d H:i:s' );echo "<br>";

        // Get Timezone - Los Angeles
        $userTimezone = new \DateTimeZone( $user_timezone );

        $time->setTimeZone( $userTimezone );

        // Convert UTC to Los Angeles
        return $time->format( 'm/d/Y H:i:s' );
    }

}