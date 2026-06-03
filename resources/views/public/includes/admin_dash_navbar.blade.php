<div class="col-md-3 col-sm-3 col-xs-12 bmargin">
  <h5 class="padd_bot2">Categories</h5>
        <ul class="category-links orange-2">
            <li class="{{ request()->is('admin/dashboard') ? 'cbp-filter-item-active' : '' }} cbp-filter-item"> <a href="{{ route('admin_dashboard') }}">Admin Profile</a></li>
            <li class="{{ request()->is('company/dashboard') ? 'cbp-filter-item-active' : '' }} cbp-filter-item"><a href="{{ route('company_dashboard') }}">Company</a></li>
            <li class="{{ request()->is('business/overview') ? 'cbp-filter-item-active' : '' }} cbp-filter-item"><a href="{{ route('business_overview') }}"> Business Overview</a></li>
        </ul>
  </div>
