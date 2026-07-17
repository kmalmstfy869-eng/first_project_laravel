@props(['title1', 'title2', 'date', 'url', 'image'])

@extends('layouts.app')
@section('content')

    <div class="search-wrap">
        <div class="overlay">
            <form action="#" class="search-form">
                <div class="container">
                    <div class="row">
                        <div class="col-md-10 col-9">
                            <input type="text" class="form-control" placeholder="Search..." />
                        </div>
                        <div class="col-md-2 col-3 text-right">
                            <div class="search_toggle toggle-wrap d-inline-block">
                                <i class="ti-close"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <section class="section-padding">
        <div class="container">
            <div class="row">

                <x-card4 title="Lifestyle" content="Managing your time In 3 easy steps" :image="asset('images/cat/cat-4.jpg')" />
                <x-card4 title="Fashion" content="The Ultimate Summer Hat Guide" :image="asset('images/cat/cat-2.jpg')" />
                <x-card4 title="Travel" content="The trip you should take this fall" :image="asset('images/cat/cat-3.jpg')" />

            </div>
        </div>
    </section>

    <section class="section-padding pt-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="subscribe-home py-4 px-4 mb-5 bg-grey">
                        <div class="form-group row align-items-center mb-0">
                            <label for="colFormLabel" class="col-form-label col-sm-12 h4 col-lg-4">Subscribe for
                                Newsletter</label>
                            <div class="col-sm-6 col-lg-3">
                                <input type="email" class="form-control mb-3 mb-lg-0" id="colFormLabel"
                                    placeholder="Full Name">
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <input type="email" class="form-control mb-3 mb-lg-0" id="colFormLabel2"
                                    placeholder="Email Address">
                            </div>
                            <div class="col-sm-2">
                                <a href="#" class="btn btn-dark">Subscribe</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6">

                            <x-card3 title1="Travel" title2="Trip to California" date="September 15, 2019"
                                :image="asset('images/fashion/img-1.jpg')" />

                            <x-card3 title1="Lifestyle" title2="Ways To Reach Goals" date="August 12, 2019"
                                :image="asset('images/fashion/img-lg-2.jpg')" />

                            <x-card3 title1="fashion" title2="Bridal beauty span" date="march 2, 2019" :image="asset('images/fashion/img-7.jpg')" />

                            <x-card3 title1="Lifestyle" title2="Beautiful Arrangement of The Workplace"
                                date="September 12, 2019" />

                        </div>


                        <div class="col-lg-6 col-md-6 col-sm-6">

                            <x-card3 title1="Explore" title2="Beautiful Arrangement of The Workplace"
                                date="September 4, 2019" :image="asset('images/fashion/img-lg-1.jpg')" />

                            <x-card3 title1="Explifestylelore" title2="Feel Like Home" date="September 15, 2019"
                                :image="asset('images/fashion/img-lg-1.jpg')" />

                            <x-card3 title1="Travel" title2="What Type of Traveller Are You?" date="September 15, 2019"
                                :image="asset('images/fashion/img-lg-4.jpg')" />

                        </div>
                    </div>

                    <div class="pagination mt-5 pt-4">
                        <ul class="list-inline">
                            <li class="list-inline-item"><a href="#" class="active">1</a></li>
                            <li class="list-inline-item"><a href="#">2</a></li>
                            <li class="list-inline-item"><a href="#">3</a></li>
                            <li class="list-inline-item"><a href="#" class="prev-posts"><i
                                        class="ti-arrow-right"></i></a></li>
                        </ul>
                    </div>
                </div>

               @include("layouts.category")

            </div>
        </div>
    </section>
@endsection
