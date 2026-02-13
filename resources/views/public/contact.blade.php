@extends('layouts.portal')

@section('title', __('portal.contact.title'))
@section('meta_description', __('portal.contact.meta'))

@section('content')
    <section class="section">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 space-y-8">
            <x-breadcrumb :items="[
                ['label' => __('portal.nav.home'), 'url' => route('home')],
                ['label' => __('portal.contact.title')],
            ]" />

            <div class="space-y-3">
                <h1 class="text-3xl sm:text-4xl font-display text-slate-900">{{ __('portal.contact.heading') }}</h1>
                <p class="text-base text-slate-700">{{ __('portal.contact.lead') }}</p>
            </div>

            <div class="grid gap-8 lg:grid-cols-[2fr,1fr]">
                <div class="card">
                    @if (session('status'))
                        <div class="alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="mt-4 space-y-4">
                        @csrf
                        <div>
                            <label class="label" for="name">{{ __('portal.contact.form.name') }}</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required class="input @error('name') input-error @enderror">
                            @error('name')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="label" for="email">{{ __('portal.contact.form.email') }}</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="input @error('email') input-error @enderror">
                            @error('email')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="label" for="organization">{{ __('portal.contact.form.organization') }}</label>
                            <input id="organization" name="organization" type="text" value="{{ old('organization') }}" class="input @error('organization') input-error @enderror">
                            @error('organization')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="label" for="subject">{{ __('portal.contact.form.subject') }}</label>
                            <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required class="input @error('subject') input-error @enderror">
                            @error('subject')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="label" for="message">{{ __('portal.contact.form.message') }}</label>
                            <textarea id="message" name="message" rows="5" required class="input @error('message') input-error @enderror">{{ old('message') }}</textarea>
                            @error('message')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div class="flex items-start gap-2">
                            <input id="consent" name="consent" type="checkbox" value="1" required class="mt-1">
                            <label for="consent" class="text-xs text-slate-600">
                                {{ __('portal.contact.form.consent') }}
                            </label>
                        </div>
                        @error('consent')<p class="error-text">{{ $message }}</p>@enderror
                        <button type="submit" class="btn-primary w-full">{{ __('portal.contact.form.submit') }}</button>
                    </form>
                </div>
                <div class="space-y-4">
                    <div class="card card-flat">
                        <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.contact.info.title') }}</h2>
                        <p class="mt-2 text-sm text-slate-600">{{ __('portal.contact.info.body') }}</p>
                        <div class="mt-4 space-y-2 text-sm text-slate-600">
                            <p>contact@sir-gre-ac.org</p>
                            <p>+241 11 00 00 00</p>
                            <p>Libreville, Gabon</p>
                        </div>
                    </div>
                    <div class="card card-flat">
                        <h2 class="text-lg font-semibold text-slate-900">{{ __('portal.contact.state.title') }}</h2>
                        <p class="mt-2 text-sm text-slate-600">{{ __('portal.contact.state.body') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
