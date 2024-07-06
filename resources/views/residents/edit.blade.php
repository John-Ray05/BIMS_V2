<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight pb-6">
            {{ __('Edit a Resident\'s Profile') }}
        </h2>
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>
    {{-- form --}}

    @include('components.alerts')

    <form action="{{ route('residents.update', $resident->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="grid gap-4 bg-white p-5 border rounded-md">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="first_name" class="text-sm text-slate-700">First Name<span class="text-red-500">*</label>
                    <input type="text" name="first_name" id="first_name" value="{{ $resident->first_name }}" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                </div>
                <div>
                    <label for="middle_name" class="text-sm text-slate-700">Middle Name</label>
                    <input type="text" name="middle_name" id="middle_name" value="{{ $resident->middle_name }}" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                </div>
                <div>
                    <label for="last_name" class="text-sm text-slate-700">Last Name<span class="text-red-500">*</label>
                    <input type="text" name="last_name" id="last_name" value="{{ $resident->last_name }}" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                </div>
                <div>
                    <label for="extension_name" class="text-sm text-slate-700">Extension Name</label>
                    <input type="text" name="extension_name" id="extension_name" value="{{ $resident->extension_name }}" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full" placeholder="Jr., Sr., II, III">
                </div>
                <div>
                    <label for="nickname" class="text-sm text-slate-700">Nickname</label>
                    <input type="text" name="nickname" id="nickname" value="{{ $resident->nickname }}" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="sex" class="text-sm text-slate-700">Gender<span class="text-red-500">*</label>
                    <select name="sex" id="sex" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                        @if ($resident->sex == 'Male')
                        <option value="Male" selected>Male</option>
                        <option value="Female">Female</option>
                        @else
                        <option value="Male">Male</option>
                        <option value="Female" selected>Female</option>
                        @endif
                    </select>
                </div>
                <div>
                    <label for="birthdate" class="text-sm text-slate-700">Birthdate<span class="text-red-500">*</label>
                    <input type="date" name="birthdate" id="birthdate" value="{{ $resident->birthdate }}" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                </div>
                <div>
                    <label for="birthplace" class="text-sm text-slate-700">Birthplace<span class="text-red-500">*</label>
                    <input type="text" name="birthplace" id="birthplace" value="{{ $resident->birthplace }}" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                </div>
                <div>
                    <label for="religion" class="text-sm text-slate-700">Religion<span class="text-red-500">*</label>
                    <input type="text" name="religion" id="religion" value="{{ $resident->religion }}" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                </div>
                <div>
                    <label for="civil_status" class="text-sm text-slate-700">Civil Status<span class="text-red-500">*</label>
                    <select name="civil_status" id="civil_status" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                        @if ($resident->civil_status == 'single')
                        <option value="single" selected>Single</option>
                        <option value="married">Married</option>
                        <option value="widowed">Widowed</option>
                        <option value="separated">Separated</option>
                        <option value="divorced">Divorced</option>
                        @elseif($resident->civil_status == 'married')
                        <option value="single">Single</option>
                        <option value="married" selected>Married</option>
                        <option value="widowed">Widowed</option>
                        <option value="separated">Separated</option>
                        <option value="divorced">Divorced</option>
                        @elseif($resident->civil_status == 'widowed')
                        <option value="single">Single</option>
                        <option value="married">Married</option>
                        <option value="widowed" selected>Widowed</option>
                        <option value="separated">Separated</option>
                        <option value="divorced">Divorced</option>
                        @elseif($resident->civil_status == 'separated')
                        <option value="single">Single</option>
                        <option value="married">Married</option>
                        <option value="widowed">Widowed</option>
                        <option value="separated" selected>Separated</option>
                        <option value="divorced">Divorced</option>
                        @elseif($resident->civil_status == 'divorced')
                        <option value="single">Single</option>
                        <option value="married">Married</option>
                        <option value="widowed">Widowed</option>
                        <option value="separated">Separated</option>
                        <option value="divorced" selected>Divorced</option>
                        @endif
                    </select>
                </div>
                <div>
                    <label for="contact_num" class="text-sm text-slate-700">Contact Number<span class="text-red-500">*</label>
                    <input type="text" name="contact_num" id="contact_num" value="{{ $resident->contact_num }}" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                </div>
                <div>
                    <label for="is_voter" class="text-sm text-slate-700">Voter</label>
                    <select name="is_voter" id="is_voter" class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                        @if ($resident->is_voter == 1)
                            <option value="1" selected>Voter</option>
                            <option value="0">Not Voter</option>
                            <option value="2">None-locale-voter</option>
                        @elseif ($resident->is_voter == 0)
                            <option value="1">Voter</option>
                            <option value="0" selected>Not Voter</option>
                            <option value="2">None-locale-voter</option>
                        @else
                            <option value="1">Voter</option>
                            <option value="0">Not Voter</option>
                            <option value="2" selected>None-locale-voter</option>
                        @endif
                    </select>
                </div>
                

                <div>
                    <label for="occupation_id" class="text-sm text-slate-700">Occupation<span class="text-red-500">*</label>
                    <select name="occupation_id" id="occupation_id" class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                        <option value="">Select Occupation</option>
                        @foreach($occupations as $occupation)
                            <option value="{{ $occupation->id }}" {{ $resident->occupation_id == $occupation->id ? 'selected' : '' }}>
                                {{ $occupation->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                
                {{-- <div>
                    <label for="occupation_id" class="text-sm text-slate-700">Occupation</label>
                    <span class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                        @foreach($resident->occupations as $occupation)
                        {{ $occupation->name }}
                        @if(!$loop->last)
                        ,
                        @endif
                        @endforeach
                    </span>
                </div> --}}
                {{-- <div>
                    <label for="household" class="text-sm text-slate-700">Household</label>
                    <div class="inline-flex items-center  p-3 text-sm leading-5 text-gray-500 border-2 rounded-md border-slate-400 bg-white w-full" @disabled(false)>
                        @if ($resident->household_id)
                        @php
                        $household = App\Models\Household::find($resident->household_id);
                        @endphp
                        @if ($household)
                        {{ $household->household_surname }}
                        @endif
                        @endif
                    </div>
                </div> --}}
                
                <div>
                    <label for="residency_type" class="text-sm text-slate-700">Residency Type<span class="text-red-500">*</label>
                    <select name="residency_type" id="residency_type" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                        @if ($resident->residency_type == 'permanent')
                        <option value="permanent" selected>Permanent Resident</option>
                        <option value="temporary">Temporary Resident</option>
                        <option value="student">Student Resident</option>
                        <option value="work">Work Resident</option>
                        @elseif($resident->residency_type == 'temporary')
                        <option value="permanent">Permanent Resident</option>
                        <option value="temporary" selected>Temporary Resident</option>
                        <option value="student">Student Resident</option>
                        <option value="work">Work Resident</option>
                        @elseif($resident->residency_type == 'student')
                        <option value="permanent">Permanent Resident</option>
                        <option value="temporary">Temporary Resident</option>
                        <option value="student" selected>Student Resident</option>
                        <option value="work">Work Resident</option>
                        @elseif($resident->residency_type == 'work')
                        <option value="permanent">Permanent Resident</option>
                        <option value="temporary">Temporary Resident</option>
                        <option value="student">Student Resident</option>
                        <option value="work" selected>Work Resident</option>
                        @endif
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="educational_attainment" class="text-sm text-slate-700">Educational Attainment<span class="text-red-500">*</label>
                    <select name="educational_attainment" id="educational_attainment" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                        @if ($resident->educational_attainment == 'no_schooling')
                        <option value="no_schooling" selected>No Schooling</option>
                        <option value="primary">Primary Education</option>
                        <option value="secondary">Secondary Education</option>
                        <option value="high_school">High School Diploma/GED</option>
                        <option value="vocational">Vocational Training</option>
                        <option value="associate">Associate's Degree</option>
                        <option value="bachelor">Bachelor's Degree</option>
                        <option value="master">Master's Degree</option>
                        <option value="doctorate">Doctorate/PhD</option>
                        @elseif ($resident->educational_attainment == 'primary')
                        <option value="no_schooling">No Schooling</option>
                        <option value="primary" selected>Primary Education</option>
                        <option value="secondary">Secondary Education</option>
                        <option value="high_school">High School Diploma/GED</option>
                        <option value="vocational">Vocational Training</option>
                        <option value="associate">Associate's Degree</option>
                        <option value="bachelor">Bachelor's Degree</option>
                        <option value="master">Master's Degree</option>
                        <option value="doctorate">Doctorate/PhD</option>
                        @elseif ($resident->educational_attainment == 'secondary')
                        <option value="no_schooling">No Schooling</option>
                        <option value="primary">Primary Education</option>
                        <option value="secondary" selected>Secondary Education</option>
                        <option value="high_school">High School Diploma/GED</option>
                        <option value="vocational">Vocational Training</option>
                        <option value="associate">Associate's Degree</option>
                        <option value="bachelor">Bachelor's Degree</option>
                        <option value="master">Master's Degree</option>
                        <option value="doctorate">Doctorate/PhD</option>
                        @elseif ($resident->educational_attainment == 'high_school')
                        <option value="no_schooling">No Schooling</option>
                        <option value="primary">Primary Education</option>
                        <option value="secondary">Secondary Education</option>
                        <option value="high_school" selected>High School Diploma/GED</option>
                        <option value="vocational">Vocational Training</option>
                        <option value="associate">Associate's Degree</option>
                        <option value="bachelor">Bachelor's Degree</option>
                        <option value="master">Master's Degree</option>
                        <option value="doctorate">Doctorate/PhD</option>
                        @elseif ($resident->educational_attainment == 'vocational')
                        <option value="no_schooling">No Schooling</option>
                        <option value="primary">Primary Education</option>
                        <option value="secondary">Secondary Education</option>
                        <option value="high_school" >High School Diploma/GED</option>
                        <option value="vocational" selected>Vocational Training</option>
                        <option value="associate">Associate's Degree</option>
                        <option value="bachelor">Bachelor's Degree</option>
                        <option value="master">Master's Degree</option>
                        <option value="doctorate">Doctorate/PhD</option>
                        @elseif ($resident->educational_attainment == 'associate')
                        <option value="no_schooling">No Schooling</option>
                        <option value="primary">Primary Education</option>
                        <option value="secondary">Secondary Education</option>
                        <option value="high_school">High School Diploma/GED</option>
                        <option value="vocational">Vocational Training</option>
                        <option value="associate" selected>Associate's Degree</option>
                        <option value="bachelor">Bachelor's Degree</option>
                        <option value="master">Master's Degree</option>
                        <option value="doctorate">Doctorate/PhD</option>
                        @elseif ($resident->educational_attainment == 'bachelor')
                        <option value="no_schooling">No Schooling</option>
                        <option value="primary">Primary Education</option>
                        <option value="secondary">Secondary Education</option>
                        <option value="high_school">High School Diploma/GED</option>
                        <option value="vocational">Vocational Training</option>
                        <option value="associate">Associate's Degree</option>
                        <option value="bachelor" selected>Bachelor's Degree</option>
                        <option value="master">Master's Degree</option>
                        <option value="doctorate">Doctorate/PhD</option>
                        @elseif ($resident->educational_attainment == 'master')
                        <option value="no_schooling">No Schooling</option>
                        <option value="primary">Primary Education</option>
                        <option value="secondary">Secondary Education</option>
                        <option value="high_school">High School Diploma/GED</option>
                        <option value="vocational">Vocational Training</option>
                        <option value="associate">Associate's Degree</option>
                        <option value="bachelor">Bachelor's Degree</option>
                        <option value="master" selected>Master's Degree</option>
                        <option value="doctorate">Doctorate/PhD</option>
                        @elseif ($resident->educational_attainment == 'doctorate')
                        <option value="no_schooling">No Schooling</option>
                        <option value="primary">Primary Education</option>
                        <option value="secondary">Secondary Education</option>
                        <option value="high_school">High School Diploma/GED</option>
                        <option value="vocational">Vocational Training</option>
                        <option value="associate">Associate's Degree</option>
                        <option value="bachelor">Bachelor's Degree</option>
                        <option value="master">Master's Degree</option>
                        <option value="doctorate" selected>Doctorate/PhD</option>
                        @endif
                    </select>
                </div>

                <div>
                    <label for="health_status" class="text-sm text-slate-700">Health Status<span class="text-red-500">*</label>
                    <input type="text" name="health_status" id="health_status" value="{{ $resident->health_status }}" list="health_status_options" rows="4" class="inline-flex items-center p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                    <datalist id="health_status_options">
                        <option value="Healthy">
                        <option value="Asthma">
                        <option value="Diabetes">
                        <option value="Hypertension">
                        <option value="Heart Disease">
                        <option value="Allergies">
                        <option value="Alzheimer's Disease">
                        <option value="Arthritis">
                        <option value="Asthma">
                        <option value="Back Pain">
                        <option value="Bronchitis">
                        <option value="Cancer">
                        <option value="Chronic Obstructive Pulmonary Disease (COPD)">
                        <option value="Common Cold">
                        <option value="Coronavirus (COVID-19)">
                        <option value="Crohn's Disease">
                        <option value="Cystic Fibrosis">
                        <option value="Dementia">
                        <option value="Depression">
                        <option value="Diabetes">
                        <option value="Eczema">
                        <option value="Epilepsy">
                        <option value="Fibromyalgia">
                        <option value="Gastroesophageal Reflux Disease (GERD)">
                        <option value="Glaucoma">
                        <option value="Gout">
                        <option value="Heart Disease">
                        <option value="Hepatitis">
                        <option value="High Blood Pressure (Hypertension)">
                        <option value="HIV/AIDS">
                        <option value="Hyperthyroidism">
                        <option value="Hypothyroidism">
                        <option value="Irritable Bowel Syndrome (IBS)">
                        <option value="Kidney Disease">
                        <option value="Liver Disease">
                        <option value="Lupus">
                        <option value="Lyme Disease">
                        <option value="Meningitis">
                        <option value="Migraine">
                        <option value="Multiple Sclerosis">
                        <option value="Obesity">
                        <option value="Osteoporosis">
                        <option value="Parkinson's Disease">
                        <option value="Peptic Ulcer">
                        <option value="Pneumonia">
                        <option value="Psoriasis">
                        <option value="Rheumatoid Arthritis">
                        <option value="Sinusitis">
                        <option value="Sleep Apnea">
                        <option value="Stroke">
                        <option value="Thyroid Disease">
                        <option value="Tuberculosis">
                        <option value="Urinary Tract Infection (UTI)">
                        <option value="Allergies">
                        <option value="Asthma">
                        <option value="Chickenpox">
                        <option value="Common Cold">
                        <option value="Croup">
                        <option value="Diabetes">
                        <option value="Ear Infection">
                        <option value="Eczema">
                        <option value="Hand, Foot, and Mouth Disease">
                        <option value="Influenza (Flu)">
                        <option value="Measles">
                        <option value="Mumps">
                        <option value="Pertussis (Whooping Cough)">
                        <option value="Pink Eye (Conjunctivitis)">
                        <option value="Pneumonia">
                        <option value="Respiratory Syncytial Virus (RSV)">
                        <option value="Roseola">
                        <option value="Rubella (German Measles)">
                        <option value="Scarlet Fever">
                        <option value="Strep Throat">
                        <option value="Tonsillitis">
                        <option value="Urinary Tract Infection (UTI)">
                        <option value="Viral Gastroenteritis (Stomach Flu)">
                        <option value="Worm Infestations">
                        <option value="Arthritis">
                        <option value="Asthma">
                        <option value="Cancer">
                        <option value="Chronic Obstructive Pulmonary Disease (COPD)">
                        <option value="Dementia">
                        <option value="Depression">
                        <option value="Diabetes">
                        <option value="Glaucoma">
                        <option value="Heart Disease">
                        <option value="High Blood Pressure (Hypertension)">
                        <option value="High Cholesterol">
                        <option value="Kidney Disease">
                        <option value="Macular Degeneration">
                        <option value="Osteoporosis">
                        <option value="Parkinson's Disease">
                        <option value="Pneumonia">
                        <option value="Prostate Problems">
                        <option value="Rheumatoid Arthritis">
                        <option value="Shingles">
                        <option value="Sleep Apnea">
                        <option value="Stroke">
                        <option value="Thyroid Disease">
                        <!-- Add more health conditions as needed -->
                    </datalist>
                </div>
                
                <div>
                    <label for="sector-number" class="text-sm text-slate-700">Sector Number<span class="text-red-500">*</label>
                    <select name="sector_id" id="sector_id" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                        <option value="">Select sector number</option>
                        <option value="1" @if ($resident->sector_id == 1) selected @endif>Sector 1</option>
                        <option value="2" @if ($resident->sector_id == 2) selected @endif>Sector 2</option>
                        <option value="3" @if ($resident->sector_id == 3) selected @endif>Sector 3</option>
                        <option value="4" @if ($resident->sector_id == 4) selected @endif>Sector 4</option>
                        <option value="5" @if ($resident->sector_id == 5) selected @endif>Sector 5</option>
                        <option value="6" @if ($resident->sector_id == 6) selected @endif>Sector 6</option>
                        <option value="7" @if ($resident->sector_id == 7) selected @endif>Sector 7</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <div>
                    <label for="avatar" class="text-sm text-slate-700">Avatar<span class="text-red-500">*</label>
                    <input  type="file"  name="avatar" id="avatar" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">
                    @if ($errors->has('avatar'))
                    <div class="invalid-feedback text-red-500">
                        {{ $errors->first('avatar') }}
                    </div>
                    @endif
                </div>
                <div class="col-span-2">
                    <label for="address" class="text-sm text-slate-700">Address<span class="text-red-500">*</label>
                    <textarea type="text" name="address" id="address" rows="1" class="inline-flex items-center  p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 w-full">{{ $resident->address }}</textarea>
                </div>

            </div>
            <h1 class="pt-3 pb-1 font-bold">Sector<span class="text-red-500">*</h1>
            <div class="grid">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <input type="hidden" name="is_labor_force" value="0">
                        <input type="checkbox" name="is_labor_force" id="is_labor_force" value="1" {{ $resident->is_labor_force ? 'checked' : '' }}>
                        <label for="is_labor_force" class="text-sm text-slate-700">Labor Force</label>
                    </div>
                    <div>
                        <input type="hidden" name="is_unemployed" value="0">
                        <input type="checkbox" name="is_unemployed" id="is_unemployed" value="1" {{ $resident->is_unemployed ? 'checked' : '' }}>
                        <label for="is_unemployed" class="text-sm text-slate-700">Unemployed</label>
                    </div>
                    <div>
                        <input type="hidden" name="is_out_of_school_youth" value="0">
                        <input type="checkbox" name="is_out_of_school_youth" id="is_out_of_school_youth" value="1" {{ $resident->is_out_of_school_youth ? 'checked' : '' }}>
                        <label for="is_out_of_school_youth" class="text-sm text-slate-700">Out-of-School Youth
                            (OSY)</label>
                    </div>
                    <div>
                        <input type="hidden" name="is_out_of_school_children" value="0">
                        <input type="checkbox" name="is_out_of_school_children" id="is_out_of_school_children" value="1" {{ $resident->is_out_of_school_children ? 'checked' : '' }}>
                        <label for="is_out_of_school_children" class="text-sm text-slate-700">Out-of-School Children
                            (OSC)</label>
                    </div>
                    <div>
                        <input type="hidden" name="is_person_with_disability" value="0">
                        <input type="checkbox" name="is_person_with_disability" id="is_person_with_disability" value="1" {{ $resident->is_person_with_disability ? 'checked' : '' }}>
                        <label for="is_person_with_disability" class="text-sm text-slate-700">Person with Disability
                            (PWD)</label>
                    </div>
                    <div>
                        <input type="hidden" name="is_overseas_filipino_worker" value="0">
                        <input type="checkbox" name="is_overseas_filipino_worker" id="is_overseas_filipino_worker" value="1" {{ $resident->is_overseas_filipino_worker ? 'checked' : '' }}>
                        <label for="is_overseas_filipino_worker" class="text-sm text-slate-700">Overseas Filipino Owrker
                            (OFW)</label>
                    </div>
                    <div>
                        <input type="hidden" name="is_solo_parent" value="0">
                        <input type="checkbox" name="is_solo_parent" id="is_solo_parent" value="1" {{ $resident->is_solo_parent ? 'checked' : '' }}>
                        <label for="is_solo_parent" class="text-sm text-slate-700">Solo Parent</label>
                    </div>
                    <div>
                        <input type="hidden" name="is_indigenous_people" value="0">
                        <input type="checkbox" name="is_indigenous_people" id="is_indigenous_people" value="1" {{ $resident->is_indigenous_people ? 'checked' : '' }}>
                        <label for="is_indigenous_people" class="text-sm text-slate-700">Indigenous People (IP)</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="w-full grid justify-items-end">
            <x-blue-button type="submit" class="items-center my-5 justify-self-end justify-center text-center px-4 py-2 w-40 h-10 bg-red-400 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">Save</x-blue-button>
        </div>
    </form>
</x-app-layout>
