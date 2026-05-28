@props(['message' => 'Tem certeza?', 'method' => 'POST'])

<form
    method="{{ $method }}"
    {{ $attributes->merge(['class' => 'inline']) }}
    @submit.prevent="$dispatch('confirm-request', { message: @js($message), form: $el })"
>
    @if(!in_array(strtoupper($method), ['GET', 'POST']))
        @method($method)
    @endif
    {{ $slot }}
</form>
