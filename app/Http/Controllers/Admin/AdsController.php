<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Requests;
use App\Admin;
use App\User;
use App\Settings;
use App\Helpers\Helper;
use Validator;
use Auth;
use Setting;
use Log;
use DB;
use Exception;
use App\Traits\DatatablTrait;
use File;
use App\Ads;
use App\Occupation;

class AdsController extends Controller {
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
    return view('admin.ads.index');
  }

  // Get paid for minutes data for datatable
  public function list( Request $request )
  {

    $draw = $request->input("draw");
    $start = $request->input("start");
    $length = $request->input("length");
    
    // Get ads data
    $ads = Ads::where( 'status', 1 )
    ->orderBy( 'created_at', 'DESC' )
    ->get()
    ->toArray();

    $data = array();

    foreach($ads as $key => $value) {

      $video = '
      <video width="320" height="auto" controls>
        <source src="'.$value['ad_path'].'" type="video/mp4">
      </video>';

      $active_url = $this->occupation_status( $value['status'], $value['id'], route('admin.ads.changeStatus') );

      $action = '
      <div class="dropdown text-center">
        <i style="font-size: 20px;" class="fa fa-ellipsis-h " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
        <ul class="dropdown-menu  pull-right" aria-labelledby="about-us">
          <li>
            <a class="d-none" href="'.url("admin/ads/edit/".$value['id']).'">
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

      $ad_cat = '';

      $categories = Occupation::whereIn( 'id', explode(",", $value['categories'] ) )->get()->toArray();
      if( count( $categories ) > 0 ) {
        $ad_cat = implode( ",", array_column( $categories , 'name' ) );
      }

      $data[] = array(
        $value['id'],
        $video,
        $value['duration'],
        $ad_cat,
        $active_url,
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

  // ads add page
  public function create()
  {
    $data['categories'] = Occupation::where([
      [ 'id', '!=', 0 ],
      [ 'status', 1 ]
    ])
    ->orderBy('name','ASC')
    ->get();

    return view( 'admin.ads.create', $data );
  }

  // Save ads data to database
  public function save( Request $request )
  {
    $duration = $request['duration'];
    $categories = implode(",", $request['categories'] );
    $ad_base_path = '/uploads/ad/';

    $ad = new Ads();
    $ad->duration = $duration;
    $ad->categories = $categories;

    if( $request->hasFile('ad_path') ) {

      $file = $request->file('ad_path');
      $fileName = 'ad-'.time().'.'.$file->getClientOriginalExtension();

      // Set ad base path
      $ad_base_path = "/uploads/ad/";

      // Ad full path
      $ad_full_path = public_path().$ad_base_path;

      // file_put_contents( $ad_full_path, $data );

      $file->move( $ad_full_path, $fileName );

      $ad_original_path =  Helper::web_url().$ad_base_path.$fileName;

      $ad->ad_path = $ad_original_path;
    }

    $ad->created_at = date("Y-m-d H:i:s");
    $ad->updated_at = date("Y-m-d H:i:s");

    if( $ad->save() ) {
      return response()->json([
        'error' => false,
        'message' => "Ad created successfully."
      ]);
    } else {
      return response()->json([
        'error' => true,
        'message' => "Something went wrong!"
      ]);
    }
  }

  // Change Ad status
  public function changeStatus(Request $request)
  {
    $statuscode = 400;
    $ad = Ads::findOrFail( $request->id );
    $ad->status = $request->status == 'true' ? 1 : 0;

    if( $ad->save() ) {
      $statuscode = 200;
    }

    $status = $request->status == 'true' ? 'active' : 'deactivate';
    $message = 'Ad status ' . $status . ' successfully.';

    return response()->json(
      [
        'success' => true,
        'message' => $message
      ],
      $statuscode
    );
  }

  // Open Ad edit page
  public function edit($id)
  {
    $data['categories'] = Occupation::where([
      [ 'id', '!=', 0 ],
      [ 'status', 1 ]
    ])
    ->orderBy('name','ASC')
    ->get();

    $data['ad'] = Ads::find($id);
    // echo "<pre>";print_r( $data['ad']->toArray() );die;

    return view( 'admin.ads.edit', $data );
  }

  // Update ad
  public function update( Request $request )
  {
    $ad = Ads::findOrFail( $request['id'] );

    if( $request['duration'] != '' ) {
      $ad->duration = $request['duration'];
    }

    if( $request['categories'] != '' ) {
      $categories = implode(",", $request['categories'] );
      $ad->categories = $categories;
    }
    
    $ad_base_path = '/uploads/ad/';    

    if( $request->hasFile('ad_path') ) {

      // delete old ad_path
      Helper::delete_picture( $ad->ad_path, $ad_base_path );

      $file = $request->file('ad_path');
      $fileName = 'ad-'.time().'.'.$file->getClientOriginalExtension();

      // Ad full path
      $ad_full_path = public_path().$ad_base_path;

      $file->move( $ad_full_path, $fileName );

      $ad_original_path =  Helper::web_url().$ad_base_path.$fileName;

      $ad->ad_path = $ad_original_path;
    }

    $ad->updated_at = date("Y-m-d H:i:s");

    if( $ad->save() ) {
      return response()->json([
        'error' => false,
        'message' => "Ad updated successfully."
      ]);
    } else {
      return response()->json([
        'error' => true,
        'message' => "Something went wrong!"
      ]);
    }
  }

  // Delete Ad
  public function delete( $id )
  {
    $ad = Ads::findOrFail( $id );

    $ad_base_path = "/uploads/ad/";

    if( $ad->ad_path != '' ) {
      // delete old ad_path
      Helper::delete_picture( $ad->ad_path, $ad_base_path );
    }

    if( $ad->delete() ) {
      return response()->json([
        'error' => false,
        'message' => "Ad deleted successfully."
      ]);
    } else {
      return response()->json([
        'error' => true,
        'message' => "Something went wrong!"
      ]);
    }
  }
}
