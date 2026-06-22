<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/about', 'pages.about')->name('about');
Route::view('/case-studies', 'pages.case-studies')->name('case-studies');
Route::view('/solutions', 'pages.solutions')->name('solutions');
Route::view('/services', 'pages.services')->name('services');
Route::view('/blog', 'pages.blog')->name('blog');
Route::view('/contact', 'pages.contact')->name('contact');

// Platform product pages
Route::view('/platform/command-center', 'pages.platform.command-center')->name('platform.command-center');
Route::view('/platform/vibecheck', 'pages.platform.vibecheck')->name('platform.vibecheck');
Route::view('/platform/case-management', 'pages.platform.case-management')->name('platform.case-management');

// News & Insights article pages
Route::view('/news/pldt-enterprise-launch', 'pages.articles.pldt-enterprise-launch')->name('article.pldt-enterprise');
Route::view('/news/naga-city-digital-operations', 'pages.articles.naga-city')->name('article.naga-city');
Route::view('/news/aira-command-center-launch', 'pages.articles.aira-launch')->name('article.aira-launch');
Route::view('/news/decision-intelligence-launch', 'pages.articles.decision-intelligence')->name('article.decision-intelligence');
Route::view('/news/ai-company-to-watch', 'pages.articles.ai-company-watch')->name('article.ai-company-watch');
Route::view('/news/next-gen-command-center', 'pages.articles.next-gen-cc')->name('article.next-gen-cc');
Route::view('/news/turning-command-centers-intelligent', 'pages.articles.intelligent-cities')->name('article.intelligent-cities');
Route::view('/news/natural-language-ai', 'pages.articles.natural-language')->name('article.natural-language');
Route::view('/news/new-kind-of-ai-platform', 'pages.articles.new-kind-platform')->name('article.new-kind-platform');
Route::view('/news/early-momentum', 'pages.articles.early-momentum')->name('article.early-momentum');
Route::view('/news/emerges-ai-company-2026', 'pages.articles.emerges-2026')->name('article.emerges-2026');
Route::view('/news/asimovs-principles', 'pages.articles.asimovs-principles')->name('article.asimovs-principles');
Route::view('/news/beyond-smart-cities', 'pages.articles.beyond-smart-cities')->name('article.beyond-smart-cities');
