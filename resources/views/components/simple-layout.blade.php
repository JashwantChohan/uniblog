{{-- A simple page: no navbar and no footer, the content centred on the light grey background.
     Used by Login, Register and the error pages (404, 403, 429).
     Use it like: <x-simple-layout> ... </x-simple-layout> --}}
<!DOCTYPE html>
<html lang="en">
<head>
    {{-- The same CSS, fonts and Bootstrap JS as the other layouts --}}
    @include('partials.head')
</head>
{{-- d-flex + align-items-center + min-vh-100: the page is at least as tall as the screen,
     and the content sits in the middle (top to bottom) --}}
<body class="bg-surface d-flex align-items-center min-vh-100">
    <main class="container py-5">
        @include('partials.flash')

        {{ $slot }}
    </main>
</body>
</html>
