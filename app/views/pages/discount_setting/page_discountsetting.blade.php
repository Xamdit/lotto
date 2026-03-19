@extends('layouts.main_layout')

@section('content')
    <h1 class="h3 mb-3">{{ $title }}</h1>

    <form action="{{ base_url('discount_setting') }}" method="POST">
        <input type="hidden" name="{{ $csrf['name'] }}" value="{{ $csrf['hash'] }}" />
        @include('/pages/discount_setting/_discount_setting', [
            'data' => $dataDiscount,
        ])
    </form>
@endsection
