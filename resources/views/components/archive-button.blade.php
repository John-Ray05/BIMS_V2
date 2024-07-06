<form action="{{ route('residents.archive', $residentId) }}" method="POST" onsubmit="return confirm('Are you sure you want to archive this resident?');" class="inline-block">
    @csrf
    <x-red-button type="submit">Archive</x-red-button>
</form>