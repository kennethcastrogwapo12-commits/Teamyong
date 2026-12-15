
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Teamyong | @yield('title')</title>

    <link rel="stylesheet" href="{{ asset('teamyong.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body.team-layout {
            margin: 0;
            background: #f8f7fc;
            font-family: Arial, sans-serif;
            color: #28164d;
        }

        .team-navbar {
            background: #28164d;
            padding: 16px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(40, 22, 77, .15);
        }

        .team-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
            font-size: 24px;
            font-weight: bold;
        }

        .team-logo {
            width: 43px;
            height: 43px;
            background: #ffd447;
            color: #28164d;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .team-navigation {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .team-navigation a {
            color: #e5d9ff;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            padding: 12px 18px;
            border-radius: 10px;
            transition: .2s;
        }

        .team-navigation a:hover {
            background: #6941c6;
            color: white;
        }

        .team-navigation a.active {
            background: #ffd447;
            color: #28164d;
        }

        .team-account {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .team-account-avatar {
            width: 38px;
            height: 38px;
            background: #ffd447;
            color: #28164d;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .team-account-name {
            color: white;
            font-size: 13px;
        }

        .team-account-name small {
            display: block;
            color: #ffd447;
            margin-top: 4px;
            font-size: 11px;
        }

        .team-account form {
            margin: 0;
        }

        .team-logout {
            border: 1px solid #8264b5;
            background: transparent;
            color: white;
            padding: 11px 14px;
            border-radius: 9px;
            cursor: pointer;
            font-size: 13px;
        }

        .team-logout:hover {
            background: #6941c6;
        }

        .team-main {
            width: 92%;
            max-width: 1250px;
            margin: 35px auto;
            min-height: 75vh;
        }

        .team-project-label {
            font-size: 11px;
            color: #6941c6;
            font-weight: bold;
            letter-spacing: 2px;
            margin-bottom: 18px;
        }

        .team-site-footer {
            text-align: center;
            padding: 25px 15px;
            color: #81768f;
            font-size: 13px;
            border-top: 1px solid #e8e0f3;
        }

        .team-site-footer strong {
            color: #6941c6;
        }

        @media (max-width: 850px) {
            .team-navbar {
                flex-wrap: wrap;
                justify-content: center;
                padding: 15px;
            }

            .team-navigation {
                order: 3;
                width: 100%;
                justify-content: center;
            }

            .team-account-name {
                display: none;
            }

            .team-main {
                width: 94%;
                margin: 20px auto;
            }
        }

        @media (max-width: 480px) {
            .team-brand {
                font-size: 20px;
            }

            .team-navigation a {
                font-size: 12px;
                padding: 10px 13px;
            }

            .team-account-avatar {
                display: none;
            }

            .team-project-label {
                text-align: center;
            }
        }
    </style>
</head>

<body class="team-layout">

    <header class="team-navbar">

        <a class="team-brand" href="/dashboard">

            <div class="team-logo">
                <i class="fa-solid fa-users"></i>
            </div>

            <span>Teamyong.</span>

        </a>

        <nav class="team-navigation">

            <a href="/dashboard"
               class="{{ request()->is('dashboard') ? 'active' : '' }}">

                <i class="fa-solid fa-house"></i>
                About Us

            </a>

            <a href="/members"
               class="{{ request()->is('members*') ? 'active' : '' }}">

                <i class="fa-solid fa-users"></i>
                Manage Members

            </a>

        </nav>

        <div class="team-account">

            <div class="team-account-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="team-account-name">

                <strong>{{ auth()->user()->name }}</strong>

                <small>Group Leader</small>

            </div>

            <form method="POST" action="/logout">

                @csrf

                <button type="submit" class="team-logout">

                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    Logout

                </button>

            </form>

        </div>

    </header>

    <main class="team-main">

        <div class="team-project-label">
            ITM 112 × FREE ELECTIVE 104 / FINALS
        </div>

        @if(session('success'))

            <div class="notice">
                {{ session('success') }}
            </div>

        @endif

        @yield('content')

    </main>

    <footer class="team-site-footer">

        <strong>Teamyong © 2026</strong>

        <p>Group Profile and Member Management System</p>

        <p>ITM 112 & Free Elective 104</p>

    </footer>

</body>
</html>
