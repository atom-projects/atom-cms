<x-app-layout>
    @push('title', __('Badge drawer'))

    <script>
    const translations = {
        buy_confirmation: @json(__('badge_purchase_confirmation', ['cost' => $cost, 'currency' => $currencyType])),
        purchase_success: @json(__('badge_purchase_success', ['currency' => ucfirst($currencyType)])),
        purchase_error_insufficient: @json(__('badge_purchase_error_insufficient', ['currency' => $currencyType])),
        purchase_error_general: @json(__('badge_purchase_error_general')),
        missing_fields: @json(__('Please fill in the badge name, description, and draw something on the canvas.')),
        invalid_content: @json(__('Badge name and description cannot contain URLs.')),
        invalid_file_type: @json(__('Only PNG and GIF files are allowed.'))
    };
    </script>

    @php
        $button = 'inline-flex min-h-0 cursor-pointer items-center justify-center gap-2 rounded-[5px] border-2 border-solid px-6 py-3 text-base leading-[1.2] font-normal uppercase shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] active:translate-y-0.5 active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)] disabled:cursor-not-allowed disabled:opacity-40';
        $tool = 'inline-flex min-h-0 flex-1 cursor-pointer items-center justify-center gap-2 rounded-[5px] border-2 border-solid px-3 py-2 text-sm leading-[1.2] font-normal whitespace-nowrap shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] active:translate-y-0.5 active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)]';
        $toolOn = 'border-[#ffea00] bg-[#ffb900] text-black hover:bg-[#ffd400]';
        $toolOff = 'border-[#2a9cde] bg-[#0f7dbc] text-white hover:border-[#53bdf9] hover:bg-[#2a9cde]';
        $swatch = 'relative block size-8 min-h-0 shrink-0 cursor-pointer rounded-[3px] border-2 border-solid border-[#0e3955] p-0 shadow-[inset_0_0_0_1px_rgba(255,255,255,0.35)] hover:border-white';
        $subheading = 'font-ubuntu-condensed m-0 text-xl leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)]';
        $input = 'mt-1.5 block min-h-0 w-full rounded-[5px] border-[3px] border-solid border-[#275d8e] bg-[#ccd8df] px-3 py-[5px] text-base leading-[1.2] font-normal text-[#444] shadow-[inset_0_2px_0_0_#9ebecc] focus:border-[#0074a6] focus:bg-white focus:ring-0 focus:outline-none';
    @endphp

    <div class="flex flex-col gap-6 min-[959px]:flex-row min-[959px]:items-start" x-data="badgeDrawer({ cost: {{ $cost }}, currencyType: '{{ $currencyType }}' })">
        <div class="min-w-0 flex-1">
            <x-official.heading>{{ __('Badge drawer') }}</x-official.heading>

            <p class="m-0 mb-6 leading-[1.4]">
                {{ __('Draw your own 40 by 40 pixel badge, give it a name and wear it in the hotel. Click or drag on the grid to paint.') }}
            </p>

            @if ($folderError)
                <div class="mb-6 rounded-[3px] border-2 border-l-[6px] border-solid border-[#2685bc] border-l-[#f37387] bg-[#0b6395] px-4 py-3 text-white shadow-[3px_3px_0_rgba(0,0,0,0.3)]" role="alert">
                    <strong>{{ __('Error:') }}</strong>
                    {{ $errorMessage }}
                </div>
            @endif

            <div class="flex flex-wrap gap-3">
                <button type="button" @click="toggleCopyMode" :aria-pressed="copyMode" class="{{ $tool }}" :class="copyMode ? @js($toolOn) : @js($toolOff)">
                    <i class="fa-solid fa-eye-dropper" aria-hidden="true"></i>
                    {{ __('Pick colour') }}
                </button>

                <button type="button" @click="toggleEraseMode" :aria-pressed="eraseMode" class="{{ $tool }}" :class="eraseMode ? @js($toolOn) : @js($toolOff)">
                    <i class="fa-solid fa-eraser" aria-hidden="true"></i>
                    {{ __('Eraser') }}
                </button>

                <button type="button" @click="$refs.fileInput.click()" class="{{ $tool }} {{ $toolOff }}">
                    <i class="fa-solid fa-file-import" aria-hidden="true"></i>
                    {{ __('Import picture') }}
                </button>

                <button type="button" @click="showGrid = !showGrid" :aria-pressed="showGrid" class="{{ $tool }}" :class="showGrid ? @js($toolOn) : @js($toolOff)">
                    <i class="fa-solid fa-table-cells" aria-hidden="true"></i>
                    {{ __('Grid') }}
                </button>
            </div>

            <input type="file" accept="image/png,image/gif" x-ref="fileInput" class="hidden" @change="importImage($event)">

            <div class="mt-6 rounded-[3px] bg-[#103960] p-3">
                <div class="checkerboard relative mx-auto aspect-square w-full max-w-[560px] border-[3px] border-solid border-[#0e3955] bg-white">
                    <div id="guide" x-ref="guide"></div>
                    <canvas width="40" height="40" x-ref="canvas" class="block h-full w-full cursor-crosshair touch-none bg-transparent [image-rendering:pixelated]" role="img" aria-label="{{ __('Badge drawing area') }}"></canvas>
                </div>

                <p class="m-0 mt-2 text-center text-sm leading-[1.4]">
                    {{ __('Tip: hold Ctrl and click to pick a colour from the badge.') }}
                </p>
            </div>

            <div class="mt-6 grid gap-6 min-[767px]:grid-cols-[auto_1fr]">
                <div>
                    <h2 class="{{ $subheading }} mb-3">{{ __('Colour') }}</h2>

                    <div class="flex items-center gap-3">
                        <label class="relative m-0 block size-[52px] shrink-0 cursor-pointer overflow-hidden rounded-[5px] border-[3px] border-solid border-white shadow-[0_3px_0_1px_rgba(0,0,0,0.3)]" :style="'background-color: ' + color">
                            <span class="sr-only">{{ __('Choose colour') }}</span>
                            <input type="color" id="colorInput" x-ref="colorInput" x-model="color" class="absolute inset-0 size-full cursor-pointer opacity-0" @input="color = $event.target.value; eraseMode = false">
                        </label>

                        <div class="text-sm leading-[1.4]">
                            <span class="block text-white uppercase" x-text="color"></span>
                            {{ __('Click the square to mix any colour.') }}
                        </div>
                    </div>

                    <h3 class="m-0 mt-4 mb-2 text-sm leading-[1.4] font-normal text-white">{{ __('Recent colours') }}</h3>

                    <div class="grid w-max grid-cols-6 gap-1.5">
                        <template x-for="col in recentColors" :key="col">
                            <button type="button" class="{{ $swatch }}" :style="'background-color: ' + col" :aria-label="@js(__('Use colour :colour')).replace(':colour', col)" @click="color = col; eraseMode = false"></button>
                        </template>
                        <template x-for="i in (12 - recentColors.length)" :key="'empty-' + i">
                            <span class="block size-8 rounded-[3px] border-2 border-dashed border-[#406180]"></span>
                        </template>
                    </div>
                </div>

                <div>
                    <h2 class="{{ $subheading }} mb-3">{{ __('Palette') }}</h2>

                    <div class="flex flex-wrap gap-1.5">
                        <template x-for="col in colors" :key="col">
                            <button type="button" class="{{ $swatch }}" :class="{ 'border-white!': color === col }" :style="'background-color: ' + col" :aria-label="@js(__('Use colour :colour')).replace(':colour', col)" @click="color = col; eraseMode = false"></button>
                        </template>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex flex-col gap-3 min-[532px]:flex-row">
                <button type="button" @click="clearBoard" class="{{ $button }} flex-1 border-[#e2407e] bg-[#b00049] text-white hover:border-[#f56b9f] hover:bg-[#cc0b58] active:border-[#a8325e] active:bg-[#82003a]">{{ __('Clear all') }}</button>
                <button type="button" @click="generateCanvas('download')" class="{{ $button }} flex-1 border-[#ffea00] bg-[#ffb900] text-black hover:border-[#fffd70] hover:bg-[#ffd400] hover:text-black active:border-[#ffce37] active:bg-[#f89400]">{{ __('Download badge') }}</button>
            </div>
        </div>

        <div class="w-full shrink-0 min-[959px]:w-[304px]">
            <x-official.box :title="__('Your badge')">
                <div class="rounded-[6px] border border-solid border-[#5c5c5c] bg-[#2d2d2d] p-2 text-white shadow-[0_2px_0_rgba(0,0,0,0.4)]" aria-label="{{ __('Badge preview') }}">
                    <p class="m-0 border-b border-solid border-[#4a4a4a] pb-1.5 text-sm leading-[1.4] font-bold">{{ auth()->user()->username }}</p>

                    <div class="mt-2 flex gap-2">
                        <div class="flex h-[120px] w-[72px] shrink-0 items-end justify-center rounded-[4px] bg-[#1f1f1f]">
                            <img src="{{ setting('avatar_imager') }}{{ auth()->user()->look }}&direction=4&head_direction=4" alt="" class="h-[110px] w-16 object-none [image-rendering:pixelated]">
                        </div>

                        <div class="grid h-max grid-cols-2 gap-1">
                            <div class="flex size-11 items-center justify-center rounded-[4px] bg-[#1f1f1f]">
                                <canvas width="40" height="40" x-ref="previewCanvas" class="block bg-transparent [image-rendering:pixelated]" role="img" aria-label="{{ __('Badge preview') }}"></canvas>
                            </div>

                            @for ($i = 0; $i < 3; $i++)
                                <span class="block size-11 rounded-[4px] bg-[#1f1f1f]"></span>
                            @endfor
                        </div>
                    </div>

                    <div x-show="badgeName || badgeDescription" x-cloak class="mt-2 border-t border-solid border-[#4a4a4a] pt-1.5 text-xs leading-[1.4]">
                        <span class="block font-bold break-words" x-text="badgeName"></span>
                        <span class="block break-words text-[#c8c8c8]" x-text="badgeDescription"></span>
                    </div>
                </div>

                <div class="grid gap-3">
                    <label for="badgeName" class="m-0 block text-base leading-[1.4] font-normal text-white">
                        {{ __('Badge name') }}
                        <input type="text" id="badgeName" x-model="badgeName" maxlength="24" class="{{ $input }}">
                    </label>

                    <label for="badgeDescription" class="m-0 block text-base leading-[1.4] font-normal text-white">
                        {{ __('Badge description') }}
                        <input type="text" id="badgeDescription" x-model="badgeDescription" maxlength="255" class="{{ $input }}">
                    </label>

                    <button
                        type="button"
                        x-text="buttonText"
                        @click="buyBadge"
                        class="{{ $button }} w-full border-[#8eda55] bg-[#00813e] text-white hover:border-[#b9f373] hover:bg-[#00ab54] active:border-[#5abb37] active:bg-[#006743]"
                        :disabled="!isValid || {{ $folderError ? 'true' : 'false' }}"
                    ></button>
                </div>
            </x-official.box>

            <x-official.box :title="__('Good to know')">
                <ul class="m-0 list-disc pl-[26px] leading-[1.4]">
                    <li>{{ __('Draw something before you buy. Empty badges cannot be bought.') }}</li>
                    <li>{{ __('Links and web addresses are not allowed in the name or description.') }}</li>
                    <li>{{ __('You can import a PNG or GIF picture as a starting point.') }}</li>
                    <li>{{ __('Keep it friendly. Badges must follow the hotel rules.') }}</li>
                </ul>
            </x-official.box>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <script src="{{ asset('js/gif/gif.js') }}"></script>

    <script>
        function badgeDrawer({ cost, currencyType }) {
            return {
                cost: cost,
                currencyType: currencyType,
                color: '#000000',
                recentColors: [],
                eraseMode: false,
                copyMode: false,
                showGrid: true,
                isDrawing: false,
                cellSideCount: 40,
                colorHistory: {},
                badgeName: '',
                badgeDescription: '',
                lastBuyTime: null,
                canBuy: true,
                buttonText: `{{ __('Buy Badge') }} (${cost} ${currencyType.charAt(0).toUpperCase() + currencyType.slice(1)})`,
                drawingContext: null,
                previewContext: null,
                guide: null,
                canvas: null,
                previewCanvas: null,
                colors: [
                    '#000000', '#FFFFFF', '#808080', '#C0C0C0', '#FF0000', '#800000',
                    '#FFFF00', '#808000', '#00FF00', '#008000', '#00FFFF', '#008080',
                    '#0000FF', '#000080', '#FF00FF', '#800080', '#FF4500', '#FFA500',
                    '#FFD700', '#F0E68C', '#90EE90', '#98FB98', '#AFEEEE', '#ADD8E6',
                    '#87CEFA', '#6495ED', '#DDA0DD', '#EE82EE', '#A52A2A', '#D2691E',
                    '#CD853F', '#F4A460', '#FFC0CB', '#9370DB', '#228B22', '#20B2AA'
                ],

                get isValid() {
                    return this.badgeName.trim().length > 0 && this.badgeName.trim().length <= 24 && this.badgeDescription.trim().length > 0 && this.badgeDescription.trim().length <= 255 && Object.keys(this.colorHistory).length > 0 && !this.badgeName.match(/https?:\/\/|www\./i) && !this.badgeDescription.match(/https?:\/\/|www\./i) && this.canBuy;
                },

                init() {
                    this.canvas = this.$refs.canvas;
                    this.previewCanvas = this.$refs.previewCanvas;
                    this.guide = this.$refs.guide;
                    this.drawingContext = this.canvas.getContext('2d');
                    this.previewContext = this.previewCanvas.getContext('2d');

                    // Get actual rendered size of the canvas
                    const canvasWidth = this.canvas.clientWidth;
                    const cellSize = canvasWidth / this.cellSideCount;

                    // Setup the guide with dynamic grid lines using gradients (no borders, no child divs)
                    this.guide.style.width = `${canvasWidth}px`;
                    this.guide.style.height = `${canvasWidth}px`;

                    // Clear any existing children (no longer needed)
                    this.guide.innerHTML = '';

                    // Determine border color based on dark mode
                    const isDark = document.documentElement.classList.contains('dark');
                    const borderColor = isDark ? '#fff' : 'rgba(12, 58, 101, 0.25)'; // gray-700

                    // Set grid lines as background gradients
                    this.guide.style.backgroundImage = `
                        repeating-linear-gradient(to bottom, ${borderColor} 0px 1px, transparent 1px ${cellSize}px),
                        repeating-linear-gradient(to right, ${borderColor} 0px 1px, transparent 1px ${cellSize}px)
                    `;

                    // Watch for grid toggle (use block instead of grid)
                    this.$watch('showGrid', (value) => {
                        this.guide.style.display = value ? 'block' : 'none';
                    });

                    // Make checkerboard dynamic and aligned to cellSize
                    const checkerboardEl = this.$el.querySelector('.checkerboard');
                    let bgColor, checkColor;
                    if (isDark) {
                        bgColor = '#1a1a1a';
                        checkColor = '#2a2a2a';
                    } else {
                        bgColor = '#fff';
                        checkColor = '#dde6ec';
                    }
                    const checkUnit = cellSize;
                    checkerboardEl.style.backgroundColor = bgColor;
                    checkerboardEl.style.backgroundImage = `
                        linear-gradient(45deg, ${checkColor} 25%, transparent 25%),
                        linear-gradient(-45deg, ${checkColor} 25%, transparent 25%),
                        linear-gradient(45deg, transparent 75%, ${checkColor} 75%),
                        linear-gradient(-45deg, transparent 75%, ${checkColor} 75%)
                    `;
                    checkerboardEl.style.backgroundSize = `${checkUnit * 2}px ${checkUnit * 2}px`;
                    checkerboardEl.style.backgroundPosition = `0 0, 0 ${checkUnit}px, ${checkUnit}px -${checkUnit}px, -${checkUnit}px 0px`;

                    // Watch for erase/copy toggle
                    this.$watch('eraseMode', (value) => {
                        if (value) this.copyMode = false;
                    });
                    this.$watch('copyMode', (value) => {
                        if (value) this.eraseMode = false;
                    });

                    // Mouse events
                    this.canvas.addEventListener('mousedown', this.handleMousedown.bind(this));
                    this.canvas.addEventListener('mousemove', this.handleMousemove.bind(this));
                    this.canvas.addEventListener('mouseup', () => { this.isDrawing = false; });
                    this.canvas.addEventListener('mouseleave', () => { this.isDrawing = false; });

                    // Touch events
                    this.canvas.addEventListener('touchstart', this.handleTouchstart.bind(this));
                    this.canvas.addEventListener('touchmove', this.handleTouchmove.bind(this));
                    this.canvas.addEventListener('touchend', () => { this.isDrawing = false; });
                    this.canvas.addEventListener('touchcancel', () => { this.isDrawing = false; });

                    // Initial preview
                    this.updatePreview();
                },

                toggleCopyMode() {
                    this.copyMode = !this.copyMode;
                    if (this.copyMode) {
                        this.eraseMode = false;
                    }
                },

                toggleEraseMode() {
                    this.eraseMode = !this.eraseMode;
                    if (this.eraseMode) {
                        this.copyMode = false;
                    }
                },

                handleMousedown(e) {
                    if (e.button !== 0) return;

                    const canvasBoundingRect = this.canvas.getBoundingClientRect();
                    const scaleX = this.canvas.width / canvasBoundingRect.width;
                    const scaleY = this.canvas.height / canvasBoundingRect.height;
                    const x = (e.clientX - canvasBoundingRect.left) * scaleX;
                    const y = (e.clientY - canvasBoundingRect.top) * scaleY;
                    const cellX = Math.floor(x);
                    const cellY = Math.floor(y);
                    const currentColor = this.colorHistory[`${cellX}_${cellY}`];

                    if (this.copyMode) {
                        if (currentColor) {
                            this.color = currentColor;
                            this.copyMode = false;
                        }
                    } else if (e.ctrlKey) {
                        if (currentColor) {
                            this.color = currentColor;
                        }
                    } else {
                        this.paintCell(cellX, cellY);
                        this.isDrawing = true;
                    }
                },

                handleMousemove(e) {
                    if (!this.isDrawing) return;

                    const canvasBoundingRect = this.canvas.getBoundingClientRect();
                    const scaleX = this.canvas.width / canvasBoundingRect.width;
                    const scaleY = this.canvas.height / canvasBoundingRect.height;
                    const x = (e.clientX - canvasBoundingRect.left) * scaleX;
                    const y = (e.clientY - canvasBoundingRect.top) * scaleY;
                    const cellX = Math.floor(x);
                    const cellY = Math.floor(y);

                    this.paintCell(cellX, cellY);
                },

                handleTouchstart(e) {
                    e.preventDefault();
                    const touch = e.touches[0];
                    const canvasBoundingRect = this.canvas.getBoundingClientRect();
                    const scaleX = this.canvas.width / canvasBoundingRect.width;
                    const scaleY = this.canvas.height / canvasBoundingRect.height;
                    const x = (touch.clientX - canvasBoundingRect.left) * scaleX;
                    const y = (touch.clientY - canvasBoundingRect.top) * scaleY;
                    const cellX = Math.floor(x);
                    const cellY = Math.floor(y);
                    const currentColor = this.colorHistory[`${cellX}_${cellY}`];

                    if (this.copyMode) {
                        if (currentColor) {
                            this.color = currentColor;
                            this.copyMode = false;
                        }
                    } else {
                        this.paintCell(cellX, cellY);
                        this.isDrawing = true;
                    }
                },

                handleTouchmove(e) {
                    e.preventDefault();
                    if (!this.isDrawing) return;
                    const touch = e.touches[0];
                    const canvasBoundingRect = this.canvas.getBoundingClientRect();
                    const scaleX = this.canvas.width / canvasBoundingRect.width;
                    const scaleY = this.canvas.height / canvasBoundingRect.height;
                    const x = (touch.clientX - canvasBoundingRect.left) * scaleX;
                    const y = (touch.clientY - canvasBoundingRect.top) * scaleY;
                    const cellX = Math.floor(x);
                    const cellY = Math.floor(y);

                    this.paintCell(cellX, cellY);
                },

                importImage(e) {
                    const file = e.target.files[0];
                    if (!file) return;

                    if (!['image/png', 'image/gif'].includes(file.type)) {
                        alert(translations.invalid_file_type);
                        return;
                    }

                    if (!confirm(@js(__('Import image and overwrite the canvas?')))) {
                        e.target.value = '';
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = (event) => {
                        const img = new Image();
                        img.onerror = () => {
                            alert(@js(__('Invalid image format. Please upload a valid PNG or GIF file.')));
                            e.target.value = '';
                        };
                        img.onload = () => {
                            const tempCanvas = document.createElement('canvas');
                            tempCanvas.width = this.cellSideCount;
                            tempCanvas.height = this.cellSideCount;
                            const tempContext = tempCanvas.getContext('2d');
                            tempContext.drawImage(img, 0, 0, this.cellSideCount, this.cellSideCount);

                            // Binarize alpha to avoid semi-transparent pixels
                            const imageData = tempContext.getImageData(0, 0, this.cellSideCount, this.cellSideCount);
                            for (let i = 0; i < imageData.data.length; i += 4) {
                                const a = imageData.data[i + 3];
                                if (a < 128) {
                                    imageData.data[i + 3] = 0;
                                } else {
                                    imageData.data[i + 3] = 255;
                                }
                            }
                            tempContext.putImageData(imageData, 0, 0);

                            // Clear the board
                            this.drawingContext.clearRect(0, 0, this.canvas.width, this.canvas.height);
                            this.colorHistory = {};

                            // Draw the resized image
                            this.drawingContext.drawImage(tempCanvas, 0, 0);

                            // Update colorHistory
                            const importedImageData = this.drawingContext.getImageData(0, 0, this.cellSideCount, this.cellSideCount);
                            for (let y = 0; y < this.cellSideCount; y++) {
                                for (let x = 0; x < this.cellSideCount; x++) {
                                    const index = (y * this.cellSideCount + x) * 4;
                                    const r = importedImageData.data[index];
                                    const g = importedImageData.data[index + 1];
                                    const b = importedImageData.data[index + 2];
                                    const a = importedImageData.data[index + 3];
                                    if (a > 0) {
                                        const hexColor = this.rgbToHex(r, g, b);
                                        this.colorHistory[`${x}_${y}`] = hexColor;
                                        // Add to recentColors
                                        if (!this.recentColors.includes(hexColor)) {
                                            this.recentColors.unshift(hexColor);
                                            if (this.recentColors.length > 12) {
                                                this.recentColors = this.recentColors.slice(0, 12);
                                            }
                                        }
                                    }
                                }
                            }

                            this.updatePreview();
                        };
                        img.src = event.target.result;
                    };
                    reader.readAsDataURL(file);
                },

                rgbToHex(r, g, b) {
                    r = Math.round(r);
                    g = Math.round(g);
                    b = Math.round(b);
                    return '#' + ((1 << 24) | (r << 16) | (g << 8) | b).toString(16).slice(1).toUpperCase();
                },

                paintCell(cellX, cellY) {
                    if (this.eraseMode) {
                        this.drawingContext.clearRect(cellX, cellY, 1, 1);
                        delete this.colorHistory[`${cellX}_${cellY}`];
                    } else {
                        this.drawingContext.fillStyle = this.color;
                        this.drawingContext.fillRect(cellX, cellY, 1, 1);
                        this.colorHistory[`${cellX}_${cellY}`] = this.color;
                        // Add to recentColors only when painting
                        if (!this.recentColors.includes(this.color)) {
                            this.recentColors.unshift(this.color);
                            if (this.recentColors.length > 12) {
                                this.recentColors = this.recentColors.slice(0, 12);
                            }
                        }
                    }
                    this.updatePreview();
                },

                clearBoard() {
                    if (!confirm(@js(__('Clear the entire board?')))) return;
                    this.drawingContext.clearRect(0, 0, this.canvas.width, this.canvas.height);
                    this.colorHistory = {};
                    this.recentColors = []; // Clear recent colors as well
                    this.updatePreview();
                },

                updatePreview() {
                    this.previewContext.clearRect(0, 0, this.previewCanvas.width, this.previewCanvas.height);
                    this.previewContext.drawImage(this.canvas, 0, 0);
                },

                generateGifBlob() {
                    return new Promise((resolve) => {
                        // Get image data to find used colors
                        const imageData = this.drawingContext.getImageData(0, 0, this.canvas.width, this.canvas.height);
                        let usedColors = new Set();
                        for (let y = 0; y < this.canvas.height; y++) {
                            for (let x = 0; x < this.canvas.width; x++) {
                                const idx = (y * this.canvas.width + x) * 4;
                                if (imageData.data[idx + 3] > 0) { // Only consider opaque pixels
                                    const r = imageData.data[idx];
                                    const g = imageData.data[idx + 1];
                                    const b = imageData.data[idx + 2];
                                    usedColors.add((r << 16) | (g << 8) | b); // Store as integer for efficiency
                                }
                            }
                        }

                        // Find an unused color for transparency placeholder, starting from 0xFF00FF
                        let transColor = 0xFF00FF;
                        while (usedColors.has(transColor)) {
                            transColor = (transColor + 1) % 0x1000000; // Increment and wrap around (unlikely to loop much)
                        }
                        const transHex = '#' + transColor.toString(16).padStart(6, '0').toUpperCase();

                        const tempCanvas = document.createElement('canvas');
                        tempCanvas.width = this.canvas.width;
                        tempCanvas.height = this.canvas.height;
                        const tempContext = tempCanvas.getContext('2d');
                        tempContext.fillStyle = transHex; // Use the dynamic placeholder
                        tempContext.fillRect(0, 0, tempCanvas.width, tempCanvas.height);
                        tempContext.drawImage(this.canvas, 0, 0);

                        const gif = new GIF({
                            workers: 2,
                            quality: 10,
                            workerScript: '{{ asset('js/gif/gif.worker.js') }}', // Local worker script
                            width: this.canvas.width,
                            height: this.canvas.height,
                            transparent: transColor // Use the dynamic integer value
                        });

                        gif.addFrame(tempCanvas);

                        gif.on('finished', (blob) => {
                            resolve(blob);
                        });

                        gif.render();
                    });
                },

                async generateCanvas(action) {
                    const blob = await this.generateGifBlob();

                    if (action === 'download') {
                        const url = URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.href = url;
                        a.download = 'badge.gif';
                        document.body.appendChild(a);
                        a.click();
                        document.body.removeChild(a);
                        URL.revokeObjectURL(url);
                    }
                },

                async buyBadge() {
                    if (Object.keys(this.colorHistory).length === 0 || !this.badgeName.trim() || !this.badgeDescription.trim()) {
                        alert(translations.missing_fields);
                        return;
                    }

                    if (this.badgeName.match(/https?:\/\/|www\./i) || this.badgeDescription.match(/https?:\/\/|www\./i)) {
                        alert(translations.invalid_content);
                        return;
                    }

                    if (!this.canBuy || !confirm(translations.buy_confirmation)) return;

                    this.lastBuyTime = Date.now();
                    this.canBuy = false;
                    this.buttonText = `Cooldown (${Math.ceil((30000 - (Date.now() - this.lastBuyTime)) / 1000)} sec)`;

                    const interval = setInterval(() => {
                        const remainingTime = Math.ceil((30000 - (Date.now() - this.lastBuyTime)) / 1000);
                        if (remainingTime <= 0) {
                            clearInterval(interval);
                            this.canBuy = true;
                            this.buttonText = `{{ __('Buy Badge') }} (${this.cost} ${this.currencyType.charAt(0).toUpperCase() + this.currencyType.slice(1)})`;
                        } else {
                            this.buttonText = `Cooldown (${remainingTime} sec)`;
                        }
                    }, 1000);

                    const blob = await this.generateGifBlob();
                    const reader = new FileReader();
                    reader.onloadend = () => {
                        const base64data = reader.result;

                        fetch('{{ route('badge.buy') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ badge_data: base64data, badge_name: this.badgeName, badge_description: this.badgeDescription })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert(translations.purchase_success);
                            } else {
                                alert(data.message || translations.purchase_error_insufficient);
                                clearInterval(interval); // Clear interval if buy fails
                                this.canBuy = true;
                                this.buttonText = `{{ __('Buy Badge') }} (${this.cost} ${this.currencyType.charAt(0).toUpperCase() + this.currencyType.slice(1)})`;
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert(translations.purchase_error_general);
                            clearInterval(interval); // Clear interval if buy fails
                            this.canBuy = true;
                            this.buttonText = `{{ __('Buy Badge') }} (${this.cost} ${this.currencyType.charAt(0).toUpperCase() + this.currencyType.slice(1)})`;
                        });
                    };
                    reader.readAsDataURL(blob);

                    // Ensure cooldown ends even if fetch fails or takes long
                    setTimeout(() => {
                        if (!this.canBuy) {
                            clearInterval(interval);
                            this.canBuy = true;
                            this.buttonText = `{{ __('Buy Badge') }} (${this.cost} ${this.currencyType.charAt(0).toUpperCase() + this.currencyType.slice(1)})`;
                        }
                    }, 30000);
                }
            }
        }
    </script>

    <style>
        #guide {
            display: block;
            pointer-events: none;
            position: absolute;
            top: 0;
            left: 0;
            background-repeat: repeat;
        }
    </style>
</x-app-layout>
