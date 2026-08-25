<?php

namespace App\Traits;
use Carbon\Carbon;
use Illuminate\Support\Facades\Crypt;
use Storage;
use App\User;
use App\Occupation;
use App\LiveVideo;
use App\StoreSessions;
use App\WaitList;
use App\SessionWishlist;
use App\IngredientCategories;
use App\IngredientSubCategories;
use App\LiveVideosIngredients;
use Auth;
use DB;

trait LiveSessionTrait
{
    public function getLiveSession( $video_unique_id, $user_timezone = '' )
    {
        if( $user_timezone != '' ) {
            date_default_timezone_set( $user_timezone );
        }
        $user_timezone=getIpTimezone();
        // Get all group session data of host if exists
        //dd($user_timezone);
        $today = \Carbon\Carbon::now($user_timezone)->format('Y-m-d');

        $session_list=DB::table('users')
            ->select('*','users.id as users_userid','users.unique_id as users_unique_id','live_videos.id as videos_id','live_videos.unique_id as videos_unique_id','live_videos.status as video_status','live_videos.description as videoDescription','live_videos.token as videoToken')
            ->join('live_videos', 'live_videos.user_id', '=', 'users.id')
            ->where([
                [ "live_videos.unique_id",'=', $video_unique_id ],
                [ 'users.id', '!=', Auth::id() ],
                [ 'users.status', 1 ],
                [ 'users.is_active', 'Yes' ]
            ])
            ->groupBy('live_videos.user_id')
            ->whereDate('live_videos.session_date','>=', $today)
            ->orderBy('live_videos.session_date', 'ASC')
            ->orderBy( 'live_videos.start_time', 'ASC' )
            ->get();

            //dd($session_list);

        $session_list_arr = array();
        if( count( $session_list ) > 0 ) {
            foreach( $session_list as $key => $value ) {
                //dd($value->session_date);

                $users_joined = WaitList::where( 'live_video_id', $value->videos_id )->get()->count();

                $users_saved_session = SessionWishlist::where( 'session_id', $value->videos_id )->get()->count();

                // get host picture
                $host = array();

                // Check if session is added to wishlist
                $added_to_wishlist = 0;

                $is_saved = SessionWishlist::where([
                    [ 'session_id', $value->videos_id ],
                    [ 'user_id', Auth::id() ]
                ])->first();

                if( !empty( $is_saved ) ) {
                    $added_to_wishlist = 1;
                }

                // Check if session is already booked
                $is_booked = 0;

                $is_booked = WaitList::where([
                    [ 'live_video_id', $value->videos_id ],
                    [ 'live_video_viewer_id', Auth::id() ]
                ])->first();

                if( !empty( $is_booked ) ) {
                    $is_booked = 1;
                }

                $host = User::select('id','picture','name')->where( 'id', $value->user_id )->first();

                if( !empty( $host ) ) {
                    $host = $host->toArray();
                }

                $start_time = date( "Y-m-d H:i:s", strtotime( $value->session_date." ".$value->start_time ) );
                $end_time = date( "Y-m-d H:i:s", strtotime( $value->session_date." ".$value->end_time ) );


                $new_start_time=Carbon::createFromFormat('Y-m-d H:i:s', $start_time, $value->timezone)
                    ->setTimezone($user_timezone)->format('Y-m-d H:i:s');
                $new_date=Carbon::createFromFormat('Y-m-d H:i:s', $start_time, $value->timezone)
                    ->setTimezone($user_timezone)->format('Y-m-d');
                $new_end_time=Carbon::createFromFormat('Y-m-d H:i:s', $end_time, $value->timezone)
                    ->setTimezone($user_timezone)->format('Y-m-d H:i:s');

                /*if($key==15) {
                    dd($start_time . ' - ' . $new_start_time);
                }*/
                if (  $new_end_time < date("Y-m-d H:i:s") ) {
                    continue;
                }
                /* if( $value['session_end_time'] < date( "Y-m-d H:i:s" ) ) {
                   continue;
                 }*/

                // Get session id if exists from database
                $store_session = StoreSessions::where([
                    [ 'live_video_id', $value->videos_id ],
                    [ 'is_one_to_many', 1 ]
                ])->first();

                $other_sessions = LiveVideo::where('user_id',$value->users_userid )
                    ->where( 'id', '!=',$value->videos_id)
                    ->whereDate('session_date','>=', $today)
                    ->get()->count();

                $session_list_arr[$key]['id'] = $value->videos_id;
                $session_list_arr[$key]['unique_id'] = $value->videos_unique_id;
                $session_list_arr[$key]['title'] = ucWords( $value->title );
                $session_list_arr[$key]['amount'] = number_format( $value->amount, 2 );
                $session_list_arr[$key]['status'] = $value->video_status;
                /*        $session_list_arr[$key]['session_date'] = date( "d M, Y", strtotime( $value['session_date'] ) );
                        $session_list_arr[$key]['start_time'] = date( "h:i A", strtotime( $value['start_time'] ) );
                        $session_list_arr[$key]['end_time'] = date( "h:i A", strtotime( $value['end_time'] ) );*/
                $session_list_arr[$key]['session_date'] = $new_date;
                $session_list_arr[$key]['start_time'] = date( "h:i A", strtotime( $new_start_time ) );
                $session_list_arr[$key]['end_time'] = date( "h:i A", strtotime( $new_end_time ) );

                $session_list_arr[$key]['users_joined'] = $users_joined;
                $session_list_arr[$key]['total_user_join'] = $value->total_user_join;
                $session_list_arr[$key]['description'] = $value->videoDescription;
                $session_list_arr[$key]['join_url'] = url('groupsession/subscriber/waiting/'.$value->videos_unique_id);
                $session_list_arr[$key]['host'] = $host;
                $session_list_arr[$key]['token'] = $value->videoToken;
                $session_list_arr[$key]['sessionId'] = !empty( $store_session ) ? $store_session->session : '';
                $session_list_arr[$key]['session_end_time'] = date("m/d/Y", strtotime( $value->session_date ) )." ".$value->end_time;
                $session_list_arr[$key]['added_to_wishlist'] = $added_to_wishlist;
                $session_list_arr[$key]['users_saved_session'] = $users_saved_session;
                $session_list_arr[$key]['video_url'] = $value->video_url != '' ? $value->video_url : "";
                $session_list_arr[$key]['is_invite_only'] = $value->is_invite_only;
                $session_list_arr[$key]['is_booked'] = $is_booked;
                $session_list_arr[$key]['is_chat_only'] = $value->is_chat_only;
                $session_list_arr[$key]['cooking_time'] = $value->cooking_time;
                $session_list_arr[$key]['supplies'] = $value->supplies;
                $session_list_arr[$key]['snapshot'] = $value->snapshot != '' ? $value->snapshot : asset('images/live_stream.jpg');
                $session_list_arr[$key]['type'] = ucfirst( $value->type );
                $session_list_arr[$key]['detail_page_url'] = url( 'groupsession/subscriber/session-detail' ).'/'.$value->videos_unique_id;
                $session_list_arr[$key]['adult_session'] = $value->adult_session;
                $session_list_arr[$key]['timezone'] = $value->timezone;
                $session_list_arr[$key]['user_id'] = $value->users_userid;
                $session_list_arr[$key]['encrpt_user_id']= Crypt::encrypt( $value->users_userid);
                $session_list_arr[$key]['host_name'] = $value->name;
                $session_list_arr[$key]['other_sessions'] = $other_sessions;
            }
        }

        return $session_list_arr;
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
}