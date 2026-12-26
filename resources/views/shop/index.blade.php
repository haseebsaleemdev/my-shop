@extends('layouts.shop')
@section('title', 'Shop')

@section('content')
<div class="container" style="padding-top:16px;padding-bottom:32px;">
    <livewire:product-catalog
        :initial-category="$initialCategory"
        :initial-sale="$initialSale"
        :initial-search="$initialSearch"
    />
</div>
@endsection
