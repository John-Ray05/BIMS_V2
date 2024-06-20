<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .certificate {
            text-align: center;
            margin-top: 50px;
        }
        .content {
            margin-left: 100px;
            margin-right: 100px;
            text-align: left;
        }
        .footer {
            text-align: right;
            margin-right: 100px;
        }
        .signature {
            text-align: right;
            margin-top: 50px;
            margin-right: 100px;
        }
        .underline {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="certificate">
    <h5>
        <span style="text-decoration:none;background-color:orange;color:white;">{{ $certificate_number }}</span>
    </h5>

    <h1 style="text-align: center">{{ $certificate_title }}</h1>
</div>

<div class="content">
    <p>TO WHOM IT MAY CONCERN:</p>

    <p>
        This is to certify that {{ $requestor->certificate->requestor_name }},
        a bonafide resident of ___________________________________,
        Barangay Bodega, Floridablanca, Pampanga, and belongs to the most indigent families in the Barangay Bodega, Floridablanca, Pampanga.
    </p>

    <p>
        This certification is being issued upon the request of the above-mentioned person for __________________________________.
    </p>

    <p>
        Issued this _____ day of ______________, at the Barangay Hall Bodega Floridablanca, Pampanga.
    </p>
</div>

<div class="footer">
    <p>
        Approved By:<br />
        <span class="underline">{{ $captain_name }}</span><br />
        Barangay Captain
    </p>

    <p>
        Date Issued: <br />
        <span class="underline">{{ date('F d, Y') }}</span>
    </p>

    <p>
        Witnessed by:<br />
        <span class="underline">WITNESS NAME</span>
    </p>
</div>

</body>
</html>
