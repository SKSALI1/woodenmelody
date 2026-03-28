<div class="navigation">
    <input type="checkbox" class="navigation__checkbox" id="navi-toggle" autocomplete="off">
    <label for="navi-toggle" class="navigation__button"><i data-lucide="audio-lines" class="navigation__icon" ></i></label>
    <div class="navigation__background"></div>
    <nav class="navigation__menu">
        <ul class="navigation__list">
            <li class="navigation__item"><a href="{{ route('home') }}" class="navigation__link">Home</a></li>
            <li class="navigation__item"><a href="{{ route('about') }}" class="navigation__link">About</a></li>
            <li class="navigation__item"><a href="{{ route('blogs') }}" class="navigation__link">Blogs</a></li>
            <li class="navigation__item"><a href="{{ route('courses') }}" class="navigation__link">Courses</a></li>
            <li class="navigation__item"><a href="{{ route('contact') }}" class="navigation__link">Contact Us</a></li>
        </ul>
    </nav>
</div>