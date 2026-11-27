@extends('frontend.layouts.master')

@section('content')
    
       <!-- ==================== Banner Section Start Here ==================== -->
       @include('frontend.home.sections.banner')
       <!-- ==================== Banner Section End Here ==================== -->

        <!-- ======================== category Section Start =========================== -->
        @include('frontend.home.sections.category')
        <!-- ======================== category Section End =========================== -->

        <!-- =========================== product Section Start ========================== -->
        @include('frontend.home.sections.product')
        <!-- =========================== product Section End ========================== -->

        <!-- ======================= Featured Products Start =============================== -->
        @include('frontend.home.sections.featured')
        <!-- ======================= Featured Products End =============================== -->

        <!-- ======================= Selling Products Start ========================= -->
        @include('frontend.home.sections.selling-product')
        <!-- ======================= Selling Products End ========================= -->

        <!-- ======================= To Featured Author Start =============================== -->
        @include('frontend.home.sections.feature-author')
        <!-- ======================= To Featured Author End =============================== -->

        <!-- ======================= Top performance Author Start =============================== -->
        @include('frontend.home.sections.counter')
        <!-- ======================= Top performance Author End =============================== -->

        <!-- ======================= Become seller section start ==================== -->
        @include('frontend.home.sections.become-seller')
        <!-- ======================= Become seller section End ==================== -->
         @endsection