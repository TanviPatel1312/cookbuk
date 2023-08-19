<?php

namespace App\Http\Controllers\Subscriber;

use App\Http\Controllers\Controller;
use DateTimeZone;
use Illuminate\Http\Request;
use App\Repositories\VideoTapeRepository as VideoRepo;
use App\Http\Requests;
use App\Helpers\Helper;
use App\User;
use App\Admin;
use Auth;
use DB;
use Validator;
use View;
use Setting;
use Exception;
use Log;
use App\Card;
use App\Category;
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
use App\Ads;
use App\SessionWishlist;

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

    // Check if subscriber is able to join publisher before proceding for payment
    public function live_videos_payment_url( Request $request )
    {
        $id = $request->id;
        $user_id = Auth::check() ? Auth::user()->id : '';

        if( !Auth::check() || !$user_id ) {
            return redirect( route('user.login.form') );
        } else {

            // Get live video details
            $getLiveVideo = LiveVideo::where([
                [ 'id', $id ],
                [ 'is_one_to_many', 0 ]
            ])->first();

            // Check if host is live or not
            if( $getLiveVideo->is_streaming == 0 ) {
                return back()->with('flash_error', "Session is over");
            }

            // Check remaining live minutes of publisher
            $current_time = new DateTime();
            $live_video_end_time = new DateTime( $getLiveVideo->end_time );
            $remaining_minutes = $this->getTimeDiff( $current_time, $live_video_end_time );
            $requested_minutes = $this->convertToHoursMinsSeconds( $request->minutes );

            // 03-02-2021 - Start
            // add 1 minute and 30 seconds for ad and counter
            $upd_requested_minutes = date( 'H:i:s', strtotime('+1 minutes +30 seconds', strtotime( $requested_minutes ) ) );

            // If remaining minutes are less than minutes subscriber wanna pay for then return back with message
            if( $remaining_minutes < $upd_requested_minutes ) {
                return back()->with('flash_error', "Remaining minutes for session are less than you requested...");
            }
            // 03-02-2021 - End

            // Check if subscriber has already watched the video
            $checkForUser = WaitList::where( 'live_video_id', $id )->where( 'live_video_viewer_id', Auth::user()->id )->count();

            if( $checkForUser == 1 ) {
                return back()->with('flash_error', "Video streaming already watched . . .");
            }

            $total_occupied_time = "00:00:00";

            //check for waiting subscribers queue
            $getWaitList = WaitList::where( 'live_video_id', $id )->get()->toArray();

            if( count( $getWaitList ) > 0 ) {

                // check if users in queue have been completed their turn
                // If there has been some issue and they did not completed their session then turn complete flag
                foreach( $getWaitList as $key => $value ) {

                    // check current datetime and that of user waiting in queue's end time
                    $temp = WaitList::find( $value['id'] );

                    $endtime = date( "Y-m-d H:i:s", strtotime( '+'.$temp->will_video_minute.' minutes', strtotime( $temp->start_time ) ) );
                    $cur_time = date("Y-m-d H:i:s");

                    if( $cur_time > $endtime ) {
                        $temp->que_status = 0;
                        $temp->is_compleat = 1;
                        $temp->ad_complete = 1;
                        $temp->save();
                    }
                }

                $getWaitList = WaitList::where( 'live_video_id', $id )->get()->toArray();

                // Get user in waiting
                $users_in_queue = $this->search( $getWaitList, "que_status", "1" );
                $users_in_queue_minutes = count( $users_in_queue ) > 0 ? $this->convertToHoursMinsSeconds( array_sum( array_column( $users_in_queue , 'will_video_minute' ) ) ) : "00:00:00";

                // Add 1 minute 30 seconds of each user waiting in queue to total queue minutes
                $total_ad_minute_queue = count( $users_in_queue ) * strtotime("00:01:30");
                $users_in_queue_minutes = date( "H:i:s", $total_ad_minute_queue );

                // Get live user if any
                $users_live_rem_minute = "00:00:00";
                $users_live = $this->search( $getWaitList, "que_status", "0" );

                // If user is live then chekc if his streaming is running or completed
                // If user is still live then calculate his remaining minutes
                if( count( $users_live ) > 0 ) {

                    // get live user whose is_complete is 0
                    $live_subscriber = $this->search( $users_live, "is_compleat", "0" );

                    if( count( $live_subscriber ) == 1 ) {

                        // Check remaining live minutes of publisher
                        $live_subsciber_end_time = date( "H:i:s", strtotime( $live_subscriber[0]['start_time'].' + '.$live_subscriber[0]['will_video_minute'].' minute') );

                        $cur_time = new DateTime();
                        $live_subsciber_end_time = new DateTime( $live_subsciber_end_time );
                        $users_live_rem_minute = $this->getTimeDiff( $cur_time, $live_subsciber_end_time );
                    }
                }

                // calculate total occupied minutes of those waiting in queue and that of remaining of currently live user if any
                $time1 = $users_live_rem_minute;
                $time2 = $users_in_queue_minutes;
                $secs = strtotime( $time2 ) - strtotime("00:00:00");
                $total_occupied_time = date( "H:i:s", strtotime($time1)+$secs );

                // Check if left minutes with total remaining minute subtracting with total occupied minute
                $t1 = new DateTime( $remaining_minutes );
                $t2 = new DateTime( $total_occupied_time );
                $grand_remaining_live_minutes = $this->getTimeDiff( $t1, $t2 );

                if( $requested_minutes >= $grand_remaining_live_minutes ) {
                    return back()->with('flash_error', "Remaining minutes for session are less than you requested...");
                    exit;
                }
            }

            $coupon_code ='';

            $data_arr = array
            (
                'id' => $id,
                'user_id' => $user_id,
                'coupon_code' => $coupon_code,
                'minutes' => $request->minutes
            );

            return redirect( route( 'user.stripe_payment_video', $data_arr ) );
        }
    }

    /***
     * Updated By: Jaypal Raj
     * Description: Accept payment from sybscribers to join live video and adding them to waiting queue
     ***/
    public function stripe_payment_video( Request $request )
    {
        $request->request->add( array
            (
                'video_id' => $request->id,
                'id' => Auth::check() ? Auth::user()->id : '',
                'minutes' => $request->minutes > 0 ? $request->minutes : '1',
            )
        );

        $is_coupon_applied = COUPON_NOT_APPLIED;

        if( \Auth::user()->card_id ) {

            $user_card = Card::find( Auth::user()->card_id );

            // check if card is expired
            $cur_year = date("y");
            $cur_month = date("n");

            if( $cur_year > $user_card->year ) {
                return back()->with('flash_error', tr('card_expired'));
            } else {

                if( $cur_year == $user_card->year  ) {
                    if( $cur_month > $user_card->month ) {
                        return back()->with('flash_error', tr('card_expired'));
                    }
                }
            }

            if( $user_card && $user_card->is_default ) {

                $video = LiveVideo::find( $request->video_id );

                if( $video && !$video->status && $video->is_streaming ) {

                    $total = $video->amount * $request->minutes;

                    // Get the key from settings table
                    $stripe_secret_key = Setting::get('stripe_secret_key');

                    $customer_id = $user_card->customer_id;

                    // Get card token
                    $pmt_mth_id = $user_card->card_token;

                    //set api key
                    \Stripe\Stripe::setApiKey($stripe_secret_key);

                    try {

                        // DB::beginTransaction();

                        $charge_price = $total * 100;

                        $PaymentIntent = \Stripe\PaymentIntent::create([
                            'amount' => $charge_price,
                            'currency' => 'usd',
                            'customer' => $customer_id,
                            'payment_method' => $pmt_mth_id,
                            'off_session' => true,
                            'confirm' => true,
                            "description"=> "Test payment intent",
                        ]);

                        $payment_id = $PaymentIntent->id;
                        $amount = $PaymentIntent->amount/100;
                        $paid_status = $PaymentIntent['charges']['data'][0]['paid'];

                        if( $paid_status ) {

                            $charges_data =  $PaymentIntent['charges']['data'];

                            // Get previous payment's id to use later in split payment
                            $source_transaction_id = $charges_data[0]['id'];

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
                            $user_payment->minutes = $request->minutes;

                            // Commission Spilit
                            $admin_commission = Setting::get('admin_commission')/100;
                            $admin_amount = $amount * $admin_commission;
                            // 0.2

                            $user_amount = $amount - $admin_amount;
                            // 2 -0.2=

                            $user_payment->admin_amount = $admin_amount;
                            $user_payment->user_amount = $user_amount;
                            $user_payment->save();

                            // Split payment to service provider
                            $error_array = array();

                            // Get connect account id of service provider
                            $host = User::find( $video->user_id );

                            try {

                                $client_price = $user_amount * 100;

                                $transfer = \Stripe\Transfer::create([
                                    'amount' => $client_price,
                                    'currency' => 'usd',
                                    'destination' => $host->stripeAccountId,
                                    "source_transaction" => $source_transaction_id
                                ]);

                            } catch( \Stripe\Exception\CardException $e ) {

                                // Since it's a decline, \Stripe\Exception\CardException will be caught
                                $error_msg = 'Message: '.$e->getError()->message;
                                return back()->with('flash_error', $error_msg );
                            } catch( \Stripe\Exception\RateLimitException $e ) {

                                $error_msg = 'Message: '.$e->getError()->message;
                                return back()->with('flash_error', $error_msg );
                            } catch( \Stripe\Exception\InvalidRequestException $e ) {

                                // Invalid parameters were supplied to Stripe's API
                                $error_msg = 'Message: '.$e->getError()->message;
                                return back()->with('flash_error', $error_msg );
                            } catch( \Stripe\Exception\AuthenticationException $e ) {

                                $error_msg = 'Message: '.$e->getError()->message;
                                return back()->with('flash_error', $error_msg );
                            } catch( \Stripe\Exception\ApiConnectionException $e ) {

                                $error_msg = 'Message: '.$e->getError()->message;
                                return back()->with('flash_error', $error_msg );
                            } catch( \Stripe\Exception\ApiErrorException $e ) {
                                $error_msg = 'Message: '.$e->getError()->message;
                                return back()->with('flash_error', $error_msg );
                            } catch( Exception $e ) {
                                // Something else happened, completely unrelated to Stripe
                                $error_msg = 'Message: '.$e->getError()->message;
                                return back()->with('flash_error', $error_msg );
                            }

                            // Commission Spilit Completed
                            if( $user = User::find( $user_payment->user_id ) ) {
                                $user->total_admin_amount = $user->total_admin_amount + $admin_amount;
                                $user->total_user_amount = $user->total_user_amount + $user_amount;
                                $user->remaining_amount = $user->remaining_amount + $user_amount;
                                $user->total_amount = $user->total_amount + $total;
                                $user->save();
                                add_to_redeem($user->id, $user_amount);
                            }

                            $previous_user = 0;
                            $start_time = date( "Y-m-d H:i:s", strtotime( "+1 minute +30 seconds" ) );
                            $que_status = 0;

                            // check count of waitlist
                            $checkQueueExists = WaitList::where( 'live_video_id', $video->id )->orderBy('id', 'desc')->get()->toArray();

                            if( count( $checkQueueExists ) > 0 ) {
                                $previous_user = $checkQueueExists[0]['id'];

                                // check if previous user is still online? if yes then add minute_per_person with previous user start time : or set now as start time
                                if( $checkQueueExists[0]['que_status'] == 0 && $checkQueueExists[0]['is_compleat'] == 1 ) {
                                    $start_time = date( "Y-m-d H:i:s", strtotime( "+1 minutes +30 seconds" ) );
                                } else {
                                    $newtimestamp = strtotime( $checkQueueExists[0]['start_time'].' + '.$checkQueueExists[0]['will_video_minute'].' minute');
                                    $temp_start_time = date( "Y-m-d H:i:s", $newtimestamp );

                                    // Add time of ad
                                    $start_time = date( "Y-m-d H:i:s", strtotime( "+1 minute +30 seconds", strtotime( $temp_start_time ) ) );
                                }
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
                            $waitList->que_status = $que_status;
                            $waitList->save();
                            //status default is 0 so means not striming

                            //waiting id store in session for security
                            session(['waiting_list_id' => $waitList->id]);

                            //check cout of waitlist
                            $findWaitAll = WaitList::where( 'live_video_id', $video->id )
                                ->count();

                            // check user queue only one
                            if( $findWaitAll == 1 ) {

                                $findWait = WaitList::where( 'live_video_id', $video->id )->first();
                                $findWait->que_status = '0';
                                $findWait->save();

                                $curtime = date( "m/d/Y H:i:s", strtotime( '+1 minutes +30 seconds' ) );

                                // 03-02-2021 - Start
                                return redirect( route( 'user.redirectToAd', array(
                                    'id' => $video->unique_id,
                                    'c_id' => $video->channel_id,
                                    'w_id' => $waitList->id,
                                    'subscriber_minutes' => $findWait->will_video_minute,
                                    // 'ad_complete_time' => $this->convertDateToUserTimezone( $start_time, Auth::user()->timezone ),
                                    'ad_complete_time' => $this->convertDateToUserTimezone( $curtime, Auth::user()->timezone ),
                                    'publisher_id' => $video->user_id
                                ) ) );
                                // 03-02-2021 - End

                            } else {

                                $currentFindList = WaitList::find( $waitList->id )->toArray();

                                // Check if previous user is live or his session is over
                                $previousUser = WaitList::find( $currentFindList['previous_user'] )->toArray();

                                if( $previousUser['que_status'] == 0 && $previousUser['is_compleat'] == 1 ) {

                                    $curtime = date( "m/d/Y H:i:s", strtotime( '+1 minutes +30 seconds' ) );

                                    return redirect( route( 'user.redirectToAd', array
                                        (
                                            'id' => $video->unique_id,
                                            'c_id' => $video->channel_id,
                                            'w_id' => $waitList->id,
                                            'subscriber_minutes' => $currentFindList['will_video_minute'],
                                            // 'ad_complete_time' => $this->convertDateToUserTimezone( $start_time, Auth::user()->timezone ),
                                            'ad_complete_time' => $this->convertDateToUserTimezone( $curtime, Auth::user()->timezone ),
                                            'publisher_id' => $video->user_id
                                        )
                                    ));

                                } else {

                                    // Remove 1 minute 30 seconds from start time of current user
                                    $current_user_start_time_upd = date("Y-m-d H:i:s", strtotime( '-1 minutes -30 seconds', strtotime( $currentFindList['start_time'] ) ));

                                    return redirect( route( 'user.live_video.wait', array
                                        (
                                            'start_time' => $current_user_start_time_upd,
                                            'id' => $video->unique_id,
                                            'c_id' => $video->channel_id,
                                            'w_id' => $waitList->id,
                                            'publisher_id' => $video->user_id,
                                            'subscriber_minutes' => $currentFindList['will_video_minute']
                                        )
                                    ));
                                }
                            }
                        } else {
                            return back()->with('flash_error', Helper::get_error_message(903));
                        }

                        // DB::commit();

                    } catch (\Stripe\StripeInvalidRequestError $e) {

                        Log::info(print_r($e,true));
                        return back()->with('flash_error', Helper::get_error_message(903));
                    } catch( \Stripe\Exception\CardException $e ) {

                        // Since it's a decline, \Stripe\Exception\CardException will be caught
                        $error_msg = 'Message: '.$e->getError()->message;
                        return back()->with('flash_error', $error_msg );
                    } catch( \Stripe\Exception\RateLimitException $e ) {

                        $error_msg = 'Message: '.$e->getError()->message;
                        return back()->with('flash_error', $error_msg );
                    } catch( \Stripe\Exception\InvalidRequestException $e ) {

                        // Invalid parameters were supplied to Stripe's API
                        $error_msg = 'Message: '.$e->getError()->message;
                        return back()->with('flash_error', $error_msg );
                    } catch( \Stripe\Exception\AuthenticationException $e ) {

                        $error_msg = 'Message: '.$e->getError()->message;
                        return back()->with('flash_error', $error_msg );
                    } catch( \Stripe\Exception\ApiConnectionException $e ) {

                        $error_msg = 'Message: '.$e->getError()->message;
                        return back()->with('flash_error', $error_msg );
                    } catch( \Stripe\Exception\ApiErrorException $e ) {

                        $error_msg = 'Message: '.$e->getError()->message;
                        return back()->with('flash_error', $error_msg );
                    } catch( Exception $e ) {

                        // Something else happened, completely unrelated to Stripe
                        $error_msg = 'Message: '.$e->getMessage();
                        return back()->with('flash_error', $error_msg );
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

    // Ad page before joining subscriber
    public function redirectToAd( Request $request )
    {
        $data['id'] = $request->id;
        $data['c_id'] = $request->c_id;
        $data['w_id'] = $request->w_id;
        $data['subscriber_minutes'] = $request->subscriber_minutes;
        $data['ad_complete_time'] = $request->ad_complete_time;
        $data['m'] = "01:30";

        $waitList =  WaitList::find($request->w_id);
        $waitList->que_status = 0;
        $waitList->save();

        // Get live video data
        $liveVideo = LiveVideo::where([
            [ "unique_id", $request->id ],
            [ "is_one_to_many", 0 ]
        ])->get()->toArray();

        if( count( $liveVideo ) == 1 ) {

            // Check if subscriber has already watched ad video
            $checkForUser = WaitList::where([
                [ 'live_video_id', $liveVideo[0]['id'] ],
                [ 'id', $request->w_id ],
                [ 'ad_complete', 1 ]
            ])->count();

            if( $checkForUser == 1 ) {
                return redirect( url("/") )->with('flash_error', "Video streaming already watched . . .");
            }
        } else {
            return redirect( url("publisher/session/over") );
        }

        // Get category of publisher
        $getPublisher = User::select('occupation')->where( 'id', $request->publisher_id )->first();

        // Get ads of publisher's category
        $ads = Ads::where( 'status', 1 )
            ->whereRaw('FIND_IN_SET('.$getPublisher->occupation.',categories)')
            ->inRandomOrder()
            ->get()->toArray();

        $ad_to_show = array();

        if( count( $ads ) > 0 ) {
            // Get 60 second videos
            $minute_ad = $this->search( $ads, 'duration', '60' );

            // Get 30 second videos
            $second_ad = $this->search( $ads, 'duration', '30' );

            // if there is ad of 60 second duration then take 1 ad or else take two add of 30 seconds
            if( count( $minute_ad ) > 0 ) {
                $ad_to_show[] = $minute_ad[0]['ad_path'];
            } else {

                // check if there is one or multiple ad of 30 seconds
                if( count( $second_ad ) == 1 ) {
                    $ad_to_show[0] = $second_ad[0]['ad_path'];
                    $ad_to_show[1] = $second_ad[0]['ad_path'];
                } else {
                    $ad_to_show[0] = $second_ad[0]['ad_path'];
                    $ad_to_show[1] = $second_ad[1]['ad_path'];
                }
            }
        } else {
            $ad_to_show[] = Setting::get('ad_default');
        }

        $data['ads'] = $ad_to_show;

        return view( 'frontend.user.subscriber.ad', $data );
    }

    // Waiting complete of subscriber
    public function waitingCompleate( $id, $c_id, $w_id )
    {
        //for update status
        $waitList =  WaitList::find($w_id);
        $waitList->que_status = 0;
        $waitList->ad_complete = 1;

        // check if session end time for current subscriber is not over
        $current_time = date( "Y-m-d H:i:s" );
        $session_end_time = date( "Y-m-d H:i:s", strtotime( '+'.$waitList->will_video_minute.' minutes', strtotime( $waitList->start_time ) ) );

        if( $current_time >= $session_end_time ) {

            $waitList->is_compleat = 1;
            $waitList->manually_compleate = "Yes";

            \Session::flash( 'err_message', "Your live time is deducted to watch ad as you interrupted watching ad" );
            return redirect( route( 'user.session.over' ) );
        }

        $waitList->save();

        return redirect( route( 'user.live_video.start_broadcasting_new_subscriber',
            array( 'id' => $id, 'c_id' => $c_id, 'w_id' => $w_id, 'subscriber_minutes' => $waitList->will_video_minute ) ) );
    }

    // Subscriber joining in as queue redirect to full screen counter
    public function waiting(Request $request)
    {
        // Get header categories
        $header_categories = $this->getHeaderCategories();

        $current_time = new DateTime();
        $live_video_start_time = new DateTime( $request->start_time );
        $remaining_minutes = $this->getTimeDiff( $current_time, $live_video_start_time );

        $curtime = date( "m/d/Y H:i:s", strtotime( '+1 minutes +30 seconds' ) );

        $data = $request->all();
        // $data['ad_complete_time'] = $this->convertDateToUserTimezone( $request->start_time, Auth::user()->timezone );
        $data['ad_complete_time'] = $this->convertDateToUserTimezone( $request->start_time, Auth::user()->timezone );
        $data['remaining_seconds'] = $this->convertToMS( $remaining_minutes );

        return view( 'frontend.user.subscriber.full_screen_count_down', $data )
            ->with( 'header_categories', $header_categories );
    }

    // Start 1-to-1 session for subscriber
    public function broadcastingNewSubscriber(Request $request)
    {
        $model = LiveVideo::where([
            [ 'unique_id', $request->id ],
            [ 'status', '!=', DEFAULT_TRUE ],
            [ 'is_one_to_many', 0 ]
        ])
            ->first();

        if( !$model ) {
            return back();
        }

        //get sessioin id for security
        $value = session('waiting_list_id');
        if( $value!= $request->w_id){
            abort(404, 'Unauthorized action.');
        }

        $waitList = WaitList::where( 'live_video_id', $model->id )
            ->where( 'live_video_viewer_id', Auth::user()->id )
            ->first();

        // Get subscriber data
        $subscriber = User::where( "id", $waitList->live_video_viewer_id )->first();

        // Get host data
        $host = User::select('id','unique_id','name','is_admin_verified','picture')->where( "id", $waitList->user_id )->first();

        // Get session end time and convert it to client's timezone
        $session_end_time = date( "m/d/Y H:i:s", strtotime('+'. $waitList->will_video_minute .' minutes', strtotime( $waitList->start_time ) ) );
        $user_session_end_time = $this->convertDateToUserTimezone( $session_end_time, $subscriber->timezone );

        // check if previous user was live and completed his turn? if not then make his session complete
        $previousUser = WaitList::find( $waitList->previous_user );

        if( !empty( $previousUser ) ) {
            $previousUser->is_compleat = 1;
            $previousUser->save();
        }

        if( empty( $waitList ) ) {
            return redirect(route('user.dashboard'))->with('flash_error', tr('no_live_video_found'));
        }

        if( $waitList ) {
            if( $waitList->is_compleat == 1 ) {
                return redirect(route('user.dashboard'))->with('flash_error', tr('no_live_video_found'));
            }
        }

        if ($model) {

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
                            Log::info("test");
                            $model->viewer_cnt += 1;
                            $model->save();
                        }
                    }
                }
            }

            //connect to TokBox
            $opentok = new OpenTok($this->apiKey,$this->apiSecret);

            // session from database
            $session_id = StoreSessions::where('live_video_id',$model->id)->orderBy('id','desc')->first()->session;

            //Generate a Token from just a session_id
            $token = $opentok->generateToken( $session_id, array( 'data' => 'wait_id:'.$request->w_id, 'expireTime' => time()+( $waitList->will_video_minute * 60) ) );

            $data['id'] = $model->unique_id;
            $data['c_id'] = $model->channel_id;
            $data['token'] = $token;
            $data['session_id'] =$session_id;
            $data['wait_list_id'] = $request->w_id;
            $data['subscriber_name'] = ucWords( $subscriber->name );
            $data['max_minutes_per_user'] = $request->subscriber_minutes;
            $data['session_end_time'] = $user_session_end_time;
            $data['tokbox_key'] = $this->apiKey;
            $data['user_img'] = $host->picture != '' ? $host->picture : asset("placeholder.png");
            $data['host'] = $host->toArray();
            $data['user_name'] = ucfirst( $subscriber->name );

            if( $model->is_chat_only == 0 ) {
                return view( 'user.videos.live-video-subscriber', $data )->with( 'flash_success', tr('video_going_to_broadcast') );
            } else {
                return view( 'frontend.chat.chat_subscriber', $data )->with( 'flash_success', tr('video_going_to_broadcast') );
            }
        }
    }

    // Check if host is live or not
    public function isPublisherDisconnect( Request $request )
    {
        $liveVideo = LiveVideo::where([
            [ 'unique_id', $request->unique_id ]
        ])->first();

        if( $liveVideo['is_streaming'] == 1 ) {
            return response()->json([
                'error' => false
            ]);
        } else {
            return response()->json([
                'error' => true,
                'message' => 'Publisher has disconnected live session!'
            ]);
        }
    }

    // Change subscriber status to mark as complete watching streaming
    public function subscriberDisconnect( $wait_id )
    {
        //for update status
        $waitList =  WaitList::where( 'id', $wait_id)->first();

        $liveVideo = LiveVideo::where( 'id', $waitList->live_video_id )->first();

        $waitList->is_compleat = 1;
        $waitList->ad_complete = 1;
        $waitList->que_status = 0;
        $waitList->save();

        $getFirstId =  WaitList::select( 'id', 'is_compleat' )
            ->where( 'live_video_id', $liveVideo->id)
            ->orderBy('id','asc')->first()->id;

        $getBetween =  WaitList::select( 'id','is_compleat' )
            ->whereBetween('id', [ $getFirstId, $waitList->id ] )->where( 'is_compleat', 0 )
            ->get();

        if( count( $getBetween ) ) {
            foreach( $getBetween as $val ) {
                $wait = WaitList::find( $val->id );
                $wait->is_compleat = 1;
                $wait->ad_complete = 1;
                $wait->que_status = 0;
                $wait->manually_compleate="Yes";
                $wait->save();
            }
        }

        $response['status'] = true;
        $response['message'] = "success.";
        $response['data'] = [];

        return response()->json($response);
    }

    /*************************************COOK SESSION*************************************/
    // List Cook sessions of publisher
    public function publisherSessions( Request $request, $user_unique_id )
    {
        // Subscriber's timezone
        $user_timezone = Auth::user()->timezone;

        // Check if session id is there
        $session_id = $request['unique_id'];

        try {
            $header_categories = $this->getHeaderCategories();

            // Get host's id from his unique_id
            $host = User::select('id','picture','name','is_admin_verified')->where( "unique_id", $user_unique_id )->first();

            // Get all Cook session data of host if exists
            $condition = array
            (
                'user_id' => $host->id,
                'is_one_to_many' => 1
            );

            $session_list = $this->getSessionList( $condition, $user_timezone );

            return view( 'frontend.session.subscriber.publisher_session' )
                ->with( 'host', $host )
                ->with( 'session_list', $session_list )
                ->with( 'session_id', $session_id )
                ->with( 'user_timezone', $user_timezone )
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

    // go to book session page
    public function bookSession( $live_video_id )
    {
        // Get session details
        $group_session = LiveVideo::where([
            ["unique_id", $live_video_id ],
            ["is_one_to_many", 1 ],
        ])->get();

        if( $group_session->count() > 0 ) {
            $user_timezone=getIpTimezone();
            $group_session = $group_session->toArray();
            $user_id=$group_session[0]['user_id'];
            $host_user_timezone=$group_session[0]['timezone'];
            $logged_user_timezone = $user_timezone;

            $session_start_time = date( "Y-m-d H:i:s", strtotime( $group_session[0]['session_date']." ".$group_session[0]['start_time'] ) );

            $new_start_time=Carbon::createFromFormat('H:i:s', $group_session[0]['start_time'], $host_user_timezone)
                ->setTimezone($logged_user_timezone)->format('H:i:s');

            $new_date=Carbon::createFromFormat('Y-m-d H:i:s', $session_start_time, $host_user_timezone)
                ->setTimezone($logged_user_timezone)->format('Y-m-d');

            $new_end_time=Carbon::createFromFormat('H:i:s', $group_session[0]['end_time'], $host_user_timezone)
                ->setTimezone($logged_user_timezone)->format('H:i:s');

            $group_session[0]['title'] = ucWords( $group_session[0]['title'] );
            $group_session[0]['session_type'] = $group_session[0]['session_type'];
            $group_session[0]['amount'] = number_format( $group_session[0]['amount'], 2 );
            /*$group_session[0]['session_date'] = date( "d M, Y", strtotime( $group_session[0]['session_date'] ) );
            $group_session[0]['start_time'] = date( "h:i A", strtotime( $group_session[0]['start_time'] ) );
            $group_session[0]['end_time'] = date( "h:i A", strtotime( $group_session[0]['end_time'] ) );*/

            $group_session[0]['session_date'] = date( "d M, Y", strtotime( $new_date ) );
            $group_session[0]['start_time'] = date( "h:i A", strtotime( $new_start_time ) );
            $group_session[0]['end_time'] = date( "h:i A", strtotime( $new_end_time) );
            $streamer = User::where( 'id', $group_session[0]['user_id'] )->get()->toArray();

            if( count( $streamer ) > 0 ) {
                return response()->json([
                    'error' => false,
                    'group_session' => $group_session[0],
                    'streamer' => $streamer[0]
                ]);
            } else {
                return response()->json([
                    'error' => true,
                    'message' => "Publisher not found"
                ]);
            }

        } else {
            return response()->json([
                'error' => true,
                'message' => tr('video_not_found')
            ]);
        }
    }

    // Pay and book session
    public function payForSession( Request $request )
    {
        $video_id = $request->video_id;
        $subscriber_timezone = $request->timezone;

        $sess_data = array( "video_id" => $video_id, "subscriber_timezone" => $subscriber_timezone );

        date_default_timezone_set( $subscriber_timezone );

        // Get live video details
        $getLiveVideo = LiveVideo::where( 'id', $video_id )->first();
        $session_type=$getLiveVideo->session_type;
        // Check if session exists or not -START
        if( empty( $getLiveVideo ) ) {
            return response()->json([
                'error' => true,
                'session_live' => false,
                'message' => tr("video_not_found")
            ]);
            exit;
        }
        // Check if session exists or not -END

        // Check if session is not started yet - START
        $session_start_time = date( "Y-m-d H:i:s", strtotime( $getLiveVideo->session_date." ".$getLiveVideo->start_time ) );
        $current_time = date( "Y-m-d H:i:s");

        if( $current_time >= $session_start_time ) {
            return response()->json([
                'error' => true,
                'session_live' => true,
                'data' => $sess_data,
                'message' => "This session has started already, are you sure you want to join?"
            ]);
            exit;
        }
        // Check if session is not started yet - END

        // Check if session is live - START
        if( $getLiveVideo['is_streaming'] == 1 ) {
            return response()->json([
                'error' => true,
                'session_live' => true,
                'data' => $sess_data,
                'message' => "This session has started already, are you sure you want to join?"
            ]);
            exit;
        }
        // Check if session is live - END

        // Check if session is booked already - START
        $checkIfSessionBooked = WaitList::where([
            [ 'live_video_id', $video_id ],
            [ 'live_video_viewer_id', Auth::user()->id ],
            [ 'is_one_to_many', 1 ]
        ])->count();

        if( $checkIfSessionBooked == 1 ) {
            return response()->json([
                'error' => true,
                'session_live' => false,
                'message' => "Session is already booked . . ."
            ]);
            exit;
        }
        // Check if session is booked already - END

        // Check if seats are available or not - START
        $total_user_join = $getLiveVideo->total_user_join;

        $UsersJoined = WaitList::where([
            [ 'live_video_id', $video_id ],
            [ 'is_one_to_many', 1 ]
        ])->count();

        if( $UsersJoined == $total_user_join ) {
            return response()->json([
                'error' => true,
                'session_live' => false,
                'message' => "Video streaming queue is already full . . ."
            ]);
            exit;
        }
        // Check if seats are available or not - END
        if($session_type==1) {
            if( Auth::user()->card_id ) {

                $user_card = Card::find( Auth::user()->card_id );

                if( empty( $user_card ) ) {
                    return back()->with('flash_error', tr('no_default_card_available'));
                }

                // check if card is expired - START
                $cur_year = date("y");
                $cur_month = date("m");

                if( $cur_year > $user_card->year ) {
                    return response()->json([
                        'error' => true,
                        'session_live' => false,
                        'message' => tr('card_expired')
                    ]);
                    exit;
                } else {
                    if( $cur_year == $user_card->year  ) {
                        if( $cur_month > $user_card->month ) {
                            return response()->json([
                                'error' => true,
                                'session_live' => false,
                                'message' => tr('card_expired')
                            ]);
                            exit;
                        }
                    }
                }
                // check if card is expired - END

                if( $user_card && $user_card->is_default )
                {

                    $video = $getLiveVideo;

                    // Flat joining fees
                    $total = $getLiveVideo->amount;

                    // Get the key from settings table
                    $stripe_secret_key = Setting::get('stripe_secret_key');

                    $customer_id = $user_card->customer_id;

                    // Get card token
                    $pmt_mth_id = $user_card->card_token;

                    //set api key
                    \Stripe\Stripe::setApiKey($stripe_secret_key);

                    try {
                        $charge_price = $total * 100;

                        $PaymentIntent = \Stripe\PaymentIntent::create([
                            'amount' => $charge_price,
                            'currency' => 'usd',
                            'customer' => $customer_id,
                            'payment_method' => $pmt_mth_id,
                            'off_session' => true,
                            'confirm' => true,
                            "description"=> "Payment for Cook session by customer: ".$customer_id,
                        ]);

                        $payment_id = $PaymentIntent->id;
                        $amount = $PaymentIntent->amount/100;
                        $paid_status = $PaymentIntent['charges']['data'][0]['paid'];
                        $is_coupon_applied = COUPON_NOT_APPLIED;

                        if( $paid_status ) {
                            $user_payment = new LiveVideoPayment;
                            $user_payment->payment_id  = $payment_id;
                            $user_payment->user_id = $getLiveVideo->user_id;
                            $user_payment->live_video_viewer_id = Auth::user()->id;
                            $user_payment->live_video_id = $getLiveVideo->id;
                            $user_payment->status = PAID_STATUS;
                            $user_payment->payment_mode = CARD;
                            $user_payment->currency = Setting::get('currency');
                            $user_payment->is_coupon_applied = $is_coupon_applied;
                            $user_payment->amount = $amount;
                            $user_payment->minutes = $getLiveVideo->no_of_minutes;

                            // Commission Spilit
                            $admin_commission = Setting::get('admin_commission')/100;
                            $admin_amount = $amount * $admin_commission;

                            $user_amount = $amount - $admin_amount;

                            $user_payment->admin_amount = $admin_amount;
                            $user_payment->user_amount = $user_amount;
                            $user_payment->save();
                            // Commission Spilit Completed

                            // Get previous transactiton data
                            $charges_data =  $PaymentIntent['charges']['data'];

                            // Get previous payment's id to use later in split payment
                            $source_transaction_id = $charges_data[0]['id'];

                            // Split payment to service provider
                            $error_array = array();

                            // Get connect account id of service provider
                            $host = User::find( $getLiveVideo->user_id );

                            try {
                                $client_price = $user_amount * 100;

                                $transfer = \Stripe\Transfer::create([
                                    'amount' => $client_price,
                                    'currency' => 'usd',
                                    'destination' => $host->stripeAccountId,
                                    "source_transaction" => $source_transaction_id
                                ]);

                            } catch( \Stripe\Exception\CardException $e ) {

                                // Since it's a decline, \Stripe\Exception\CardException will be caught
                                $error_msg = 'Message: '.$e->getError()->message;
                                return response()->json([
                                    'error' => true,
                                    'session_live' => false,
                                    'message' =>$error_msg
                                ]);
                                exit;
                            } catch( \Stripe\Exception\RateLimitException $e ) {

                                $error_msg = 'Message: '.$e->getError()->message;
                                return response()->json([
                                    'error' => true,
                                    'session_live' => false,
                                    'message' =>$error_msg
                                ]);
                                exit;
                            } catch( \Stripe\Exception\InvalidRequestException $e ) {

                                // Invalid parameters were supplied to Stripe's API
                                $error_msg = 'Message: '.$e->getError()->message;
                                return response()->json([
                                    'error' => true,
                                    'session_live' => false,
                                    'message' =>$error_msg
                                ]);
                                exit;
                            } catch( \Stripe\Exception\AuthenticationException $e ) {

                                $error_msg = 'Message: '.$e->getError()->message;
                                return response()->json([
                                    'error' => true,
                                    'session_live' => false,
                                    'message' =>$error_msg
                                ]);
                                exit;
                            } catch( \Stripe\Exception\ApiConnectionException $e ) {

                                $error_msg = 'Message: '.$e->getError()->message;
                                return response()->json([
                                    'error' => true,
                                    'session_live' => false,
                                    'message' =>$error_msg
                                ]);
                                exit;
                            } catch( \Stripe\Exception\ApiErrorException $e ) {
                                $error_msg = 'Message: '.$e->getError()->message;
                                return response()->json([
                                    'error' => true,
                                    'session_live' => false,
                                    'message' =>$error_msg
                                ]);
                                exit;
                            } catch( Exception $e ) {
                                // Something else happened, completely unrelated to Stripe
                                $error_msg = 'Message: '.$e->getError()->message;
                                return response()->json([
                                    'error' => true,
                                    'session_live' => false,
                                    'message' =>$error_msg
                                ]);
                                exit;
                            }

                            if( $user = User::find( $user_payment->user_id ) ) {
                                $user->total_admin_amount = $user->total_admin_amount + $admin_amount;
                                $user->total_user_amount = $user->total_user_amount + $user_amount;
                                $user->remaining_amount = $user->remaining_amount + $user_amount;
                                $user->total_amount = $user->total_amount + $total;
                                $user->save();
                                add_to_redeem($user->id, $user_amount);
                            }

                            $previous_user = 0;
                            $start_time = $session_start_time;
                            $que_status = 1;

                            //for store waiting userlist
                            $waitList = new WaitList();
                            $waitList->live_video_id = $getLiveVideo->id;
                            $waitList->user_id = $getLiveVideo->user_id;
                            $waitList->live_video_viewer_id = Auth::user()->id;
                            $waitList->payment_id = $payment_id;
                            $waitList->will_video_minute = $getLiveVideo->no_of_minutes;
                            $waitList->start_time = $start_time;
                            $waitList->previous_user = $previous_user;
                            $waitList->que_status = $que_status;
                            $waitList->is_one_to_many = 1;
                            $waitList->save();
                            //status default is 0 so means not striming

                            //waiting id store in session for security
                            session( ['waiting_list_id' => $waitList->id] );

                            return response()->json([
                                'error' => false,
                                'message' => "Session booked successfully",
                                'video_unique_id' => $getLiveVideo->unique_id,
                                'w_id' => $waitList->id
                            ]);
                        } else {
                            return back()->with('flash_error', Helper::get_error_message(903));
                        }
                    } catch( \Stripe\StripeInvalidRequestError $e ) {
                        Log::info( print_r( $e, true ) );
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' => Helper::get_error_message(903)
                        ]);
                    }  catch( \Stripe\Exception\CardException $e ) {

                        // Since it's a decline, \Stripe\Exception\CardException will be caught
                        $error_msg = 'Message: '.$e->getError()->message;
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' =>$error_msg
                        ]);
                        exit;
                    } catch( \Stripe\Exception\RateLimitException $e ) {

                        $error_msg = 'Message: '.$e->getError()->message;
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' =>$error_msg
                        ]);
                        exit;
                    } catch( \Stripe\Exception\InvalidRequestException $e ) {

                        // Invalid parameters were supplied to Stripe's API
                        $error_msg = 'Message: '.$e->getError()->message;
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' =>$error_msg
                        ]);
                        exit;
                    } catch( \Stripe\Exception\AuthenticationException $e ) {

                        $error_msg = 'Message: '.$e->getError()->message;
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' =>$error_msg
                        ]);
                        exit;
                    } catch( \Stripe\Exception\ApiConnectionException $e ) {

                        $error_msg = 'Message: '.$e->getError()->message;
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' =>$error_msg
                        ]);
                        exit;
                    } catch( \Stripe\Exception\ApiErrorException $e ) {
                        $error_msg = 'Message: '.$e->getError()->message;
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' =>$error_msg
                        ]);
                        exit;
                    } catch( Exception $e ) {
                        // Something else happened, completely unrelated to Stripe
                        $error_msg = 'Message: '.$e->getMessage();
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' =>$error_msg
                        ]);
                        exit;
                    }

                } else {
                    return response()->json([
                        'error' => true,
                        'session_live' => false,
                        'message' => tr('no_default_card_available')
                    ]);
                }
            } else {
                return response()->json([
                    'error' => true,
                    'card_error' => true,
                    'session_live' => false,
                    'message' => tr('no_default_card_available')
                ]);
                exit;
            }
        }else{

            $user_payment = new LiveVideoPayment;
            $user_payment->payment_id = 0;
            $user_payment->user_id = $getLiveVideo->user_id;
            $user_payment->live_video_viewer_id = Auth::user()->id;
            $user_payment->live_video_id = $getLiveVideo->id;
            $user_payment->status = PAID_STATUS;
            $user_payment->payment_mode = 'Free';
            $user_payment->currency = Setting::get('currency');
            $user_payment->is_coupon_applied = 0;
            $user_payment->amount = 0;
            $user_payment->minutes = $getLiveVideo->no_of_minutes;

            $user_payment->admin_amount = 0;
            $user_payment->user_amount = 0;
            $user_payment->save();

            $previous_user = 0;
            $start_time = $session_start_time;
            $que_status = 1;

            $waitList = new WaitList();
            $waitList->live_video_id = $getLiveVideo->id;
            $waitList->user_id = $getLiveVideo->user_id;
            $waitList->live_video_viewer_id = Auth::user()->id;
            $waitList->payment_id = 0;
            $waitList->will_video_minute = $getLiveVideo->no_of_minutes;
            $waitList->start_time = $start_time;
            $waitList->previous_user = $previous_user;
            $waitList->que_status = $que_status;
            $waitList->is_one_to_many = 1;
            $waitList->save();
            //status default is 0 so means not striming

            //waiting id store in session for security
            session(['waiting_list_id' => $waitList->id]);

            return response()->json([
                'error' => false,
                'message' => "Session booked successfully",
                'video_unique_id' => $getLiveVideo->unique_id,
                'w_id' => $waitList->id
            ]);

        }
    }

    // Pay and book live session
    public function payForLiveSession( Request $request )
    {
        $video_id = $request->video_id;
        $subscriber_timezone = $request->timezone;

        date_default_timezone_set( $subscriber_timezone );

        // Get live video details
        $getLiveVideo = LiveVideo::where( 'id', $video_id )->first();
        $session_type=$getLiveVideo->session_type;
        $session_start_time = date( "Y-m-d H:i:s", strtotime( $getLiveVideo->session_date." ".$getLiveVideo->start_time ) );

        // Check if session exists or not -START
        if( empty( $getLiveVideo ) ) {
            return response()->json([
                'error' => true,
                'session_live' => false,
                'message' => tr("video_not_found")
            ]);
            exit;
        }
        // Check if session exists or not -END

        // Check if session is booked already - START
        $checkIfSessionBooked = WaitList::where([
            [ 'live_video_id', $video_id ],
            [ 'live_video_viewer_id', Auth::user()->id ],
            [ 'is_one_to_many', 1 ]
        ])->count();

        if( $checkIfSessionBooked == 1 ) {
            return response()->json([
                'error' => true,
                'session_live' => false,
                'message' => "Session is already booked . . ."
            ]);
            exit;
        }
        // Check if session is booked already - END

        // Check if seats are available or not - START
        $total_user_join = $getLiveVideo->total_user_join;

        $UsersJoined = WaitList::where([
            [ 'live_video_id', $video_id ],
            [ 'is_one_to_many', 1 ]
        ])->count();

        if( $UsersJoined == $total_user_join ) {
            return response()->json([
                'error' => true,
                'session_live' => false,
                'message' => "Video streaming queue is already full . . ."
            ]);
            exit;
        }
        // Check if seats are available or not - END
        if($session_type==1) {
            if( Auth::user()->card_id ) {

                $user_card = Card::find( Auth::user()->card_id );

                if( empty( $user_card ) ) {
                    return back()->with('flash_error', tr('no_default_card_available'));
                }

                // check if card is expired - START
                $cur_year = date("y");
                $cur_month = date("m");

                if( $cur_year > $user_card->year ) {
                    return response()->json([
                        'error' => true,
                        'session_live' => false,
                        'message' => tr('card_expired')
                    ]);
                    exit;
                } else {
                    if( $cur_year == $user_card->year  ) {
                        if( $cur_month > $user_card->month ) {
                            return response()->json([
                                'error' => true,
                                'session_live' => false,
                                'message' => tr('card_expired')
                            ]);
                            exit;
                        }
                    }
                }
                // check if card is expired - END

                if( $user_card && $user_card->is_default )
                {

                    $video = $getLiveVideo;

                    // Flat joining fees
                    $total = $getLiveVideo->amount;

                    // Get the key from settings table
                    $stripe_secret_key = Setting::get('stripe_secret_key');

                    $customer_id = $user_card->customer_id;

                    // Get card token
                    $pmt_mth_id = $user_card->card_token;

                    //set api key
                    \Stripe\Stripe::setApiKey($stripe_secret_key);

                    try {
                        $charge_price = $total * 100;

                        $PaymentIntent = \Stripe\PaymentIntent::create([
                            'amount' => $charge_price,
                            'currency' => 'usd',
                            'customer' => $customer_id,
                            'payment_method' => $pmt_mth_id,
                            'off_session' => true,
                            'confirm' => true,
                            "description"=> "Payment for Cook session by customer: ".$customer_id,
                        ]);

                        $payment_id = $PaymentIntent->id;
                        $amount = $PaymentIntent->amount/100;
                        $paid_status = $PaymentIntent['charges']['data'][0]['paid'];
                        $is_coupon_applied = COUPON_NOT_APPLIED;

                        if( $paid_status ) {
                            $user_payment = new LiveVideoPayment;
                            $user_payment->payment_id  = $payment_id;
                            $user_payment->user_id = $getLiveVideo->user_id;
                            $user_payment->live_video_viewer_id = Auth::user()->id;
                            $user_payment->live_video_id = $getLiveVideo->id;
                            $user_payment->status = PAID_STATUS;
                            $user_payment->payment_mode = CARD;
                            $user_payment->currency = Setting::get('currency');
                            $user_payment->is_coupon_applied = $is_coupon_applied;
                            $user_payment->amount = $amount;
                            $user_payment->minutes = $getLiveVideo->no_of_minutes;

                            // Commission Spilit
                            $admin_commission = Setting::get('admin_commission')/100;
                            $admin_amount = $amount * $admin_commission;

                            $user_amount = $amount - $admin_amount;

                            $user_payment->admin_amount = $admin_amount;
                            $user_payment->user_amount = $user_amount;
                            $user_payment->save();
                            // Commission Spilit Completed

                            // Get previous transactiton data
                            $charges_data =  $PaymentIntent['charges']['data'];

                            // Get previous payment's id to use later in split payment
                            $source_transaction_id = $charges_data[0]['id'];

                            // Split payment to service provider
                            $error_array = array();

                            // Get connect account id of service provider
                            $host = User::find( $getLiveVideo->user_id );

                            try {
                                $client_price = $user_amount * 100;

                                $transfer = \Stripe\Transfer::create([
                                    'amount' => $client_price,
                                    'currency' => 'usd',
                                    'destination' => $host->stripeAccountId,
                                    "source_transaction" => $source_transaction_id
                                ]);

                            } catch( \Stripe\Exception\CardException $e ) {

                                // Since it's a decline, \Stripe\Exception\CardException will be caught
                                $error_msg = 'Message: '.$e->getError()->message;
                                return response()->json([
                                    'error' => true,
                                    'session_live' => false,
                                    'message' =>$error_msg
                                ]);
                                exit;
                            } catch( \Stripe\Exception\RateLimitException $e ) {

                                $error_msg = 'Message: '.$e->getError()->message;
                                return response()->json([
                                    'error' => true,
                                    'session_live' => false,
                                    'message' =>$error_msg
                                ]);
                                exit;
                            } catch( \Stripe\Exception\InvalidRequestException $e ) {

                                // Invalid parameters were supplied to Stripe's API
                                $error_msg = 'Message: '.$e->getError()->message;
                                return response()->json([
                                    'error' => true,
                                    'session_live' => false,
                                    'message' =>$error_msg
                                ]);
                                exit;
                            } catch( \Stripe\Exception\AuthenticationException $e ) {

                                $error_msg = 'Message: '.$e->getError()->message;
                                return response()->json([
                                    'error' => true,
                                    'session_live' => false,
                                    'message' =>$error_msg
                                ]);
                                exit;
                            } catch( \Stripe\Exception\ApiConnectionException $e ) {

                                $error_msg = 'Message: '.$e->getError()->message;
                                return response()->json([
                                    'error' => true,
                                    'session_live' => false,
                                    'message' =>$error_msg
                                ]);
                                exit;
                            } catch( \Stripe\Exception\ApiErrorException $e ) {
                                $error_msg = 'Message: '.$e->getError()->message;
                                return response()->json([
                                    'error' => true,
                                    'session_live' => false,
                                    'message' =>$error_msg
                                ]);
                                exit;
                            } catch( Exception $e ) {
                                // Something else happened, completely unrelated to Stripe
                                $error_msg = 'Message: '.$e->getError()->message;
                                return response()->json([
                                    'error' => true,
                                    'session_live' => false,
                                    'message' =>$error_msg
                                ]);
                                exit;
                            }

                            if( $user = User::find( $user_payment->user_id ) ) {
                                $user->total_admin_amount = $user->total_admin_amount + $admin_amount;
                                $user->total_user_amount = $user->total_user_amount + $user_amount;
                                $user->remaining_amount = $user->remaining_amount + $user_amount;
                                $user->total_amount = $user->total_amount + $total;
                                $user->save();
                                add_to_redeem($user->id, $user_amount);
                            }

                            $previous_user = 0;
                            $start_time = $session_start_time;
                            $que_status = 1;

                            //for store waiting userlist
                            $waitList = new WaitList();
                            $waitList->live_video_id = $getLiveVideo->id;
                            $waitList->user_id = $getLiveVideo->user_id;
                            $waitList->live_video_viewer_id = Auth::user()->id;
                            $waitList->payment_id = $payment_id;
                            $waitList->will_video_minute = $getLiveVideo->no_of_minutes;
                            $waitList->start_time = $start_time;
                            $waitList->previous_user = $previous_user;
                            $waitList->que_status = $que_status;
                            $waitList->is_one_to_many = 1;
                            $waitList->save();
                            //status default is 0 so means not striming

                            //waiting id store in session for security
                            session( ['waiting_list_id' => $waitList->id] );

                            return response()->json([
                                'error' => false,
                                'message' => "Session booked successfully",
                                'video_unique_id' => $getLiveVideo->unique_id,
                                'w_id' => $waitList->id
                            ]);
                        } else {
                            return back()->with('flash_error', Helper::get_error_message(903));
                        }
                    } catch( \Stripe\StripeInvalidRequestError $e ) {
                        Log::info( print_r( $e, true ) );
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' => Helper::get_error_message(903)
                        ]);
                    }  catch( \Stripe\Exception\CardException $e ) {

                        // Since it's a decline, \Stripe\Exception\CardException will be caught
                        $error_msg = 'Message: '.$e->getError()->message;
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' =>$error_msg
                        ]);
                        exit;
                    } catch( \Stripe\Exception\RateLimitException $e ) {

                        $error_msg = 'Message: '.$e->getError()->message;
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' =>$error_msg
                        ]);
                        exit;
                    } catch( \Stripe\Exception\InvalidRequestException $e ) {

                        // Invalid parameters were supplied to Stripe's API
                        $error_msg = 'Message: '.$e->getError()->message;
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' =>$error_msg
                        ]);
                        exit;
                    } catch( \Stripe\Exception\AuthenticationException $e ) {

                        $error_msg = 'Message: '.$e->getError()->message;
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' =>$error_msg
                        ]);
                        exit;
                    } catch( \Stripe\Exception\ApiConnectionException $e ) {

                        $error_msg = 'Message: '.$e->getError()->message;
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' =>$error_msg
                        ]);
                        exit;
                    } catch( \Stripe\Exception\ApiErrorException $e ) {
                        $error_msg = 'Message: '.$e->getError()->message;
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' =>$error_msg
                        ]);
                        exit;
                    } catch( Exception $e ) {
                        // Something else happened, completely unrelated to Stripe
                        $error_msg = 'Message: '.$e->getMessage();
                        return response()->json([
                            'error' => true,
                            'session_live' => false,
                            'message' =>$error_msg
                        ]);
                        exit;
                    }

                } else {
                    return response()->json([
                        'error' => true,
                        'session_live' => false,
                        'message' => tr('no_default_card_available')
                    ]);
                }
            } else {
                return response()->json([
                    'error' => true,
                    'card_error' => true,
                    'session_live' => false,
                    'message' => tr('no_default_card_available')
                ]);
                exit;
            }
        }else{

            $user_payment = new LiveVideoPayment;
            $user_payment->payment_id = 0;
            $user_payment->user_id = $getLiveVideo->user_id;
            $user_payment->live_video_viewer_id = Auth::user()->id;
            $user_payment->live_video_id = $getLiveVideo->id;
            $user_payment->status = PAID_STATUS;
            $user_payment->payment_mode = 'Free';
            $user_payment->currency = Setting::get('currency');
            $user_payment->is_coupon_applied = 0;
            $user_payment->amount = 0;
            $user_payment->minutes = $getLiveVideo->no_of_minutes;

            $user_payment->admin_amount = 0;
            $user_payment->user_amount = 0;
            $user_payment->save();

            $previous_user = 0;
            $start_time = $session_start_time;
            $que_status = 1;

            $waitList = new WaitList();
            $waitList->live_video_id = $getLiveVideo->id;
            $waitList->user_id = $getLiveVideo->user_id;
            $waitList->live_video_viewer_id = Auth::user()->id;
            $waitList->payment_id = 0;
            $waitList->will_video_minute = $getLiveVideo->no_of_minutes;
            $waitList->start_time = $start_time;
            $waitList->previous_user = $previous_user;
            $waitList->que_status = $que_status;
            $waitList->is_one_to_many = 1;
            $waitList->save();
            //status default is 0 so means not striming

            //waiting id store in session for security
            session(['waiting_list_id' => $waitList->id]);

            return response()->json([
                'error' => false,
                'message' => "Session booked successfully",
                'video_unique_id' => $getLiveVideo->unique_id,
                'w_id' => $waitList->id
            ]);

        }
    }

    // redirect to Cook session waiting page publisher
    public function waitingGSSubscriber( $unique_id, $w_id )
    {
        $header_categories = $this->getHeaderCategories();
        $user_timezone=getIpTimezone();
        // Get all Cook session data if exists
        $grp_session = LiveVideo::select('id','unique_id','session_date','start_time','end_time','is_streaming','timezone')->where( 'unique_id', $unique_id )->get()->toArray();

        if( count( $grp_session ) == 1 ) {
            /*$session_start_time = date("m/d/Y", strtotime( $grp_session[0]['session_date'] ) )." ".$grp_session[0]['start_time'];
            $session_end_time = date("m/d/Y", strtotime( $grp_session[0]['session_date'] ) )." ".$grp_session[0]['end_time'];*/

            $session_timezone=$grp_session[0]['timezone'];
            //$session_start_time = date("m/d/Y", strtotime( $grp_session[0]['session_date'] ) )." ".$grp_session[0]['start_time'];
            $session_start_time = date( "Y-m-d H:i:s", strtotime( $grp_session[0]['session_date']." ".$grp_session[0]['start_time'] ) );
            //$session_end_time = date("m/d/Y", strtotime( $grp_session[0]['session_date'] ) )." ".$grp_session[0]['end_time'];
            $session_end_time = date( "Y-m-d H:i:s", strtotime( $grp_session[0]['session_date']." ".$grp_session[0]['end_time'] ) );
            //dd($user_timezone);
            $new_session_start_time=Carbon::createFromFormat('Y-m-d H:i:s', $session_start_time, $session_timezone)
                ->setTimezone($user_timezone)->format('m/d/Y H:i:s');
            $new_session_end_time=Carbon::createFromFormat('Y-m-d H:i:s', $session_end_time, $session_timezone)
                ->setTimezone($user_timezone)->format('m/d/Y H:i:s');
            // get waiting queue data
            $waitData = WaitList::where([
                [ 'id', $w_id ],
                [ 'live_video_viewer_id', Auth::id() ],
                [ 'is_one_to_many', 1 ]
            ])->first();

            // if publisher has not started the video then redirect subscriber to waiting countdown page
            if( $grp_session[0]['is_streaming'] == 0 ) {
                return view('frontend.session.subscriber.full_screen_countdown_subscriber')
                    ->with( 'session_start_time', $new_session_start_time )
                    ->with( 'session_end_time', $new_session_end_time )
                    ->with( 'waitData', $waitData->toArray() )
                    ->with( 'grp_session', $grp_session[0] )
                    ->with( 'session_timezone', $session_timezone )
                    ->with( 'user_timezone', $user_timezone )
                    ->with( 'header_categories', $header_categories );
            } else {
                // if subscriber watched the ad then re join him to session
                if( $waitData->ad_complete ) {
                    $session_rejoin_url = url("ad-complete-gs/".$grp_session[0]['unique_id'].'/'.$waitData->id );
                    return redirect()->to($session_rejoin_url);
                } else {
                    // Session rejoin url
                    $session_rejoin_url = url('groupsession/subscriber/ad')."?unique_id=".$grp_session[0]['unique_id']."&w_id=".$waitData->id;
                    return redirect()->to($session_rejoin_url);
                }
            }
        } else {

        }
    }

    // Go to My Bookings
    public function myBookings()
    {
        // Get header categories
        $header_categories = $this->getHeaderCategories();

        // Subscriber's timezone
        //$user_timezone = Auth::user()->timezone;
        $user_timezone=getIpTimezone();
        date_default_timezone_set( $user_timezone );

        // Get session ids from waitlist table
        $session_ids = WaitList::select('live_video_id')->where([
            [ 'live_video_viewer_id', Auth::id() ],
            [ 'is_one_to_many', 1 ]
        ])->get()->toArray();

        $session_list_arr = array();

        if( count( $session_ids ) > 0 ) {

            $session_ids = array_column( $session_ids , 'live_video_id' );

            // Get all Cook session data of host if exists
            $session_list = LiveVideo::whereIn( 'id', $session_ids )
                ->orderBy( 'session_date', 'DESC' )
                ->get()
                ->map( function( $item ) {

                    // Get wait data of subscriber
                    $item->waitData = array();

                    $waitData = WaitList::where([
                        [ 'live_video_id', $item->id ],
                        [ 'live_video_viewer_id', Auth::id() ],
                        [ 'is_one_to_many', 1 ]
                    ])->first();

                    if( !empty( $waitData ) ) {
                        $item->waitData = $waitData->toArray();
                    }

                    /*$item->session_start_time = date( "Y-m-d H:i:s", strtotime( $item->session_date." ".$item->start_time ) );
                    $item->session_end_time = date( "Y-m-d H:i:s", strtotime( $item->session_date." ".$item->end_time ) );*/
                    $user_timezone=getIpTimezone();
                    $session_start_time = date( "Y-m-d H:i:s", strtotime( $item->session_date." ".$item->start_time ) );
                    $session_end_time = date( "Y-m-d H:i:s", strtotime( $item->session_date." ".$item->end_time ) );
                    if($item->timezone==null){
                        $session_timezone=getIpTimezone();
                    }else{
                        $session_timezone=$item->timezone;
                    }
                    $item->session_start_time=Carbon::createFromFormat('Y-m-d H:i:s', $session_start_time, $session_timezone)
                        ->setTimezone($user_timezone)->format('Y-m-d H:i:s');
                    $item->new_date=Carbon::createFromFormat('Y-m-d H:i:s', $session_start_time, $session_timezone)
                        ->setTimezone($user_timezone)->format('Y-m-d');
                    $item->session_end_time=Carbon::createFromFormat('Y-m-d H:i:s', $session_end_time, $session_timezone)
                        ->setTimezone($user_timezone)->format('Y-m-d H:i:s');
                    // Check if users joined this session
                    $item->users_joined = WaitList::where( 'live_video_id', $item->id )->get()->count();

                    // get host picture
                    $item->host = array();

                    $host = User::select('id','picture','name','is_admin_verified')->where( 'id', $item->user_id )->first();

                    if( !empty( $host ) ) {
                        $item->host = $host->toArray();
                    }

                    return $item;
                })
                ->toArray();

            if( count( $session_list ) > 0 ) {
                foreach( $session_list as $key => $value ) {

                    if( $value['session_end_time'] < date( "Y-m-d H:i:s" ) ) {
                        continue;
                    }

                    $session_list_arr[$key]['id'] = $value['id'];
                    $session_list_arr[$key]['unique_id'] = $value['unique_id'];
                    $session_list_arr[$key]['title'] = ucWords( $value['title'] );
                    $session_list_arr[$key]['session_type'] =$value['session_type'];
                    $session_list_arr[$key]['amount'] = number_format( $value['amount'], 2 );
                    $session_list_arr[$key]['session_date'] = date( "d M, Y", strtotime( $value['new_date'] ) );
                    $session_list_arr[$key]['start_time'] = date( "h:i A", strtotime( $value['session_start_time'] ) );
                    $session_list_arr[$key]['end_time'] = date( "h:i A", strtotime( $value['session_end_time'] ) );
                    $session_list_arr[$key]['users_joined'] = $value['users_joined'];
                    $session_list_arr[$key]['total_user_join'] = $value['total_user_join'];
                    $session_list_arr[$key]['description'] = $value['description'];
                    $session_list_arr[$key]['join_url'] = url('groupsession/subscriber/waiting/'.$value['unique_id'].'/'.$value['waitData']['id']);
                    $session_list_arr[$key]['host'] = $value['host'];
                    $session_list_arr[$key]['waitData'] = $value['waitData'];
                    $session_list_arr[$key]['session_end_time'] = $value['session_end_time'];
                    $session_list_arr[$key]['is_invite_only'] = $value['is_invite_only'];
                    $session_list_arr[$key]['cooking_time'] = $value['cooking_time'];
                    $session_list_arr[$key]['snapshot'] = $value['snapshot'] != '' ? $value['snapshot'] : asset('images/live_stream.jpg');
                    $session_list_arr[$key]['video_url'] = $value['video_url'] != '' ? $value['video_url'] : "";
                    $session_list_arr[$key]['type'] = ucfirst( $value['type'] );
                }
            }
        }

        return view( 'frontend.session.subscriber.my_bookings' )
            ->with( 'session_list', $session_list_arr )
            ->with( 'user_timezone', $user_timezone )
            ->with( 'header_categories', $header_categories );
    }

    // Check if host is live
    public function CheckIfHostLive( $unique_id )
    {
        $session = LiveVideo::where( "unique_id", $unique_id )->first();

        if( !empty( $session ) ) {

            if( $session->is_streaming == 1 ) {
                return response()->json([
                    'error' => false
                ]);
            } else {
                return response()->json([
                    'error' => true
                ]);
            }

        } else {
            return response()->json([
                'error' => true
            ]);
        }
    }

    // Redirect subscriber to ad page
    // Ad page before joining subscriber
    public function redirectToAdGS( Request $request )
    {
        $data['unique_id'] = $request->unique_id;
        $data['w_id'] = $request->w_id;
        $data['m'] = "01:30";

        // 15-03-2021
        $subscriber = WaitList::find( $request->w_id );
        $data['session_start_time'] = $subscriber->start_time;
        // 15-03-2021

        // Get live video data
        $liveVideo = LiveVideo::where( "unique_id", $request->unique_id )->get()->toArray();

        if( count( $liveVideo ) == 1 ) {

            // Check if subscriber has already watched ad video
            $checkForUser = WaitList::where([
                [ 'live_video_id', $liveVideo[0]['id'] ],
                [ 'live_video_viewer_id', Auth::id() ],
                [ 'ad_complete', 1 ],
                [ 'is_one_to_many', 1 ]
            ])->count();

            if( $checkForUser == 1 ) {

                $data_arr = array
                (
                    'unique_id' => $request->unique_id,
                    'w_id' => $request->w_id,
                );

                session( ['waiting_list_id' => $request->w_id] );

                return redirect( route( "user.group_session.subscriber.join", $data_arr ) );
            } else {

                // Get category of publisher
                $getPublisher = User::select('occupation')->where( 'id', $liveVideo[0]['user_id'] )->first();

                // Get ads of publisher's category
                $ads = Ads::where( 'status', 1 )
                    ->whereRaw('FIND_IN_SET('.$getPublisher->occupation.',categories)')
                    ->inRandomOrder()
                    ->get()->toArray();

                $ad_to_show = array();

                if( count( $ads ) > 0 ) {
                    // Get 60 second videos
                    $minute_ad = $this->search( $ads, 'duration', '60' );

                    // Get 30 second videos
                    $second_ad = $this->search( $ads, 'duration', '30' );

                    // if there is ad of 60 second duration then take 1 ad or else take two add of 30 seconds
                    if( count( $minute_ad ) > 0 ) {
                        $ad_to_show[] = $minute_ad[0]['ad_path'];
                    } else {

                        // check if there is one or multiple ad of 30 seconds
                        if( count( $second_ad ) == 1 ) {
                            $ad_to_show[0] = $second_ad[0]['ad_path'];
                            $ad_to_show[1] = $second_ad[0]['ad_path'];
                        } else {
                            $ad_to_show[0] = $second_ad[0]['ad_path'];
                            $ad_to_show[1] = $second_ad[1]['ad_path'];
                        }
                    }
                } else {
                    $ad_to_show[] = Setting::get('ad_default');
                }

                $data['ads'] = $ad_to_show;

                return view( 'frontend.session.subscriber.ad', $data );
            }
        } else {
            return redirect( url("publisher/session/over") );
        }
    }

    // Ad complete of subscriber for Cook session
    public function adCompleateGS( $unique_id, $w_id )
    {

        // Get live session data
        $model = LiveVideo::where([
            [ 'unique_id', $unique_id ],
            [ 'is_one_to_many', 1 ]
        ])->first();

        if( !empty( $model ) ) {

            // Get waitlist data
            $getWaitList = WaitList::where([
                [ 'is_one_to_many', 1 ],
                [ 'live_video_id', $model->id ],
                [ 'live_video_viewer_id', Auth::id() ]
            ])->first();

            //for update status
            $waitList =  WaitList::find( $getWaitList->id );
            $waitList->que_status = 0;
            $waitList->ad_complete = 1;
            $waitList->save();

            session( ['waiting_list_id' => $waitList->id] );

            $data = array
            (
                'unique_id' => $unique_id,
                'w_id' => $waitList->id
            );

            return redirect( route( 'user.group_session.subscriber.join', $data ) );
        }
    }

    // Join Cook session once countdown reaches 0
    public function joinGroupSession( Request $request )
    {
        $model = LiveVideo::where([
            [ 'unique_id', $request->unique_id ],
            [ 'status', '!=', DEFAULT_TRUE ],
            [ 'is_one_to_many', 1 ],
        ])
            ->first();

        if( !$model ) {
            \Session::flash( 'err_message', tr('no_live_video_found') );
            return redirect( route( 'user.dashboard' ) );
        }

        // get session id for security
        $value = session('waiting_list_id');
        if( $value != $request->w_id ) {
            abort( 404, 'Unauthorized action.' );
        }

        $waitList = WaitList::where([
            [ 'live_video_id', $model->id ],
            [ 'is_one_to_many', 1 ],
            [ 'live_video_viewer_id', Auth::id() ]
        ])->first();

        if( empty( $waitList ) ) {
            \Session::flash( 'err_message', tr('no_live_video_found') );
            return redirect( route( 'user.dashboard' ) );
        }

        if( $waitList ) {
            if( $waitList->is_compleat == 1 ) {
                \Session::flash( 'err_message', tr('no_live_video_found') );
                return redirect( route('user.dashboard') );
            }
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
            $opentok = new OpenTok( $this->apiKey, $this->apiSecret );

            // session from database
            $session_id = StoreSessions::where([
                [ 'live_video_id', $model->id ],
                [ 'is_one_to_many', 1 ]
            ])->orderBy('id','desc')->first()->session;

            // Set token time from now and session end date
            $now = date("Y-m-d H:i:s");
            $session_end_time = $model->session_date." ".$model->end_time;

            //Generate a Token from just a session_id
            $token = $opentok->generateToken( $session_id, array( 'role' => Role::PUBLISHER, 'data' => 'role:subscriber,wait_id:'.$waitList->id, 'expireTime' => time()+( $model->no_of_minutes * 60 ) ) );

            $data['unique_id'] = $model->unique_id;
            $data['token'] = $token;
            $data['session_id'] = $session_id;
            $data['wait_list_id'] = $waitList->id;
            $data['tokbox_key'] = $this->apiKey;

            // $data = json_encode( $data );

            // Get name of attendee
            $attendee = User::find( $waitList->live_video_viewer_id );
            $data['attendee_name'] = ucWords( $attendee->name );
            $data['attendee_img'] = ucWords( $attendee->picture );
            $data['session_end_time'] = date("m/d/Y", strtotime( $model->session_date ) ).' '.$model->end_time;
            $data['session_title'] = strtoupper( $model->title );
            $data['host'] = User::where( "id", $model->user_id )->first()->toArray();
            $data['user_timezone'] = getIpTimezone();
            if( $model->is_chat_only == 1 ) {
                return view( 'frontend.chat.session.chat_room_subscriber', $data );
            } else {
                return view( 'frontend.session.subscriber.chat_room_subscriber', $data );
            }
        }
    }

    public function saveConnectionID( Request $request )
    {
        $wait_list_id = $request->wait_list_id;
        $connectionId = $request->connectionId;

        $waitList = WaitList::find( $wait_list_id );
        $waitList->connectionId = $connectionId;
        $waitList->save();

        // Get subscriber data
        $subscriber = User::where( 'id', $waitList->live_video_viewer_id )->first();

        return response()->json([
            'error' => false,
            'data' => $subscriber->toArray()
        ]);
    }

    public function removeConnectionID( Request $request )
    {
        $wait_list_id = $request->wait_list_id;
        $connectionId = '';

        $waitList = WaitList::find( $wait_list_id );
        $waitList->connectionId = NULL;
        $waitList->video_status = 0;
        $waitList->save();

        // Get subscriber data
        $subscriber = User::where( 'id', $waitList->live_video_viewer_id )->first();

        return response()->json([
            'error' => false,
            'data' => $subscriber->toArray()
        ]);
    }

    // Update the video signal sent by Main host
    public function updateVideoSignal( Request $request )
    {
        $connectionId = $request->connectionId;
        $w_id = $request->w_id;
        $video_status = $request->video_status;

        // check video status and update waitlist data accordingly
        $update_status = ( $video_status == 'enable' ) ? 1 : 0;

        $waitList = WaitList::find( $w_id );
        $waitList->video_status = $update_status;
        $waitList->save();

        return response()->json([
            'error' => false
        ]);
    }

    // End Cook session either via leave button or on time complete
    public function endGSSubscriber( Request $request )
    {
        $id = $request->unique_id;

        $liveVideo = LiveVideo::where([
            [ 'unique_id', $id ],
            [ 'is_one_to_many', 1 ]
        ])->first();

        //for update status
        $waitList =  WaitList::where([
            [ 'live_video_id', $liveVideo->id ],
            [ 'live_video_viewer_id', Auth::user()->id ],
            [ 'is_one_to_many', 1 ]
        ])->first();

        $waitList->is_compleat = 1;
        $waitList->ad_complete = 1;
        $waitList->que_status = 0;
        $waitList->connectionId = '';
        $waitList->save();

        $getFirstId = WaitList::select( 'id' )
            ->where( 'live_video_id', $liveVideo->id )
            ->orderBy( 'id', 'asc' )->first()->id;

        $getLastId = WaitList::select( 'id' )
            ->where( 'live_video_id', $liveVideo->id )
            ->orderBy( 'id', 'desc' )->first()->id;

        $getBetween = WaitList::select( 'id', 'is_compleat' )
            ->whereBetween( 'id', [ $getFirstId, $getLastId ] )->where( 'is_compleat', 0 )
            ->get();

        if( count( $getBetween ) ) {
            foreach( $getBetween as $val ) {
                $wait = WaitList::find( $val->id );
                $wait->is_compleat = 1;
                $wait->ad_complete = 1;
                $wait->que_status = 0;
                $wait->connectionId = '';
                $wait->manually_compleate = "Yes";
                $wait->save();
            }
        }

        $response['error'] = false;
        $response['message'] = "Session ended successfully.";

        return response()->json( $response );
    }

    // Leave Cook session via leave button
    public function leaveGSSubscriber( Request $request )
    {
        $unique_id = $request->unique_id;
        $wait_list_id = $request->wait_list_id;

        $liveVideo = LiveVideo::where([
            [ 'unique_id', $unique_id ],
            [ 'is_one_to_many', 1 ]
        ])->first();

        //for update status
        $waitList =  WaitList::where([
            [ 'id', $wait_list_id ],
            [ 'live_video_id', $liveVideo->id ],
            [ 'live_video_viewer_id', Auth::user()->id ],
            [ 'is_one_to_many', 1 ]
        ])->first();

        $waitList->is_compleat = 1;
        $waitList->ad_complete = 1;
        $waitList->que_status = 0;
        $waitList->connectionId = '';
        $waitList->video_status = 0;
        $waitList->save();

        $response['error'] = false;
        $response['message'] = "Session left successfully.";

        return response()->json( $response );
    }

    // Get count of subscriber as co host enabled by main host
    public function coHostCount( Request $request )
    {
        $co_host_limit = 7;

        $unique_id = $request->unique_id;

        $liveVideo = LiveVideo::where([
            [ 'unique_id', $unique_id ],
            [ 'is_one_to_many', 1 ]
        ])->first();

        // For Update Status
        $waitList =  WaitList::where([
            [ 'live_video_id', $liveVideo->id ],
            [ 'is_one_to_many', 1 ],
            [ 'video_status', 1 ],
        ])->get()->count();

        if( $waitList == $co_host_limit ) {
            return response()->json([
                'error' => true,
                'message' => 'Co host limit reached. Please disable existing co host to make new co host!'
            ]);
        } else {
            return response()->json([
                'error' => false,
                'message' => 'Co host created successfully!'
            ]);
        }
    }

    // Save or add to wishlist a Cook session
    public function saveSession( $live_video_id )
    {
        // Get session details
        $group_session = LiveVideo::where([
            ["unique_id", $live_video_id ],
            ["is_one_to_many", 1 ],
        ])->first();

        if( !empty( $group_session ) ) {

            // check if same session exist
            $checkDuplicate = SessionWishlist::where([
                [ 'session_id', $group_session->id ],
                [ 'user_id', Auth::id() ],
            ])->get();

            if( $checkDuplicate->count() == 1 ) {
                return response()->json([
                    'error' => true,
                    'message' => "Session already saved!"
                ]);
                exit;
            }

            $session_wishlist = new SessionWishlist();
            $session_wishlist->session_id = $group_session->id;
            $session_wishlist->user_id = Auth::id();
            $session_wishlist->created_at = date("Y-m-d H:i:s");
            $session_wishlist->updated_at = date("Y-m-d H:i:s");
            $session_wishlist->save();

            if( $session_wishlist->save() ) {
                return response()->json([
                    'error' => false,
                    'message' => 'Session saved successfully.'
                ]);
                exit;
            } else {
                return response()->json([
                    'error' => true,
                    'message' => "Something went wrong!"
                ]);
                exit;
            }

        } else {
            return response()->json([
                'error' => true,
                'message' => tr('video_not_found')
            ]);
        }
    }

    // List Cook sessions of publisher
    public function getWishlistSession()
    {
        // Get header categories
        $header_categories = $this->getHeaderCategories();

        // Subscriber's timezone
        $user_timezone = Auth::user()->timezone;
        date_default_timezone_set( $user_timezone );

        // Get session ids from wishlist table
        $session_ids = SessionWishlist::select('session_id')->where( 'user_id', Auth::id() )->get()->toArray();

        $session_list_arr = $this->getWishlistForUser();

        return view( 'frontend.session.subscriber.wishlist' )
            ->with( 'session_list', $session_list_arr )
            ->with( 'user_timezone', $user_timezone )
            ->with( 'header_categories', $header_categories );
    }

    public function getWishlistForUser()
    {
        // Get session ids from wishlist table
        $session_ids = SessionWishlist::select('session_id')->where( 'user_id', Auth::id() )->get()->toArray();

        $session_list_arr = array();

        if( count( $session_ids ) > 0 ) {

            $session_ids = array_column( $session_ids , 'session_id' );

            // Get all Cook session data of host if exists
            $session_list = LiveVideo::whereIn( 'id', $session_ids )
                ->orderBy( 'session_date', 'DESC' )
                ->get()
                ->map( function( $item ) {

                    $item->session_start_time = date( "Y-m-d H:i:s", strtotime( $item->session_date." ".$item->start_time ) );
                    $item->session_end_time = date( "Y-m-d H:i:s", strtotime( $item->session_date." ".$item->end_time ) );

                    // Check if users joined this session
                    $item->users_joined = WaitList::where( 'live_video_id', $item->id )->get()->count();

                    // Get wishlist items
                    $item->wishlist = array();

                    $wishlistdata = SessionWishlist::where([
                        [ 'session_id', $item->id ],
                        [ 'user_id', Auth::id() ]
                    ])->first();

                    if( $wishlistdata->count() > 0 ) {
                        $item->wishlist = $wishlistdata->toArray();
                    }

                    // Check number of users saved token
                    $item->users_saved_session = SessionWishlist::where( 'session_id', $item->id )->get()->count();

                    // Check if session is already booked
                    $item->is_booked = 0;

                    $is_booked = WaitList::where([
                        [ 'live_video_id', $item->id ],
                        [ 'live_video_viewer_id', Auth::id() ]
                    ])->first();

                    if( !empty( $is_booked ) ) {
                        $item->is_booked = 1;
                    }

                    // get host
                    $item->host = array();

                    $host = User::select('id','unique_id','picture','name','is_admin_verified')->where( 'id', $item->user_id )->first();

                    if( !empty( $host ) ) {
                        $item->host = $host->toArray();
                    }

                    return $item;
                })
                ->toArray();

            if( count( $session_list ) > 0 ) {
                foreach( $session_list as $key => $value ) {

                    if( $value['session_end_time'] < date( "Y-m-d H:i:s" ) ) {
                        continue;
                    }

                    $session_list_arr[$key]['id'] = $value['id'];
                    $session_list_arr[$key]['unique_id'] = $value['unique_id'];
                    $session_list_arr[$key]['title'] = ucWords( $value['title'] );
                    $session_list_arr[$key]['amount'] = number_format( $value['amount'], 2 );
                    $session_list_arr[$key]['session_date'] = date( "d M, Y", strtotime( $value['session_date'] ) );
                    $session_list_arr[$key]['start_time'] = date( "h:i A", strtotime( $value['start_time'] ) );
                    $session_list_arr[$key]['end_time'] = date( "h:i A", strtotime( $value['end_time'] ) );
                    $session_list_arr[$key]['users_joined'] = $value['users_joined'];
                    $session_list_arr[$key]['users_saved_session'] = $value['users_saved_session'];
                    $session_list_arr[$key]['total_user_join'] = $value['total_user_join'];
                    $session_list_arr[$key]['description'] = $value['description'];
                    $session_list_arr[$key]['host_name'] = strtoupper( $value['host']['name'] );
                    $session_list_arr[$key]['host_unique_id'] = $value['host']['unique_id'];
                    $session_list_arr[$key]['host_picture'] = $value['host']['picture'];
                    $session_list_arr[$key]['session_end_time'] = $value['session_end_time'];
                    $session_list_arr[$key]['url'] = url( 'groupsession/publisher-sessions' ).'/'.$value['host']['unique_id'].'?unique_id='.$value['unique_id'];
                    $session_list_arr[$key]['wishlist_id'] = $value['wishlist']['id'];
                    $session_list_arr[$key]['is_admin_verified'] = $value['host']['is_admin_verified'];
                    $session_list_arr[$key]['is_invite_only'] = $value['is_invite_only'];
                    $session_list_arr[$key]['is_booked'] = $value['is_booked'];
                    $session_list_arr[$key]['cooking_time'] = $value['cooking_time'];
                    $session_list_arr[$key]['snapshot'] = $value['snapshot'] != '' ? $value['snapshot'] : asset('images/live_stream.jpg');
                    $session_list_arr[$key]['video_url'] = $value['video_url'] != '' ? $value['video_url'] : "";
                    $session_list_arr[$key]['type'] = ucfirst( $value['type'] );
                }
            }
        }
        return $session_list_arr;
    }

    // Remove session from wishlist
    public function removeWishlistSession( $wishlist_id )
    {
        $wishlist = SessionWishlist::find( $wishlist_id );

        if( !empty( $wishlist ) ) {
            if( $wishlist->delete() ) {

                // Subscriber's timezone
                $user_timezone = Auth::user()->timezone;
                date_default_timezone_set( $user_timezone );

                // Get session ids from wishlist table
                $session_ids = SessionWishlist::select('session_id')->where( 'user_id', Auth::id() )->get()->toArray();

                $session_list_arr = $this->getWishlistForUser();

                return response()->json([
                    'error' => false,
                    'message' => 'Session removed successfully.',
                    'data' => $session_list_arr
                ]);
                exit;
            } else {
                return response()->json([
                    'error' => true,
                    'message' => 'Something went wrong, please try again!'
                ]);
                exit;
            }

        } else {
            return response()->json([
                'error' => true,
                'message' => 'Session does not exists!'
            ]);
            exit;
        }
    }

    // Get event trailer and play it in popup
    public function trailer( $id )
    {
        $event = LiveVideo::select('video_url')->where( "id", $id )->first();

        if( !empty( $event ) ) {
            return response()->json([
                'error' => false,
                'video_src' => $event->video_url
            ]);
        } else {
            return response()->json([
                'error' => true,
                'message' => "Event not found!"
            ]);
        }
    }

    // Get disconnect user's information in text only session
    public function getDisconnectedUser( Request $request )
    {
        $conn_data = $request->conn_data;
        $unique_id = $request->unique_id;

        $split_conn_data = explode( ",", $conn_data );

        $role = explode( ":", $split_conn_data[0] );

        if( $role[1] == "subscriber" ) {
            $subsciberObj = explode( ":", $split_conn_data[1] );

            $waitList = WaitList::find( $subsciberObj[1] );

            $subscriber = User::find( $waitList->live_video_viewer_id );
            return response()->json([
                'error' => false,
                'user' => ucWords( $subscriber->name )
            ]);
            exit;
        } else {
            $liveSession = LiveVideo::where( "unique_id", $unique_id )->first();
            $publisher = User::find( $liveSession->user_id );
            return response()->json([
                'error' => false,
                'user' => ucWords( $publisher->name )
            ]);
            exit;
        }
    }

    // Accept invitation to attend group session of publisher
    public function acceptInvitation( $unique_id )
    {
        try {
            // Check if user is logged in
            $is_logged_in = Auth::check();

            if( !$is_logged_in ) {
                return redirect( route( 'user.login.form' ) );
            }

            $condition = [
                [ 'lv.unique_id', $unique_id ],
                [ 'lv.is_one_to_many', 1 ]
            ];

            $event_details = DB::table( 'live_videos as lv' )
                ->join('users as u', 'u.id', '=', 'lv.user_id')
                ->join('occupations as o', 'o.id', '=', 'u.occupation')
                ->select( 'lv.id as event_id', 'lv.type', 'lv.video_url','lv.snapshot', 'lv.cooking_time','lv.is_invite_only', 'lv.unique_id', 'lv.title', 'lv.session_date', 'lv.start_time', 'lv.end_time', 'lv.total_user_join', 'lv.is_featured_event', 'lv.amount', 'lv.description', 'u.id as host_id', 'u.unique_id as user_unique_id', 'u.name', 'u.email', 'u.picture', 'u.is_admin_verified', 'o.id as category_id', 'o.name as category_name' )
                ->where( $condition )
                ->orderBy( 'category_name', 'ASC' )
                ->orderBy( 'u.id', 'ASC' )
                ->get();

            // Check if session exists or not
            if( count( $event_details ) == 0 ) {
                \Session::flash( 'err_message', 'Session not found!');
                return redirect( route( 'user.dashboard' ) );
            }

            $session = json_decode( json_encode( $event_details ), true );

            // check if publisher him self is not going to that page
            if( Auth::id() == $session[0]['host_id'] ) {
                \Session::flash( 'err_message', 'Publisher can not accept his own invitation!');
                return redirect( route( 'user.dashboard' ) );
            }

            foreach( $session as $key => $value ) {
                $session[$key]['unique_id'] = $value['unique_id'];
                $session[$key]['name'] = ucwords( $value['name'] );
                $session[$key]['title'] = ucwords( $value['title'] );
                $session[$key]['session_date'] = date( 'd M Y', strtotime( $value['session_date'] ) );
                $session[$key]['amount'] = number_format( $value['amount'], 2 );
                $session[$key]['url'] = url( 'groupsession/publisher-sessions' ).'/'.$value['user_unique_id'].'?unique_id='.$value['unique_id'];

                // Get number of users joined the session
                $session[$key]['userjoined'] = WaitList::where( 'live_video_id', $value['event_id'] )->get()->count();

                // Get number of users wish listed the session
                $session[$key]['user_wishlisted'] = SessionWishlist::where( 'session_id', $value['event_id'] )->get()->count();
                $session[$key]['video_url'] = $value['video_url'] != '' ? $value['video_url'] : "";
                $session[$key]['is_invite_only'] = $value['is_invite_only'];
                $session[$key]['cooking_time'] = $value['cooking_time'];
                $session[$key]['snapshot'] = $value['snapshot'] != '' ? $value['snapshot'] : asset('images/live_stream.jpg');
                $session[$key]['type'] = ucfirst( $value['type'] );
            }

            // echo "<pre>";print_r( $session );die;

            return view( 'frontend.session.subscriber.publisher_invitation' )
                ->with( 'event', $session[0] );

        } catch( \Exception $e ) {

            $timestamp = Carbon::now()->timestamp;
            \Log::emergency("Error Code: ".$timestamp. " File:" . $e->getFile() . " Line:" . $e->getLine() . " Message:" . $e->getMessage());

            return response()->json([
                'error'   => true,
                'message' => 'Something went wrong, Error Code:'.$timestamp,
            ]);
        }
    }

    // Filter host session by session date
    public function getHostSessionByDate( Request $request )
    {
        try {
            $session_date = $request['sel_date'];
            $host_id = $request['host_id'];

            $data = array();

            $condition = array
            (
                'lv.user_id' => $host_id,
                'lv.is_one_to_many' => 1,
                'lv.session_date' => $session_date
            );

            $events = DB::table( 'live_videos as lv' )
                ->join('users as u', 'u.id', '=', 'lv.user_id')
                ->join('occupations as o', 'o.id', '=', 'u.occupation')
                ->select( 'lv.id as event_id', 'lv.unique_id', 'lv.title', 'lv.session_date', 'lv.start_time', 'lv.end_time', 'lv.total_user_join', 'lv.is_featured_event','lv.session_type', 'lv.amount', 'lv.description','lv.snapshot', 'u.id as host_id', 'u.unique_id as user_unique_id', 'u.name', 'u.email', 'u.picture', 'u.is_admin_verified', 'u.is_admin_verified', 'o.id as category_id', 'o.name as category_name' )
                ->where( $condition )
                ->where([
                    [ 'u.id', '!=', Auth::id() ]
                ])
                ->orderBy( 'category_name', 'ASC' )
                ->orderBy( 'u.id', 'ASC' )
                ->get();

            //dd($events);
            if( count( $events ) > 0 ) {

                $events = json_decode( json_encode( $events ), true );

                foreach( $events as $key => $value ) {

                    $username = ucwords( $value['name'] );

                    if( $value['is_admin_verified'] ) {
                        $username .= ' <img src="'.asset('uploads/verified-user.png').'" class="blue-tick">';
                    }
                    $amount='';
                    if($value['session_type']==1){
                        $amount= '$'.number_format( $value['amount'], 2 );
                    }else{
                        $amount= 'Free';
                    }
                    $data[] = array
                    (
                        ucwords( $value['title'] ),
                        date( 'd M Y', strtotime( $value['session_date'] ) ),
                        $amount,
                        '<a href="'.url( 'groupsession/subscriber/session-detail' ).'/'.$value['unique_id'].'" class="btn btn-success">View</a>'
                    );
                }
            }

            if( count( $data ) > 0 ) {
                return response()->json([
                    'error' => false,
                    'data' => $data
                ]);
                exit;
            } else {
                return response()->json([
                    'error' => true,
                    'data' => array(),
                    'message' => "No events found!"
                ]);
                exit;
            }
        } catch( \Exception $e ) {

            $timestamp = Carbon::now()->timestamp;
            \Log::emergency("Error Code: ".$timestamp. " File:" . $e->getFile() . " Line:" . $e->getLine() . " Message:" . $e->getMessage());

            return response()->json([
                'error'   => true,
                'message' => 'Something went wrong, Error Code:'.$timestamp,
            ]);
        }
    }

    // Go to session details page
    public function detailPage( $event_id )
    {
        if( !Auth::check() ) {
            return redirect( route('user.login.form') );
        }
        $user_id=Auth::id();
        $new_date=Carbon::now()->format('d.m.Y');
        $user_timezone=getIpTimezone();
        //$date = new DateTime("now", new DateTimeZone(getUserTimezone($user_id)) );
        $date = new DateTime("now", new DateTimeZone($user_timezone) );
        $today_date=$date->format('Y-m-d');

        $condition = [
            [ 'u.id', '!=', Auth::id() ],
            [ 'lv.session_date', '>=', $today_date ],
            [ 'lv.unique_id', $event_id ],
            [ 'lv.is_one_to_many', 1 ],
        ];

        $event_details = DB::table( 'live_videos as lv' )
            ->join('users as u', 'u.id', '=', 'lv.user_id')
            ->join('occupations as o', 'o.id', '=', 'u.occupation')
            ->select( 'lv.id as event_id', 'lv.type', 'lv.video_url', 'lv.snapshot', 'lv.cooking_time','lv.is_invite_only', 'lv.unique_id', 'lv.title', 'lv.session_date', 'lv.start_time', 'lv.end_time', 'lv.total_user_join', 'lv.is_featured_event','lv.session_type', 'lv.amount', 'lv.description','lv.adult_session','lv.timezone', 'u.id as host_id', 'u.unique_id as user_unique_id', 'u.name', 'u.email', 'u.picture', 'u.is_admin_verified', 'o.id as category_id', 'o.name as category_name' )
            ->where( $condition )
            ->orderBy( 'category_name', 'ASC' )
            ->orderBy( 'u.id', 'ASC' )
            ->get();

        $events = json_decode( json_encode( $event_details ), true );

        foreach( $events as $key => $value ) {
            $start_time = $value['start_time'];
            $end_time = $value['end_time'];
            $session_start_time = date( "Y-m-d H:i:s", strtotime( $value['session_date']." ".$value['start_time'] ) );
            $new_start_time=Carbon::createFromFormat('H:i:s', $start_time, $value['timezone'])
                ->setTimezone($user_timezone)->format('H:i:s');
            //dd($new_start_time);
            $new_date=Carbon::createFromFormat('Y-m-d H:i:s', $session_start_time, $value['timezone'])
                ->setTimezone($user_timezone)->format('Y-m-d');

            $new_end_time=Carbon::createFromFormat('H:i:s', $end_time, $value['timezone'])
                ->setTimezone($user_timezone)->format('H:i:s');


            $events[$key]['name'] = ucwords( $value['name'] );
            $events[$key]['title'] = ucwords( $value['title'] );
            //$events[$key]['session_date'] = date( 'd M Y', strtotime( $value['session_date'] ) );
            $events[$key]['session_date'] = date( 'd M Y', strtotime( $new_date ) );
            $events[$key]['session_type'] = $value['session_type'];
            $events[$key]['amount'] = number_format( $value['amount'], 2 );
            $events[$key]['url'] = url( 'groupsession/publisher-sessions' ).'/'.$value['user_unique_id'].'?unique_id='.$value['unique_id'];

            // Get number of users joined the session
            $events[$key]['userjoined'] = WaitList::where( 'live_video_id', $value['event_id'] )->get()->count();

            // Get if logged-in user joined the session or not
            $events[$key]['isbooked'] = WaitList::where( 'live_video_id', $value['event_id'] )->where( 'live_video_viewer_id', $user_id )->get()->count();

            // Get number of users wish listed the session
            $events[$key]['user_wishlisted'] = SessionWishlist::where( 'session_id', $value['event_id'] )->get()->count();
            $events[$key]['video_url'] = $value['video_url'] != '' ? $value['video_url'] : "";
            /*$events[$key]['start_time'] = date( "h:i A", strtotime( $value['start_time'] ) );
            $events[$key]['end_time'] = date( "h:i A", strtotime( $value['end_time'] ) );*/
            $events[$key]['start_time'] = date( "h:i A", strtotime( $new_start_time ) );
            $events[$key]['end_time'] = date( "h:i A", strtotime( $new_end_time ) );

            $events[$key]['video_url'] = $value['video_url'] != '' ? $value['video_url'] : "";
            $events[$key]['is_invite_only'] = $value['is_invite_only'];
            $events[$key]['cooking_time'] = $value['cooking_time'];
            $events[$key]['snapshot'] = $value['snapshot'] != '' ? $value['snapshot'] : asset('images/live_stream.jpg');
            $events[$key]['type'] = ucfirst( $value['type'] );
            $events[$key]['adult_session'] = $value['adult_session'];
        }

        return view('frontend.session.subscriber.session_details')
            ->with( 'event', $events[0] );
    }
    /*************************************COOK SESSION*************************************/


    /*************************************Other Functions*************************************/
    public function convertToHoursMinsSeconds($time, $format = '%02d:%02d:%02d')
    {
        if ($time < 1)
        {
            return;
        }

        $hours = floor($time / 60);
        $minutes = ($time % 60);
        $seconds = "00";
        return sprintf($format, $hours, $minutes, $seconds);
    }

    private function getTimeDiff( $time1, $time2 )
    {
        $interval = $time1->diff($time2);
        $result = $interval->format('%H:%I:%S');
        return $result;
    }

    // Convert H:i:s to miliseconds
    private function convertToMS( $string )
    {
        $time   = explode( ":", $string );

        $hour   = $time[0] * 60 * 60 * 1000;
        $minute = $time[1] * 60 * 1000;
        $sec    = $time[2] * 1000;

        $result = $hour + $minute + $sec;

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
    /*************************************Other Functions*************************************/

}