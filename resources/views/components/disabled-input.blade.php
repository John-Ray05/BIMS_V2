<div>
    <x-input-label>{{$label}}</x-input-label>
    <div
        {{ $attributes->merge(['class' => 'inline-flex items-center m-1 p-3 text-sm leading-5 text-gray-500 border-2 rounded-md border-slate-400 bg-white '.$container]) }}>
        {{ $slot }}
    </div>
</div>