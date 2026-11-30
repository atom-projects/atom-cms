@props(['at', 'retina'])

<span {{ $attributes->merge(['class' => 'official-sprite']) }} style="--sprite: {{ $at }}; --sprite-2x: {{ $retina }}" aria-hidden="true"></span>
