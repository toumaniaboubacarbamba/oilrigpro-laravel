@extends('layouts.app')

@section('title', '404: This page could not be found.')

@section('content')
<div class="error-page">
    <div class="error-page-inner">
        <h1 class="next-error-h1">404</h1>
        <div class="next-error-message">
            <h2>Cette page est introuvable.</h2>
        </div>
    </div>
</div>
@endsection

<style>
    body {
        color: #000;
        background: #fff;
        margin: 0
    }

    .next-error-h1 {
        border-right: 1px solid rgba(0, 0, 0, .3)
    }

    @media (prefers-color-scheme:dark) {
        body {
            color: #fff;
            background: #000
        }

        .next-error-h1 {
            border-right: 1px solid rgba(255, 255, 255, .3)
        }
    }

    .error-page {
        font-family: system-ui, "Segoe UI", Roboto, Helvetica, Arial, sans-serif, "Apple Color Emoji", "Segoe UI Emoji";
        height: 100vh;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center
    }

    .error-page-inner {
        display: inline-block;
        margin: 0 20px 0 0;
        padding: 0 23px 0 0;
        font-size: 24px;
        font-weight: 500;
        vertical-align: top;
        line-height: 49px
    }

    .next-error-message {
        font-size: 14px;
        font-weight: 400;
        line-height: 49px;
        margin: 0
    }
</style>
