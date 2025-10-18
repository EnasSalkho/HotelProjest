<!DOCTYPE html>
<html>
<head>
    <base href="/public">
    @include('admin.css')
    <style type="text/css">
        label
        {
            display: inline-block;
            width: 200px;
        }
        .div_deg
        {
            padding-top: 30px;
        }
        .dev_center
        {
            padding-top: 40px;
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
            <div class="dev_center">
                <h1 style="font-size: 30px; font-weight: bold; text-align: center">UPDATE ROOMS</h1>
                <form action="{{url('edit_room',$date->id)}}" method="Post" enctype="multipart/form-data">
                    @csrf
                    <div class="div_deg">
                        <label>Room Title</label>
                        <input type="text" name="title" value="{{$date->room_title}}">
                    </div>
                    <div class="div_deg">
                        <label>Room Description</label>
                        <textarea name="description">{{$date->description}}</textarea>
                    </div>
                    <div class="div_deg">
                        <label>Price</label>
                        <input type="number" name="price" value="{{$date->price}}">
                    </div>
                    <div class="div_deg">
                        <label>Room Type</label>
                        <select name="type">
                            <option selected value="{{$date->room_type}}">{{$date->room_type}}</option>
                            <option value="regular">Regular</option>
                            <option value="premium">Premium</option>
                            <option value="Deluxe">Deluxe</option>
                        </select>
                    </div>
                    <div class="div_deg">
                        <label>WIFI</label>
                        <select name="wifi">
                            <option selected value="{{$date->wifi}}">{{$date->wifi}}</option>
                            <option value="yes">Yes</option>
                            <option value="no">No</option>
                        </select>
                    </div>
                    <div class="div_deg">
                        <label>Current Image</label>
                        <img style="margin: auto;" width="150" src="/room/{{$date->image}}">
                    </div>

                    <div class="div_deg">
                        <label>Upload Image</label>
                        <input type="file" name="image">
                    </div>
                    <div class="div_deg">
                        <input class="btn btn-primary" type="submit" value="Update Room">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Footer-->
@include('admin.footer')
</body>
</html>
