<div {{ $attributes->merge(['class' => 'overflow-x-auto']) }}>
    <table class="w-full min-w-full divide-y divide-gray-200 text-left text-sm">
        @isset($head)
            <thead class="bg-gray-50">
                {{ $head }}
            </thead>
        @endisset
        <tbody class="divide-y divide-gray-200 bg-white">
            {{ $slot }}
        </tbody>
    </table>
</div>
