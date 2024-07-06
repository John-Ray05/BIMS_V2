<x-app-layout>
    <div class="mr-11 text-right custom-sm:pt-20 custom-sm:pb-2 custom-sm1:pt-6">
        <a onclick="history.back()"><x-blue-button>Back</x-blue-button></a>
    </div>
    <div class="mx-10  bg-white p-5 border rounded-md">
        <h1 class="font-bold text-4xl text-gray-800 dark:text-gray-200 leading-tight">Add New Family Member</h1>

        <form method="POST" action="{{ route('households.store-family-member', $family) }} " class="grid grid-flow-row gap-3 pt-10">
            @csrf
            <input type="hidden" name="family_id" value="{{ $family->id }}">
            <div class="grid grid-cols-2 gap-4 bg-white border rounded-md p-5">
                <div class="form-group">
                    <div>
                        <label for="name" class="text-sm text-slate-700">Name</label>
                        <select class="form-control w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500" id="name" name="resident_id">
                            @foreach ($residents as $resident)
                                @if ($resident->familyMembers->isEmpty())
                                    <option value="{{ $resident->id }}">{{ $resident->getFullName() }}</option>
                                @endif
                            @endforeach
                        </select>
                        @if ($errors->has('name'))
                            <div class="invalid-feedback text-blue-500">
                                {{ $errors->first('name') }}
                            </div>
                        @endif
                    </div>
                </div>
            
                <div class="form-group">
                    <div>
                        <label for="position" class="text-sm text-slate-700">Position</label>
                        <select class="form-control w-full p-3 text-sm leading-5 text-black border-2 rounded-md border-slate-400 bg-white focus:ring-blue-500 focus:border-blue-500" id="position" name="position" required>
                            <option value="">Select position</option>
                            <option value="Grandfather">Grandfather</option>
                            <option value="Grandmother">Grandmother</option>
                            <option value="Father">Father</option>
                            <option value="Mother">Mother</option>
                            <option value="Child">Child</option>
                        </select>
                        @if ($errors->has('position'))
                            <div class="invalid-feedback text-blue-500">
                                {{ $errors->first('position') }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            

            <div class="text-right">
                <x-blue-button type="submit" class="btn btn-primary">Add Family Member</x-blue-button>
            </div>
        </form>
    </div>
</x-app-layout>