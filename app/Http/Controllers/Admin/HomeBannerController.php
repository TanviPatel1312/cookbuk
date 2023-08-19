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
use App\HomeBanner;

class HomeBannerController extends Controller {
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
        return view('admin.homebanner.index');
    }

    // Get paid for minutes data for datatable
    public function list( Request $request )
    {
        // Get homebanner data
        $specializations = HomeBanner::where( 'status', 1 )
            ->get()
            ->toArray();

        $data = array();

        foreach($specializations as $key => $value) {
            //$active_url = $this->specialization_status( $value['status'], $value['id'], route('admin.specialization.changeStatus') );

            $action = '
      <div class="dropdown text-center">
        <i style="font-size: 20px;" class="fa fa-ellipsis-h " data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"></i>
        <ul class="dropdown-menu  pull-right" aria-labelledby="about-us">
          <li>
            <a class="d-none" href="'.url("admin/homebanner/edit/".$value['id']).'">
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
                $value['heading'],
                $value['text'],
               // $active_url,
                $action
            );
        }

        $output = array(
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
        $data['homebanners']=HomeBanner::get();
        return view('admin.homebanner.create',$data);
    }

    // Save homebanner data to database
    public function save( Request $request )
    {
        $occupation = new HomeBanner();
        $occupation->heading = $request['heading'];
        $occupation->text = $request['text'];
        $occupation->created_at = date("Y-m-d H:i:s");
        $occupation->updated_at = date("Y-m-d H:i:s");

        if( $occupation->save() ) {
            return response()->json([
                'error' => false,
                'message' => "Home Banner created successfully."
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

    // Change occupation status
    public function changeStatus(Request $request)
    {
        $statuscode = 400;
        $occupation = HomeBanner::findOrFail( $request->id );
        $occupation->status = $request->status == 'true' ? 1 : 0;

        if( $occupation->save() ) {
            $statuscode = 200;
        }

        $status = $request->status == 'true' ? 'active' : 'deactivate';
        $message = 'Home Banner status ' . $status . ' successfully.';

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
        $data['homebanner'] = HomeBanner::find($id);
        // echo "<pre>";print_r( $data['occupation']->toArray() );die;
        return view( 'admin.homebanner.edit', $data );
    }

    // Update occupation
    public function update( Request $request )
    {
        $id = $request['id'];
        $heading = $request['heading'];
        $text = $request['text'];

        $occupation = HomeBanner::findOrFail( $id );

        if( $heading != '' ) {
            $occupation->heading = $heading;
        }
        if( $text != '' ) {
            $occupation->text = $text;
        }

        $occupation->updated_at = date( "Y-m-d H:i:s" );

        if( $occupation->save() ) {
            return response()->json([
                'error' => false,
                'message' => "Home Banner updated successfully."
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
        $occupation = HomeBanner::findOrFail( $id );

        if( $occupation->delete() ) {
            return response()->json([
                'error' => false,
                'message' => "Home Banner deleted successfully."
            ]);
        } else {
            return response()->json([
                'error' => true,
                'message' => "Something went wrong!"
            ]);
        }
    }
}
