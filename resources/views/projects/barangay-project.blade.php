<h5>
	<span style="text-decoration:none;background-color:orange;color:white;">{{ $project_number }}</span>
</h5>
{{-- <div style="text-align: center">
	<img src="assets/brgy-logo.png" alt="Barangay Sta. Rita Central Logo" width="50">
	<p style="background-color: aqua">Barangay Sta. Rita Central, Agoo, La Union</p>
</div> --}}
<h1 style="text-align: center">{{ $project_title }}</h1>

<p>
	<span style="font-weight: bold; text-transform: capitalize;">Project Title:</span> <span style="text-transform: capitalize;">{{$project->project->title}}</span>
</p>
<p>
	<span style="font-weight: bold; text-transform: capitalize;">Project Description:</span> <br><span style="text-transform: capitalize;">{{$project->project->description}}</span>
</p>

<p>
	<span style="font-weight: bold; text-transform: capitalize;">Project Dates: </span>{{$project->project->getStartDate()}} - {{ $project->project->getEndDate()}}
</p>

<p>
	<span style="font-weight: bold;">Date of Report: </span>{{ date('F d, Y') }}
</p>


<hr>


<h2 style="text-align: center">Project Photo Gallery</h2>

<img src="/projects/{{ $project->project->image }}" alt="{{ $project->project->title }}'s Photos">


{{-- <p style="text-align: right">
	<span style="text-decoration: underline;">{{ $captain_name }}</span><br />
	PUNONG BARANGAY
</p>

<p style="text-align: right">
	Date Issued: <br />
	<span style="text-decoration: underline;">{{ date('F d, Y') }}</span>
</p>

<p style="text-align: right">
	Witnessed by:<br />
	<span style="text-decoration: underline;">WITNESS NAME</span>
</p> --}}