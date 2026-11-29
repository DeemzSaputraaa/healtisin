<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    @include('partials.meta-tags', ['customMeta' => [
        'title' => 'Layanan Terjemahan - ' . App\Helpers\InformationHelper::getProductName(),
        'description' => 'Layanan terjemahan Indonesia ke Inggris dan sebaliknya.'
    ]])
    @include('partials.dark-mode-init')
    @vite('resources/css/app.css')
    @vite('resources/js/translate.js')
    @include('lang.language-modal')
</head>

<body class="bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 transition-colors duration-200">
    @include('partials.header')

    <main class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold mb-6 text-center">Layanan Terjemahan</h1>

            <div class="flex flex-col lg:flex-row gap-6">
                <!-- Indonesia ke Inggris -->
                <div class="flex-1 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                    <h2 class="text-xl font-semibold mb-4">Indonesia ke Inggris</h2>
                    <div class="mb-4">
                        <label for="id-text" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Teks Indonesia:
                        </label>
                        <textarea id="id-text" rows="6"
                            class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700"></textarea>
                    </div>
                    <button id="translate-to-en"
                        class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 w-full mb-4">
                        Terjemahkan
                    </button>
                    <div>
                        <label for="en-result" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Hasil Terjemahan:
                        </label>
                        <textarea id="en-result" rows="6" readonly
                            class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-md bg-gray-50 dark:bg-gray-700"></textarea>
                    </div>
                </div>

                <!-- Inggris ke Indonesia -->
                <div class="flex-1 border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                    <h2 class="text-xl font-semibold mb-4">Inggris ke Indonesia</h2>
                    <div class="mb-4">
                        <label for="en-text" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Teks Inggris:
                        </label>
                        <textarea id="en-text" rows="6"
                            class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700"></textarea>
                    </div>
                    <button id="translate-to-id"
                        class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600 w-full mb-4">
                        Terjemahkan
                    </button>
                    <div>
                        <label for="id-result" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                            Hasil Terjemahan:
                        </label>
                        <textarea id="id-result" rows="6" readonly
                            class="w-full p-2 border border-gray-300 dark:border-gray-600 rounded-md bg-gray-50 dark:bg-gray-700"></textarea>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('partials.footer')

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            /**
             * Kirim teks ke endpoint terjemahan dan tampilkan hasilnya.
             *
             * @param {string} endpoint  URL endpoint terjemahan
             * @param {string} sourceId  id textarea sumber
             * @param {string} targetId  id textarea hasil
             */
            function translate(endpoint, sourceId, targetId) {
                const text = document.getElementById(sourceId).value;

                if (!text.trim()) {
                    alert('Silakan masukkan teks untuk diterjemahkan');
                    return;
                }

                fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ text: text })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.error) {
                            alert('Terjadi kesalahan: ' + data.message);
                            return;
                        }

                        document.getElementById(targetId).value =
                            data.translatedText || data.targetText || 'Tidak ada hasil terjemahan';
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat menerjemahkan teks');
                    });
            }

            document.getElementById('translate-to-en').addEventListener('click', function () {
                translate('{{ route("translate.id-to-en") }}', 'id-text', 'en-result');
            });

            document.getElementById('translate-to-id').addEventListener('click', function () {
                translate('{{ route("translate.en-to-id") }}', 'en-text', 'id-result');
            });
        });
    </script>
</body>

</html>
