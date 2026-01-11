@extends('layouts.master')


@section('title')
    Dashboard | Home
@endsection


@section('content')
    <div class="row">
        <div class="col-xl-12">
            <div class="breadcrumb__wrapper mb-35">
                <div class="breadcrumb__inner">
                    <div class="breadcrumb__icon">
                        <i class="flaticon-home"></i>
                    </div>
                    <div class="breadcrumb__menu">
                        <nav>
                            <ul>
                                <li><span><a href="dashboard.html">Home</a></span></li>
                                <li class="active"><span>Dashboard</span></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-20">
        <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6">
            <div class="expovent__count-item mb-20">
                <div class="expovent__count-thumb include__bg transition-3" data-background="assets/img/bg/count-bg.png">
                </div>
                <div class="expovent__count-content">
                    <h3 class="expovent__count-number">1250+</h3>
                    <span class="expovent__count-text">Total Registration</span>
                </div>
                <div class="expovent__count-icon">
                    <i class="flaticon-group"></i>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6">
            <div class="expovent__count-item mb-20">
                <div class="expovent__count-thumb include__bg transition-3" data-background="assets/img/bg/count-bg.png">
                </div>
                <div class="expovent__count-content">
                    <h3 class="expovent__count-number">125+</h3>
                    <span class="expovent__count-text">Total Speakers</span>
                </div>
                <div class="expovent__count-icon">
                    <i class="flaticon-speaker"></i>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6">
            <div class="expovent__count-item mb-20">
                <div class="expovent__count-thumb include__bg transition-3" data-background="assets/img/bg/count-bg.png">
                </div>
                <div class="expovent__count-content">
                    <h3 class="expovent__count-number">35</h3>
                    <span class="expovent__count-text">New Events</span>
                </div>
                <div class="expovent__count-icon">
                    <i class="flaticon-reminder"></i>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-xl-6 col-lg-6 col-md-6">
            <div class="expovent__count-item mb-20">
                <div class="expovent__count-thumb include__bg transition-3" data-background="assets/img/bg/count-bg.png">
                </div>
                <div class="expovent__count-content">
                    <h3 class="expovent__count-number">2560+</h3>
                    <span class="expovent__count-text">Total Ticket Sold</span>
                </div>
                <div class="expovent__count-icon">
                    <i class="flaticon-ticket-1"></i>
                </div>
            </div>
        </div>
    </div>
@endsection
