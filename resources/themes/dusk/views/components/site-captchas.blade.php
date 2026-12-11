@props(['placement' => 'left', 'classes' => ''])

<div
    @class([
        'w-full flex mt-3',
        'justify-start' => $placement === 'left',
        'justify-center' => $placement === 'center',
        'justify-end' => $placement === 'right',
    ])
    class="{{ $classes }}"
>
    <x-captcha />
</div>
