<button {{ $attributes->merge(['type' => 'submit', 'class' => 'blue-button inline-flex items-center justify-center text-center px-4 py-2 w-50 h-10 border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>

<style>
    .blue-button {
        background-color: #4A90E2; /* Different color for the archive button */
        color: white; /* Text color */
        transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .blue-button:hover {
        background-color: #357ABD; /* Hover state color */
        transform: scale(1.05); /* Slightly increase size on hover */
    }

    .blue-button:active {
        background-color: #2C3E50; /* Active state color */
        transform: scale(0.95); /* Slightly decrease size on click */
    }
</style>