@extends('layouts.app')
@section('title','Epson Printer Support')
@section('content')
<div class="bg-white p-6 rounded shadow">
  <h1 class="text-2xl font-bold">Epson Printer Support & Service</h1>
  <p class="mt-2">Ink replacement, driver installation, and all Epson printer troubleshooting.</p>
  <a id="callBtn" href="tel:+911234567890" class="inline-block mt-4 bg-green-600 text-white px-4 py-2 rounded">📞 Call Now — +91 12345 67890</a>
</div>
@include('partials.lead_form', ['source' => 'epson_printer'])
@endsection