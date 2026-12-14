{{-- Round profile picture. Shows the first letter of the name if there is no picture.
     Use it like: <x-avatar :user="$user" :size="40" /> --}}
@props(['user', 'size' => 40])

@if ($user->profile_picture)
    <img src="{{ asset('storage/' . $user->profile_picture) }}"
         alt="{{ $user->name }}"
         class="rounded-circle object-fit-cover flex-shrink-0"
         width="{{ $size }}" height="{{ $size }}">
@else
    <span class="avatar-placeholder flex-shrink-0"
          style="width: {{ $size }}px; height: {{ $size }}px; font-size: {{ $size * 0.4 }}px;">
        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
    </span>
@endif
