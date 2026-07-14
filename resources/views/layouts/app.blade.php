<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        // Ensure settings are loaded if not already available
        if (!isset($settings)) {
            $settings = new \App\Support\SettingsObject(array_merge(
                \App\Models\Setting::allSettings(),
                \App\Models\LandingPageSetting::allSettings()
            ));
        }
    @endphp

    <title>@yield('title', $settings->meta_title ?? config('app.name')) - @yield('subtitle', 'Professional Company Profile')</title>

    <!-- Favicon -->
    @if(isset($settings->favicon) && $settings->favicon && file_exists(public_path('uploads/' . $settings->favicon)))
    <link rel="icon" href="{{ asset('uploads/' . $settings->favicon) }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('uploads/' . $settings->favicon) }}" type="image/x-icon">
    @else
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    @endif

    <!-- SEO Meta Tags -->
    <meta name="description" content="@yield('meta_description', $settings->meta_description ?? ($settings['seo_meta_description'] ?? 'Professional company profile with modern design'))">
    <meta name="keywords" content="@yield('meta_keywords', $settings->meta_keywords ?? ($settings['seo_keywords'] ?? 'company, profile, professional, services'))">
    @if($settings->meta_author || ($settings['seo_author'] ?? false))
    <meta name="author" content="{{ $settings->meta_author }}">
    @endif

    <!-- Open Graph / Facebook -->
    @if(isset($settings->og_image) && $settings->og_image && file_exists(public_path('uploads/' . $settings->og_image)))
    <meta property="og:image" content="{{ asset('uploads/' . $settings->og_image) }}">
    @endif
    <meta property="og:title" content="@yield('title', $settings->meta_title ?? config('app.name'))">
    <meta property="og:description" content="@yield('meta_description', $settings->meta_description ?? 'Professional company profile with modern design')">

    <!-- Twitter Card -->
    @if($settings->twitter_card)
    <meta name="twitter:card" content="{{ $settings->twitter_card }}">
    @endif

    <!-- TailwindCSS CDN (Note: For production, install Tailwind via PostCSS or CLI for better performance) -->
    <!-- @see https://tailwindcss.com/docs/installation -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Get color settings from server
        const primaryColor = '{{ $settings['primary_color'] ?? '#0ea5e9' }}';
        const primaryColorHover = '{{ $settings['primary_color_hover'] ?? '#0284c7' }}';
        const accentColor = '{{ $settings['accent_color'] ?? '#d946ef' }}';
        const accentColorHover = '{{ $settings['accent_color_hover'] ?? '#c026d3' }}';
        const darkColor = '{{ $settings['dark_color'] ?? '#0f172a' }}';

        // Generate color shades (simplified version)
        function generateColorShades(baseColor) {
            // Simple shade generator - creates lighter/darker variants
            const shades = {};
            shades['50'] = baseColor + '0a'; // 5% opacity hex
            shades['100'] = baseColor + '1a';
            shades['200'] = baseColor + '33';
            shades['300'] = baseColor + '66';
            shades['400'] = baseColor + '99';
            shades['500'] = baseColor;
            shades['600'] = baseColor;
            shades['700'] = baseColor;
            shades['800'] = baseColor + 'cc';
            shades['900'] = baseColor + 'f2';
            shades['950'] = baseColor + 'fa';
            return shades;
        }

        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '{{ $settings['primary_color'] ?? '#0ea5e9' }}1a',
                            100: '{{ $settings['primary_color'] ?? '#0ea5e9' }}33',
                            200: '{{ $settings['primary_color'] ?? '#0ea5e9' }}66',
                            300: '{{ $settings['primary_color'] ?? '#0ea5e9' }}99',
                            400: '{{ $settings['primary_color'] ?? '#0ea5e9' }}cc',
                            500: '{{ $settings['primary_color'] ?? '#0ea5e9' }}',
                            600: '{{ $settings['primary_color_hover'] ?? '#0284c7' }}',
                            700: '{{ $settings['primary_color_hover'] ?? '#0284c7' }}cc',
                            800: '{{ $settings['primary_color_hover'] ?? '#0284c7' }}99',
                            900: '{{ $settings['primary_color_hover'] ?? '#0284c7' }}66',
                            950: '{{ $settings['primary_color_hover'] ?? '#0284c7' }}33',
                        },
                        accent: {
                            50: '{{ $settings['accent_color'] ?? '#d946ef' }}1a',
                            100: '{{ $settings['accent_color'] ?? '#d946ef' }}33',
                            200: '{{ $settings['accent_color'] ?? '#d946ef' }}66',
                            300: '{{ $settings['accent_color'] ?? '#d946ef' }}99',
                            400: '{{ $settings['accent_color'] ?? '#d946ef' }}cc',
                            500: '{{ $settings['accent_color'] ?? '#d946ef' }}',
                            600: '{{ $settings['accent_color_hover'] ?? '#c026d3' }}',
                            700: '{{ $settings['accent_color_hover'] ?? '#c026d3' }}cc',
                            800: '{{ $settings['accent_color_hover'] ?? '#c026d3' }}99',
                            900: '{{ $settings['accent_color_hover'] ?? '#c026d3' }}66',
                            950: '{{ $settings['accent_color_hover'] ?? '#c026d3' }}33',
                        },
                        dark: {
                            50: '{{ $settings['dark_color'] ?? '#0f172a' }}0a',
                            100: '{{ $settings['dark_color'] ?? '#0f172a' }}1a',
                            200: '{{ $settings['dark_color'] ?? '#0f172a' }}33',
                            300: '{{ $settings['dark_color'] ?? '#0f172a' }}66',
                            400: '{{ $settings['dark_color'] ?? '#0f172a' }}99',
                            500: '{{ $settings['dark_color'] ?? '#0f172a' }}cc',
                            600: '{{ $settings['dark_color'] ?? '#0f172a' }}',
                            700: '{{ $settings['dark_color'] ?? '#0f172a' }}',
                            800: '{{ $settings['dark_color'] ?? '#0f172a' }}',
                            900: '{{ $settings['dark_color'] ?? '#0f172a' }}',
                            950: '{{ $settings['dark_color'] ?? '#0f172a' }}',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'],
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delayed': 'float 6s ease-in-out 3s infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                        'gradient': 'gradient 8s linear infinite',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'slide-down': 'slideDown 0.5s ease-out',
                        'fade-in': 'fadeIn 0.5s ease-out',
                        'scale-in': 'scaleIn 0.3s ease-out',
                        'spin': 'spin 1s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        gradient: {
                            '0%, 100%': { backgroundPosition: '0% 50%' },
                            '50%': { backgroundPosition: '100% 50%' },
                        },
                        slideUp: {
                            '0%': { transform: 'translateY(20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        slideDown: {
                            '0%': { transform: 'translateY(-20px)', opacity: '0' },
                            '100%': { transform: 'translateY(0)', opacity: '1' },
                        },
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        scaleIn: {
                            '0%': { transform: 'scale(0.9)', opacity: '0' },
                            '100%': { transform: 'scale(1)', opacity: '1' },
                        },
                        spin: {
                            '0%': { transform: 'rotate(0deg)' },
                            '100%': { transform: 'rotate(360deg)' },
                        },
                    },
                    backgroundSize: {
                        '300%': '300%',
                    },
                    backdropBlur: {
                        xs: '2px',
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts - Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- HTMX -->
    <script src="https://unpkg.com/htmx.org@1.9.10"></script>

    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.13.3/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        .htmx-indicator { display: none; }
        .htmx-request .htmx-indicator { display: inline-block; }
        .htmx-request.htmx-indicator { display: inline-block; }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: {{ $settings['dark_color'] ?? '#0f172a' }}1a;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, {{ $settings['primary_color'] ?? '#0ea5e9' }}, {{ $settings['primary_color_hover'] ?? '#0284c7' }});
            border-radius: 5px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, {{ $settings['primary_color_hover'] ?? '#0284c7' }}, {{ $settings['dark_color'] ?? '#0f172a' }});
        }

        /* Glass Morphism */
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .glass-dark {
            background: rgba({{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 1, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 3, 2)) }}, {{ hexdec(substr($settings['dark_color'] ?? '#0f172a', 5, 2)) }}, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px 0 {{ $settings['dark_color'] ?? '#0f172a' }}1a;
        }

        /* Gradient Text - Dynamic Colors */
        .gradient-text {
            background: linear-gradient(135deg, {{ $settings['primary_color'] ?? '#0ea5e9' }} 0%, {{ $settings['accent_color'] ?? '#d946ef' }} 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Gradient Background - Dynamic Colors */
        .gradient-bg {
            background: linear-gradient(-45deg, {{ $settings['primary_color'] ?? '#0ea5e9' }}, {{ $settings['primary_color_hover'] ?? '#0284c7' }}, {{ $settings['accent_color'] ?? '#d946ef' }}, {{ $settings['accent_color_hover'] ?? '#c026d3' }});
            background-size: 300% 300%;
            animation: gradient 8s ease infinite;
        }

        /* Mesh Gradient - Dynamic Colors */
        .mesh-gradient {
            background:
                radial-gradient(at 0% 0%, {{ $settings['primary_color'] ?? '#0ea5e9' }}26 0px, transparent 50%),
                radial-gradient(at 100% 0%, {{ $settings['accent_color'] ?? '#d946ef' }}26 0px, transparent 50%),
                radial-gradient(at 100% 100%, {{ $settings['primary_color'] ?? '#0ea5e9' }}26 0px, transparent 50%),
                radial-gradient(at 0% 100%, {{ $settings['accent_color'] ?? '#d946ef' }}26 0px, transparent 50%);
        }

        /* Glow Effect - Dynamic Colors */
        .glow {
            box-shadow: 0 0 20px {{ $settings['primary_color'] ?? '#0ea5e9' }}4d;
        }
        .glow-purple {
            box-shadow: 0 0 20px {{ $settings['accent_color'] ?? '#d946ef' }}4d;
        }

        /* Blob Animation */
        .blob {
            border-radius: 9999px;
            filter: blur(80px);
            opacity: 0.4;
            animation: float 10s ease-in-out infinite;
        }

        /* Radial Gradient Utility */
        .bg-gradient-radial {
            background: radial-gradient(ellipse at center, var(--tw-gradient-stops));
        }

        /* Enhanced shadow utilities - Dynamic Colors */
        .shadow-glow-primary {
            box-shadow: 0 0 40px {{ $settings['primary_color'] ?? '#0ea5e9' }}66;
        }
        .shadow-glow-accent {
            box-shadow: 0 0 40px {{ $settings['accent_color'] ?? '#d946ef' }}66;
        }

        /* Smooth text rendering */
        body {
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* TinyMCE Content Styling */
        .tinyMCE-content h1 {
            font-size: 2.25rem;
            font-weight: 700;
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
            line-height: 1.2;
        }
        .tinyMCE-content h2 {
            font-size: 1.875rem;
            font-weight: 700;
            margin-top: 1.75rem;
            margin-bottom: 0.75rem;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
            line-height: 1.3;
        }
        .tinyMCE-content h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin-top: 1.5rem;
            margin-bottom: 0.5rem;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
            line-height: 1.4;
        }
        .tinyMCE-content h4 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-top: 1.25rem;
            margin-bottom: 0.5rem;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
        }
        .tinyMCE-content h5 {
            font-size: 1.125rem;
            font-weight: 600;
            margin-top: 1.25rem;
            margin-bottom: 0.5rem;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
        }
        .tinyMCE-content h6 {
            font-size: 1rem;
            font-weight: 600;
            margin-top: 1.25rem;
            margin-bottom: 0.5rem;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
        }
        .tinyMCE-content p {
            font-size: 1rem;
            line-height: 1.75;
            margin-bottom: 1.25rem;
            color: #4b5563;
        }
        .tinyMCE-content a {
            color: {{ $settings['primary_color'] ?? '#0ea5e9' }};
            text-decoration: none;
            font-weight: 500;
        }
        .tinyMCE-content a:hover {
            text-decoration: underline;
            color: {{ $settings['primary_color_hover'] ?? '#0284c7' }};
        }
        .tinyMCE-content ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-bottom: 1.25rem;
        }
        .tinyMCE-content ol {
            list-style-type: decimal;
            padding-left: 1.5rem;
            margin-bottom: 1.25rem;
        }
        .tinyMCE-content li {
            margin-bottom: 0.5rem;
            color: #4b5563;
            line-height: 1.75;
        }
        .tinyMCE-content li > ul,
        .tinyMCE-content li > ol {
            margin-top: 0.5rem;
            margin-bottom: 0.5rem;
        }
        .tinyMCE-content img {
            border-radius: 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            max-width: 100%;
            height: auto;
            margin: 1.5rem 0;
        }
        .tinyMCE-content blockquote {
            border-left: 4px solid {{ $settings['primary_color'] ?? '#0ea5e9' }};
            background: {{ $settings['primary_color'] ?? '#0ea5e9' }}0a;
            padding: 1rem 1.5rem;
            margin: 1.5rem 0;
            font-style: italic;
            color: #374151;
            border-radius: 0 0.5rem 0.5rem 0;
        }
        .tinyMCE-content code {
            background: #f3f4f6;
            padding: 0.125rem 0.375rem;
            border-radius: 0.25rem;
            font-size: 0.875rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            color: #1f2937;
        }
        .tinyMCE-content pre {
            background: #111827;
            color: #f9fafb;
            padding: 1.25rem;
            border-radius: 0.75rem;
            overflow-x: auto;
            margin: 1.5rem 0;
            font-size: 0.875rem;
            line-height: 1.7;
        }
        .tinyMCE-content pre code {
            background: transparent;
            padding: 0;
            color: inherit;
            font-size: inherit;
        }
        .tinyMCE-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
            background: white;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
        }
        .tinyMCE-content th {
            background: #f9fafb;
            padding: 0.75rem 1rem;
            text-align: left;
            font-weight: 600;
            color: #111827;
            border-bottom: 2px solid #e5e7eb;
        }
        .tinyMCE-content td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #e5e7eb;
            color: #4b5563;
        }
        .tinyMCE-content tr:last-child td {
            border-bottom: none;
        }
        .tinyMCE-content tr:hover td {
            background: #f9fafb;
        }
        .tinyMCE-content hr {
            border: none;
            border-top: 2px solid #e5e7eb;
            margin: 2rem 0;
        }
        .tinyMCE-content strong {
            font-weight: 700;
            color: #111827;
        }
        .tinyMCE-content em {
            font-style: italic;
        }

        /* QuillJS Content Styling */
        .ql-editor {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            font-size: 1rem;
            line-height: 1.75 !important;
            color: #4b5563;
            padding: 0;
        }
        .ql-editor > * {
            margin-top: 0;
            margin-bottom: 0.75rem;
        }
        .ql-editor > *:last-child {
            margin-bottom: 0;
        }
        .ql-editor h1,
        .ql-editor h2,
        .ql-editor h3,
        .ql-editor h4,
        .ql-editor h5,
        .ql-editor h6 {
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
        }
        .ql-editor h1:first-child,
        .ql-editor h2:first-child,
        .ql-editor h3:first-child,
        .ql-editor h4:first-child,
        .ql-editor h5:first-child,
        .ql-editor h6:first-child,
        .ql-editor p:first-child,
        .ql-editor ul:first-child,
        .ql-editor ol:first-child,
        .ql-editor blockquote:first-child,
        .ql-editor pre:first-child,
        .ql-editor table:first-child {
            margin-top: 0;
        }
        .ql-editor h1 {
            font-size: 2.25rem;
            font-weight: 700;
            line-height: 1.2;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
        }
        .ql-editor h2 {
            font-size: 1.875rem;
            font-weight: 700;
            line-height: 1.3;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
        }
        .ql-editor h3 {
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.4;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
        }
        .ql-editor h4 {
            font-size: 1.25rem;
            font-weight: 600;
            line-height: 1.5;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
        }
        .ql-editor h5 {
            font-size: 1.125rem;
            font-weight: 600;
            line-height: 1.6;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
        }
        .ql-editor h6 {
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.6;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
        }
        .ql-editor p {
            font-size: 1rem;
            line-height: 1.75 !important;
            margin-bottom: 0.75rem;
            color: #4b5563;
        }
        .ql-editor p[style*="text-align"] {
            text-align: inherit;
        }
        .ql-editor p[style*="text-align: center"] {
            text-align: center !important;
        }
        .ql-editor p[style*="text-align: right"] {
            text-align: right !important;
        }
        .ql-editor p[style*="text-align: justify"] {
            text-align: justify !important;
        }
        .ql-editor a {
            color: {{ $settings['primary_color'] ?? '#0ea5e9' }};
            text-decoration: none;
            font-weight: 500;
        }
        .ql-editor a:hover {
            text-decoration: underline;
            color: {{ $settings['primary_color_hover'] ?? '#0284c7' }};
        }
        .ql-editor ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-bottom: 0.75rem;
        }
        .ql-editor ul[style*="text-align: center"] {
            text-align: center !important;
        }
        .ql-editor ul[style*="text-align: right"] {
            text-align: right !important;
        }
        .ql-editor ol {
            list-style-type: decimal;
            padding-left: 1.5rem;
            margin-bottom: 0.75rem;
        }
        .ql-editor ol[style*="text-align: center"] {
            text-align: center !important;
        }
        .ql-editor ol[style*="text-align: right"] {
            text-align: right !important;
        }
        .ql-editor li {
            margin-bottom: 0.25rem;
            color: #4b5563;
            line-height: 1.75;
        }
        .ql-editor li[style*="text-align: center"] {
            text-align: center !important;
        }
        .ql-editor li[style*="text-align: right"] {
            text-align: right !important;
        }
        .ql-editor li > ul,
        .ql-editor li > ol {
            margin-top: 0.5rem;
            margin-bottom: 0.5rem;
        }
        .ql-editor img {
            border-radius: 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            max-width: 100%;
            height: auto;
            margin: 1rem auto;
            display: block;
        }
        .ql-editor img[style*="text-align: center"],
        .ql-editor .ql-align-center {
            display: block;
            margin-left: auto;
            margin-right: auto;
            text-align: center !important;
        }
        .ql-editor img[style*="text-align: right"],
        .ql-editor .ql-align-right {
            display: block;
            margin-left: auto;
            margin-right: 0;
            text-align: right !important;
        }
        .ql-editor blockquote {
            border-left: 4px solid {{ $settings['primary_color'] ?? '#0ea5e9' }};
            background: {{ $settings['primary_color'] ?? '#0ea5e9' }}0a;
            padding: 1rem 1.5rem;
            margin: 1rem 0;
            font-style: italic;
            color: #374151;
            border-radius: 0 0.5rem 0.5rem 0;
        }
        .ql-editor code {
            background: #f3f4f6;
            padding: 0.125rem 0.375rem;
            border-radius: 0.25rem;
            font-size: 0.875rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            color: #1f2937;
        }
        .ql-editor pre {
            background: #111827;
            color: #f9fafb;
            padding: 1.25rem;
            border-radius: 0.75rem;
            overflow-x: auto;
            margin: 1rem 0;
            font-size: 0.875rem;
            line-height: 1.7;
        }
        .ql-editor pre code {
            background: transparent;
            padding: 0;
            color: inherit;
            font-size: inherit;
        }
        .ql-editor table {
            width: 100%;
            border-collapse: collapse;
            margin: 1rem 0;
            background: white;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
        }
        .ql-editor th {
            background: #f9fafb;
            padding: 0.75rem 1rem;
            text-align: left;
            font-weight: 600;
            color: #111827;
            border-bottom: 2px solid #e5e7eb;
        }
        .ql-editor td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #e5e7eb;
            color: #4b5563;
        }
        .ql-editor tr:last-child td {
            border-bottom: none;
        }
        .ql-editor tr:hover td {
            background: #f9fafb;
        }
        .ql-editor hr {
            border: none;
            border-top: 2px solid #e5e7eb;
            margin: 1.25rem 0;
        }
        .ql-editor strong {
            font-weight: 700;
            color: #111827;
        }
        .ql-editor em {
            font-style: italic;
        }
        .ql-editor .ql-align-center {
            text-align: center !important;
        }
        .ql-editor .ql-align-right {
            text-align: right !important;
        }
        .ql-editor .ql-align-justify {
            text-align: justify !important;
        }
        .ql-editor ul[data-checked=true],
        .ql-editor ul[data-checked=false] {
            pointer-events: none;
        }
        .ql-editor ul[data-checked=true] > li *,
        .ql-editor ul[data-checked=false] > li * {
            pointer-events: all;
        }
        .ql-editor ul[data-checked=true] > li::before,
        .ql-editor ul[data-checked=false] > li::before {
            color: {{ $settings['primary_color'] ?? '#0ea5e9' }};
        }

        /* QuillJS Content Display Styling */
        .quill-content {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            font-size: 1rem;
            line-height: 1.6 !important;
            color: #4b5563;
        }
        .quill-content * {
            margin-top: 0 !important;
            margin-bottom: 0.5rem !important;
        }
        .quill-content > *:last-child,
        .quill-content *:last-child {
            margin-bottom: 0 !important;
        }
        .quill-content h1,
        .quill-content h2,
        .quill-content h3,
        .quill-content h4,
        .quill-content h5,
        .quill-content h6 {
            margin-top: 1.25rem !important;
            margin-bottom: 0.5rem !important;
        }
        .quill-content h1:first-child,
        .quill-content h2:first-child,
        .quill-content h3:first-child,
        .quill-content h4:first-child,
        .quill-content h5:first-child,
        .quill-content h6:first-child,
        .quill-content p:first-child,
        .quill-content ul:first-child,
        .quill-content ol:first-child,
        .quill-content blockquote:first-child,
        .quill-content pre:first-child,
        .quill-content table:first-child,
        .quill-content img:first-child {
            margin-top: 0 !important;
        }
        .quill-content h1 {
            font-size: 2.25rem;
            font-weight: 700;
            line-height: 1.2 !important;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
        }
        .quill-content h2 {
            font-size: 1.875rem;
            font-weight: 700;
            line-height: 1.3 !important;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
        }
        .quill-content h3 {
            font-size: 1.5rem;
            font-weight: 700;
            line-height: 1.4 !important;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
        }
        .quill-content h4 {
            font-size: 1.25rem;
            font-weight: 600;
            line-height: 1.5 !important;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
        }
        .quill-content h5 {
            font-size: 1.125rem;
            font-weight: 600;
            line-height: 1.6 !important;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
        }
        .quill-content h6 {
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.6 !important;
            color: {{ $settings['dark_color'] ?? '#0f172a' }};
        }
        .quill-content p {
            font-size: 1rem;
            line-height: 1.6 !important;
            margin-bottom: 0.5rem !important;
            color: #4b5563;
        }
        .quill-content br {
            line-height: 1.6 !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .quill-content p[style*="text-align"] {
            text-align: inherit;
        }
        .quill-content p[style*="text-align: center"] {
            text-align: center !important;
        }
        .quill-content p[style*="text-align: right"] {
            text-align: right !important;
        }
        .quill-content p[style*="text-align: justify"] {
            text-align: justify !important;
        }
        .quill-content a {
            color: {{ $settings['primary_color'] ?? '#0ea5e9' }};
            text-decoration: none;
            font-weight: 500;
        }
        .quill-content a:hover {
            text-decoration: underline;
            color: {{ $settings['primary_color_hover'] ?? '#0284c7' }};
        }
        .quill-content ul {
            list-style-type: disc;
            padding-left: 1.5rem;
            margin-bottom: 0.5rem !important;
        }
        .quill-content ul[style*="text-align: center"] {
            text-align: center !important;
        }
        .quill-content ul[style*="text-align: right"] {
            text-align: right !important;
        }
        .quill-content ol {
            list-style-type: decimal;
            padding-left: 1.5rem;
            margin-bottom: 0.5rem !important;
        }
        .quill-content ol[style*="text-align: center"] {
            text-align: center !important;
        }
        .quill-content ol[style*="text-align: right"] {
            text-align: right !important;
        }
        .quill-content li {
            margin-bottom: 0.15rem !important;
            color: #4b5563;
            line-height: 1.6 !important;
        }
        .quill-content li[style*="text-align: center"] {
            text-align: center !important;
        }
        .quill-content li[style*="text-align: right"] {
            text-align: right !important;
        }
        .quill-content li > ul,
        .quill-content li > ol {
            margin-top: 0.5rem;
            margin-bottom: 0.5rem;
        }
        .quill-content img {
            border-radius: 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            max-width: 100%;
            height: auto;
            margin: 0.75rem auto !important;
            display: block;
        }
        .quill-content img[style*="text-align: center"],
        .quill-content .ql-align-center {
            display: block;
            margin-left: auto;
            margin-right: auto;
            text-align: center !important;
        }
        .quill-content img[style*="text-align: right"],
        .quill-content .ql-align-right {
            display: block;
            margin-left: auto;
            margin-right: 0;
            text-align: right !important;
        }
        .quill-content blockquote {
            border-left: 4px solid {{ $settings['primary_color'] ?? '#0ea5e9' }};
            background: {{ $settings['primary_color'] ?? '#0ea5e9' }}0a;
            padding: 0.75rem 1.25rem;
            margin: 0.75rem 0 !important;
            font-style: italic;
            color: #374151;
            border-radius: 0 0.5rem 0.5rem 0;
        }
        .quill-content code {
            background: #f3f4f6;
            padding: 0.125rem 0.375rem;
            border-radius: 0.25rem;
            font-size: 0.875rem;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            color: #1f2937;
        }
        .quill-content pre {
            background: #111827;
            color: #f9fafb;
            padding: 1rem;
            border-radius: 0.75rem;
            overflow-x: auto;
            margin: 0.75rem 0 !important;
            font-size: 0.875rem;
            line-height: 1.6 !important;
        }
        .quill-content pre code {
            background: transparent;
            padding: 0;
            color: inherit;
            font-size: inherit;
        }
        .quill-content table {
            width: 100%;
            border-collapse: collapse;
            margin: 0.75rem 0 !important;
            background: white;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px -1px rgba(0, 0, 0, 0.1);
        }
        .quill-content th {
            background: #f9fafb;
            padding: 0.75rem 1rem;
            text-align: left;
            font-weight: 600;
            color: #111827;
            border-bottom: 2px solid #e5e7eb;
        }
        .quill-content td {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #e5e7eb;
            color: #4b5563;
        }
        .quill-content tr:last-child td {
            border-bottom: none;
        }
        .quill-content tr:hover td {
            background: #f9fafb;
        }
        .quill-content hr {
            border: none;
            border-top: 2px solid #e5e7eb;
            margin: 1rem 0 !important;
        }
        .quill-content strong {
            font-weight: 700;
            color: #111827;
        }
        .quill-content em {
            font-style: italic;
        }
        .quill-content .ql-align-center {
            text-align: center !important;
        }
        .quill-content .ql-align-right {
            text-align: right !important;
        }
        .quill-content .ql-align-justify {
            text-align: justify !important;
        }
        .quill-content ul[data-checked=true],
        .quill-content ul[data-checked=false] {
            pointer-events: none;
        }
        .quill-content ul[data-checked=true] > li *,
        .quill-content ul[data-checked=false] > li * {
            pointer-events: all;
        }
        .quill-content ul[data-checked=true] > li::before,
        .quill-content ul[data-checked=false] > li::before {
            color: {{ $settings['primary_color'] ?? '#0ea5e9' }};
        }
        
        /* Force tight spacing for Quill content */
        .quill-content p + p {
            margin-top: 0 !important;
            margin-bottom: 0.5rem !important;
        }
        .quill-content p + br + p {
            margin-bottom: 0.5rem !important;
        }
        .quill-content div > p {
            margin-top: 0 !important;
            margin-bottom: 0.5rem !important;
        }
        .quill-content section > p,
        .quill-content article > p {
            margin-bottom: 0.5rem !important;
        }
        .quill-content [class*="ql-align"] p {
            margin-bottom: 0.5rem !important;
        }
    </style>

    @stack('styles')
</head>
<body class="font-sans antialiased text-dark-700 bg-white overflow-x-hidden">

    @yield('content')

    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-out-cubic',
            once: true,
            offset: 50,
        });
    </script>

    @stack('scripts')
</body>
</html>
