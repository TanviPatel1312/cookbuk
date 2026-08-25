<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Requests;
use App\Helpers\Helper;
use Validator;
use Auth;
use Setting;
use Log;
use DB;
use Exception;
use App\Traits\DatatablTrait;
use File;
use App\FAQ;

class FAQController extends Controller {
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
    return view('admin.faq.index');
  }

  // Get paid for minutes data for datatable
  public function list( Request $request )
  {

    $draw = $request->input("draw");
    $start = $request->input("start");
    $length = $request->input("length");
    
    // Get faq data
    $faq = FAQ::where( 'is_deleted', 0 )
    ->orderBy( 'created_at', 'DESC' )
    ->get()
    ->toArray();

    $data = array();

    foreach($faq as $key => $value) {

      $active_url = $this->faq_status( $value['status'], $value['id'], route('admin.faq.changeStatus') );

      $action = '
      <div class="dropdown text-center">
        <i style="font-size: 20px;" class="fa fa-ellipsis-h " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
        <ul class="dropdown-menu  pull-right" aria-labelledby="about-us">
          <li>
            <a class="d-none" href="'.url("admin/faq/edit/".$value['id']).'">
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
        $value['title'],
        $value['content'],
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

  // faq add page
  public function create()
  {
    $data['faq'] = FAQ::get();
    $data['ethnicities'] = \DB::table('ethnicities')->get();
    return view('admin.faq.create',$data);
  }

  // Save faq data to database
  public function save( Request $request )
  {
    $faq = new FAQ();
    $faq->title = $request['title'];
    $faq->content = $request['content'];
    $faq->created_at = date("Y-m-d H:i:s");
    $faq->updated_at = date("Y-m-d H:i:s");

    if( $faq->save() ) {
      return response()->json([
        'error' => false,
        'message' => "FAQ created successfully."
      ]);
    } else {
      return response()->json([
        'error' => true,
        'message' => "Something went wrong!"
      ]);
    }
  }

  // Change faq status
  public function changeStatus(Request $request)
  {
    $statuscode = 400;
    $faq = FAQ::findOrFail( $request->id );
    $faq->status = $request->status == 'true' ? 1 : 0;

    if( $faq->save() ) {
      $statuscode = 200;
    }

    $status = $request->status == 'true' ? 'active' : 'deactivate';
    $message = 'FAQ status ' . $status . ' successfully.';

    return response()->json(
      [
        'success' => true,
        'message' => $message
      ],
      $statuscode
    );
  }

  // Open faq edit page
  public function edit($id)
  {
    $data['faq'] = FAQ::find($id);
    return view( 'admin.faq.edit', $data );
  }

  // Update faq
  public function update( Request $request )
  {
    $id = $request['id'];
    $title = $request['title'];
    $content = $request['content'];

    $faq = FAQ::findOrFail( $id );

    if( $title != '' ) {
      $faq->title = $title;
    }

    if( $content != '' ) {
      $faq->content = $content;
    }

    $faq->updated_at = date( "Y-m-d H:i:s" );

    if( $faq->save() ) {
      return response()->json([
        'error' => false,
        'message' => "FAQ updated successfully."
      ]);
    } else {
      return response()->json([
        'error' => true,
        'message' => "Something went wrong!"
      ]);
    }
  }

  // Delete faq
  public function delete( $id )
  {
    $faq = FAQ::findOrFail( $id );

    $faq->is_deleted = 1;

    if( $faq->save() ) {
      return response()->json([
        'error' => false,
        'message' => "FAQ deleted successfully."
      ]);
    } else {
      return response()->json([
        'error' => true,
        'message' => "Something went wrong!"
      ]);
    }
  }
}
