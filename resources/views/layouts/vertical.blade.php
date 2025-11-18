<!DOCTYPE html>
<html lang="en" data-startbar="dark" data-bs-theme="light">

<head>
    @include('layouts.partials/title-meta', ['title' => $title])
    @include('layouts.partials/head-css')
</head>

<body>

    <style>
        body {
            background: url('/images/bg-light.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }

        .page-wrapper {
            background: rgba(255, 255, 255, 0.537);
            /* white overlay for readability */
            min-height: 100vh;
        }

        @media (max-width: 991.98px) {
            body {
                background-attachment: scroll;
                background-position: center top;
            }

            .page-wrapper {
                background: rgba(255, 255, 255, 0.537);
            }
        }

        @media (max-width: 575.98px) {
            body {
                background-size: auto 100vh;
            }

            .page-wrapper {
                background: rgba(255, 255, 255, 0.537);
            }
        }
    </style>

    @include('layouts.partials/topbar')
    @include('layouts.partials/startbar')

    <div class="page-wrapper">
        <div class="page-content">
            <div class="container-fluid">
                @yield('content')
            </div>

            @include('layouts.partials/endbar')
            @include('layouts.partials/footer')
        </div>
    </div>

    @include('layouts.partials/footer-scripts')

</body>

</html>