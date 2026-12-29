@props([
    'type' => 'success',
    'message' => session('status'),
])

@if ($message)
    <div {{ $attributes->merge(['class' => 'alert alert-'.$type.' alert-dismissible fade show mb-4']) }} role="alert">
        {{ $message }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif