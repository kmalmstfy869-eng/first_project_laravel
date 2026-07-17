<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return view('home.index')->with("flage",true);
});


Route::get('/home1', function () {
    return view('home.index')->with("flage",true);
})->name("home1");

Route::get('/home2', function () {
    return view('home.index2')->with("flage",true);
})->name("home2");

Route::get('/home3', function () {
    return view('home.index3')->with("flage",true);
})->name("home3");

Route::get('/home4', function () {
    return view('home.index4')->with("flage");
})->name("home4");

Route::get('/home5', function () {
    return view('home.index5')->with("flage");
})->name("home5");

Route::get('/home6', function () {
    return view('home.index6')->with("flage");
})->name("home6");


Route::view('/blog','blogs.blog-single')->name("blog");

Route::view('/blog/standard-fullwidth','blogs.standard-fullwidth')->name("blog.standard-fullwidth");
Route::view('/blog/standard-left-sidebar','blogs.standard-left-sidebar')->name("blog.standard-left-sidebar");
Route::view('/blog/standard-right-sidebar','blogs.standard-right-sidebar')->name("blog.standard-right-sidebar");

Route::view('/about','home.about')->name("about");
Route::view('/contact','home.contact')->name("contact");
Route::view('/fashion','home.fashion')->name("fashion");

Route::view('/posts/video','posts.post-video')->name("video");
Route::view('/posts/image','posts.post-image')->name("image");
Route::view('/posts/audio','posts.post-audio')->name("audio");
Route::view('/posts/link','posts.post-link')->name("link");
Route::view('/posts/gallery','posts.post-gallery')->name("gallery");
