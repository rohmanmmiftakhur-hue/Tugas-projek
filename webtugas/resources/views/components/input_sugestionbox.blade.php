@props([
    'id' => null,
    'name' => 'nama',
    'label' => 'Cari ...',
    'hiddenName' => 'id_selected',
    'apiRoute' => '#',
    'errorKey' => null,
    'errorBag' => null,
])

@php
    $uid = $id ?? 'field_' . Str::slug($name, '_');
    $errorKey = $errorKey ?? $hiddenName;
    $bag = $errorBag ? $errors->getBag($errorBag) : $errors;
    $hasError = $errorKey && $bag->has($errorKey);
@endphp

<div class="w-full mb-5" data-search-component data-api="{{ $apiRoute }}" data-input-id="{{ $uid }}_input"
    data-results-id="{{ $uid }}_results" data-hidden-id="{{ $uid }}_hidden">

    <div class="relative group">
        {{-- Icon --}}
        <div
            class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5
            text-gray-400 dark:text-gray-500
            pointer-events-none transition-colors
            group-focus-within:text-blue-600
            dark:group-focus-within:text-blue-400">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <circle cx="11" cy="11" r="8" />
                <line x1="21" y1="21" x2="16.65" y2="16.65" />
            </svg>
        </div>

        {{-- Input --}}
        <input id="{{ $uid }}_input" name="{{ $name }}" type="text" value="{{ old($name) }}"
            placeholder=" " autocomplete="off"
            @if ($hasError) aria-invalid="true"
                aria-describedby="{{ $uid }}_error" @endif
            class="peer w-full rounded-lg border py-2.5 pl-10 pr-3
                bg-white dark:bg-gray-900
                text-gray-900 dark:text-gray-100
                placeholder-transparent
                focus:outline-none transition-all duration-200

                {{ $hasError
                    ? 'border-red-500 dark:border-red-400
                                        focus:border-red-600 dark:focus:border-red-500
                                        focus:ring-2 focus:ring-red-600/20 dark:focus:ring-red-500/30'
                    : 'border-gray-300 dark:border-gray-700
                                        focus:border-blue-600 dark:focus:border-blue-400
                                        focus:ring-2 focus:ring-blue-600/20 dark:focus:ring-blue-400/30' }}" />


        {{-- Floating Label --}}
        <label for="{{ $uid }}_input"
            class="absolute left-10 px-3 rounded-tl-lg rounded-tr-lg
                    bg-white dark:bg-gray-900
                    text-gray-500 dark:text-gray-400
                    duration-200 transform origin-left
                    top-1/2 -translate-y-1/2 scale-100

                    peer-focus:top-0 peer-focus:scale-75
                    peer-not-placeholder-shown:top-0 peer-not-placeholder-shown:scale-75

                    peer-focus:text-blue-600 dark:peer-focus:text-blue-400
                    {{ $hasError ? 'peer-focus:text-red-600 dark:peer-focus:text-red-400' : '' }}">
            {{ $label }}
        </label>

        {{-- Hidden --}}
        <input type="hidden" id="{{ $uid }}_hidden" name="{{ $hiddenName }}"
            value="{{ old($hiddenName) }}">

        {{-- Results --}}
        <div id="{{ $uid }}_results"
            class="absolute z-30 w-full mt-1 hidden max-h-60 overflow-y-auto
                    rounded-md border
                    bg-white dark:bg-gray-900
                    border-gray-200 dark:border-gray-700
                    shadow-lg
                    text-sm text-gray-700 dark:text-gray-200">
        </div>

    </div>

    {{-- Error --}}
    @if ($hasError)
        <p id="{{ $uid }}_error" class="mt-1.5 text-sm text-red-600 dark:text-red-400">
            {{ $bag->first($errorKey) }}
        </p>
    @endif

</div>

@once
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const components = document.querySelectorAll('[data-search-component]');

                components.forEach(component => {
                    const api = component.dataset.api;
                    const input = document.getElementById(component.dataset.inputId);
                    const results = document.getElementById(component.dataset.resultsId);
                    const hidden = document.getElementById(component.dataset.hiddenId);

                    if (!api || !input || !results || !hidden) return;

                    let debounce;

                    input.addEventListener('input', () => {
                        const query = input.value.trim();
                        clearTimeout(debounce);

                        if (query.length < 2) {
                            results.classList.add('hidden');
                            results.innerHTML = '';
                            return;
                        }

                        results.classList.remove('hidden');
                        results.innerHTML = `
                <div class="p-3 text-gray-400 dark:text-gray-500">
                    Loading...
                </div>
            `;


                        debounce = setTimeout(async () => {
                            try {
                                const res = await fetch(
                                    `${api}?q=${encodeURIComponent(query)}`);
                                const data = await res.json();
                                renderResults(data);
                            } catch {
                                results.innerHTML = `
                        <div class="p-3 text-red-500 dark:text-red-400">
                            Gagal memuat data
                        </div>
                    `;

                            }
                        }, 300);
                    });

                    function renderResults(data) {
                        results.innerHTML = '';

                        if (!Array.isArray(data) || data.length === 0) {
                            results.innerHTML = `
                    <div class="p-3 text-gray-500 dark:text-gray-400">
                        Data tidak ditemukan
                    </div>
                `;

                            return;
                        }

                        data.forEach(item => {
                            const row = document.createElement('div');
                            row.className = `
                    p-3 cursor-pointer border-b last:border-b-0
                    border-gray-200 dark:border-gray-700
                    hover:bg-blue-50 dark:hover:bg-gray-800
                    transition-colors
                `;

                            row.textContent = item.nama;
                            row.dataset.id = item.id;
                            row.dataset.nama = item.nama;

                            row.addEventListener('click', () => {
                                input.value = item.nama;
                                hidden.value = item.id;

                                // FIX floating label
                                input.dispatchEvent(new Event('input'));

                                results.classList.add('hidden');
                                results.innerHTML = '';
                            });

                            results.appendChild(row);
                        });
                    }
                });

                // Klik di luar
                document.addEventListener('click', e => {
                    document.querySelectorAll('[data-search-component]').forEach(component => {
                        const input = document.getElementById(component.dataset.inputId);
                        const results = document.getElementById(component.dataset.resultsId);

                        if (!input || !results) return;

                        if (!input.contains(e.target) && !results.contains(e.target)) {
                            results.classList.add('hidden');
                        }
                    });
                });
            });
        </script>
    @endpush
@endonce
