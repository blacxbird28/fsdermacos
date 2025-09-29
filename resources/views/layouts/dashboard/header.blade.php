<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 " id="sidenav-main">
  <div class="sidenav-header">
    <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
    <a class="navbar-brand m-0" href=" https://demos.creative-tim.com/argon-dashboard/pages/dashboard.html " target="_blank">
      <img src="{{ asset('favicon.png') }}" class="navbar-brand-img h-100" alt="main_logo">
      <span class="ms-1 font-weight-bold">FS'Dermacos Dashboard</span>
    </a>
  </div>
  <hr class="horizontal dark mt-0">
  <div class="collapse navbar-collapse  w-auto h-auto" id="sidenav-collapse-main">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="/admin">
          <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-tv-2 text-primary text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Dashboard</span>
        </a>
      </li>
      
      <!-- <li class="nav-item">
        <a class="nav-link" href="./pages/dashboard.html">
          <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
          <i class="ni ni-single-copy-04 text-primary text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Pages</span>
        </a>
      </li> -->
      
      <!-- <li class="nav-item">
        <a class="nav-link {{ Route::is('posts.index') ? 'active' : '' }}" href="/admin/posts">
          <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-single-copy-04 text-success text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Posts</span>
        </a>
      </li> -->
      
      <li class="nav-item">
        <a href="javascript:;" class="nav-link {{ Route::is('posts.index') ? 'active' : '' }}" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
          <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-single-copy-04 text-success text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Posts</span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end px-5 me-sm-n4 mt-0" aria-labelledby="dropdownMenuButton">
          <li class="mb-2">
            <a class="dropdown-item border-radius-md" href="/admin/tag">Tag</a>
          </li>
          <li class="mb-2">
            <a class="dropdown-item border-radius-md" href="/admin/category">Category</a>
          </li>
          <li class="mb-2">
            <a class="dropdown-item border-radius-md" href="/admin/posts">All Posts</a>
          </li>
          
        </ul>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ Route::is('products.index') ? 'active' : '' }}" href="/admin/products">
          <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-bag-17 text-info text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Products</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ Route::is('faq.index') ? 'active' : '' }}" href="/admin/faq">
          <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-archive-2 text-secondary text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">FAQ</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ Route::is('contact-us.edit') ? 'active' : '' }}" href="/admin/contact-us/1/edit">
          <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-settings text-warning text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Contact Us</span>
        </a>
      </li>
      
      <!-- <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Account pages</h6>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="./pages/profile.html">
          <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Profile</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="./pages/sign-in.html">
          <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-single-copy-04 text-warning text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Sign In</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link " href="./pages/sign-up.html">
          <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
            <i class="ni ni-collection text-info text-sm opacity-10"></i>
          </div>
          <span class="nav-link-text ms-1">Sign Up</span>
        </a>
      </li> -->
    </ul>
  </div>
</aside>