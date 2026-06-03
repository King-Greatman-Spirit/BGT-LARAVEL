<div class="col-md-3 col-sm-3 col-xs-12 bmargin">
  <h5 class="padd_bot2">Categories</h5>
          <ul class="category-links orange-2">
            <li class="{{ request()->is('client/dashboard') ? 'cbp-filter-item-active' : '' }} cbp-filter-item"> <a href="{{ route('client_dashboard') }}">Client Profile</a></li>
            <li class="{{ request()->is('user/service-applications') ? 'cbp-filter-item-active' : '' }} cbp-filter-item"><a href="{{ route('user_service_applications') }}">Service Applications</a></li>
          </ul>
  </div>
