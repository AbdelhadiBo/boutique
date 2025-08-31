<div class="top-header-area" id="sticker">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-sm-12 text-center">
                <div class="main-menu-wrap">
                    <div class="site-logo">
                        <a href="/"><img src="{{ asset('assets/img/logo.png') }}" alt=""></a>
                    </div>

                    <nav class="main-menu">
                        <ul>
                            <li class="current-list-item"><a href="/">Home</a></li>
                            <li><a href="/products">Products</a></li>
                            <li><a href="/category">Categories</a></li>
                            <li><a href="/contact">Contact</a></li>

                            @auth
                                @if(auth()->user()->is_admin)
                                    <li><a href="{{ route('admin.products.create') }}">Add Product</a></li>
                                    <li><a href="{{ route('admin.categories.create') }}">Add Category</a></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                                        </form>
                                    </li>
                                @endif
                            @else
                                <li><a href="{{ route('login') }}">Login</a></li>
                            @endauth
                        </ul>
                    </nav>

                    <a class="mobile-show search-bar-icon" href="#"><i class="fas fa-search"></i></a>
                    <div class="mobile-menu"></div>
                </div>
            </div>
        </div>
    </div>
</div>
