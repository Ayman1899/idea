<nav class="border-b border-border px-6">
    <div class="max-w-7x1 mx-auto h-16 flex items-center justify-between">
        <div>
            <a href="/">
                <img src="/images/logo.png" alt="Idea Logo" width="100">
            </a>
        </div>
        <div class="flex gap-x-5 items-center">
        @auth
            <form action="/logout" method="POST"  >
                @csrf
                <button class="btn">Log Out</button>
            </form>
        @endauth

        @guest
        <a href="/login" >Log In</a>
        <a href="/register" class="btn">Register</a>            
        @endguest

        </div>
    </div>

</nav>