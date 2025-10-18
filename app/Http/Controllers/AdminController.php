<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
class AdminController extends Controller
{
    public function index()
    {
        if(Auth::id())
        {
            $usertype = Auth()->user()->usertype;

            if($usertype == 'user')
            {
                $room = Room::all();
                return view('home.index',compact('room'));
            }

            else if($usertype == 'admin')
            {
                return view('admin.index');
            }

            else
            {
                return redirect()->back();
            }
        }
    }
    public function home()
    {
        $room = Room::all();
        return view('home.index',compact('room'));
    }
    public function create_room()
    {
        return view('admin.create_room');
    }
    public function add_room(Request $request)
    {
        $date = new Room;
        // db               blade
        $date->room_title = $request->title;
        $date->description = $request->description;
        $date->price = $request->price;
        $date->wifi = $request->wifi;
        $date->room_type = $request->type;
        $image = $request->image;
        if($image)
        {
            $imagename = time().'.'.$image->getClientOriginalExtension();
            $request->image->move('room', $imagename);
            $date->image = $imagename;
        }
        $date->save();
        return redirect()->back();
    }
    public function view_room()
    {
        $date  = Room::all();
        return view('admin.view_room', compact('date'));
    }
    public function room_delete($id)
    {
        $date = Room::find($id);
        $date->delete();
        return redirect()->back();
    }
    public function room_update($id)
    {
        $date = Room::find($id);
        return view('admin.update_room',compact('date'));
    }
    public function edit_room(Request $request,$id)
    {
        $date = Room::find($id);
        $date->room_title = $request->title;
        $date->description = $request->description;
        $date->price = $request->price;
        $date->wifi = $request->wifi;
        $date->room_type = $request->type;
        $image = $request->image;
        if($image)
        {
            $imagename = time().'.'.$image->getClientOriginalExtension();
            $request->image->move('room', $imagename);
            $date->image = $imagename;
        }
        $date->save();
        return redirect()->back();
    }
}
