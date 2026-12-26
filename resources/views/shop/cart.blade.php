@extends('layouts.shop')
@section('title', 'Shopping Bag')

@section('content')
<div class="container">
    <h1 class="section-title" style="padding-top:18px;font-size:26px;">Shopping Bag</h1>
    <livewire:shopping-cart />
</div>
@endsection
