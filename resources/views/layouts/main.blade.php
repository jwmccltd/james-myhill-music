<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <title>@yield('title', 'James Myhill | Composer & Film Composer')</title>
        <meta name="description" content="@yield('meta_description', 'James Myhill is a composer and film composer creating orchestral, electronic, rock and hybrid music for screen and media.')">
        <meta name="robots" content="index, follow">
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="James Myhill">
        <meta property="og:title" content="@yield('title', 'James Myhill | Composer & Film Composer')">
        <meta property="og:description" content="@yield('meta_description', 'James Myhill is a composer and film composer creating orchestral, electronic, rock and hybrid music for screen and media.')">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ asset('images/slide-folder/slides/slide-1.jpg') }}">
        <meta property="og:image:alt" content="Keyboard and sheet music">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="@yield('title', 'James Myhill | Composer & Film Composer')">
        <meta name="twitter:description" content="@yield('meta_description', 'James Myhill is a composer and film composer creating orchestral, electronic, rock and hybrid music for screen and media.')">
        <meta name="twitter:image" content="{{ asset('images/slide-folder/slides/slide-1.jpg') }}">
        <script type="application/ld+json">
            {
                "@@context": "https://schema.org",
                "@type": "Person",
                "name": "James Myhill",
                "url": "https://jamesmyhill.net/",
                "jobTitle": "Composer and Film Composer",
                "description": "Composer and music producer creating orchestral, electronic, rock and hybrid music for screen and media.",
                "knowsAbout": ["Film scoring", "Orchestral composition", "Electronic music", "Hybrid music production"],
                "sameAs": [
                    "https://www.facebook.com/jwmyhill",
                    "https://www.instagram.com/jwmyhill",
                    "https://open.spotify.com/artist/0exUdsWydh0A0rnG0dnxWK",
                    "https://soundcloud.com/jwmyhill"
                ]
            }
        </script>
        @vite(['resources/scss/app.scss', 'resources/js/app.js'])
        @stack('scripts')
    </head>
    <body>
        @include('layouts.nav')

        <div class="content">
            @yield('content')
        </div>

        @include('layouts.footer')
    </body>
</html>
