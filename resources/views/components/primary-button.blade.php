<button {{ $attributes->merge(['type' => 'submit', 'class' => 'primary-button inline-flex items-center justify-center text-center px-4 py-2 w-50 h-10 border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>

<style>
    .primary-button {
        background-color:#972323  ; /* Different color for the archive button */
        color: white; /* Text color */
        transition: background-color 0.3s ease, transform 0.3s ease;
    }

    .primary-button:hover {
        background-color: #5a1414; /* Hover state color */
        transform: scale(1.05); /* Slightly increase size on hover */
    }

    .primary-button:active {
        background-color: #360202; /* Active state color */
        transform: scale(0.95); /* Slightly decrease size on click */
    }
</style>