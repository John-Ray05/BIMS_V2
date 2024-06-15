<div {{ $attributes->merge(['class' => ' '.$container]) }}>
    <img src="{{ asset('assets/brgy-logo.png') }}" alt="Brgy. Bodega, Floridablanca, Pampanga" {{ $attributes->merge(['class' => ' '.$logo]) }}>
    <div {{ $attributes->merge(['class' => ' '.$titlefluid]) }}>
        <h1 class="hidden sm-custom1:block {{ $title }}">Barangay Information Management System</h1>
        <h1 class="block sm-custom1:hidden {{ $title }}">BIMS</h1>
        <p {{ $attributes->merge(['class' => ' '.$subtitle]) }}>Brgy. Bodega, Floridablanca, Pampanga</p>
    </div>
</div>
