{{-- Laravel shows this file automatically for "429 Too Many Requests"
     (for example, more than 5 login attempts in one minute: see throttle:5,1 in routes/web.php). --}}
<x-error-page code="429" title="Too many attempts">
    You tried too many times. Please wait a minute, then try again.
</x-error-page>
