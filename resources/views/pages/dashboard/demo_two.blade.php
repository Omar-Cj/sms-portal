@section('title',$title)
@section('description',$description)
@extends('layout.app')
@section('content')
<div class="demo2 mb-25 t-thead-bg">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-main">
                    <h4 class="text-capitalize breadcrumb-title">SMS Portal Dashboard</h4>
                    <div class="breadcrumb-action justify-content-center flex-wrap">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#"><i class="uil uil-estate"></i>Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">SMS Portal Overview</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
            
            <!-- SMS Portal Key Metrics -->
            @include('components.dashboard.sms_portal.key_metrics')
            
            <!-- Recent Messages and Quick Send -->
            <div class="col-12">
                <div class="row">
                    <div class="col-xxl-8 col-lg-7 mb-25">
                        @include('components.dashboard.sms_portal.recent_messages')
                    </div>
                    <div class="col-xxl-4 col-lg-5 mb-25">
                        @include('components.dashboard.sms_portal.quick_send')
                    </div>
                </div>
            </div>
            
            <!-- Usage Analytics and Account Info -->
            <div class="col-12">
                <div class="row">
                    <div class="col-xxl-6 col-lg-6 mb-25">
                        @include('components.dashboard.sms_portal.usage_chart')
                    </div>
                    <div class="col-xxl-6 col-lg-6 mb-25">
                        @include('components.dashboard.sms_portal.account_balance')
                    </div>
                </div>
            </div>
            
            <!-- Additional SMS Portal Widgets -->
            <div class="col-12">
                <div class="row">
                    <div class="col-xxl-4 col-lg-6 mb-25">
                        @include('components.dashboard.sms_portal.delivery_breakdown')
                    </div>
                    <div class="col-xxl-4 col-lg-6 mb-25">
                        @include('components.dashboard.sms_portal.top_destinations')
                    </div>
                    <div class="col-xxl-4 col-lg-12 mb-25">
                        @include('components.dashboard.sms_portal.api_status')
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection