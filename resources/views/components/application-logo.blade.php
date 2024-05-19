<div {{ $attributes->merge(['class' => ' '.$container]) }}>
    <img src="{{ asset('assets/brgy-logo.png') }}" alt="Brgy. Bodega, Floridablanca, Pampanga" {{ $attributes->merge(['class' => ' '.$logo]) }}>
    <div class="font-semibold text-white" {{ $attributes->merge(['class' => ' '.$titlefluid]) }}>
        <h1 {{ $attributes->merge(['class' => ' '.$title]) }}>Barangay Information Management System</h1>
        <p {{ $attributes->merge(['class' => ' '.$subtitle]) }}>Brgy. Bodega, Floridablanca, Pampanga</p>
    </div>
</div>
