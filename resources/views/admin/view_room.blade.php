<!DOCTYPE html>
<html>
<head>
    @include('admin.css')
<style type="text/css">
    .table_deg
    {
        border: 2px solid white;
        margin: auto;
        width: 80%;
        text-align: center;
        margin-top: 40px;
    }
    .th_deg
    {
        background-color: #864dd9;
        padding: 15px;
    }
    tr
    {
        border: 3px solid white;
    }
    td
    {
        padding: 10px;
    }
</style>
</head>
<body>
@include('admin.header')
<!-- Sidebar Navigation-->
@include('admin.sidebar')
<!-- Sidebar Navigation end-->
<div class="page-content">
    <div class="page-header">
        <div class="container-fluid">
            <table class="table_deg">
                <tr>
                    <th class="th_deg">Room Title</th>
                    <th class="th_deg">Description</th>
                    <th class="th_deg">Price</th>
                    <th class="th_deg">WIFI</th>
                    <th class="th_deg">Room Type</th>
                    <th class="th_deg">Image</th>
                    <th class="th_deg">Delete</th>
                    <th class="th_deg">Update</th>
                </tr>
{{--                admin date --}}
                @foreach($date as $date)
                <tr>
                    <td>{{$date->room_title}}</td>
                    <td>{!! Str::limit($date->description,150) !!}</td>
                    <td>{{$date->price}}$</td>
                    <td>{{$date->wifi}}</td>
                    <td>{{$date->room_type}}</td>
                    <td>
                        <img width="100" src="room/{{$date->image}}">
                    </td>
                    <td>
                        <a onclick="return confirm('Are ypu sure to delete this');" class="btn btn-danger" href="{{url('room_delete',$date->id)}}">Delete</a>
                    </td>
                    <td>
                        <a class="btn btn-warning" href="{{url('room_update',$date->id)}}">Update</a>
                    </td>

                </tr>
                @endforeach
            </table>
        </div>
    </div>
</div>
<!-- Footer-->
@include('admin.footer')
</body>
</html>
