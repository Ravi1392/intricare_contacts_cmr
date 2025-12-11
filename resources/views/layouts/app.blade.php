<!DOCTYPE html>
<html lang="en">
    <head>

        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Intricare Task - Contacts CRM</title>

        @include('includes.head_script')
        
    </head>
    <body>
        <div class="container-xl">
            @yield('content')
        </div>

        @include('includes.footer_script')
    </body>
</html>