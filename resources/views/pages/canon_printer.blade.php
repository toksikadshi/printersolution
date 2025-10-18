@extends('layouts.app')
@section('title','Canon Printer Support')
@section('content')
<div class="bg-white p-6 rounded shadow">
  <h1 class="text-2xl font-bold">Canon Printer Help & Support</h1>
  <p class="mt-2">Troubleshooting, installation, and maintenance for all Canon printers.</p>
  <a id="callBtn" href="tel:+911234567890" class="inline-block mt-4 bg-green-600 text-white px-4 py-2 rounded">📞 Call Now — +91 12345 67890</a>
</div>
@include('partials.lead_form', ['source' => 'canon_printer'])
@endsection