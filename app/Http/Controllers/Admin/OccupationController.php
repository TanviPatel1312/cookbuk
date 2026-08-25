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
use App\Occupation;

class OccupationController extends Controller {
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
    return view('admin.occupations.index');
  }

  // Get paid for minutes data for datatable
  public function list( Request $request )
  {

    $draw = $request->input("draw");
    $start = $request->input("start");
    $length = $request->input("length");
    
    // Get occupation data
    $occupations = Occupation::where( 'status', 1 )
    ->orderBy( 'name', 'ASC' )
    ->get()
    ->toArray();

    $data = array();

    foreach($occupations as $key => $value) {

      $img_path = $value['picture'] != '' ? $value['picture'] : asset('placeholder.png');

      $image = '<img src="'.$img_path.'" alt="" class="img-fluid admin-thumb-img">';

      $active_url = $this->occupation_status( $value['status'], $value['id'], route('admin.occupation.changeStatus') );

      $action = '
      <div class="dropdown text-center">
        <i style="font-size: 20px;" class="fa fa-ellipsis-h " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
        <ul class="dropdown-menu  pull-right" aria-labelledby="about-us">
          <li>
            <a class="d-none" href="'.url("admin/occupation/edit/".$value['id']).'">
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
        $value['id'],
        $image,
        $value['name'],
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

  // Occupation add page
  public function create()
  {
    $data['occupations']=Occupation::get();
    $data['ethnicities'] = \DB::table('ethnicities')->get();
    return view('admin.occupations.create',$data);
  }

  // Save occupation data to database
  public function save( Request $request )
  {
    $name = $request['name'];
    $picture = $request['picture_path'];

    $occupation = new Occupation();
    $occupation->name = $name;
    $occupation->picture = $picture;
    $occupation->created_at = date("Y-m-d H:i:s");
    $occupation->updated_at = date("Y-m-d H:i:s");

    if( $occupation->save() ) {
      return response()->json([
        'error' => false,
        'message' => "Occupation created successfully."
      ]);
    } else {
      return response()->json([
        'error' => true,
        'message' => "Something went wrong!"
      ]);
    }
  }

  public function checkName( Request $request )
  {
    $name = $request['name'];
    $id = $request['id'];

    if( $id == '' ) {
      $check = Occupation::where( 'name', $name )->get()->toArray();
    } else {
      $check = Occupation::where([
        [ 'id', '!=', $id ],
        [ 'name', $name ]
      ])->get()->toArray();
    }

    if( count($check) == 1 ) {
      echo json_encode(FALSE);die;
    } 
    else {
      echo json_encode(TRUE);die;
    }
  }

  // Crop Image
  public function cropImage( Request $request )
  {
    $data = $request->image;

    $image_array_1 = explode(";", $data);
    $image_array_2 = explode(",", $image_array_1[1]);
    $data = base64_decode($image_array_2[1]);
    $fileName = Helper::file_name().".".'jpeg';

    // Set profile path
    $occupation_base_path = config('settings.occupation_picture_folder');

    // Image full path
    $img_full_path = public_path().$occupation_base_path.$fileName;

    file_put_contents( $img_full_path, $data );

    echo Helper::web_url().$occupation_base_path.$fileName;
  }

  // Change occupation status
  public function changeStatus(Request $request)
  {
    $statuscode = 400;
    $occupation = Occupation::findOrFail( $request->id );
    $occupation->status = $request->status == 'true' ? 1 : 0;

    if( $occupation->save() ) {
      $statuscode = 200;
    }

    $status = $request->status == 'true' ? 'active' : 'deactivate';
    $message = 'Occupation status ' . $status . ' successfully.';

    return response()->json(
      [
        'success' => true,
        'message' => $message
      ],
      $statuscode
    );
  }

  // Open occupation edit page
  public function edit($id)
  {
    $data['occupation'] = Occupation::find($id);
    // echo "<pre>";print_r( $data['occupation']->toArray() );die;
    return view( 'admin.occupations.edit', $data );
  }

  // Update occupation
  public function update( Request $request )
  {
    $id = $request['id'];
    $name = $request['name'];
    $picture = $request['picture_path'];

    $occupation = Occupation::findOrFail( $id );

    if( $name != '' ) {
      $occupation->name = $name;
    }

    if( $picture != '' ) {
      // delete old picture
      Helper::delete_picture( $occupation->picture, config('settings.occupation_picture_folder') );

      $occupation->picture = $picture;
    }

    $occupation->updated_at = date( "Y-m-d H:i:s" );

    if( $occupation->save() ) {
      return response()->json([
        'error' => false,
        'message' => "Occupation updated successfully."
      ]);
    } else {
      return response()->json([
        'error' => true,
        'message' => "Something went wrong!"
      ]);
    }
  }

  // Delete occupation
  public function delete( $id )
  {
    $occupation = Occupation::findOrFail( $id );

    if( $occupation->picture != '' ) {
      // delete old picture
      Helper::delete_picture( $occupation->picture, config('settings.occupation_picture_folder') );
    }

    if( $occupation->delete() ) {
      return response()->json([
        'error' => false,
        'message' => "Occupation deleted successfully."
      ]);
    } else {
      return response()->json([
        'error' => true,
        'message' => "Something went wrong!"
      ]);
    }
  }
}
