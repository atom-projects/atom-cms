@php
    $preferred = ['official', 'atom', 'sunrise', 'marine', 'danlie', 'habton', 'habton_capitalized'];
    $found = collect(\Illuminate\Support\Facades\File::directories(public_path('assets/images/logo-generator')))->map(fn (string $path): string => basename($path));
    $fonts = collect($preferred)->intersect($found)->merge($found->diff($preferred)->sort())->values();
    $subheading = 'font-ubuntu-condensed m-0 text-xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]';
    $button = 'inline-flex min-h-0 flex-1 cursor-pointer items-center justify-center gap-2 rounded-[5px] border-2 border-solid px-6 py-3 text-base leading-[1.2] font-normal uppercase shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] active:translate-y-0.5 active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)] disabled:cursor-not-allowed disabled:opacity-40';
@endphp

<x-app-layout>
    @push('title', __('Logo generator'))

    <div class="flex flex-col gap-6 min-[959px]:flex-row min-[959px]:items-start" x-data="logoGenerator()">
        <div class="min-w-0 flex-1">
            <x-official.heading>{{ __('Logo generator') }}</x-official.heading>

            <p class="m-0 mb-6 leading-[1.4]">
                {{ __('Build a hotel logo in a classic pixel font. Pick a font, type your text and see it in the header straight away.') }}
            </p>

            <h2 class="{{ $subheading }} mb-3">{{ __('Pick a font') }}</h2>

            <div class="grid grid-cols-2 gap-3 min-[532px]:grid-cols-3 min-[959px]:grid-cols-4">
                @foreach ($fonts as $font)
                    <button
                        type="button"
                        class="flex h-24 min-h-0 cursor-pointer items-center justify-center gap-0.5 overflow-hidden rounded-[5px] border-[3px] border-solid p-2"
                        x-bind:class="fontType === @js($font) ? 'border-[#ffea00] bg-[#0b6395] shadow-[0_0_0_2px_#ffb900]' : 'border-[#275d8e] bg-[#103960] hover:border-[#2a9cde] hover:bg-[#0b6395]'"
                        x-bind:aria-pressed="fontType === @js($font)"
                        aria-label="{{ str_replace('_', ' ', $font) }}"
                        x-on:click="selectFont(@js($font))"
                    >
                        @foreach (['a', 'b', 'c'] as $letter)
                            <img src="{{ asset('assets/images/logo-generator/' . $font . '/' . $letter . '.png') }}" alt="{{ $letter }}" class="max-h-full object-contain [image-rendering:pixelated]">
                        @endforeach
                    </button>
                @endforeach
            </div>

            <label for="text" class="{{ $subheading }} mt-6 mb-3 block">{{ __('Type your logo text') }}</label>

            <input
                x-model="text"
                id="text"
                type="text"
                name="text"
                maxlength="60"
                placeholder="{{ __('Type here...') }}"
                class="block min-h-0 w-full rounded-[5px] border-[3px] border-solid border-[#275d8e] bg-[#ccd8df] px-3 py-[5px] text-base leading-[1.2] font-normal text-[#444] shadow-[inset_0_2px_0_0_#9ebecc] placeholder:text-[#888] focus:border-[#0074a6] focus:bg-white focus:ring-0 focus:outline-none"
            >

            <p class="m-0 mt-1.5 text-sm leading-[1.4]">
                {{ __('Letters a to z and spaces only. Other characters are skipped.') }}
            </p>

            <h2 class="{{ $subheading }} mt-6 mb-3">{{ __('Preview') }}</h2>

            <div class="overflow-hidden rounded-[3px] shadow-[0_2px_0_rgba(0,0,0,0.3)]">
                <div class="flex min-h-[90px] items-center overflow-x-auto bg-[#069] px-4 py-3" aria-label="{{ __('Logo preview') }}">
                    <div id="logoContainer" class="flex shrink-0 gap-[2px] [&_img]:max-w-none [&_img]:shrink-0 [&_img]:[image-rendering:pixelated]" x-html="generateLogoHtml"></div>

                    <span x-show="!generateLogoHtml" class="text-white/70">{{ __('Your logo appears here.') }}</span>
                </div>

                <div class="h-3 bg-[#e8f0f5]" aria-hidden="true"></div>
            </div>

            <div class="mt-8 flex flex-col gap-3 min-[532px]:flex-row">
                <button type="button" @click="generateCanvas('download')" :disabled="!generateLogoHtml" class="{{ $button }} border-[#ffea00] bg-[#ffb900] text-black hover:border-[#fffd70] hover:bg-[#ffd400] hover:text-black active:border-[#ffce37] active:bg-[#f89400]">
                    {{ __('Download logo') }}
                </button>

                <button type="button" @click="generateCanvas('use')" :disabled="!generateLogoHtml" class="{{ $button }} border-[#8eda55] bg-[#00813e] text-white hover:border-[#b9f373] hover:bg-[#00ab54] active:border-[#5abb37] active:bg-[#006743]">
                    {{ __('Use logo') }}
                </button>
            </div>
        </div>

        <div class="w-full shrink-0 min-[959px]:w-[304px]">
            <x-official.box :title="__('How it works')">
                <ul class="m-0 list-disc pl-[26px] leading-[1.4]">
                    <li>{{ __('Each letter is a small pixel picture, so the logo stays sharp.') }}</li>
                    <li>{{ __('Download saves your logo as a PNG picture.') }}</li>
                    <li>{{ __('Use logo replaces the hotel logo in the header for everyone.') }}</li>
                </ul>
            </x-official.box>
        </div>
    </div>

    <script>
        function logoGenerator() {
            return {
                fontType: 'official',
                text: '',
                get generateLogoHtml() {
                    let sanitizedText = this.text.toLowerCase().replace(/[^a-z ]/g, '');
                    // Letters of the official font overlap, like the font's own renderer draws them.
                    const { gap, space } = this.fontType === 'official' ? { gap: -14, space: 38 } : { gap: 2, space: 15 };
                    let html = '';
                    for (let i = 0; i < sanitizedText.length; i++) {
                        let letter = sanitizedText[i];
                        const margin = i > 0 ? `margin-left: ${gap - 2}px;` : '';
                        html += (letter === ' ') ? `<div style="width: ${space}px; ${margin}"></div>` : `<img src="/assets/images/logo-generator/${this.fontType}/${letter}.png" alt="${letter}" style="${margin}">`;
                    }
                    return html;
                },

                async generateCanvas(action) {
                    const logoContainer = document.querySelector('#logoContainer');
                    const letters = [...logoContainer.children];

                    if (letters.length === 0) {
                        return;
                    }

                    try {
                        await Promise.all(letters.filter(letter => letter.tagName === 'IMG').map(letter => letter.decode()));
                    } catch {
                        window.toast('{{ __('Something went wrong') }}', 'error');

                        return;
                    }

                    const containerRect = logoContainer.getBoundingClientRect();
                    const letterRects = letters.map(letter => letter.getBoundingClientRect());

                    const canvas = document.createElement('canvas');
                    canvas.width = Math.ceil(Math.max(...letterRects.map(rect => rect.right)) - containerRect.left);
                    canvas.height = Math.ceil(Math.max(...letterRects.map(rect => rect.bottom)) - containerRect.top);

                    const context = canvas.getContext('2d');
                    context.imageSmoothingEnabled = false;

                    letters.forEach((letter, index) => {
                        if (letter.tagName !== 'IMG') {
                            return;
                        }

                        const rect = letterRects[index];
                        context.drawImage(letter, Math.round(rect.left - containerRect.left), Math.round(rect.top - containerRect.top), rect.width, rect.height);
                    });

                    if (action === 'use') {
                        this.uploadLogo(canvas);
                    } else {
                        this.downloadCanvasAsImage(canvas);
                    }
                },

                uploadLogo(canvas) {
                    canvas.toBlob(async (blob) => {
                        const formData = new FormData();
                        const sanitizedFileName = `${this.text.replace(/[^a-zA-Z0-9]/g, '_')}_${Date.now()}.png`;
                        formData.append('logo', blob, sanitizedFileName);

                        try {
                            const response = await fetch('{{ route('store.generated-logo') }}', {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                                },
                                body: formData
                            });
                            const data = await response.json();

                            if (! response.ok || ! data.success) {
                                window.toast(data.message ?? '{{ __('Something went wrong') }}', 'error');

                                return;
                            }

                            window.toast(data.message);

                            setTimeout(() => {
                                window.location.href = "{{ url()->current() }}";
                            }, 1000);
                        } catch {
                            window.toast('{{ __('Something went wrong') }}', 'error');
                        }
                    }, 'image/png');
                },

                downloadCanvasAsImage(canvas) {
                    const a = document.createElement('a');
                    const sanitizedFileName = this.text.replace(/[^a-zA-Z0-9]/g, '_');
                    a.href = canvas.toDataURL("image/png", 1.0);
                    a.download = `${sanitizedFileName}.png`;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                },

                selectFont(font) {
                    this.fontType = font;
                }
            }
        }
    </script>
</x-app-layout>
