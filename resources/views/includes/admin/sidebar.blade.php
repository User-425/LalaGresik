<div class="deznav">
    <div class="deznav-scroll">
        <ul class="metismenu" id="menu">
            <li><a class="ai-icon" href="{{ route('dashboard')}}" aria-expanded="false">
                    <i class="flaticon-381-notepad"></i>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            <li><a class="ai-icon" href="{{ route('pengaduans.index')}}" aria-expanded="false">
                    <i class="flaticon-381-promotion-1"></i>
                    <span class="nav-text">Laporan</span>
                </a>
            </li>
            <li><a class="ai-icon" href="{{ url('admin/masyarakat')}}" aria-expanded="false">
                    <i class="flaticon-381-user-9"></i>
                    <span class="nav-text">Masyarakat</span>
                </a>
            </li>
            @if( Auth::user()->roles == 'ADMIN')
            <li><a class="ai-icon" href="{{ route('petugas.index')}}" aria-expanded="false">
                    <i class="flaticon-381-user-2"></i>
                    <span class="nav-text">Petugas</span>
                </a>
            </li>
            @endif
            <li><a class="ai-icon" href="{{ url('admin/laporan')}}" aria-expanded="false">
                    <i class="flaticon-381-list-1"></i>
                    <span class="nav-text">Data</span>
                </a>
            </li>
        </ul>
    </div>
</div>
