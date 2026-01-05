<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      {{-- <img src="{{asset('dist/img/AdminLTELogo.png')}}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> --}}
      <span class="brand-text font-weight-light">{{Auth::User()->divisi->divisi ?? ''}}</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="{{asset('dist/img/avatar5.png')}}" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block">{{Auth::User()->name ?? ''}}</a>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
          @can('menu_profile')
          <li class="nav-item">
            <a href="{{route('user.profile')}}" class="nav-link">
              <i class="nav-icon fas fa-user"></i>
              <p>
                Profile
              </p>
            </a>
          </li>
          @endcan
          @can('menu_dasboard_CB')
          <li class="nav-item">
            <a href="{{route('kontrabon.dasboard')}}" class="nav-link">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>
                Dasboard
              </p>
            </a>
          </li>
          @endcan
          @can('menu_management_permission_access')
          <li class="nav-item {{request()->is('permissions*') ? 'menu-open' : '' }} {{ request()->is('roles*') ? 'menu-open' : '' }} {{ request()->is('user_managements*') ? 'menu-open' : ''}}">
            <a href="#" class="nav-link {{request()->is('permissions*') ? 'active' : '' }} {{ request()->is('roles*') ? 'active' : '' }} {{ request()->is('user_managements*') ? 'active' : ''}}">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Management
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              @can('menu_permission')
              <li class="nav-item">
                <a href="{{route('permissions.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Permission</p>
                </a>
              </li>
              @endcan
              @can('menu_role')
              <li class="nav-item">
                <a href="{{route('roles.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Role</p>
                </a>
              </li>
              @endcan
              {{-- <li class="nav-item">
                <a href="{{route('user_managements.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Pengguna</p>
                </a>
              </li> --}}
            </ul>
          </li>
          @endcan
          @can('menu_management_user_access')
          <li class="nav-item {{request()->is('divisi*') ? 'menu-open' : '' }} {{ request()->is('user*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{request()->is('divisi*') ? 'active' : '' }} {{ request()->is('user*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-user"></i>
              <p>
                Management User
                <i class="fas fa-angle-left right"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              @can('menu_divisi')
              <li class="nav-item">
                <a href="{{route('divisi.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Divisi</p>
                </a>
              </li>
              @endcan
              @can('menu_user')
              <li class="nav-item">
                <a href="{{route('user.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>User</p>
                </a>
              </li>
              @endcan
            </ul>
          </li>
          @endcan
          @can('menu_ekspedisi')
          <li class="nav-item {{request()->is(['unit*','distributor*','ekspedition*','deliverydistributor*']) ? 'menu-open' : '' }}">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-shipping-fast"></i>
              <p>
                Ekspedisi
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="{{ route('unit.index') }}" class="nav-link {{request()->is('unit') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Unit</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{ route('distributor.index') }}" class="nav-link {{request()->is('distributor') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Distributor</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('ekspedition.index')}}" class="nav-link {{request()->is('ekspedition') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Ekspedisi</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="{{route('deliverydistributor.index')}}" class="nav-link {{request()->is('deliverydistributor') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Delivery</p>
                </a>
              </li>
              {{-- <li class="nav-item">
                <a href="{{route('emailvendor.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>MOQ (Minimum Order Quantity)</p>
                </a>
              </li> --}}
            </ul>
          </li>
          @endcan
          <li class="nav-item {{request()->is('tagihan*') ? 'menu-open' : '' }}">
            <a href="{{ route('tagihan.index') }}" class="nav-link {{request()->is('tagihan*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-money-bill"></i>
              <p>
                Tagihan
              </p>
            </a>
          </li>
          @can('menu_kontrabon_access')
          <li class="nav-item {{request()->is('kontrabon*') ? 'menu-open' : '' }}">
            <a href="#" class="nav-link {{request()->is('kontrabon*') ? 'active' : '' }}">
              <i class="nav-icon fas fa-book"></i>
              <p>
                Kontrabon
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              @can('menu_vendoremail')
              <li class="nav-item">
                <a href="{{route('emailvendor.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Set Email Vendor</p>
                </a>
              </li>
              @endcan
              @can('menu_company')
              <li class="nav-item">
                <a href="{{ route('company.index') }}" class="nav-link {{request()->is('company') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Company</p>
                </a>
              </li>
              @endcan
              @can('menu_top')
              <li class="nav-item">
                <a href="{{ route('top.index') }}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>TOP</p>
                </a>
              </li>
              @endcan
              @can('menu_kontrabon')
              <li class="nav-item">
                <a href="{{route('kontrabon.index')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Kontrabon</p>
                </a>
              </li>
              @endcan
              {{-- @can('menu_acc_CB') --}}
              <li class="nav-item">
                <a href="{{route('kontrabon.acc')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Acc Manager</p>
                </a>
              </li>
              {{-- @endcan --}}
              <li class="nav-item">
                <a href="{{route('Acckontrabon.acc.direct')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Acc Directur</p>
                </a>
              </li>
              {{-- @can('menu_CB_komplit') --}}
              <li class="nav-item">
                <a href="{{route('kontrabon.complete')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Komplit</p>
                </a>
              </li>
              {{-- @endcan --}}
              {{-- @can('menu_CB_komplit') --}}
              <li class="nav-item">
                <a href="{{route('kontrabon.cancelled')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>Batal</p>
                </a>
              </li>
              {{-- @endcan --}}
              @can('menu_except_purchasing')
              <li class="nav-item">
                <a href="{{route('kontrabon.purchasing')}}" class="nav-link">
                  <i class="far fa-circle nav-icon"></i>
                  <p>kontrabon (Purc)</p>
                </a>
              </li>
              @endcan
            </ul>
          </li>
          @endcan
          @can('menu_laporan')
          <li class="nav-item">
            <a href="{{route('laporan.index')}}" class="nav-link">
              <i class="nav-icon fas fa-copy"></i>
              <p>
                Laporan
              </p>
            </a>
          </li>
          @endcan
          @canany(['menu_arlist'])
          <li class="nav-item {{request()->is(['piutang*']) ? 'menu-open' : '' }}">
            <a href="#" class="nav-link">
              <i class="nav-icon fas fa-book"></i>
              <p>
                Finance
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              @can('menu_arlist')
              <li class="nav-item">
                <a href="{{route('piutang.index')}}" class="nav-link {{request()->is('piutang*') ? 'active' : '' }}">
                  <i class="far fa-circle nav-icon"></i>
                  <p>List Piutang</p>
                </a>
              </li>
              @endcan
            </ul>
          </li>
          @endcanany

          <li class="nav-item">
            <a href="{{route('download.userguide')}}" class="nav-link">
              <i class="nav-icon fas fa-book"></i>
              <p>
                Panduan
              </p>
            </a>
          </li>
          <li class="nav-item">
            <a href="#" onclick="event.preventDefault(); document.getElementById('frm-logout').submit();" class="nav-link">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>
                Logout
              </p>
            </a>
            <form id="frm-logout" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>
