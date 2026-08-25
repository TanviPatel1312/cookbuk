<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Requests;
use App\Admin;
use App\User;
use App\Settings;
use App\LiveVideo;
use App\WaitList;
use App\Festivals;
use App\Helpers\Helper;
use Validator;
use Auth;
use Setting;
use Log;
use DB;
use Exception;
use File;
use Carbon\Carbon;

class FestivalsController extends Controller {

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
    return view('admin.festivals.index');
  }

  // Get paid for minutes data for datatable
  public function list( Request $request )
  {
    $draw = $request->input("draw");
    $start = $request->input("start");
    $length = $request->input("length");

    // Get festival data
    $festivals = Festivals::where( 'is_deleted', 0 )
    ->orderBy( 'start_date', 'ASC' )
    ->get()
    ->toArray();

    // echo "<pre>";print_r( $festivals );die;

    $data = array();

    foreach( $festivals as $key => $value ) {

      $cover_page = '<img width="150px" src="'. $value['cover_picture'] .'">';

      $fest_date = date( "d M, Y", strtotime( $value['start_date'] ) ).' - '.date( "d M, Y", strtotime( $value['end_date'] ) );

      $video = '';

      if( !empty( $value['trailor_video'] ) ) {
        $video = '
        <video width="320px" height="100px" controls>
          <source src="'.$value['trailor_video'].'" type="video/mp4">
        </video>';
      }

      $action = '
      <div class="dropdown text-center">
        <i style="font-size: 20px;" class="fa fa-ellipsis-h " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
        <ul class="dropdown-menu  pull-right" aria-labelledby="about-us">
          <li>
            <a class="d-none" href="'.url("admin/festival/edit/".$value['id']).'">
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

      $data[] = array(
        $cover_page,
        ucWords( $value['title'] ),
        $fest_date,
        $video,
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

  // Festival add page
  public function create()
  {
    return view('admin.festivals.create');
  }

  public function cropImage(Request $request)
  {
    $data = $request->image;

    $image_array_1 = explode(";", $data);
    $image_array_2 = explode(",", $image_array_1[1]);
    $data = base64_decode( $image_array_2[1] );
    $fileName = Helper::file_name().".". 'jpeg';

    // Set profile path
    $cover_base_path = '/uploads/festivals/';

    // Image full path
    $cover_full_path = public_path().$cover_base_path.$fileName;

    file_put_contents( $cover_full_path, $data );

    $imgdata['cover_picture'] = Helper::web_url().$cover_base_path.$fileName;

    echo json_encode($imgdata);
    exit;
  }

  // Save group session/featured event
  public function save( Request $request )
  {
    try {
      // check if start date is small then end date if future or not
      $start_date = $request->start_date;
      $end_date = $request->end_date;

      if( $start_date > $end_date ) {
        return response()->json([
          'error' => true,
          'message' => "Start date can not be greater than end date!"
        ]);
      }

      // Check if duplicate
      $checkDuplicate = Festivals::where([
        [ 'title', $request->title ],
        [ 'start_date', $request->start_date ],
        [ 'end_date', $request->end_date ]
      ])->get()->toArray();

      if( count( $checkDuplicate ) == 1 ) {
        return response()->json([
          'error' => true,
          'message' => "Record with same data already exists!"
        ]);
      }

      DB::beginTransaction();

      $festival = new Festivals();

      $unique_id = $this->getRandomUniqueID(20);

      $festival->title = $request->title;
      $festival->unique_id = $unique_id;
      $festival->description = $request->description;
      $festival->cover_picture = $request->cover_picture;
      $festival->trailor_video = $request->trailor_video ? $request->trailor_video : NULL;
      $festival->start_date = $request->start_date;
      $festival->end_date = $request->end_date;
      $festival->created_at = date( "Y-m-d H:i:s" );
      $festival->updated_at = date( "Y-m-d H:i:s" );

      if( $request->hasFile('trailor_video') ) {

        $file = $request->file('trailor_video');
        $fileName = 'trail-vid-'.time().'.'.$file->getClientOriginalExtension();

        // Set ad base path
        $trailor_base_path = "/uploads/festivals/trailor/";

        // Ad full path
        $trailor_full_path = public_path().$trailor_base_path;

        $file->move( $trailor_full_path, $fileName );

        $trailor_original_path =  Helper::web_url().$trailor_base_path.$fileName;

        $festival->trailor_video = $trailor_original_path;
      }

      if( $festival->save() ) {
        DB::commit();

        $getData = Festivals::find( $festival->id )->toArray();

        return response()->json([
          'error' => false,
          'data' => $getData,
          'message' => "Festival created successfully"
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

  // Open festival edit page
  public function edit($id)
  {
    $data['festival'] = Festivals::find($id);

    // check if event is created for festival
    $data['festival_events'] = LiveVideo::where( "festival_id", $id )->get()->count();

    return view( 'admin.festivals.edit', $data );
  }

  // Update festival
  public function update( Request $request )
  {
    try {
      // check if start date is small then end date if future or not
      $start_date = $request->start_date;
      $end_date = $request->end_date;

      if( $start_date > $end_date ) {
        return response()->json([
          'error' => true,
          'message' => "Start date can not be greater than end date!"
        ]);
      }

      // Check if duplicate
      $checkDuplicate = Festivals::where([
        [ 'id', '!=', $request->id ],
        [ 'title', $request->title ],
        [ 'start_date', $request->start_date ],
        [ 'end_date', $request->end_date ]
      ])->get()->toArray();

      if( count( $checkDuplicate ) == 1 ) {
        return response()->json([
          'error' => true,
          'message' => "Record with same data already exists!"
        ]);
      }

      DB::beginTransaction();

      $festival = Festivals::find( $request->id );

      if( $request->title != '' ) {
        $festival->title = $request->title;
      }

      if( $request->start_date != '' ) {
        $festival->start_date = $request->start_date;
      }

      if( $request->end_date != '' ) {
        $festival->end_date = $request->end_date;
      }

      if( $request->description != '' ) {
        $festival->description = $request->description;
      }

      $cover_base_path = '/uploads/festivals/';
      $trailor_base_path = '/uploads/festivals/trailor/';

      if( $request->cover_picture != '' ) {

        // delete old cover picture
        if( !empty( $festival->cover_picture ) ) {
          Helper::delete_picture( $festival->cover_picture, $cover_base_path );
        }

        $festival->cover_picture = $request->cover_picture;
      }

      if( $request->hasFile('trailor_video') ) {

        // delete old trailor video if exists
        if( !empty( $festival->trailor_video ) ) {
          Helper::delete_picture( $festival->trailor_video, $trailor_base_path );
        }

        $file = $request->file('trailor_video');
        $fileName = 'trail-vid-'.time().'.'.$file->getClientOriginalExtension();

        // Trailor full path
        $trailor_full_path = public_path().$trailor_base_path;

        $file->move( $trailor_full_path, $fileName );

        $trailor_original_path =  Helper::web_url().$trailor_base_path.$fileName;

        $festival->trailor_video = $trailor_original_path;
      }

      $festival->updated_at = date("Y-m-d H:i:s");

      if( $festival->save() ) {
        DB::commit();

        return response()->json([
          'error' => false,
          'message' => 'Festival updated successfully'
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

  // Delete Festival
  public function delete( $id )
  {
    $festival = Festivals::find( $id );

    if( !empty( $festival ) ) {

      $festival->is_deleted = 1;
      $festival->deleted_at = date("Y-m-d H:i:s");

      if( $festival->save() ) {
        return response()->json([
          'error' => false,
          'message' => 'Festival deleted successfully'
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
        'message' => 'Festival does not exists!'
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
    $checkUniqueID = Festivals::where( 'unique_id', $unique_id )->get()->count();

    if( $checkUniqueID == 1 ) {
      return $this->getRandomUniqueID($length);
    } else {
      return $unique_id;
    }
  }
}
