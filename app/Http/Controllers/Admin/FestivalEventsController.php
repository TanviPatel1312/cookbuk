<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\IngredientCategories;
use App\IngredientSubCategories;
use App\LiveVideosIngredients;
use App\Timezone;
use Illuminate\Http\Request;
use App\Requests;
use App\Admin;
use App\User;
use App\Settings;
use App\LiveVideo;
use App\WaitList;
use App\Festivals;
use App\SessionWishlist;
use App\Helpers\Helper;
use Validator;
use Auth;
use Setting;
use Log;
use DB;
use Exception;
use App\Traits\DatatablTrait;
use File;
use App\Occupation;
use Carbon\Carbon;

class FestivalEventsController extends Controller {
    use DatatablTrait;

    public function __construct()
    {
        $this->middleware('admin');
    }

    /**
     * To Load all the users
     * @created By - shobana
     * @updated by -
     */
    public function index()
    {
        return view('admin.festivals.events.index');
    }

    // Get paid for minutes data for datatable
    public function list( Request $request )
    {
        $draw = $request->input("draw");
        $start = $request->input("start");
        $length = $request->input("length");

        // Get event data
        $events = LiveVideo::where([
            [ 'is_featured_event', 0 ],
            [ 'is_one_to_many', 1 ],
            [ 'festival_id', "!=", NULL ]
        ])
            ->orderBy( 'festival_id', 'ASC' )
            ->orderBy( 'session_date', 'ASC' )
            ->orderBy( 'start_time', 'ASC' )
            ->get()
            ->map( function( $item ) {

                $item->session_start_time = date( "Y-m-d H:i:s", strtotime( $item->session_date." ".$item->start_time ) );
                $item->session_end_time = date( "Y-m-d H:i:s", strtotime( $item->session_date." ".$item->end_time ) );

                // Check if users joined this session
                $item->users_joined = WaitList::where( 'live_video_id', $item->id )->get()->count();

                // Count user wishlisted
                $item->users_wishlisted = SessionWishlist::where( 'session_id', $item->id )->get()->count();

                //get ingrediants
                $item->ingrediants=LiveVideosIngredients::where('live_video_id',$item->id)->get()->count();

                // get host details
                $item->host = array();
                $host = User::select('id','picture','name')->where( 'id', $item->user_id )->first();
                if( !empty( $host ) ) {
                    $item->host = $host->toArray();
                }

                // get festival details
                $item->festival = array();
                $festival = Festivals::where( 'id', $item->festival_id )->first();
                if( !empty( $festival ) ) {
                    $item->festival = $festival->toArray();
                }

                return $item;
            })
            ->toArray();

        // echo "<pre>";print_r( $events );die;

        $data = array();

        foreach( $events as $key => $value ) {

            if($value['ingrediants'] == 0){
                $url=url("admin/festival-event/add_ingredients/".$value['id']);
                $text='Add Ingredients';
                $icon='fa-plus';
                $class='';
                $id=$value['id'];
            }else{
                $url=url("admin/festival-event/view_ingredients/".$value['unique_id']);
                $text='View Ingredients';
                $icon='fa-eye';
                $class='view-ingredients';
                $id=$value['unique_id'];
            }


            if( $value['session_end_time'] < date( "Y-m-d H:i:s" ) ) {
                continue;
            }

            $action = '';

            if( $value['users_joined'] == 0 ) {
                $action = '
        <div class="dropdown text-center">
          <i style="font-size: 20px;" class="fa fa-ellipsis-h " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
          <ul class="dropdown-menu  pull-right" aria-labelledby="about-us">
           <li>
              <a id="'.$id.'" class="d-none '.$class.'" href="'.$url.'">
                <i class="fa '.$icon.'"></i> &nbsp; <span class="">'.$text.'</span>
              </a>
            </li>
          
            <li>
              <a class="d-none" href="'.url("admin/festival-event/edit/".$value['id']).'">
                <i class="fa fa-edit"></i> &nbsp; <span class="">Edit</span>
              </a>
            </li>
            <li>
              <a class="d-none delete" href="javascript:void(0)" id="'.$value['id'].'">
                <i class="fa fa-trash"></i> &nbsp; <span class="">Delete</span>
              </a>
            </li>
          </ul>
        </div>';
            }

            $festivalname = '<small class="label label-success">'. ucWords( $value['festival']['title'] ) .'</small>';

            $data[] = array(
                $festivalname,
                ucwords( $value['host']['name'] ),
                '<strong>'.date( "d M, Y", strtotime( $value['session_date'] ) ).'</strong>',
                date( "h:i A", strtotime( $value['start_time'] ) ).' - '.date( "h:i A", strtotime( $value['end_time'] ) ),
                '$'.number_format( $value['amount'], 2 ),
                $value['users_joined'].'/'.$value['total_user_join'],
                $value['users_wishlisted'],
                $action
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

    // Occupation add page
    public function create()
    {
        $data['users'] = User::select( 'id', 'name', 'email' )->where( 'is_active', 'Yes' )->get();
        $data['festivals'] = Festivals::where([
            [ 'is_active', 1 ],
            [ 'is_deleted', 0 ],
            [ 'end_date', '>=', date("Y-m-d") ],
        ])->get()->toArray();

        // echo "<pre>";print_r( $data['festivals'] );die;
        $data['timezones'] = Timezone::orderBy( 'id', 'ASC' )->get();
        return view('admin.festivals.events.create',$data);
    }

    // Get festival detailsl and render it on create event page
    public function getFestivalDetails( $festival_id )
    {
        // Get festival details
        $festival = Festivals::where( 'id', $festival_id )->first();
        // echo "<pre>";print_r($festival->toArray());die;

        if( !empty( $festival ) ) {
            return response()->json([
                'error' => false,
                'data' => $festival->toArray()
            ]);
            exit;
        } else {
            return response()->json([
                'error' => true,
                'message' => 'Festival not found!'
            ]);
        }
    }

    // Save group session/featured event
    public function save( Request $request )
    {
        // Get the festitval for which event is to create
        $festival = Festivals::where( "id", $request->festival_id )->first();
        // echo "<pre>";print_r( $festival->toArray() );die;

        // Get the user for which event is to create
        $user = User::where( "id", $request->user_id )->first();
        // echo "<pre>";print_r( $user->toArray() );die;

        // Check if user has verified stripe connect account
        if( $user->is_stripe_connected == 0 ) {
            return response()->json([
                'error' => true,
                'message' => ucfirst( $user->name )." do not have stripe connect account in order to receive payments from subscribers"
            ]);
            exit;
        }

        try {

            // Get the key from settings table
            $stripe_secret_key = Setting::get('stripe_secret_key');

            //set api key
            \Stripe\Stripe::setApiKey( $stripe_secret_key );

            // Retrieve account details
            $account = \Stripe\Account::retrieve( $user->stripeAccountId );
            // echo "<pre>";print_r( $account['requirements']['currently_due'] );die;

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

            date_default_timezone_set( $user->timezone );

            // check if session date is future or not
            $session_start_time = date( "Y-m-d H:i:s", strtotime( $request->session_date." ".$request->start_time ) );
            $current_time = date( "Y-m-d H:i:s" );

            if( $session_start_time < $current_time ) {
                return response()->json([
                    'error' => true,
                    'message' => "You can not add session for past time!"
                ]);
            }

            // Check if duplicate
            $checkDuplicate = LiveVideo::where([
                [ 'festival_id', $request->festival_id ],
                [ 'user_id', $request->user_id ],
                [ 'title', $request->title ],
                [ 'session_type', $request->session_type ],
                [ 'amount', $request->amount ],
                [ 'start_time', $request->start_time ],
                [ 'end_time', $request->end_time ],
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
            $start_time = date( "H:i:s", strtotime( $request->start_time ) );
            $end_time = date( "H:i:s", strtotime( $request->end_time ) );
            $model = new LiveVideo;

            $unique_id = $this->getRandomUniqueID(20);

            $model->title = $request->title;
            $model->unique_id = $unique_id;
            $model->channel_id = $request->channel_id;
            $model->user_id = $request->user_id;
            $model->virtual_id = md5(time());
            $model->type = $request->type ? $request->type : TYPE_PUBLIC;
            $model->payment_status = $request->payment_status;
            $model->browser_name = $request->browser ? $request->browser : '';
            $model->description = $request->description;
            $model->session_type = $request->session_type;
            $model->amount = $request->amount;
            $model->is_streaming = DEFAULT_FALSE;
            $model->snapshot = asset('images/live_stream.jpg');
            $model->session_date = $request->session_date;
            $model->start_time = $start_time;
            $model->end_time = $end_time;
            $model->festival_id = $request->festival_id;
            $model->timezone = $request->select_timezone;
            // get total live minutes
            $total_minutes = $this->getTimeDiffInMinutes( $request->start_time, $request->end_time );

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
            $model->is_featured_event = 0;
            $model->created_at = date("Y-m-d H:i:s");
            $model->updated_at = date("Y-m-d H:i:s");
            $model->is_one_to_many = 1;

            if( $model->save() ) {
                DB::commit();

                $getData = LiveVideo::find( $model->id )->toArray();

                return response()->json([
                    'error' => false,
                    'data' => $getData,
                    'message' => "Festival event created successfully"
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

    // Open occupation edit page
    public function edit($id)
    {
        $event = LiveVideo::where( 'id', $id )
            ->get()
            ->map( function( $item ) {
                // Get festival name
                $festival = Festivals::find( $item->festival_id );
                $item->festival = $festival->toArray();
                return $item;
            })
            ->toArray();

        $data['event'] = $event[0];
        $data['users'] = User::select( 'id', 'name', 'email' )->where( 'is_active', 'Yes' )->get();
        $data['timezones'] = Timezone::orderBy( 'id', 'ASC' )->get();
        return view( 'admin.festivals.events.edit', $data );
    }

    // Update occupation
    public function update( Request $request )
    {
        try {
            // Get the user for which event is to create
            $user = User::where( "id", $request->user_id )->first();

            // Check if user has verified stripe connect account
            if( $user->is_stripe_connected == 0 ) {
                return response()->json([
                    'error' => true,
                    'message' => ucfirst( $user->name )." do not have stripe connect account in order to receive payments from subscribers"
                ]);
                exit;
            }

            try {
                // Get the key from settings table
                $stripe_secret_key = Setting::get('stripe_secret_key');

                //set api key
                \Stripe\Stripe::setApiKey( $stripe_secret_key );

                // Retrieve account details
                $account = \Stripe\Account::retrieve( $user->stripeAccountId );
                // echo "<pre>";print_r( $account['requirements']['currently_due'] );die;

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
                $error_msg = 'Status: ' . $e->getHttpStatus(). '. Type: ' . $e->getError()->type . '. Code: ' . $e->getError()->code . '. Param: ' . $e->getError()->param . '. Message: ' . $e->getError()->message;
                return response()->json([
                    'error' => true,
                    'message' => $error_msg
                ]);
                exit;
            }

            date_default_timezone_set( $user->timezone );

            // check if session date is future or not
            $session_start_time = date( "Y-m-d H:i:s", strtotime( $request->session_date." ".$request->start_time ) );
            $current_time = date( "Y-m-d H:i:s" );

            if( $session_start_time < $current_time ) {
                return response()->json([
                    'error' => true,
                    'message' => "You can not edit session for past time!"
                ]);
            }

            // get total live minutes
            $total_minutes = $this->getTimeDiffInMinutes( $request->start_time, $request->end_time );

            if( $total_minutes <= 0 ) {
                return response()->json([
                    'error' => true,
                    'message' => "End time cannot be same or less than the start time"
                ]);
            }

            // Check if duplicate
            $checkDuplicate = LiveVideo::where([
                [ 'id', '!=', $request->id ],
                [ 'festival_id', $request->festival_id ],
                [ 'title', $request->title ],
                [ 'user_id', $request->user_id ],
                [ 'session_type', $request->session_type ],
                [ 'amount', $request->amount ],
                [ 'start_time', $request->start_time ],
                [ 'end_time', $request->end_time ],
                [ 'session_date', $request->session_date ],
                [ 'is_one_to_many', 1 ]
            ])->get()->toArray();

            if( count( $checkDuplicate ) == 1 ) {
                return response()->json([
                    'error' => true,
                    'message' => "Record with same data already exists!"
                ]);
                exit;
            }

            DB::beginTransaction();
            $start_time = date( "H:i:s", strtotime( $request->start_time ) );
            $end_time = date( "H:i:s", strtotime( $request->end_time ) );
            $model = LiveVideo::find( $request->id );

            $model->title = $request->title;
            $model->user_id = $request->user_id;
            $model->session_type = $request->session_type;
            $model->amount = $request->amount;
            $model->session_date = $request->session_date;
            $model->start_time = $start_time;
            $model->end_time = $end_time;
            $model->timezone = $request->select_timezone;
            $model->description = $request->description;
            // get total live minutes
            $total_minutes = $this->getTimeDiffInMinutes( $request->start_time, $request->end_time );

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

            if( $model->save() ) {
                DB::commit();

                return response()->json([
                    'error' => false,
                    'message' => 'Festival event updated successfully'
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

    // Delete occupation
    public function delete( $id )
    {
        $session = LiveVideo::find( $id );

        if( !empty( $session ) ) {

            // Check if users joined this session
            $users_joined = WaitList::where( 'live_video_id', $id )->get()->count();

            if( $users_joined > 0 ) {
                return response()->json([
                    'error' => true,
                    'data' => Array(),
                    'message' => 'Subscribers have joined, cannot delete this event!'
                ]);
            }

            if( $session->is_streaming == 1 ) {
                return response()->json([
                    'error' => true,
                    'message' => 'Event is live, cannot delete this event!'
                ]);
            }

            if( $session->delete() ) {
                return response()->json([
                    'error' => false,
                    'message' => 'Event deleted successfully'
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
                'message' => 'Event does not exists!'
            ]);
        }
    }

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

    // Generate unique id for group session video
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



    public function addIngredients($id){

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

        return view('admin.festivals.events.add_ingredients')
            ->with( 'event_id', $id )
            ->with( 'categories', $categories );

    }

    public function save_ingredients(Request $request ){
        $ingredients = isset( $request['ingredients'] ) ? $request['ingredients'] : array();

        if( count( $ingredients ) == 0 ) {
            /*return response()->json([
                'error' => true,
                'message' => "You must select ingredients to create cook session!"
            ]);
            exit;*/
            return redirect()->back()->with('error','You must select ingredients!!');
        }


        DB::beginTransaction();
        $model = LiveVideo::find( $request->event_id );

        $moreIngredients = array_filter( $request->addmore );
        // echo "<pre>";print_r( $moreIngredients );die;
        if( count( $moreIngredients ) > 0 ) {
            $model->ingredients = implode( "," , $moreIngredients );
        }
        $model->save();

        $cook_sess_id = $model->id;

        foreach ($request['ingredients'] as $key => $value) {
            $save_ing = new LiveVideosIngredients();
            $save_ing->live_video_id = $cook_sess_id;
            $save_ing->ingredient_id = $value;
            $save_ing->save();
        }

        DB::commit();

        if( $save_ing->save() ) {
            /* return response()->json([
                 'error' => false,
                 'message' => "Ingrediants added successfully!"
             ]);*/
            return redirect()->route('admin.festival.event.index')->with('message','Ingrediants added successfully!');
        } else {
            return redirect()->route('admin.festival.event.index')->with('error','Something went wrong, Please try again!');
            /*return response()->json([
                'error' => true,
                'message' => "Something went wrong, Please try again!"
            ]);*/
        }


    }

    public function viewIngredients($id){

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

        return view('admin.festivals.events.add_ingredients')
            ->with( 'event_id', $id )
            ->with( 'categories', $categories );

    }

    // Get session's ingredients
    public function getIngredients($unique_id)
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

        // Check if extra ingredients is added
        $extraIngredients = $live_video->ingredients != '' ? explode( ",", $live_video->ingredients ) : array();
        // echo "<pre>";print_r( $extraIngredients );die;

        return view( 'admin.festivals.events.edit_ingredients' )
            ->with( "categories", $categories )
            ->with( "extraIngredients", $extraIngredients )
            ->with( "total_selected_ingr", $total_selected_ingr )
            ->with( "unique_id", $unique_id );
    }

    public function updateEventIngredient( Request $request )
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

            /*return response()->json([
                'error' => false,
                'message' => "Ingredients updated successfully."
            ]);*/
            return redirect()->route('admin.festival.event.index')->with('message','Ingrediants updated successfully!');

        } catch( \Exception $e ) {

            DB::rollBack();

            $timestamp = Carbon::now()->timestamp;
            \Log::emergency("Error Code: ".$timestamp. " File:" . $e->getFile() . " Line:" . $e->getLine() . " Message:" . $e->getMessage());

            /*return response()->json([
                'error'   => true,
                'message' => 'Something went wrong, Error Code:'.$timestamp,
            ]);*/
            return redirect()->route('admin.festival.event.index')->with('error','Something went wrong, Please try again!');
        }
    }


}
