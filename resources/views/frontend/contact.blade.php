@extends('layouts.frontend')
@section('content')
    <div id="contact-page">
        <div class="page-header">
            <h1>Contact Us</h1>
            <p>Connect | Discuss | Choose</p>
        </div>

        <form action="" method="post">
            <label for="name">Name</label>
            <input type="text" name="name" placeholder="Enter your name">
            <label for="mobile">Contact Number</label>
            <input type="text" name="mobile" placeholder="Enter your mobile number">
            <textarea for="query">Enter your message</textarea>
        </form>
        
    </div>
@endsection