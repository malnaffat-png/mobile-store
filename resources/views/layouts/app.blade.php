<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'متجر الجوالات')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
                   متجر الجوالات
        </a>
        <ul class="navbar-nav flex-row flex-wrap gap-3">
            <li class="nav-item">
                <a @class(['nav-link', 'active' => request()->routeIs('home')])
                       href="{{ route('home') }}">الرئيسية</a>
            </li>
            <li class="nav-item">
                <a @class(['nav-link', 'active' => request()->routeIs('about')])
                       href="{{ route('about') }}">من نحن</a>
            </li>
                <li class="nav-item">
                 <a @class(['nav-link', 'active' => request()->routeIs('contact')])
                       href="{{ route('contact') }}">تواصل معنا</a>
            </li>
            <li class="nav-item">
                <a @class(['nav-link', 'active' => request()->routeIs('services')])
                       href="{{ route('services') }}">خدماتنا<a>
            </li>
            <li class="nav-item">
            <a @class(['nav-link', 'active' => request()->routeIs       
            ('products.*')])
            href="{{ route('products.index') }}">المنتجات</a>
        </li>
        </ul>
    </div>
    </nav>
    <main class="container py-5">
        @yield('content')
    </main>
    <footer class="bg-dark text-white text-center p-3">
        جميع الحقوق محفوظة لمتجر الجوالات &copy; {{ date('Y') }}
    </footer>
</body>
</html>
