<x-app-layout>
    {{-- Header or Page Title --}}
    <x-slot name="header">
        <h1 class="font-bold text-4xl text-gray-800 leading-tight pb-6">
            {{ __('Edit Complaint Information') }}
        </h1>
        <div class="text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
            <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
        </div>
    </x-slot>
    @auth
    <form method="POST" action="{{ route('complaints.update', $complaint) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-5 text-right">
            <x-blue-button type="submit">Save</x-blue-button>
        </div>
        <div class="grid grid-cols-1 bg-white p-5 border rounded-md">
            <div class="m-5">
                <label for="title">Title:</label>
                <x-input type="text" id="title" name="title" value="{{ old('title', $complaint->title) }}" required></x-input>
            </div>
            {{-- <div class="form-group m-5">
                <label for="type_of_complaint">Type of Complaint:</label>
                <select name="type_of_complaint" id="type_of_complaint" class="form-control w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500" required>
                    @foreach($type_of_complaints as $type)
                    <option value="{{ $type }}" {{ old('type_of_complaint', $complaint->type_of_complaint) == $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
                @if ($errors->has('type_of_complaint'))
                <div class="invalid-feedback text-blue-500">
                    {{ $errors->first('type_of_complaint') }}
                </div>
                @endif
            </div> --}}
            <div class="form-group m-5">
                <label for="type_of_complaint">Type of Complaint:</label>
                <select name="type_of_complaint" id="type_of_complaint" class="form-control w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500" required>
                    <option value="" disabled selected>Select Type of Complaint</option>
                    <option value="Illegal Drugs">Illegal Drugs</option>
                    <option value="Illegal Gambling">Illegal Gambling</option>
                    <option value="Loose/Illegal Possession of Firearms">Loose/Illegal Possession of Firearms</option>
                    <option value="Violation of Municipal Ord. #24 of 1997">Violation of Municipal Ord. #24 of 1997</option>
                    <option value="Carnapping">Carnapping</option>
                    <option value="Illegal Fishing">Illegal Fishing</option>
                    <option value="Illegal Logging">Illegal Logging</option>
                    <option value="Cattle Rustling">Cattle Rustling</option>
                    <option value="Unjust Vexation">Unjust Vexation</option>
                    <option value="Concealing True Name">Concealing True Name</option>
                    <option value="Vagrancy">Vagrancy</option>
                    <option value="Falsification of Public Document">Falsification of Public Document</option>
                    <option value="R.A. 9239 (Optical Media Act of 2003)">R.A. 9239 (Optical Media Act of 2003)</option>
                    <option value="B.P. 22 (The Anti-bouncing Check Law)">B.P. 22 (The Anti-bouncing Check Law)</option>
                    <option value="Attempted Homicide">Attempted Homicide</option>
                    <option value="Swindling">Swindling</option>
                    <option value="Scattering">Scattering</option>
                    <option value="Coercion">Coercion</option>
                    <option value="Violation of R.A. 7832 (Anti-Electricity Pilferage Law)">Violation of R.A. 7832 (Anti-Electricity Pilferage Law)</option>
                    <option value="Acts of Lasciviousness">Acts of Lasciviousness</option>
                    <option value="Violation of R.A. 8484 (Illegal Possession of Access Service)">Violation of R.A. 8484 (Illegal Possession of Access Service)</option>
                    <option value="Usurpation of Authority">Usurpation of Authority</option>
                    <option value="Obstruction of Justice">Obstruction of Justice</option>
                    <option value="B.P. 6 (Illegal Possession of Bladed, Pointed, Blunt Weapons)">B.P. 6 (Illegal Possession of Bladed, Pointed, Blunt Weapons)</option>
                    <option value="Slight Illegal Detention">Slight Illegal Detention</option>
                    <option value="Attempted Rape">Attempted Rape</option>
                    <option value="Physical Injuries">Physical Injuries</option>
                    <option value="Threats">Threats</option>
                    <option value="Concubinage">Concubinage</option>
                    <option value="RA 9208 (Anti-Trafficking in Persons Act of 2003)">RA 9208 (Anti-Trafficking in Persons Act of 2003)</option>
                    <option value="Sexual Harassment">Sexual Harassment</option>
                    <option value="Abduction/Kidnapping">Abduction/Kidnapping</option>
                    <option value="Seduction">Seduction</option>
                    <option value="Incestuous Rape">Incestuous Rape</option>
                    <option value="Harassment">Harassment</option>
                    <option value="Trespassing">Trespassing</option>
                    <option value="Robbery">Robbery</option>
                    <option value="Theft">Theft</option>
                    <option value="Burglary">Burglary</option>
                    <option value="Cybercrime">Cybercrime</option>
                    <option value="Embezzlement">Embezzlement</option>
                    <option value="Forgery">Forgery</option>
                    <option value="Fraud">Fraud</option>
                    <option value="Human Trafficking">Human Trafficking</option>
                    <option value="Illegal Recruitment">Illegal Recruitment</option>
                    <option value="Labor Law Violations">Labor Law Violations</option>
                    <option value="Libel">Libel</option>
                    <option value="Money Laundering">Money Laundering</option>
                    <option value="Murder">Murder</option>
                    <option value="Plunder">Plunder</option>
                    <option value="Rape">Rape</option>
                    <option value="Slander">Slander</option>
                    <option value="Smuggling">Smuggling</option>
                    <option value="Tax Evasion">Tax Evasion</option>
                    <option value="Terrorism">Terrorism</option>
                    <option value="Vandalism">Vandalism</option>
                    <option value="Vehicular Accident">Vehicular Accident</option>
                    <option value="Domestic Violence">Domestic Violence</option>
                    <option value="Child Abuse">Child Abuse</option>
                    <option value="Elder Abuse">Elder Abuse</option>
                    <option value="Animal Cruelty">Animal Cruelty</option>
                    <option value="Violation of Environmental Laws">Violation of Environmental Laws</option>
                    <option value="Noise Pollution">Noise Pollution</option>
                    <option value="Littering">Littering</option>
                    <option value="Public Intoxication">Public Intoxication</option>
                    <option value="Public Scandal">Public Scandal</option>
                    <option value="Jaywalking">Jaywalking</option>
                    <option value="Unlicensed Operation of Business">Unlicensed Operation of Business</option>
                    <option value="Violation of Building Codes">Violation of Building Codes</option>
                    <option value="Illegal Parking">Illegal Parking</option>
                    <option value="Traffic Violations">Traffic Violations</option>
                    <option value="Overloading">Overloading</option>
                    <option value="Speeding">Speeding</option>
                    <option value="Reckless Driving">Reckless Driving</option>
                    <option value="Driving Under the Influence">Driving Under the Influence</option>
                    <option value="Hit and Run">Hit and Run</option>
                    <option value="Illegal Street Vendors">Illegal Street Vendors</option>
                    <option value="Unauthorized Street Performers">Unauthorized Street Performers</option>
                    <option value="Curfew Violation">Curfew Violation</option>
                    <option value="Violation of Anti-Smoking Ordinance">Violation of Anti-Smoking Ordinance</option>
                    <option value="Prostitution">Prostitution</option>
                    <option value="Panhandling">Panhandling</option>
                    <option value="Disorderly Conduct">Disorderly Conduct</option>
                    <option value="Rioting">Rioting</option>
                    <option value="Illegal Demonstration">Illegal Demonstration</option>
                    <option value="Sedition">Sedition</option>
                    <option value="Subversion">Subversion</option>
                    <option value="Rebellion">Rebellion</option>
                    <option value="Insurrection">Insurrection</option>
                    <option value="Sabotage">Sabotage</option>
                    <option value="Obstruction of Public Way">Obstruction of Public Way</option>
                    <option value="Illegal Possession of Explosives">Illegal Possession of Explosives</option>
                    <option value="Possession of Illegal Drugs">Possession of Illegal Drugs</option>
                    <option value="Possession of Drug Paraphernalia">Possession of Drug Paraphernalia</option>
                    <option value="Public Health Violations">Public Health Violations</option>
                    <option value="Quarantine Violations">Quarantine Violations</option>
                    <option value="Child Labor">Child Labor</option>
                    <option value="Illegal Mining">Illegal Mining</option>
                    <option value="Squatting">Squatting</option>
                    <option value="Illegal Occupation of Property">Illegal Occupation of Property</option>
                    <option value="Unauthorized Construction">Unauthorized Construction</option>
                    <option value="Illegal Discharge of Firearms">Illegal Discharge of Firearms</option>
                    <option value="Gunrunning">Gunrunning</option>
                    <option value="Reckless Imprudence">Reckless Imprudence</option>
                    <option value="Public Nuisance">Public Nuisance</option>
                    <option value="Violation of Anti-Bullying Act">Violation of Anti-Bullying Act</option>
                    <option value="Violation of Data Privacy Act">Violation of Data Privacy Act</option>
                    <option value="Violation of Cybercrime Prevention Act">Violation of Cybercrime Prevention Act</option>
                    <option value="Illegal Cyber Activities">Illegal Cyber Activities</option>
                    <option value="Fake News Dissemination">Fake News Dissemination</option>
                    <option value="Unauthorized Publication">Unauthorized Publication</option>
                </select>
                
            </div>

            <div class="grid grid-cols-2">
                <div>
                    <div class="form-group m-5">
                        <label for="complainant">Complainant Name:</label>
                        <input list="residents" value="{{ $complaint->complainant }}" name="complainant" id="complainant" class="form-control w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500" required>
                        <datalist id="residents">
                            <option value="" disabled>Select a Resident</option>
                            @foreach ($residents as $resident)
                            <option value="{{ $resident->getFullName() }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div class="form-group m-5">
                        <label for="complainant_address">Complainant Address:</label>
                        <x-input type="text" value="{{ old('complainant_address', $complaint->complainant_address) }}" class="form-control {{ $errors->has('complainant_address') ? 'is-invalid' : '' }}" id="complainant_address" name="complainant_address" required></x-input>
                        @if ($errors->has('complainant_address'))
                        <div class="invalid-feedback text-blue-500">
                            {{ $errors->first('complainant_address') }}
                        </div>
                        @endif
                    </div>
                </div>
                <div>
                    <div class="form-group m-5">
                        <label for="assailant_id">Assailant Name:</label>
                        <input list="residents" value="{{ $complaint->assailant }}" name="assailant" id="assailant" class="form-control w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500" required>
                        <datalist id="residents">
                            <option value="" disabled>Select a Resident</option>
                            @foreach ($residents as $resident)
                            <option value="{{ $resident->getFullName() }}"></option>
                            @endforeach
                        </datalist>
                    </div>

                    <div class="form-group m-5">
                        <label for="assailant_address">Assailant Address:</label>
                        <x-input type="text" value="{{ old('assailant_address', $complaint->assailant_address) }}" class="form-control {{ $errors->has('assailant_address') ? 'is-invalid' : '' }}" id="assailant_address" name="assailant_address" required></x-input>
                        @if ($errors->has('assailant_address'))
                        <div class="invalid-feedback text-blue-500">
                            {{ $errors->first('assailant_address') }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1">

                <div class="form-group m-5">
                    <label for="incident_location">Location of Incident/Complaint:</label>
                    <x-input type="text" value="{{ old('incident_location', $complaint->incident_location) }}" class="form-control {{ $errors->has('incident_location') ? 'is-invalid' : '' }}" id="incident_location" name="incident_location" required></x-input>
                    @if ($errors->has('incident_location'))
                    <div class="invalid-feedback text-blue-500">
                        {{ $errors->first('incident_location') }}
                    </div>
                    @endif
                </div>
            </div>
    
            <div class="grid grid-cols-2">
                <div class="form-group m-5">
                    <label for="report_description">Report Description:</label>
                    <textarea class="w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 form-control {{ $errors->has('report_description') ? 'is-invalid' : '' }}" id="report_description" name="report_description" required>{{ old('report_description', $complaint->report_description) }}</textarea>
                    @if ($errors->has('report_description'))
                    <div class="invalid-feedback text-blue-500">
                        {{ $errors->first('report_description') }}
                    </div>
                    @endif
                </div>
    
                <div class="form-group m-5">
                    <label for="action_taken">Action Taken:</label>
                    <textarea class="w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500 form-control {{ $errors->has('action_taken') ? 'is-invalid' : '' }}" id="action_taken" name="action_taken" required>{{ old('action_taken', $complaint->action_taken) }}</textarea>
                    @if ($errors->has('action_taken'))
                    <div class="invalid-feedback text-blue-500">
                        {{ $errors->first('action_taken') }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="grid grid-cols-1">
            <div class="form-group m-5">
                <img src="{{ asset('complaints/' . $complaint->complaint_photo) }}" class="p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500" alt="Complaint Photo" width="400px" height="400px">
            </div>
            <div class="form-group m-5">
                <label for="complaint_photo" class="text-lg font-bold">Upload complaint photo:</label>
                <input type="file" name="complaint_photo" id="complaint_photo" class="inline-flex items-center my-1 p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500">
                @if ($errors->has('complaint_photo'))
                <div class="invalid-feedback text-blue-500">
                    {{ $errors->first('complaint_photo') }}
                </div>
                @endif
            </div>
        </div>
    </form>
    @endauth

</x-app-layout>