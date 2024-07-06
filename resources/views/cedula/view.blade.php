 <x-app-layout>
     {{-- Header or Page Title --}}
     <x-slot name="header">
         <h2 class="font-bold text-4xl text-gray-800 leading-tight pb-6">
             {{ __('Generate a Cedula') }}
         </h2>
         <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
     </x-slot>

     @include('components.alerts')

     <form class="h-screen" method="POST" action="{{ route('cedula.update', $cedula->id) }}">
         <div class="mb-5 text-right">
             <x-blue-button type="button" id="generate">Generate PDF</x-blue-button>
         </div>

         @csrf
         @method('PUT')
         <div class="mb-10 grid grid-cols-3 gap-4 h-auto bg-white p-5 border rounded-md">
             <div class="cols-span-1">
                <div class="my-3">
                    <label for="first_name">First Name:</label>
                    <x-input type="text" id="first_name" name="first_name"
                        value="{{ old('first_name', $resident->first_name) }}" required></x-input>
                </div>
                <div class="my-3">
                    <label for="middle_name">Middle Name:</label>
                    <x-input type="text" id="middle_name" name="middle_name"
                        value="{{ old('middle_name', $resident->middle_name) }}" required></x-input>
                </div>
                <div class="my-3">
                    <label for="last_name">Last Name:</label>
                    <x-input type="text" id="last_name" name="last_name"
                        value="{{ old('last_name', $resident->last_name) }}" required></x-input>
                </div>
                <div class="my-3">
                    <label for="address">Adress:</label>
                    <x-input type="text" id="address" name="address"
                        value="{{ old('address', $resident->address) }}" required></x-input>
                </div>
                <div class="my-3">
                    <label for="birthplace">Place of Birth:</label>
                    <x-input type="text" id="birthplace" name="birthplace"
                        value="{{ old('birthplace', $resident->birthplace) }}" required></x-input>
                </div>
                <div class="my-3">
                    <label for="tin_id">TIN ID</label>
                    <x-input type="text" id="tin_id" name="tin_id"
                        value="{{ old('tin_id', $resident->tin_id) }}" required></x-input>
                </div>

                 {{-- <div class="my-3">
                     <label for="type_of_cedula">Type of Cedula:</label>
                     <x-input type="text" id="type_of_cedula" name="type_of_cedula"
                         value="{{ old('type_of_cedula', $cedula->getCedulaType()) }}" required disabled></x-input>
                 </div> --}}

                 <div class="my-3">
                     <label for="date_requested">Date Requested:</label>
                     <x-input type="text" id="date_requested" name="date_requested"
                         value="{{ old('date_requested', $cedula->getDateRequested()) }}" disabled required>
                     </x-input>
                 </div>

                 {{-- <div class="my-3">
                     <label for="date_requested">Years of residency:</label>
                     <x-input type="text" id="date_requested" name="date_requested"
                         value="{{ old('date_requested', $certificate->years_of_residency) }}" required></x-input>
                 </div> --}}

                 <div class="my-3 flex flex-col">
                     <label for="purpose">Purpose of Request:</label>
                     <textarea id="purpose" name="purpose"
                         class="w-full h-36 p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500">{{ old('purpose', $cedula->getPurpose()) }}</textarea>
                 </div>

                 <x-blue-button type="submit"
                     class="items-center my-5 justify-self-end justify-center text-center px-4 py-2 w-full h-10 bg-blue-400 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">Update
                     PDF</x-blue-button>
             </div>

             <div class="m-6 col-span-2 h-full">
                 <iframe id="preview" src="{{ route('generate', ['type' => 'cedula', 'id' => $id]) }}"
                     width="100%" height="100%"></iframe>
             </div>
         </div>
     </form>


     <script>
        document.getElementById('generate').addEventListener('click', function() {
         window.location.href = "{{ route('download', ['type' => 'cedula', 'id' => $id]) }}";
         });
     </script>

 </x-app-layout>
