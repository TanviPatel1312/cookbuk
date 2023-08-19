<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Requests;
use App\CMS;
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

class CMSController extends Controller {
  use DatatablTrait;

  public function __construct()
  {
    $this->middleware('admin');  
  }

  /**
    * To save privacy policy content
    * @created By - Jaypal
    * @updated by - 
  */
  public function privacy( Request $request )
  {
    $content = CMS::where( 'type', 'privacy' )->first()->toArray();

    if( $request->ajax() ) {
      $privacy = CMS::find( $request->id );
      // echo "<pre>";print_r( $privacy );die;
      $privacy->content = $request->cktext;
      $privacy->updated_at = date( "Y-m-d H:i:s" );

      if( $privacy->save() ) {
        return response()->json([
          'error' => false,
          'message' => "Privacy updated successfully."
        ]);
      } else {
        return response()->json([
          'error' => true,
          'message' => "Something went wrong!"
        ]);
      }
    }

    return view('admin.cms.privacy',$content);
  }

  /**
    * To save terms content
    * @created By - Jaypal
    * @updated by - 
  */
  public function terms( Request $request )
  {
    $content = CMS::where( 'type', 'term' )->first()->toArray();

    if( $request->ajax() ) {
      $terms = CMS::find( $request->id );
      $terms->content = $request->cktext;
      $terms->updated_at = date( "Y-m-d H:i:s" );

      if( $terms->save() ) {
        return response()->json([
          'error' => false,
          'message' => "Terms updated successfully."
        ]);
      } else {
        return response()->json([
          'error' => true,
          'message' => "Something went wrong!"
        ]);
      }
    }

    return view('admin.cms.terms',$content);
  }
}
