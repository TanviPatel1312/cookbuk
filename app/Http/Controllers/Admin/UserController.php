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
use App\State;
use App\City;
use App\Country;

class UserController extends Controller {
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
  public function index() {
    return view('admin.users.index');
  }

  // Get paid for minutes data for datatable
  public function list( Request $request )
  {
    $draw = $request->input("draw");
    $start = $request->input("start");
    $length = $request->input("length");
    
    // Get users data
    $users = User::orderBy( 'name', 'ASC' )->get()->toArray();
    // echo "<pre>";print_r( $users );die;

    $data = array();

    foreach( $users as $key => $value ) {

      $img_path = $value['picture'] != '' ? $value['picture'] : asset('placeholder.png');

      $image = '<img src="'.$img_path.'" alt="" class="img-fluid admin-thumb-img">';

      $active_url = $this->status( $value['is_active'], $value['id'], route('admin.users.changeStatus') );

      $admin_verified = $value['is_admin_verified'] == 1 ? '<a href="javascript:void(0)" id="'.$value['id'].'" class="admin_unverify"><i class="fa fa-check-circle text-success"></i></a>' : '<a href="javascript:void(0)" id="'.$value['id'].'" class="admin_verify"><i class="fa fa-times-circle text-danger"></i></a>';

      $action = '
      <div class="dropdown text-center">
        <i style="font-size: 20px;" class="fa fa-ellipsis-h " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
        <ul class="dropdown-menu  pull-right" aria-labelledby="about-us">
          <li>
            <a class="d-none" href="'.url("admin/users/edit/".$value['id']).'">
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
        $value['email'],
        $admin_verified,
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

  // user add page
  public function create()
  {
    $data['occupations'] = Occupation::get();
    $data['ethnicities'] = \DB::table('ethnicities')->get();
    return view('admin.users.create',$data);
  }

  // Save user data to database
  public function save( Request $request )
  {
    $unique_id = $this->getRandomUniqueID(20);

    $user = new User();
    $user->name = $request->has('name') ? $request->name : '';
    $user->unique_id = $unique_id;
    $user->email = $request->has('email') ? $request->email: '';
    $user->occupation = $request->has('occupation') ? $request->occupation: '';
    $user->city = $request->has('city') ? $request->city: '';
    $user->country = $request->has('country') ? $request->country: '';
    $user->state = $request->has('state') ? $request->state: '';
    $user->password = $request->has('password') ? \Hash::make($request->password): '';
    $user->dob = $request->dob ? date('Y-m-d', strtotime($request->dob)) : $user->dob;
    $user->picture = $request->picture_path != '' ? $request->picture_path : asset('placeholder.png');
    $user->chat_picture = $request->chat_picture_path != '' ? $request->chat_picture_path : asset('placeholder.png');
    $user->created_at = date("Y-m-d H:i:s");
    $user->updated_at = date("Y-m-d H:i:s");

    if( $user->save() ) {
      return redirect(route('admin.users'))->with('flash_success',"User add Successfully.");
    } else {
      return redirect(route('admin.users'))->with('flash_error',"Something went wrong, please try again!");
    }
  }

  public function checkName( Request $request )
  {
    $name = $request['name'];
    $id = $request['id'];

    if( $id == '' ) {
      $check = User::where( 'name', $name )->get()->toArray();
    } else {
      $check = User::where([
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
  public function cropUserImage(Request $request)
  {
    $data = $request->image;

    $image_array_1 = explode(";", $data);
    $image_array_2 = explode(",", $image_array_1[1]);
    $data = base64_decode($image_array_2[1]);
    $fileName = Helper::file_name().".". 'jpeg';

    // Set profile path
    $profile_base_path = config('settings.profile_picture_folder');
    $profile_chat_path = config('settings.chat_picture_folder');

    // Image full path
    $profile_full_path = public_path().$profile_base_path.$fileName;

    file_put_contents( $profile_full_path, $data );

    // Set chat picture
    $img = Image::make( $profile_full_path );

    // resize image instance
    $img->resize(60, 60);

    // save image in desired format
    $img->save( public_path().$profile_chat_path.$fileName );

    $imgdata['user_picture'] = Helper::web_url().$profile_base_path.$fileName;
    $imgdata['user_chat_picture'] = Helper::web_url().$profile_chat_path.$fileName;

    echo json_encode($imgdata);
    exit;
  }

  // Change user status
  public function changeStatus(Request $request)
  {
    $statuscode = 400;
    $user = User::findOrFail( $request->id );
    $user->is_active = $request->status == 'true' ? 'Yes' : 'NO';

    if( $user->save() ) {
      $statuscode = 200;
    }

    $status = $request->status == 'true' ? 'active' : 'deactivate';
    $message = 'User status ' . $status . ' successfully.';

    return response()->json(
      [
        'success' => true,
        'message' => $message
      ],
      $statuscode
    );
  }

  // Change user to verified by admin
  public function adminUserVerify( $user_id )
  {
    $statuscode = 400;
    $user = User::findOrFail( $user_id );
    $user->is_admin_verified = 1;

    if( $user->save() ) {
      $statuscode = 200;
      $message = 'User verified successfully.';
      return response()->json(
        [
          'error' => false,
          'message' => $message
        ],
        $statuscode
      );
    } else {
      $message = 'Something went wrong, please try again!';
      return response()->json(
        [
          'error' => true,
          'message' => $message
        ],
        $statuscode
      );
    }
  }

  // Change user to un verified by admin
  public function adminUserUnverify( $user_id )
  {
    $statuscode = 400;
    $user = User::findOrFail( $user_id );
    $user->is_admin_verified = 0;

    if( $user->save() ) {
      $statuscode = 200;
      $message = 'User unverified successfully.';
      return response()->json(
        [
          'error' => false,
          'message' => $message
        ],
        $statuscode
      );
    } else {
      $message = 'Something went wrong, please try again!';
      return response()->json(
        [
          'error' => true,
          'message' => $message
        ],
        $statuscode
      );
    }
  }

  // Open user edit page
  public function edit($id)
  {
    $data['users'] = User::find($id);
    $data['occupations']=Occupation::get();
    $data['ethnicities'] = \DB::table('ethnicities')->get();
    $data['countrys'] = Country::where('id', $data['users']->country)->get();
    $data['states']=State::where('id', $data['users']->state)->get();

    return view('admin.users.edit',$data);
  }

  // Update user
  public function update( Request $request )
  {
    $validator = Validator::make( $request->all(), array(
      'id'=>'exists:users,id',
      'name' => 'required|max:255',
      'email' => $request->id ? 'required|email|max:255|unique:users,email,'.$request->id.',id' : 'required|email|max:255|unique:users,email,NULL,id',
      'mobile' => 'digits_between:6,13',
      'password' => $request->id ? '' :'required|min:6|confirmed',
      'description'=>'max:255',
      'picture'=>'mimes:jpg,png,jpeg',
    ));

    if( $validator->fails() ) {
      $error_messages = implode(',', $validator->messages()->all());
      return back()->with('flash_errors', $error_messages)->withInput();
    } else {
      $user = User::find($request->id);
      $user->name = $request->has('name') ? $request->name : '';
      $user->email = $request->has('email') ? $request->email: '';
      $user->occupation = $request->has('occupation') ? $request->occupation: '';
      $user->city = $request->has('city') ? $request->city: '';
      $user->country = $request->has('country') ? $request->country: '';
      $user->state = $request->has('state') ? $request->state: '';
      $user->password = $request->has('password') ? \Hash::make($request->password): '';
      $user->dob = $request->dob ? date('Y-m-d', strtotime($request->dob)) : $user->dob;

      // Upload picture
      if( $request->picture_path != "" ) {
        if( $user->picture != '' ) {
            Helper::delete_picture( $user->picture, "/uploads/images/" ); // Delete the old pic
            Helper::delete_picture( $user->chat_picture, "/uploads/user_chat_img/" ); // Delete the old pic
          }

          $user->picture = $request->picture_path;
          $user->chat_picture = $request->chat_picture_path;
        }

        $user->save();
        return redirect(route('admin.users'))->with('flash_success',"User edit Successfully.");
      }
  }

  // Delete user
  public function delete( $id )
  {
    $user = User::findOrFail( $id );

    if( $user->picture != '' ) {
      // delete old picture
      Helper::delete_picture( $user->picture, config('settings.profile_picture_folder') );
    }

    if( User::where( 'id', $id )->delete() ) {
      return response()->json([
        'error' => false,
        'message' => "User deleted successfully."
      ]);
    } else {
      return response()->json([
        'error' => true,
        'message' => "Something went wrong!"
      ]);
    }
  }

  // Generate unique id for group session video
  private function getRandomUniqueID($length)
  {
    $unique_id = Helper::generateRandomString($length);
    
    // check if unique exists in database
    $checkUniqueID = User::where( 'unique_id', $unique_id )->get()->count();

    if( $checkUniqueID == 1 ) {
      return $this->getRandomUniqueID($length);
    } else {
      return $unique_id;
    }
  }
}
