<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight pb-6">
            {{ __('Create Resident\'s Profile') }}
        </h2>
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>

    {{-- Form --}}
    <form action="{{ route('residents.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid gap-4 bg-white p-5 border rounded-md">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="first_name" class="text-sm text-slate-700">First Name<span class="text-red-500">*</span></label>
                    <input type="text" name="first_name" id="first_name" value="{{ old('first_name') }}" required autocomplete="first_name" autofocus class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                </div>
                <div>
                    <label for="middle_name" class="text-sm text-slate-700">Middle Name</label>
                    <input type="text" name="middle_name" id="middle_name" value="{{ old('middle_name') }}" autocomplete="middle_name" autofocus class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                </div>
                <div>
                    <label for="last_name" class="text-sm text-slate-700">Last Name<span class="text-red-500">*</span></label>
                    <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" required autocomplete="last_name" autofocus class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                </div>
                <div>
                    <label for="extension_name" class="text-sm text-slate-700">Extension Name</label>
                    <input type="text" name="extension_name" id="extension_name" value="{{ old('extension_name') }}" autocomplete="extension_name" autofocus class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full" placeholder="Jr., Sr., II, III">
                </div>
                <div>
                    <label for="nickname" class="text-sm text-slate-700">Nickname</label>
                    <input type="text" name="nickname" id="nickname" value="{{ old('nickname') }}" autocomplete="nickname" autofocus class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="sex" class="text-sm text-slate-700">Gender<span class="text-red-500">*</span></label>
                    <select required autocomplete="sex" name="sex" id="sex" class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                        <option disabled selected>Select gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
                <div>
                    <label for="birthdate" class="text-sm text-slate-700">Birthdate<span class="text-red-500">*</span></label>
                    <input type="date" name="birthdate" id="birthdate" value="{{ old('birthdate') }}" required autocomplete="birthdate" autofocus class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                </div>
                <div>
                    <label for="birthplace" class="text-sm text-slate-700">Birthplace<span class="text-red-500">*</span></label>
                    <input type="text" name="birthplace" id="birthplace" value="{{ old('birthplace') }}" required autocomplete="birthplace" autofocus class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                </div>
                <div>
                    <label for="religion" class="text-sm text-slate-700">Religion<span class="text-red-500">*</span></label>
                    <input type="text" name="religion" id="religion" value="{{ old('religion') }}" required autocomplete="religion" autofocus class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                </div>
                <div>
                    <label for="civil_status" class="text-sm text-slate-700">Civil Status<span class="text-red-500">*</span></label>
                    <select name="civil_status" id="civil_status" class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                        <option disabled selected>Select civil status</option>
                        <option value="single">Single</option>
                        <option value="married">Married</option>
                        <option value="widowed">Widowed</option>
                        <option value="separated">Separated</option>
                        <option value="divorced">Divorced</option>
                    </select>
                </div>
                <div>
                    <label for="contact_num" class="text-sm text-slate-700">Contact Number<span class="text-red-500">*</span></label>
                    <input type="tel" name="contact_num" id="contact_num" oninput="validatePhoneNumber(this)" value="{{ old('contact_num') }}" required autocomplete="contact_num" autofocus class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                    <div id="alertPhoneNumber" style="color: grey;"></div>
                </div>
                <div>
                    <label for="is_voter" class="text-sm text-slate-700">Voter<span class="text-red-500">*</span></label>
                    <select name="is_voter" id="is_voter" class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                        <option disabled selected>Select type</option>
                        <option value="1">Voter</option>
                        <option value="0">Not Voter</option>
                        <option value="2">None-locale-voter</option>
                    </select>
                </div>
                <div>
                    <label for="occupation_id" class="text-sm text-slate-700">Occupation<span class="text-red-500">*</span></label>
                    <select name="occupation_id" class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                        <option value="">Select Occupation</option>
                        @foreach($occupations as $occupation)
                            <option value="{{ $occupation->id }}">{{ $occupation->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="residency_type" class="text-sm text-slate-700">Residency Type<span class="text-red-500">*</span></label>
                    <select name="residency_type" id="residency_type" class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                        <option disabled selected>Select residency type</option>
                        <option value="permanent">Permanent Resident</option>
                        <option value="temporary">Temporary Resident</option>
                        <option value="student">Student Resident</option>
                        <option value="work">Work Resident</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="educational_attainment" class="text-sm text-slate-700">Educational Attainment<span class="text-red-500">*</span></label>
                    <select name="educational_attainment" id="educational_attainment" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                        <option value="" disabled selected>Select educational attainment</option>
                        <option value="no_schooling">No Schooling</option>
                        <option value="primary">Primary Education</option>
                        <option value="secondary">Secondary Education</option>
                        <option value="high_school">High School Diploma/GED</option>
                        <option value="vocational">Vocational Training</option>
                        <option value="associate">Associate's Degree</option>
                        <option value="bachelor">Bachelor's Degree</option>
                        <option value="master">Master's Degree</option>
                        <option value="doctorate">Doctorate/PhD</option>
                    </select>
                </div>
                <div>
                    <label for="health_status" class="text-sm text-slate-700">Health Condition<span class="text-red-500">*</span></label>
                    <input type="text" name="health_status" id="health_status" required autocomplete="health_status" rows="4" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full" value="{{ old('health_status') }}">
                </div>
                <div>
                    <label for="sector_id" class="text-sm text-slate-700">Sector Number<span class="text-red-500">*</span></label>
                    <select name="sector_id" id="sector_id" class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                        <option disabled selected>Select sector number</option>
                        @foreach ($sectors as $sector)
                        <option value="{{ $sector->id }}">{{ $sector->number }}</option>
                        @endforeach
                    </select>

                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="avatar" class="text-sm text-slate-700">Avatar<span class="text-red-500">*</span></label>
                    <input  type="file"  name="avatar" id="avatar" required autocomplete="avatar" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full">
                    @if ($errors->has('avatar'))
                    <div class="invalid-feedback text-grey-500">
                        {{ $errors->first('avatar') }}
                    </div>
                    @endif
                </div>
                <div class="col-span-2">
                    <label for="address" class="text-sm text-slate-700">Address<span class="text-red-500">*</span></label>
                    {{-- <input type="text" name="health_status" id="health_status" required autocomplete="health_status" rows="4" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full" value="{{ old('health_status') }}"> --}}
                    <input type="text" name="address" id="address" rows="1" required autocomplete="address" class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-grey-500 focus:border-grey-500 w-full" value="{{ old('address') }}"></input>
                </div>
            </div>
            <h1 class="pt-3 pb-1 font-bold">Sector<span class="text-red-500">*</span></h1>
            <div class="grid">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <input type="hidden" name="is_labor_force" value="0">
                        <input type="checkbox" name="is_labor_force" id="is_labor_force" value="1">
                        <label for="is_labor_force" class="text-sm text-slate-700">Labor Force</label>
                    </div>
                    <div>
                        <input type="hidden" name="is_unemployed" value="0">
                        <input type="checkbox" name="is_unemployed" id="is_unemployed" value="1">
                        <label for="is_unemployed" class="text-sm text-slate-700">Unemployed</label>
                    </div>
                    <div>
                        <input type="hidden" name="is_out_of_school_youth" value="0">
                        <input type="checkbox" name="is_out_of_school_youth" id="is_out_of_school_youth" value="1">
                        <label for="is_out_of_school_youth" class="text-sm text-slate-700">Out-of-School Youth
                            (OSY)</label>
                    </div>
                    <div>
                        <input type="hidden" name="is_out_of_school_children" value="0">
                        <input type="checkbox" name="is_out_of_school_children" id="is_out_of_school_children" value="1">
                        <label for="is_out_of_school_children" class="text-sm text-slate-700">Out-of-School Children
                            (OSC)</label>
                    </div>
                    <div>
                        <input type="hidden" name="is_person_with_disability" value="0">
                        <input type="checkbox" name="is_person_with_disability" id="is_person_with_disability" value="1">
                        <label for="is_person_with_disability" class="text-sm text-slate-700">Person with Disability
                            (PWD)</label>
                    </div>
                    <div>
                        <input type="hidden" name="is_overseas_filipino_worker" value="0">
                        <input type="checkbox" name="is_overseas_filipino_worker" id="is_overseas_filipino_worker" value="1">
                        <label for="is_overseas_filipino_worker" class="text-sm text-slate-700">Overseas Filipino Owrker
                            (OFW)</label>
                    </div>
                    <div>
                        <input type="hidden" name="is_solo_parent" value="0">
                        <input type="checkbox" name="is_solo_parent" id="is_solo_parent" value="1">
                        <label for="is_solo_parent" class="text-sm text-slate-700">Solo Parent</label>
                    </div>
                    <div>
                        <input type="hidden" name="is_indigenous_people" value="0">
                        <input type="checkbox" name="is_indigenous_people" id="is_indigenous_people" value="1">
                        <label for="is_indigenous_people" class="text-sm text-slate-700">Indigenous People (IP)</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="w-full grid justify-items-end">
            <x-blue-button type="submit" class="items-center my-5 justify-self-end justify-center text-center px-4 py-2 w-40 h-10 bg-red-400 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150">Save</x-blue-button>
        </div>
    </form>

    {{-- Include your phone number validation script --}}
    <script>
        function validatePhoneNumber(input) {
            // Remove any non-numeric characters
            
            
            // Check if the input value contains non-numeric characters
            if (/\D/.test(input.value)) {
                // Show alert
                document.getElementById('alertPhoneNumber').innerHTML = "Please enter only numbers for the contact number.";
            } 

            else if (input.value.length < 11 || input.value.length > 11) {
                // Show alert for invalid length
            document.getElementById('alertPhoneNumber').innerHTML = "Phone number must be 11 digits.";
            }
            else {
                // Hide alert if input is valid
                document.getElementById('alertPhoneNumber').innerHTML = "";
            }

            input.value = input.value.replace(/\D/g, '');
        }
    </script>
</x-app-layout>
