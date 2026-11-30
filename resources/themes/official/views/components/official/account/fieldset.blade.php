@props(['box' => false])

<div @class(['my-3 [&>*+*]:mt-3', 'rounded-[3px] bg-[#103960] p-3' => $box, 'px-3' => ! $box])>
    {{ $slot }}
</div>
