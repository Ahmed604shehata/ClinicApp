@include('inc.header')

@include('inc.navbar')

@include('inc.notifications')
@include('inc.sidebar')


<div class="layout">
    <!-- MAIN WRAP -->
    <div class="main-wrap" id="mainWrap">
        <main class="content">
            @yield('content')
        </main>
    </div>
</div>
@include('inc.footer')