@extends('master')
@section('title', 'Vendor Recommendations')
@section('content')
    <div>
        <p>
            <span>Step 3 of 5</span>
            <span>•</span>
            Vendor Recommendations
        </p>
        <div>
            <h1>Recommended Printing Vendors</h1>
            <span>
                {{ count($vendors) }} vendors matched to your spec
            </span>
        </div>
        <section>
            <div>
                <div>
                    <h2>{{$spec['name']}}</h2>
                    <span>{{$spec['code']}}</span>
                    <span>{{$spec['color']}}</span>
                </div>
                <p>
                    Target Batch: {{ $spec['quantity'] }} pcs
                    • Fabric: {{ $spec['fabric'] }}
                    • Print: {{ $spec['print'] }}
                </p>
            </div>
            <a href="{{ route('vendor-details') }}">Edit Spec</a>
        </section>
    </div>
@endsection