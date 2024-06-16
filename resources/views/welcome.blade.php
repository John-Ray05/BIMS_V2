<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" href='assets/brgy-logo.png'>
    <title>Barangay Information Management Systems</title>
    
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Icons --}}
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0" />
    <script src="https://kit.fontawesome.com/ca55d67757.js" crossorigin="anonymous"></script>

    <!-- Styles -->
    <style>
        /* ! tailwindcss v3.2.4 | MIT License | https://tailwindcss.com */
        *,
        ::after,
        ::before {
            box-sizing: border-box;
            border-width: 0;
            border-style: solid;
            border-color: #e5e7eb
        }

        ::after,
        ::before {
            --tw-content: ''
        }

        html {
            line-height: 1.5;
            -webkit-text-size-adjust: 100%;
            -moz-tab-size: 4;
            tab-size: 4;
            font-family: Figtree, sans-serif;
            font-feature-settings: normal
        }

        body {
            margin: 0;
            line-height: inherit
        }

        hr {
            height: 0;
            color: inherit;
            border-top-width: 1px
        }

        abbr:where([title]) {
            -webkit-text-decoration: underline dotted;
            text-decoration: underline dotted
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-size: inherit;
            font-weight: inherit
        }

        a {
            color: inherit;
            text-decoration: inherit
        }

        b,
        strong {
            font-weight: bolder
        }

        code,
        kbd,
        pre,
        samp {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-size: 1em
        }

        small {
            font-size: 80%
        }

        sub,
        sup {
            font-size: 75%;
            line-height: 0;
            position: relative;
            vertical-align: baseline
        }

        sub {
            bottom: -.25em
        }

        sup {
            top: -.5em
        }

        table {
            text-indent: 0;
            border-color: inherit;
            border-collapse: collapse
        }

        button,
        input,
        optgroup,
        select,
        textarea {
            font-family: inherit;
            font-size: 100%;
            font-weight: inherit;
            line-height: inherit;
            color: inherit;
            margin: 0;
            padding: 0
        }

        button,
        select {
            text-transform: none
        }

        [type=button],
        [type=reset],
        [type=submit],
        button {
            -webkit-appearance: button;
            background-color: transparent;
            background-image: none
        }

        :-moz-focusring {
            outline: auto
        }

        :-moz-ui-invalid {
            box-shadow: none
        }

        progress {
            vertical-align: baseline
        }

        ::-webkit-inner-spin-button,
        ::-webkit-outer-spin-button {
            height: auto
        }

        [type=search] {
            -webkit-appearance: textfield;
            outline-offset: -2px
        }

        ::-webkit-search-decoration {
            -webkit-appearance: none
        }

        ::-webkit-file-upload-button {
            -webkit-appearance: button;
            font: inherit
        }

        summary {
            display: list-item
        }

        blockquote,
        dd,
        dl,
        figure,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        hr,
        p,
        pre {
            margin: 0
        }

        fieldset {
            margin: 0;
            padding: 0
        }

        legend {
            padding: 0
        }

        menu,
        ol,
        ul {
            list-style: none;
            margin: 0;
            padding: 0
        }

        textarea {
            resize: vertical
        }

        input::placeholder,
        textarea::placeholder {
            opacity: 1;
            color: #9ca3af
        }

        [role=button],
        button {
            cursor: pointer
        }

        :disabled {
            cursor: default
        }

        audio,
        canvas,
        embed,
        iframe,
        img,
        object,
        svg,
        video {
            display: block;
            vertical-align: middle
        }

        img,
        video {
            max-width: 100%;
            height: auto
        }

        [hidden] {
            display: none
        }

        *,
        ::before,
        ::after {
            --tw-border-spacing-x: 0;
            --tw-border-spacing-y: 0;
            --tw-translate-x: 0;
            --tw-translate-y: 0;
            --tw-rotate: 0;
            --tw-skew-x: 0;
            --tw-skew-y: 0;
            --tw-scale-x: 1;
            --tw-scale-y: 1;
            --tw-pan-x: ;
            --tw-pan-y: ;
            --tw-pinch-zoom: ;
            --tw-scroll-snap-strictness: proximity;
            --tw-ordinal: ;
            --tw-slashed-zero: ;
            --tw-numeric-figure: ;
            --tw-numeric-spacing: ;
            --tw-numeric-fraction: ;
            --tw-ring-inset: ;
            --tw-ring-offset-width: 0px;
            --tw-ring-offset-color: #fff;
            --tw-ring-color: rgb(59 130 246 / 0.5);
            --tw-ring-offset-shadow: 0 0 #0000;
            --tw-ring-shadow: 0 0 #0000;
            --tw-shadow: 0 0 #0000;
            --tw-shadow-colored: 0 0 #0000;
            --tw-blur: ;
            --tw-brightness: ;
            --tw-contrast: ;
            --tw-grayscale: ;
            --tw-hue-rotate: ;
            --tw-invert: ;
            --tw-saturate: ;
            --tw-sepia: ;
            --tw-drop-shadow: ;
            --tw-backdrop-blur: ;
            --tw-backdrop-brightness: ;
            --tw-backdrop-contrast: ;
            --tw-backdrop-grayscale: ;
            --tw-backdrop-hue-rotate: ;
            --tw-backdrop-invert: ;
            --tw-backdrop-opacity: ;
            --tw-backdrop-saturate: ;
            --tw-backdrop-sepia:
        }

        ::-webkit-backdrop {
            --tw-border-spacing-x: 0;
            --tw-border-spacing-y: 0;
            --tw-translate-x: 0;
            --tw-translate-y: 0;
            --tw-rotate: 0;
            --tw-skew-x: 0;
            --tw-skew-y: 0;
            --tw-scale-x: 1;
            --tw-scale-y: 1;
            --tw-pan-x: ;
            --tw-pan-y: ;
            --tw-pinch-zoom: ;
            --tw-scroll-snap-strictness: proximity;
            --tw-ordinal: ;
            --tw-slashed-zero: ;
            --tw-numeric-figure: ;
            --tw-numeric-spacing: ;
            --tw-numeric-fraction: ;
            --tw-ring-inset: ;
            --tw-ring-offset-width: 0px;
            --tw-ring-offset-color: #fff;
            --tw-ring-color: rgb(59 130 246 / 0.5);
            --tw-ring-offset-shadow: 0 0 #0000;
            --tw-ring-shadow: 0 0 #0000;
            --tw-shadow: 0 0 #0000;
            --tw-shadow-colored: 0 0 #0000;
            --tw-blur: ;
            --tw-brightness: ;
            --tw-contrast: ;
            --tw-grayscale: ;
            --tw-hue-rotate: ;
            --tw-invert: ;
            --tw-saturate: ;
            --tw-sepia: ;
            --tw-drop-shadow: ;
            --tw-backdrop-blur: ;
            --tw-backdrop-brightness: ;
            --tw-backdrop-contrast: ;
            --tw-backdrop-grayscale: ;
            --tw-backdrop-hue-rotate: ;
            --tw-backdrop-invert: ;
            --tw-backdrop-opacity: ;
            --tw-backdrop-saturate: ;
            --tw-backdrop-sepia:
        }

        ::backdrop {
            --tw-border-spacing-x: 0;
            --tw-border-spacing-y: 0;
            --tw-translate-x: 0;
            --tw-translate-y: 0;
            --tw-rotate: 0;
            --tw-skew-x: 0;
            --tw-skew-y: 0;
            --tw-scale-x: 1;
            --tw-scale-y: 1;
            --tw-pan-x: ;
            --tw-pan-y: ;
            --tw-pinch-zoom: ;
            --tw-scroll-snap-strictness: proximity;
            --tw-ordinal: ;
            --tw-slashed-zero: ;
            --tw-numeric-figure: ;
            --tw-numeric-spacing: ;
            --tw-numeric-fraction: ;
            --tw-ring-inset: ;
            --tw-ring-offset-width: 0px;
            --tw-ring-offset-color: #fff;
            --tw-ring-color: rgb(59 130 246 / 0.5);
            --tw-ring-offset-shadow: 0 0 #0000;
            --tw-ring-shadow: 0 0 #0000;
            --tw-shadow: 0 0 #0000;
            --tw-shadow-colored: 0 0 #0000;
            --tw-blur: ;
            --tw-brightness: ;
            --tw-contrast: ;
            --tw-grayscale: ;
            --tw-hue-rotate: ;
            --tw-invert: ;
            --tw-saturate: ;
            --tw-sepia: ;
            --tw-drop-shadow: ;
            --tw-backdrop-blur: ;
            --tw-backdrop-brightness: ;
            --tw-backdrop-contrast: ;
            --tw-backdrop-grayscale: ;
            --tw-backdrop-hue-rotate: ;
            --tw-backdrop-invert: ;
            --tw-backdrop-opacity: ;
            --tw-backdrop-saturate: ;
            --tw-backdrop-sepia:
        }

        .relative {
            position: relative
        }

        .mx-auto {
            margin-left: auto;
            margin-right: auto
        }

        .mx-6 {
            margin-left: 1.5rem;
            margin-right: 1.5rem
        }

        .ml-4 {
            margin-left: 1rem
        }

        .mt-16 {
            margin-top: 4rem
        }

        .mt-6 {
            margin-top: 1.5rem
        }

        .mt-4 {
            margin-top: 1rem
        }

        .-mt-px {
            margin-top: -1px
        }

        .mr-1 {
            margin-right: 0.25rem
        }

        .flex {
            display: flex
        }

        .inline-flex {
            display: inline-flex
        }

        .grid {
            display: grid
        }

        .h-16 {
            height: 4rem
        }

        .h-7 {
            height: 1.75rem
        }

        .h-6 {
            height: 1.5rem
        }

        .h-5 {
            height: 1.25rem
        }

        .min-h-screen {
            min-height: 100vh
        }

        .w-auto {
            width: auto
        }

        .w-16 {
            width: 4rem
        }

        .w-7 {
            width: 1.75rem
        }

        .w-6 {
            width: 1.5rem
        }

        .w-5 {
            width: 1.25rem
        }

        .max-w-7xl {
            max-width: 80rem
        }

        .shrink-0 {
            flex-shrink: 0
        }

        .scale-100 {
            --tw-scale-x: 1;
            --tw-scale-y: 1;
            transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
        }

        .grid-cols-1 {
            grid-template-columns: repeat(1, minmax(0, 1fr))
        }

        .items-center {
            align-items: center
        }

        .justify-center {
            justify-content: center
        }

        .gap-6 {
            gap: 1.5rem
        }

        .gap-4 {
            gap: 1rem
        }

        .self-center {
            align-self: center
        }

        .rounded-lg {
            border-radius: 0.5rem
        }

        .rounded-full {
            border-radius: 9999px
        }

        .bg-gray-100 {
            --tw-bg-opacity: 1;
            background-color: rgb(243 244 246 / var(--tw-bg-opacity))
        }

        .bg-white {
            --tw-bg-opacity: 1;
            background-color: rgb(255 255 255 / var(--tw-bg-opacity))
        }

        .bg-red-50 {
            --tw-bg-opacity: 1;
            background-color: rgb(254 242 242 / var(--tw-bg-opacity))
        }

        .bg-dots-darker {
            background-image: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(0,0,0,0.07)'/%3E%3C/svg%3E")
        }

        .from-gray-700\/50 {
            --tw-gradient-from: rgb(55 65 81 / 0.5);
            --tw-gradient-to: rgb(55 65 81 / 0);
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to)
        }

        .via-transparent {
            --tw-gradient-to: rgb(0 0 0 / 0);
            --tw-gradient-stops: var(--tw-gradient-from), transparent, var(--tw-gradient-to)
        }

        .bg-center {
            background-position: center
        }

        .stroke-red-500 {
            stroke: #ef4444
        }

        .stroke-gray-400 {
            stroke: #9ca3af
        }

        .p-6 {
            padding: 1.5rem
        }

        .px-6 {
            padding-left: 1.5rem;
            padding-right: 1.5rem
        }

        .text-center {
            text-align: center
        }

        .text-right {
            text-align: right
        }

        .text-xl {
            font-size: 1.25rem;
            line-height: 1.75rem
        }

        .text-sm {
            font-size: 0.875rem;
            line-height: 1.25rem
        }

        .font-semibold {
            font-weight: 600
        }

        .leading-relaxed {
            line-height: 1.625
        }

        .text-gray-600 {
            --tw-text-opacity: 1;
            color: rgb(75 85 99 / var(--tw-text-opacity))
        }

        .text-gray-900 {
            --tw-text-opacity: 1;
            color: rgb(17 24 39 / var(--tw-text-opacity))
        }

        .text-gray-500 {
            --tw-text-opacity: 1;
            color: rgb(107 114 128 / var(--tw-text-opacity))
        }

        .underline {
            -webkit-text-decoration-line: underline;
            text-decoration-line: underline
        }

        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale
        }

        .shadow-2xl {
            --tw-shadow: 0 25px 50px -12px rgb(0 0 0 / 0.25);
            --tw-shadow-colored: 0 25px 50px -12px var(--tw-shadow-color);
            box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)
        }

        .shadow-gray-500\/20 {
            --tw-shadow-color: rgb(107 114 128 / 0.2);
            --tw-shadow: var(--tw-shadow-colored)
        }

        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms
        }

        .selection\:bg-red-500 *::selection {
            --tw-bg-opacity: 1;
            background-color: rgb(239 68 68 / var(--tw-bg-opacity))
        }

        .selection\:text-white *::selection {
            --tw-text-opacity: 1;
            color: rgb(255 255 255 / var(--tw-text-opacity))
        }

        .selection\:bg-red-500::selection {
            --tw-bg-opacity: 1;
            background-color: rgb(239 68 68 / var(--tw-bg-opacity))
        }

        .selection\:text-white::selection {
            --tw-text-opacity: 1;
            color: rgb(255 255 255 / var(--tw-text-opacity))
        }

        .hover\:text-gray-900:hover {
            --tw-text-opacity: 1;
            color: rgb(17 24 39 / var(--tw-text-opacity))
        }

        .hover\:text-gray-700:hover {
            --tw-text-opacity: 1;
            color: rgb(55 65 81 / var(--tw-text-opacity))
        }

        .focus\:rounded-sm:focus {
            border-radius: 0.125rem
        }

        .focus\:outline:focus {
            outline-style: solid
        }

        .focus\:outline-2:focus {
            outline-width: 2px
        }

        .focus\:outline-red-500:focus {
            outline-color: #ef4444
        }

        .group:hover .group-hover\:stroke-gray-600 {
            stroke: #4b5563
        }

        @media (prefers-reduced-motion: no-preference) {
            .motion-safe\:hover\:scale-\[1\.01\]:hover {
                --tw-scale-x: 1.01;
                --tw-scale-y: 1.01;
                transform: translate(var(--tw-translate-x), var(--tw-translate-y)) rotate(var(--tw-rotate)) skewX(var(--tw-skew-x)) skewY(var(--tw-skew-y)) scaleX(var(--tw-scale-x)) scaleY(var(--tw-scale-y))
            }
        }

        @media (prefers-color-scheme: dark) {
            .dark\:bg-gray-900 {
                --tw-bg-opacity: 1;
                background-color: rgb(17 24 39 / var(--tw-bg-opacity))
            }

            .dark\:bg-gray-800\/50 {
                background-color: rgb(31 41 55 / 0.5)
            }

            .dark\:bg-red-800\/20 {
                background-color: rgb(153 27 27 / 0.2)
            }

            .dark\:bg-dots-lighter {
                background-image: url("data:image/svg+xml,%3Csvg width='30' height='30' viewBox='0 0 30 30' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z' fill='rgba(255,255,255,0.07)'/%3E%3C/svg%3E")
            }

            .dark\:bg-gradient-to-bl {
                background-image: linear-gradient(to bottom left, var(--tw-gradient-stops))
            }

            .dark\:stroke-gray-600 {
                stroke: #4b5563
            }

            .dark\:text-gray-400 {
                --tw-text-opacity: 1;
                color: rgb(156 163 175 / var(--tw-text-opacity))
            }

            .dark\:text-white {
                --tw-text-opacity: 1;
                color: rgb(255 255 255 / var(--tw-text-opacity))
            }

            .dark\:shadow-none {
                --tw-shadow: 0 0 #0000;
                --tw-shadow-colored: 0 0 #0000;
                box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)
            }

            .dark\:ring-1 {
                --tw-ring-offset-shadow: var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);
                --tw-ring-shadow: var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);
                box-shadow: var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)
            }

            .dark\:ring-inset {
                --tw-ring-inset: inset
            }

            .dark\:ring-white\/5 {
                --tw-ring-color: rgb(255 255 255 / 0.05)
            }

            .dark\:hover\:text-white:hover {
                --tw-text-opacity: 1;
                color: rgb(255 255 255 / var(--tw-text-opacity))
            }

            .group:hover .dark\:group-hover\:stroke-gray-400 {
                stroke: #9ca3af
            }
        }

        @media (min-width: 640px) {
            .sm\:fixed {
                position: fixed
            }

            .sm\:top-0 {
                top: 0px
            }

            .sm\:right-0 {
                right: 0px
            }

            .sm\:ml-0 {
                margin-left: 0px
            }

            .sm\:flex {
                display: flex
            }

            .sm\:items-center {
                align-items: center
            }

            .sm\:justify-center {
                justify-content: center
            }

            .sm\:justify-between {
                justify-content: space-between
            }

            .sm\:text-left {
                text-align: left
            }

            .sm\:text-right {
                text-align: right
            }

            .zoom-80 {
            transform: scale(0.8); /* Scale down to 80% */
            transform-origin: top left; /* Set the origin for the transform */
        }
        }

        @media (min-width: 768px) {
            .md\:grid-cols-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }
        }

        @media (min-width: 1024px) {
            .lg\:gap-8 {
                gap: 2rem
            }

            .lg\:p-8 {
                padding: 2rem
            }
        }

        @media (max-width: 500px) {
            .text-8xl-custom {
                font-size: 1.875rem; /* Tailwind's 3xl font size */
                line-height: 2.25rem;
            }
            @media (max-width: 640px) {
            .responsive-bg {
                height: 24rem; /* Adjust height for small screens */
            }
        }
        @media (min-width: 641px) and (max-width: 1024px) {
            .responsive-bg {
                height: 40rem; /* Adjust height for medium screens */
            }
        }
        @media (min-width: 1025px) {
            .responsive-bg {
                height: 50rem; /* Adjust height for large screens */
            }
        }

        .h-fit {
            height: fit-content;
        }
        .w-fixed {
            width: 1000px; /* Adjust this value as needed */
        }
        .scroll-container {
            overflow-x: auto;
        }
}
    </style>

    {{-- Scripts --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
        google.charts.load('current', {
            packages: ["orgchart"]
        });
        google.charts.setOnLoadCallback(drawChart);

        function drawChart() {
            var data = new google.visualization.DataTable();
            data.addColumn('string', 'Name');
            data.addColumn('string', 'Manager');
            data.addColumn('string', 'ToolTip');

            // For each orgchart box, provide the name, manager, and tooltip to show.
            data.addRows([
                [{
                        'v': 'HON. ANTONIO BAU',
                        'f': '<div class="font-bold" style="padding-left: 100px; padding-right: 100px;"> </div> <div class="font-bold">HON. ANTONIO BAU</div><div>LOCALE CHIEF EXECUTIVE</div><div>Punong Barangay</div></div>'
                    },
                    '', 'Punong Barangay'
                ],
                [{
                        'v': 'HON. RELLY LAGMAN',
                        'f': '<div class="font-bold" style="padding-left: 70px; padding-right: 70px;"> </div> <div class="font-bold">HON. RELLY LAGMAN</div><div>COMMITTEE ON EDUCATION</div><div>Barangay Kagawad</div>'
                    },
                    'HON. ANTONIO BAU', 'HON. RELLY LAGMAN'
                ],
                [{
                        'v': 'HON. NINO DANAN',
                        'f': '<div class="font-bold" style="padding-left: 70px; padding-right: 70px;"> </div> <div class="font-bold">HON. NINO DANAN</div><div>COMMITTEE ON HEALTH</div><div>Barangay Kagawad</div>'
                    },
                    'HON. ANTONIO BAU', 'HON. NINO DANAN'
                ],
                [{
                        'v': 'HON. TEDDY MACABULOS',
                        'f': '<div class="font-bold" style="padding-left: 70px; padding-right: 70px;"> </div> <div class="font-bold">HON. TEDDY MACABULOS</div><div>COMMITTEE ON APPROPRIATION</div><div>Barangay Kagawad</div>'
                    },
                    'HON. ANTONIO BAU', 'HON. TEDDY MACABULOS'
                ],
                [{
                        'v': 'HON. WILFREDO ADRIANO',
                        'f': '<div class="font-bold" style="padding-left: 70px; padding-right: 70px;"> </div> <div class="font-bold">HON. WILFREDO ADRIANO</div><div>COMMITTEE ON AGRICULTURE</div><div>Barangay Kagawad</div>'
                    },
                    'HON. ANTONIO BAU', 'HON. WILFREDO ADRIANO'
                ],
                [{
                        'v': 'HON. ELMER PARAYO',
                        'f': '<div class="font-bold" style="padding-left: 70px; padding-right: 70px;"> </div> <div class="font-bold">HON. ELMER PARAYO</div><div>COMMITTEE ON CLEAN AND GREEN AND DENR</div><div>Barangay Kagawad</div>'
                    },
                    'HON. ANTONIO BAU', 'HON. ELMER PARAYO'
                ],
                [{
                        'v': 'HON. NOEL MONTEMAYOR',
                        'f': '<div class="font-bold" style="padding-left: 70px; padding-right: 70px;"> </div> <div class="font-bold">HON. NOEL MONTEMAYOR</div><div>COMMITTEE ON PEACE AND ORDER</div><div>Barangay Kagawad</div>'
                    },
                    'HON. ANTONIO BAU', 'HON. NOEL MONTEMAYOR'
                ],
                [{
                        'v': 'HON. EDWIN SABINO',
                        'f': '<div class="font-bold" style="padding-left: 70px; padding-right: 70px;"> </div> <div class="font-bold">HON. EDWIN SABINO</div><div>COMMITTEE ON PUBLIC WORKS AND HIGHWAY</div><div>Barangay Kagawad</div>'
                    },
                    'HON. ANTONIO BAU', 'HON. EDWIN SABINO'
                ],
                
                
                // [{
                //         'v': 'Jo Ann Aloot',
                //         'f': 'Jo Ann Aloot<div class="font-bold">Barangay Secretary</div>'
                //     },
                //     'Abraham Panelo', 'Barangay Secretary'
                // ],
                // [{
                //         'v': 'Gloria Albay',
                //         'f': 'Gloria Albay<div class="font-bold">Barangay Treasurer</div>'
                //     },
                //     'Abraham Panelo', 'Barangay Treasurer'
                // ],
                // [{
                //         'v': 'Benjamin Refuerzo',
                //         'f': 'Benjamin Refuerzo<div class="font-bold">Sanguniang Barangay Member & Sector 1 Kagawad</div>'
                //     },
                //     'Abraham Panelo', 'Sanguniang Barangay Member'
                // ],
                // [{
                //         'v': 'Dante Refuerzo',
                //         'f': 'Dante Refuerzo<div class="font-bold">Sanguniang Barangay Member & Sector 2 Kagawad</div>'
                //     },
                //     'Benjamin Refuerzo', 'Sanguniang Barangay Member'
                // ],
                // [{
                //         'v': 'Ramon Mabalot Jr.',
                //         'f': 'Ramon Mabalot Jr.<div class="font-bold">Sanguniang Barangay Member & Sector 3 Kagawad</div>'
                //     },
                //     'Dante Refuerzo', 'Sanguniang Barangay Member'
                // ],
                // [{
                //         'v': 'Consolacion Rosal',
                //         'f': 'Consolacion Rosal<div class="font-bold">Sanguniang Barangay Member & Sector 4 Kagawad</div>'
                //     },
                //     'Ramon Mabalot Jr.', 'Sanguniang Barangay Member'
                // ],
                // [{
                //         'v': 'Regina Elena Ollero',
                //         'f': 'Regina Elena Ollero<div class="font-bold">Sanguniang Barangay Member & Sector 5 Kagawad</div>'
                //     },
                //     'Consolacion Rosal', 'Sanguniang Barangay Member'
                // ],
                // [{
                //         'v': 'Joseph Panelo',
                //         'f': 'Joseph Panelo<div class="font-bold">Sanguniang Barangay Member & Sector 6 Kagawad</div>'
                //     },
                //     'Regina Elena Ollero', 'Sanguniang Barangay Member'
                // ],
                // [{
                //         'v': 'Romjoy Panelo',
                //         'f': 'Romjoy Panelo<div class="font-bold">Sanguniang Barangay Member & Sector 7 Kagawad</div>'
                //     },
                //     'Joseph Panelo', 'Sanguniang Barangay Member'
                // ],
                // [{
                //         'v': 'Ramon Mabalot Jr.',
                //         'f': 'Ramon Mabalot Jr.<div class="font-bold">Sanguniang Barangay Member</div>'
                //     },
                //     'Romjoy Panelo', 'Sanguniang Barangay Member'
                // ],
                // [{
                //         'v': 'Marirose Galdonez',
                //         'f': 'Marirose Galdonez<div class="font-bold">Chief Development Worker</div>'
                //     },
                //     'Abraham Panelo', 'Chief Development Worker'
                // ],
                // [{
                //         'v': 'Rossana Villanueva',
                //         'f': 'Rossana Villanueva<div class="font-bold">Barangay Nutrition Scholar</div>'
                //     },
                //     'Marirose Galdonez', 'Barangay Nutrition Scholar'
                // ],
                // [{
                //         'v': 'Elena Picardo',
                //         'f': 'Elena Picardo<div class="font-bold">Barangay Health Worker</div>'
                //     },
                //     'Marirose Galdonez', 'Barangay Health Worker'
                // ],
                // [{
                //         'v': 'Maribel Aloot',
                //         'f': 'Maribel Aloot<div class="font-bold">Barangay Health Worker</div>'
                //     },
                //     'Elena Picardo', 'Barangay Health Worker'
                // ],
                // [{
                //         'v': 'Purita Layos',
                //         'f': 'Purita Layos<div class="font-bold">Barangay Health Worker</div>'
                //     },
                //     'Maribel Aloot', 'Barangay Health Worker'
                // ],
                // [{
                //         'v': 'Jennifer German',
                //         'f': 'Jennifer German<div class="font-bold">Barangay Service Point Officer</div>'
                //     },
                //     'Abraham Panelo', 'Barangay Service Point Officer'
                // ],
                // [{
                //         'v': 'Revelina German',
                //         'f': 'Revelina German<div class="font-bold">Barangay Sanitary Inspector</div>'
                //     },
                //     'Abraham Panelo', 'Barangay Sanitary Inspector'
                // ],
                // [{
                //         'v': 'Angelita Doctolero',
                //         'f': 'Angelita Doctolero<div class="font-bold">Eco Aide</div>'
                //     },
                //     'Abraham Panelo', 'Eco Aide'
                // ],
                // [{
                //         'v': 'Estelita Rivales',
                //         'f': 'Estelita Rivales<div class="font-bold">Eco Aide</div>'
                //     },
                //     'Angelita Doctolero', 'Eco Aide'
                // ],
                // [{
                //         'v': 'Mario Refuerzo',
                //         'f': 'Mario Refuerzo<div class="font-bold">Chief Tanod</div>'
                //     },
                //     'Abraham Panelo', 'Chief Tanod'
                // ],
                // [{
                //         'v': 'George Carreon',
                //         'f': 'George Carreon<div class="font-bold">Barangay Tanod</div>'
                //     },
                //     'Mario Refuerzo', 'Barangay Tanod'
                // ],
                // [{
                //         'v': 'Rogelio Balanza Sr.',
                //         'f': 'Rogelio Balanza Sr.<div class="font-bold">Barangay Tanod</div>'
                //     },
                //     'George Carreon', 'Barangay Tanod'
                // ],
                // [{
                //         'v': 'Carlito Isip',
                //         'f': 'Carlito Isip<div class="font-bold">Barangay Tanod</div>'
                //     },
                //     'Rogelio Balanza Sr.', 'Barangay Tanod'
                // ],
                // [{
                //         'v': 'Jonathan De Castro',
                //         'f': 'Jonathan De Castro<div class="font-bold">Barangay Tanod</div>'
                //     },
                //     'Carlito Isip', 'Barangay Tanod'
                // ],
                // [{
                //         'v': 'Ariel Refuerzo',
                //         'f': 'Ariel Refuerzo<div class="font-bold">Barangay Tanod</div>'
                //     },
                //     'Jonathan De Castro', 'Barangay Tanod'
                // ],
                // [{
                //         'v': 'Jose Osis',
                //         'f': 'Jose Osis<div class="font-bold">Barangay Tanod</div>'
                //     },
                //     'Ariel Refuerzo', 'Barangay Tanod'
                // ],
                // [{
                //         'v': 'Glyn Kenneth Petina',
                //         'f': 'Glyn Kenneth Petina<div class="font-bold">Barangay Tanod</div>'
                //     },
                //     'Jose Osis', 'Barangay Tanod'
                // ],
                // [{
                //         'v': 'Adolfo Perez',
                //         'f': 'Adolfo Perez<div class="font-bold">Barangay Tanod</div>'
                //     },
                //     'Glyn Kenneth Petina', 'Barangay Tanod'
                // ],
                // [{
                //         'v': 'Anselmo Dela Cruz',
                //         'f': 'Anselmo Dela Cruz<div class="font-bold">Barangay Tanod</div>'
                //     },
                //     'Adolfo Perez', 'Barangay Tanod'
                // ],
                // [{
                //         'v': 'Rudy Castigo',
                //         'f': 'Rudy Castigo<div class="font-bold">Barangay Tanod</div>'
                //     },
                //     'Anselmo Dela Cruz', 'Barangay Tanod'
                // ],
                // [{
                //         'v': 'Soledad Doctolero',
                //         'f': 'Soledad Doctolero<div class="font-bold">Barangay Tanod</div>'
                //     },
                //     'Rudy Castigo', 'Barangay Tanod'
                // ],
            ]);

            // Create the chart.
            var chart = new google.visualization.OrgChart(document.getElementById('chart_div'));
            // Draw the chart, setting the allowHtml option to true for the tooltips.
            chart.draw(data, {
                'allowHtml': true
            });
        }
     </script>
</head>

<body class="antialiased bg-slate-50 ">
    {{-- Navigation --}}
    <div class="relative w-auto overflow-x-hidden">
            <div class="w-full top-0 fixed grid grid-flow-col p-4 z-50 drop-shadow " >
                @if (Route::has('login'))
                <div class="flex">
                    <!-- Logo -->
                    <div class="shrink-0 flex items-center text-white">
                        <a href="{{ route('dashboard') }}">
                            <x-application-logo container="flex" titlefluid="grid" logo="w-12 mx-2" title="font-bold text-base" subtitle="text-xs leading-tight" />
                        </a>
                    </div>
                </div>

                <div class="my-auto space-x-5 text-right sm-custom:block hidden">
                    <a href="#home" class="font-semibold  text-white hover:text-gray-900 hover:bg-red-100 hover:p-2 hover:border-0 hover:rounded-sm active:bg-red-100 active:p-2 active:border-0 active:rounded-sm">HOME</a>
                    <a href="#officials" class="font-semibold  text-white hover:text-gray-900 hover:bg-red-100 hover:p-2 hover:border-0 hover:rounded-sm active:bg-red-100 active:p-2 active:border-0 active:rounded-sm">OFFICIALS</a>
                    <a href="#org-chart" class="font-semibold  text-white hover:text-gray-900  hover:bg-red-100 hover:p-2 hover:border-0 hover:rounded-sm active:bg-red-100 active:p-2 active:border-0 active:rounded-sm">ORGANIZATIONAL
                        CHART</a>
                </div>

                

                <div class="my-auto justify-self-center">
                    @auth
                    <a href="{{ url('/dashboard') }}" class="bg-red-800 pr-5 pl-5 pt-2 pb-2 active:border-0 active:rounded-sm rounded font-semibold text-white hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Dashboard</a>
                    @else
                    <a href="{{ route('login') }}" class="bg-red-800 pr-5 pl-5 pt-2 pb-2 active:border-0 active:rounded-sm rounded font-semibold text-white hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500 sm-custom:block hidden">Log
                        in</a>
                    @endauth
                </div>
                @endif
            </div>
        <div class="bg-black w-full top-0 fixed p-9 z-30 drop-shadow " style="opacity: 0.5;" ></div>
    
    

    {{-- Banner --}}
    <div class="relative h-screen w-full" id="home">
        <div class="relative w-full h-screen responsive-bg bg-cover bg-center" style="background-image: url('/assets/Bodega_Welcome.jfif')">
        {{-- <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/assets/Bodega_Welcome.jfif')"></div> --}}
        <div class="absolute inset-0 bg-black opacity-70"></div>
        <div class="absolute inset-0 flex items-center justify-center flex-col">
            {{-- <h1 class="text-lg tracking-widest font-semibold text-white">INFORMATION MANAGEMENT SYSTEM OF</h1> --}}
            <h1 class="text-2xl custom:text-8xl font-black text-white" style="color: rgb(255, 255, 255); -webkit-text-stroke: 2px rgb(65, 0, 0);">BARANGAY BODEGA</h1>

            <h1 class="text-l custom:text-2xl font-semibold text-white custom:tracking-custom tracking-wide">FLORIDABLANCA, PAMPANGA</h1>
            {{-- <h1 class="text-3xl font-black text-white" style="color: rgb(255, 255, 255); -webkit-text-stroke: 2px rgb(65, 0, 0);">BARANGAY BODEGA</h1>
            <h1 class="text-l font-semibold text-white" style="letter-spacing: 5px">FLORIDABLANCA, PAMPANGA</h1> --}}
        <div style="padding-top: 50px;">
                    @auth
                    <a href="{{ url('/dashboard') }}" class="bg-red-800 pr-5 pl-5 pt-2 pb-2 active:border-0 active:rounded-sm rounded font-semibold text-white hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Go back to Dashboard</a>
                    @else
                    <a href="{{ route('register') }}" class="bg-red-800 pr-5 pl-5 pt-2 pb-2 active:border-0 active:rounded-sm rounded font-semibold text-white hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-red-500">Get Started</a>
                    @endauth
                </div>
        </div>
        
    </div>

    {{-- CTA --}}
    <div class="h-fit text-center flex justify-center" id="officials">
        <div class="w-full max-w-[100%] overflow-x-auto flex flex-col">
            <div class="font-bold text-2xl my-10">BARANGAY OFFICIALS</div>
            <div class="space-y-7">
                <div class="grid justify-items-center">
                    <div class="text-center justify-self-center flex justify-center items-center flex-col">
                        <img src="{{ asset('assets/brgy-officials/Antonio.png') }}" alt="punong barangay" style="box-shadow: 0px 4px 7px 3px #000000;" class="rounded-full w-40 h-40 border-red-900 border-4 justify-self-center">
                        <h1 class="font-bold mt-3">PUNONG BARANGAY <br> (LOCALE CHIEF EXECUTIVE)</h1>
                        <p class="text-sm">HON. ANTONIO BAU</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-3 md:grid-cols-3 gap-12 md:gap-24">
                    <div class="flex flex-col items-center">
                        <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden border-red-900 border-4" style="box-shadow: 0px 4px 7px 3px #000000;">
                            <img src="{{ asset('assets/brgy-officials/Relly.png') }}" alt="kagawad sector 1" class="object-cover w-full h-full">
                        </div>
                        <h1 class="font-bold mt-3 text-center">BRGY. KAGAWAD <br> (COMMITTEE ON EDUCATION)</h1>
                        <p class="text-sm text-center">HON. RELLY LAGMAN</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden border-red-900 border-4" style="box-shadow: 0px 4px 7px 3px #000000;">
                            <img src="{{ asset('assets/brgy-officials/Nino.png') }}" alt="kagawad sector 2" class="object-cover w-full h-full">
                        </div>
                        <h1 class="font-bold mt-3 text-center">BRGY. KAGAWAD <br> (COMMITTEE ON HEALTH)</h1>
                        <p class="text-sm text-center">HON. NINO DANAN</p>
                    </div>
                    <div class="flex flex-col items-center">
                        <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden border-red-900 border-4" style="box-shadow: 0px 4px 7px 3px #000000;">
                            <img src="{{ asset('assets/brgy-officials/Teddy.png') }}" alt="kagawad sector 3" class="object-cover w-full h-full">
                        </div>
                        <h1 class="font-bold mt-3 text-center">BRGY. KAGAWAD <br> (COMMITTEE ON APPROPRIATION)</h1>
                        <p class="text-sm text-center">HON. TEDDY MACABULOS</p>
                    </div>
                </div>
                
                                
                <div class="grid grid-cols-4 md:grid-cols-4" style="gap: 130px;">
                    <div class="flex flex-col items-center">
                        <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden border-red-900 border-4" style="box-shadow: 0px 4px 7px 3px #000000;">
                            <img src="{{ asset('assets/brgy-officials/Wilfredo.png') }}" alt="kagawad sector 4" class="object-cover w-full h-full">
                        </div>
                        <h1 class="font-bold mt-3">BRGY. KAGAWAD <br>  (COMMITTEE ON AGRICULTURE)</h1>
                        <p class="text-sm">HON. WILFREDO ADRIANO</p>
                    </div>

                    <div class="flex flex-col items-center">
                        <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden border-red-900 border-4" style="box-shadow: 0px 4px 7px 3px #000000;">
                            <img src="{{ asset('assets/brgy-officials/Elmer.png') }}" alt="kagawad sector 5" class="object-cover w-full h-full">
                        </div>
                        <h1 class="font-bold mt-3">BRGY. KAGAWAD <br> (COMMITTEE ON CLEAN AND GREEN AND DENR)</h1>
                        <p class="text-sm">HON. ELMER PARAYO</p>
                    </div>

                    <div class="flex flex-col items-center">
                        <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden border-red-900 border-4" style="box-shadow: 0px 4px 7px 3px #000000;">
                            <img src="{{ asset('assets/brgy-officials/Noel.png') }}" alt="kagawad sector 6" class="object-cover w-full h-full">
                        </div>
                        <h1 class="font-bold mt-3">BRGY. KAGAWAD <br> (COMMITTEE ON PEACE AND ORDER)</h1>
                        <p class="text-sm">HON. NOEL MONTEMAYOR</p>
                    </div>

                    <div class="flex flex-col items-center">
                        <div class="w-32 h-32 md:w-40 md:h-40 rounded-full overflow-hidden border-red-900 border-4" style="box-shadow: 0px 4px 7px 3px #000000;">
                            <img src="{{ asset('assets/brgy-officials/Edwin.png') }}" alt="kagawad sector 7" class="object-cover w-full h-full">
                        </div>
                        <h1 class="font-bold mt-3">BRGY. KAGAWAD <br> (COMMITTEE ON PUBLIC WORKS AND HIGHWAY)</h1>
                        <p class="text-sm">HON. EDWIN SABINO</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="h-fit w-fit text-center flex justify-center" id="org-chart">
        <div class="w-3/5 flex flex-col">
            <div class="font-bold text-2xl my-10">BARANGAY ORGANIZATIONAL CHART</div>
            <div class="h-fit text-center flex scroll-container">
                <div id="chart_div" class="w-fixed"></div>
            </div>
        </div>
    </div>

    {{-- footer --}}
    <div class="w-full bg-red-900 p-10 grid grid-cols-4 gap-1 text-white">
        <div>
            <!-- Logo -->
            <div class="shrink-1 flex items-center">
                <a href="{{ route('dashboard') }}">
                    <x-application-logo container="flex" titlefluid="grid" logo="w-12 mx-2" title="font-bold text-base" subtitle="text-xs leading-tight" />
                </a>
            </div>
            <div class="ml-16">
                <p>+639-900-000-000</p>
                <p>info@staritacentral.agoo.launion.gov.ph</p>
            </div>
        </div>
        <div class="ml-20">
            <h1 class="font-bold">Emergency Numbers</h1>
            <p>MDRRMO:<br />+639-000-000-000</p>
            <p>Emergency Hotline:<br />+639-000-000-000</p>
        </div>
        <div>
            <h1 class="font-bold">Social Accounts</h1>
            <a class="flex space-x-2" href="https://www.facebook.com/barangaybodegaofficial">
                <i class="fa-brands fa-square-facebook text-2xl"></i>
                <p>www.facebook.com/barangaybodegaofficial</p>
            </a>
            {{-- <a class="flex space-x-2" href="www.instagram.com/">
                <i class="fa-brands fa-instagram text-2xl"></i>
                <p>@brgy_sta_rita_agoo</p>
            </a> --}}
            {{-- <a class="flex space-x-2" href="www.youtube.com/">
                <i class="fa-brands fa-youtube text-2xl"></i>
                <p>BrgyStaRitaTV</p>
            </a> --}}

        </div>
        <div class="my-auto space-x-5 text-right flex flex-col">
            <a href="#home" class="hover:font-semibold active:font-semibold">HOME</a>
            <a href="#officials" class="hover:font-semibold active:font-semibold">OFFICIALS</a>
            <a href="#org-chart" class="hover:font-semibold active:font-semibold">ORGANIZATIONAL
                CHART</a>
        </div>
    </div>

</div>
</body>

</html>
