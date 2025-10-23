<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aplikasi Perpustakaan')</title>
    <style>

    body {
        font-family: Arial, "Helvetica Neue", sans-serif;
        margin: 0;
        background-color: #222222;
        padding-bottom: 80px; 
    }


    header {
        background-color: #e50914; 
        padding: 15px 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 5px rgba(0,0,0,0.3);
    }
    header a.logo,
    header nav a:first-child { 
        font-size: 24px;
        font-weight: bold;
        color: #ffffff;
        text-decoration: none;
    }

    header nav a {
        margin-left: 25px;
        text-decoration: none;
        color: #f0f0f0; 
        font-weight: bold;
        font-size: 16px;
        transition: color 0.3s ease;
    }


    header nav a:hover {
        color: #ffffff; 
        text-shadow: 0 0 5px rgba(255,255,255,0.7);
    }

    main.container {
        width: 90%;
        max-width: 1000px;
        margin: 30px auto; 
        background-color: #ffffff; 
        padding: 25px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4); 
    }

    .container h1 {
        color: #333333; 
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 10px;
        margin-top: 0;
    }

    .container p, .container label {
        color: #555555; 
        line-height: 1.6;
    }


    input[type="text"],
    input[type="password"] {
        width: 300px;
        padding: 12px;
        margin-top: 5px;
        margin-bottom: 15px;
        border: 2px solid #cccccc; 
        border-radius: 5px;
        font-size: 16px;
        transition: border-color 0.3s ease;
    }

    input[type="text"]:focus,
    input[type="password"]:focus {
        border-color: #e50914; 
        outline: none;
    }

    button, 
    input[type="submit"],
    .btn { 
        background-color: #e50914; 
        /* Teks putih */
        color: #ffffff; 
        border: none;
        padding: 12px 20px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 5px;
        cursor: pointer;
        text-transform: uppercase; 
        transition: background-color 0.3s ease;
    }

    
    button:hover,
    input[type="submit"]:hover,
    .btn:hover {
        background-color: #c40812; 
    }

    footer {
        background-color: #1a1a1a; 
        color: #888888; 
        text-align: center;
        padding: 20px 0; 
        border-top: 4px solid #333; 
        position: fixed;
        bottom: 0;
        width: 100%;
    }
    </style>
</head>
<body>

    <x-navbar />

    <main class="container">
        @yield('content')
    </main>

    <x-footer />

</body>
</html>