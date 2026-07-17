@props(['title', 'date', 'url', 'image'])
@extends('layouts.app')

@section('content')
    <section class="slider mt-4">
        <div class="container-fluid">
            <div class="row no-gutters">
                <div class="col-lg-12 col-sm-12 col-md-12 slider-wrap">

                    <x-card1 title="Lifestyle" date="January 2, 2019" :url="route('blog') "
                        :image=" asset('images/slider/slider1.jpg') ">
                        Tips for Taking a Long-term Trip
                    </x-card1>

                    <x-card1 title="Travel" date="September 15, 2019" :url=" route('blog') "
                    :image=" asset('images/slider/slider2.jpg') ">
                        Trip to California
                    </x-card1>

                    <x-card1 title="weekends" date="June 12, 2019" :url=" route('blog') "
                        :image="asset('images/slider/slider3.jpg') ">
                        Our Favorite Weekend Getaways
                    </x-card1>

                    <x-card1 title="Travel" date="September 15, 2019" :url="route('blog') "
                        :image="asset('images/slider/slider2.jpg')">
                        Trip to California
                    </x-card1>

                    <x-card1 title="Travel" date="September 15, 2019" :url="route('blog')"
                        :image="asset('images/slider/slider3.jpg')">
                        Trip to California
                    </x-card1>

                </div>
            </div>
        </div>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="row">


                        <x-card2 title="Explore" date="June 15, 2019" :url=" route('blog')" :image="asset('images/news/f1.jpg')">
                            The best place to explore to enjoy
                        </x-card2>

                        <x-card2 title="Lifestyle" date="September 15, 2019" :url=" route('blog') " :image="asset('images/news/f2.jpg')">>
                            How to Make list for travelling alone
                        </x-card2>

                        <x-card2 title="Food" date="September 15, 2019" :url="route('blog') " :image="asset('images/news/f3.jpg')">>
                            5 ingredient cilantro vinaigrette
                        </x-card2>

                        <x-card2 title="Explore" date="March 20, 2019" :url="route('blog')" :image="asset('images/news/f4.jpg')">>
                            A Simple Way to Feel Like Home When You Travel
                        </x-card2>

                        <x-card2 title="Experience" date="September 15, 2019" :url="route('blog') " :image="asset('images/news/f5.jpg')">>
                            What Type of Traveller Are You?
                        </x-card2>

                        <x-card2 title="Travel" date="July 10, 2019" :url="route('blog') " :image="asset('images/news/f6.jpg')">>
                            A Road Trip Review of the 2018
                        </x-card2>

                        <x-card2 title="music" date="September 15, 2019" :url="route('blog')" :image="asset('images/news/f7.jpg')">>
                            Portugal’s Sunset summer vission
                        </x-card2>

                        <x-card2 title="beauty" date="March 12, 2019" :url="route('blog') " :image="asset('images/news/f8.jpg')">>
                           The best soft Tropical Getaway
                        </x-card2>

                        <x-card2 title="Travel" date="April 19, 2019" :url="route('blog') " :image="asset('images/news/f9.jpg')">>
                           Memoriable Paris Girls Trip
                        </x-card2>

                        <x-card2 title="Experience" date="February 15, 2019" :url="route('blog') " :image="asset('images/news/f10.jpg')">>
                           How to Plan your Trip the Right Way
                        </x-card2>

                        <x-card2 title="Travel" date="August 15, 2019" :url="route('blog') " :image="asset('images/news/f11.jpg')">>
                          8 Powerful Ways to Add Vibrant Colour to Your Life
                        </x-card2>

                        <x-card2 title="Lifestyle" date="October 2, 2019" :url="route('blog') " :image="asset('images/news/f11.jpg')">>
                        The best to-do list to help boost your productivity
                        </x-card2>



                <div class="m-auto">
                    <div class="pagination mt-5 pt-4">
                        <ul class="list-inline ">
                            <li class="list-inline-item"><a href="#" class="active">1</a></li>
                            <li class="list-inline-item"><a href="#">2</a></li>
                            <li class="list-inline-item"><a href="#">3</a></li>
                            <li class="list-inline-item"><a href="#" class="prev-posts"><i
                                        class="ti-arrow-right"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('extrafooter')
    <section class="footer-2 section-padding gray-bg pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="subscribe-footer text-center">
                        <div class="form-group mb-0">
                            <h2 class="mb-3">Subscribe Newsletter</h2>
                            <p class="mb-4">Subscribe my Newsletter for new blog posts , tips and info.
                            <p>
                            <div class="form-group form-row align-items-center mb-0">
                                <div class="col-sm-9">
                                    <input type="email" class="form-control" placeholder="Email Address">
                                </div>
                                <div class="col-sm-3">
                                    <a href="#" class="btn btn-dark ">Subscribe</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endsection
