@extends('layouts.frontend')

@section('content')
    <div id="homepage">
        <x-frontend.popup />

        <x-frontend.header />
        <main>
            {{-- about section starts here --}}
            <x-frontend.homepage.about-section />
            {{-- about section starts here --}}


            {{-- <div class="u-text-center u-margin-bottom-medium">
                <h2 class="heading-secondary">Discover the Artistry of Bansuri Craftsmanship</h2>
            </div> --}}


            {{-- feature section starts here --}}
            {{-- <x-frontend.homepage.feature-section /> --}}
            {{-- feature section ends here --}}

            {{-- courses section starts here --}}
            {{-- <x-frontend.homepage.courses-section /> --}}
            {{-- courses section ends here --}}

            {{-- blog section starts here --}}
            {{-- <x-frontend.homepage.blog-section /> --}}
            {{-- blog section starts here --}}

            {{-- contact section starts here --}}
            {{-- <x-frontend.homepage.contact-section /> --}}
            {{-- contact section ends here --}}

        </main>
        {{-- <x-frontend.footer /> --}}
        
    </div>
@endsection
