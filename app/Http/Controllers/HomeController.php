<?php

namespace App\Http\Controllers;

use App\Models\BookRoom;
use App\Models\Room;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function room_details($id)
    {
        $room = Room::find($id);
        return view('home.room_details',compact('room'));
    }
    public function add_bookRoom(Request $request ,$id)
    {
        $request->validate([
            'startDate' => 'required|date',
            'endDate' => 'required|date|after:startDate',
        ]);
        $date = new BookRoom();
//        db                name=
        $date->room_id = $id;
        $date->name = $request->name;
        $date->email = $request->email;
        $date->phone = $request->phone;
        $date->start_date = $request->startDate;
        $date->end_date = $request->endDate;
        $date->save();
        return redirect()->back()->with('message','Room Booked Successfully');
    }
}
