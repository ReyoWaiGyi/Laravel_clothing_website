<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.head') {{-- Includes header.blade.php --}}

    {{-- This is where page-specific CSS will go --}}
    @stack('styles')
</head>

<body>
    @if(isset($withNav) && $withNav)
        @include('layouts.navbar') {{-- Includes navbar.blade.php --}}
    @endif

    @include('Backend.successOrFailedMessage') {{-- For displaying success or error messages --}}

    <div class="container-fluid">
        <div class="row">
            {{-- Optional: Include sidebar --}}
            @if(isset($withSidebar) && $withSidebar)
                <div class="col-md-2">
                    @include('layouts.sidebar') {{-- Includes sidebar.blade.php --}}
                </div>
                <div class="col-md-10 mt-4" style="margin-left: 300px">
                    @yield('content') {{-- Page-specific content goes here --}}
                </div>
            @else
                <div class="col-12 mt-4">
                    @yield('content')
                </div>
            @endif
        </div>
    </div>

    @if(isset($withFooter) && $withFooter)
        @include('layouts.footer') {{-- Includes navbar.blade.php --}}
    @endif
</body>

</html>
