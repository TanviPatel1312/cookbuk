<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesResources;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\User;
use App\LiveVideo;
use DB;
use App\State;
use App\City;
use App\Country;

class Controller extends BaseController
{
    use AuthorizesRequests, AuthorizesResources, DispatchesJobs, ValidatesRequests;
	


	public function getCountry(Request $request)
    {
        $search = $request->get('search');
        $id = $request->get('id');

        $data = Country::when($id, function ($query, $id) {
            $query->where('id', $id);
        })
        ->where('name', 'like', '%' . $search . '%')
        // ->where('is_active','Yes')
        ->orderBy('name' ,'asc')
        ->get();

        return response()->json($data->toArray());

    }


    public function getState(Request $request)
    {

        $search = $request->get('search');
		$id = $request->get('id');


		$query = State::query();
		if ($request->id !="") {
			$query->where('country_id', $id);
		}
		if ($request->search !="") {
			$query->where('name', 'like', '%' . $search . '%');
		}
		$query->orderBy('name' ,'asc');
		
		$data=$query->get();


        return response()->json($data->toArray());
    }


    public function getCity(Request $request)
    {

        $search = $request->get('search');
		$id = $request->get('id');
		

	   $query = City::query();
       if ($request->id !="") {
			$query->where('state_id', $id);
		}
		if ($request->search !="") {
			$query->where('name', 'like', '%' . $search . '%');
		}
		$query->orderBy('name' ,'asc');

		$data=$query->get();

        return response()->json($data->toArray());

	}
	

	public function common_check_exist(Request $request) {

        // dd($request->all());
       
            if($request->id =="")    
            {
                    if($request->condition_db_field !="")    
                    {
                            $count = DB::table($request->table)
                            ->where($request->db_field,'=',$request->form_field)
                            ->where($request->condition_db_field,'=',$request->condition_form_field)
                          
                          
                            ->count();
                    }else{
                        $count	= DB::table($request->table)
                            ->where($request->db_field,'=',$request->form_field)
                     
                            ->count();
                    }
                    if($count==0)
                    {
                            return 'true';
                    }
                    else
                    {
                            return 'false';
                    }

            }
            else
            {
                    if($request->condition_db_field !="")    
                    {
                            $count= DB::table($request->table)
                            ->where($request->db_field,'=',$request->form_field)
                            ->where('id','<>',$request->id)
                            ->where($request->condition_db_field,'=',$request->condition_form_field)
                        
                            ->count();
                    }else{
                            $count= DB::table($request->table)
                            ->where($request->db_field,'=',$request->form_field)
                            ->where('id','<>',$request->id)
                            ->count();
                    }

                    if($count==0)
                    {
                            return 'true';
                    }
                    else
                    {
                            return 'false';
                    }
            }


    }
	
	function countries()
	{
		$countries = DB::select('SELECT * FROM countries WHERE status=1 order by name');
		echo json_encode($countries); 
	}
	function states(Request $request)  
	{
		if($request->id  && $request->id>0)
		{
			$states = DB::select('SELECT * FROM country_states WHERE  country_id='.$request->id.' order by name');
			echo json_encode($states); 
		}
		else
		echo json_encode(array('Not Found')); 
	}
	
	function occupations(Request $request)  
	{
		 
			$states = DB::select('SELECT * FROM occupations WHERE  order by occptitle ASC');
			echo json_encode($states); 
		 
	}
	function ethnicity(Request $request)  
	{
		 
			$states = DB::select('SELECT * FROM ethnicities WHERE  status=1 order by ethnicity ASC');
			echo json_encode($states); 
		 
	}
	
	function topfilter(Request $request)  
	{
		$data=array();
		if($request->filter=='custom')
		{
			 $users = User::select('*')->where('status',1) 
			 					->whereRaw("name  like '%".$request->customtxt."%' ")->orderBy('name','ASC')->get();	
			 
			 foreach ($users as  $user){
				 $query = LiveVideo::where('is_streaming', DEFAULT_TRUE) 
				 		->where('status', 0)->where('user_id', $user->id)
						 ->first();
				$islive=0;
				if($query)
					$islive=1;
				$data[]=array('userinfo'=>$user,'livestream'=>$query,'islive'=>$islive);
			 }
			 
			  return view('user.index_filter')
                        ->with('home_categories', $data); 
		}
		else if($request->filter=='ethnicity')
		{
			$users = User::select('*')->where('status',1) 
			 					->whereRaw("ethnicity ='".$request->ethnicity."'")->orderBy('name','ASC')->get();	
			 
			 foreach ($users as  $user){
				 $query = LiveVideo::where('is_streaming', DEFAULT_TRUE) 
				 		->where('status', 0)->where('user_id', $user->id)
						 ->first();
				$islive=0;
				if($query)
					$islive=1;
				$data[]=array('userinfo'=>$user,'livestream'=>$query,'islive'=>$islive);
			 }
			 
			  return view('user.index_filter')
                        ->with('home_categories', $data);
		}
		else
		{
			$users = User::select('*')->where('status',1) 
			 					->whereRaw("country ='".$request->countryname."'")->orderBy('name','ASC')->get();	
			 
			 foreach ($users as  $user){
				 $query = LiveVideo::where('is_streaming', DEFAULT_TRUE) 
				 		->where('status', 0)->where('user_id', $user->id)
						 ->first();
				$islive=0;
				if($query)
					$islive=1;
				$data[]=array('userinfo'=>$user,'livestream'=>$query,'islive'=>$islive);
			 }
			 
			  return view('user.index_filter')
                        ->with('home_categories', $data);
		}
		return 'No matching result found'; 
	}
	
	
	
}
