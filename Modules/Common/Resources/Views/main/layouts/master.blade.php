<!DOCTYPE html>
<html lang="en">

<head>
    @include('common::main.includes.head')

    <title>@yield('title', 'Dashboard')</title>

    @stack('styles')

</head>

<body>

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        @include('common::main.includes.header')

        @include('common::main.includes.sidebar')

        <!-- Page Wrapper -->
        <div class="page-wrapper">
            <div class="content">
                @includeWhen(session()->has('success'), 'common::components.flash-success')
                @includeWhen(session()->has('error'), 'common::components.flash-error')
                
                @yield('content')
            </div>
        </div>
        <!-- /Page Wrapper -->

        @yield('modals')

    </div>
    <!-- /Main Wrapper -->
    
    @include('common::main.includes.scripts')

    @stack('scripts')

</body>

</html>