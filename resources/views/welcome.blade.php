<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <style>
        body {
            font-family: 'Figtree', ui-sans-serif, system-ui, sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
        }

        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        .nav-bar {
            width: 100%;
            background-color: #ffffff;
            padding: 1rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-logo {
            display: flex;
            align-items: center;
        }

        .nav-links {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            text-align: center;
        }

        .content-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2.5rem;
        }

        .text-section h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1f2937;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .image-section img {
            max-width: 100%;
            height: auto;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        @media (min-width: 768px) {
            .main-content {
                text-align: left;
            }
            .content-inner {
                flex-direction: row;
                text-align: left;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav-bar">
            <div class="nav-logo">
                <img src="https://e7.pngegg.com/pngimages/440/795/png-clipart-logo-servicio-nacional-de-aprendizaje-sena-symbol-national-training-service-dragon-ball-logo-angle-text-thumbnail.png" alt="Logo SENA" style="height: 40px; width: auto;">
            </div>
            @if (Route::has('login'))
                <nav class="nav-links">
                    @auth
                        <a href="{{ url('/dashboard') }}" style="color: #000; text-decoration: none; padding: 8px 12px; border-radius: 6px; transition: color 0.3s; font-weight: 600;">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" style="color: #000; text-decoration: none; padding: 8px 12px; border-radius: 6px; transition: color 0.3s; font-weight: 600;">
                            Log in
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" style="color: #000; text-decoration: none; padding: 8px 12px; border-radius: 6px; transition: color 0.3s; font-weight: 600;">
                                Register
                            </a>
                        @endif
                    @endauth
                </nav>
            @endif
        </div>

        <div class="main-content">
            <div class="content-inner">
                <div class="text-section" style="max-width: 500px;">
                    <h1>
                        ¡Bienvenidos al sistema de registro y control de computadores!
                    </h1>
                </div>

                <div class="image-section" style="max-width: 384px;">
                    <img src="https://png.pngtree.com/png-clipart/20240723/original/pngtree-professional-woman-with-laptop-png-image_15612843.png" alt="Mujer usando una laptop" style="width: 100%;">
                </div>
            </div>
        </div>
    </div>
</body>
</html>