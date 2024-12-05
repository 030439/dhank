<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">

  
  <div class="app-brand demo" style="height:90px">
    <a href="{{route('dashboard.index')}}" class="app-brand-link">
      <span class="">
      <img src="../../assets/deluxe.jpg" height="120" width="150">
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
    <!-- Dashboards -->
    <li class="menu-item">
      <a href="{{route('dashboard.index')}}" class="menu-link ">
        <i class="menu-icon tf-icons ti ti-smart-home"></i>
        <div data-i18n="Dashboards">Dashboards</div>
      </a>
    </li>


    <!-- Apps & Pages -->
    <!-- <li class="menu-header small">
      <span class="menu-header-text" >User - Accounts</span>
    </li> -->
 
   
    <li class="menu-item  ">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons ti ti-users"></i>
        <div data-i18n="Users">Users</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item ">
          <a href="{{ route('users.index') }}" class="menu-link">
            <div data-i18n="List">List</div>
          </a>
        </li>
      </ul>
    </li>
    <li class="menu-item">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class='menu-icon tf-icons ti ti-settings'></i>
        <div data-i18n="Roles & Permissions">Roles Management</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item">
          <a href="{{ route('roles.index') }}" class="menu-link">
            <div data-i18n="Roles">Roles</div>
          </a>
        </li>
      </ul>
    </li>
    <!-- allote -->
  

    <!-- plot setup  -->
    <!-- <li class="menu-header small">
      <span class="menu-header-text">Apps &amp; Pages</span>
    </li> -->
    <li class="menu-item" style="">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons ti ti-map"></i>
        <div>Charts Of Account</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item">
              <a href="{{ route('charts.index') }}" class="menu-link">
                <div>Listing </div>
              </a>
            </li>
      </ul>
    </li>

    <li class="menu-item" style="">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons ti ti-map"></i>
        <div>Contacts</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item">
              <a href="{{ route('contacts.index') }}" class="menu-link">
                <div>Contacts </div>
              </a>
            </li>

        <li class="menu-item" style="">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div >Setup</div>
          </a>
          <ul class="menu-sub">
            <li class="menu-item">
              <a  class="menu-link" href="{{ route('contactsType.index') }}">
                <div>Contact Type</div>
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </li>

    <li class="menu-item" style="">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons ti ti-map"></i>
        <div>Stock</div>
      </a>
      <ul class="menu-sub">
      <li class="menu-item" style="">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div >Inventory</div>
          </a>
          <ul class="menu-sub">
            <li class="menu-item">
              <a  class="menu-link" href="{{ route('inventory.index') }}">
                <div>Raw Materials</div>
              </a>
            </li>
            <li class="menu-item">
              <a  class="menu-link" href="{{ route('finish-products.index') }}">
                <div>Finish Products</div>
              </a>
            </li>
            <!-- <li class="menu-item">
              <a  class="menu-link" href="{{ route('designs.index') }}">
                <div>Designs</div>
              </a>
            </li> -->
          </ul>
        </li>

        <li class="menu-item" style="">
          <a href="javascript:void(0);" class="menu-link menu-toggle">
            <div >Setup</div>
          </a>
          <ul class="menu-sub">
            <li class="menu-item">
              <a  class="menu-link" href="{{ route('unit.index') }}">
                <div>Units & Expense Categories</div>
              </a>
            </li>
            <li class="menu-item">
              <a  class="menu-link" href="{{ route('machine.index') }}">
                <div>Machines & Designs</div>
              </a>
            </li>
          </ul>
        </li>
      </ul>
    </li>


    <li class="menu-item" style="">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon tf-icons ti ti-map"></i>
        <div>Purchase</div>
      </a>
      <ul class="menu-sub">
      <li class="menu-item" style="">
          <a href="{{ route('purchase.index') }}" class="menu-link">
            <div >Purchase List</div>
          </a>
        </li>
      </ul>
    </li>
 
   
    
  </ul>
  
  

</aside>