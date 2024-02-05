<h5>
	<span style="text-decoration:none;background-color:orange;color:white;">{{ $certificate_number }}</span>
</h5>

{{-- <img src="{{ asset('assets/brgy-logo.png') }}" alt="Barangay Sta. Rita Central Logo" width="70">

<img src="{{ asset('assets/Agoo.png') }}" alt="Agoo, La Union Logo" width="70"> --}}

<h1 style="text-align: center">{{ $certificate_title }}</h1>

<p>
	This is to certify that Mr./Ms. {{ $requestor->certificate->requestor_name }}, a resident of {{ $requestor->certificate->resident->address }}, for {{ $requestor->certificate->years_of_residency }} year/s, is requesting a <span style="text-transform:capitalize;">{{ $certificate_title }}</span> with the purpose of {{ $requestor->certificate->purpose }}.
	</p>

<p>
I further certify that the holder/bearer was informed of his/her rights, including the duties and responsibilities accorded by [R.A. NNNN].
</p>

<p>
Signed this {{ date('F d, Y') }}, in the Barangay Hall of Sta. Rita Central, Agoo, La Union.
</p>

<p>
This certification is valid for (1) one year from the date of issuance.
</p>

<p style="text-align: right">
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
</p>