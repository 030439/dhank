<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

  
  <div class="app-brand demo" style="height:90px">
    <a href="{{route('dashboard.index')}}" class="app-brand-link">
      <span class="">
      <img src="../../assets/deluxe.png" height="80" width="180">
</span>
    </a>

    <!-- <a href="{{route('dashboard.index')}}" class="app-brand-link">
      <span class="">
        <img src="../../assets/img/icons/brands/laravel-logo.png" height="45" width="200">
      </span>
    </a> -->

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
      <i class="ti menu-toggle-icon d-none d-xl-block align-middle"></i>
      <i class="ti ti-x d-block d-xl-none ti-md align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  
  <ul class="menu-inner py-1">
    <!-- Dashboard -->
    <li class="menu-item {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
        <a href="{{ route('dashboard.index') }}" class="menu-link">
            <i class="menu-icon tf-icons ti ti-smart-home"></i>
            <div data-i18n="Dashboards">Dashboards</div>
        </a>
    </li>
    <!-- Users -->
     
    

    <!-- Charts Of Account -->
    <li class="menu-item {{ request()->routeIs('charts.*') ? 'active open' : '' }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons ti ti-map"></i>
            <div>Charts Of Account</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item {{ request()->routeIs('charts.index') ? 'active' : '' }}">
                <a href="{{ route('charts.index') }}" class="menu-link">
                    <div>Listing</div>
                </a>
            </li>
        </ul>
    </li>

    <!-- Contacts -->
    <li class="menu-item {{ request()->routeIs('contacts.*') ||request()->routeIs('contactsType.*') ? 'active open' : '' }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons ti ti-map"></i>
            <div>Accounts</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item {{ request()->routeIs('contacts.index') ? 'active' : '' }}">
                <a href="{{ route('contacts.index') }}" class="menu-link">
                    <div>Contacts</div>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('other-account.index') ? 'active' : '' }}">
                <a href="{{ route('other-account.index') }}" class="menu-link">
                    <div>Other-Accounts</div>
                </a>
            </li>
            <!-- <li class="menu-item {{ request()->routeIs('contactsType.*') ? 'active open' : '' }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <div>Setup</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ request()->routeIs('contactsType.index') ? 'active' : '' }}">
                        <a href="{{ route('contactsType.index') }}" class="menu-link">
                            <div>Contact Type</div>
                        </a>
                    </li>
                </ul>
            </li> -->
        </ul>
    </li>

    <!-- Stock -->
    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons ti ti-map"></i>
            <div>Stock</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item ">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <div>Inventory</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ request()->routeIs('inventory
                    .index') ? 'active' : '' }}">
                        <a href="{{ route('inventory.index') }}" class="menu-link">
                            <div>Raw Materials</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('machine.designs') }}" class="menu-link">
                            <div>Designs</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="{{ route('finish-products.index') }}" class="menu-link">
                            <div>Finish Products</div>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </li>

    
   


    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons ti ti-map"></i>
            <div>Production</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item {{ request()->routeIs('production.index') ? 'active' : '' }}">
                <a href="{{ route('production.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-smart-home"></i>
                    <div >Production</div>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('production.opening') ? 'active' : '' }}">
                <a href="{{ route('production.opening') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-smart-home"></i>
                    <div >Production Opening</div>
                </a>
            </li>
        </ul>
    </li>

    <!-- Purchase -->
    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons ti ti-map"></i>
            <div>Purchase</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item">
                <a href="{{ route('purchase.index') }}" class="menu-link">
                    <div data-i18n="List">Purchase List</div>
                </a>
            </li>
        </ul>
    </li>
    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons ti ti-map"></i>
            <div>Sale</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item">
                <a href="{{ route('sale.index') }}" class="menu-link">
                    <div data-i18n="List">Sale List</div>
                </a>
            </li>
        </ul>
    </li>
   
   



    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons ti ti-map"></i>
            <div>Karahi</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item {{ request()->routeIs('karahi.index') ? 'active' : '' }}">
                <a href="{{ route('karahi.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-smart-home"></i>
                    <div >Issue Material</div>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('design-receive.index') ? 'active' : '' }}">
                <a href="{{ route('design-receive.index') }}" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-smart-home"></i>
                    <div >Receive Design</div>
                </a>
            </li>
        </ul>
    </li>

    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons ti ti-map"></i>
            <div>Setup</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item {{ request()->routeIs('finish-product.index') ? 'active' : '' }}">
                <a href="/finish-products/list" class="menu-link">
                    <i class="menu-icon tf-icons ti ti-smart-home"></i>
                    <div >Finish Product</div>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('unit.index') }}" class="menu-link">
                    <div>Units </div>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('expense.index') }}" class="menu-link">
                    <div>Expense Categories</div>
                </a>
            </li>
            <li class="menu-item">
                <a href="{{ route('machine.index') }}" class="menu-link">
                    <div>Machines</div>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('users.*') ? 'active open' : '' }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons ti ti-users"></i>
            <div data-i18n="Users">Users</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item {{ request()->routeIs('users.index') ? 'active' : '' }}">
                <a href="{{ route('users.index') }}" class="menu-link">
                    <div data-i18n="List">List</div>
                </a>
            </li>
            <li class="menu-item {{ request()->routeIs('roles.index') ? 'active open' : '' }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class='menu-icon tf-icons ti ti-settings'></i>
            <div >Roles & Permissions</div>
        </a>
        <ul class="menu-sub">
            <li class="menu-item {{ request()->routeIs('roles.index') ? 'active' : '' }}">
                <a href="{{ route('roles.index') }}" class="menu-link">
                    <div data-i18n="Roles">Roles</div>
                </a>
            </li>
        </ul>
          </li>
        </ul>
    </li>

        </ul>
        
    </li>


    <li class="menu-item">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
            <i class="menu-icon tf-icons ti ti-map"></i>
            <div>Reports</div>
        </a>
        <ul class="menu-sub">
                    <li class="menu-item">
                        <a href="{{ route('reports.index') }}" class="menu-link">
                            <div>Chart Of Account Reports </div>
                        </a>
                    </li>
                    
                </ul>
    </li>



</ul>

  
  

</aside>