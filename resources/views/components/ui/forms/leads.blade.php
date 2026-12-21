@props([
    'idPrefix' => 'lead',
    'title' => 'Заказать ремонт',
    'subtitle' => 'Заполните форму, и мы свяжемся с вами в ближайшее время.',
    'successTitle' => 'Заявка принята!',
    'successMessage' => 'Перезвоним в течение 15 минут, чтобы уточнить детали и договориться о времени визита мастера.',
])
<div x-data='leadForm(@json($payload))' {{ $attributes->merge(['class' => 'w-full']) }}>
    <template x-if="!success">
        <form @submit.prevent="submit">
            <h2 class="text-gray-900 text-lg mb-1 font-medium title-font">{{ $title }}</h2>
            <p class="leading-relaxed mb-5 text-gray-600">{{ $subtitle }}</p>
            <div class="relative mb-4">
                <label for="{{ $idPrefix }}-name" class="leading-7 text-sm text-gray-600">Имя</label>
                <input id="{{ $idPrefix }}-name" type="text" x-model="form.name" name="name" autocomplete="name" @input="start"
                    class="w-full bg-white rounded border border-gray-300 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                <p x-show="errors.name" x-text="errors.name"></p>
            </div>

            <div class="relative mb-4">
                <label for="{{ $idPrefix }}-phone" class="leading-7 text-sm text-gray-600">Телефон</label>
                <input id="{{ $idPrefix }}-phone" type="text" x-model="form.phone" x-phone name="phone"
                    autocomplete="tel" inputmode="tel" @input="start"
                    class="w-full bg-white rounded border border-gray-300 focus:border-yellow-500 focus:ring-2 focus:ring-yellow-200 text-base outline-none text-gray-700 py-1 px-3 leading-8 transition-colors duration-200 ease-in-out">
                <p x-show="errors.phone" x-text="errors.phone"></p>
            </div>

            <div class="relative mb-5">
                <label class="inline-flex items-start gap-2 text-sm text-gray-600 cursor-pointer">
                    <input id="{{ $idPrefix }}-privacy-policy" type="checkbox" required x-model="form.privacy_policy"
                        class="mt-1 h-4 w-4 rounded border-gray-300 text-yellow-500 focus:ring-yellow-400">
                    <span>
                        Я согласен с
                        <a href="{{ route('legal.privacy-policy') }}" target="_blank" rel="noopener noreferrer"
                            class="text-gray-900 underline hover:text-yellow-600">
                            политикой конфиденциальности
                        </a>
                    </span>
                </label>
                <p x-show="errors.privacy_policy" x-text="errors.privacy_policy"></p>
            </div>

            <p x-cloak x-show="submissionError" x-text="submissionError" role="alert"
                class="mb-4 text-sm text-red-600"></p>

            <button type="submit" :disabled="loading"
                class="text-white bg-yellow-500 border-0 py-2 px-5 md:px-6 focus:outline-none hover:bg-yellow-600 rounded text-base md:text-lg cursor-pointer w-full">
                <span x-show="!loading">Отправить</span>
                <span x-show="loading">Отправляем...</span>
            </button>
        </form>
    </template>

    <template x-if="success">
        <div class="py-2 text-center">
            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-yellow-100">
                <x-heroicon-o-check-circle class="h-8 w-8 text-yellow-600" />
            </div>
            <h2 class="text-lg font-semibold text-gray-900 mb-2">{{ $successTitle }}</h2>
            <p class="text-gray-600 leading-relaxed">{{ $successMessage }}</p>
        </div>
    </template>
</div>
