@props(['title' => 'Administration'])

<!doctype html>
<html lang="en" dir="ltr">
<head>
    @include('includes.admin-head', ['title' => $title])
    @stack('styles')
</head>
<body class="app sidebar-mini ltr light-mode">
    @include('includes.loader')
    <div class="page">
        <div class="page-main">
            @include('includes.admin-nav', ['admin_data' => auth()->user()])
            @include('includes.admin-sidebar')
            <div class="main-content app-content mt-0">
                <div class="side-app">
                    <div class="main-container container-fluid">
                        @include('includes.flash-alerts')
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
        @include('includes.admin-footer')
    </div>
    @include('includes.admin-script')
    @stack('scripts')
</body>
</html>
