<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
</head>
<body>


<header class="header">
    
    <div class="header-left">
        <div class="brand">
            <a class="logo" href="/">Laravel 11</a>    
        </div>
    </div>

    <div class="header-right">
        <ul class="nav-bar">
            <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="/users">Users</a></li>
            <li class="nav-item"><a class="nav-link" href="/students">Students</a></li>
            <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
        </ul>
    </div>
    
</header>


@if(Session('success'))
    <h3 class="success">{{Session('success')}}</h3>
@endif

@if(Session('error'))
    <h3 class="error">{{Session('error')}}</h3>
@endif

@if($errors->any())
    <div class="validation-error">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
