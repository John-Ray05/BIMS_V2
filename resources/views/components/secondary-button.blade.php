<button
    {{ $attributes->merge(['type' => 'button', 'class' => "secondary-buttons inline-flex items-center justify-center text-center px-4 py-1 w-50 h-10 border-transparent rounded-full font-semibold text-white tracking-widest focus:outline-none focus:ring-2 focus:ring-blue-300 focus:ring-offset-2 transition ease-in-out duration-150'"]) }}>
    {{ $slot }}
</button>

<style>
    .secondary-buttons {
        background-color:#0ad7e6  ; /* Different color for the archive button */
        color: white; /* Text color */
        transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .secondary-buttons:hover {
        background-color: #35bdab; /* Hover state color */
        transform: scale(1.05); /* Slightly increase size on hover */
    }

    .secondary-buttons:active {
        background-color: #2C3E50; /* Active state color */
        transform: scale(0.95); /* Slightly decrease size on click */
    }
</style>