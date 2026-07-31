<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Web Application')</title>
</head>
<body style="margin: 0; padding: 0; font-family: system-ui, -apple-system, sans-serif; background-color: #f4f6f9; min-height: 100vh; display: flex; flex-direction: column;">

    <!-- TOP NAVIGATION BAR -->
    <header style="width: 100%; background: #ffffff; border-bottom: 1px solid #e0e0e0; box-shadow: 0 2px 4px rgba(0,0,0,0.04); position: relative; z-index: 100;">
        <div style="max-width: 1000px; margin: 0 auto; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; box-sizing: border-box;">
            
            <!-- Left: Site Title -->
            <div>
                <a href="{{ route('posts.index') }}" style="font-weight: bold; font-size: 1.25em; color: #1a202c; text-decoration: none;">
                    My Web Application
                </a>
            </div>

            <!-- Right: Navigation & Auth Links -->
            <div style="display: flex; align-items: center; gap: 20px;">
                <a href="{{ route('posts.index') }}" style="color: #4a5568; text-decoration: none; font-weight: 500;">
                    All Posts
                </a>

                <a href="{{ route('posts.create') }}" style="color: #4a5568; text-decoration: none; font-weight: 500;">
                    Write a Post
                </a>

                <span style="color: #cbd5e0;">|</span>

                @auth
                    <!-- Logged In Links -->
                    <a href="{{ url('/dashboard') }}" style="color: #3182ce; font-weight: 600; text-decoration: none;">
                        Dashboard
                    </a>

                    <span style="font-size: 0.85em; color: #718096;">
                        ({{ Auth::user()->name }})
                    </span>

                    <form method="POST" action="{{ route('logout') }}" style="margin: 0; display: inline;">
                        @csrf
                        <button type="submit" style="background: none; border: none; color: #e53e3e; cursor: pointer; font-size: 0.9em; text-decoration: underline; padding: 0;">
                            Log Out
                        </button>
                    </form>
                @else
                    <!-- Logged Out Links -->
                    <a href="{{ route('login') }}" style="color: #3182ce; font-weight: 600; text-decoration: none;">
                        Log In
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" style="background: #3182ce; color: white; padding: 6px 14px; border-radius: 4px; text-decoration: none; font-size: 0.9em; font-weight: 600;">
                            Register
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT AREA -->
    <main style="flex: 1; max-width: 800px; width: 100%; margin: 30px auto; padding: 0 20px; box-sizing: border-box;">
        
        <!-- Flash Message Banner -->
        @if(session('success'))
            <div style="background: #c6f6d5; color: #22543d; border: 1px solid #9ae6b4; padding: 12px 20px; margin-bottom: 20px; border-radius: 6px; font-weight: 600;">
                ✓ {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer style="width: 100%; background: #ffffff; text-align: center; padding: 20px 0; border-top: 1px solid #e0e0e0; color: #718096; font-size: 0.9em; margin-top: auto;">
        &copy; {{ date('Y') }} My Web Application. All rights reserved.
    </footer>

</body>
</html>
