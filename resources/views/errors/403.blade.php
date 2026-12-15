{{-- Laravel shows this file automatically for "403 Forbidden" (a policy or the admin middleware said no).
     $exception is the error Laravel caught. Its message is, for example,
     "Only administrators can open this page." (from EnsureUserIsAdmin).
     ?: means "if that's empty, use this text instead". --}}
<x-error-page code="403" title="Access denied">
    {{ $exception->getMessage() ?: "You don't have permission to open this page." }}
</x-error-page>
