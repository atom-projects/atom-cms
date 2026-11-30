{{-- The large guest header of the front page, with the login form beside the hotel picture. --}}
<header class="flex flex-col bg-[#069] min-[767px]:block" x-data="{ loginOpen: false }">
    <div class="relative z-[500] order-2 w-full bg-[#25b8ee] min-[767px]:absolute min-[767px]:order-1 min-[767px]:bg-black/50">
        <div class="mx-auto max-w-[1200px] px-3">
            <div class="min-h-[41px] py-12 text-center min-[767px]:flex min-[767px]:max-h-[122px] min-[767px]:justify-end min-[767px]:py-1.5">
                <a href="{{ route('welcome') }}" class="mx-auto flex h-[73px] w-[197px] min-w-[203px] items-center justify-center">
                    <img src="{{ config('atom.official_logo') ?: setting('cms_logo') }}" alt="{{ setting('hotel_name') }}" class="max-h-[74px] [image-rendering:pixelated]">
                </a>

                <h2 class="font-ubuntu-condensed mx-auto my-6 max-w-[400px] text-center text-[32px] leading-[1.2] font-normal text-white uppercase [text-shadow:0_1px_rgba(0,0,0,0.3)] min-[767px]:m-auto">
                    {{ __('Make friends & chat with millions in a virtual world') }}
                </h2>

                <a href="{{ route('register') }}" class="inline-block max-h-[100px] w-fit max-w-[250px] rounded-[5px] border-2 border-solid border-[#8eda55] bg-[#00813e] px-6 py-3 text-center text-xl leading-[1.2] text-white uppercase shadow-[0_3px_0_1px_rgba(0,0,0,0.3)] hover:border-[#b9f373] hover:bg-[#00ab54] active:translate-y-0.5 active:border-[#5abb37] active:bg-[#006743] active:shadow-[0_1px_0_1px_rgba(0,0,0,0.3)] min-[767px]:flex min-[767px]:items-center min-[767px]:justify-center">
                    {{ __('Join for free!') }}
                </a>
            </div>
        </div>
    </div>

    <div class="w-full">
        <div class="mx-auto flex max-w-[1200px] justify-end min-[767px]:h-[412px]">
            <div class="min-h-0 min-[767px]:relative min-[767px]:ml-[calc(100vw/2.17-553px)] min-[767px]:min-h-[513px] min-[767px]:max-w-[1200px] min-[1199px]:mx-auto" aria-hidden="true">
                <div class="absolute top-[-100px] left-[-100px] hidden h-full w-[849px] bg-[url(/assets/official/art/hotel.png)] bg-[position:0_50%] bg-no-repeat [image-rendering:pixelated] min-[767px]:block"></div>
            </div>

            <div class="flex w-full items-center justify-end bg-[#00334c] p-2.5 min-[767px]:min-h-[412px] min-[767px]:bg-transparent min-[1199px]:pl-[620px]">
                <div class="relative m-auto max-w-[360px] text-center min-[767px]:mx-0 min-[767px]:mt-[110px] min-[767px]:mb-5 min-[767px]:max-w-none min-[767px]:rounded-[3px] min-[767px]:bg-black/25 min-[767px]:px-[15px] min-[767px]:pb-[15px]">
                    <button
                        type="button"
                        class="font-ubuntu-condensed ml-[57vw] inline-block w-[120px] cursor-pointer border-0 bg-transparent p-0 text-right text-base leading-[17px] text-white uppercase min-[767px]:hidden"
                        :aria-expanded="loginOpen"
                        x-on:click="loginOpen = !loginOpen"
                    >
                        <x-official.sprite class="mr-1.5 inline-block size-[17px] align-middle" at="-451px -612px" retina="-362px -508px" />
                        {{ __('Login') }}
                    </button>

                    <div class="mx-auto w-full max-w-[280px] pb-1.5 text-center max-[766px]:hidden min-[767px]:flex min-[767px]:max-w-full min-[767px]:items-baseline min-[767px]:justify-center min-[767px]:pb-0 min-[767px]:text-left" :class="{ 'max-[766px]:block!': loginOpen }">
                        <div class="min-[767px]:w-[256px]">
                            <div class="mx-auto mt-2.5 mb-[5px] block text-center text-white">
                                {{ __('Use your username & password:') }}
                            </div>

                            <div class="min-[767px]:pr-3">
                                <x-official.login-fields />
                            </div>

                            <a
                                href="{{ route('forgot.password.get') }}"
                                x-on:click.prevent="$dispatch('open-modal', 'official-forgot')"
                                class="mx-auto my-[5px] block text-center text-sm text-white"
                            >
                                {{ __("I've forgotten my password") }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-official.navigation class="order-3" />
</header>
