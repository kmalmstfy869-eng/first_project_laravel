@extends('layouts.app');

@section('content')
    <div class="header-logo py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center">
                    <a class="navbar-brand d-none d-lg-block" href="index-3.html"><img src="images/logo.png" alt=""
                            class="img-fluid"></a>
                </div>
            </div>
        </div>
    </div>
    <section class="section-padding pt-4">
        <div class="container">

            <div class="row">
                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                    <article class="post-grid mb-5">
                        <a class="post-thumb mb-4 d-block" href="{{ route('blog') }}">
                            <img src="images/fashion/bg-fashion.jpg" alt="" class="img-fluid w-100">
                        </a>
                        <span class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">Lifestyle</span>
                        <h2 class="mb-1 mt-2 post-title"><a href="{{ route('blog') }}">Ultimate Summer Hat Guide</a></h2>

                        <div class="post-content mt-4">
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Optio iusto debitis repellat ab
                                nostrum veritatis sequi harum delectus, explicabo suscipit incidunt, sunt veniam animi
                                inventore. Sint fuga, laborum numquam eius!</p>

                        </div>
                    </article>


                    <div class="row">
                        <div class="col-lg-6">
                            <article class="post-grid mb-5">
                                <a class="post-thumb mb-4 d-block" href="{{ route('blog') }}">
                                    <img src="images/fashion/img-1.jpg" alt="" class="img-fluid">
                                </a>
                                <span
                                    class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">Travel</span>
                                <h3 class="post-title mb-1 mt-2"><a href="{{ route('blog') }}">Trip to California</a></h3>

                                <div class="post-content mt-4">
                                    <p>Quisque hendrerit lobortis faucibus. Fusce quis dignissim nunc, eget scelerisque
                                        lectus. Nunc id eros vel ante consequat laoreet non et mauris.</p>
                                </div>
                            </article>
                        </div>

                        <div class="col-lg-6">
                            <article class="post-grid mb-5">
                                <a class="post-thumb mb-4 d-block" href="{{ route('blog') }}">
                                    <img src="images/fashion/img-3.jpg" alt="" class="img-fluid">
                                </a>
                                <span
                                    class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">Explore</span>
                                <h3 class="post-title mb-1 mt-2"><a href="{{ route('blog') }}">Ways To Reach Goals</a></h3>

                                <div class="post-content mt-4">
                                    <p>Quisque hendrerit lobortis faucibus. Fusce quis dignissim nunc, eget scelerisque
                                        lectus. Nunc id eros vel ante consequat laoreet non et mauris.</p>
                                </div>
                            </article>
                        </div>

                        <div class="col-lg-6">
                            <article class="post-grid mb-5">
                                <a class="post-thumb mb-4 d-block" href="{{ route('blog') }}">
                                    <img src="images/fashion/img-2.jpg" alt="" class="img-fluid">
                                </a>
                                <span
                                    class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">Experience</span>
                                <h3 class="post-title mb-1 mt-2"><a href="{{ route('blog') }}">Lets explore more</a></h3>

                                <div class="post-content mt-4">
                                    <p>Quisque hendrerit lobortis faucibus. Fusce quis dignissim nunc, eget scelerisque
                                        lectus. Nunc id eros vel ante consequat laoreet non et mauris.</p>
                                </div>
                            </article>
                        </div>

                        <div class="col-lg-6">
                            <article class="post-grid mb-5">
                                <a class="post-thumb mb-4 d-block" href="{{ route('blog') }}">
                                    <img src="images/fashion/img-4.jpg" alt="" class="img-fluid">
                                </a>
                                <span
                                    class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">Travel</span>
                                <h3 class="post-title mb-1 mt-2"><a href="{{ route('blog') }}">Feel Like Home</a></h3>

                                <div class="post-content mt-4">
                                    <p>Quisque hendrerit lobortis faucibus. Fusce quis dignissim nunc, eget scelerisque
                                        lectus. Nunc id eros vel ante consequat laoreet non et mauris.</p>
                                </div>
                            </article>
                        </div>
                    </div>

                    <article class="post-grid mb-5">
                        <a class="post-thumb mb-4 d-block" href="{{ route('blog') }}">
                            <img src="images/fashion/img-5.jpg" alt="" class="img-fluid w-100">
                        </a>
                        <span class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">Lifestyle</span>
                        <h3 class="mb-1 mt-2 post-title"><a href="{{ route('blog') }}">Manage your time in easy steps</a></h3>

                        <div class="post-content mt-4">
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Optio iusto debitis repellat ab
                                nostrum veritatis sequi harum delectus, explicabo suscipit incidunt, sunt veniam animi
                                inventore. Sint fuga, laborum numquam eius!</p>
                        </div>
                    </article>

                    <div class="row">
                        <div class="col-lg-6">
                            <article class="post-grid mb-5">
                                <a class="post-thumb mb-4 d-block" href="{{ route('blog') }}">
                                    <img src="images/fashion/img-6.jpg" alt="" class="img-fluid">
                                </a>

                                <span
                                    class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">Fashion</span>
                                <h3 class="post-title mb-1 mt-2"><a href="{{ route('blog') }}">Best Bridal shower Tips</a></h3>

                                <div class="post-content mt-4">
                                    <p>Quisque hendrerit lobortis faucibus. Fusce quis dignissim nunc, eget scelerisque
                                        lectus. Nunc id eros vel ante consequat laoreet non et mauris.</p>
                                </div>
                            </article>
                        </div>

                        <div class="col-lg-6">
                            <article class="post-grid mb-5">
                                <a class="post-thumb mb-4 d-block" href="{{ route('blog') }}">
                                    <img src="images/fashion/img-2.jpg" alt="" class="img-fluid">
                                </a>

                                <span
                                    class="font-sm text-color letter-spacing text-uppercase post-meta font-extra">lifestyle</span>
                                <h3 class="post-title mb-1 mt-2"><a href="{{ route('blog') }}">8 Powerful Ways to Add Vibrant
                                        Colour to Your Life</a></h3>

                                <div class="post-content mt-4">
                                    <p>Quisque hendrerit lobortis faucibus. Fusce quis dignissim nunc, eget scelerisque
                                        lectus. Nunc id eros vel ante consequat laoreet non et mauris.</p>
                                </div>
                            </article>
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
